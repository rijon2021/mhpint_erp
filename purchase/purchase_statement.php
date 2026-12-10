<?php
    $pbStatus=$db->modulePermission(115,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">
$(document).ready(function(){purchase_statement();});
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>From&nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td>
                <td>&nbsp; To &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td>
                <td>&nbsp; Branch &nbsp;</td>
                <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                <td>&nbsp; Supplier &nbsp;</td>
                <td>
                    <select id="pur_sup" class="search_select_drop search_select_drop">
                        <option value="">All</option>
                        <?php
                            $suppliers = $db->selectAll($general->table(6),' WHERE IsActive=1');
                            foreach($suppliers as $su){
                            ?><option value="<?=$su['supID']?>"><?=$su['supCompanyName']?></option><?php
                            }
                        ?>
                    </select>
                </td>
                <td> &nbsp; <input type="button" onclick="purchase_statement()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="pr_st_sh" class="col-sm-12 small_image">
        </div>
    </div>
</div>