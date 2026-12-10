<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(96,'bID');
?>
<div id="message_show_box"><?php show_msg();?></div>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td class="al_right">Branch :</td>
                <td><?php $erp->dropdownBranch('sale_branch',$pbStatus,'','purchase_select_box search_select_drop','','','All Branch');?></td>
                <td> From </td><td><input type="text" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> To </td><td><input type="text" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> <input type="button" onclick="requisiton_list()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="requisiton_list" class="col-sm-12 small_image"></div>
    </div>
</div>
<?php
?>
