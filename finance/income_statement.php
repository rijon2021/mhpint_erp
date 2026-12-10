<?php
    $pbStatus=$db->modulePermission(97,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);+
    $eaCode=(isset($_GET['ea']))?intval($_GET['ea']):0;
    if($eaCode!=0){
        $ea=$db->get_rowData($general->table(114),'eaID',$eaCode);
        if(empty($ea)){echo 'Invalid Chart of accounts.<br>';$error=__LINE__;}
        else{$eaID=$ea['eaID'];}
    }else{$eaID=0;}
?>
<script type="text/javascript">
    $(document).ready(function(){acc_chart_accounts_change('all');income_statement('','');});
</script>
<div class="col-sm-12" <?php if(!isset($_GET['ea'])){echo 'style="display: none;"';}?>>
<h3>Expense Details </h3>
</div>

<div class="col-sm-12" <?php if(isset($_GET['ea'])){echo 'style="display: none;"';}?>>
    <div class="col-sm-12">
        <table>
            <tr>
                <td class="al_right">Branch: &nbsp; </td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>


                <td class="al_right">&nbsp; From: &nbsp;</td>
                <td>
                    <input type="text" style="width: 73px;" value="<?=(isset($_GET['st']))?$_GET['st']:''?>" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">
                    To <input type="text" value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 73.5px;float: right;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">
                </td>
                <td class="al_right">&nbsp; Export: &nbsp;</td>
                <td colspan="2">
                    <?php $erp->reportDownloadButton();?>
                </td>
                <td style=" display: none"><?php $db->dropdownInput(114,'acc_exp_acc','eaID','eaTitle',$eaID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'all'".')"','All Chart of Accounts');?></td>
                <td><label>&nbsp; All <input id="search_mode" type="checkbox" onchange="financeSearchTermChange(this)" value="1"> </label></td>
                <td> <input type="button" onclick="income_statement('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
            <tr height="24">
                <td>&nbsp;</td>
                <td colspan="2">
                <div style="display: none;">
                    <label>Summery <input type="radio" value="s" checked name="s_type"></label>
                    <label>Details <input type="radio" value="d" name="s_type"></label>
                    </div>
                </td>
            </tr>
        </table>
        <?php
            if(isset($_GET['et'])){
            ?>
            <script type="text/javascript">$(document).ready(function(){income_statement('','')});</script>
            <?php
            } 
        ?>
    </div>
</div>
<div id="message_show_box"><?php show_msg();?></div>
<div id="income_statement" class="col-sm-12 small_image small_image"></div>
<?php
?>
