<?php
    $pbStatus=$db->modulePermission(45,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $caCode=(isset($_GET['ca']))?intval($_GET['ca']):0;
    if($caCode!=0){
        $ca=$db->get_rowData($general->table(62),'caCode',$caCode);
        if(empty($ca)){echo 'Invalid Chart of accounts.<br>';$error=__LINE__;}
        else{$caID=$ca['caID'];}
    }else{$caID=0;}
?>
<script type="text/javascript">
    $(document).ready(function(){acc_chart_accounts_change('all');finance_ledger_summary('','');});
</script>
<div class="col-sm-12" style="margin-bottom:5px;">
    <div class="col-sm-9">
        <table>
            <tr style="height:30px;">
                <td class="al_right">Branch: &nbsp; </td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'All Ledger'".')"','All Branch');?></td>
                <td class="al_right">&nbsp; From: &nbsp;</td>
                <td>
                    <input type="text"  style="width: 70px;" <?=isset($_GET['dtbd'])?(($_GET['dtbd']==1)?"":'disabled'):'disabled'?>   value="<?=(isset($_GET['st']))?$_GET['st']:''?>" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">
                        To <input type="text" <?=isset($_GET['dtbd'])?(($_GET['dtbd']==1)?"":'disabled'):'disabled'?> value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 70px;margin:0px 4px;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">

                    &nbsp;Export &nbsp;
                </td>
                <td colspan="2">
                    <?php $erp->reportDownloadButton();?>
                    &nbsp;
                    <label>All <input id="search_mode" <?=isset($_GET['dtbd'])?(($_GET['dtbd']==1)?"":'checked="checked"'):'checked="checked"'?> type="checkbox" onchange="financeSearchTermChange(this)" value="1"> </label>
                    <!--&nbsp;
                    <label>0 Skip <input id="skip_ziro" checked="checked" type="checkbox" onchange="financeSearchTermChange(this)" value="1"> </label> -->
                </td>
            </tr>
            <tr>
                <td class="al_right">Chart of Accounts: &nbsp;</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$caID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'all'".')"','All Chart of Accounts');?>
                </td>

                <td> <input type="button" onclick="finance_ledger_summary('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
    </div>
    <div class="col-sm-3" id="f_total"></div>
</div>
<div id="message_show_box"><?php show_msg();?></div>
<div id="finance_ledger_summery" class="col-sm-12 small_image small_image"></div>