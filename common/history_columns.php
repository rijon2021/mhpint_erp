<?php
    $tPTbl          =75;
    $pageTitle      = 'History';
    $tpTitle        = 'hcTitle';
    $tpID           ='hcID';
    $aStatus        = $db->permission(70);
    $eStatus        = $db->permission(71);
    if(isset($_GET['add'])){
        if($aStatus==false){$general->redirect($pUrl,array(82,'History Column'));}
        $data = array($pUrl=>$pageTitle,'1'=>'Add');$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $title= trim($_POST["title"]);
            $slug= trim($_POST["slug"]);
            if(empty($title)){SetMessage(array(36,'Title'));$error=1;}
            if(empty($slug)){
                $slug=$general->make_url($title);
            }
            if(!isset($error)){

                $data = array(
                    $tpTitle    => $title,
                    'hcSlug'    => $slug,
                    'createdBy' => UID,
                    'createdOn' => TIME,
                    'modifiedBy'=> UID,
                    'modifiedOn'=> TIME
                );
                $insert = $db->insert($general->table($tPTbl),$data);
                if($insert){
                    $general->redirect($pUrl,array(29,$pageTitle));
                }
            }
        }
    ?>

    <h2 class="sub-header"><?=$pageTitle?> Add</h2>
    <?php show_msg();?>
    <div class="col-lg-5">
        <form method="post" action="">
            <div class="control-group">
                <label class="control-label" for="title">Title : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="title" required="required" class="span3" value="" placeholder="Title..." name="title">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="title">Slug : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="slug" class="span3" value="" placeholder="Slug..." name="slug">
                </div>
            </div>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" class="btn btn-success" name="add" value="Save">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        $edit = intval($_GET['edit']);
        $s = $db->get_rowData($general->table($tPTbl),$tpID,$edit);
        $general->arrayContentShow($s);
        if(empty($s)){$general->redirect($pUrl,array(37,$pageTitle));}
        $data = array($pUrl=>$pageTitle,'javascript:void()'=>$s[$tpTitle],'1'=>'Edit');$general->breadcrumb($data);
        if(isset($_POST['edit'])){
            $title  = $_POST["title"];
            $slug   =($_POST["slug"]);
            if(empty($title)){SetMessage(array(36,$titleFieldName));$error=1;}
            if(!isset($error)){
                $data = array(
                    $tpTitle    => $title,
                    'hcSlug'    => $slug,
                    'modifiedBy'=> UID,
                    'modifiedOn'=> TIME
                );
                $where = array($tpID=>$edit);
                $update = $db->update($general->table($tPTbl),$data,$where);
                if($update){
                    $general->redirect($pUrl,array(30,$pageTitle));
                }
            }
        }
    ?>
    <h2 class="sub-header"><?=$pageTitle?> edit</h2>
    <div class="col-lg-5">
        <form method="post" action="">
            <div class="control-group">
                <label class="control-label" for="title">Title : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="title" required="required" class="span3" value="<?=$s[$tpTitle]?>" required="required" name="title">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="title">Slug : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="slug" required="required" class="span3" value="<?=$s['hcSlug']?>" placeholder="Slug..." name="slug">
                </div>
            </div>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" class="btn btn-success" name="edit" value="Update">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['details'])){
        $hcID= intval($_GET['details']);
        $hc = $db->get_rowData($general->table(75),'hcID',$hcID);
        if(empty($hc)){$general->redirect($pUrl,array(37,$pageTitle.' Column'));}
        $aiStatus    = $db->permission(72);
        $aeStatus    = $db->permission(73);
        $auStatus    = $db->permission(74);
        $dUrl=$pUrl.'&details='.$hcID;
        if(isset($_GET['addinput'])){
            if($aiStatus==false){$general->redirect($pUrl,array(82,'Add History Input'));}
            $hcID=$_GET['details'];
            $s = $db->get_rowData($general->table(75),'hcID',$hcID);
            $data = array($pUrl=>$pageTitle,$pUrl.'&details='.$hcID=>$s['hcTitle'],'1'=>'Add Input History');$general;$general->breadcrumb($data);
            if(isset($_POST['add'])){
                $input=$_POST["input"];
                if($auStatus==false){$uID=UID;}else{$uID=$_POST['user'];}
                if(empty($input)){SetMessage(array(36,'Input'));$error=1;}
                if(!isset($error)){
                    $data = array(
                        'hcID'      =>$hcID,
                        'uID'       =>$uID,
                        'ihTxt'     =>$input
                    );
                    $insert=$db->insert($general->table(76),$data);
                    if($insert){$general->redirect($dUrl,array(29,$pageTitle));}else{$error=$error=__LINE__;SetMessage(66);}
                }
            }
        ?>

        <h2 class="sub-header">Add Input History</h2>
        <?php show_msg();?>
        <div class="col-lg-5">
            <form method="post" action="">
                <div class="control-group">
                    <label class="control-label" for="title">Input History : <span>*</span></label>
                    <div class="controls  controls-box">
                        <input type="text" id="input" required="required" class="span3" value="" placeholder="Input History..." name="input">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="title">Input User : <span>*</span></label>
                    <div class="controls  controls-box">
                        <select  name="user" class="search_select_drop span3">
                            <?php
                                if($auStatus==true){
                                    $users=$erp->allUsers();
                                    foreach($users as $s){ ?><option value="<?=$s['uID']?>"><?=$s['uFullName']?></option><?php }
                                }else{
                                ?><option value="<?=UID?>"><?=$userData['uFullName']?></option><?php
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="button_box">
                    <div class="left_submit">
                        <div class="control-group">
                            <label class="control-label" for="">&nbsp;</label>
                            <div class="controls  controls-box">
                                <input type="submit" class="btn btn-success" name="add" value="Save">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php
        }
        elseif(isset($_GET['editin'])){
            if($aeStatus==false){$general->redirect($pUrl,array(59,'Edit History Input'));}
            $ihID=intval($_GET['editin']);
            $hcID=intval($_GET['details']);
            $input = $db->get_rowData($general->table(76),'ihID',$ihID);
            $general->arrayContentShow($s);
            if(empty($input)){$general->redirect($dUrl,array(37,'Input '.$pageTitle));}
            elseif($input['uID']!=UID){if($auStatus==false){$general->redirect($dUrl,59,'this');}}
            $data = array($pUrl=>$pageTitle,$dUrl=>$input['ihTxt'],'1'=>'Edit');$general->breadcrumb($data);
            if(isset($_POST['edit'])){

                $iedit= $_POST["input"];
                $user = $_POST['user'];

                if(empty($iedit)){SetMessage(array(36,'Input History'));$error=1;}
                if(!isset($error)){
                    $data = array(
                        'ihTxt' => $iedit,
                        'uID'   => $user
                    );
                    $where = array('ihID' => $ihID);
                    $update = $db->update($general->table(76),$data,$where);
                    if($update){$general->redirect($pUrl.'&details='.$hcID,array(121,$pageTitle));}
                }
            }
        ?>
        <h2 class="sub-header"><?=$input['ihTxt']?></h2>
        <div class="col-lg-5">
            <form method="post" action="">
                <div class="control-group">
                    <label class="control-label" for="title">Input History : <span>*</span></label>
                    <div class="controls  controls-box">
                        <input type="text" id="input" required="required" class="span3" value="<?=$input['ihTxt']?>" required="required" name="input">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="title">Input User : <span>*</span></label>
                    <div class="controls  controls-box">
                        <select  name="user" class="search_select_drop">
                            <?php
                                if($auStatus==false){
                                ?><option value="<?=UID?>"><?=$userData['uFullName']?></option><?php
                                }else{
                                    $users=$erp->allUsers();
                                    foreach($users as $s){ ?><option value="<?=$s['uID']?>"><?=$s['uFullName']?></option><?php }
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="button_box">
                    <div class="left_submit">
                        <div class="control-group">
                            <label class="control-label" for="">&nbsp;</label>
                            <div class="controls  controls-box">
                                <input type="submit" class="btn btn-success" name="edit" value="Update">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <?php
        }
        else{

            $general->arrayContentShow($hc);  
            $addBtn='';    
            if($aiStatus==true){$addBtn = '<a href="'.$dUrl.'&addinput" class="btn btn-success btn-sm">Add new</a>';}
            $data = array($pUrl=>$pageTitle,'1'=>$hc[$tpTitle]);$general->breadcrumb($data,$addBtn);
        ?>

        <?php show_msg();?>
        <h2 class="sub-header"><?=$hc[$tpTitle]?></h2>
        <div class="col-lg-12">
            <?php
                $sqlQuery='where hcID='.$hcID;
                if($auStatus==false){$sqlQuery.= ' and uID='.UID;}
                $iHistory=$db->selectAll($general->table(76),$sqlQuery);
                $general->arrayContentShow($iHistory);
            ?>
            <table class="table table-striped table-bordered table-hover only_show">
                <thead>
                    <tr>
                        <th>SN</th>
                        <th>Text</th>
                        <th>User</th>
                        <th>Edit</th>
                    </tr>
                </thead> 
                <tbody>
                    <?php
                        $total=1;
                        foreach($iHistory as $c){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$c['ihTxt']?></td>
                            <td>
                                <?php
                                    $u=$db->get_rowData($general->table(17),'uID',$c['uID']);
                                    echo $u['uFullName'];
                                ?>
                            </td>
                            <td><a href="<?=$pUrl?>&details=<?=$c['hcID']?>&editin=<?=$c['ihID']?>">
                                    <button class="btn btn-xs btn-info">
                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                    </button>
                                </a>
                            </td>
                        </tr>
                        <?php
                        }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
            $general->onclickChangeJavaScript($tPTbl,$tpID);

        }
    }
    else{
        $addBtn = '';
        if($aStatus==true){$addBtn = '<a href="'.$pUrl.'&add" class="btn btn-success btn-sm">Add new</a>';}
        $data = array(1=>$pageTitle);$general->breadcrumb($data,$addBtn);
    ?>
    <?php show_msg();?>
    <div class="col-lg-12">
        <?php
            $rowPP          = 20;
            $sqlQuery       = " order by ".$tpTitle." asc";
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
            $pageination    = $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
            $categorys      = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
            $total          = $pageination['start'];
            $link       = $pUrl.'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
        ?>
        <table class="table table-striped table-bordered table-hover only_show">
            <thead>
                <tr>
                    <th>SN</th>
                    <th>Title</th>
                    <th>Slug</th>
                    <?php if($eStatus==true){?><th>Edit</th>
                        <th>Status</th><?php } ?>
                </tr>
            </thead> 
            <tbody>
                <?php
                    foreach($categorys as $c){
                    ?>
                    <tr>
                        <td><?=$total++?></td>
                        <?php
                            if(isset($orderArrayNo)){
                            ?>
                            <td><?=$c[$site->tableOrdArray[$orderArrayNo]['order']]?></td>
                            <?php
                            }
                        ?>
                        <td><a href="<?=$pUrl?>&details=<?=$c['hcID']?>"><?=$c[$tpTitle]?></a></td>
                        <td><?=$c['hcSlug']?></td>
                        <?php if($eStatus==true){?><td><a href="<?=$pUrl?>&edit=<?=$c['hcID']?>">
                                    <button class="btn btn-xs btn-info">
                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                    </button>
                                </a>
                            </td>
                            <td><?php $general->onclickChangeBTN($c['hcID'],$general->checked($c['IsActive']));?></td><?php } ?>
                    </tr>
                    <?php
                    }
                ?>
            </tbody>
        </table>

        <div class="pagined_footer">
            <ul class="pagination">
                <?php
                    $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn');
                ?>
            </ul>
        </div>
    </div>
    <?php
        $general->onclickChangeJavaScript($tPTbl,$tpID);
}