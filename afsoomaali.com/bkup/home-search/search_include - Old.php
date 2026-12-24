<?php
	
	$searchTerm = '';
	$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
	$limit = 20;
	$offset = ($page - 1) * $limit;
	
	if (isset($_POST['submit_make_connco'])) {
		
		$type    = $_POST['optradio'] ?? 'simple';
		$simple  = trim($_POST['simple_query'] ?? '');
		$phrase  = trim($_POST['in_phrase'] ?? '');
		$word    = trim($_POST['in_word'] ?? '');
		$charVal = trim($_POST['in_char'] ?? '');
		
		switch ($type) {
			case 'simple': $searchTerm = $simple; break;
			case 'phrase': $searchTerm = $phrase; break;
			case 'word': $searchTerm = $word; break;
			case 'character': $searchTerm = $charVal; break;
		}
	}
	
	if (isset($_GET['search'])) {
		$searchTerm = trim($_GET['search']);
	}
	
	$totalPages = 0;
	$records = [];
	
	if (!empty($searchTerm)) {
		try {
			
			$sql = "SELECT COUNT(DISTINCT description) AS total_count FROM corpuses WHERE description REGEXP :word ";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
			'word' => '\\b' . preg_quote($searchTerm, '/') . '\\b'
			]);
			$result = $stmt->fetch();
			
			$countSql = "SELECT COUNT(DISTINCT description) as total 
			FROM corpuses 
			WHERE description REGEXP  :search";
			
			$stmt = $pdo->prepare($countSql);
			$stmt->execute(['search' => '\\b' . preg_quote($searchTerm, '/') . '\\b']); // Exact Search
			$totalRecords = $stmt->fetchColumn();
			
			$totalPages = ceil($totalRecords / $limit);
			
			// Fetch records
			$dataSql = "SELECT description, name, language, year, link, url
			FROM corpuses
			WHERE description REGEXP :search
			GROUP BY description, name, language, year, link, url
			ORDER BY MAX(id) DESC
			LIMIT :limit OFFSET :offset";
			
			$stmt = $pdo->prepare($dataSql);
			$stmt->bindValue(':search', '\\b' . preg_quote($searchTerm, '/') . '\\b', PDO::PARAM_STR); // Exact Search
			$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
			$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
			$stmt->execute();
			
			$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
			} catch (PDOException $e) {
			echo "Database error: " . $e->getMessage();
			exit;
		}
	}
	
	function Pagination($page, $totalPages, $searchTerm)
	{
		if ($totalPages <= 1) return; // No pagination needed
		
		// Safety check
		if ($page > $totalPages) {
			$page = $totalPages;
		}
		
		$range = 2; // how many pages to show before & after current page
		
		echo '<div class="col-lg-12 mt-3">';
		echo '<nav>';
		echo '<ul class="pagination justify-content-center">';
		
		// Previous Button
		$prev = $page - 1;
		echo '<li class="page-item ' . ($page <= 1 ? 'disabled' : '') . '">';
		echo '<a class="page-link" href="?search=' . urlencode($searchTerm) . '&page=' . $prev . '">Previous</a>';
		echo '</li>';
		
		// Page Number Logic
		$start = max(1, $page - $range);
		$end   = min($totalPages, $page + $range);
		
		if ($start > 1) {
			echo '<li class="page-item"><a class="page-link" href="?search=' . urlencode($searchTerm) . '&page=1">1</a></li>';
			if ($start > 2) {
				echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
			}
		}
		
		for ($i = $start; $i <= $end; $i++) {
			$active = ($i == $page) ? 'active' : '';
			echo '<li class="page-item ' . $active . '">';
			echo '<a class="page-link" href="?search=' . urlencode($searchTerm) . '&page=' . $i . '">' . $i . '</a>';
			echo '</li>';
		}
		
		if ($end < $totalPages) {
			if ($end < $totalPages - 1) {
				echo '<li class="page-item disabled"><span class="page-link">...</span></li>';
			}
			echo '<li class="page-item"><a class="page-link" href="?search=' . urlencode($searchTerm) . '&page=' . $totalPages . '">' . $totalPages . '</a></li>';
		}
		
		// Next Button
		$next = $page + 1;
		echo '<li class="page-item ' . ($page >= $totalPages ? 'disabled' : '') . '">';
		echo '<a class="page-link" href="?search=' . urlencode($searchTerm) . '&page=' . $next . '">Next</a>';
		echo '</li>';
		
		echo '</ul>';
		echo '</nav>';
		echo '</div>';
	}
	
?>
