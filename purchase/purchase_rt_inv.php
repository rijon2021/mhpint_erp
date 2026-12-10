<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(89,'bID');
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function purchase_rt_inv(){
        $('#purchase_rt_inv').html(loadingImage);
        var sDate = $('#startdate').val();
        var eDate = $('#enddate').val();
        var acc_branch=$('#acc_branch').val();
        var p_inv_id = $('#p_inv_id').val();
        jx.load('ajax/operation.php?purchase_rt_inv='+acc_branch+'&st='+sDate+'&et='+eDate+'&p_inv_id='+p_inv_id,function(data){
            $('#purchase_rt_inv').html(data);
        });
    }
    $(document).ready(function(){purchase_rt_inv();});
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
				<td> &nbsp; From  &nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td> &nbsp; To  &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td><td>&nbsp;</td>
				<td>&nbsp; Branch &nbsp; </td>
                <td><?=$erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch')?></td>
                
				
                <td> &nbsp; Invoice ID  &nbsp; </td>
                <td><input type="text" placeholder="Invoice ID" id="p_inv_id" value=""></td>
                <td> &nbsp; <input type="button" onclick="purchase_rt_inv()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="purchase_rt_inv" class="col-sm-12 small_image report_table">
        </div>
    </div>
</div>
<?php
?>
