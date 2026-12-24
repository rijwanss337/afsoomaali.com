<!doctype html>
<html class="no-js" lang="en">
<head>
<?php Include_Once(ROOT_PATH."/components/head_link.php");?>
</head>
<body>
<?php Include_Once(ROOT_PATH."/components/left_sidebar.php");
$id = isset($_GET['id']) ? $_GET['id'] : '';
$button ='submit'; 
$action ='add_corpus'; 
if(!empty($id)){
$button ='Update';
$action ='update_corpus'; 
$stmt = $pdo->query("SELECT * FROM corpuses where id=".$id);
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

    <!-- Start Welcome area -->
    <div class="all-content-wrapper">
		<?php Include_Once(ROOT_PATH."/components/mobile_area.php"); ?>
        <div class="header-advance-area">
		<?php Include_Once(ROOT_PATH."/components/profile_logout.php");?>
             
        
        <div class="data-table-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="sparkline13-list">
                            <div class="sparkline13-hd">
                                <div class="main-sparkline13-hd">
                                    <h1>Add corpus</h1>
                                </div>
                            </div>
                             <div class="product-tab-list tab-pane fade active in">
                                    <div class="row">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="review-content-section">
                                                <form id="add_corpus" action="#" class="add-department">
                                                    <div class="row">
                                                        <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
														<input type="hidden" name="action" value="<?= $action; ?>">
														<input type="hidden" name="update_id" value="<?= $id; ?>">
                                                            <div class="form-group">
                                                                <input name="corpus_name" value="<?= !empty($records[0]['name'])? $records[0]['name']: '' ?>" type="text" class="form-control" placeholder="Corpus Name" required>
                                                            </div>
                                                            <div class="form-group">
                                                                <input name="language" value="<?= !empty($records[0]['language'])? $records[0]['language']: '' ?>" type="text" class="form-control" placeholder="Language"  required>
                                                            </div>
                                                            <div class="form-group">
                                                                <input name="year" value="<?= !empty($records[0]['year'])? $records[0]['year']: '' ?>" type="number" class="form-control" placeholder="year" required>
                                                            </div>
															<div class="form-group">
                                                                <textarea name="description" id="summernote2" class="form-control" placeholder="description" required><?= !empty($records[0]['description'])? $records[0]['description']: '' ?></textarea>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-12">
                                                            <div class="payment-adress">
                                                                <button type="submit" class="btn btn-primary waves-effect waves-light"><?= $button; ?></button>
																<a href="index.php?url=corpora" class="btn btn-warning">Back</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Static Table End -->
       <br>
  
		
		<?php Include_Once (ROOT_PATH."/components/account_footer.php");?>
    </div>
	<?php Include_Once (ROOT_PATH."/components/footer_link.php");?>
</body>

</html>