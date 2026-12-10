<?php
    $pbStatus=$db->modulePermission(87,'bID');
    $data=array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div class="col-sm-12">
    <div class="pull-left" style="width: 700px;">
        <table>
            <tr>
                <td style="width: 53px;">Branch</td>
                <td><?php
                    $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch'); ?>
                </td>
                <td colspan="2"> 
                    &nbsp; From  <input type="text" value="<?=(isset($_GET['st']))?$_GET['st']:''?>" style="width: 72px;margin:0px 4px;" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">

                    &nbsp;  To &nbsp; <input type="text" value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 72px;margin:0px 4px;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">
                    Export &nbsp;<?php $erp->reportDownloadButton();?>
                </td>
                <td>
                </td>
            </tr>
        </table>
        <table>
            <tr>
                <td style="width: 53px">&nbsp;</td>
                <td>
                <?php $d=(isset($_GET['filter_by']))?$_GET['filter_by']:''; ?>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop">
                        <option value="grand" <?=$general->selected($d,'grand')?>>Gross Profit</option>
                        <option value="all_cus" <?=$general->selected($d,'all_cus')?>>All Customers</option>
                        <option value="cus_sale_one" <?=$general->selected($d,'cus_sale_one')?>>Customers</option>
                        <option value="sale_by" <?=$general->selected($d,'sale_by')?>>All Salesperson</option>
                        <option value="sale_by_one" <?=$general->selected($d,'sale_by_one')?>>Salesperson</option>
                        <option value="cat_all_s" <?=$general->selected($d,'cat_all_s')?>>All Category</option>
                        <option value="cat" <?=$general->selected($d,'cat')?>>Category</option>
                        <option value="brand" <?=$general->selected($d,'brand')?>>Brand</option>
                        <option value="item" <?=$general->selected($d,'item')?>>Item</option>
                    </select>
                </td>
                <td id="custom_filter" style="<?=($d!='all_cus')?'display: none':''?>">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop" style="width: 246px;">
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
                    <div id="pur_multi_field" style="display: none;margin:0 4px;" class="small_image"></div>
                </td>
                <td> <input type="button" onclick="profit_summery_report('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
        <script type="text/javascript">$(document).ready(function(){profit_summery_report('','');});</script>
    </div>
    <div class="pull-right" id="f_total"></div>
    <div id="message_show_box"><?php show_msg();?></div>
</div>
<div id="profit_summery_report" class="col-sm-12 small_image small_image" style="margin-top: 20px;"></div>
