<?php
/* Collocations */

$nodeWord = trim($_GET['word'] ?? '');
$lang     = $_GET['lang'] ?? '';
$winL     = max(1,min(5,(int)($_GET['win_l'] ?? 2)));
$winR     = max(1,min(5,(int)($_GET['win_r'] ?? 2)));
$minFreq  = max(1,(int)($_GET['min_freq'] ?? 1));
$measure  = $_GET['measure'] ?? 'freq';
$page      = max(1,(int)($_GET['page'] ?? 1));
$perPage   = 10;

$collocates=[]; $nodeFreq=0; $totalTokens=0;

function miScore($fxy,$fx,$fy,$N){ if(!$fxy||!$fx||!$fy||!$N) return 0; return log(($N*$fxy)/($fx*$fy),2); }
function tScore($fxy,$fx,$fy,$N){ if(!$fxy) return 0; $e=($fx*$fy)/max(1,$N); if(!$e) return 0; return ($fxy-$e)/sqrt($fxy); }

try {
    $db = $pdo;
    $languages=$db->query("SELECT DISTINCT language FROM corpuses ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);

    if ($nodeWord !== '') {
        $where=[]; $params=[];
        if ($lang) { $where[]="language=:lang"; $params[':lang']=$lang; }
        $ws = $where ? "WHERE ".implode(' AND ',$where) : "";
        $stmt=$db->prepare("SELECT name,description FROM corpuses $ws");
        $stmt->execute($params);
        $rows=$stmt->fetchAll();

        $wordFreq=[]; $collocateCounts=[];
        foreach ($rows as $row) {
            $text  = strtolower((strip_tags($row['name'])??'').' '.(strip_tags($row['description'])??''));
            $words = preg_split('/[^\w]+/u',$text,-1,PREG_SPLIT_NO_EMPTY);
            $words = array_values(array_filter($words, fn($w)=>strlen($w)>1));
            $totalTokens += count($words);
            foreach ($words as $w) $wordFreq[$w]=($wordFreq[$w]??0)+1;
            for ($i=0;$i<count($words);$i++) {
                if (strcasecmp($words[$i],$nodeWord)!==0) continue;
                $nodeFreq++;
                for ($j=max(0,$i-$winL);$j<$i;$j++) $collocateCounts[$words[$j]]=($collocateCounts[$words[$j]]??0)+1;
                for ($j=$i+1;$j<=min(count($words)-1,$i+$winR);$j++) $collocateCounts[$words[$j]]=($collocateCounts[$words[$j]]??0)+1;
            }
        }

        foreach ($collocateCounts as $col=>$fxy) {
            if ($fxy<$minFreq || strcasecmp($col,$nodeWord)===0) continue;
            $fy=$wordFreq[$col]??0;
            $collocates[]=['word'=>$col,'fxy'=>$fxy,'fy'=>$fy,
                'mi'=>miScore($fxy,$nodeFreq,$fy,$totalTokens),
                'ts'=>tScore($fxy,$nodeFreq,$fy,$totalTokens)];
        }
        $key = match($measure){ 'mi'=>'mi','tscore'=>'ts',default=>'fxy' };
        usort($collocates, fn($a,$b)=>$b[$key]<=>$a[$key]);
    }
	 $totalHits = count($collocates);
} catch(Exception $e){ $dbError=$e->getMessage(); $languages=[]; }

$totalPages  = max(1, ceil($totalHits / $perPage));
$page        = min($page, $totalPages);
$pageResults = array_slice($collocates, ($page-1)*$perPage, $perPage);

?>