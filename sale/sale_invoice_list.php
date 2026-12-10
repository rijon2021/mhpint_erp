<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">
    function sale_invoice_list(sby,ord){
        $('#sale_invoice_list').html(loadingImage);
        var sDate = $('#startdate').val();
        var eDate = $('#enddate').val();
        var sale_branch= $('#pur_branch').val();
        var filter_by   = $('#filter_by').val();
        var filter_sub  = $('#filter_sub').val();
        var p_inv_id = $('#p_inv_id').val();
        jx.load('ajax/operation.php?sale_invoice_list='+filter_by+'&sale_branch='+sale_branch+'&st='+sDate+'&et='+eDate+'&p_inv_id='+p_inv_id+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord,function(data){
            $('#sale_invoice_list').html(data);
        });
    }
    $(document).ready(function(){sale_branch_change('');sale_invoice_list();});
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td> From  &nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td> &nbsp;  To  &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td><td>&nbsp;</td>
                <td class="al_right">  &nbsp; Branch :  &nbsp; </td>
                <td><?php
                    $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width100 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch'); ?>
                </td>
                <td>
                    <?php $d=(isset($_GET['filter_by']))?$_GET['filter_by']:''; ?>
                    <select id="filter_by" onchange="purchase_summery_type_change()" class="width150 search_select_drop">
                        <option value="" <?=$general->selected($d,'cus_sale_one')?>>All</option>
                        <option value="cus_sale_one" <?=$general->selected($d,'cus_sale_one')?>>Customers</option>
                        <option value="sale_by_one" <?=$general->selected($d,'sale_by_one')?>>Salesperson</option>
                    </select>
                </td>
                <td id="cus_group" style="display: none;">
                    <select id="cus_group_filter" onchange="purchase_customers_type_change()" class="search_select_drop" style="width: 100px;">
                        <option value="">Empty Branch</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none;">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop" style="width: 200px;">
                            <option value="">Empty Branch</option>
                        </select>
                    </div>
                    <div id="pur_multi_field" style="display: none;margin:0 4px;" class="small_image"></div>
                </td>

                <td>
                    &nbsp;
                    <input type="text" id="p_inv_id" value="" class="width100" placeholder="Invoice ID">
                    <a class="input_clear" href="javascript:void();" onclick="clearInputBox('p_inv_id')">×</a>

                </td>
                <td> <input type="button" onclick="sale_invoice_list('','')" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="sale_invoice_list" class="col-sm-12 small_image"></div>
    </div>
</div>

<div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Invoice No : <span id="invoice_no"></span></h4>
            </div>
            <div class="modal-body">
                <div id="pay_form" class="form-horizontal form_popup">

                </div>
            </div>
            <div class="modal-footer">
            </div>
        </div>

    </div>
</div>
