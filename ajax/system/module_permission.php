<?php
    $pvStatus=$db->permission(26,'bID');
    $pcStatus= $db->permission(27,'bID');
    if(empty($pvStatus)){SetMessage(array(52,'Module permession view'));$error=__LINE__;}
    else{
        $uID = intval($_GET['get_premessions']);
        $u = $db->get_rowData($general->table(17),'uID',$uID);
        $br = $_GET['branch'];
        if($br=='all'){
            if(count($pvStatus)<TOTAL_BRANCH){SetMessage(array(52,'All Branch Module permession view'));$error=__LINE__;}
            $pFor='All';
            $chStatus=true;
        }
        else{
            $br=intval($br);
            $bID=$br;
            if(in_array($bID,$pvStatus)){
                $b=$erp->branchInfoByID($bID);
                if(empty($b)){SetMessage(63,'Branch');$error=__LINE__;}
                else{$pFor=$b['bName'];}
                if(in_array($bID,$pcStatus)){$chStatus=true;}else{$chStatus=false;}
            }
            else{$error=__LINE__;SetMessage(63,'Branch');}
        }
    }
    if(!isset($error)){
        $onlyDevleperMenu=array(21,23,25,43,70,71);
        $onlyDevleperPermission=array(7,32,70,71);
        if(USER_ROLE_TYPE!=SUPERADMIN_USER){
            $q='where cmID not in('.implode(',',$onlyDevleperMenu).') ';
            $pq=' and perID not in('.implode(',',$onlyDevleperPermission).') ';
        }else{$q='';$pq='';}
        $mod   = $db->selectAll($general->table(1),$q.' order by cmTitle asc');
    }
    if(!isset($error)){
        if($u['rlID']==SUPERADMIN_USER){if(USER_ROLE_TYPE!=SUPERADMIN_USER){$error='You are not authorize to edit this.';}}
        if(!isset($error)){
            $general->tableScrolScript();
        ?>
        <p>Permission for <b><?=$u['uLoginName']?></b> and branch <b><?=$pFor?></b></p>
        <style type="text/css">.mback{background-color: #9AB8CF;}.mback:hover{background-color: #9AB8CF !important;}</style>
        <div class="report_table" style="height: 415px;">
            <table class="table table_fixed_header">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Module</th>
                        <th>Permission</th>
                        <?php
                            if($chStatus==true){
                            ?>
                            <th>Status</th>
                            <?php
                            }
                        ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $total = 1;
                        foreach($mod as $m){
                            $pers = $db->selectAll($general->table(19),'where cmId='.$m['cmId'].$pq);
                            if($br=='all'){
                                $p = $db->selectAll($general->table(29),'where uID='.$uID.' and cmID='.$m['cmId'],'count(cmID) as total');
                                $p=$p[0]['total'];
                                if($p==TOTAL_BRANCH){$check=1;}else{$check=0;}
                            }else{
                                $d = $db->getRowData($general->table(29),'where cmId='.$m['cmId'].' and uID= '.$uID.' and bID='.$bID);
                                if(empty($d)){$check=0;}else{$check=1;}
                            }
                        ?>
                        <tr class="mback">
                            <td><b><?=$total++?></b></td>
                            <td><?=$m['cmTitle']?>(<?=$m['cmId']?>)</td>
                            <td>&nbsp;</td>
                            <?php
                                if($chStatus==true){

                                ?>
                                <td>
                                    <input type="checkbox" class="check_box" <?=$general->checked($check)?>
                                        onclick="change_m_permission('<?=$m['cmId']?>',this.checked);"
                                        id="act_m_<?=$m['cmId']?>"
                                        name="act_m_<?=$m['cmId']?>">
                                    <label for="act_m_<?=$m['cmId']?>"></label>
                                </td>
                                <?php
                                }
                            ?>
                        </tr>
                        <?php
                            foreach($pers as $p){
                                $per=0;
                                if($chStatus==true){
                                    if($br=='all'){
                                        $per = $db->selectAll($general->table(21),'where uID='.$uID.' and perID='.$p['perID'],'count(bID) as total');
                                        $per=$per[0]['total'];
                                        if($per==TOTAL_BRANCH){$check=1;}else{$check=0;}
                                    }
                                    else{
                                        $d = $db->getRowData($general->table(21),'where perID='.$p['perID'].' and uID= '.$uID.' and bID='.$bID);
                                        if(empty($d)){$check=0;}else{$check=1;}
                                    }
                                }
                            ?>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td><?=$p['perDesc']?>(<?=$p['perID']?>)</td>
                                <?php
                                    if($chStatus==true){
                                    ?>
                                    <td>
                                        <input type="checkbox" class="check_box" <?=$general->checked($check)?>
                                            onclick="change_permission('<?=$p['perID']?>',this.checked);"
                                            id="act_<?=$p['perID']?>"
                                            name="act_<?=$p['perID']?>">
                                        <label for="act_<?=$p['perID']?>"></label>
                                    </td>
                                    <?php
                                    }
                                ?>
                            </tr>
                            <?php
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
        <script type="text/javascript">
            function change_permission(perId,perStatus){
                if(perStatus==true){var ch=1;}else{var ch=0;}
                jx.load('ajax/operation.php?change_premessions=<?=$uID?>&branch=<?=$br?>&per='+perId+'&st='+ch,function(data){});
            }
            function change_m_permission(mId,perStatus){
                if(perStatus==true){var ch=1;}else{var ch=0;}
                jx.load('ajax/operation.php?change_m_premessions=<?=$uID?>&branch=<?=$br?>&mid='+mId+'&st='+ch,function(data){
                    //alert(data);
                });
            }
        </script>
        <?php
        }
        else{
            echo $error;
        }
    }
    show_msg();
?>