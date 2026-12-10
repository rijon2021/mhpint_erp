<?php
    $tPTbl = 39;
    if(isset($_GET['add'])){
        if($db->permission(30)==false){$general->redirect($pUrl,array(52,'Branche'));}
        $data = array($pUrl=>$rModule['cmTitle'],'1'=>'Add');$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $branch_name        = $_POST['branch_name'];
            $prefix             = $_POST['prefix'];
            $contact_person     = $_POST['contact_person'];
            $country            = $_POST['country'];
            $city               = $_POST['city'];
            $address            = $_POST['address'];
            $phone              = $_POST['phone'];
            $email              = $_POST['email'];

            if(empty($branch_name)){ SetMessage(array(36,'Branch Name'));$error=1;}
            if(empty($prefix)){SetMessage(36,'Prefix'); $error = 1; }
/*            if(empty($contact_person)){ SetMessage(36, array('Contact Person'));$error=1;}
            if(empty($address)){ SetMessage(36, array('Branch'));$error=1;}
            if(empty($phone)){ SetMessage(36, array('Phone No'));$error=1;}
            if(empty($email)){ SetMessage(36, array('Email'));$error=1;}
*/
            $data = array(
                'bName'         => $branch_name,
                'bInvPrf'       => $prefix,
                'conID'         => $country,
                'city'          => $city,
                'bContactPerson'=> $contact_person,
                'bPhoneNo'      => $phone,
                'bEmail'        => $email,
                'bAddress'      => $address
            );

            if(!isset($error)){
                $insert=$db->insert($general->table($tPTbl),$data);
                if($insert){
                    $general->redirect($pUrl,array(29,$pageTitle));
                }
            }
        }
        show_msg();
    ?>
    <h2 class="sub-header">Branch Add</h2>
    <div class="col-lg-5">
        <form method="post" action="" method="POST">
            <div class="control-group">
                <label class="control-label" for="branch_name">Branch name : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="branch_name" required="required" class="supplier_text_box" value="" name="branch_name">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="prefix">Invoice prefix : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="prefix" required="required" maxlength="4" class="supplier_text_box" value="<?=@$_POST['prefix']?>" name="prefix">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="contact_person">Contact Person :</label>
                <div class="controls  controls-box">
                    <input type="text" id="contact_person" class="supplier_text_box" value="" name="contact_person">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="sup_country">Country :</label>
                <div class="controls controls-box">
                    <select class="search_select_drop supplier_select_box" id="sup_country" name="country" onchange="autocoplete_sup_city(this.value)">
                        <option value="">Select Country</option>
                        <?php
                            $countrys = $db->selectAll($general->table(4),'where IsActive = 1');
                            foreach($countrys as $c)
                            {
                            ?><option value="<?=$c['conId']?>" <?=$general->selected(BANGLADES_CUNTRY_ID,$c['conId'])?>><?=$c['conName']?></option><?php
                            }
                        ?>
                    </select>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="">State/city :</label>
                <div class="controls controls-box">
                    <input type="text" list="com_citys" name="city" class="supplier_text_box" autocomplete="off">
                    <datalist id="com_citys">
                        <?php
                            $citys = $db->selectAll($general->table(5),'where conId = '.BANGLADES_CUNTRY_ID);
                            foreach($citys as $c)
                            {
                            ?>
                            <option value="<?=$c['ctName']?>">
                            <?php
                            }
                        ?>
                    </datalist>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="address">Address :</label>
                <div class="controls  controls-box">
                    <textarea class="supplier_text_box supplier_textarea" id="address" name="address"></textarea>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="inputPhone">Phone :</label>
                <div class="controls controls-box">
                    <input type="text" id="inputPhone" class="supplier_text_box" value="" name="phone">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="inputEmail">Email :</label>
                <div class="controls controls-box">
                    <input type="text" id="inputEmail" class="supplier_text_box" value="" name="email">
                </div>
            </div>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" name="add" value="Save" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        if($db->permission(34)==false){$general->redirect($pUrl,array(59,'Branche'));}
        $bID=intval($_GET['edit']);
        $s = $db->get_rowData($general->table($tPTbl),'bID',$bID);
        if(empty($s)){$general->redirect($pUrl,37,'Branch');}
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$s['bName'],'1'=>'Edit');$general->breadcrumb($data);
        if(isset($_POST['edit'])){
            $branch_name        = $_POST['branch_name'];
            $prefix             = $_POST['prefix'];
            $contact_person     = $_POST['contact_person'];
            $country            = $_POST['country'];
            $city               = $_POST['city'];
            $address            = $_POST['address'];
            $address2            = $_POST['address2'];
            $phone              = $_POST['phone'];
            $mobile             =$_POST['mobile'];
            $email              = $_POST['email'];
            //            $o_b_ledger         = intval($_POST['o_b_ledger']);

            if(empty($branch_name)){SetMessage(36,'Branch Name'); $error = 1; }
            if(empty($prefix)){SetMessage(36,'Prefix'); $error = 1; }
/*            if(empty($contact_person)){SetMessage(36,'Contact Person'); $error = 1; }
            if(empty($address)){SetMessage(36,'Address'); $error = 1; }
            if(empty($phone)){SetMessage(36,'Phone No'); $error = 1; }
            if(empty($mobile)){SetMessage(36,'Mobile No'); $error = 1; }
            if(empty($email)){SetMessage(36,'Email'); $error = 1; }*/
            // $l=$erp->accLedgerInfoByID($o_b_ledger);
            // if(empty($l)){SetMessage(63,'Opening balance ledger');$error=__LINE__;}
            // elseif($l['bID']!=$bID){SetMessage(63,'Opening balance ledger');$error=__LINE__;}
            if(!isset($error)){
                $data = array(
                    'bName'             => $branch_name,
                    'bInvPrf'           => $prefix,
                    //'bOpBalLedger'      => $o_b_ledger,
                    'conID'             => $country,
                    'city'              => $city,
                    'bContactPerson'    => $contact_person,
                    'bPhoneNo'          => $phone,
                    'bMobileNo'          => $mobile,
                    'bEmail'            => $email,
                    'bAddress'          => $address,
                    'bAddress2'          => $address2
                    
                );
                $where=array('bID'=>$s['bID']);
                $update = $db->update($general->table($tPTbl),$data,$where);
                if($update){$general->redirect($pUrl,30,'Branch');}
            }
        }
        show_msg();
    ?>
    <h2 class="sub-header">Branch Edit</h2>
    <div class="col-lg-12">
        <form method="post" action="" method="POST">
            <div class="control-group">
                <label class="control-label" for="branch_name">Branch name : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="branch_name" required="required" class="supplier_text_box" value="<?=$s['bName']?>" name="branch_name">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="prefix">Invoice prefix : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="prefix" required="required" maxlength="4" class="supplier_text_box" value="<?=$s['bInvPrf']?>" name="prefix">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="contact_person">Contact Person :</label>
                <div class="controls  controls-box">
                    <input type="text" id="contact_person" class="supplier_text_box" value="<?=$s['bContactPerson']?>" name="contact_person">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="sup_country">Country : </label>
                <div class="controls controls-box">
                    <select class="search_select_drop supplier_select_box" id="sup_country" name="country"  onchange="autocoplete_sup_city(this.value)">
                        <option value="">Select Country</option>
                        <?php
                            $countrys = $db->selectAll($general->table(4),'where IsActive = 1');
                            foreach($countrys as $c){
                            ?>
                            <option value="<?=$c['conId']?>" <?=$general->selected(BANGLADES_CUNTRY_ID,$c['conId'])?>><?=$c['conName']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="">State/city : </label>
                <div class="controls controls-box">
                    <input type="text" list="com_citys" name="city" class="supplier_text_box" value="<?=$s['city']?>" autocomplete="off">
                    <datalist id="com_citys">
                        <?php
                            $citys = $db->selectAll($general->table(5),'where conId = '.BANGLADES_CUNTRY_ID);
                            foreach($citys as $c){
                            ?>
                            <option value="<?=$c['ctName']?>">
                            <?php
                            }
                        ?>
                    </datalist>
                </div>
            </div>



            <div class="control-group">
                <label class="control-label" for="address">Address1 :</label>
                <div class="controls  controls-box">
                    <input type="text" name="address" class="supplier_text_box" maxlength="60" value="<?=$s['bAddress']?>">
                </div>
                <label class="control-label" for="address">Address2 :</label>
                <div class="controls  controls-box">
                    <input type="text" name="address2" class="supplier_text_box" maxlength="60" value="<?=$s['bAddress2']?>">
                </div>



            </div>
            <div class="control-group">
                <label class="control-label" for="inputPhone">Phone :</label>
                <div class="controls controls-box">
                    <input type="text" id="inputPhone" class="supplier_text_box" value="<?=$s['bPhoneNo']?>" name="phone">
                </div>

                <label class="control-label" for="inputPhone">Mobile :</label>
                <div class="controls controls-box">
                    <input type="text" id="inputPhone" class="supplier_text_box" value="<?=$s['bMobileNo']?>" name="mobile">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="inputEmail">Email :</label>
                <div class="controls controls-box">
                    <input type="text" id="inputEmail" class="supplier_text_box" value="<?=$s['bEmail']?>" name="email">
                </div>
            </div>
            <?php
                if($s['bOpBalLedger']!=0){
                    $bl=$erp->accLedgerInfoByID($s['bOpBalLedger']);
                }
                else{
                    $bl=array('caID'=>0);
                }
            ?>
            <div class="button_box">
                <div class="left_submit">
                    <div class="control-group">
                        <label class="control-label" for="">&nbsp;</label>
                        <div class="controls  controls-box">
                            <input type="submit" name="edit" value="Save" class="btn btn-success">
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    elseif(isset($_GET['order'])){
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>'Rearrange');$general->breadcrumb($data);
        $db->dragNdropOrder(39,5);
    }
    else{                                                                                                                            
        if($db->permission(30)==true){ $addBtn = '<a href="'.$pUrl.'&add" class="btn btn-default">Add New</a>';}else{$addBtn='';}
        if($db->permission(34)==true){ $addBtn .= '<a href="'.$pUrl.'&order" class="btn btn-default">Re Arrance</a>';}else{$addBtn='';}
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
    ?>
    <?php show_msg();?>
    <div class="table-responsive">
        <?php

            $nLink = array();
            if(isset($_GET['sby'])){
                $sby = $_GET['sby'];
                $ord = @$_GET['ord'];
                if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
                if($sby=='sb_branch_name'){$searchOrder = ' order by bName '.$orderBy;}
                elseif($sby=='sb_contact_name'){$searchOrder = ' order by bContactPerson '.$orderBy;}
                elseif($sby=='sb_email'){$searchOrder = ' order by bEmail '.$orderBy;}
                elseif($sby=='sb_city'){$searchOrder = ' order by city '.$orderBy;}
                else{$searchOrder='';}
            }
            else{
                $searchOrder='';
                $sby='';
                $ord='';
            }
            if(isset($_GET['s'])){
                $searchArray = array(
                    'pc_comp'           =>'supCompanyName',
                    'pc_con'            =>'country',
                    'pc_ct'             =>'city',
                    'pc_contact_no'     =>'supContactNumbers',
                    'pc_contact_name'   =>'supContactName',
                    'pc_address'        =>'supAddress',
                    'pc_em'             =>'supEmail'
                );
                $query=array();
                foreach($searchArray as $k=>$v){
                    $q=$general->searchQueryCreate($k,$v);
                    if(!empty($q['q'])){
                        $query[]=$q['q'];
                        $nLink[$q['u'][0]]=$q['u'][1];
                        $nLink['s']='s';
                    }
                }
            }
            $nextLink = '';
            if(!empty($nLink)){
                foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}
            }
            if(!empty($query)){
                $sQuery = ' and '. implode(' and ',$query);
            }
            else{
                $sQuery = '';
            }
            $rowPP          = 30;
            $sqlQuery       = "where bID > 0 ".$sQuery." ".$searchOrder;
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
            $pageination    = $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
            $branches       = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
            $general->arrayContentShow($branches);
            $total          = $pageination['start'];
            $tUrl           = $pUrl.$nextLink;
            $link           = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';

            $eStatus        = $db->permission(34);
        ?>
        <div class="col-lg-12">
            <form action="" method="GET">
                <table class="table table-hover only_show">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th><a href="<?=$general->sorting($sby,$ord,'pc_branch_name',$tUrl)?>">Branch name</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'pc_city',$tUrl)?>">City</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'pc_contact_per',$tUrl)?>">Contact Name</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'pc_email',$tUrl)?>">Email</a></th>
                            <?php if($eStatus==true){?><th>Edit</th><?php } ?>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tr>
                        <td>&nbsp;</td>
                        <td>
                            <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                            <input type="hidden" name="s" value="s">
                            <input type="text" name="pc_branch_name" value="<?=@$_GET['pc_branch_name']?>" class="col-lg-12">
                        </td>
                        <td><input type="text" name="pc_city" value="<?=@$_GET['pc_city']?>" class="col-lg-12"></td>
                        <td><input type="text" name="pc_contact_per" value="<?=@$_GET['pc_contact_per']?>" class="col-lg-12"></td>
                        <td><input type="text" name="pc_email" value="<?=@$_GET['pc_email']?>" class="col-lg-12"></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    <?php
                        foreach($branches as $s){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$s['bName']?></td>
                            <td><?=$s['city']?></td>
                            <td><?=$s['bContactPerson']?></td>
                            <td><?=$s['bEmail']?></td>
                            <?php if($eStatus==true){?><td><a href="<?=$pUrl?>&edit=<?=$s['bID']?>">
                                        <i class="ace-icon fa fa-pencil bigger-120"></i>
                                    </a>
                                </td><?php } ?>
                            <td>
                                <?php
                                    if($eStatus==true){
                                        $general->onclickChangeBTN($s['bID'],$general->checked($s['IsActive']));
                                    }else{echo ($s['IsActive']==1)?'Active':'Inactive';}
                                ?>
                            </td>
                        </tr>
                        <?php
                            $general->onclickChangeJavaScript($tPTbl,'bID');
                        }
                    ?>
                </table>
            </form>
        </div>
        <div style="text-align: center;"><ul class="pagination"><?php $general->pagination($cp,$pageination['TotalPage'],$link,'btn');?></ul>
        </div>
    </div>
    <?php
    }
?>