<?php
    $tPTbl = 17;
    $aStatus=$db->permission(17,'bID');
    $eStatus=$db->permission(28);
    $pbStatus=$db->permission(26,'bID');
    $chRollStatus=$db->permission(47,'all');
    if(isset($_GET['perm'])){
        //        if($db->checkRole(26)==false){$general->redirect(URL,array(52,'User Permission'));}
        $data = array($pUrl=>'User','javascript:void()'=>'User Permission');$general->breadcrumb($data);
        $general->tableScrolScript('table_fixed_header_user');
    ?>
    <h2 class="sub-header">User Permission</h2>
    <div class="col-sm-2 small_image" id="pr_branch">
        <table class="table table-striped table-bordered table-hover only_show">

            <?php
                if(count($pbStatus)==TOTAL_BRANCH){
                ?>
                <thead><tr><th><input type="radio" id="pr_f_all_br" name="pr_f_branch" value="all" id="pr_f_all"></th><th><label for="pr_f_all_br">All</label></th></tr></thead>
                <?php
                }
                else{
                ?>
                <thead><tr><th>&nbsp;</th><th>Branch</th></tr></thead>
                <?php
                }
                $branchs=$db->selectAll($general->table(39),'where bID in('.implode(',',$pbStatus).') order by bOrder asc');
                foreach($branchs as $b){
                ?><tr><td><input type="radio" name="pr_f_branch" value="<?=$b['bID']?>" id="pr_f_br<?=$b['bID']?>" <?=$general->checked(USER_BID,$b['bID'])?>></td><td><label for="pr_f_br<?=$b['bID']?>"><?=$b['bName']?></label></td></tr><?php
                }
            ?>
        </table>
        <script type="text/javascript">
            $("input[name=pr_f_branch]:radio").change(function(){
                $('#permissions_set').html('Click permission');
            });
            function set_permissions(roleId){
                if($("input:radio[name='pr_f_branch']").is(":checked")) {
                    $('#permissions_set').html(loadingImage);
                    var branch = $("input[name='pr_f_branch']:checked").val();
                    jx.load('ajax/operation.php?get_premessions='+roleId+'&branch='+branch,function(data){$('#permissions_set').html(data);});
                }else{alert('Invalid branch');}
            }
        </script>
    </div>
    <div class="col-sm-3 report_table" style="margin-left:10px ;">
        <table class="table table-striped table-bordered table-hover only_show table_fixed_header_user">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th style="width: 30px;">Permission</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    if(!empty($pbStatus)){
                        if(USER_ROLE_TYPE!=SUPERADMIN_USER){
                            if(count($pbStatus)==TOTAL_BRANCH){
                                $pq='';
                            }else{$pq= ' and bID in('.implode(',',$pbStatus).')';}
                            $users=$db->selectAll($general->table($tPTbl),' where rlID!='.SUPERADMIN_USER.$pq);
                        }
                        else{$users=$db->selectAll($general->table($tPTbl));}
                        foreach($users as $u){

                        ?>
                        <tr>
                            <td><?=$u['uLoginName']?></td>
                            <td>
                                <a href="javascript:void()">
                                    <button class="btn btn-xs btn-info" onclick="set_permissions('<?=$u['uID']?>')"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
                                </a>
                            </td>
                        </tr>
                        <?php
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-sm-5 small_image" id="permissions_set" style="margin-left:10px ;">Click permission</div>
    <?php
    }
    else{
        if(isset($_GET['add'])){
            if(empty($aStatus)){$general->redirect(URL,array(82,$rModule['cmTitle']));}
            $data = array($pUrl=>$rModule['cmTitle'],1=>'Add user');$general->breadcrumb($data);
            if(isset($_POST['add'])){
                $name       = $_POST['name'];
                $username   = $_POST['username'];
                $password   = $_POST['password'];
                $re_pass    = $_POST['re_password'];
                $bID        = intval($_POST['branch']);

                if(empty($name)){SetMessage(array(36,'Full name'));$error=1;}
                if(empty($username)){SetMessage(array(36,'Username'));$error=1;}
                else{
                    $check = $db->check_available($general->table($tPTbl)," where uLoginName = '".$username."'");
                    if($check==false){SetMessage(55);$error=1;}
                }
                if(empty($password)){SetMessage(array(36,'Password'));$error=1;}
                elseif($password!=$re_pass){SetMessage(54);$error=1;}
                if($chRollStatus==true){
                    $role       = intval($_POST['role']);
                    if($role==0){SetMessage(array(36,'User role'));$error=1;}
                    elseif($role==SUPERADMIN_USER){SetMessage(array(63,'User role'));$error=__LINE__;}
                    else{
                        $rData = $db->get_rowData($general->table(20),'rlID',$role);
                        if(empty($rData)){SetMessage(41);$error=1;}

                    }
                }else{$role=USER_ROLE_TYPE;}
                if(!in_array($bID,$aStatus)){SetMessage(array(63,'Branch '));$error=__LINE__;}

                if(!isset($error)){
                    $salt = md5(rand(0,9).'S'.rand(0,9).'a@'.rand(0,9).'l'.rand(0,9).'a'.rand(0,9).'m');
                    $encPas = md5($password.$salt);
                    $data = array(
                        'rlID'      => $role,
                        'bID'       => $bID,
                        'uFullName' => $name,
                        'uLoginName'=> $username,
                        'uPassword' => $encPas,
                        'uPassSalt' => $salt
                    );
                    $erp->arrayUserInfoAdd($data);
                    $insert = $db->insert($general->table($tPTbl),$data);
                    if($insert){
                        $general->redirect($pUrl,array(29,'User'));
                    }
                    else{SetMessage(66);}
                }
            }
        ?>
        <?php show_msg();?> 
        <div class="col-md-6">
            <form class="form-horizontal" role="form" method="POST" action="">
                <table class="only_show colum_none_border">
                    <tr>
                        <td>Full name : </td>
                        <td>
                            <input type="text" required="required" value="<?=@$_POST['name']?>" autofocus="autofocus" class="span3" name="name">
                        </td>
                    </tr>

                    <tr>
                        <td>Username: </td>
                        <td>
                            <input type="text" required="required" value="<?=@$_POST['username']?>" class="span3" name="username">
                        </td>
                    </tr>
                    <tr>
                        <td>Password: </td>
                        <td>
                            <input type="password" required="required" value="" class="span3" name="password">
                        </td>
                    </tr>
                    <tr>
                        <td>Confirm password: </td>
                        <td>
                            <input type="password" required="required" value="" class="span3" name="re_password">
                        </td>
                    </tr>
                    <tr>
                        <td>Branch</td>
                        <td><?php $erp->dropdownBranch('branch',$aStatus,(isset($_POST['user_for']))?$_POST['user_for']:USER_BID,'user_span3','y'); ?></td>
                    </tr>
                    <?php
                        if($chRollStatus==true){
                        ?>
                        <tr>
                            <td>User role</td>
                            <td>
                                <select name="role" class="user_span3" required="required">
                                    <option value="">Select role</option>
                                    <?php
                                        $roles = $db->selectAll($general->table(20),'where IsActive=1 and rlID!='.SUPERADMIN_USER);
                                        foreach($roles as $r){
                                        ?>
                                        <option value="<?=$r['rlID']?>" <?=$general->selected($r['rlID'],@$_POST['role'])?>><?=$r['rlTitle']?></option>
                                        <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <?php
                        }
                    ?>
					<tr>
                        <td>Contact info : </td>
                        <td><input type="text" class="span3" name="contact"></td>
                    </tr>
                    <tr>
                        <td>Email : </td>
                        <td><input type="text" class="span3" name="email"></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="add" class="btn btn-success" value="Submit"></td>
                    </tr>
                </table>
            </form>
        </div>
        <?php
        }
        elseif(isset($_GET['edit'])){
            if($eStatus==false){$general->redirect(URL,array(59,$rModule['cmTitle']));}
            $uID = intval($_GET['edit']);
            $u = $db->get_rowData($general->table($tPTbl),'uID',$uID);
            if(empty($u)){$general->redirect($pUrl,array(37,'user'));}
            if(isset($_POST['edit'])){
                $name           = $_POST['name'];
                $username       = $_POST['username'];
                $contact        = $_POST['contact'];
                $email          = $_POST['email'];
                $bID            = intval($_POST['branch']);
                if(empty($name)){SetMessage(array(36,'Full name'));$error=1;}
                if(empty($username)){SetMessage(array(36,'Username'));$error=1;}
                else{
                    $check = $db->check_available($general->table($tPTbl)," where uLoginName = '".$username."' and uID!=".$uID);
                    if($check==false){SetMessage(55);$error=1;}
                }
                if(isset($_POST['chp'])){
                    $password   = $_POST['password'];
                    $re_pass    = $_POST['re_password'];   
                    if(empty($password)){SetMessage(array(36,'Password'));$error=1;}
                    elseif($password!=$re_pass){SetMessage(54);$error=1;}
                    $salt = md5(rand(0,9).'n'.rand(0,9).'a@'.rand(0,9).'*'.rand(0,9).'a'.rand(0,9).'v');
                    $encPas = md5($password.$salt);
                }
                else{
                    $salt =$u['uPassSalt'];
                    $encPas = $u['uPassword'];
                }
                if($chRollStatus==true){
                    $role       = intval($_POST['role']);
                    if($role==0){SetMessage(array(36,'User role'));$error=1;}
                    elseif($role==SUPERADMIN_USER){SetMessage(array(63,'User role'));$error=__LINE__;}
                    else{
                        $rData = $db->get_rowData($general->table(20),'rlID',$role);
                        if(empty($rData)){SetMessage(41);$error=1;}

                    }
                }else{$role=USER_ROLE_TYPE;}
                if(!in_array($bID,$aStatus)){SetMessage(array(63,'Branch '));$error=__LINE__;}

                if(!isset($error)){
                    $data = array(
                        'rlID'      => $role,
                        'bID'       => $bID,
                        'uFullName' => $name,
                        'uContact'  => $contact,
                        'uEmail'    => $email,
                        'uLoginName'=> $username,
                        'uPassword' => $encPas,
                        'uPassSalt' => $salt
                    );
                    $erp->arrayUserInfoAdd($data);
                    $where=array('uID'=>$uID);
                    $update=$db->update($general->table($tPTbl),$data,$where);
                    if($update){
                        $general->redirect($pUrl,array(30,'User'));
                    }
                    else{SetMessage(66);}
                }
            }
            $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$u['uFullName'],1=>'Edit');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header"><?=$rModule['cmTitle']?> edit</h2>
        <?php show_msg();?>
        <div class="col-md-6">
            <form class="form-horizontal" role="form" method="POST" action="">
                <table class="only_show colum_none_border">
                    <tr>
                        <td>Full name : </td>
                        <td>
                            <input type="text" required="required" value="<?=$u['uFullName']?>" autofocus="autofocus" class="span3" name="name">
                        </td>
                    </tr>

                    <tr>
                        <td>Username: </td>
                        <td>
                            <input type="text" required="required" value="<?=$u['uLoginName']?>" class="span3" name="username">
                        </td>
                    </tr>
                    <tr>
                        <td>Change Passwort</td>
                        <td><input type="checkbox" name="chp" value="1"></td>
                    </tr>
                    <tr>
                        <td>Password: </td>
                        <td>
                            <input type="password" value="" class="span3" name="password">
                        </td>
                    </tr>
                    <tr>
                        <td>Confirm password: </td>
                        <td>
                            <input type="password" value="" class="span3" name="re_password">
                        </td>
                    </tr>
                    <tr>
                        <td>Branch</td>
                        <td><?php $erp->dropdownBranch('branch',$aStatus,(isset($_POST['user_for']))?$_POST['user_for']:USER_BID,'user_span3','y'); ?></td>
                    </tr>
                    <?php
                        if($chRollStatus==true){
                        ?>
                        <tr>
                            <td>User role</td>
                            <td>
                                <select name="role" class="user_span3" required="required">
                                    <option value="">Select role</option>
                                    <?php
                                        $roles = $db->selectAll($general->table(20),'where IsActive=1 and rlID!='.SUPERADMIN_USER);
                                        foreach($roles as $r){
                                        ?>
                                        <option value="<?=$r['rlID']?>" <?=$general->selected($r['rlID'],@$_POST['role'])?>><?=$r['rlTitle']?></option>
                                        <?php
                                        }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <?php
                        }
                    ?>
                    <tr>
                        <td>Contact info : </td>
                        <td><input type="text" value="<?=$u['uContact']?>" class="span3" name="contact"></td>
                    </tr>
                    <tr>
                        <td>Email : </td>
                        <td><input type="text" value="<?=$u['uEmail']?>" class="span3" name="email"></td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="edit" class="btn btn-success" value="Submit"></td>
                    </tr>
                </table>
            </form>
        </div>
        <?php
        }
        else{
            $shAllStatus = $db->permission(29);
            /*if(isset($_GET['all_user'])&&$shAllStatus==true){*/
            if(!empty($aStatus)){
                $addBtn     = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add '.$rModule['cmTitle'].'</button></a>';
            }else{$addBtn   ='';}
            /*if($shAllStatus==true){
            $addBtn.='<a href="'.$pUrl.'&all_user"><button type="button" class="btn btn-default">All '.$rModule['cmTitle'].'</button></a>';
            }*/
            $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
            $rowPP = 20;
            $sqlQuery = " where rlID!=".SUPERADMIN_USER;
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
            $pageination    = $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
            $users   = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
            $total = $pageination['start'];
            $link       = $pUrl.'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
        ?>
        <?php show_msg();?>
        <div class="col-lg-12">
            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Branch</th>
                        <th>Edit</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                        foreach($users as $u){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$u['uFullName']?></td>
                            <td><?=$u['uLoginName']?></td>
                            <td><?=$erp->userRoleNameByID($u['rlID'])?></td>
                            <td><?=$erp->brandNameByID($u['bID'])?></td>
                            <td><a href="<?=$pUrl?>&edit=<?=$u['uID']?>" class="btn btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                            </td>
                            <td><?=$general->onclickChangeBTN($u['uID'],$general->checked(1,$u['IsActive']))?></td>
                        </tr>
                        <?php
                            $general->onclickChangeJavaScript($tPTbl,'uID');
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
            /*}
            else{
            if($db->checkRole(17)==true){
            $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add '.$rModule['cmTitle'].'</button></a>';
            }else{$addBtn='';}
            if($shAllStatus==true){
            $addBtn.='<a href="'.$pUrl.'&all_user"><button type="button" class="btn btn-default">All '.$rModule['cmTitle'].'</button></a>';
            }
            $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
            $rowPP = 10;
            $sqlQuery = " where cID = ".USER_BID.' and rlID!='.SUPERADMIN_USER;
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
            $pageination    = $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
            $users   = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
            $total = $pageination['start'];
            ?>
            <?php show_msg();?>
            <div class="col-lg-12">
            <table class="table table-striped table-bordered table-hover">
            <thead>
            <tr>
            <th>Full Name</th>
            <th>Username</th>
            <th>Role</th>
            <?php
            if(USER_BID==ROOT_CID){
            ?>
            <th>User For</th>
            <?php
            }
            ?>
            <th>Edit</th>
            <th>Status</th>
            </tr>
            </thead>

            <tbody>
            <?php
            foreach($users as $u){
            ?>
            <tr>
            <td><?=$u['uFullName']?></td>
            <td><?=$u['uLoginName']?></td>
            <td><?=$erp->userRoleNameByID($u['rlID'])?></td>
            <?php
            if(USER_BID==ROOT_CID){
            ?><td><?=$erp->customerNameByID($u['cID'])?></td><?php
            }
            ?>
            <td><a href="<?=$pUrl?>&edit=<?=$u['uID']?>">
            <button class="btn btn-xs btn-info">
            <i class="ace-icon fa fa-pencil bigger-120"></i>
            </button>
            </a>
            </td>
            <td><?=$general->onclickChangeBTN($u['uID'],$general->checked(1,$u['IsActive']))?></td>
            </tr>
            <?php
            $general->onclickChangeJavaScript($tPTbl,'uID');
            }    
            ?>
            </tbody>
            </table>
            </div>
            <?php
            }*/
        }
    }
?>

