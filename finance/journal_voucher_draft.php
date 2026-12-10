<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">
    function voucher_list(){
        $('#voucher_list').html(loadingImage);
        var acc_branch          = $('#acc_branch').val();
        var sDate               = $('#startdate').val();
        var eDate               = $('#enddate').val();
        var search_type         = $('#search_type').val();
        var voucher_type        = $('#voucher_type').val();
        var payment_mod         = $('#payment_mod').val();

        var urlString= 'ajax/operation.php?voucher_list=draft&acc_branch='+acc_branch+'&st='+sDate+'&et='+eDate+'&search_type='+search_type+'&voucher_type='+voucher_type+'&payment_mod='+payment_mod+"&v_code";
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
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>Branch&nbsp; </td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                <td>&nbsp;  From </td>
                <td><input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> To &nbsp; </td>
                <td><input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                <td>Search By &nbsp;  </td>
                <td>
                    <select id="search_type" class="search_select_drop"><option value="a">All</option><option value="v">By Voucher</option><option value="p">By Payment Mode</option></select>
                </td>
                <td>
                    <div style="display: none;" id="voucher_type_d">
                        <?php
                            $db->dropdownInput(65,'voucher_type','vcID','vcTitle','','purchase_select_box search_select_drop','','','n');
                        ?>
                    </div>
                    <div style="display: none;" id="payment_mod_d">
                        <?php
                            $db->dropdownInput(67,'payment_mod','pmID','pmTitle','','purchase_select_box search_select_drop','','','n');
                        ?>
                    </div>
                </td>
                <td> <input type="button" onclick="voucher_list()" class="btn btn-success" value="Search" style="margin: 0px 4px; padding: 4px 8px;"></td>
            </tr>
        </table><br>
        <div id="voucher_list" class="col-sm-12 small_image small_image report_table">
        </div>
    </div>
</div>
<?php
?>
