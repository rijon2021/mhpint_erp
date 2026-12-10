<?php
    $pbStatus=$db->modulePermission(63,'bID');
        $bID=intval($_GET['rs_branch']);
        if($bID!=0){$query=' and bID='.$bID;}else{$query='';}

        $rsvData=$db->selectAll($general->table(111),'where  stockIn>stockOut'.$query);
        if(!empty($rsvData)){
        ?>
        <table class="table table-striped table-bordered table-hover only_show purchase_draft_list_table">
            <thead>
                <tr>
                    <th style="width: 30px;">SN</th>
                    <th>Branch</th>
                    <th style="width: 100px;">Reserve</th>
                    <th style="width: 100px;">Require</th>
                    <th>Reserve For</th>
                    <th>Part</th>
                    <th>Item</th>
                    <th style="width: 60px;">Qty</th>
                    <th>Remarks</th>
                    <th>Back</th>
                </tr>
            </thead>
            <tbody id="">
                <?php
                    $i=1;
                    foreach($rsvData as $r){
                    ?>
                    <tr>
                        <td><?=$i++?></td>
                        <td><?=$r['bName']?></td>
                        <td><?=$general->make_date($r['orderDate'])?></td>
                        <td><?=$general->make_date($r['requireDate'])?></td>
                        <td><?=$r['uFullName']?></td>
                        <td><?=$r['pPartNo']?></td>
                        <td><?=$r['pName']?></td>
                        <td><?=$r['stockIn']-$r['stockOut']?></td>
                        <td><?=$r['srdRemarks']?></td>
                        <td>
                            <a onclick="TINY.box.show({url:'ajax/operation.php?reserve_back=<?=$r['srdID']?>',boxid:'frameless',width:850,height:500,fixed:false,maskid:'bluemask',maskopacity:40,closejs:function(){closeJS()}})" href="javascript:void()" class="btn btn-info">Back</a>
                        </td>

                    </tr>
                    <?php
                    }
                ?>
            </tbody>
        </table>
        <?php
        }
        else{echo m(222);}
   
?>