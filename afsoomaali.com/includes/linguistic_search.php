<?php
	/* linguistic Search */
	
	// $q         = trim($_GET['q']     ?? '');
	
	$q = trim(
    ($_POST['in_phrase'] ?? $_GET['q'] ?? '') . ' ' .
    ($_POST['in_word'] ?? '') . ' ' .
    ($_POST['in_char'] ?? '')
	);
	
	$searchMode= $_POST['optradio'] ?? $_GET['mode'] ?? 'simple';  // simple, word_form, phrase, character  
	$ctx_l     = max(1, min(20, (int)($_GET['ctx_l'] ?? 8)));
	$ctx_r     = max(1, min(20, (int)($_GET['ctx_r'] ?? 8)));
	$sortBy    = $_GET['sort']   ?? 'node';
	$matchCase =  isset($_POST['match_case']) || isset($_GET['match_case']); //isset($_GET['match_case']);
	$page      = max(1,(int)($_GET['page'] ?? 1));
	$perPage   = (int)($_GET['per_page'] ?? 25);
	if (!in_array($perPage, [10,25,50,100])) $perPage = 25;
	
	$kwicResults = [];
	$totalHits   = 0;
	
	try {
		$db = $pdo;
		} catch (Exception $e) {
		$dbError = $e->getMessage();
	}
	
	if ($q !== '') {
		try {
			$texts = getCorpusTexts(null, null);
			$searchLower = mb_strtolower($q, 'UTF-8');
			
			foreach ($texts as $item) {
				$tokens = corpusTokenize($item['text'], !$matchCase);
				$originalWords = preg_split('/\s+/', $item['text'], -1, PREG_SPLIT_NO_EMPTY);
				
				$displayMap = [];
				$origIdx = 0;
				foreach ($tokens as $cleanToken) {
					while ($origIdx < count($originalWords)) {
						$origClean = mb_strtolower(preg_replace('/[^\w]/u', '', $originalWords[$origIdx]), 'UTF-8');
						if ($origClean === $cleanToken) {
							$displayMap[] = $originalWords[$origIdx];
							$origIdx++;
							break;
						}
						$origIdx++;
					}
				}
				
				$matchedPositions = [];
				
				switch ($searchMode) {
					
					// SIMPLE: Exact word match
					case 'simple':
                    foreach ($tokens as $i => $token) {
                        $compareToken = $matchCase ? ($displayMap[$i] ?? $token) : $token;
                        $searchTerm = $matchCase ? $q : $searchLower;
                        if ($matchCase) {
                            $compareToken = preg_replace('/[^\w]/u', '', $compareToken);
						}
                        if ($compareToken === $searchTerm) {
                            $matchedPositions[] = $i;
						}
					}
                    break;
					
					// WORD FORM: Stem/lemma matching
					case 'word':
                   $searchBase = $matchCase ? $q : mb_strtolower($q, 'UTF-8');
					$stem = preg_replace('/(ay|aa|o|i|ka|ta|sha|ha|da|na)$/u', '', $searchBase);
                    foreach ($tokens as $i => $token) {
                        $tokenStem = preg_replace('/(ay|aa|o|i|ka|ta|sha|ha|da|na)$/u', '', $token);
                        if (mb_strlen($stem) >= 3 && mb_strpos($tokenStem, $stem) === 0) {
                            $matchedPositions[] = $i;
						}
					}
                    break;
					
					// PHRASE: Multi-word sequence
					case 'phrase':
                   $phraseTokens = corpusTokenize($q, !$matchCase);
                    $phraseLen = count($phraseTokens);
                    
                    for ($i = 0; $i <= count($tokens) - $phraseLen; $i++) {
                        $found = true;
                        for ($j = 0; $j < $phraseLen; $j++) {
                            $tokenToCompare = $matchCase ? preg_replace('/[^\w]/u', '', $displayMap[$i + $j] ?? '') : $tokens[$i + $j];
                            $phraseToCompare = $matchCase ? preg_replace('/[^\w]/u', '', $phraseTokens[$j]) : $phraseTokens[$j];
                            if ($tokenToCompare !== $phraseToCompare) {
                                $found = false;
                                break;
							}
						}
                        if ($found) {
                            // Mark first word of phrase as match position
                            $matchedPositions[] = $i;
						}
					}
                    break;
					
					// CHARACTER: Wildcard search
					case 'character':
                    $pattern = str_replace(['*', '?'], ['.*', '.'], preg_quote($q, '/'));
                    $pattern = $matchCase ? "/^$pattern$/u" : "/^$pattern$/iu";
                    
                    foreach ($tokens as $i => $token) {
                        $compareToken = $matchCase ? ($displayMap[$i] ?? $token) : $token;
                        if (preg_match($pattern, $compareToken)) {
                            $matchedPositions[] = $i;
						}
					}
                    break;
				}
				
				// Build KWIC lines for matched positions
				foreach (array_unique($matchedPositions) as $pos) {
					$leftTokens  = array_slice($tokens, max(0, $pos - $ctx_l), min($ctx_l, $pos));
					$rightTokens = array_slice($tokens, $pos + 1, $ctx_r);
					
					$left1Clean  = ($pos > 0) ? $tokens[$pos - 1] : '';
					$right1Clean = ($pos < count($tokens) - 1) ? $tokens[$pos + 1] : '';
					
					$kwicResults[] = [
                    'left'   => implode(' ', $leftTokens),
                    'node'   => $displayMap[$pos] ?? $tokens[$pos] ?? $q,
                    'right'  => implode(' ', $rightTokens),
                    'text'   => $item['text'],
                    'url'    => $item['url'],
                    'link'   => $item['link'],
                    'doc'    => $item['meta']['name'],
                    'lang'   => $item['meta']['language'],
                    'year'   => $item['meta']['year'],
                    'left1'  => $left1Clean,
                    'right1' => $right1Clean,
					];
				}
			}
			
			// Sort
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
		GLOBAL $pdo;
		$db = $pdo;
		$where = [];
		$params = [];
		
		if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }
		if ($year) { $where[] = "year = :year"; $params[':year'] = $year; }
		
		$whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";
		$stmt = $db->prepare("SELECT id, name, description, language,url,link, year FROM corpuses $whereSql");
		$stmt->execute($params);
		
		$results = [];
		while ($row = $stmt->fetch()) {
			$text = (strip_tags($row['name']) ?? '') . ' ' . (strip_tags($row['description']) ?? '');
			$results[] = [
            'doc_id' => $row['id'],
            'text'   => $text,
            'url' => $row['url'],
            'link' => $row['link'],
            'meta'   => [
			'name'     => $row['name'],
			'language' => $row['language'],
			'year'     => $row['year']
            ]
			];
		}
		return $results;
	}
	
	function corpusTokenize(string $text, bool $toLower = true): array {
    if ($toLower) {
        $text = mb_strtolower($text, 'UTF-8');
    }
    $words = preg_split('/[^\w]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    return array_values(array_filter($words, fn($w) => mb_strlen($w) >= 2));
}
?>