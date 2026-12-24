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
		$db =$pdo;
		$languages = $db->query("SELECT DISTINCT language FROM corpuses ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
		$years_list= $db->query("SELECT DISTINCT year FROM corpuses WHERE year!='' ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
		
		$texts = getCorpusTexts($lang ?: null, null);
		$rows = $texts;
		
		$wordFreq = [];
		$totalTokens = 0;
		foreach ($texts as $item) {
			$words = corpusTokenize($item['text']);
			$totalTokens += count($words);
			foreach ($words as $w) {
				if (!$showStop && in_array($w, $stopwords)) continue;
				if ($q !== '' && stripos($w, $q) === false) continue;
				$wordFreq[$w] = ($wordFreq[$w] ?? 0) + 1;
			}
		}
		
		$wordFreq = array_filter($wordFreq, fn($f) => $f >= $minFreq);
		
		
		/* Top10 Word Frequency */
		$top10w = [];
		$totalTokens = 0;
		foreach ($texts as $item) {
			$words = corpusTokenize($item['text']);
			$totalTokens += count($words);
			foreach ($words as $w) {
				if (!$showStop && in_array($w, $stopwords)) continue;
				$top10w[$w] = ($top10w[$w] ?? 0) + 1;
			}
		}
		
		$top10w = array_filter($top10w, fn($f) => $f >= $minFreq);
		/* Top10 Word Frequency -End */
		
		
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
		
		$groupStats = [];
		foreach ($texts as $item) {
			$key = ($groupBy === 'year') ? ($item['meta']['year'] ?: 'Unknown') : ($item['meta']['language'] ?: 'Unknown');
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
	
	/* 
		function corpusTokenize(string $text): array {
		$text = mb_strtolower($text, 'UTF-8');
		$words = preg_split('/[^\w]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
		return array_values(array_filter($words, fn($w) => mb_strlen($w) >= 2));
		} 
	*/
	
	function corpusTokenize(string $text): array {
		$words = preg_split('/[^\p{L}\p{N}_]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
		return array_values(
        array_filter($words, fn($w) => mb_strlen($w, 'UTF-8') >= 2)
		);
	}
?>
