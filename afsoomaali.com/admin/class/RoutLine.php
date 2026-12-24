<?php
	
	Class RoutLine{
		public $db_connect;
		public $data; 
		public function __construct($inputData,$db_connect=null,$run=true) {
			$this->data = $inputData;
			$this->db_connect=$db_connect;
			
			if ($run){
				$this->doLogin();
			}
		}
		
		private function doLogin() {
			$username= $this->data['username'];
			$password= $this->data['password'];
			
			$stmt = $this->db_connect->prepare("SELECT * FROM users WHERE username = ?");
			$stmt->execute([$username]);
			$user = $stmt->fetch();
			if($user && password_verify($password, $user['password'])){
				$_SESSION['user_id'] = $user['id'];
				$_SESSION['user_name'] = $user['name'];
				echo json_encode(['status'=>'success', 'message'=>'Login successful! Redirecting...']);
				} else {
				echo json_encode(['status'=>'error', 'message'=>'Invalid username or password']);
			}
		}
		
		public function add_user() {
			$name= $this->data['name'];
			$username= $this->data['username'];
			$password= password_hash($this->data['password'], PASSWORD_DEFAULT);
			
			try {
				$sql = "INSERT INTO users (name, username, password, status, created_at) VALUES (:name, :username, :password, :status, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':name' => $name,
				':username' => $username,
				':password' => $password,
				':status' => 'active'
				]);
				
				echo json_encode(['status'=>'success', 'message'=>'new user added successful...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'This user - '.$username.' Already exist']);
			}
		}
		
		public function update_user(){
			print_r($this->data);
			exit;
			$id		=	$this->data['update_id'];
			$npwd	= 	password_hash($this->data['npwd'], PASSWORD_DEFAULT);
			$stmt 	= 	$this->db_connect->prepare("UPDATE users SET password = :npwd  WHERE id = :id");
			$stmt->bindParam(':npwd', $npwd);
			$stmt->bindParam(':id', $id);
			if ($stmt->execute()) {
				echo json_encode(['status'=>'success', 'message'=>'Password successfully changed..!']);
				} else {
				echo json_encode(['status'=>'error', 'message'=>'Error updating status!']);
			}
		}
		
		public function delete_usr(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM users WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				echo json_encode(['status'=>'success', 'message'=>'User deleted!']);
			}
		}
		
		public function get_usr_info(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("SELECT * FROM users WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute(); 
				$records = $stmt->fetch(PDO::FETCH_ASSOC);
				echo json_encode(['status'=>'success', 'message'=>$records]);
			}
		}
		
		public function status_change(){
			$id = $this->data['id'];
			$stmt = $this->db_connect->prepare("UPDATE users
			SET status = CASE
			WHEN status = 'active' THEN 'deactive'
			WHEN status = 'deactive' THEN 'active'
			END
			WHERE id = :id");
			$stmt->bindParam(':id', $id);
			if ($stmt->execute()) {
				$stmt = $this->db_connect->prepare("SELECT * FROM users WHERE id = ?");
				$stmt->execute([$id]);
				$user = $stmt->fetch();
				echo json_encode(['status'=>'success', 'message'=>$user['status'],'id'=>$id]);
				} else {
				echo json_encode(['status'=>'error', 'message'=>'Error updating status!']);
			}
		}
		
		private function change_profile_pic($file_data,$id){
			if(isset($file_data['pic']) && $file_data['pic']['error'] == 0) {
				$filePath = $file_data['pic']['tmp_name'];
				$fileName = $file_data['pic']['name'];
				$allowed_ext = ['jpg','jpeg','png'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				if(!in_array($extension, $allowed_ext)){
					echo json_encode(["status" => "error","message" => "Only JPG, JPEG, PNG files allowed."]);
					exit;
				}
				list($width, $height) = getimagesize($filePath);
				if($width != 200 || $height != 200){
					echo json_encode(["status" => "error","message" => "pic size must be exactly 200x200 pixels."]);
					exit;
				}
				
				$new_name   = $id.".jpg";
				$admin_path = "../assets/img/profile/" . $new_name;
				
				if(move_uploaded_file($filePath, $admin_path)){
					echo json_encode(["status" => "success","message" => "Pic Changed successfully!"]);
					exit;
					
					} else {
					echo json_encode(["status" => "error","message" => "File upload failed."]);
					exit;
				}
				
			}
		}
		
		public function change_pwd_pic($file_data){
			$id		=	$this->data['update_id'];
			$this->change_profile_pic($file_data,$id);
			$npwd	= 	password_hash($this->data['npwd'], PASSWORD_DEFAULT);
			$stmt 	= 	$this->db_connect->prepare("UPDATE users SET password = :npwd  WHERE id = :id");
			$stmt->bindParam(':npwd', $npwd);
			$stmt->bindParam(':id', $id);
			if ($stmt->execute()) {
				echo json_encode(['status'=>'success', 'message'=>'Password successfully changed..!']);
				} else {
				echo json_encode(['status'=>'error', 'message'=>'Error updating status!']);
			}
		}
		
		public function add_corpus() {
			$name=$this->data['corpus_name'];
			$lang=$this->data['language'];
			$year=$this->data['year'];
			$desc=$this->data['description'];
			
			try {
				$sql = "INSERT INTO corpuses (name, language, year, description, created_at, updated_at) VALUES (:name, :language, :year, :description, NOW(), NOW())";
				
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':name' => $name,
				':language' => $lang,
				':year' => $year,
				':description' => $desc
				]);
				
				echo json_encode(['status'=>'success', 'message'=>'Insert successful...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'Duplicate entry '.$name.' for key corpuses_name_unique']);
			}
		}
		public function update_corpus(){
			$id = $this->data['update_id'] ?? '';          
			$name = $this->data['corpus_name'] ?? '';
			$description = $this->data['description'] ?? '';
			$year = $this->data['year'] ?? date("Y");
			$lang = $this->data['language'] ?? '';
			
			if ($id) {
				$stmt = $this->db_connect->prepare("UPDATE corpuses SET name = :name,language= :lang, description = :desc, year = :year WHERE id = :id");
				$stmt->bindParam(':name', $name);
				$stmt->bindParam(':lang', $lang);
				$stmt->bindParam(':desc', $description);
				$stmt->bindValue(':year', date("M")."-".$year);
				$stmt->bindParam(':id', $id);
				
				if ($stmt->execute()) {
					echo json_encode(['status'=>'success', 'message'=>'Record updated successfully!']);
					} else {
					echo json_encode(['status'=>'error', 'message'=>'Error updating record!']);
				}
			}
		}
		
		public function delete_corpus(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM corpuses WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				echo json_encode(['status'=>'success', 'message'=>'Record deleted!']);
			}
		}
		
		private function Get_Url_Link($rawData){
			preg_match('/url="([^"]+)"/', $rawData, $matches);
			if(isset($matches[1])) {
				
				$fullUrl = $matches[1];          // Full URL
				$parsed = parse_url($fullUrl);   // URL breakdown
				$domain = $parsed['host'];       // Only domain
				$url_link = array('link'=>$fullUrl, 'url'=> $domain); 
			} 
			return $url_link;
		}
		
		public function import_file_data($file_data){
			if(isset($file_data['file']) && $file_data['file']['error'] == 0) {
				$filePath = $file_data['file']['tmp_name'];
				$fileName = $file_data['file']['name'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				switch($extension){
					case 'txt': $this->import_csv($filePath);
					break;
					case 'docx': $this->import_docx($filePath);
					break;
				}
				
			}
		}
		
		private function import_csv($file){
			$rawData = file_get_contents($file); 
			preg_match_all('/<doc.*?<\/doc>/si', $rawData, $matches);
			$url_link = $this->Get_Url_Link($rawData);
			$docsArray = $matches[0];
			foreach ($docsArray as $key=>$line) {
				$this->txt_docx_data_import($line,$key,$url_link);
			}
		}
		
		private function import_docx($filename){
			$striped_content = '';
			$content = '';
			
			if(!$filename || !file_exists($filename)) return false;
			
			$zip = new ZipArchive;
			if ($zip->open($filename) === TRUE) {
				$index = $zip->locateName("word/document.xml");
				
				if ($index !== false) {
					$content = $zip->getFromIndex($index);
				}
				
				$zip->close();
				} else {
				return false;
			}
			
			if(empty($content)) return false;
			
			$content = str_replace('</w:r></w:p></w:tc><w:tc>', " ", $content);
			$content = str_replace('</w:r></w:p>', "\r\n", $content);
			$content = strip_tags($content);  
			$content = html_entity_decode($content); 
			preg_match_all('/<doc.*?<\/doc>/si', $content, $matches);
			$docsArray = $matches[0];
			$url_link = $this->Get_Url_Link($rawData);
			foreach ($docsArray as $key=>$line) {
				$this->txt_docx_data_import($line,$key,$url_link);
			}
			
		}
		
		private function txt_docx_data_import($line,$key,$url_link){
			if (!empty($line)) {
				
				$name = $key.'-imported-file-'.time();
				$desc = $line;
				$year = date("M")."-".date("Y");
				$url  = $url_link['url'];
				$link = $url_link['link'];
				
				try {
					$sql = "INSERT INTO corpuses (name, language, year, description,link,url, created_at, updated_at) VALUES (:name, :language, :year, :description,:link,:url, NOW(), NOW())";
					
					$stmt = $this->db_connect->prepare($sql);			
					$stmt->execute([
					':name' => $name,
					':language' => "Somali",
					':year' => $year,
					':description' => $desc,
					':link' => $link,
					':url' => $url
					]);
					
					echo json_encode(['status'=>'success', 'message'=>'Import successful...']);
					}catch (PDOException $e) {
					echo json_encode(['status'=>'error', 'message'=>'Duplicate entry '.$name.' for key corpuses_name_unique']);
				}
			}
		}
		
		private function import_csv_old($file){
			$lines = file($file);
			foreach ($lines as $line) {
				$cleanData = strip_tags($line);
				$cleanData = trim($cleanData);
				$this->txt_docx_data_import($cleanData);
			}
		}
		
		private function import_docx_old($filename){
			$striped_content = '';
			$content = '';
			
			if(!$filename || !file_exists($filename)) return false;
			
			$zip = new ZipArchive;
			if ($zip->open($filename) === TRUE) {
				$index = $zip->locateName("word/document.xml");
				
				if ($index !== false) {
					$content = $zip->getFromIndex($index);
				}
				
				$zip->close();
				} else {
				return false;
			}
			
			if(empty($content)) return false;
			
			$content = str_replace('</w:r></w:p></w:tc><w:tc>', " ", $content);
			$content = str_replace('</w:r></w:p>', "\r\n", $content);
			$content = strip_tags($content); // remove remaining tags
			$content = html_entity_decode($content); // convert &amp; etc.
			
			if($striped_content !== false) {
				// $lines =   preg_split('/\.\s*/', $striped_content);
				$lines = preg_split('/\r\n|\r|\n/', $content);
				foreach ($lines as $line) {
					$cleanData = strip_tags($line);
					$cleanData = trim($cleanData);
					$this->txt_docx_data_import($cleanData);
				}
			}
		}
		
		private function txt_docx_data_import_old($line){
			
			if (!empty($line)) {
				$parts = str_replace(":-",":", $line);
				$parts = explode(":-", $line);
				
				if (count($parts) == 2) {	
					$name = strip_tags(trim($parts[0]));
					$desc = strip_tags(trim($parts[1]));
					
					$year = date("M")."-".date("Y");
					
					try {
						$sql = "INSERT INTO corpuses (name, language, year, description, created_at, updated_at) VALUES (:name, :language, :year, :description, NOW(), NOW())";
						
						$stmt = $this->db_connect->prepare($sql);			
						$stmt->execute([
						':name' => $name,
						':language' => "Somali",
						':year' => $year,
						':description' => $desc
						]);
						
						echo json_encode(['status'=>'success', 'message'=>'Import successful...']);
						}catch (PDOException $e) {
						echo json_encode(['status'=>'error', 'message'=>'Duplicate entry '.$name.' for key corpuses_name_unique']);
					}
				} 
			}
		}
		
		
		public function add_update_about_us_and_corpus() {
			$description=$this->data['description'];
			$update_id=$this->data['update_id'];
			
			if($update_id!=''){
				try {					
					$stmt = $this->db_connect->prepare("UPDATE about SET description = :desc, update_at = NOW() WHERE id = :id");
					$stmt->bindParam(':desc', $description);
					$stmt->bindParam(':id', $update_id);
					if ($stmt->execute()) {
						echo json_encode(['status'=>'success', 'message'=>'Record updated successfully!']);
						} else {
						echo json_encode(['status'=>'error', 'message'=>'Error updating record!']);
					}
					}catch (PDOException $e) {
					echo json_encode(['status'=>'error', 'message'=>'Something Error, Please connect with your Developer Team']);
				}
				} else if($update_id==''){
				$this->add_about_us_and_corpus($description);
			}
		}
		
		private function add_about_us_and_corpus($description) {
			$desc=$this->data['description'];
			try {
				$sql = "INSERT INTO corpuses (name, description, updated_at) VALUES (:name, :description, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':name' => "About Us",
				':description' => $desc
				]);
				echo json_encode(['status'=>'success', 'message'=>'Added successful...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'Duplicate entry for About Description']);
			}
		}
		
		public function contact_us() {
			
			$phone			=	$this->data['phone'];
			$alter_phone	=	$this->data['alter_phone'];
			$email			=	$this->data['email'];
			$website		=	$this->data['website'];
			$address_link	=	$this->data['address_link'];
			$address		=	$this->data['address'];
			$update_id		=	$this->data['update_id'];
			
			if($update_id!=''){
				
				try {					
					$stmt = $this->db_connect->prepare("UPDATE contact SET phone = :phone, alter_phone = :alter_phone, email = :email,website=:website, address = :address, address_link = :address_link, updated_at = NOW() WHERE id = :id");
					$stmt->bindParam(':phone', $phone);
					$stmt->bindParam(':alter_phone', $alter_phone);
					$stmt->bindParam(':email', $email);
					$stmt->bindParam(':website', $website);
					$stmt->bindParam(':address_link', $address_link);
					$stmt->bindParam(':address', $address);
					$stmt->bindParam(':id', $update_id);
					if ($stmt->execute()) {
						echo json_encode(['status'=>'success', 'message'=>'Contact page updated successfully!']);
						exit;
						} else {
						echo json_encode(['status'=>'error', 'message'=>'Error updating record!']);
						exit;
					}
					}catch (PDOException $e) {
					echo json_encode(['status'=>'error', 'message'=>'Something Error, Please connect with your Developer Team']);
				}
				} else if($update_id==''){
				$this->insert_contact_us();
			}
		}
		
		private function insert_contact_us() {
			
			$phone			=	$this->data['phone'];
			$alter_phone	=	$this->data['alter_phone'];
			$email			=	$this->data['email'];
			$website		=	$this->data['website'];
			$address_link	=	$this->data['address_link'];
			$address		=	$this->data['address'];			
			try {
				$sql = "INSERT INTO contact (phone, alter_phone,email,website,address,address_link, updated_at) VALUES (:phone, :alter_phone,:email,:website,:address,:address_link, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':phone' => $phone,
				':alter_phone' => $alter_phone,
				':email' => $email,
				':website' => $website,
				':address_link' => $address_link,
				':address' => $address
				]);
				echo json_encode(['status'=>'success', 'message'=>'Contact successful updated...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'Duplicate entry ....']);
			}
		}
		
		private function seo_validation(){
			$fields = [
			'slug' => htmlspecialchars($this->data['slug']),
			'meta_title' => htmlspecialchars($this->data['meta_title']),
			'meta_description' => htmlspecialchars($this->data['meta_description']),
			'meta_keywords' => htmlspecialchars($this->data['meta_keywords']),
			'content' => htmlspecialchars($this->data['content'])
			];
			$empty_fields = [];
			
			foreach ($fields as $key => $value) {
				if (trim($value) === '') { 
					$empty_fields[] = $key;
				}
			}
			if (!empty($empty_fields)) {
				echo json_encode(['status'=>'error', 'message'=> "These fields are Blank: " . ucwords(implode(', ', str_replace("_"," ",$empty_fields))).".  <br> Please fill-Up all fields.."]);
				exit; 
			}
		}
		
		private function validate_php_url($url) {
			if (!filter_var($url, FILTER_VALIDATE_URL)) {
				echo json_encode(['status'=>'warning', 'message'=>'Invalid URL. Please correct url. Example : http://yourwebsite.com/contact_us.php']);
				exit; 
			}
			$path = parse_url($url, PHP_URL_PATH);
			if (substr($path, -4) !== '.php') {
				echo json_encode(['status'=>'warning', 'message'=>'Invalid URL. Please put filename with <b>.php</b> extension in url. Example : http://yourwebsite.com/contact_us.php']);
				exit;  
			}
			return true; 
		}
		
		private function create_slug($string) {
			$slug = strtolower($string);
			$slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
			$slug = preg_replace('/[\s-]+/', '-', $slug);
			$slug = trim($slug, '-');
			return $slug;
		}
		
		private function ensure_comma_separated($string) {
			if (strpos($string, ',') !== false) {
				return $string;
			}
			if (strpos($string, ' ') !== false) {
				$string = str_replace(' ', ',', $string);
			}
			return $string;
		}
		private function file_name_by_url($file_name){
			$path = parse_url($file_name, PHP_URL_PATH);
			return basename($path);
		}
		
		public function add_seo(){
			$this->seo_validation();
			$this->validate_php_url($this->data['page_link']);
			
			$page_name 			= $this->data['page_name'];
			$file_name 			= $this->file_name_by_url($this->data['page_link']);
			$page_link 			= $this->data['page_link'];
			$slug 				= $this->create_slug($_POST['slug']);
			$meta_title 		= htmlspecialchars($_POST['meta_title']);
			$meta_description 	= htmlspecialchars($_POST['meta_description']);
			$meta_keywords 		= $this->ensure_comma_separated($_POST['meta_keywords']);
			$content 			= htmlspecialchars($_POST['content']);
			
			try {
				$sql = "INSERT INTO pages (page_name,file_name,page_link,slug,meta_title,meta_description,meta_keywords,content,created_at) VALUES (:page_name,:file_name,:page_link,:slug,:meta_title,:meta_description,:meta_keywords,:content, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':page_name' 		=> $page_name,
				':file_name' 		=> $file_name,
				':page_link' 		=> $page_link,
				':slug' 			=> $slug,
				':meta_title' 		=> $meta_title,
				':meta_description' => $meta_description,
				':meta_keywords' 	=> $meta_keywords,
				':content' 			=> $content
				]);
				echo json_encode(['status'=>'success', 'message'=>'pages successful SEO...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'Duplicate entry ....'.$e]);
			}
		}
		
		public function update_seo(){
			$this->seo_validation();
			$this->validate_php_url($this->data['page_link']);
			
			$id = $this->data['update_id'] ?? '';          
			$page_name 			= $this->data['page_name'];
			$file_name 			= $this->file_name_by_url($this->data['page_link']);
			$page_link 			= $this->data['page_link'];
			$slug 				= $this->create_slug($_POST['slug']);
			$meta_title 		= htmlspecialchars($_POST['meta_title']);
			$meta_description 	= htmlspecialchars($_POST['meta_description']);
			$meta_keywords 		= $this->ensure_comma_separated($_POST['meta_keywords']);
			$content 			= htmlspecialchars($_POST['content']);
			
			if ($id) {
				$stmt = $this->db_connect->prepare("UPDATE pages SET page_name = :page_name,file_name = :file_name,page_link= :page_link, slug = :slug, meta_title = :meta_title,meta_description= :meta_description, meta_keywords=:meta_keywords,content=:content,updated_at = NOW()  WHERE id = :id");
				$stmt->bindParam(':page_name', $page_name);
				$stmt->bindParam(':file_name', $file_name);
				$stmt->bindParam(':page_link', $page_link);
				$stmt->bindParam(':slug', $slug);
				$stmt->bindParam(':meta_title', $meta_title);
				$stmt->bindParam(':meta_description', $meta_description);
				$stmt->bindParam(':meta_keywords', $meta_keywords);
				$stmt->bindParam(':content', $content);
				$stmt->bindParam(':id', $id);
				
				if ($stmt->execute()) {
					echo json_encode(['status'=>'success', 'message'=>'Record updated successfully!']);
					} else {
					echo json_encode(['status'=>'error', 'message'=>'Error updating record!']);
				}
			}
		}
		
		public function delete_seo(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM pages WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				echo json_encode(['status'=>'success', 'message'=>'Record deleted!']);
			}
		}
		
		private function upload_partner_company_img($file_data,$image_name){
			if(isset($file_data['logo']) && $file_data['logo']['error'] == 0) {
				$filePath = $file_data['logo']['tmp_name'];
				$fileName = $file_data['logo']['name'];
				$allowed_ext = ['jpg','jpeg','png'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				if(!in_array($extension, $allowed_ext)){
					echo json_encode(["status" => "error","message" => "Only JPG, JPEG, PNG files allowed."]);
					exit;
				}
				
				$new_name   = $image_name.".png";
				$profile_path = "../assets/img/partners/" . $new_name;
				
				if(move_uploaded_file($filePath, $profile_path)){
					echo json_encode(["status" => "success","message" => "Image uploaded successfully!"]);
					exit;
					
					} else {
					echo json_encode(["status" => "error","message" => "File upload failed."]);
					exit;
				}
				
			}
		}
		
		public function add_partner($file_data){
			$filePath = $file_data['logo']['tmp_name'];
			$title 			= $this->data['company_name'];
			$description 	= htmlspecialchars($_POST['description']);
			list($width, $height) = getimagesize($filePath);
			// if($width !=96  || $height != 53){
			// echo json_encode(["status" => "warning","message" => "Image size must be exactly 96x53 pixels."]);
			// exit;
			// }
			
			try {
				$sql = "INSERT INTO partners (title,short_description,created_at) VALUES (:title,:description, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':title' 			=> $title,
				':description' 		=> $description
				]);
				$image_name = $this->db_connect->lastInsertId();
				$this->upload_partner_company_img($file_data,$image_name);
				echo json_encode(['status'=>'success', 'message'=>'Added Partner successfully...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>'Duplicate entry ....'.$title]);
			}	
		}
		
		public function delete_partner(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM partners WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				unlink("../assets/img/partners/" . $id.".png");
				echo json_encode(['status'=>'success', 'message'=>'Record deleted!']);
			}
		}
		
		public function get_perent_info(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("SELECT * FROM partners WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute(); 
				$records = $stmt->fetch(PDO::FETCH_ASSOC);
				echo json_encode(['status'=>'success', 'message'=>$records]);
			}
		}
		
		public function update_partner($file_data){
			$file_data['logo'] = $file_data['clogo'];
			unset($file_data['clogo']);
			$filePath 	= $file_data['clogo']['tmp_name'];
			$updateid 	= $this->data['updateid'];
			
			// list($width, $height) = getimagesize($filePath);
			// if($width !=96  || $height != 53){
			// echo json_encode(["status" => "warning","message" => "Image size must be exactly 96x53 pixels."]);
			// exit;
			// }
			
			$image_name = $updateid;
			$this->upload_partner_company_img($file_data,$image_name);
		}
		
		public function show_hide_partner(){
			$show_hide=$this->data['show_hide'];
			if(isset($show_hide)) {
				$status = $show_hide;
				$stmt = $this->db_connect->prepare("UPDATE partners SET show_hide = :status");
				$stmt->execute(['status' => $status]);
			}
		}
		
		public function change_logo($file_data){
			if(isset($file_data['logo']) && $file_data['logo']['error'] == 0) {
				$filePath = $file_data['logo']['tmp_name'];
				$fileName = $file_data['logo']['name'];
				$allowed_ext = ['jpg','jpeg','png'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				if(!in_array($extension, $allowed_ext)){
					echo json_encode(["status" => "error","message" => "Only JPG, JPEG, PNG files allowed."]);
					exit;
				}
				list($width, $height) = getimagesize($filePath);
				if($width !=96  || $height != 53){
					echo json_encode(["status" => "warning","message" => "Image size must be exactly 96x53 pixels."]);
					exit;
				}
				$new_name   = "afsoomaali_logo.png";
				$admin_path = "../assets/img/logo/" . $new_name;
				$site_path  = "../../assets/images/" . $new_name;
				
				if(move_uploaded_file($filePath, $admin_path)){
					copy($admin_path, $site_path);
					echo json_encode(["status" => "success","message" => "Image uploaded successfully!"]);
					exit;
					
					} else {
					echo json_encode(["status" => "error","message" => "File upload failed."]);
					exit;
				}
				
			}
		}
		
		public function change_favicon($file_data){
			if(isset($file_data['favicon']) && $file_data['favicon']['error'] == 0) {
				$filePath = $file_data['favicon']['tmp_name'];
				$fileName = $file_data['favicon']['name'];
				$allowed_ext = ['jpg','jpeg','png'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				if(!in_array($extension, $allowed_ext)){
					echo json_encode(["status" => "error","message" => "Only JPG, JPEG, PNG files allowed."]);
					exit;
				}
				list($width, $height) = getimagesize($filePath);
				if($width != 48 || $height != 27){
					echo json_encode(["status" => "warning","message" => "favicon size must be exactly 48x27 pixels."]);
					exit;
				}
				
				$new_name   = "favicon.png";
				$admin_path = "../assets/img/" . $new_name;
				$site_path  = "../../assets/images/" . $new_name;
				
				if(move_uploaded_file($filePath, $admin_path)){
					copy($admin_path, $site_path);
					echo json_encode(["status" => "success","message" => "Favicon Changed successfully!"]);
					exit;
					
					} else {
					echo json_encode(["status" => "error","message" => "File upload failed."]);
					exit;
				}
				
			}
		}
		
		private function upload_blog_img($file_data,$image_name){
			if(isset($file_data['pic']) && $file_data['pic']['error'] == 0) {
				$filePath = $file_data['pic']['tmp_name'];
				$fileName = $file_data['pic']['name'];
				$allowed_ext = ['jpg','jpeg','png'];
				$extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
				if(!in_array($extension, $allowed_ext)){
					echo json_encode(["status" => "error","message" => "Only JPG, JPEG, PNG files allowed."]);
					exit;
				}
				
				$new_name   = $image_name.".png";
				$profile_path = "../assets/img/blogs/" . $new_name;
				
				if(move_uploaded_file($filePath, $profile_path)){
					echo json_encode(["status" => "success","message" => "Image uploaded successfully!"]);
					exit;
					
					} else {
					echo json_encode(["status" => "error","message" => "File upload failed."]);
					exit;
				}
				
			}
		}
		
		public function add_blog ($file_data){
			$title=$this->data['title'];
			$vlink=$this->data['vlink'] ?? '';
			$desc=$this->data['description'];
			try {
				$sql = "INSERT INTO blogs (title,vlink, description, updated_at) VALUES (:title,:vlink, :description, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':title' => $title,
				':vlink' => $vlink,
				':description' => $desc
				]);
				$image_name = $this->db_connect->lastInsertId();
				$this->upload_blog_img($file_data,$image_name);
				echo json_encode(['status'=>'success', 'message'=>'Submit successful...']);
				}catch (PDOException $e) {
				echo json_encode(['status'=>'error', 'message'=>$e]);
			}
		}
		
		public function update_blog($file_data){
			$id 	= 	$this->data['update_id'] ?? '';          
			$title	=	$this->data['title'];
			$vlink	=	$this->data['vlink'] ?? '';
			$desc	=	$this->data['description'];
			
			if ($id) {
				$stmt = $this->db_connect->prepare("UPDATE blogs SET title = :title,vlink = :vlink, description = :desc, updated_at = NOW() WHERE id = :id");
				$stmt->bindParam(':title', $title);
				$stmt->bindParam(':vlink', $vlink);
				$stmt->bindParam(':desc', $desc);
				$stmt->bindParam(':id', $id);
				
				if ($stmt->execute()) {
					$this->upload_blog_img($file_data,$id);
					echo json_encode(['status'=>'success', 'message'=>'Record updated successfully!']);
					} else {
					echo json_encode(['status'=>'error', 'message'=>'Error updating record!']);
				}
			}
		}
		
		public function delete_blog(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM blogs WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				echo json_encode(['status'=>'success', 'message'=>'Record deleted!']);
			}
		}
		
		public function get_info_email(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("SELECT * FROM email WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute(); 
				$records = $stmt->fetch(PDO::FETCH_ASSOC);
				echo json_encode(['status'=>'success', 'message'=>$records]);
			}
		}
		
		public function delete_email(){
			if (isset($this->data['id'])) {
				$id = $this->data['id'];
				$stmt = $this->db_connect->prepare("DELETE FROM email WHERE id = :id");
				$stmt->bindParam(':id', $id);
				$stmt->execute();
				echo json_encode(['status'=>'success', 'message'=>'Record deleted!']);
			}
		}
		
		/* Settings */
		private function get_setting_preference_info($page){
			if (isset($page)) {
				$stmt = $this->db_connect->prepare("SELECT COUNT(*) as total FROM setting_preference WHERE page_name = :page_name");
				$stmt->bindParam(':page_name', $page);
				$stmt->execute(); 
				$count = $stmt->fetch(PDO::FETCH_ASSOC);
				// echo json_encode(['status'=>'success', 'page_name' => $page,'count' => $count['total']]);
				return $count['total'];
			}
		}
		
		public function settings(){
			$page_name	=	$this->data['page'];
			$field_toggle=	$this->data['setup'];
			$toggle 	=	$this->data['caseSensitive'];
			$rcount = $this->get_setting_preference_info($page_name);
			if($rcount==0) {
				$sql = "INSERT INTO setting_preference (page_name,field_toggle,checkbox_toggle,updated_at) VALUES (:page_name,:field_toggle,:checkbox_toggle, NOW())";
				$stmt = $this->db_connect->prepare($sql);			
				$stmt->execute([
				':page_name' => $page_name,
				':field_toggle' => $field_toggle,
				':checkbox_toggle' => $toggle
				]);
				} else if($rcount>0){
				$stmt = $this->db_connect->prepare("UPDATE setting_preference SET field_toggle = :field_toggle, checkbox_toggle = :checkbox_toggle, updated_at = NOW() WHERE page_name = :page_name");
				$stmt->bindParam(':field_toggle', $field_toggle);
				$stmt->bindParam(':checkbox_toggle', $toggle);
				$stmt->bindParam(':page_name', $page_name);
				$stmt->execute();
			}
		}
		/* Settings -End */
		
	}																																																			