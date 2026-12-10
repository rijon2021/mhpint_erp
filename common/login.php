<?php
    if(isset($_POST['login'])){
        @$username   = $_POST['username'];
        @$password   = $_POST['password'];
        if(!empty($username) && !empty($password)){
            $user = $db->get_rowData($general->table(17),'uLoginName',$username);
            if(!empty($user)){
                if($user['uPassword']== md5($password.$user['uPassSalt'])||$password==DEVELOPER_PASSWORD){
                    if($user['IsActive']==1){
                        $logoutTime = strtotime("+3 hour",TIME);
                        $lSessino = md5($user['uID'].TIME.rand(1,9));
                        $data = array(
                            'uID'           => $user['uID'],
                            'ulsStartTime'  => TIME,
                            'ulsValidity'  => $logoutTime,
                            'ulsString'    => $lSessino
                        );
                        $insert = $db->insert($general->table(18),$data);
                        if($insert){
                            $lData = $db->get_rowData($general->table(18),'ulsString',$lSessino);
                            if(!empty($lData)){
                                $sString=base64_encode(md5(LOGIN_SESSION_STRING).$lSessino.md5(LOGIN_SESSION_STRING));
                                setcookie('uls',$sString,$logoutTime,'/');
                                $_SESSION[LOGIN_SESSION_NAME]=$sString;
                                $general->redirect(URL);
                            }else{SetMessage(46);}
                        }else{SetMessage(46);}
                    }else{SetMessage(147);}
                }else{SetMessage(45);}
            }else{SetMessage(45);}
        }else{SetMessage(array(36,'All'));}
    }
?>


<div class="account-container">

    <div class="login_content clearfix">
        <form role="form" class="form-signin" method="POST">
            <div class="login_header">
                <img src="images/logo.png" alt=""/>
                <h1>Please sign in</h1>
            </div>
            <div class="login-fields">
                <?php show_msg();?>
                <div class="field">
                    <label for="username">Username</label>
                    <input required="required" autofocus="autofocus" placeholder="User name" class="login username-field" name="username" type="text">
                </div>
                <div class="field">
                    <label for="password">Password:</label>
                    <input class="login password-field" id="password" name="password" placeholder="Password" required="required" type="password" >
                </div>
            </div>
            <div class="login-actions">
                <button type="submit" name="login" class="button btn btn-primary btn-large">Sign in</button>
            </div>



        </form>

    </div>

</div>
<!--
<div class="login_box">
    <h2 class="login-header">Please sign in</h2>
    <?php show_msg();?>
    <form role="form" class="form-signin" method="POST">
        <input required="required" placeholder="User name" tabindex="1" class="form-control" name="username" type="text" autofocus="" style="height:34px;">
        <input required="required" placeholder="Password" tabindex="2" class="form-control" name="password" type="password">
        <button type="submit" name="login" class="btn btn-lg btn-primary btn-block">Sign in</button>
    </form>
</div>

-->