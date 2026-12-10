<?php
    $pbStatus   = $db->modulePermission(74,'bID');
    $shEdLog    = $db->modulePermission(106);
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data); ?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    $(document).ready(function(){voucher_list();});
    function voucher_list(){
        $('#voucher_list').html(loadingImage);
        var acc_branch          = $('#acc_branch').val();
        var sDate               = $('#startdate').val();
        var eDate               = $('#enddate').val();
        var search_type         = $('#search_type').val();
        var voucher_type        = $('#voucher_type').val();
        var payment_mod         = $('#payment_mod').val();
        var v_code              = $('#v_code').val();

        var urlString= 'ajax/operation.php?voucher_list=1&acc_branch='+acc_branch+'&st='+sDate+'&et='+eDate+'&search_type='+search_type+'&voucher_type='+voucher_type+'&payment_mod='+payment_mod+'&v_code='+v_code;
        jx.load(urlString,function(data){
            $('#voucher_list').html(data);
        });
    }
    $(document).ready(function(){
        $('#search_type').change(function(){
            if(this.value=='p'){
                $('#voucher_type_d').hide();
                $('#payment_mod_d').show();
            }
            else if(this.value=='a'){
                $('#payment_mod_d').hide();
                $('#voucher_type_d').hide();
            }
            else{
                $('#payment_mod_d').hide();
                $('#voucher_type_d').show();
            }
        });
    });
    function showDeleteColumn(currentStatus){
        if(currentStatus==true){
            $('.ed_n_del_col').show();
        }
        else{
            $('.ed_n_del_col').hide();
        }
    }
    function showLogColumn(currentStatus){
        if(currentStatus==true){
            $('.ed_log').show();
        }
        else{
            $('.ed_log').hide();
        }
    }
</script>
<style type="text/css">
.ed_n_del_col,.ed_log{
    display: none;
}
</style>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>Branch</td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,'','width100 search_select_drop','','','All Branch'); ?></td>
                <td> From </td>
                <td><input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> To </td>
                <td><input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                <td>Search By </td>
                <td>
                    <select id="search_type" class="width100 search_select_drop">
                        <option value="a">All</option><option value="v">By Voucher</option><option value="p">By Payment Mode</option>
                    </select>
                </td>
                <td>
                    <div style="display: none;" id="voucher_type_d">
                        <?php
                            $db->dropdownInput(65,'voucher_type','vcID','vcTitle','','width100 search_select_drop','','','n');
                        ?>
                    </div>
                    <div style="display: none;" id="payment_mod_d">
                        <?php
                            $db->dropdownInput(67,'payment_mod','pmID','pmTitle','','width100 search_select_drop','','','n');
                        ?>
                    </div>
                </td>
                <td>Voucher ID</td>
                <td>
                    <input type="text" value="<?=(isset($_GET['v_code']))?$_GET['v_code']:''?>" id="v_code" class="width100">
                    <a class="input_clear" href="javascript:void();" onclick="clearInputBox('v_code')">×</a>
                </td>
                <td><input type="button" onclick="voucher_list()" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
                <td>
                    <label><input type="checkbox" onchange="showDeleteColumn(this.checked)">Delete & Edit Column</label>
                    <?php if($shEdLog===true){ ?><br><label><input onchange="showLogColumn(this.checked)" type="checkbox">Log Column</label><?php } ?>
                </td>
            </tr>
        </table><br>
        <div id="voucher_list" class="col-sm-12 small_image small_image">
        </div>
    </div>
</div>
<?php
?>
