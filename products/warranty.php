<?php
    $pbStatus=$db->modulePermission(32,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<script type="text/javascript">
    function warenty_list(currentPage){
        $('#delivery_list').html(loadingImage);
        var st       = $('#startdate').val();
        var et       = $('#enddate').val();
        var sale_branch = $('#sale_branch').val();
        var cus_i_code = $('#cus_i_code').val();
        var sr_no = $('#sr_no').val();
        var dl_id = $('#dl_id').val();
        var inv_id = $('#inv_id').val();
        
        var searchString= 'ajax/operation.php?warrenty_list=1&st='+st+'&et='+et+'&sale_branch='+sale_branch+'&cus_i_code='+cus_i_code+'&sr_no='+sr_no+'&dl_id='+dl_id+'&inv_id='+inv_id+'&'+PAGE_INATION_CURRENT_PAGE_NAME+'='+currentPage;

        jx.load(searchString,function(data){$('#delivery_list').html(data);});
    }
</script>
<div id="message_show_box"><?php show_msg();?></div>
<div class="col-sm-12 ">
    <div class="col-sm-12">
        <table style="margin-bottom:5px;">
            <tr style="height:32px">
                <td class="al_right">&nbsp; From:</td>
				<td><input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker"></td>
                <td> To </td>
				<td><input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker"></td>
                <td class="al_right">&nbsp; Branch :&nbsp;</td>
                <td>
                    <?php $erp->dropdownBranch('sale_branch',$pbStatus,'','width150 search_select_drop','','onchange="sale_branch_change()"'); ?>
                </td>
                <td class="al_right">&nbsp; Customer : &nbsp;</td>
                <td>
                    <select id="cus_i_code" class="purchase_select_box search_select_drop">
                        <?php
                            $customers = $db->selectAll($general->table(22),'where bID='.$branchs[0]['bID'].' and IsActive=1 order by cCompanyName asc');
                            if(!empty($customers)){
                            ?>
                            <option value="">All Customer</option>
                            <?php
                                foreach($customers as $c){
                                ?><option value="<?=$c['cID']?>"><?=$c['cCompanyName']?></option><?php
                                }
                            }
                            else{
                            ?>
                            <option value="">All Customer</option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
				<td class="al_right">&nbsp; Serial No:</td>
                <td colspan="3"><input type="text" style="width: 173px;margin:0px 4px;" id="sr_no"></td>
                <td class="al_right">&nbsp; Delivery ID :&nbsp; </td>
                <td><input type="text" class="width148" id="dl_id"></td>
                <td class="al_right">&nbsp; Invoice ID : &nbsp;</td>
                <td><input style="width:156px;" type="text" id="inv_id"></td>
                <td>&nbsp; <input type="button" onclick="warenty_list();" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
                
            </tr>
        </table><br>
        <div id="delivery_list" class="col-sm-12 small_image" style="height: 200px; overflow-y: auto;"></div>
        <div class="col-sm-12 small_image">
            <div id="delivery_details" class="col-lg-7 pull-left"></div>
            <div id="delivery_serial" class="col-lg-4 pull-right"></div>
        </div>
    </div>
</div>
<?php
?>
