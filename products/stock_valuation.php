<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<script type="text/javascript">
    function stock_valuation_report(sby,ord,currentPage){
        $('#stock_valuation_report').html(loadingImage);
        var sales_branch    = $('#sales_branch').val();
        var filter_by       = $('#filter_by').val();
        var filter_sub      = $('#filter_sub').val();
        var searchString= 'ajax/operation.php?stock_valuation_report=1&sales_branch='+sales_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord+'&<?=PAGE_INATION_CURRENT_PAGE_NAME?>='+currentPage;
        searchString+='&cat_name='+$('#c_cate').val();
        searchString+='&c_i_code='+$('#c_i_code').val();
        searchString+='&c_brand='+$('#c_brand').val();
        if($('#skip_ziro').is(':checked')){searchString+='&ziro=1';}
        jx.load(searchString,function(data){jsonToTable(data);
            /*var rData = data.split('|');
            $('#stock_valuation_report').html(rData[0]);
            $('#f_total').html('<b>Total Valuation: '+rData[1]+"</b>");*/
        });
    }
</script>
<div class="col-sm-12">
    <div class="col-lg-12" style="margin-bottom:5px;">
        <div class="col-lg-10 pull-left">
            <table>
                <tr>
                    <td><label><input type="checkbox" id="skip_ziro" value="1" checked="checked"> 0 Skip</label>&nbsp;</td>
                    <td>
                        <?php
                            $erp->dropdownBranch('sales_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?>
                        &nbsp;
                    </td>
                    <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','search_select_drop','',' onchange="product_brand_change(1,'."'all'".')"','All Brand');?>
                        &nbsp;
                    </td>
                    <td><select id="c_cate" style="margin:0 3px;" onchange="product_category_change('All Item')" class="width100 search_select_drop"><option value="">All Category</option></select>
                        &nbsp;
                    </td>
                    <td><select id="c_i_code" class="width200 search_select_drop"><option value="">All Item</option></select></td>

                    <td><input type="button" onclick="stock_valuation_report('','')" class="btn btn-success" value="Search" style="margin:0 3px;"></td>
                    <td>&nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?></td>
                </tr>
            </table>
        </div>
        <div class="col-lg-2 pull-right" id="f_total"></div>
        <div id="message_show_box"><?php show_msg();?></div>
    </div>
    <div id="stock_valuation_report" class="col-sm-12 small_image"></div>
</div>
<?php
?>
