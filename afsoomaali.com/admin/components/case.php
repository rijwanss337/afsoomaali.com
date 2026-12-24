<?php
	Include_once ('../config.php');
	Include_once ('../class/RoutLine.php');
	$action = $_POST['action'];
	switch($action){
		case 'login':
		$obj = new RoutLine($_POST,$pdo);
		break;
		case 'add_user':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_user();
		break;
		case 'update_user':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->update_user();
		break;
		case 'delete_usr':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_usr();
		break;
		case 'get_usr_info':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->get_usr_info();
		break;
		case 'add_corpus':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_corpus();
		break;
		case 'update_corpus':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->update_corpus();
		break;
		case 'delete_corpus':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_corpus();
		break;
		case 'status_change':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->status_change();
		break;
		case 'add_update_about':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_update_about_us_and_corpus();
		break;
		case 'contact_us':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->contact_us();
		break;
		case 'add_seo':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_seo();
		break;
		case 'update_seo':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->update_seo();
		break;
		case 'delete_seo':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_seo();
		break;
		case 'import_file':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->import_file_data($_FILES);
		break;
		case 'change_logo':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->change_logo($_FILES);
		break;
		case 'change_favicon':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->change_favicon($_FILES);
		break;
		case 'change_pwd_pic':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->change_pwd_pic($_FILES);
		break;
		case 'add_partner':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_partner($_FILES);
		break;
		case 'delete_partner':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_partner();
		break;
		case 'get_perent_info':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->get_perent_info();
		break;
		case 'update_partner':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->update_partner($_FILES);
		break;
		case 'show_hide_partner':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->show_hide_partner();
		break;
		case 'add_blog':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->add_blog($_FILES);
		break;
		case 'update_blog':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->update_blog($_FILES);
		break;
		case 'delete_blog':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_blog();
		break;
		case 'get_info_email':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->get_info_email();
		break;
		case 'delete_email':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->delete_email();
		break;
		case 'settings':
		$obj = new RoutLine($_POST,$pdo,false);
		$obj->settings();
		break;
	}	