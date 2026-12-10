<?php
    $bID=intval($_GET['branch_customer_to_option']);
    $b=$erp->branchInfoByID($bID);
    if(!empty($b)){
        $customers = $db->selectAll($general->table(22),'where bID='.$bID.' and IsActive=1 order by cCompanyName asc');
        if(!empty($customers)){
            if(!isset($_GET['deafult_text'])){$dt='Select Customer';}else{$dt=$_GET['deafult_text'];}
        ?><option value=""><?=$dt?></option><?php
            foreach($customers as $c){ ?><option value="<?=$c['cID']?>"><?=$c['cCompanyName']?></option><?php }
        }else{ ?><option value="">No customer</option><?php }
    }else{ ?><option value="">Invalid branch</option><?php }
?>
