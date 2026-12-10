<!--<div style="color: #ff0000;  text-align:center">
   <h1 style=" font-size: 40px;" >Your Service Expaired</h1>
<p>Please Contact your Service Provider</p> 
</div>
-->

<?php 
error_reporting(E_ALL);
    ob_start();
    include_once("class/class.db.php");
    include_once("class/class.general.php");
    include_once("class/class.settings.php");
    include_once("class/class.erp.php");
    include_once("class/messages.php");

    $db     = new DB();
    $general= new General();
    $site   = new Site();
    $erp    = new ERP();
    include_once("am_define.php");

    $thisPageTitle = $site->name;
    $pSlug='';
    $pUrl = URL;
    if(!isset($logdIn)){
        include_once("common/header.php");
        include("common/login.php");
        include_once("common/footer.php");
    }
    elseif(isset($_GET['logout'])){
        if(isset($logdIn)){
            $data = array('ulsEndTime'=>TIME,'ulsStatus'=>0);
            $where = array('ulsID'=> $lData['ulsID']);
            $update = $db->update($general->table(18),$data,$where);
            unset($_SESSION[LOGIN_SESSION_NAME]);
            setcookie('uls',$_SESSION[LOGIN_SESSION_NAME],TIME-3600,'/');
            $general->redirect(URL,49);
        }
    }
    elseif(isset($_GET['print'])){
        $pr=$_GET['print'];
        if($pr=='sale_invoice'){                include 'print/sale_invoice.php';}
        elseif($pr=='sale_return_invoice'){     include 'print/sale_return_invoice.php';}
        elseif($pr=='quotation_details'){       include 'print/quotation_details.php';}
        elseif($pr=='purchase_details'){        include 'print/purchase_invoice.php';}
        elseif($pr=='purchase_return_invoice'){ include 'print/purchase_return_invoice.php';}
        elseif($pr=='delivery_details'){        include 'print/delivery_details.php';}
        elseif($pr=='transfer_details'){        include 'print/transfer_details.php';}
        elseif($pr=='requisition_details'){     include 'print/requisition_details.php';}
        elseif($pr=='voucher'){                 include 'print/voucher.php';}
        elseif($pr=='fromjson'){                include 'print/fromjson.php';}
        elseif($pr=='ledger_entry'){            include 'print/ledger_entry.php';}
        else{echo 'Invalid Request';}

    }
    elseif(isset($_GET['popupset'])){ setcookie("popupset", 'popupset', TIME+(3600*30*15));echo '<h3>Please close this tab</h3>'; }
    //elseif(isset($_GET['sell_details'])){include 'report/sell_invoice.php';}
    //elseif(isset($_GET['reports'])){include ('report/report.php');}
    else{
        if(isset($_GET[MODULE_URL])){
            $rModule = $db->get_rowData($general->table(1),'cmSlug',$_GET[MODULE_URL]);
            if(!empty($rModule)){
                if($rModule['IsActive']==1){
                    if($db->modulePermission($rModule['cmId'])==true){
                        $pUrl = '?'.MODULE_URL.'='.$rModule['cmSlug'];
                        $pSlug = $rModule['cmSlug'];
                        $thisPageTitle = $rModule['cmTitle'];
                        $include1 = $rModule['cmFolder'].'/'.$rModule['cmPageName'];
                    }else{$general->redirect(URL,52,$rModule['cmTitle']);}
                }
                else{
                    SetMessage(131);
                }
            }
        }
        include_once("common/header.php");

        if(!isset($include1)){$include1="common/dashboard.php";}
        include_once($include1);

        include_once("common/footer.php");
    }
    mysqli_close($GLOBALS['connection']);
    ob_flush();
?>