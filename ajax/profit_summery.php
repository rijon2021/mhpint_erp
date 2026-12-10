<?php
    $pbStatus=$db->modulePermission(87,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $en++;
    $bID            = intval($_GET['sale_branch']);
    $profit_summery = $_GET['profit_summery'];
    $filter_sub     = intval($_GET['filter_sub']);
    if($bID!=0){
        $b=$erp->branchInfoByID($bID);
        if(empty($b)){$error=__LINE__;SetMessage(63,'Branch');}
    }
    if(!isset($error)){
        $q = 'where billingDate between '.$start.' and '.$en;
        if($bID!=0){$q.=' and bID='.$bID;}
        //        $general->tableScrolScript();
        switch($profit_summery){
            case 'grand'                :include('profit/summery_grand.php');       break;
            case 'all_cus'              :include('profit/summery_all_customer.php');break;
            case 'cus_sale_one'         :include('profit/summery_customer_one.php');break;
            case 'sale_by'              :include('profit/summery_sale_by.php');     break;
            case 'sale_by_one'          :include('profit/summery_sale_by_one.php'); break;
            case 'cat':case 'cat_all_s' :include('profit/summery_category_all.php');break;
            case 'items':case 'item'    :include('profit/summery_item.php');        break;
            case 'brand'                :include('profit/summery_brand.php');       break;
            default: ?>{"status": "0","htmlSetId":"pur_summary_report","message": [{"m":"Invalid request"}]}<?php
        }
    }
?>