<?php
    $tPTbl = 6;
    $sbaStatus = $db->permission(8,'bID');
    $sbeStatus = $db->permission(9,'bID');
    $pbStatus = $db->permission(10,'bID');
    if(isset($_GET['add'])){
        if(empty($sbaStatus)){$general->redirect($pUrl,array(52,'supplier'));}
        $caID=$erp->accSettingsValueByKey('new_sup_ca');
        $ca=$db->get_rowData($general->table(62),'caID',$caID);
        if(empty($ca)){$general->redirect($pUrl,128,'Supplier');}
        $data = array($pUrl=>$rModule['cmTitle'],'1'=>'Add');$general->breadcrumb($data);
        if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
        if(isset($_POST['add'])){
            $company    = $_POST["company"];
            $country    = intval($_POST["country"]);
            $bID        = intval($_POST["acc_branch"]);
            $city       = $_POST["city"];
            $cont_no    = $_POST["cont_no"];
            $cont_name  = $_POST["cont_name"];
            $address    = $_POST["address"];
            $email      = $_POST["email"];
            $website    = $_POST["website"];
            $op_bal         = floatval($_POST['op_bal']);
            $column_type    = intval($_POST['column_type']);
            if(empty($company)){SetMessage(12);$error=__LINE__;}
            $b=$db->get_rowData($general->table(39),'bID',$bID);
            if(empty($b)){SetMessage(array(63,'Branch'));$error=__LINE__;}
            elseif(!in_array($bID,$sbaStatus)){SetMessage(array(63,'Branch'));$error=__LINE__;}
            elseif($b['bOpBalLedger']==0){SetMessage(129);$error=__LINE__;}
            else{
                $obl=$erp->accLedgerInfoByID($b['bOpBalLedger']);
                if(empty($obl)){SetMessage(129);$error=__LINE__;}
                if($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
            }
            if($country==0){SetMessage(13);$error=1;}
            else{
                $c = $db->get_rowData($general->table(4),'conId',$country);
                if(empty($c)){SetMessage(13);$error=1;}
            }
            if(empty($city)){SetMessage(14);$error=1;}
            if(empty($cont_no)){SetMessage(15);$error=1;}
            if(empty($cont_name)){SetMessage(16);$error=1;}
            if(empty($address)){SetMessage(17);$error=1;}

            if($erp->accColumnValidityCheck($column_type)==false){SetMessage(63,'Column Type');$error=__LINE__;}
            if(!isset($error)){
                $cityInfo = $db->getRowData($general->table(5),"where conId=".$country." and ctName = '".$city."'");
                if(empty($cityInfo)){
                    $data=array('conId'=>$country,'ctName'=>$city);
                    $ctId=$db->insert($general->table(5),$data,'getId');
                    if($ctId==false){SetMessage(66);$error=__LINE__;}
                }
                else{$ctId=$cityInfo['ctId'];}
                if(!isset($error)){
                    $lCode=$erp->accNewLedger($caID,$bID,$b['bInvPrf'],$company,$city);
                    $data = array(
                        'lCode'             => $lCode,
                        'supCompanyName'    => $company,
                        'conId'             => $country,
                        'ctId'              => $ctId,
                        'bID'               => $bID,
                        'supAddress'        => $address,
                        'supContactNumbers' => $cont_no,
                        'supContactName'    => $cont_name,
                        'supEmail'          => $email,
                        'supWebsite'        => $website
                    );
                    $erp->arrayUserInfoAdd($data);
                    $insert = $db->insert($general->table($tPTbl),$data);
                    if($insert){
                        $l=$erp->accLedgerInfoBycode($lCode);
                        $lg=array($l['lID'],$b['bOpBalLedger']);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate($column_type,$op_bal);
                        $erp->accNewVoucherCreate($bID,ACCOUNT_OPENING_BALANCE_VCID,'Opening',TODAY_TIME,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','Yes',VE_TYPE_OPENING_BALANCE,$l['lID']);
                        $general->redirect($pUrl,18);
                    }
                }
            }
        }
    ?>

    <h2 class="sub-header">Supplier Add</h2>
    <?php show_msg();?>
    <div class="col-lg-5 pull-left">
        <form method="post" action="" method="POST">
            <table>
                <tr>
                    <td>Branch</td>
                    <td>
                        <?php $erp->dropdownBranch('acc_branch',$sbaStatus,(isset($_POST['acc_branch']))?$_POST['acc_branch']:USER_BID,'supplier_select_box search_select_drop','y');?>
                    </td>
                </tr>
                <tr>
                    <td>Company</td>
                    <td><input type="text" required="required" class="supplier_text_box" value="" name="company" id="sup_txt_input">
                        <script type="text/javascript">
                            $(document).on('keyup','#sup_txt_input',function(){customer_entry_list();});
                            $(document).on('change','#sup_txt_input',function(){customer_entry_list();});
                            function customer_entry_list(){
                                var sup_name    = $('#sup_txt_input').val();
                                var acc_branch  = $('#acc_branch').val();
                                if(sup_name!=''){
                                    $('#temp_sup_info').html(loadingImage);
                                    jx.load('ajax/operation.php?supplier_entry_list='+sup_name+'&acc_branch='+acc_branch,function(data){
                                        $('#temp_sup_info').html(data);
                                    });
                                }
                            }
                        </script>
                    </td>
                </tr>
                <tr>
                    <td>Country</td>
                    <td>
                        <input type="hidden" value="" id="sup_country_ols">
                        <select class="search_select_drop supplier_select_box" id="sup_country" name="country" required="required" onchange="autocoplete_sup_city(this.value)">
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
                    </td>
                </tr>
                <tr>
                    <td>State/city</td>
                    <td>
                        <input list="com_citys" type="text" name="city" value="Dhaka" class="supplier_text_box" required="required" autocomplete="off" />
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
                    </td>
                </tr>
                <tr>
                    <td>Contact No</td>
                    <td><input type="text" id="cont_no" class="supplier_text_box" value="" name="cont_no" required="required"></td>
                </tr>
                <tr>
                    <td>Contact Name</td>
                    <td><input type="text" id="cont_name" class="supplier_text_box" value="" name="cont_name" required="required"></td>
                </tr>
                <tr>
                    <td>Address</td>
                    <td><textarea class="supplier_text_box supplier_textarea" id="address" name="address" required="required"></textarea></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><input type="text" id="inputEmail" class="supplier_text_box" value="" name="email"></td>
                </tr>
                <tr>
                    <td>Website</td>
                    <td><input type="text" id="website" class="supplier_text_box" value="" name="website"></td>
                </tr>
                <tr>
                    <td class="al_right">Opening Balance :</td>
                    <td>
                        <input type="text" name="op_bal" value="<?=(isset($_POST['op_bal']))?$_POST['op_bal']:"0.00"?>">
                        <?php $erp->accColumnNameSelectOption(isset($_POST['column_type'])?$_POST['column_type']:ACCOUNT_COLUMN_TYPE_CREDIT,'column_type');?>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="add" class="btn btn-success" value="Submit"></td>
                </tr>
            </table>
        </form>
    </div>
    <div class="col-lg-5 pull-right small_image" id="temp_sup_info">

    </div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        if(empty($sbeStatus)){$general->redirect($pUrl,array(59,'Supplier'));}//edit
        $s = $db->get_rowData($general->table($tPTbl),'supID',intval($_GET['edit']));
        if(empty($s)){$general->redirect($pUrl,19);}
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$s['supCompanyName'],'1'=>'Edit');$general->breadcrumb($data);
        if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
        if(isset($_POST['edit'])){
            $company    = $_POST["company"];
            $country    = intval($_POST["country"]);
            $city       = $_POST["city"];
            $cont_no    = $_POST["cont_no"];
            $cont_name  = $_POST["cont_name"];
            $address    = $_POST["address"];
            $email      = $_POST["email"];
            $website    = $_POST["website"];
            if(empty($company)){SetMessage(12);$error=1;}
            if($country==0){SetMessage(13);$error=1;}
            else{
                $c = $db->get_rowData($general->table(4),'conId',$country);
                if(empty($c)){SetMessage(13);$error=1;}
            }
            if(empty($city)){SetMessage(14);$error=1;}
            if(empty($cont_no)){SetMessage(15);$error=1;}
            if(empty($cont_name)){SetMessage(16);$error=1;}
            if(empty($address)){SetMessage(17);$error=1;}
            if(!isset($error)){
                $cityInfo = $db->getRowData($general->table(5),"where conId=".$country." and ctName = '".$city."'");
                if(empty($cityInfo)){
                    $data=array('conId'=>$country,'ctName'=>$city);
                    $ctId=$db->insert($general->table(5),$data,'getId');
                }
                else{$ctId=$cityInfo['ctId'];}

                $data = array(
                    'supCompanyName'    => $company,
                    'conId'             => $country,
                    'ctId'              => $ctId,
                    'supAddress'        => $address,
                    'supContactNumbers' => $cont_no,
                    'supContactName'    => $cont_name,
                    'supEmail'          => $email,
                    'supWebsite'        => $website,
                    'modifiedBy'        => UID,
                    'modifiedOn'        => TIME
                );
                $where = array('supID'=>$s['supID']);
                $update = $db->update($general->table($tPTbl),$data,$where);
                if($update){
                    $data=array(
                        'lTitle'        => $company,
                        'modifiedBy'    => UID,
                        'modifiedOn'    => TIME
                    );
                    $where=array('lCode'=>$s['lCode']);
                    $update=$db->update($general->table(64),$data,$where);
                    if($update==true){
                        $general->redirect($pUrl,20);
                    }else{SetMessage(66);}
                }else{SetMessage(66);}
            }
        }
    ?>
    <h2 class="sub-header">Supplier Edit</h2>
    <div class="col-lg-5">
        <form method="post" action="" method="POST">
            <div class="control-group">
                <label class="control-label" for="company">Branch : </label>
                <div class="controls  controls-box">
                    <input class="supplier_text_box" class="" type="text" value="<?=$erp->branchNameByID($s['bID'])?>" disabled>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="company">Company : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="company" required="required" class="supplier_text_box" value="<?=$s['supCompanyName']?>" name="company">
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="sup_country">Country : <span>*</span></label>
                <div class="controls controls-box">
                    <input type="hidden" value="" id="sup_country_ols">
                    <select class="supplier_select_box" id="sup_country" name="country" required="required" onchange="autocoplete_sup_city(this.value)">
                        <option value="">Select Country</option>
                        <?php
                            $countrys = $db->selectAll($general->table(4),'where IsActive = 1');
                            foreach($countrys as $c){
                            ?>
                            <option value="<?=$c['conId']?>" <?=$general->selected($s['conId'],$c['conId'])?>><?=$c['conName']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="">State/city : <span>*</span></label>
                <div class="controls controls-box">
                    <input type="text" list="com_citys" name="city" value="<?=$db->get_data($general->table(5),'ctId',$s['ctId'],'ctName')?>" class="supplier_text_box" required="required" autocomplete="off">
                    <datalist id="com_citys">
                        <?php
                            $citys = $db->selectAll($general->table(5),'where conId = '.$s['conId']);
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
                <label class="control-label" for="cont_no">Contact No : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="cont_no" class="supplier_text_box" value="<?=$s['supContactNumbers']?>" name="cont_no" required="required">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="cont_name">Contact Name : <span>*</span></label>
                <div class="controls  controls-box">
                    <input type="text" id="cont_name" class="supplier_text_box" value="<?=$s['supContactName']?>" name="cont_name" required="required">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="address">Address : <span>*</span></label>
                <div class="controls  controls-box">
                    <textarea class="supplier_text_box" id="address" name="address" required="required"><?=$s['supAddress']?></textarea>
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="inputEmail">Email : </label>
                <div class="controls controls-box">
                    <input type="text" id="inputEmail" class="supplier_text_box" value="<?=$s['supEmail']?>" name="email">
                </div>
            </div>

            <div class="control-group">
                <label class="control-label" for="website">Website : </label>
                <div class="controls controls-box">
                    <input type="text" id="website" class="supplier_text_box" value="<?=$s['supWebsite']?>" name="website">
                </div>
            </div>
            <div class="left_submit">
                <div class="control-group">
                    <label class="control-label" for="">&nbsp;</label>
                    <div class="controls  controls-box">
                        <input type="submit" class="btn btn-success" name="edit" value="Update">
                    </div>
                </div>
            </div>
        </form>
    </div>
    <?php
    }
    else{
        $shInCus=$db->permission(60,'bID');
        $addBtn='';
        if(!empty($sbaStatus)){ $addBtn = '<a href="'.$pUrl.'&add" class="btn btn-default">Add New</a>';}
        if(isset($_GET['inactives_sup'])){
            $tt='Active Suppliers';
            $tu='';
            $tg='&inactives_sup=1';
        }
        else{
            $tt='Inactive Suppliers';
            $tu='&inactives_sup=1';
            $tg='';
        }
        if(!empty($shInCus)){$addBtn.='&nbsp;&nbsp;<a href="'.$pUrl.$tu.'" class="btn btn-default">'.$tt.'</a>';}
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
    ?>
    <?php show_msg();?>
    <div class="table-responsive">
        <?php
            if(!empty($pbStatus)){
                $nLink = array();
                if(isset($_GET['sby'])){
                    $sby = $_GET['sby'];
                    $ord = @$_GET['ord'];
                    if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
                    if($sby=='sb_comp'){$searchOrder = ' order by supCompanyName '.$orderBy;}
                    elseif($sby=='sb_contact_no'){$searchOrder = ' order by supContactNumbers '.$orderBy;}
                    elseif($sby=='sb_contact_no'){$searchOrder = ' order by supContactName '.$orderBy;}
                    elseif($sby=='sb_contact_name'){$searchOrder = ' order by country '.$orderBy;}
                    elseif($sby=='sb_em'){$searchOrder = ' order by supEmail '.$orderBy;}
                    elseif($sby=='sb_si'){$searchOrder = ' order by lCode '.$orderBy;}
                    elseif($sby=='sb_br'){$searchOrder = ' order by bName '.$orderBy;}
                    else{$searchOrder='';}
                }
                else{
                    $searchOrder='';
                    $sby='';
                    $ord='';
                }
                $query=array();
                if(isset($_GET['s'])){
                    $searchArray = array(
                        'pc_comp'           =>'supCompanyName',
                        'pc_con'            =>'country',
                        'pc_br'             =>'bID',
                        'pc_contact_no'     =>'supContactNumbers',
                        'pc_contact_name'   =>'supContactName',
                        'pc_address'        =>'supAddress',
                        'pc_em'             =>'supEmail'
                    );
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
                $query[]='bId in ('.implode(',',$pbStatus).')';

                if(isset($_GET['inactives_sup'])){
                    if(empty($shInCus)){$general->redirect($pUrl,52,'Inactive customer');}
                    $query[]='IsActive=0';
                    $query[]='bId in ('.implode(',',$shInCus).')';
                }
                else{
                    $query[]='IsActive=1';
                }

                $sqlQuery = 'where '. implode(' and ',$query).' '.$searchOrder;
                $rowPP          = 30;
                //            $sqlQuery       = " order by supCompanyName asc";
                if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
                $pageination    = $general->pagination_init($general->table(104),$rowPP,$cp,$sqlQuery);
                $suplliers      = $db->selectAll($general->table(104),$sqlQuery.$pageination['limit']);
                $general->arrayContentShow($suplliers);
                $total          = $pageination['start'];
                $tUrl       = $pUrl.$nextLink;
                $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
            ?>
            <div class="col-lg-12">
                <form action="" method="GET">
                    <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                    <table style="width:300px;margin-bottom:5px;">
                        <tr>
                            <td>Branch&nbsp; </td>
                            <td><?php $erp->dropdownBranch('pc_br',$pbStatus,@$_GET['pc_br'],'purchase_select_box search_select_drop');?></td>
                            <td> &nbsp; &nbsp; <input type="submit" name="s" class="btn btn-success" value="Search"></td>
                        </tr>
                    </table>
                </form>
                <table class="table table-striped table-bordered table-hover only_show">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Branch</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_comp',$tUrl)?>">Company</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_si',$tUrl)?>">Supplier ID</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_contact_no',$tUrl)?>">Contact No</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_contact_name',$tUrl)?>">Contact Name</a></th>
                            <th>Address</th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_em',$tUrl)?>">Email</a></th>
                            <th>Edit</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <!--
                    <tr>
                    <td>&nbsp;</td>
                    <td><input type="text" name="pc_br" value="<?=@$_GET['pc_br']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_comp" value="<?=@$_GET['pc_comp']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_con" value="<?=@$_GET['pc_con']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_contact_no" value="<?=@$_GET['pc_contact_no']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_contact_name" value="<?=@$_GET['pc_contact_name']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_address" value="<?=@$_GET['pc_address']?>" class="col-lg-12"></td>
                    <td><input type="text" name="pc_em" value="<?=@$_GET['pc_em']?>" class="col-lg-12"></td>
                    <td><input type="submit" name="s" value="Search" class="btn btn-info"></td>
                    <td>&nbsp;</td>
                    </tr>
                    -->
                    <?php
                        foreach($suplliers as $s){
                        ?>
                        <tr>
                            <td><?=$total++?></td>
                            <td><?=$s['bName']?></td>
                            <td><?=$s['supCompanyName']?></td>
                            <td><?=$s['lCode']?></td>
                            <td><?=$s['supContactNumbers']?></td>
                            <td><?=$s['supContactName']?></td>
                            <td><?=$general->content_show($s['supAddress'],'br')?></td>
                            <td><?=$s['supEmail']?></td>
                            <td><a class="btn btn-info" href="<?=$pUrl?>&edit=<?=$s['supID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td>
                            <td>
                                <?php
                                    $general->onclickChangeBTN($s['supID'],$general->checked($s['IsActive']));
                                ?>
                            </td>
                        </tr>
                        <?php
                        }
                    ?>
                </table>
            </div>
            <div style="text-align: center;"><ul class="pagination"><?php $general->pagination($cp,$pageination['TotalPage'],$link,'btn');?></ul>
            </div>
        </div>
        <?php
            $general->onclickChangeJavaScript($tPTbl,'supID');
        }
        else{echo 'Any Supplier not found';}
    }
?>