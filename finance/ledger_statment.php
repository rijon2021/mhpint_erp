<?php
    $pbStatus=$db->modulePermission(42,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $show='all';
    if($pSlug=='ledger_cash_book'
        ||$pSlug=='ledger_bank_statment'
        ||$pSlug=='ledger_customer_statement'
        ||$pSlug=='ledger_expenditure_statement'
        ||$pSlug=='ledger_supplier_statement'
        ||$pSlug=='ledger_loan_statement'){
        $show=1;
        $caID=0;
        //$ca=$erp->accLedgerInfoByID(ACCOUNT_CASH_ACC_CAID);
    }
    elseif(isset($_GET['ca_i'])){
        $caID=$_GET['ca_i'];
    }else{
        $caCode=(isset($_GET['ca']))?intval($_GET['ca']):0;
        if($caCode!=0){
            $ca=$db->get_rowData($general->table(62),'caCode',$caCode);
            if(empty($ca)){echo 'Invalid Chart of accounts.<br>';$error=__LINE__;}
            else{$caID=$ca['caID'];}
        }else{$caID=0;}
    }
?>
<script type="text/javascript">
    $(document).ready(function(){
        finance_ledger_statment('','');
        acc_chart_accounts_change('All Ledger');
    });

</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <div class="col-sm-9">
            <table>
                <tr>
                    <td class="al_right">Branch: &nbsp; </td>
                    <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'All Ledger'".')"','All Branch');?></td>
                    <td class="al_right"> From: &nbsp;</td>
                    <td>
                        <input type="text" style="width: 73px;" value="<?=(isset($_GET['st']))?$_GET['st']:''?>" id="startdate" class="<?=(!isset($_GET['st']))?'c':''?>datepicker">
                        To <input type="text" value="<?=(isset($_GET['et']))?$_GET['et']:''?>" style="width: 73.5px;float: right;" id="enddate" class="<?=(!isset($_GET['et']))?'c':''?>datepicker">
                    </td>
                    <td class="al_right">&nbsp; Export: &nbsp;</td>
                    <td colspan="2">
                        <?php $erp->reportDownloadButton();?>
                        &nbsp;
                        <label>All <input id="search_mode" type="checkbox" <?=isset($_GET['dtbd'])?(($_GET['dtbd']==1)?"":'checked="checked"'):''?> onchange="financeSearchTermChange(this)" value="1"> </label>
                        &nbsp;
                        <label>Skip 0 <input id="skip_ziro" checked="checked" type="checkbox" value="1"> </label> 
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Chart of Accounts: &nbsp;</td>
                    <td>
                        <?php
                            if($show==1){
                            ?>
                            <select onchange="acc_chart_accounts_change('All Ledger')" class="width150 search_select_drop" id="acc_chart_accounts" name="acc_chart_accounts">
                                <?php
                                    if($pSlug=='ledger_cash_book'){ ?><option value="6">Cash Account</option><?php
                                    }elseif($pSlug=='ledger_bank_statment'){ ?><option value="7">Bank Account</option><?php
                                    }elseif($pSlug=='ledger_loan_statement'){ ?><option value="21">Short-Term Loan</option><?php
                                    }elseif($pSlug=='ledger_expenditure_statement'){ ?><option value="14">Operating Expense</option><?php
                                    }elseif($pSlug=='ledger_customer_statement'){ ?><option value="1">Account Receivable</option><?php
                                    }elseif($pSlug=='ledger_supplier_statement'){ ?><option value="2">Account Payable</option><?php
                                    }
                                ?>
                            </select>
                            <?php
                            }
                            else{
                                $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$caID,'width150 search_select_drop','','onchange="acc_chart_accounts_change('."'All Ledger'".')"','n');
                            }
                        ?>
                    </td>
                    <td class="al_right">&nbsp; Ledger: &nbsp;</td>
                    <input type="hidden" id="acc_ladger_id" value="<?=(isset($_GET['ea']))?$_GET['ea']:''?>">
                    <td><select id="acc_ladger" class="width150  search_select_drop" style="width:187px"></select></td>
                    <td class="al_right">&nbsp; Ledger ID: &nbsp;</td>
                    <td>
                        <input type="text" value="<?=(isset($_GET['l_code']))?$_GET['l_code']:''?>" id="l_code" class="width100">
                        <a class="input_clear" href="javascript:void();" onclick="clearInputBox('l_code')">×</a>
                    </td>
                    <td> <input type="button" onclick="finance_ledger_statment('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
                </tr>

            </table>
            <div id="ledger_name"></div>
        </div>
        <div class="col-sm-3" id="f_total"></div>
    </div>    
    <div id="message_show_box"><?php show_msg();?></div>
    <div id="finance_ledger_statment" class="col-sm-12 small_image"  style="margin-top: 10px;"></div>
</div>
<?php
?>
