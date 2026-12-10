<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function item_statment(sby,ord){
        $('#item_statment').html(loadingImage);
        var sDate       = $('#startdate').val();
        var eDate       = $('#enddate').val();
        var branch      = $('#branch').val();
        var c_i_code    = $('#c_i_code').val();
        var filter_sub  = $('#filter_sub').val();
        var searchString= 'ajax/operation.php?item_statment='+c_i_code+'&st='+sDate+'&et='+eDate+'&branch='+branch+'&sby='+sby+'&ord='+ord+'&filter_sub='+filter_sub;
        jx.load(searchString,function(data){jsonToTable(data);
            //            $('#item_statment').html(data);
        });
    }
    <?php if(isset($_GET['p_code'])){ ?>$(document).ready(function(){item_statment('','');});<?php } ?>
</script>
<div class="col-sm-12">
    <table style="margin-bottom:5px;width:615px;">
        <tr style="height:30px;">
            <td>&nbsp; Branch &nbsp;</td>
            <?php
                if(count($pbStatus)==TOTAL_BRANCH){$alB='All Branch';}else{$alB='n';}
            ?>
            <td><?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'width150 search_select_drop','','',$alB);?></td>

            <td  colspan="2">
                &nbsp; From  <input type="text" style="width: 72px;margin:0px 4px;" id="startdate" class="cdatepicker">

                &nbsp;  To &nbsp; <input type="text" style="width: 72px;margin:0px 4px;" id="enddate" class="cdatepicker">

                &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
            </td>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td>
                <?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text width150 search_select_drop','col-lg-12',' onchange="dropDownBrandChange('."'cat_change'".')"');?>
                &nbsp;

            </td>
            <td style="width: 120px;"><select id="c_cate" class="search_select_drop width100" onchange="dropDownCategoryChange()"><option value="">Select</option></select>
            </td>
            <td>
                &nbsp;
                <select id="c_i_code" class="search_select_drop width150"><option value="<?=@$_GET['p_code']?>">Select</option></select>
                &nbsp;
                <input type="button" onclick="item_statment('','')" class="btn btn-success" value="Search" style="margin:0 4px;">
            </td>
        </tr>
    </table>
    <div id="item_statment" class="col-sm-12 small_image"></div>
</div>
