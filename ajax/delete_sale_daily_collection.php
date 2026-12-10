<?php
    $start  = strtotime($_GET['startdate']);
    $en     = strtotime($_GET['enddate']);
    if(empty($start)){$start = strtotime('-30 day',TODAY_TIME);}
    if(empty($en)){$en=TOMORROW_TIME;}
    if($en>$start){$end = $general->make_future_timestamp(1,$en);$end--;}

    if($start<$end){
        if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER){
            $sell_dist=intval($_GET['sell_dist']);
            if($sell_dist!=0){$query='where sellerID='.$sell_dist;}else{$query='';}
        }else{$query='where sellerID='.USER_BID;}

        if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER||USER_ROLE_TYPE==BRANCH_USER){
            $sell_to = intval($_GET['sell_to']);//to==teretory officer
            if($sell_to!=0)$query .= ' and createdBy = '.$sell_to;
        }else{$query.=' and createdBy='.$userData['uID'];}

        $sell_cus = intval($_GET['sell_cus']);//to==teretory officer
        if($sell_cus!=0)
        {
            $c=$erp->customerInfoByID($sell_cus);
            if(!empty($c)){
                if(USER_ROLE_TYPE==SALSE_USER){
                    if($c['toID']==$userData['uID']){
                        $query .= ' and cID = '.$sell_cus;
                    }
                }
                elseif(USER_ROLE_TYPE==BRANCH_USER){
                    if($c['cFor']==USER_BID){
                        $query .= ' and cID = '.$sell_cus;
                    }
                }
                else{
                    $query .= ' and cID = '.$sell_cus;
                }
            }
        }
        $swColData=$db->selectAll($general->table(30),$query,'sID,invoiceNumber,cID');
        $general->arrayIndexChange($swColData,'sID');
        $sIDs=array();foreach($swColData as $sw){$sIDs[]=$sw['sID'];}
        if(!empty($sIDs)){
            $swllData=$db->selectAll($general->table(32),'where sID in('.implode(',',$sIDs).') and payTime between '.$start.' and '.$end);
            if(!empty($swllData)){$show=1;}
        }
        if(isset($show)){
        ?>
        <table class="table table-striped table-bordered table-hover only_show" id="sell_detail_daily_report">
            <thead>
                <tr>
                    <th>sID</th>
                    <th>Collection Date</th>
                    <th>Party Name</th>
                    <th>Invoice No</th>
                    <th style="text-align: right;">Previous Balance</th>
                    <th style="text-align: right;">Collection</th> 
                    <th style="text-align: right;">Due Balance</th>
                </tr>
            </thead>
            <?php
                $netTotal=0;$netDiscount=0;$netAmount=0;
                $tPrbB=0;$tAm=0;
                if(!empty($swllData)){
                    foreach($swllData as $sw){
                        $tPrbB+=$sw['prevBalance'];
                        $tAm+=$sw['amount'];
                    ?>
                    <tr>
                        <td><?=$sw['sID']?></td>
                        <td><?=$general->make_date($sw['payTime'],'d/m/y')?></td>
                        <td><?=$erp->customerNameByID($swColData[$sw['sID']]['cID'])?></td>
                        <td><?=$swColData[$sw['sID']]['invoiceNumber']?></td>
                        <td><?=number_format($sw['prevBalance'],2)?></td>
                        <td><?=number_format($sw['amount'],2)?></td>
                        <td><?=number_format($sw['prevBalance']-$sw['amount'],2)?></td>
                    </tr>
                    <?php
                    }
                ?>
                <tr style="font-weight: bold;">
                    <td>&nbsp;</td>
                    <td>Total</td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td><?=number_format($tPrbB,2)?></td>
                    <td><?=number_format($tAm,2)?></td>
                    <td><?=number_format($tPrbB-$tAm,2)?></td>
                </tr>
            </table>
            <?php
            }
        }else{echo m(222);}
    }
?>
