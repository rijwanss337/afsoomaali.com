<?php
/* Advanced Search */
include_once 'admin/config.php';

// ── Get filter options from DB ──────────────────────────────────────────────
try {
    $db = $pdo;
    $languages  = $db->query("SELECT DISTINCT language FROM corpuses WHERE language!='' ORDER BY language")->fetchAll(PDO::FETCH_COLUMN);
    $years_list = $db->query("SELECT DISTINCT year FROM corpuses WHERE year!='' ORDER BY year DESC")->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $languages = $years_list = [];
    $dbError = $e->getMessage();
}

// ── Collect form inputs ─────────────────────────────────────────────────────
$q         = trim($_GET['q']       ?? '');
$qName     = trim($_GET['qname']   ?? '');
$qDesc     = trim($_GET['qdesc']   ?? '');
$lang      = $_GET['lang']   ?? '';
$year_from = $_GET['year_from'] ?? '';
$year_to   = $_GET['year_to']   ?? '';
$matchType = $_GET['match']  ?? 'any';  // any | all | exact | starts
$sortBy    = $_GET['sort']   ?? 'id';
$sortDir   = $_GET['dir']    ?? 'asc';
$page      = max(1,(int)($_GET['page'] ?? 1));
$perPage   = 10;

$allowedSort = ['id','name','language','year'];
if (!in_array($sortBy,$allowedSort)) $sortBy='id';
if (!in_array($sortDir,['asc','desc'])) $sortDir='asc';

$results=$total=$pmw = 0;
$results=[];
$searched = ($q!=='' || $qName!=='' || $qDesc!=='' || $lang!=='' || $year_from!=='' || $year_to!=='');

if ($searched) {
    try {
        $where  = [];
        $params = [];

        // ── General query (name OR description) ──
        if ($q !== '') {
            switch ($matchType) {
                case 'exact':  $pat = $q;        $like='=';  break;
                case 'starts': $pat = "$q%";     $like='LIKE'; break;
                case 'all':
                case 'any':
                default:       $pat = "%$q%";    $like='LIKE'; break;
            }
            if ($like === '=') {
                $where[]  = "(name = :q OR description = :q2)";
                $params[':q']  = $q;
                $params[':q2'] = $q;
            } else {
                $where[]  = "(name LIKE :q OR description LIKE :q2)";
                $params[':q']  = $pat;
                $params[':q2'] = $pat;
            }
        }

        // ── Name-only search ──
        if ($qName !== '') {
            $where[] = "name LIKE :qname";
            $params[':qname'] = "%$qName%";
        }

        // ── Description-only search ──
        if ($qDesc !== '') {
            $where[] = "description LIKE :qdesc";
            $params[':qdesc'] = "%$qDesc%";
        }

        // ── Language filter ──
        if ($lang !== '') {
            $where[] = "language = :lang";
            $params[':lang'] = $lang;
        }

        // ── Year range ──
        if ($year_from !== '') {
            $where[] = "year >= :yfrom";
            $params[':yfrom'] = $year_from;
        }
        if ($year_to !== '') {
            $where[] = "year <= :yto";
            $params[':yto'] = $year_to;
        }

        $whereSql = $where ? "WHERE ".implode(" AND ", $where) : "";
        $sql = "SELECT * FROM corpuses $whereSql ORDER BY $sortBy $sortDir";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $allResults = $stmt->fetchAll();
        $total      = count($allResults);
        $pmw        = $stats['total'] > 0 ? round($total / $stats['total'] * 1000000, 2) : 0;
        $results    = array_slice($allResults, ($page-1)*$perPage, $perPage);

    } catch (Exception $e) {
        $dbError = $e->getMessage();
    }
}

$totalPages = max(1, ceil($total/$perPage));

function advSortUrl($col) {
    global $sortBy, $sortDir;
    $p = $_GET;
    $p['sort'] = $col;
    $p['dir']  = ($sortBy===$col && $sortDir==='asc') ? 'desc' : 'asc';
    $p['page'] = 1;
    return '?'.http_build_query($p);
}
function advSortIcon($col) {
    global $sortBy, $sortDir;
    if ($sortBy !== $col) return '<i class="fas fa-sort" style="opacity:.35;font-size:.6rem;margin-left:3px"></i>';
    return $sortDir==='asc'
        ? '<i class="fas fa-sort-up" style="color:var(--primary);font-size:.6rem;margin-left:3px"></i>'
        : '<i class="fas fa-sort-down" style="color:var(--primary);font-size:.6rem;margin-left:3px"></i>';
}
?>
