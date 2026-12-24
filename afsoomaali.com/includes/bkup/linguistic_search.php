<?php
/* Linguistic Search */

// ─── Parameters ─────────────────────────────────────────────────────────────
$simpleQuery = trim($_POST['simple_query'] ?? $_GET['simple'] ?? '');  
$phrase      = trim($_POST['in_phrase'] ?? $_GET['phrase'] ?? '');
$wordForm    = trim($_POST['in_word'] ?? $_GET['word_form'] ?? ''); 
$character   = trim($_POST['in_char'] ?? $_GET['character'] ?? '');
$matchCase   = $_POST['optradio'] ?? $_GET['match_case'] ?? ''; 
$lang        = $_GET['lang'] ?? '';
$year        = $_GET['year'] ?? '';
$searchType  = $_GET['search_type'] ?? 'token'; // token or document
$page        = max(1, (int)($_GET['page'] ?? 1));
$perPage     = 25;

$results = [];
$totalHits = 0;
$searchPerformed = ($simpleQuery || $phrase || $wordForm || $character);

try {
    $db = $pdo;
    $languages = $db->query("SELECT DISTINCT language FROM corpuses ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
    $years_list= $db->query("SELECT DISTINCT year FROM corpuses WHERE year!='' ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);

    if ($searchPerformed) {
        $texts = getCorpusTexts($lang ?: null, $year ?: null);
        
        // ═══ SEARCH LOGIC ═══════════════════════════════════════════════════
        
        foreach ($texts as $item) {
            $text = $item['text'];
            $tokens = corpusTokenize($text);
            $originalWords = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);
            
            $matched = false;
            $matchPositions = [];
            
            // ── 1. SIMPLE QUERY (exact word) ──────────────────────────────────
            if ($simpleQuery) {
                $searchWord = $matchCase ? $simpleQuery : mb_strtolower($simpleQuery, 'UTF-8');
                foreach ($tokens as $idx => $token) {
                    $compareToken = $matchCase ? $originalWords[$idx] ?? $token : $token;
                    if ($compareToken === $searchWord) {
                        $matched = true;
                        $matchPositions[] = $idx;
                    }
                }
            }
            
            // ── 2. PHRASE SEARCH (sequence of words) ──────────────────────────
            if ($phrase) {
                $phraseWords = $matchCase 
                    ? preg_split('/\s+/', $phrase, -1, PREG_SPLIT_NO_EMPTY)
                    : corpusTokenize($phrase);
                $phraseLen = count($phraseWords);
                
                for ($i = 0; $i <= count($tokens) - $phraseLen; $i++) {
                    $slice = array_slice($tokens, $i, $phraseLen);
                    if ($matchCase) {
                        $origSlice = array_slice($originalWords, $i, $phraseLen);
                        $origSlice = array_map(fn($w) => preg_replace('/[^\w]/u', '', $w), $origSlice);
                        if ($origSlice === $phraseWords) {
                            $matched = true;
                            for ($j = 0; $j < $phraseLen; $j++) $matchPositions[] = $i + $j;
                        }
                    } else {
                        if ($slice === $phraseWords) {
                            $matched = true;
                            for ($j = 0; $j < $phraseLen; $j++) $matchPositions[] = $i + $j;
                        }
                    }
                }
            }
            
            // ── 3. WORD FORM (stem/lemma matching - simplified) ───────────────
            if ($wordForm) {
                // Simple stemming: remove common Somali suffixes
                $stem = mb_strtolower($wordForm, 'UTF-8');
                // Remove suffixes like: -ay, -aa, -o, -i, -ka, -ta, -sha, -ha
                $stem = preg_replace('/(ay|aa|o|i|ka|ta|sha|ha|da|na)$/u', '', $stem);
                
                foreach ($tokens as $idx => $token) {
                    $tokenStem = preg_replace('/(ay|aa|o|i|ka|ta|sha|ha|da|na)$/u', '', $token);
                    if (mb_strlen($stem) >= 3 && mb_strpos($tokenStem, $stem) === 0) {
                        $matched = true;
                        $matchPositions[] = $idx;
                    }
                }
            }
            
            // ── 4. CHARACTER SEARCH (wildcard) ────────────────────────────────
            if ($character) {
                // Convert * and ? to regex
                $pattern = str_replace(['*', '?'], ['.*', '.'], preg_quote($character, '/'));
                $pattern = $matchCase ? "/^$pattern$/u" : "/^$pattern$/ui";
                
                foreach ($tokens as $idx => $token) {
                    $compareToken = $matchCase ? ($originalWords[$idx] ?? $token) : $token;
                    if (preg_match($pattern, $compareToken)) {
                        $matched = true;
                        $matchPositions[] = $idx;
                    }
                }
            }
            
            // ── Store results ─────────────────────────────────────────────────
            if ($matched) {
                if ($searchType === 'document') {
                    // Document-level: one result per document
                    $results[] = [
                        'doc_id'   => $item['doc_id'],
						'text'   	=> $item['text'],
                         'url'   	=> $item['url'],
                         'link'   	=> $item['link'],
                        'doc_name' => $item['meta']['name'],
                        'language' => $item['meta']['language'],
                        'year'     => $item['meta']['year'],
                        'text'     => mb_substr($text, 0, 300) . '...',
                        'matches'  => count($matchPositions),
                    ];
                } else {
                    // Token-level: one result per match (KWIC-style)
                    foreach (array_unique($matchPositions) as $pos) {
                        $leftStart = max(0, $pos - 5);
                        $leftTokens = array_slice($originalWords, $leftStart, $pos - $leftStart);
                        $rightTokens = array_slice($originalWords, $pos + 1, 5);
                        
                        $results[] = [
                            'doc_id'   => $item['doc_id'],
                            'text'   	=> $item['text'],
                            'url'   	=> $item['url'],
                            'link'   	=> $item['link'],
                            'doc_name' => $item['meta']['name'],
                            'language' => $item['meta']['language'],
                            'year'     => $item['meta']['year'],
                            'left'     => implode(' ', $leftTokens),
                            'node'     => $originalWords[$pos] ?? '',
                            'right'    => implode(' ', $rightTokens),
                        ];
                    }
                }
            }
        }
        
        $totalHits = count($results);
    }

} catch (Exception $e) {
    $dbError = $e->getMessage();
    $languages = $years_list = [];
}

$totalPages = max(1, ceil($totalHits / $perPage));
$page = min($page, $totalPages);
$pageResults = array_slice($results, ($page - 1) * $perPage, $perPage);

function buildUrl($params) {
    return '?' . http_build_query(array_merge($_GET, $params));
}

function corpusTokenize(string $text): array {
    $text = mb_strtolower($text, 'UTF-8');
    // Split on non-word characters
    $words = preg_split('/[^\w]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    // Filter: length >= 2
    return array_values(array_filter($words, fn($w) => mb_strlen($w) >= 2));
}


function getCorpusTexts(?string $lang = null, ?string $year = null): array {
	
   GLOBAL $pdo;
    $db = $pdo;
    $where = [];
    $params = [];
    
    if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }
    if ($year) { $where[] = "year = :year"; $params[':year'] = $year; }
    
    $whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";
    $stmt = $db->prepare("SELECT id, name, description, language,url,link year FROM corpuses $whereSql");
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

function countWordOccurrences(string $searchWord, ?string $lang = null, ?string $year = null): array {
    $texts = getCorpusTexts($lang, $year);
    $searchWord = mb_strtolower($searchWord, 'UTF-8');
    
    $tokenCount = 0;
    $docCount = 0;
    
    foreach ($texts as $item) {
        $tokens = corpusTokenize($item['text']);
        $foundInDoc = false;
        
        foreach ($tokens as $token) {
            if ($token === $searchWord) {
                $tokenCount++;
                $foundInDoc = true;
            }
        }
        
        if ($foundInDoc) $docCount++;
    }
    
    return [
        'token_count' => $tokenCount,
        'doc_count'   => $docCount,
    ];
}


function searchDocuments(string $query, ?string $lang = null, ?string $year = null): array {
	GLOBAL $pdo;
    $db = $pdo;
    $where = ["(name LIKE :q OR description LIKE :q2)"];
    $params = [':q' => "%$query%", ':q2' => "%$query%"];
    
    if ($lang) { $where[] = "language = :lang"; $params[':lang'] = $lang; }
    if ($year) { $where[] = "year = :year"; $params[':year'] = $year; }
    
    $whereSql = "WHERE " . implode(' AND ', $where);
    $stmt = $db->prepare("SELECT * FROM corpuses $whereSql ORDER BY id ASC");
    $stmt->execute($params);
    
    return $stmt->fetchAll();
}
?>
