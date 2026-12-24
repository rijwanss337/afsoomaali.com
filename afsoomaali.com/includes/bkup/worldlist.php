<?php
/* Word List */
include_once 'admin/config.php';

$lang    = $_GET['lang']   ?? '';
$year    = $_GET['year']   ?? '';
$sortBy  = $_GET['sort']   ?? 'id';
$sortDir = $_GET['dir']    ?? 'asc';
$page    = max(1,(int)($_GET['page'] ?? 1));
$perPage = (int)($_GET['per_page'] ?? 10);
if (!in_array($perPage,[10,25,50,100])) $perPage=10;

$allowedSort=['id','name','language','year','created_at'];
if(!in_array($sortBy,$allowedSort)) $sortBy='id';
if(!in_array($sortDir,['asc','desc'])) $sortDir='asc';

try {
    $db = $pdo;
    $languages = $db->query("SELECT DISTINCT language FROM corpuses ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
    $years_list= $db->query("SELECT DISTINCT year FROM corpuses WHERE year!='' ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);

    $where=[]; $params=[];
    if ($lang) { $where[]="language=:lang"; $params[':lang']=$lang; }
    if ($year) { $where[]="year=:year";     $params[':year']=$year; }
    $whereSql = $where ? "WHERE ".implode(' AND ',$where) : "";

    $total = $db->prepare("SELECT COUNT(*) FROM corpuses $whereSql");
    $total->execute($params);
    $total = (int)$total->fetchColumn();

    $totalPages = max(1,ceil($total/$perPage));
    $page = min($page,$totalPages);

    $stmt = $db->prepare("SELECT * FROM corpuses $whereSql ORDER BY $sortBy $sortDir LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', ($page-1)*$perPage, PDO::PARAM_INT);
    foreach ($params as $k=>$v) $stmt->bindValue($k,$v);
    $stmt->execute();
    $rows = $stmt->fetchAll();

} catch (Exception $e) {
    $dbError=$e->getMessage();
    $rows=[]; $total=0; $totalPages=1;
    $languages=$years_list=[];
}

function wlSortUrl($col) {
    global $sortBy,$sortDir;
    $p=$_GET; $p['sort']=$col;
    $p['dir'] = ($sortBy===$col && $sortDir==='asc') ? 'desc' : 'asc';
    $p['page']=1;
    return '?'.http_build_query($p);
}
function wlSortIcon($col) {
    global $sortBy,$sortDir;
    if ($sortBy!==$col) return '<i class="fas fa-sort" style="opacity:.3;font-size:.6rem;margin-left:3px"></i>';
    return $sortDir==='asc'
        ? '<i class="fas fa-sort-up" style="color:var(--primary);font-size:.6rem;margin-left:3px"></i>'
        : '<i class="fas fa-sort-down" style="color:var(--primary);font-size:.6rem;margin-left:3px"></i>';
}
?>