<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(88,'bID');
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function sell_return_report(){
        $('#sell_return_report').html(loadingImage);
        var sDate = $('#startdate').val();
        var eDate = $('#enddate').val();
        var acc_branch=$('#acc_branch').val();
        var p_inv_id = $('#p_inv_id').val();
        jx.load('ajax/operation.php?sell_return_report='+acc_branch+'&st='+sDate+'&et='+eDate+'&p_inv_id='+p_inv_id,function(data){$('#sell_return_report').html(data);});
    }
    $(document).ready(function(){sell_return_report();});
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td> From  &nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td> &nbsp;  To  &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td> &nbsp; Branch &nbsp; </td>
                <td><?=$erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch')?></td>
                <td> &nbsp; <input type="text" id="p_inv_id" value="" placeholder="Invoice ID"></td>
                <td> &nbsp; <input type="button" onclick="sell_return_report()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="sell_return_report" class="col-sm-12 small_image report_table">
        </div>
    </div>
</div>
<?php
?>
