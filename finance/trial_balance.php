<?php
    $pbStatus=$db->modulePermission(85,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $caCode=(isset($_GET['ca']))?intval($_GET['ca']):0;
    if($caCode!=0){
        $ca=$db->get_rowData($general->table(62),'caCode',$caCode);
        if(empty($ca)){echo 'Invalid Chart of accounts.<br>';$error=__LINE__;}
        else{$caID=$ca['caID'];}
    }else{$caID=0;}
?>
<?php show_msg();?>
<script type="text/javascript">
    $(document).ready(function(){acc_chart_accounts_change('all');finance_trial_balance('','');});
</script>
<div class="col-sm-12" style="margin-bottom:5px;">
    <div class="col-sm-9">
        <table>
            <tr style="height:30px;">
                <td class="al_right">Branch: &nbsp; </td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'All Ledger'".')"','All Branch');?></td>
                <td class="al_right">&nbsp; From: &nbsp;</td>
                <td>
                    <input disabled="disabled" type="text" style="width: 70px;" id="startdate" class="cdatepicker">
                    To <input disabled="disabled" type="text" style="width: 70px;margin:0px 4px;" id="enddate" class="cdatepicker">

                    &nbsp;Export &nbsp;
                </td>
                <td colspan="2">
                    <?php $erp->reportDownloadButton();?>
                    &nbsp;
                    <label>All <input id="search_mode" checked="checked" type="checkbox" onchange="financeSearchTermChange(this)" value="1"> </label>
                    &nbsp;
                    <label>Skip 0 <input id="search_mode" checked="checked" type="checkbox" onchange="financeSearchTermChange(this)" value="1"> </label> 
                </td>
            </tr>
            <tr>
                <td class="al_right">Chart of Accounts: &nbsp;</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$caID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'all'".')"');?>
                </td>

                <td> <input type="button" onclick="finance_trial_balance('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
    </div>
    <div class="col-sm-3" id="f_total"></div>
</div>
<div id="message_show_box"></div>
<div id="finance_trial_balance" class="col-sm-12 small_image small_image"></div>
<?php
?>
