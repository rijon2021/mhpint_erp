<?php
    $data = array($pUrl=>$rModule['cmTitle'],1=>'Profile');$general->breadcrumb($data);
?>
<div class="col-lg-4 pull-left">
    <table class="only_show colum_none_border">
        <tr><td>Name</td>           <td><?=$userData['uFullName']?></td></tr>
        <tr><td>Username</td>       <td><?=$userData['uLoginName']?></td></tr>
        <tr><td>Branch</td>         <td><?=$erp->branchNameByID($userData['bID'])?></td></tr>
        <tr><td>User Role</td>      <td><?=$db->get_data($general->table(20),'rlID',$userData['rlID'],'rlTitle')?></td></tr>
        <tr><td>Contact Info</td>   <td><?=$userData['uContact']?></td></tr>
        <tr><td>Email</td>          <td><?=$userData['uEmail']?></td></tr>
    </table>
</div>
<div class="col-lg-7 pull-right">
    <script type="text/javascript">
        function showPassForm(){
            $('#pass_form').toggle();
        }
    </script>
    <?php
        if (isset($_POST['change'])){
            $oldPass=$_POST['oldPass'];
            $newPass=$_POST['newPass'];
            $conPass=$_POST['conPass'];
            if(empty($oldPass)){
                SetMessage(array(36,'Password'));$error=__LINE__;
            }else{
                $oPassword=md5($oldPass.$userData['uPassSalt']);
                if($oPassword==$userData['uPassword']){
                    if(empty($newPass)){
                        SetMessage(array(36,'New Password'));$error=__LINE__;
                    }
                    elseif($newPass!=$conPass){
                        SetMessage(54);$error=__LINE__;
                    }
                    else{
                        $nPassword=md5($newPass.$userData['uPassSalt']);
                        $data = array(
                            'uPassword' => $nPassword,
                            'modifiedBy'=> UID,
                            'modifiedOn'=> TIME
                        );
                        $uID=$userData['uID'];
                        $where=array('uID'=>$uID);
                        $update=$db->update($general->table(17),$data,$where);
                        if($update){
                            SetMessage(225);
                        }
                        else{SetMessage(66);}    
                    }
                }else{SetMessage(224);$error=__LINE__;}
            }
        }
    ?>
    <?php show_msg();?>
    <div class="col-lg-12"><a href="javascript:void()" onclick="showPassForm()" class="btn btn-large btn-success">Change Password</a></div>
    <div class="col-lg-11" id="pass_form" style="display: none; padding: 5px; margin: 5px;">
        <?php show_msg();?>
        <form action="" method="POST">
            <table width="300" class="only_show">
                <tr>
                    <td>Old Password</td>
                    <td><input type="password" name="oldPass" required="required" value=""></td>
                </tr>
                <tr>
                    <td>New Password</td>
                    <td><input type="password" name="newPass" required="required" value=""></td>
                </tr>
                <tr>
                    <td>Confirm Password</td>
                    <td><input type="password" name="conPass" required="required" value=""></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="change" value="Submit" class="btn btn-success"></td>
                </tr>
            </table>
        </form>
    </div>
</div>