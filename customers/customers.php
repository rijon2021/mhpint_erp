<?php
    $tPTbl = 103;

    $pageTitle  = 'Customer';
    $viewRole   = 16;
    $addRole    = 14;
    $editRole   = 15;
    $sbaStatus = $db->permission($addRole,'bID');
    $sbeStatus = $db->permission($editRole,'bID');
    $pbStatus   = $db->permission($viewRole,'bID');

    if(isset($_GET['add'])){
        if(empty($sbaStatus)){$general->redirect($pUrl,array(52,$pageTitle));}
        $data = array($pUrl=>$rModule['cmTitle'],1=>'Add '.$pageTitle);$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $company        = $_POST["company"];
            $contact_person = $_POST["contact_person"];
            $mpo_code       = $_POST["mpo_code"];
            $country        = intval($_POST["country"]);
            $represent      = intval($_POST["represent"]);
            $city           = $_POST["city"];
            $address        = $_POST["address"];
            $email          = $_POST["email"];
            $phone          = $_POST["phone"];
            $website        = $_POST["website"];
            $op_bal         = floatval($_POST['op_bal']);
            $column_type    = intval($_POST['column_type']);
            $ccID           = intval($_POST["cus_category"]);
            $prcID          = intval($_POST["cus_pr_category"]);
            if(USER_ROLE_TYPE!=SALSE_USER&&USER_ROLE_TYPE!=BRANCH_USER){$bID=intval($_POST["branch"]);}
            else{$bID=USER_BID;}
            if(!in_array($bID,$sbaStatus)){$error=__LINE__;SetMessage(63,'Branch');}
            if(empty($company)){SetMessage(36,'Company');$error=1;}
           /* if(empty($contact_person)){SetMessage(36,'Contact person');$error=1;}*/
            if(empty($address)){SetMessage(17);$error=1;}
            if($country==0){SetMessage(13);$error=1;}
            else{
                $c = $db->get_rowData($general->table(4),'conId',$country);
                if(empty($c)){SetMessage(13);$error=1;}
            }
            $b=$erp->branchInfoByID($bID);
            if(empty($b)){SetMessage(63,'Branch');$error=__LINE__;}
            elseif($b['bOpBalLedger']==0){SetMessage(129);$error=__LINE__;}
            else{
                $obl=$erp->accLedgerInfoByID($b['bOpBalLedger']);
                if(empty($obl)){SetMessage(129);$error=__LINE__;}
                if($obl['bID']!=$bID){SetMessage(129);$error=__LINE__;}
            }
            $cFor = USER_BID;
            $cusCatInfo = $db->get_rowData($general->table(40),'ccID',$ccID);
            if(empty($cusCatInfo)){
                SetMessage(array(63,'Customer category'));$error=__LINE__;
            }
            elseif($cusCatInfo['IsActive']==0){SetMessage(63,$cusCatInfo['ccTitle']);$error=__LINE__;}
            $priceCatInfo = $db->get_rowData($general->table(41),'prcID',$prcID);
            if(empty($priceCatInfo)){
                SetMessage(array(63,'Price category'));$error=__LINE__;
            }elseif($priceCatInfo['IsActive']==0){SetMessage(63,$priceCatInfo['prcTitle']);$error=__LINE__;}
            $caID=$erp->accSettingsValueByKey('new_cus_ca');
            $ca=$db->get_rowData($general->table(62),'caID',$caID);
            if(empty($ca)){SetMessage(128,$pageTitle);$error=__LINE__;}
            if($erp->accColumnValidityCheck($column_type)==false){SetMessage(63,'Column Type');$error=__LINE__;}
            if(!isset($error)){
                $cityInfo = $db->getRowData($general->table(5),"where conId=".$country." and ctName = '".$city."'");
                if(empty($cityInfo)){
                    $data=array('conId'=>$country,'ctName'=>$city);
                    $ctId=$db->insert($general->table(5),$data,'getId');
                }
                else{$ctId=$cityInfo['ctId'];}
                if(USER_ROLE_TYPE==SALSE_USER){$to=UID;}else{$to=0;}
                if(!isset($error)){
                    $lCode=$erp->accNewLedger($caID,$bID,$b['bInvPrf'],$company,$city);
                    $data = array(
                        'lCode'         => $lCode,
                        'cCompanyName'  => $company,
                        'cContactPerson'=> $contact_person,
                        'cMpoCode'      => $mpo_code,
                        'cRepBy'        => $represent,
                        'conId'         => $country,
                        'ctId'          => $ctId,
                        'ccID'          => $ccID,
                        'prcID'         => $prcID,
                        'bID'           => $bID,
                        'cAddress'      => $address,
                        'cEmail'        => $email,
                        'cPhone'        => $phone,
                        'cWebsite'      => $website,
                        'toID'          => $to,
                        'cFor'          => $cFor
                    );
                    $erp->arrayUserInfoAdd($data);
                    $insert = $db->insert($general->table(22),$data);
                    if($insert){
                        $l=$erp->accLedgerInfoBycode($lCode);
                        SetMessage(29,$pageTitle);
                        $lg=array($l['lID'],$b['bOpBalLedger']);
                        $nvInfo=$erp->accNewOpeningVoucherInformationCreate($column_type,$op_bal);
                        $erp->accNewVoucherCreate($bID,ACCOUNT_OPENING_BALANCE_VCID,'Opening',TODAY_TIME,$lg,$nvInfo['pms'],$nvInfo['prs'],$nvInfo['dr'],$nvInfo['cr'],'Op','Yes',VE_TYPE_OPENING_BALANCE,$l['lID']);
                        $general->redirect($pUrl);
                    }
                }
            }
        }
        show_msg();
    ?> 
    <div class="col-sm-5 pull-left">
        <form class="form-horizontal" role="form" method="POST" action="">
            <table class="table s_table">
                <tr>
                    <td class="al_right">Branch</td>
                    <td><?php $erp->dropdownBranch('branch',$sbaStatus,(isset($_POST['branch']))?$_POST['branch']:USER_BID,'supplier_select_box search_select_drop','y');?></td>
                </tr>
                <tr>
                    <td class="al_right">Customer/Company Name : </td>
                    <td>
                        <input type="text" required value="<?=@$_POST['company']?>" id="cus_txt_input" class="supplier_text_box" name="company">
                        <script type="text/javascript">
                            $(document).on('keyup','#cus_txt_input',function(){customer_entry_list();});
                            $(document).on('change','#cus_txt_input',function(){customer_entry_list();});
                            function customer_entry_list(){
                                var cus_name    = $('#cus_txt_input').val();
                                var acc_branch  = $('#branch').val();
                                if(cus_name!=''){
                                    $('#temp_cus_info').html(loadingImage);
                                    jx.load('ajax/operation.php?customer_entry_list='+cus_name+'&acc_branch='+acc_branch,function(data){
                                        $('#temp_cus_info').html(data);
                                    });
                                }
                            }
                        </script>
                    </td>
                </tr>
                <tr>
                    <td class="al_right">MPO Name : </td>
                    <td>
                        <input type="text" value="<?=@$_POST['cContactPerson']?>"  class="supplier_text_box" name="contact_person">
                    </td>
                </tr>
                <tr>
                    <td class="al_right">MPO Code : </td>
                    <td>
                        <input type="text" value="<?=@$_POST['mpo_code']?>"  class="supplier_text_box" name="mpo_code">
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Country : </td>
                    <td>
                        <input type="hidden" value="" id="sup_country_ols">
                        <select class="supplier_select_box search_select_drop" id="sup_country" name="country" required onchange="autocoplete_sup_city(this.value)">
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
                    <td class="al_right">City : </td>
                    <td>
                        <input list="com_citys" type="text" name="city" value="<?=(isset($_POST['city']))?$_POST['city']:'Dhaka'?>" class="supplier_text_box" required autocomplete="off">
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
                    <td class="al_right" style="vertical-align: top;">Address : </td>
                    <td><textarea name="address" class="supplier_text_box" required><?=@$_POST['address']?></textarea></td>
                </tr>
                <tr>
                    <td class="al_right">Phone/Mobile : </td>
                    <td><input type="text" name="phone" class="supplier_text_box"  value="<?=@$_POST['phone']?>"></td>
                </tr>
                <tr>
                    <td class="al_right">Customer category</td>
                    <td><?=$db->dropdownInput(40,'cus_category','ccID','ccTitle',@$_POST['cus_category'],'supplier_select_box search_select_drop','y')?></td>
                </tr>

                <tr>
                    <td class="al_right">Price category</td>
                    <td><?=$db->dropdownInput(41,'cus_pr_category','prcID','prcTitle',@$_POST['cus_category'],'supplier_select_box search_select_drop','y')?></td>

                </tr>
                <tr>
                    <td class="al_right">Email : </td>
                    <td><input type="text" value="<?=@$_POST['email']?>" class="supplier_text_box" name="email"></td>
                </tr>
                <tr>
                    <td class="al_right">Website : </td>
                    <td colspan="3">
                        <input type="text" value="<?=@$_POST['website']?>" class="supplier_text_box" name="website">
                    </td>

                </tr>
                <tr>
                    <td class="al_right">Represent By</td>
                    <td>
                        <select name="represent" class="supplier_select_box search_select_drop">
                            <?php
                                $users=$db->selectAll($general->table(17),'where uID!='.SUPERADMIN_USER.' and IsActive=1');
                                foreach($users as $u){ ?><option value="<?=$u['uID']?>" <?=$general->selected(UID,$u['uID'])?>><?=$u['uFullName']?></option><?php } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Opening Balance :</td>
                    <td>
                        <input type="text" name="op_bal" value="<?=(isset($_POST['op_bal']))?$_POST['op_bal']:"0.00"?>">
                        <?php $erp->accColumnNameSelectOption(@$_POST['column_type'],'column_type');?>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="add" class="btn btn-success" value="Submit"></td>
                </tr>
            </table>
        </form>
    </div>
    <div class="col-lg-5 pull-right small_image" id="temp_cus_info"></div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        if(empty($editRole)){$general->redirect($pUrl,array(52,$pageTitle));}
        $edit = intval($_GET['edit']);
        $c = $db->get_rowData($general->table($tPTbl),'cID',$edit);
        $customer = $db->get_rowData($general->table(22),'cID',$c['cID']);
     
        if(empty($c)){$general->redirect($pUrl,array(37,$pageTitle));}
        else if(!in_array($c['bID'],$sbeStatus)){$general->redirect($pUrl,array(52,'This '.$pageTitle));}
            $general->arrayContentShow($c);
        if(isset($_POST['edit'])){
            $company        = $_POST["company"];
            $contact_person = $_POST["contact_person"];
            $mpo_code       = $_POST["mpo_code"];
            $country        = intval($_POST["country"]);
            $represent      = intval($_POST["represent"]);
            $city           = $_POST["city"];
            $address        = $_POST["address"];
            $email          = $_POST["email"];
            $phone          = $_POST["phone"];
            $website        = $_POST["website"];
            $ccID           = intval($_POST["cus_category"]);
            $prcID          = intval($_POST["cus_pr_category"]);
            //$branch=intval($_POST["branch"]);
            //$b=$erp->branchInfoByID($branch);
            //if(empty($b)){$error=__LINE__;SetMessage(63,'Branch');}
            //else if(!in_array($c['bID'],$sbeStatus)){$general->redirect($pUrl,array(52,'This '.$pageTitle.' for This Branch'));}
            if(empty($company)){SetMessage(array(36,'Company'));$error=1;}
           /* if(empty($contact_person)){SetMessage(array(36,'Contact person'));$error=1;}*/
            if(empty($address)){SetMessage(17);$error=1;}
            if($country==0){SetMessage(13);$error=1;}
            else{
                $cun = $db->get_rowData($general->table(4),'conId',$country);
                if(empty($cun)){SetMessage(13);$error=1;}
            }
            $cFor = USER_BID;
            $cusCatInfo = $db->get_rowData($general->table(40),'ccID',$ccID);
            if(empty($cusCatInfo)){
                SetMessage(array(63,'Customer category'));$error=__LINE__;
            }
            elseif($cusCatInfo['IsActive']==0){SetMessage(array(63,$cusCatInfo['ccTitle']));$error=__LINE__;}
            $priceCatInfo = $db->get_rowData($general->table(41),'prcID',$prcID);
            if(empty($priceCatInfo)){
                SetMessage(array(63,'Price category'));$error=__LINE__;
            }elseif($priceCatInfo['IsActive']==0){SetMessage(array(63,$priceCatInfo['prcTitle']));$error=__LINE__;}
            if(!isset($error)){
                $cityInfo = $db->getRowData($general->table(5),"where conId=".$country." and ctName = '".$city."'");
                if(empty($cityInfo)){
                    $data=array('conId'=>$country,'ctName'=>$city);
                    $ctId=$db->insert($general->table(5),$data,'getId');
                }
                else{$ctId=$cityInfo['ctId'];}
                if(USER_ROLE_TYPE==SALSE_USER){$to=$userData['uID'];}else{$to=0;}
                if(!isset($error)){
                    $data = array(
                        'cCompanyName'  => $company,
                        'cContactPerson'=> $contact_person,
                        'cMpoCode'      => $mpo_code,
                        'cRepBy'        => $represent,
                        'conId'         => $country,
                        'ctId'          => $ctId,
                        'ccID'          => $ccID,
                        'prcID'         => $prcID,
                        'cAddress'      => $address,
                        'cEmail'        => $email,
                        'cPhone'        => $phone,
                        'cWebsite'      => $website,
                        'toID'          => $to,
                        'cFor'          => $cFor,
                        'modifiedBy'    => UID,
                        'modifiedOn'    => TIME
                    );
                    $where=array('cID'=>$edit);
                    $update=$db->update($general->table(22),$data,$where);
                    if($update){
                        $data=array(
                            'lTitle'        => $company,
                            'modifiedBy'    => UID,
                            'modifiedOn'    => TIME
                        );
                        $where=array('lCode'=>$c['lCode']);
                        $update=$db->update($general->table(64),$data,$where);
                        if($update==true){
                            $general->redirect($pUrl,array(30,$pageTitle));
                        }else{SetMessage(66);}
                    }else{SetMessage(66);}
                }
            }
        }
        $data = array($pUrl=>$pageTitle,'javascript:void()'=>$c['cCompanyName'],1=>'Edit');$general->breadcrumb($data);
        
        
    ?>
    <?php show_msg();?>
    <div class="col-sm-9">
        <div class="col-sm-9">
            <form class="form-horizontal" role="form" method="POST" action="">
                <table class="table s_table">
                    <tr>
                        <td class="al_right">Branch: </td>
                        <td><?=$erp->branchNameByID($c['bID'])?></td>
                    </tr>
                    <tr>
                        <td class="al_right">Customer/Company Name : </td>
                        <td>
                            <input type="text" required value="<?=$c['cCompanyName']?>" class="supplier_text_box" name="company">
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">MPO Name  : </td>
                        <td>
                            <input type="text" value="<?=$c['cContactPerson']?>" class="supplier_text_box" name="contact_person">
                        </td>
                    </tr> 
                    <tr>
                        <td class="al_right">MPO Code  : </td>
                        <td>
                            <input type="text" value="<?=$customer['cMpoCode']?>" class="supplier_text_box" name="mpo_code">
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">Country : </td>
                        <td>
                            <input type="hidden" value="" id="sup_country_ols">
                            <select class="supplier_select_box search_select_drop" id="sup_country" name="country" required onchange="autocoplete_sup_city(this.value)">
                                <option value="">Select Country</option>
                                <?php
                                    $countrys = $db->selectAll($general->table(4),'where IsActive = 1');
                                    foreach($countrys as $con){
                                    ?>
                                    <option value="<?=$con['conId']?>" <?=$general->selected($c['conId'],$con['conId'])?>><?=$con['conName']?></option>
                                    <?php
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right">City : </td>
                        <td>
                            <input list="com_citys" type="text" name="city" value="<?=$c['city']?>" class="supplier_text_box" required autocomplete="off">
                            <datalist id="com_citys">
                                <?php
                                    $citys = $db->selectAll($general->table(5),'where conId = '.$c['conId']);
                                    foreach($citys as $ct){
                                    ?>
                                    <option value="<?=$ct['ctName']?>">
                                    <?php
                                    }
                                ?>
                            </datalist>
                        </td>
                    </tr>
                    <tr>
                        <td class="al_right" style="vertical-align: top;">Address : </td>
                        <td><textarea name="address" class="supplier_text_box" required><?=$c['cAddress']?></textarea></td>
                    </tr>
                    <tr>
                        <td class="al_right">Phone/Mobile : </td>
                        <td><input type="text" name="phone" class="supplier_text_box" value="<?=$c['cPhone']?>"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Customer category</td>
                        <td><?=$db->dropdownInput(40,'cus_category','ccID','ccTitle',$c['ccID'],'supplier_select_box search_select_drop')?></td>
                    </tr>

                    <tr>
                        <td class="al_right">Price category</td>
                        <td><?=$db->dropdownInput(41,'cus_pr_category','prcID','prcTitle',$c['prcID'],'supplier_select_box search_select_drop')?></td>

                    </tr>
                    <tr>
                        <td class="al_right">Email : </td>
                        <td><input type="text" value="<?=$c['cEmail']?>" class="supplier_text_box" name="email"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Website : </td>
                        <td colspan="3"><input type="text" value="<?=$c['cWebsite']?>" class="supplier_text_box" name="website"></td>
                    </tr>
                    <tr>
                        <td class="al_right">Represent By</td>
                        <td>
                            <select name="represent" class="supplier_select_box search_select_drop">
                                <?php
                                    $users=$db->selectAll($general->table(17),'where uID!='.SUPERADMIN_USER.' and IsActive=1');
                                    foreach($users as $u){ ?><option value="<?=$u['uID']?>" <?=$general->selected(UID,$u['uID'])?>><?=$u['uFullName']?></option><?php } ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td>&nbsp;</td>
                        <td><input type="submit" name="edit" class="btn btn-success" value="Submit"></td>
                    </tr>
                </table>
            </form>
        </div>
    </div>
    <?php
    }
    else{
        $shInCus=$db->permission(55,'bID');
        $addBtn='';
        if(!empty($sbaStatus)){
            $addBtn.='<a href="'.$pUrl.'&add" class="btn btn-default">Add '.$pageTitle.'</a>';
        }
        if(isset($_GET['inactives_cus'])){
            $tt='Active Customer';
            $ttu='Inactive Customer';
            $tu='';
            $tg='&inactives_cus=1';
        }
        else{
            $tt='Inactive Customers';
            $ttu='Active Customers';
            $tu='&inactives_cus=1';
            $tg='';
        }
        if(!empty($shInCus)){$addBtn.='&nbsp;&nbsp;<a href="'.$pUrl.$tu.'" class="btn btn-default">'.$tt.'</a>';}
        $data = array($pUrl.$tg=>$ttu);$general->breadcrumb($data,$addBtn);
        $nLink = array();
        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_comp'){$searchOrder = ' order by cCompanyName '.$orderBy;}
            elseif($sby=='sb_ln'){$searchOrder = ' order by lCode '.$orderBy;}
            elseif($sby=='sb_contper'){$searchOrder = ' order by cContactPerson '.$orderBy;}
            elseif($sby=='sb_cont'){$searchOrder = ' order by country '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by city '.$orderBy;}
            else{$searchOrder='order by cCompanyName asc';}
        }
        else{
            $searchOrder='order by cCompanyName asc';
            $sby='';
            $ord='';
        }
        $query=array();
        if(isset($_GET['s'])){
            $searchArray = array(
                'sb_br' => array('t'=>'i','col'=>'bID '),
                'sb_rep' => array('t'=>'i','col'=>'cRepBy '),
                'sb_cat' => array('t'=>'i','col'=>'ccID '),
                /*'sb_br'     =>'bID',
                'sb_rep'    =>'cRepBy',
                'sb_cat'    =>'ccID',*/

                'sb_comp'   =>'cCompanyName',
                'sb_email'  =>'cEmail'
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
        $query[]='bId in ('.implode(',',$pbStatus).')';
        if(!empty($nLink)){foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}}
        $rowPP = 100;
        if(isset($_GET['inactives_cus'])){
            if(empty($shInCus)){$general->redirect($pUrl,52,'Inactive customer');}
            $query[]='IsActive=0';
            $query[]='bId in ('.implode(',',$shInCus).')';
        }
        else{
            $query[]='IsActive=1';
        }
        //$sqlQuery = "where cID!=".ROOT_CID." and cFor=".$userData['cID']." ".$sQuery." ".$searchOrder;
        $sqlQuery = "where ".implode(' and ',$query)." ".$searchOrder;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
        $pageination= $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
        $customers  = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
        $general->arrayContentShow($customers);
        $total      = $pageination['start'];
        $tUrl       = $pUrl.$nextLink;
        $link       = $tUrl.$tg.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
    ?>  
    <?php show_msg();?>
    <div class="col-lg-12">
        <form action="" method="GET">
            <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
            <div style="padding:10px;">
                <table class="col-lg-12 customers_table_list">
                    <tbody>
                        <tr>
                            <td class="al_right">Branch &nbsp;</td>
                            <td>
                                <?php $erp->dropdownBranch('sb_br',$pbStatus,(isset($_GET['sb_br']))?$_GET['sb_br']:USER_BID,'purchase_select_box search_select_drop','','onchange="salseUserByBranch(this.value)"','All Branch');?>
                            </td>
                            <td class="al_right">Sales Person &nbsp;</td>
                            <td>
                                <script type="text/javascript">
                                    function salseUserByBranch(bId){
                                        $('#sb_rep').html('<option value="">Loading....</option>');
                                        $(".search_select_drop").select2();
                                        jx.load('ajax/operation.php?salse_rep_by_branch='+bId,function(data){
                                            $('#sb_rep').html(data);
                                            $(".search_select_drop").select2();
                                        });
                                    }
                                </script>
                                <select name="sb_rep" id="sb_rep" class="purchase_select_box search_select_drop">
                                    <option value="">All</option>
                                    <?php
                                        $users=$erp->allUsers();
                                        foreach($users as $u){ ?><option value="<?=$u['uID']?>" <?=$general->selected((isset($_GET['sb_rep']))?$_GET['sb_rep']:UID,$u['uID'])?>><?=$u['uFullName']?></option><?php } ?>
                                </select>
                                &nbsp;&nbsp;&nbsp;	Customer category &nbsp;
                                <?=$db->dropdownInput(40,'sb_cat','ccID','ccTitle',@$_GET['sb_cat'],'purchase_select_box search_select_drop','','','All')?>
                            </td>


                        </tr>
                        <tr>
                            <td class="al_right">Company &nbsp;</td>
                            <td><input type="text" name="sb_comp" class="purchase_text_box" value="<?=@$_GET['sb_comp']?>"></td>
                            <td class="al_right">Email &nbsp;</td>
                            <td><input type="text" name="sb_email" class="purchase_text_box" value="<?=@$_GET['sb_email']?>"> &nbsp; &nbsp;
                                <input class="btn btn-success" type="submit" name="s" value="Search">
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
        <table class="table table-striped table-bordered table-hover only_show">
            <tr>
                <th>SN</th>
                <th><a href="<?=$general->sorting($sby,$ord,'sb_comp',$tUrl)?>">Company</a></th>
                <th class="nowrap"><a href="<?=$general->sorting($sby,$ord,'sb_ln',$tUrl)?>">Ledger ID.</a></th>
                <th><a href="<?=$general->sorting($sby,$ord,'sb_contper',$tUrl)?>">MPO Name</a></th>
                <th><a href="<?=$general->sorting($sby,$ord,'sb_ct',$tUrl)?>">City</a></th>
                <th>Branch</th>
                <th>Email</th>
                <th>Phone</th>
                <th class="nowrap">Rep BY</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            <tbody>
                <?php
                    foreach($customers as $c){
                    ?>
                    <tr>
                        <td><?=$total++?></td>
                        <td><?=$c['cCompanyName']?></td>
                        <td class="nowrap"><a href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$c['lCode']?>" target="_blank"><?=$c['lCode']?></a></td>
                        <td><?=$c['cContactPerson']?></td>
                        <td><?=$c['city']?></td>
                        <td><?=$c['bName']?></td>
                        <td><?=$c['cEmail']?></td>
                        <td><?=$c['cPhone']?></td>
                        <td class="nowrap"><?=$erp->userNameByID($c['cRepBy'])?></td>
                        <td><a href="<?=$pUrl?>&edit=<?=$c['cID']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td>
                        <td><?=$general->onclickChangeBTN($c['cID'],$general->checked(1,$c['IsActive']))?></td>
                    </tr>
                    <?php
                    }    
                ?>
            </tbody>
        </table>
        <div style="text-align: center;"><ul class="pagination"><?php $general->pagination($cp,$pageination['TotalPage'],$link,'btn');?></ul></div>
    </div>
    <?php
        $general->onclickChangeJavaScript($tPTbl,'cID');
    }
?>