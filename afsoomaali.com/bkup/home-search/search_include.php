<?php

	$page     = max(1, (int)($_GET['page'] ?? 1));
	$perPage  = 25;
	$lang     = $_GET['lang']  ?? null;
	$year     = $_GET['year']  ?? null;
	$sortBy   = $_GET['sort']  ?? 'id';
	$sortDir  = $_GET['dir']   ?? 'asc';
	$searchTerm = '';

	if (isset($_POST['submit_make_connco'])) {
		
		$type    = $_POST['optradio'] ?? 'simple';
		$simple  = trim($_POST['simple_query'] ?? '');
		$phrase  = trim($_POST['in_phrase'] ?? '');
		$word    = trim($_POST['in_word'] ?? '');
		$charVal = trim($_POST['in_char'] ?? '');
		
		switch ($type) {
			case 'simple':     $searchTerm = $simple; break;
			case 'phrase':     $searchTerm = $phrase; break;
			case 'word':       $searchTerm = $word; break;
			case 'character':  $searchTerm = $charVal; break;
		}
	}
	
	if (isset($_GET['search'])) {
		$searchTerm = trim($_GET['search']);
	}
	
	function searchDocuments(string $query, ?string $lang = null, ?string $year = null): array {
		global $pdo;
		
		if (!$query) return [];
		
		$where = ["(name LIKE :q OR description LIKE :q2)"];
		$params = [
        ':q'  => "%$query%",
        ':q2' => "%$query%"
		];
		
		if ($lang) {
			$where[] = "language = :lang";
			$params[':lang'] = $lang;
		}
		
		if ($year) {
			$where[] = "year = :year";
			$params[':year'] = $year;
		}
		
		$whereSql = "WHERE " . implode(' AND ', $where);
		
		$stmt = $pdo->prepare("SELECT * FROM corpuses $whereSql");
		$stmt->execute($params);
		
		return $stmt->fetchAll(PDO::FETCH_ASSOC);
	}
	
	function corpusTokenize(string $text): array {
		$text = mb_strtolower($text, 'UTF-8');
		$words = preg_split('/[^\p{L}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
		return array_values(array_filter($words, fn($w) => mb_strlen($w) >= 2));
	}
	
	function getCorpusTexts(?string $lang = null, ?string $year = null): array {
		global $pdo;
		
		$where = [];
		$params = [];
		
		if ($lang) {
			$where[] = "language = :lang";
			$params[':lang'] = $lang;
		}
		
		if ($year) {
			$where[] = "year = :year";
			$params[':year'] = $year;
		}
		
		$whereSql = $where ? "WHERE " . implode(' AND ', $where) : "";
		
		$stmt = $pdo->prepare("SELECT id, name, description, language, year FROM corpuses $whereSql");
		$stmt->execute($params);
		
		$results = [];
		
		while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
			$text = (strip_tags($row['name']) ?? '') . ' ' . (strip_tags($row['description']) ?? '');
			
			$results[] = [
            'doc_id' => $row['id'],
            'text'   => $text,
            'meta'   => $row
			];
		}
		
		return $results;
	}
	
	function countWordOccurrences(string $searchWord, ?string $lang = null, ?string $year = null): array {
		
		if (!$searchWord) {
			return ['token_count' => 0, 'doc_count' => 0];
		}
		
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

	function renderPagination(int $total, int $page, int $perPage, array $extraParams = []) {
		
		$totalPages = max(1, ceil($total / $perPage));
		if ($totalPages <= 1) return;
		echo '<div class="col-lg-12 mt-3">';
		echo '<nav class="pagination">';
		
		$base = array_merge($_GET, $extraParams);
		
		if ($page > 1) {
			$base['page'] = 1;
			echo '<a href="?' . http_build_query($base) . '" class="page-link">«</a>';
			
			$base['page'] = $page - 1;
			echo '<a href="?' . http_build_query($base) . '" class="page-link">‹</a>';
		}
		
		for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++) {
			$base['page'] = $i;
			$active = $i == $page ? 'active' : '';
			echo '<a href="?' . http_build_query($base) . '" class="page-link ' . $active . '">' . $i . '</a>';
		}
		
		if ($page < $totalPages) {
			$base['page'] = $page + 1;
			echo '<a href="?' . http_build_query($base) . '" class="page-link">›</a>';
			
			$base['page'] = $totalPages;
			echo '<a href="?' . http_build_query($base) . '" class="page-link">»</a>';
		}
		
		echo '<span class="page-info">';
		echo ' Showing ' . (($page - 1) * $perPage + 1);
		echo ' - ' . min($page * $perPage, $total);
		// echo ' of ' . number_format($total);
		echo '</span>';
		
		echo '</nav>';
		echo '</div>';
	}
	
	$allResults = searchDocuments($searchTerm, $lang, $year);
	$total = count($allResults);
	
	usort($allResults, function($a, $b) use ($sortBy, $sortDir) {
		
		$cmp = match ($sortBy) {
			'name'     => strcasecmp($a['name'], $b['name']),
			'language' => strcasecmp($a['language'], $b['language']),
			'year'     => strcmp($a['year'], $b['year']),
			default    => $a['id'] <=> $b['id'],
		};
		
		return $sortDir === 'asc' ? $cmp : -$cmp;
	});
	
	$results = array_slice($allResults, ($page - 1) * $perPage, $perPage);
	
	$counts = countWordOccurrences($searchTerm, $lang, $year);
	$tokenCount = $counts['token_count'];
?>
