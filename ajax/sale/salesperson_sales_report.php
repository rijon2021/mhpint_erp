<?php
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $bID            = intval($_GET['pur_branch']);
    $filter_by    = $_GET['salesperson_sales_report'];
    $filter_sub     = intval($_GET['filter_sub']);
    switch($filter_by){
        case 'all':
            include ('spr_all_cus.php');
            break;
        case 'cus_sale_am':
        case 'sale_by_us':
            include ('spr_cus_sale_am.php');
            break;
        case 'cus_sale_prd':
        case 'sale_by_pr':
            include ('spr_cus_sale_prd.php');
            break;
        case 'cat_all':
            include ('spr_cus_cat_all.php');
            break;
        case 'cat':
            include ('spr_cus_cat.php');
            break;
        case 'item':
            include ('spr_cus_item.php');
            break;
            default:
            echo 'Invalid request';
    }
?>