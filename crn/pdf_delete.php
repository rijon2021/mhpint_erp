<?php
    include_once '../class/class.db.php';
    include_once '../class/class.general.php';
    include_once '../class/class.settings.php';
    include_once("../class/class.erp.php");
    include_once("../class/messages.php");
    $db     = new DB();
    $general= new general();
    $site   = new Site();
    $erp   = new ERP();
    include("../am_define.php");
    $dir='../print_invoice/';
    $lastTime=strtotime('-10 min');
    $dd=scandir($dir);
    foreach($dd as $d){
        if($d!='.'&&$d!='..'&&$d!='index.html'){
            $d=$dir.$d;
            $lastModifide=filemtime($d);
            if($lastModifide<$lastTime){unlink($d);}
        }
    }
    mysqli_query($GLOBALS['connection'], 'delete from '.$general->table(58).' where jdCreateTime < '.strtotime('-1 hour'));
    $dbhost = DB_SERVER;
    $dbuser = DB_USERNAME;
    $dbpass = DB_PASSWORD;
    $dbname = DB_DATABASE;
    $backupfile = 'ERP_' . date("Y-m-d_H-i-s").'_rand'.rand(1000,9999) . '.sql';
//        echo $backupfile.' '. $dbhost.' '.$dbuser.' '.$dbpass.' ' .$dbname;echo'<br>';exit(); 
    if($_SERVER['SERVER_NAME']!=LOCAL_SERVER_NAME){
        exec("mysqldump -h $dbhost -u $dbuser -p$dbpass $dbname > $backupfile");
        $site->dbBackupMail($backupfile);
    }
?>