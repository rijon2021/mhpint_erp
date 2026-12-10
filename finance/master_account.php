<?php
if(isset($_GET['edit'])){
    $maID= intval($_GET['edit']);
    $m = $db->get_rowData($general->table(61),'maID',$maID);
    if(empty($m)){$general->redirect($pUrl,array(37,'Master'));}
    $general->arrayContentShow($m);
    if(isset($_POST['edit'])){
            $name= $_POST['name'];
            if(empty($name)){SetMessage(36,'Name');$error=__LINE__;}
            if(!isset($error)){
                $data = array(
                    'maTitle'       => $name,
                    'createdBy'     => UID,
                    'createdOn'     => TIME,
                    'modifiedBy'    => UID,
                    'modifiedOn'    => TIME
                );
                $where=array('maID'=>$maID);
                $update=$db->update($general->table(61),$data,$where);
                if($update){$general->redirect($pUrl,30,'Master account');}else{SetMessage(66);}
            }
        }
    $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$m['maTitle'],1=>'Edit');$general->breadcrumb($data);

    show_msg();
    ?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <form class="form-horizontal" role="form" method="POST">
            <table class="table table-bordered s_table">
                <tr>
                    <td class="al_right">Account name:</td>
                    <td><input type="text" name="name" value="<?=$m['maTitle']?>"></td>
                </tr>
                <tr>
                    <td class="al_right">Type</td>
                    <td><?php $erp->accColumnNameSelectOption($m['maColumnType'],'column_type','purchase_select_box','disabled');?></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input  type="submit" name="edit" class="btn btn-info" value="Update"></td>
                </tr>
            </table>
        </form>
    </div>
    <?php
}
else{
    {
        $nLink = array();
        $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add New</button></a>';
        if(isset($_GET['add'])){$data = array($pUrl=>$rModule['cmTitle'],1=>'Add new');$general->breadcrumb($data,$addBtn);}
        else{$data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);}
        $mas    = $db->selectAll($general->table(61));
        $general->arrayContentShow($mas);
    }

    if(isset($_GET['add'])){
        if(isset($_POST['add'])){
            $name= $_POST['name'];
            $column_type= intval($_POST['column_type']);
            $min_range= intval($_POST['min_range']);
            $max_range= intval($_POST['max_range']);
            if(empty($name)){SetMessage(36,'Name');$error=__LINE__;}
            if($erp->accColumnValidityCheck($column_type)==false){SetMessage(63,'Type');$error=__LINE__;}
            if($min_range>=$max_range){SetMessage(63,'Range');$error=__LINE__;}
            if(!isset($error)){
                $validRange = $db->selectAll($general->table(61),'where maMinRange BETWEEN '.$min_range.' and '.$max_range.' or maMaxRange BETWEEN '.$min_range.' and '.$max_range,'count(maID) as countma');
                $validRange=$validRange[0]['countma'];
                if($validRange>0){SetMessage(127,'Range');$error=__LINE__;}
            }
            if(!isset($error)){
                $data = array(
                    'maTitle'       => $name,
                    'maColumnType'  => $column_type,
                    'maMinRange'    => $min_range,
                    'maMaxRange'    => $max_range,
                    'maCurrentID'   => $min_range,
                    'createdBy'     => UID,
                    'createdOn'     => TIME,
                    'modifiedBy'    => UID,
                    'modifiedOn'    => TIME
                );
                $insert=$db->insert($general->table(61),$data);
                if($insert){$general->redirect($pUrl,29,'Master account');}else{SetMessage(66);}
                //                                    echo mysqli_error($GLOBALS['connection']);
            }
        }
        ?>
        <?php show_msg();?> 
        <div class="col-sm-12" style="margin-bottom: 10px;">
            <div class="col-lg-6">
                <form class="form-horizontal" role="form" method="POST">
                    <table class="table table-bordered s_table">
                        <tr>
                            <td class="al_right">Account name:</td>
                            <td><input type="text" name="name" value="<?=@$_POST['name']?>"></td>
                        </tr>
                        <tr>
                            <td class="al_right">Type</td>
                            <td><?php $erp->accColumnNameSelectOption(@$_POST['column_type'],'column_type','purchase_select_box');?></td>
                        </tr>
                        <tr>
                            <td class="al_right">Min Range:</td>
                            <td><input type="text" name="min_range" value="<?=@$_POST['min_range']?>"></td>
                        </tr>
                        <tr>
                            <td class="al_right">Max Range:</td>
                            <td><input type="text" name="max_range" value="<?=@$_POST['max_range']?>"></td>
                        </tr>
                        <tr>
                            <td>&nbsp;</td>
                            <td><input  type="submit" name="add" class="btn btn-info" value="Save"></td>
                        </tr>
                    </table>
                </form>
            </div>
        </div>
        <?php
    }
    ?>
    <?php show_msg();?>
    <div class="col-lg-12 special_input">  
        <table class="table table-striped table-bordered only_show">
            <thead>
                <tr>
                    <th style="width: 3%;">SN</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Serial Min Range</th>
                    <th>Serial Max Range</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <?php
            $i=1;
            foreach($mas as $m){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$m['maTitle']?></td>
                    <td><?=$erp->accColumnNameById($m['maColumnType'])?></td>
                    <td><?=$m['maMinRange']?></td>
                    <td><?=$m['maMaxRange']?></td>
                    <td><a href="<?=$pUrl?>&edit=<?=$m['maID']?>">
                            <i class="ace-icon fa fa-pencil bigger-120"></i>
                        </a>
                    </td>
                </tr>
                <?php
            }    
            ?>
        </table>
    </div>
    <?php

    $general->onclickChangeJavaScript(64,'lID');
}

?>