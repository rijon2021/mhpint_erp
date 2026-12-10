<?php
    $bID=intval($_GET['branch_user_to_option']);
    $b=$erp->branchInfoByID($bID);
    if(!empty($b)){
        $sUsers = $db->selectAll($general->table(17),'where bID='.$bID.' order by uFullName asc','uID,uFullName,uLoginName');
        if(!empty($sUsers)){
        ?>
        <option value="">All</option>
        <?php foreach($sUsers as $c){ ?><option value="<?=$c['uID']?>"><?=$c['uFullName']?> (<?=$c['uLoginName']?>)</option><?php }
        }
        else{
        ?><option value="">All</option><?php
        }
    }
    else{
    ?>
    <option value="">All</option>
    <?php
    }
?>
