<?php
	/* Search View */
	
	// $q       = trim($_GET['q']     ?? '');
	$q = trim($_POST['simple_query'] ?? $_GET['q'] ?? '');
	$lang    = $_GET['lang']  ?? '';
	$ctx_l   = max(1, min(15, (int)($_GET['ctx_l'] ?? 8)));
	$ctx_r   = max(1, min(15, (int)($_GET['ctx_r'] ?? 8)));
	$sortBy  = $_GET['sort']  ?? 'node';
	$page    = max(1,(int)($_GET['page'] ?? 1));
	$perPage = (int)($_GET['per_page'] ?? 25);
	if (!in_array($perPage,[10,25,50,100])) $perPage=25;
	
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
			$texts = getCorpusTexts($lang ?: null, null);
			$searchLower = mb_strtolower($q, 'UTF-8');
			
			foreach ($texts as $item) {
				$tokens = corpusTokenize($item['text']);
				$originalWords = preg_split('/[^\p{L}\p{N}]+/u', $item['text'], -1, PREG_SPLIT_NO_EMPTY);
				
				$displayMap = [];
				foreach ($originalWords as $word) {
					$clean = mb_strtolower(preg_replace('/[^\p{L}\p{N}]/u', '', $word), 'UTF-8');
					if (mb_strlen($clean) >= 2) {
						$displayMap[] = $word;
					}
				}
				
				for ($i = 0; $i < count($tokens); $i++) {
					
					if ($tokens[$i]['clean'] !== $searchLower) continue;
					
					$leftSlice  = array_slice($tokens, max(0, $i - $ctx_l), $ctx_l);
					$rightSlice = array_slice($tokens, $i + 1, $ctx_r);
					
					$leftTokens  = array_column($leftSlice, 'display');
					$rightTokens = array_column($rightSlice, 'display');
					
					$left1Clean  = ($i > 0) ? $tokens[$i - 1]['clean'] : '';
					$right1Clean = ($i < count($tokens) - 1) ? $tokens[$i + 1]['clean'] : '';
					
					$kwicResults[] = [
					'left'   => implode(' ', $leftTokens),
					'node'   => $tokens[$i]['display'],
					'right'  => implode(' ', $rightTokens),
					'link'   => $item['link'],
					'url'    => $item['url'],
					'text'   => $item['text'],
					'doc'    => $item['meta']['name'],
					'lang'   => $item['meta']['language'],
					'year'   => $item['meta']['year'],
					'left1'  => $left1Clean,
					'right1' => $right1Clean,
					];
				}
			}
			
			usort($kwicResults, function($a, $b) use ($sortBy) {
				return match($sortBy) {
					'left1'  => strcmp($a['left1'],  $b['left1']),
					'right1' => strcmp($a['right1'], $b['right1']),
					'doc'    => strcmp($a['doc'],    $b['doc']),
					'lang'   => strcmp($a['lang'],   $b['lang']),
					'year'   => strcmp($a['year'],   $b['year']),
					default  => strcmp(mb_strtolower($a['node'], 'UTF-8'), mb_strtolower($b['node'], 'UTF-8')),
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
	
	function getCorpusTexts(?string $lang = null, ?string $year = null): array {
		global $pdo;
		$db = $pdo;
		$where = [];
		$params = [];
		
		if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }
		if ($year) { $where[] = "year = :year"; $params[':year'] = $year; }
		
		$whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";
		$stmt = $db->prepare("SELECT id, name, description,url,link, language, year FROM corpuses $whereSql");
		$stmt->execute($params);
		
		$results = [];
		while ($row = $stmt->fetch()) {
			// $text = (strip_tags($row['name']) ?? '') . ' ' . (strip_tags($row['description']) ?? '');
			$text = (strip_tags($row['description']) ?? '');
			$results[] = [
            'doc_id' => $row['id'],
            'text'   => $text,
			'url'    => $row['url'],
			'link'   => $row['link'],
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
		$tokens = [];
		$words = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
		
		foreach ($words as $word) {
			$clean = mb_strtolower($word, 'UTF-8');
			if (mb_strlen($clean) >= 2) {
				$tokens[] = [
                'clean'   => $clean,
                'display' => $word
				];
			}
		}
		
		return $tokens;
	}
?>