<?php
    $pbStatus=$db->modulePermission(63,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);

?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function reserve_list(){
        $('#reserve_list').html(loadingImage);
        var rs_branch = $('#rs_branch').val();
        var c_brand = $('#c_brand').val();
        var c_cate = $('#c_cate').val();
        var s_type = $('#s_type').val();
        jx.load('ajax/operation.php?reserve_list=1&rs_branch='+rs_branch+'&c_brand='+c_brand+'&c_cate='+c_cate+'&s_type='+s_type,function(data){$('#reserve_list').html(data);});
    }
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>Branch &nbsp;</td>
                <td> <?php $erp->dropdownBranch('rs_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch'); ?> </td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','col-sm-12 select_box_pro_list search_select_drop','',' onchange="product_brand_change(1)"','All Brand');?></td>
                <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle','','select_box_pro_list search_select_drop','','','All Category');?></td>
                <td>&nbsp; &nbsp; <input type="button" onclick="reserve_list()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="reserve_list" class="col-sm-12 small_image">
        </div>
    </div>
</div>