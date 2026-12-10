<?php
    $pbStatus=$db->modulePermission(90,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<script type="text/javascript">
    function ageing_report(sby,ord){
        $('#ageing_report').html(loadingImage);
        var acc_branch  = $('#pur_branch').val();
        var ageing  = $('#ageing').val();
        var sDate       = $('#startdate').val();
        var eDate       = $('#enddate').val();
        var sType       = jQuery("input:radio[name=search_type]:checked").val();
        if(sType==undefined)sType='ag';
        var filter_by   = $('#filter_by').val();
        var filter_sub  = $('#filter_sub').val();

        var p_inv_id = $('#p_inv_id').val();
        jx.load('ajax/operation.php?ageing_report='+acc_branch+'&st='+sDate+'&et='+eDate+'&p_inv_id='+p_inv_id+'&ageing='+ageing+'&filter_by='+filter_by+'&filter_sub='+filter_sub+'&stype='+sType+'&sby='+sby+'&ord='+ord,function(data){
            jsonToTable(data)
        }
        );
    }
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
			<tr style="height:30px;">
				<td>&nbsp; Branch &nbsp;</td>
                <td><?=$erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width150 search_select_drop','','onchange="purchase_summery_type_change()"','All Branch')?></td>
                <td colspan="2"> 
					&nbsp; From  <input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker">
					&nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">
					&nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
				</td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td>
                    <input type="text" id="p_inv_id" style="width:144px;" placeholder="Invoice ID">
                </td>
                <td>
					 &nbsp; Ageing &nbsp;
					<input type="text" id="ageing" style="width: 30px" value="30">
					&nbsp;
					<label> &nbsp; <input type="radio" name="search_type" value="ag" checked>Ageing</label>
                    <label> &nbsp; <input type="radio" name="search_type" value="al">All</label>
                    <label> &nbsp; <input type="radio" name="search_type" value="dt">Date</label>
				</td>
                <td>
                    <select id="filter_by" class="search_select_drop" onchange="purchase_summery_type_change()">
                        <option value="all_cus">All Customers</option>
                        <option value="cus_sale_one">Customers</option>
                        <option value="sale_by_one">Salesperson</option>
                    </select>
                </td>
                <td id="custom_filter" style="display: none">
                    <div id="pur_one_field">
                        <select id="filter_sub" class="search_select_drop width100"><option value="">Loading..</option></select>
                    </div>
                </td>
                <td><input type="button" onclick="ageing_report('','')" class="btn btn-success" value="Search"></td>
            </tr>
        </table>
        <div id="message_show_box"><?php show_msg();?></div>
        <div class="col-lg-2 pull-right" id="f_total"></div>
        <div id="ageing_report" class="col-sm-12 small_image"></div>
    </div>
</div>
<?php
?>
