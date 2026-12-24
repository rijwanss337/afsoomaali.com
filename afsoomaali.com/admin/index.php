<?php

require_once __DIR__ . '/config.php';

if(!isset($_SESSION['user_name']) && !isset($_SESSION['user_id'])){
    header('Location: login.php');
    exit();
}

$url = $_GET['url'] ?? 'dashboard';
$page_file = __DIR__ . "/pages/" . $url . ".php";
$allowed_pages = ['dashboard','corpora','add_corpus','users','change_pass','about_us','about_corpus','user_guide','contact_us','seo','seo_guide','seo_list','our_partners','blog','blog_list','preferences','get_in_touch'];
if(in_array($url, $allowed_pages) && file_exists($page_file)){
    include $page_file;
} else {
    echo "404 Page Not Found";
}

?>
