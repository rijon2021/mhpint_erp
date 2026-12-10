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
            
        </table>
    </div>
    <div class="col-lg-2 pull-right" id="f_total"></div>
</div>
