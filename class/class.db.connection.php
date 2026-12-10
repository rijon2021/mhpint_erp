<?php
    session_start();
    date_default_timezone_set('Asia/Dhaka');
    header('Content-Type: text/html; charset=utf-8');
    define('DB_SERVER', 'localhost');
    if($_SERVER['SERVER_NAME']=='192.168.1.91'){define('LOCAL_SERVER_NAME',$_SERVER['SERVER_NAME']);}
    else{define('LOCAL_SERVER_NAME','localhost');}

    if($_SERVER['SERVER_NAME'] ==LOCAL_SERVER_NAME){
        define('DB_USERNAME', 'root');
        define('DB_PASSWORD', '');
        define('DB_DATABASE', 'mhp_erp');
    }
    else{
        define('DB_USERNAME', 'mhpint_erpmain');
        define('DB_PASSWORD', 'nK)$Tx~;)nIu');
        define('DB_DATABASE', 'mhpint_erp');
    }
    //echo DB_USERNAME;exit();
    $GLOBALS['connection'] = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD,DB_DATABASE) 
    or die('Oops connection error 1');
  /*  mysqli_select_db(DB_DATABASE, $connection)
    or die('Oops connection error 2');*/
    mysqli_set_charset($GLOBALS['connection'],'utf8');
    $_POST = sanitize($_POST);
    $_GET = sanitize($_GET);
    function cleanInput($input){
        $search = array(
            '@<script[^>]*?>.*?</script>@si',   // Strip out javascript
            '@<[\/\!]*?[^<>]*?>@si',            // Strip out HTML tags
            '@<style[^>]*?>.*?</style>@siU',    // Strip style tags properly
            '@<![\s\S]*?--[ \t\n\r]*>@'         // Strip multi-line comments
        );

        $output = preg_replace($search, '', $input);
        return $output;
    }
    function sanitize($input) {
        
        $output = array();
        if (is_array($input)) {
            foreach($input as $var=>$val) {
                $output[$var] = sanitize($val);
            }
        }
        else {
            if(get_magic_quotes_gpc()) {
                $input = stripslashes($input);
            }
            $input  = cleanInput($input);
            $output = mysqli_real_escape_string($GLOBALS['connection'],trim($input));
            $output = preg_replace('/\s+/', ' ',$output);
        }
        return $output;
    }
?>