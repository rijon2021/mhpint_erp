<?php
    $pbStatus=$db->modulePermission(40,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data); ?>
<div class="col-sm-12">
    <div class="pull-left" style="width: 630px;">
        <table>
            <tr style="height:30px;">
                <td style="width:55px;">&nbsp; Branch &nbsp;</td>
                <td style="width:120px;"><?php $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch');?></td>
                <td colspan="2"> 
                    &nbsp; From  <input type="text" value="<?=(isset($_GET['st']))?$_GET['st']:''?>" style="width: 72px;margin:0px 4px;" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">

                    &nbsp;  To &nbsp; <input type="text" value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 72px;margin:0px 4px;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">
                    &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>
                    <?php $d=(isset($_GET['filter_by']))?$_GET['filter_by']:''; ?>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop">
                        <option value="grand" <?=$general->selected($d,'grand')?>>Grand Sales</option>
                        <option value="all_cus" <?=$general->selected($d,'all_cus')?>>All Customers</option>
                        <!--<option value="cus_sale_am" <?=$general->selected($d,'cus_sale_am')?>>Customers-Sale Amount</option>
                        <option value="cus_sale_prd" <?=$general->selected($d,'cus_sale_prd')?>>Customers-Sale Product</option>
                        <option value="sale_by" <?=$general->selected($d,'sale_by')?>>All Salesperson</option>
                        <option value="sale_by_am" <?=$general->selected($d,'sale_by_am')?>>Salesperson-Sale Amount</option>
                        <option value="sale_by_prd" <?=$general->selected($d,'sale_by_prd')?>>Salesperson-Sale Product</option>
                        <option value="cat_all" <?=$general->selected($d,'cat_all')?>>All Category</option>
                        <option value="cat" <?=$general->selected($d,'cat')?>>Category</option>
                        <option value="item" <?=$general->selected($d,'item')?>>Item</option>-->
                    </select>
                </td>
                <td id="custom_filter" style="<?=($d!='all_cus')?'display: none':''?>">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop">
                            <?php
                                if($d=='all_cus'){
                                    $cusCats=$db->selectAll($general->table(40));
                                    $s=$db->selectAll($general->table(40),'','max(ccID) as ccID');
                                    $v=(isset($_GET['custom_filter']))?$_GET['custom_filter']:'';
                                ?>
                                <option value="0">Summary</option>
                                <option value="<?=$s[0]['ccID']+5?>">Details</option>
                                <?php foreach($cusCats as $s){ ?>
                                    <option value="<?=$s['ccID']?>" <?=$general->selected($v,$s['ccID'])?>><?=$s['ccTitle']?></option>
                                    <?php }
                                }
                                else{
                                ?>
                                <option value="">Loading..</option>
                                <?php
                                }
                            ?>
                        </select>
                    </div>
                    <div id="pur_multi_field" style="display: none;margin:0 4px;"></div>
                </td>
                <td> <input type="button" onclick="sale_summery_report('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
        <script type="text/javascript">$(document).ready(function(){sale_summery_report('','');});</script>
    </div>
    <div class="pull-right" id="f_total"></div>
</div>
<div id="message_show_box"><?php show_msg();?></div>
<div id="sale_summery_report" class="col-sm-12 small_image small_image"></div>
