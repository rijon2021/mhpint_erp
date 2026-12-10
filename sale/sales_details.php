<?php
    $pbStatus=$db->modulePermission(44,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">$(document).ready(function(){sales_details_report()});</script>
<div class="col-sm-12">
    <div class="pull-left" style="width: 850px;">
        <table>
            <tr>
                <td>&nbsp; Branch &nbsp;</td>
                <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch');?></td>
                <td> 
                    &nbsp; From  <input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker">

                    &nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">

                    &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>

                </td>
                <td colspan="2">
                    &nbsp; Invoice ID &nbsp;
                    <input type="text" class="width100" id="inv_code" value="<?=@$_GET['inv_code']?>">
                    <a class="input_clear" href="javascript:void();" onclick="clearInputBox('inv_code')">×</a>
                </td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop">
                        <option value="sl_grand">Grand Details</option>
                        <option value="salse_by_cus">Customer</option>
                        <option value="sales_persons">Salespersons</option>
                        <option value="cat">Category</option>
                        <option value="item">Item</option>
                    </select>
                </td>

                <td id="custom_filter" style="margin:0 3px;" colspan="2">
                    <div id="pur_one_field">
                        <?php
                            ?>
                            <select id="filter_sub" style="width: 246px;" class="search_select_drop">
                                <option value="1">Summary</option>  
                                <option value="2"<?php if(isset($_GET['inv_code'])){ ?>selected="selected"<?php }?> > Details</option>     
                            </select>
                    </div>
                    <div id="pur_multi_field" style="display: none;"></div>
                </td>

                <td>
                    <input type="button" onclick="sales_details_report('','')" class="btn btn-success" value="Search" style="margin:0 3px;">
                </td>
            </tr>
        </table>
    </div>
    <div class="col-lg-2 pull-right" id="f_total"></div>
</div>
<div id="sales_details_report" class="col-sm-12 small_image"></div>
