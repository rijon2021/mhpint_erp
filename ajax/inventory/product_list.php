<?php
    $brID = intval($_GET['c_brand']);
    $pcID = intval($_GET['c_cate']);
    $q=array();
    if($brID!=0){
        $q[]='brId='.$brID;
    }
    if($pcID!=0){
        $q[]='pcID='.$pcID;
    }
    $q[]='IsActive=1';
    $query='';
    if(!empty($q)){
        $query.='where '.implode(' and ',$q);
    }
    $query.=' order by pOrder';
    $products=$db->selectAll($general->table(8),$query,'pID,pName');
    if(isset($_GET['need_option'])){
        if(!empty($products)){
            $general->arrayContentShow($products);
            if(isset($_GET['all'])){
                echo '<option value="">'.$_GET['all'].'</option>';
            }
        foreach($products as $p){ ?><option value="<?=$p['pID']?>"><?=$p['pName']?></option><?php }
        }
        else{
        ?> <option value="">Product list empty</option> <?php
        }
    }
?>
