<?php
    if(isset($_GET['edit'])){
        $perID= intval($_GET['edit']);
        $m = $db->get_rowData($general->table(113),'perID',$perID);
        if(empty($m)){$general->redirect($pUrl,array(37,'Permission'));}
        $general->arrayContentShow($m);
        if(isset($_POST['edit'])){
            $per_desc= $_POST['per_desc'];
            if(empty($per_desc)){SetMessage(36,'Permission Description');$error=__LINE__;}

            if(!isset($error)){
                $data = array(
                    'perDesc'=> $per_desc,
                );
                $where=array('perID'=>$perID);
                $update=$db->update($general->table(19),$data,$where);
                if($update){$general->redirect($pUrl,30,'Permission Description');}else{SetMessage(66);}
                //echo mysqli_error($GLOBALS['connection']);
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$m['perDesc'],1=>'Edit');$general->breadcrumb($data);

        show_msg();
    ?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <form class="form-horizontal" role="form" method="POST">
            <table class="table table-bordered s_table">
                <tr>
                    <td class="al_right">Module:</td>
                    <td><?=$m['cmTitle']?></td>
                </tr>
                <tr>
                    <td class="al_right">Permission Description</td>
                    <td><input type="text" value="<?=$m['perDesc']?>" name="per_desc" maxlength="20"></td>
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
        $nLink = array();
        $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add New</button></a>';
        if(isset($_GET['add'])){$data = array($pUrl=>$rModule['cmTitle'],1=>'Add new');$general->breadcrumb($data,$addBtn);}
        else{$data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);}
        $mas    = $db->selectAll($general->table(113),'order by cmOrder asc');
        $general->arrayContentShow($mas);

        if(isset($_GET['add'])){
            if(isset($_POST['add'])){
                $cmId= intval($_POST['mdl']);
                $cm=$db->get_rowData($general->table(1),'cmId',$cmId);
                if(empty($cm)){SetMessage(63,'Module');$error=__LINE__;}
                $per_desc= $_POST['per_desc'];
                if(empty($per_desc)){SetMessage(36,'Permission Description');$error=__LINE__;}
                if(!isset($error)){
                    $data = array(
                        'cmId'      => $cmId,
                        'perDesc'   => $per_desc,
                    );
                    $insert=$db->insert($general->table(19),$data);
                    if($insert){$general->redirect($pUrl,29,'Permission');}else{SetMessage(66);}
                    echo mysqli_error($GLOBALS['connection']);
                }
            }
            show_msg();
        ?> 
        <div class="col-sm-12" style="margin-bottom: 10px;">
            <form class="form-horizontal" role="form" method="POST">
                <table class="table table-bordered s_table">
                    <tr>
                        <td class="al_right">Module:</td>
                        <td>
                            <select name="mdl" class="search_select_drop">
                                <option value="">Select module</option>
                                <?php
                                    $mdls=$db->selectAll($general->table(1).' order by cmTitle asc');
                                    foreach($mdls as $cm){
                                    ?><option value="<?=$cm['cmId']?>"><?=$cm['cmTitle']?>(<?=$cm['cmId']?>)</option><?php
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">Permission Description</td>
                        <td><input type="text" value="" name="per_desc" maxlength="20"></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input  type="submit" name="add" class="btn btn-info" value="Add"></td>
                    </tr>
                </table>
            </form>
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
                    <th>Module</th>
                    <th>Permession Name</th>
                    <th>Code</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <?php
                $i=1;
                foreach($mas as $m){
                ?>
                <tr>
                    <td><?=$i++?></td>
                    <td><?=$m['cmTitle']?></td>
                    <td><?=$m['perDesc']?></td>
                    <td><?=$m['perID']?></td>
                    <td><a href="<?=$pUrl?>&edit=<?=$m['perID']?>">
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