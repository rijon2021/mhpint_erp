<?php
$pbStatus=$db->modulePermission(32,'bID');
$data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<script type="text/javascript">
function delivery_list(currentPage){
    $('#delivery_list').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var sale_branch = $('#sale_branch').val();
    var sales_by  = $('#sales_by').val();
    var cus_i_code  = $('#cus_i_code').val();
    var searchString= 'ajax/operation.php?delivery_list=1&<?=PAGE_INATION_CURRENT_PAGE_NAME?>='+currentPage+'&st='+sDate+'&et='+eDate+'&sale_branch='+sale_branch+'&sales_by='+sales_by+'&cus_i_code='+cus_i_code;

    jx.load(searchString,function(data){$('#delivery_list').html(data);});
}
</script>
<div id="message_show_box"><?php show_msg();?></div>
<div class="col-sm-12 ">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>&nbsp; From &nbsp;</td><td><input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                <td>&nbsp; To &nbsp;</td><td><input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                <td class="al_right">&nbsp; Branch :&nbsp;</td>
                <td>
                        <?php $erp->dropdownBranch('sale_branch',$pbStatus,'','width100 search_select_drop','','onchange="delivery_branch_change()"'); ?>
                </td>
                <td class="al_right">&nbsp;Sales By : &nbsp;</td>
                <td>
                    <select id="sales_by" class="purchase_select_box search_select_drop">
                        <?php
                            $sUsers = $db->selectAll($general->table(17),'where bID='.$branchs[0]['bID'].' order by uFullName asc','uID,uFullName,uLoginName');
                            if(!empty($sUsers)){
                            ?>
                            <option value="">All</option>
                            <?php
                                foreach($sUsers as $c){
                                ?><option value="<?=$c['uID']?>"><?=$c['uFullName']?> (<?=$c['uLoginName']?>)</option><?php
                                }
                            }
                            else{
                            ?><option value="">All</option><?php
                            }
                        ?>
                    </select>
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
                                ?>
                                <option value="<?=$c['cID']?>"><?=$c['cCompanyName']?></option>
                                <?php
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
                <td>&nbsp; <input type="button" onclick="delivery_list(1)" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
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
