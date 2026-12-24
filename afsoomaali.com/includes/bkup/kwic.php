<?php
/* KWIC View */

$q       = trim($_GET['q']     ?? '');
$lang    = $_GET['lang']  ?? '';
$ctx_l   = max(1, min(15, (int)($_GET['ctx_l'] ?? 5)));
$ctx_r   = max(1, min(15, (int)($_GET['ctx_r'] ?? 5)));
$sortBy  = $_GET['sort']  ?? 'node';
$page    = max(1,(int)($_GET['page'] ?? 1));
$perPage = 10;

try {
    $db = $pdo;
    $languages = $db->query("SELECT DISTINCT language FROM corpuses WHERE language!='' ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $languages = [];
    $dbError = $e->getMessage();
}

$kwicResults = [];
$totalHits   = 0;

if ($q !== '') {
    try {
        $where  = ["(name REGEXP :q OR description REGEXP :q2)"];
        $params = [':q'=>'\\b' . preg_quote($q, '/') . '\\b', ':q2'=>'\\b' . preg_quote($q, '/') . '\\b'];
        if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }

        $sql  = "SELECT * FROM corpuses WHERE ".implode(' AND ',$where)." ORDER BY id ASC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            // Build token list from name + description
            $fullText = strip_tags($row['name']) . ' ' . (strip_tags($row['description']) ?? '');
            $tokens   = preg_split('/\s+/', $fullText, -1, PREG_SPLIT_NO_EMPTY);

            for ($i = 0; $i < count($tokens); $i++) {
                $clean = preg_replace('/[^\w]/u', '', $tokens[$i]);
                // if (stripos($clean, $q) === false && strcasecmp($clean, $q) !== 0) continue; //- I commented this line because the name search was not working when it was open.

                if (stripos($tokens[$i], $q) === false) continue;

                $leftTokens  = array_slice($tokens, max(0,$i-$ctx_l), min($ctx_l, $i));
                $rightTokens = array_slice($tokens, $i+1, $ctx_r);

                $kwicResults[] = [
                    'left'   => implode(' ', $leftTokens),
                    'node'   => $tokens[$i],
                    'right'  => implode(' ', $rightTokens),
                    'doc'    => $row['name'],
                    'lang'   => $row['language'],
                    'year'   => $row['year'],
                    'left1'  => strtolower(preg_replace('/[^\w]/u','', end($leftTokens) ?: '')),
                    'right1' => strtolower(preg_replace('/[^\w]/u','', $rightTokens[0] ?? '')),
                ];
            }
        }

        // Sort
        usort($kwicResults, function($a,$b) use ($sortBy) {
            return match($sortBy) {
                'left1'  => strcmp($a['left1'],  $b['left1']),
                'right1' => strcmp($a['right1'], $b['right1']),
                'doc'    => strcmp($a['doc'],    $b['doc']),
                'lang'   => strcmp($a['lang'],   $b['lang']),
                'year'   => strcmp($a['year'],   $b['year']),
                default  => strcmp(strtolower($a['node']), strtolower($b['node'])),
            };
        });

        $totalHits = count($kwicResults);
    } catch (Exception $e) {
        $dbError = $e->getMessage();
    }
}

$totalPages  = max(1, ceil($totalHits / $perPage));
$page        = min($page, $totalPages);
$pageResults = array_slice($kwicResults, ($page-1)*$perPage, $perPage);

function kwicUrl($p) {
    return '?'.http_build_query(array_merge($_GET, $p));
}
?>