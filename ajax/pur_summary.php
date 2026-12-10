<?php
    $pbStatus=$db->modulePermission(65,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    if(empty($start)){$start = TODAY_TIME;}
    if(empty($en)){$en=TOMORROW_TIME;}
    $bID            = intval($_GET['pur_branch']);
    $pur_summery    = $_GET['pur_summary'];
    $filter_sub     = intval($_GET['filter_sub']);
    //    echo $filter_sub;
    switch($pur_summery){
        case 'grand_pur'    :include('summary/pur_grand_pur.php');      break;
        case 'all_sup'      :include('summary/pur_all_sup.php');        break;
        case 'sup_pur_am'   :include('summary/pur_sup_pur_am.php');     break;
        case 'sup_pur_prd'  :include('summary/pur_sup_pur_prd.php');    break;
        case 'pur_by'       :include('summary/pur_pur_by.php');         break;
        case 'pur_by_am'    :include('summary/pur_pur_by_am.php');      break;
        case 'pur_by_prd'   :include('summary/pur_pur_by_prd.php');     break;
        case 'pur_cat_all'  :include('summary/pur_pur_cat_all.php');    break;
        case 'pur_cat'      :include('summary/pur_pur_cat_name.php');   break;
        case 'item'         :include('summary/pur_pur_item.php');       break;
        default: ?>{"status": "0","htmlSetId":"pur_summary_report","message": [{"m":"Invalid request"}]}<?php
    }
?>