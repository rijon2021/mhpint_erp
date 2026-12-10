<?php
    $pbStatus=$db->modulePermission(56,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">
$(document).ready(function(){purchase_draft_list();});
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td>From&nbsp; </td><td><input type="text" id="startdate" class="width75 cdatepicker"></td>
                <td>&nbsp; To &nbsp; </td><td><input type="text" id="enddate" class="width75 cdatepicker"></td>
                <td>&nbsp; Branch &nbsp;</td>
                <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                <td>&nbsp; Purchase By &nbsp;</td>
                <td>
                    <select id="pur_by" class="search_select_drop search_select_drop">
                        <option value="">All</option>
                        <?php
                            $allUsers = $erp->allUsers();
                            foreach($allUsers as $au){
                            ?><option value="<?=$au['uID']?>"><?=$au['uFullName']?></option><?php
                            }
                        ?>
                    </select>
                </td>
                <td> &nbsp; <input type="button" onclick="purchase_draft_list()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="pr_dt_sh" class="col-sm-12 small_image">
        </div>
    </div>
</div>
