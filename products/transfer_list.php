<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $branchs = $db->selectAll($general->table(39),'order by bName asc','bID,bName');
    $fStatus = $db->permission(53,'bID');
    $tStatus = $db->permission(54,'bID');
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function transfer_list(){
        $('#transfer_list').html(loadingImage);
        var sDate       = $('#startdate').val();
        var eDate       = $('#enddate').val();
        var fr_branch   = $('#fr_branch').val();
        var to_branch   = $('#to_branch').val();
        var searchString= 'ajax/operation.php?transfer_list=1&st='+sDate+'&et='+eDate+'&fr_branch='+fr_branch+'&to_branch='+to_branch;
        jx.load(searchString,function(data){
            $('#transfer_list').html(data);
        });
    }
    function transfer_details(transferID){
        $('#transfer_details').html(loadingImage);
        $('.transection_tr').attr('class','transection_tr transection_tr');
        $('#transection_tr'+transferID).attr('class','transection_tr_select transection_tr');
        var searchString= 'ajax/operation.php?transfer_details='+transferID;
        jx.load(searchString,function(data){
        $('#transfer_details').html(data);
        });
    }
    $(document).ready(function(){transfer_list();});
</script>

<style type="text/css">
    .transection_tr_select{font-weight: bold;}
/*    .transection_tr{font-weight: normal;}*/
</style>
<div class="col-sm-12">
    <table>
        <tr>
            <td>&nbsp; From &nbsp;</td><td><input type="text" style="width: 75px" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
            <td>&nbsp; To &nbsp;</td><td><input type="text" style="width: 75px" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
            <td>&nbsp; From Branch &nbsp;</td>
            <td><?php $erp->dropdownBranch('fr_branch',$fStatus,USER_BID,'width100 search_select_drop','','','All Branch');?> </td>
            <td>&nbsp; To Branch &nbsp;</td>
            <td><?php $erp->dropdownBranch('to_branch',$tStatus,USER_BID,'width100 search_select_drop','','','All Branch');?> </td>
            <td>&nbsp; <input type="button" onclick="transfer_list()" class="btn btn-success" value="Search"></td>
        </tr>
    </table>
</div>
<div class="col-lg-12">
    <div class="col-lg-6"><div id="transfer_list" class="col-sm-12 small_image"></div></div>
    <div class="col-lg-6 small_image" id="transfer_details"></div>
</div>
<?php
?>
