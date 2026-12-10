<?php
    if(isset($_GET['create'])){
        if($_SERVER['SERVER_NAME']!=LOCAL_SERVER_NAME){
            $dbhost = DB_SERVER;
            $dbuser = DB_USERNAME;
            $dbpass = DB_PASSWORD;
            $dbname = DB_DATABASE;
            $backupfile = 'crn/ERP_' . date("Y-m-d_H-i-s").'_rand'.rand(1000,9999) . '.sql';
            exec("mysqldump -h $dbhost -u $dbuser -p$dbpass $dbname > $backupfile");
            $site->dbBackupMail($backupfile);
            $general->redirect(URL.'/'.$backupfile);
        }
        else{
            echo "'Local server cann't need to backup";
        }
    }
    else{
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data);
    ?>
    <?php show_msg();?>
    <div class="col-lg-12">
        <a href="<?=$pUrl?>&create" target="blank" class="btn btn-danger btn-large">Download current backup</a>
    </div>
    <?php
    }
?>