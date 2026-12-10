<?php
    $caID=intval($_GET['acc_chart_accounts']);
    $bID=intval($_GET['acc_branch']);
    $lID=$_GET['acc_ladger_id'];
   // if(!empty($lID) && $lID==0){$lID=$lID;}else{$lID=0;}
    $ca=$db->get_rowData($general->table(62),'caID',$caID);
    $b=$db->get_rowData($general->table(39),'bID',$bID);
    if(!empty($ca)){
        if(!empty($b)){
            if($lID!=0){
                $ledgers = $db->selectAll($general->table(64),'where caID='.$caID.' and bID='.$bID.' and lID='.$lID.' and IsActive=1 order by lTitle asc');
                if(!empty($ledgers)){
                    foreach($ledgers as $l){
                    ?>
                    <option value="<?=$l['lID']?>"><?=$l['lTitle']?></option>
                    <?php
                    } 
                }
            }
            else{
                $ledgers = $db->selectAll($general->table(64),'where caID='.$caID.' and bID='.$bID.' and IsActive=1 order by lTitle asc');
                if(!empty($ledgers)){
                    if(isset($_GET['show_all'])){
                    ?>
                    <option value="0">All Ledger</option>
                    <?php
                    }
                    foreach($ledgers as $l){
                    ?>
                    <option value="<?=$l['lID']?>"><?=$l['lTitle']?></option>
                    <?php
                    }
                }
                else{
                ?>
                <option value="">Empty</option>
                <?php
                }
            }
        }
        else{
            if(isset($_GET['show_all'])){
                if($_GET['show_all']!=1){ ?><option value=""><?=$_GET['show_all']?></option><?php }
                else{ ?><option value="">Invalid Branch</option><?php }
            }else{ ?><option value="">Invalid Branch</option><?php }
        }
    }
    else{
    ?>
    <option value="">Invalid Chart Accounts</option>
    <?php
    }
?>
