<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus = $db->modulePermission($rModule['cmId'],'bID');
    //print_r($pbStatus);
?>
<div id="message_show_box"><?php show_msg();?></div>
<script type="text/javascript">$(document).ready(function(){purchase_report();purchase_branch_change();});</script>
<div class="col-lg-12">
    <div class="col-lg-12">
        <table>
            <tr>
				<td>Form</td> 
                <td>&nbsp; <input type="text" id="startdate" class="width75 cdatepicker"></td>
				<td>&nbsp; To</td> 
                <td>&nbsp; <input type="text" id="enddate" class="width75 cdatepicker"></td>
                <td>&nbsp;Branch&nbsp;</td>
                <td><?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'width100 search_select_drop','','onchange="purchase_branch_change()"','All Branch');?></td>
                <td>
                    <select class="purchase_select_box search_select_drop" id="supplier_id"><option value="">Select Supplier </option></select>
                </td>
                <td>&nbsp; Purchase By &nbsp;</td> <td>
                    <select id="pur_by" class="search_select_drop">
                        <option value="">All</option>
                        <?php
                            $allUsers =$erp->allUsers();
                            foreach($allUsers as $au){
                            ?><option value="<?=$au['uID']?>"><?=$au['uFullName']?></option><?php
                            }
                        ?>
                    </select>
                </td>
				<td>&nbsp; 	Invoice ID &nbsp; </td> 
                <td>
                <input type="text" class="width150" id="p_inv_id" value="<?=@$_GET['p_inv']?>">
                <a class="input_clear" href="javascript:void();" onclick="clearInputBox('p_inv_id')">×</a>
                </td>
                <td> &nbsp; &nbsp; <input type="button" onclick="purchase_report('','')" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="pr_dt_sh" class="col-sm-12 small_image"></div>
    </div>
</div>
<?php
?>
