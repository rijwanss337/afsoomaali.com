<?php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
// error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
define('BASE_URL', rtrim($protocol . $host . $script, '/') . '/');
define('ROOT_PATH', realpath(dirname(__FILE__)));

define('DB_HOST', 'localhost');
define('DB_NAME', 'afsoomaali');
define('DB_USER', 'root');
define('DB_PASS', '');


try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       
        PDO::ATTR_EMULATE_PREPARES   => false,                 
    ]);

} catch (PDOException $e) {
    die("Database connection failed.");
}


// ─── Corpus Stats (cached in session) ────────────────────────────────────
function getCorpusStats(): array {
    if (isset($_SESSION['corpus_stats'])) return $_SESSION['corpus_stats'];
    try {
		GLOBAL $pdo;
        $db = $pdo;
        $total  = $db->query("SELECT COUNT(*) FROM corpuses")->fetchColumn();
        $langs  = $db->query("SELECT COUNT(DISTINCT language) FROM corpuses")->fetchColumn();
        $years  = $db->query("SELECT COUNT(DISTINCT year) FROM corpuses")->fetchColumn();
        $_SESSION['corpus_stats'] = [
            'total'     => (int)$total,
            'languages' => (int)$langs,
            'years'     => (int)$years,
        ];
    } catch (Exception $e) {
        $_SESSION['corpus_stats'] = ['total'=>0,'languages'=>0,'years'=>0];
    }
    return $_SESSION['corpus_stats'];
}

header("X-Frame-Options: SAMEORIGIN");
header("X-XSS-Protection: 1; mode=block");
header("X-Content-Type-Options: nosniff");

?>

