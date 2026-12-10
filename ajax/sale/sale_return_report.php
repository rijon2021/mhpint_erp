<?php
    $bID    =intval($_GET['sell_return_report']);
    $pbStatus=$db->modulePermission(88,'bID');

    $q=array();
    $p_inv_id=$_GET['p_inv_id'];
    if(empty($p_inv_id)){
        $start  = strtotime($_GET['st']);
        $en     = strtotime($_GET['et']);
        if(empty($start)){$start =TODAY_TIME;}
        if(empty($en)){$en=TODAY_TIME;}

        $en=$general->make_future_timestamp(1,$en);
        $en--;
        $q[]='sr.createdOn between '.$start.' and '.$en;
    }
    else{
        $q[]= "sr.invoiceNumber='".$p_inv_id."'";
    }
    if($bID!=0){$q[]='s.bID='.$bID;}
    $q[]='s.bID in('.implode(',',$pbStatus).')';
    $sq='where '.implode(' and ',$q);
    $query="
    SELECT 
    sr.invoiceNumber,sr.createdOn,
    s.invoiceNumber as sInv,s.billingDate,
    c.cCompanyName,c.lCode,
    u.uFullName
    
    FROM ".$general->table(34)." sr
    left join ".$general->table(30)." s on(s.sID=sr.sID)
    left join ".$general->table(22)." c on(c.cID=s.cID)
    left join ".$general->table(17)." u on(u.uID=sr.createdOn)
    ".$sq;
    $swllData=$db->fetchQuery($query);
    if(!empty($swllData)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show table_fixed_header">
        <thead>
            <tr>
                <th>SN</th>
                <th>Invoice No</th>
                <th>Sale Invoice No</th>
                <th>Company</th>
                <th>Invoice Date</th>
                <th>Return Date</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $i=1;
                foreach($swllData as $s){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$s['invoiceNumber']?></td>
                    <td><a target="_blank" href="<?=MODULE_SALSE_DETAILS.'&inv_code='.$s['sInv']?>"><?=$s['sInv']?></a></td>
                    <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$s['lCode']?>"><?=$s['cCompanyName']?></a></td>
                    <td><?=date('d/m/Y',$s['billingDate'])?></td>
                    <td><?=date('d/m/Y',$s['createdOn'])?></td>
                    <td><a href="<?=URL?>/?print=sale_return_invoice&sale_return_invoice=<?=$s['invoiceNumber']?>" target="_blank"><img src="images/view_detailed.png" alt=""></a></td>
                </tr>
                <?php
                }
            ?>
        </tbody>
    </table>
    <?php
    }else{echo m(222);}
?>
