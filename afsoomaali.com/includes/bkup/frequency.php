<?php
/* Frequency Analysis */
$q         = trim($_GET['q'] ?? '');
$lang      = $_GET['lang'] ?? '';
$groupBy   = $_GET['group'] ?? 'language'; // language | year
$showStop  = ($_GET['stopwords'] ?? 'yes') === 'yes';
$minFreq   = max(1,(int)($_GET['min_freq'] ?? 1));
$sortBy    = $_GET['sort'] ?? 'freq_desc';
$page      = max(1,(int)($_GET['page'] ?? 1));
$perPage   = 10;

$stopwords = ['the','a','an','in','on','at','to','for','of','and','or','but','is','are','was','were','be','been','have','has','had','do','does','did','will','would','could','should','may','might','not','no','this','that','with','from','by','as','it','its','i','we','you','he','she','they','them','their','my','your','our'];

try {
    $db = $pdo;
    $languages = $db->query("SELECT DISTINCT language FROM corpuses ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
    $years_list= $db->query("SELECT DISTINCT year FROM corpuses WHERE year!='' ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);

    // Fetch matching rows
    $where  = [];
    $params = [];
    if ($lang) { $where[]="language=:lang"; $params[':lang']=$lang; }

    $whereSql = $where ? "WHERE ".implode(' AND ',$where) : "";
    $stmt = $db->prepare("SELECT name,description,language,year FROM corpuses $whereSql");
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    // Build word frequency from name + description
    $wordFreq = [];
    $top10w = [];
    $totalTokens = 0;
    foreach ($rows as $row) {
        $text = strtolower((strip_tags($row['name'])??'') . ' ' . (strip_tags($row['description'])??''));
        $words = preg_split('/[^\w]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
        foreach ($words as $w) {
            if (strlen($w) < 2) continue;
            $totalTokens++;
            if (!$showStop && in_array($w, $stopwords)) continue;
			// $top10w[$w] = ($top10w[$w] ?? 0) + 1; // I applied from my side for display Top 10 Word
            if ($q !== '' && stripos($w, $q) !== 0) continue; // for exact match 'strcasecmp'
            $wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
        }
    }

    // Filter min freq
    $wordFreq = array_filter($wordFreq, fn($f) => $f >= $minFreq);

    // Sort
    switch ($sortBy) {
        case 'freq_asc':  asort($wordFreq);  break;
        case 'alpha_asc': ksort($wordFreq);  break;
        case 'alpha_desc':krsort($wordFreq); break;
        default:          arsort($wordFreq); break;
    }

    $totalTypes = count($wordFreq);
    $maxFreq    = $wordFreq ? max($wordFreq) : 1;

    // Pagination
    $totalPages = max(1, ceil($totalTypes/$perPage));
    $page       = min($page,$totalPages);
    $pageData   = array_slice($wordFreq, ($page-1)*$perPage, $perPage, true);

    // Group stats (language/year distribution)
    $groupStats = [];
    foreach ($rows as $row) {
        $key = ($groupBy === 'year') ? ($row['year'] ?: 'Unknown') : ($row['language'] ?: 'Unknown');
        $groupStats[$key] = ($groupStats[$key] ?? 0) + 1;
    }
    arsort($groupStats);

} catch (Exception $e) {
    $dbError = $e->getMessage();
    $pageData = $wordFreq = $groupStats = [];
    $totalTypes = $totalTokens = $totalPages = 0;
    $maxFreq = 1; $page = 1;
    $languages = $years_list = [];
}

function freqUrl($p) { return '?'.http_build_query(array_merge($_GET, $p)); }
?>
