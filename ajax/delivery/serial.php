<?php
    $dID=intval($_GET['delivery_serial']);
    $pID=intval($_GET['p_id']);
    $dd=$db->get_rowData($general->table(55),'dID',$dID);
    if(!empty($dd)){
        $ds=$db->selectAll($general->table(57),'where dID='.$dID.' and pID='.$pID);
        if(empty($ds)){
            echo 'Any serial not set';
        }
        else{
        ?>
        <table class="table only_show">
            <tr>
                <th>#</th>
                <th>Serial</th>
                <th>Po</th>
            </tr>
            <?php
                $i=1;
                foreach($ds as $d){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$d['srlNo']?></td>
                    <td><?=$d['pO']?></td>
                </tr>
                <?php
                }
            ?>
        </table>
        <?php
        }
    }else{echo 'Invalid Delivery.';}
?>
