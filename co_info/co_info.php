<h2 class="sub-header">Company Info</h2>
<div class="co_info_form">
    <?php
        $ci = $db->get_rowData($general->table(2),'id',COMPANY_INFO_ROW);
        if(!empty($ci)){
            if(isset($_POST['edit'])){
                $txtname        = $_POST["txtname"];
                $txtaddress     = $_POST["txtaddress"];
                $txtaddress2    = $_POST["txtaddress2"];
                $txtphone       = $_POST["txtphone"];
                $txtfax         = $_POST["txtfax"];
                $txtemail       = $_POST["txtemail"];
                $txtbcemail     = $_POST["txtbcemail"];
                $txtmobile      = $_POST["txtmobile"];
                $txtweb         = $_POST["txtweb"];
                $txtwarranty    = $_POST["txtwarranty"];
                $txtwarranty2   = $_POST["txtwarranty2"];
                if(empty($txtname)){SetMessage(1);$error=1;}
                if(empty($txtaddress)){SetMessage(2);$error=1;}
                if(!empty($txtemail)){if(!filter_var($txtemail,FILTER_VALIDATE_EMAIL)){SetMessage(3);$error=1;}}
                if(!empty($txtbcemail)){if(!filter_var($txtbcemail,FILTER_VALIDATE_EMAIL)){SetMessage(3);$error=1;}}
                if(!isset($error)){

                    $fileName   = $_FILES["file"]["name"];
                    $destination= 'images/';
                    if(!empty($fileName)){
                        $tempImage  = $_FILES['file']['tmp_name']; 
                        $extension=explode('.', $fileName);
                        $extension=end($extension);
                        $extension=strtolower($extension);
                        if($extension == 'png'){
                            if($_FILES['file']['size']<1024*200){
                                $imageName = 'logo.png';
                                move_uploaded_file($tempImage,$destination.$imageName);
                            }
                            else{
                                SetMessage(62);$error=1;
                            }
                        }
                        else{SetMessage(61);$error=1;}
                    }
                    $fileName   = $_FILES["file_inv"]["name"];
                    if(!empty($fileName)){
                        $tempImage  = $_FILES['file_inv']['tmp_name']; 
                        $extension=explode('.', $fileName);
                        $extension=end($extension);
                        $extension=strtolower($extension);
                        if($extension == 'jpg'){
                            if($_FILES['file']['size']<1024*200){
                                $imageName = 'logo.jpg';
                                move_uploaded_file($tempImage,$destination.$imageName);
                            }
                            else{
                                SetMessage(62);$error=1;
                            }
                        }
                        else{SetMessage(223);$error=1;}
                    }

                    $fileName1   = $_FILES["p_logo1"]["name"];
                    if(!empty($fileName1)){
                        $tempImage1  = $_FILES['p_logo1']['tmp_name']; 
                        $extension1=explode('.', $fileName1);
                        $extension1=end($extension1);
                        $extension1=strtolower($extension1);
                        if($extension1 == 'jpg'){
                            if($_FILES['p_logo1']['size']<1024*200){
                                $imageName1 = 'plogo1.jpg';
                                move_uploaded_file($tempImage1,$destination.$imageName1);
                            }
                            else{
                                SetMessage(62);$error=1;
                            }
                        }else{SetMessage(223);$error=1;}
                    }
                    elseif(!empty($_POST['rmv_logo1'])){
                        unlink($destination.'/plogo1.jpg');
                    }
                    $fileName2   = $_FILES["p_logo2"]["name"];
                    if(!empty($fileName2)){
                        $tempImage2  = $_FILES['p_logo2']['tmp_name']; 
                        $extension2=explode('.', $fileName2);
                        $extension2=end($extension2);
                        $extension2=strtolower($extension2);
                        if($extension2 == 'jpg'){
                            if($_FILES['p_logo2']['size']<1024*200){
                                $imageName2 = 'plogo2.jpg';
                                move_uploaded_file($tempImage2,$destination.$imageName2);
                            }
                            else{
                                SetMessage(62);$error=1;
                            }
                        }
                        else{SetMessage(223);$error=1;}
                    }
                    elseif(!empty($_POST['rmv_logo2'])){
                        unlink($destination.'/plogo2.jpg');
                    }

                    $fileName3   = $_FILES["p_logo3"]["name"];
                    if(!empty($fileName3)){
                        $tempImage3  = $_FILES['p_logo3']['tmp_name']; 
                        $extension3=explode('.', $fileName3);
                        $extension3=end($extension3);
                        $extension3=strtolower($extension3);
                        if($extension3 == 'jpg'){
                            if($_FILES['p_logo3']['size']<1024*200){
                                $imageName3 = 'plogo3.jpg';
                                move_uploaded_file($tempImage3,$destination.$imageName3);
                            }
                            else{
                                SetMessage(62);$error=1;
                            }
                        }
                        else{SetMessage(223);$error=1;}
                    }
                    elseif(!empty($_POST['rmv_logo3'])){
                        unlink($destination.'/plogo3.jpg');
                    }

                    if(!isset($error)){
                        $data = array(
                            'CompanyName'   => $txtname,
                            'Address'       => $txtaddress,
                            'Address2'      => $txtaddress2,
                            'Phone'         => $txtphone,
                            'Fax'           => $txtfax,
                            'Email'         => $txtemail,
                            'dbBackupEmail' => $txtbcemail,
                            'Mobile'        => $txtmobile,
                            'WebSite'       => $txtweb,
                            'Warranty'      => $txtwarranty,
                            'Warranty2'      => $txtwarranty2,
                        );
                        $where = array('id'=>COMPANY_INFO_ROW);
                        $update = $db->update($general->table(2),$data,$where);
                        if($update){
                            $general->redirect($pUrl,4);
                        }
                    }
                }
            }
            show_msg();
        ?>
        <form class="form-horizontal" role="form" method="POST" action="" enctype="multipart/form-data">
            <table class="table table-bordered table-hover co_info">
                <tr>
                    <td>Company name :</td>
                    <td><input type="text" name="txtname" class="col-xs-10 col-sm-10" value="<?=$ci['CompanyName']?>"></td>
                </tr>
                <tr>
                    <td>Address 1:</td>
                    <td><input type="text" name="txtaddress" class="col-xs-10 col-sm-10" maxlength="60" value="<?=$ci['Address']?>"></td>
                </tr>
                <tr>
                    <td>Address 2:</td>
                    <td><input type="text" name="txtaddress2" class="col-xs-10 col-sm-10" maxlength="60" value="<?=$ci['Address2']?>"></td>
                </tr>
                <tr>
                    <td>Phone :</td>
                    <td><input type="text" name="txtphone" class="col-xs-10 col-sm-10" value="<?=$ci['Phone']?>"></td>
                </tr>
                <tr>
                    <td>Mobile :</td>
                    <td><input type="text" name="txtmobile" class="col-xs-10 col-sm-10" value="<?=$ci['Mobile']?>"></td>
                </tr>
                <tr>
                    <td>Fax :</td>
                    <td><input type="text" name="txtfax" class="col-xs-10 col-sm-10" value="<?=$ci['Fax']?>"></td>
                </tr>
                <tr>
                    <td>Email :</td>
                    <td><input type="text" name="txtemail" class="col-xs-10 col-sm-10" value="<?=$ci['Email']?>"></td>
                </tr>
                <tr>
                    <td>Db Backup Email :</td>
                    <td><input type="email" name="txtbcemail" class="col-xs-10 col-sm-10" value="<?=$ci['dbBackupEmail']?>"></td>
                </tr>
                <tr>
                    <td>Website :</td>
                    <td><input type="text" name="txtweb" class="col-xs-10 col-sm-10" value="<?=$ci['WebSite']?>"></td>
                </tr>
                <tr>
                    <td>Warranty 1:</td>
                    <td><b class="pull-left">Warranty # : </b><input type="text" name="txtwarranty" class="col-xs-9" maxlength="100" value="<?=$ci['Warranty']?>"></td>
                </tr>
                <tr>
                    <td>Warranty 2:</td>
                    <td><input type="text" name="txtwarranty2" class="col-xs-10 col-sm-10" maxlength="100" value="<?=$ci['Warranty2']?>"></td>
                </tr>
            </table>
            <h2>Logos</h2>
            <table class="table table-bordered table-hover co_info">
                <tr>
                    <td>Company Logo</td>
                    <td><div class="ambs_logo"><img src="<?=URL?>/images/logo.png" alt="logo"></div></td>
                    <td><input type="file" name="file"></td>
                </tr>
                <tr>
                    <td>Main Logo</td>
                    <td><img src="<?=URL?>/images/logo.jpg" alt="logo"></td>
                    <td><input type="file" name="file_inv"></td>
                </tr>
                <?php
                    for($i=1;$i<=3;$i++){
                    ?>
                    <tr>
                        <td>Product Logo <?=$i?>:</td>
                        <td>  
                            <div>
                                <img src="<?=URL?>/images/plogo<?=$i?>.jpg" alt="Product Logo">
                            </div>
                            <input type="checkbox" name="rmv_logo<?=$i?>">&nbsp;Remove.
                        </td>
                        <td><input type="file" name="p_logo<?=$i?>"></td>
                    </tr>
                    <?php
                    }
                ?>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="edit" value="Update" class="btn btn-success" style="margin-top:5px;"></td>
                </tr>
            </table>
        </form>
        <?php
        }
        else{
            echo '<h1>Please contact your Devloper to fix this.</h1>';
        }
    ?>
</div>