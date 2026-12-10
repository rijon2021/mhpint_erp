<?php
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $bID            = intval($_GET['pur_branch']);
    $pur_summery    = $_GET['sale_summery'];
    $filter_sub     = intval($_GET['filter_sub']);
    $q = 'where billingDate between '.$start.' and '.$en;
    $pbStatus=$db->modulePermission(40,'bID');
    if($bID!=0){$q.=' and bID='.$bID;}
//    $general->tableScrolScript();
    switch($pur_summery){
        case 'grand':               include ('summary/sale_grand_pur.php');     break;
        case 'all_cus':             include ('summary/sale_all_cus.php');       break;
        case 'cus_sale_am':         include ('summary/sale_cus_sale_am.php');   break;
        case 'cus_sale_prd':        include ('summary/sale_cus_sale_prd.php');  break;
        case 'sale_by':             include ('summary/sale_sale_by.php');       break;
        case 'sale_by_am':          include ('summary/sale_sale_by_am.php');    break;
        case 'sale_by_prd':         include ('summary/sale_sale_by_prd.php');   break;
        case 'cat_all':             include ('summary/sale_sale_cat_all.php');  break;
        case 'cat':                 include ('summary/sale_sale_cat_name.php'); break;
        case 'item':case 'items':   include ('summary/sale_sale_item.php');     break;
        default: ?>{"status": "0","htmlSetId":"pur_summary_report","message": [{"m":"Invalid request"}]}<?php
    }
?>