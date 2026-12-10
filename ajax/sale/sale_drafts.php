<?php
    $pbStatus=$db->modulePermission(57,'bID');
    $canPost    = $db->permission(49,'bID');
    $dStatus    = $db->permission(68,'bID');
    $start  = strtotime($_GET['st']);
    $en     = strtotime($_GET['et']);
    $bID    = intval($_GET['sale_draft_list']);
    if(empty($start)){$start =TODAY_TIME;}
    if(empty($en)){$en=TODAY_TIME;}
    $en++;
    $q=array();
    $q[]='s.billingDate between '.$start.' and '.$en;
    $q[]='s.bID in('.implode(',',$pbStatus).')';
    //    $query='where  billingDate between '.$start.' and '.$en.' and bID in('.implode(',',$pbStatus).')';
    if($bID!=0){$q[]= 's.bID = '.$bID;}
    $sq='where '.implode(' and ',$q);
    $query="
    select 
    s.sID,s.bID,s.billingDate,s.grandTotal,s.vat,s.tax,s.netAmount,
    c.cCompanyName,
    u.uFullName,
    ib.uFullName as salesBy
    from ".$general->table(47)." s
    left join ".$general->table(22)." c on(c.cID=s.cID)
    left join ".$general->table(17)." u on(u.uID=s.sBy)
    left join ".$general->table(17)." ib on(ib.uID=s.sRepBy)
    ".$sq."
    ";
    $swllData=$db->fetchQuery($query);
    //    $swllData = $db->selectAll($general->table(47),$query);
    if(!empty($swllData)){
    ?>
    <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table">
        <thead>
            <tr>
                <th>SN</th>
                <th>Customer</th>
                <th>Invoice Date</th>
                <th class="amount_td">Grand</th>
                <th class="amount_td">Vat</th>
                <th class="amount_td">Tax</th>
                <th class="amount_td">Payable</th>
                <th>Sales By</th>
                <th>Inv By</th>
                <th>Edit</th>
                <?php
                    if(!empty($canPost)){
                    ?><th>Post</th><?php
                    }
                ?>
                <?php
                    if(!empty($dStatus)){
                    ?><th>Delete</th><?php
                    }
                ?>
            </tr>
        </thead>
        <tbody id="">
            <?php
                $i=1;
                $tGrand=0;
                $tVat=0;
                $tTax=0;
                $tNet=0;
                foreach($swllData as $s){
                    $tGrand+=$s['grandTotal'];
                    $tVat+=$s['vat'];
                    $tTax+=$s['tax'];
                    $tNet+=$s['netAmount'];
                ?>
                <tr id="sale_draft_tr_<?=$s['sID']?>">
                    <td><?=$i++?></td>
                    <td><?=$s['cCompanyName']?></td>
                    <td><?=date('d/m/Y',$s['billingDate'])?></td>
                    <td class="amount_td"><?=number_format($s['grandTotal'],2)?></td>
                    <td class="amount_td"><?=number_format($s['vat'],2)?></td>
                    <td class="amount_td"><?=number_format($s['tax'],2)?></td>
                    <td class="amount_td"><?=number_format($s['netAmount'],2)?></td>
                    <td><?=$s['salesBy']?></td>
                    <td><?=$s['uFullName']?></td>
                    <td><a href="?module=sale&draft_no=<?=$s['sID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td>
                    <?php
                        if(!empty($canPost)){
                        ?><td><?php
                            if(in_array($s['bID'],$canPost)){
                            ?><a id="sale_draft_btn_<?=$s['sID']?>" href="javascript:void()" onclick="saleDraftPost('<?=$s['sID']?>')" class="btn btn-success">POST</a><?php
                            }else{echo '&nbsp;';}
                        ?></td><?php
                        }
                    ?>
                <?php
                        if(!empty($dStatus)){
                        ?><td><?php
                            if(in_array($s['bID'],$dStatus)){
                            ?><a id="sale_draft_r_btn_<?=$s['sID']?>" href="javascript:void()" onclick="saleDraftRemove('<?=$s['sID']?>')"><img src="<?=URL?>/images/del.png"></a><?php
                            }else{echo '&nbsp;';}
                        ?></td><?php
                        }
                    ?>
                </tr>
                <?php
                }
            ?>
            
            <tr>
                <td>&nbsp;</td>
                <td colspan="2"><b>Total</b></td>
                <td class="amount_td"><b><?=number_format($tGrand,2)?></b></td>
                <td class="amount_td"><b><?=number_format($tVat,2)?></b></td>
                <td class="amount_td"><b><?=number_format($tTax,2)?></b></td>
                <td class="amount_td"><b><?=number_format($tNet,2)?></b></td>
                <td colspan="5">&nbsp;</td>
            </tr>
        </tbody>
    </table>
    <script type="text/javascript">
    var sfdgdfgdfd={
        "s":0,
        "m":{
            "s":[
            "Draft remove successfully.",
            "Draft remove successfully."
            ],
            "e":[
            "Draft remove successfully.",
            "Draft remove successfully."
            ],
            "i":[
            "Draft remove successfully.",
            "Draft remove successfully."]
        }};
    </script>
    <?php
    }else{echo m(222);}
?>
