<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>

<div class="col-sm-12">
    <div class="col-sm-12">
        <div class="col-sm-10">    
            <table>
                <tr>
                    <td class="al_right">Branch :&nbsp;</td>
                    <td>
                        <?php
                            $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['sales_branch']))?$_GET['sales_branch']:USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch'); ?>
                    </td>
                    <td colspan="3"> 
                        &nbsp; From  <input type="text" value="<?=(isset($_GET['st']))?$_GET['st']:''?>" style="width: 72px;margin:0px 4px;" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">

                        &nbsp;  To &nbsp; <input type="text" value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 72px;margin:0px 4px;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">

                        &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>

                    </td>
                </tr>


                <tr style="height:30px;">
                    <td class="al_right">&nbsp; Brand :&nbsp; </td>
                    <td colspan="4"><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text width100 search_select_drop','',' onchange="moving_brand_change()"','All Brand'); ?>
                        Category : &nbsp; 
                        <?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',(isset($_GET['c_cate']))?$_GET['c_cate']:'','purchase_text width100 search_select_drop','',' onchange="moving_cat_change()"','All'); ?>

                        &nbsp; 
                        <?php
                            $d='n';
                            if(isset($_GET['c_i_code'])){
                                $pID=intval($_GET['c_i_code']);
                                $p=$erp->productInfoByID($pID);
                                if(!empty($p)){$d='e';}
                            }
                        ?>
                        <?php
                            if($d=='n'){
                            ?>
                            <select id="c_i_code" style="width: 200px;" class="search_select_drop"><option value="">All Product</option></select>
                            <?php
                            }else{
                            ?>
                            <select id="c_i_code" style="width: 200px;" class="search_select_drop"><option value="">All Product</option><option value="<?=$p['pID']?>" selected="selected"><?=$p['pName']?></option></select>
                            <?php
                            }
                            $d=(isset($_GET['filter_by']))?$_GET['filter_by']:''; ?>
                        <select id="filter_by" onchange="stock_moving_report_type_change()" class="search_select_drop">
                            <option value="sale" <?=$general->selected($d,'sale')?>>Sales</option>
                            <!--<option value="branch">BRANCH</option>-->
                            <option value="sales_persons" <?=$general->selected($d,'sales_persons')?>>Salesperson</option>
                            <option value="all_cus_stock" <?=$general->selected($d,'all_cus_stock')?>>All Customers</option>
                            <option value="salse_by_cus" <?=$general->selected($d,'salse_by_cus')?>>Customer </option>
                            <option value="slow_moving" <?=$general->selected($d,'slow_moving')?>>Slow Moving</option>
                            <option value="fast_moving" <?=$general->selected($d,'fast_moving')?>>Fast Moving</option>
                        </select>
                        &nbsp; &nbsp; 
                    </td>
                    <td>

                        <div id="custom_filter" style="display: none;margin:0 3px;width: 120px">
                            <div id="pur_one_field">
                                <select id="filter_sub" class="search_select_drop" style="width: 120px;margin:0 5px;">
                                    <option value="">Loading..</option>
                                </select>
                            </div>
                            <div id="pur_multi_field" style="display: none;margin: 0px 4px;width: 250px"></div>
                        </div>
                    </td>

                </tr>
                <tr style="height:22px;">
                    <td>&nbsp;</td>
                    <td>
                        <?php
                            $d='s';
                            if(isset($_GET['s_type'])){$d=$_GET['s_type'];}
                        ?>
                        <label><input type="radio" name="stype" value="s" <?=$general->checked('s',$d)?>>  Summary</label> &nbsp; 
                        <label><input type="radio" name="stype" value="d" <?=$general->checked('d',$d)?>>  Details</label> 
                    </td>
                    <td><input type="button" onclick="stock_moving_report('','',1)" class="btn btn-success" value="Search" style="margin:0 3px;"></td>
                </tr>
            </table>
            <script type="text/javascript">$(document).ready(function(){stock_moving_report('','');});</script>
        </div>           
        <div class="col-lg-2 pull-right" id="f_total"></div>
    </div>
    <div id="message_show_box"><?php show_msg();?></div>
    <div id="stock_moving_report" class="col-sm-12 small_image"></div>
</div>
<?php
?>
