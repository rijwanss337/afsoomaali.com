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
        $texts = getCorpusTexts($lang ?: null, null);
        
        $wordFreq = [];
        $collocateCounts = [];
        
        foreach ($texts as $item) {
            $words = corpusTokenize($item['text']);
            $totalTokens += count($words);
            
            foreach ($words as $w) $wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
            
            for ($i = 0; $i < count($words); $i++) {
                if ($words[$i] !== mb_strtolower($nodeWord, 'UTF-8')) continue;
                $nodeFreq++;
                for ($j = max(0, $i - $winL); $j < $i; $j++) 
                    $collocateCounts[$words[$j]] = ($collocateCounts[$words[$j]] ?? 0) + 1;
                for ($j = $i + 1; $j <= min(count($words) - 1, $i + $winR); $j++) 
                    $collocateCounts[$words[$j]] = ($collocateCounts[$words[$j]] ?? 0) + 1;
            }
        }

        foreach ($collocateCounts as $col => $fxy) {
            if ($fxy < $minFreq || $col === mb_strtolower($nodeWord, 'UTF-8')) continue;
            $fy = $wordFreq[$col] ?? 0;
            $collocates[] = [
                'word' => $col,
                'fxy'  => $fxy,
                'fy'   => $fy,
                'mi'   => miScore($fxy, $nodeFreq, $fy, $totalTokens),
                'ts'   => tScore($fxy, $nodeFreq, $fy, $totalTokens)
            ];
        }
        $key = match($measure) { 'mi' => 'mi', 'tscore' => 'ts', default => 'fxy' };
        usort($collocates, fn($a, $b) => $b[$key] <=> $a[$key]);
    }
} catch(Exception $e){ $dbError=$e->getMessage(); $languages=[]; }

$totalPages  = max(1, ceil($totalHits / $perPage));
$page        = min($page, $totalPages);
$pageResults = array_slice($collocates, ($page-1)*$perPage, $perPage);

function getCorpusTexts(?string $lang = null, ?string $year = null): array {
	GLOBAL $pdo;
    $db = $pdo;
    $where = [];
    $params = [];
    
    if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }
    if ($year) { $where[] = "year = :year"; $params[':year'] = $year; }
    
    $whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";
    $stmt = $db->prepare("SELECT id, name, description, language, year FROM corpuses $whereSql");
    $stmt->execute($params);
    
    $results = [];
    while ($row = $stmt->fetch()) {
        $text = (strip_tags($row['name']) ?? '') . ' ' . (strip_tags($row['description']) ?? '');
        $results[] = [
            'doc_id' => $row['id'],
            'text'   => $text,
            'meta'   => [
                'name'     => $row['name'],
                'language' => $row['language'],
                'year'     => $row['year']
            ]
        ];
    }
    return $results;
}

function corpusTokenize(string $text): array {
    $text = mb_strtolower($text, 'UTF-8');
    // Split on non-word characters
    $words = preg_split('/[^\w]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    // Filter: length >= 2
    return array_values(array_filter($words, fn($w) => mb_strlen($w) >= 2));
}
?>