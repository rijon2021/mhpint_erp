<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(59,'bID');
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function sale_quotation_list(){
        $('#sale_quotation_list').html(loadingImage);
        var sDate = $('#startdate').val();
        var eDate = $('#enddate').val();
        var sale_branch = $('#sale_branch').val();
        jx.load('ajax/operation.php?sale_quotation_list='+sale_branch+'&st='+sDate+'&et='+eDate,function(data){
            $('#sale_quotation_list').html(data);
        });
    }
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
				<td> From &nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td>&nbsp;  To &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td class="al_right">&nbsp; Branch : &nbsp; </td>
                <td><?php $erp->dropdownBranch('sale_branch',$pbStatus,'','width100 search_select_drop','','','All Branch');?></td>
                
                <td> &nbsp; <input type="button" onclick="sale_quotation_list()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="sale_quotation_list" class="col-sm-12 small_image"></div>
    </div>
</div>
<?php
?>
