<?php
    $srdID=intval($_GET['reserve_back']);
    $r=$db->get_rowData($general->table(111),'srdID',$srdID);
    if(empty($r)){echo '<br><br>Invalid reserve back request';$error=__LINE__;}
    elseif($r['stockIn']<=$r['stockOut']){echo '<br><br>Allready back this reserve.';$error=__LINE__;}
    if(!isset($error)){
    ?>
    <div class="col-lg-12">
        <div class="col-lg-12">
        <div id="err_message_show"></div>
            <table class="table table-striped table-bordered table-hover only_show">
                <tr><td>Brand</td><td><?=$r['bName']?></td></tr>
                    <tr><td>Date</td><td><?=$general->make_date($r['orderDate'])?></td></tr>
                    <tr><td>Require Date</td><td><?=$general->make_date($r['requireDate'])?></td></tr>
                    <tr><td>Reserve For</td><td><?=$r['uFullName']?></td></tr>
                    <tr><td>Part</td><td><?=$r['pPartNo']?></td></tr>
                    <tr><td>Item</td><td><?=$r['pName']?></td></tr>
                    <tr><td>Qty</td><td><?=$r['stockIn']?></td></tr>
                    <tr><td>Back</td><td><?=$r['stockOut']?></td></tr>
                    <tr><td>Quantity</td><td><input type="text" id="rsv_back_qty" value="<?=$r['stockIn']-$r['stockOut']?>"></td></tr>
                    <tr><td>Remarks</td><td><input type="text" id="rsv_back_remarks" value=""></td></tr>
                    <tr><td>&nbsp;</td><td><input type="submit" id="rsv_back" onclick="reserve_back('<?=$r['srdID']?>');" value="Submit" class="btn btn-success"></td></tr>
            </table>
        </div>
    </div>
    <?php
    }
?>
