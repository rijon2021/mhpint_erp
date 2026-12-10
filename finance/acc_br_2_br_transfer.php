<?php
    $fBranch=$db->permission(44,'bID');
    $tBranch=$db->permission(45,'bID');
?>
<?php
    $pbStatus=$db->permission(43,'bID');
    $data = array($pUrl=>$rModule['cmTitle'],1=>'Journal-Voucher');$general->breadcrumb($data);
    if(isset($_GET['draft_no'])){
        //include("jve_draft_edit.php");
    }
    else{
    ?>
    <div id="message_show_box"></div>
    <div id="draft_no" style="display: none;">none</div>
    <script type="text/javascript">
        $(document).ready(function(){
            acc_chart_accounts_change_by_id('f');
            acc_chart_accounts_change_by_id('t');
        });
        function branchToBranchParticularSet(){
            clear_message('');
            var bInvPrf=new Array;
            <?php $branches=$db->selectAll($general->table(39),'where IsActive=1','bID,bInvPrf');foreach($branches as $b){echo 'bInvPrf['.$b['bID']."]='".$b['bInvPrf']."';";} ?>
            var acc_branch_f=parse_int($('#acc_branch_f').val());
            var acc_branch_t=parse_int($('#acc_branch_t').val());
            if(acc_branch_f==acc_branch_t){creat_message_forhtml('','Please select Two diffrance Branch.','m');}
            else{
                var parString= 'Frm: '+bInvPrf[acc_branch_f]+', To: '+bInvPrf[acc_branch_t];
                $('#b2b_particular').val(parString);
            }
        }

    </script>
    <div class="purchase_page">
        <table class="purchase_table">
            <tr>
            </tr>
            <tr>
                <td> From Branch :</td>
                <td>
                    <?php $erp->dropdownBranch('acc_branch_f',$fBranch,'','purchase_select_box search_select_drop','',
                        'onchange="acc_chart_accounts_change_by_id('."'f'".')"','n')?> 
                </td>
                <td> To Branch :</td>
                <td>
                    <?php $erp->dropdownBranch('acc_branch_t',$tBranch,'','purchase_select_box search_select_drop','',
                        'onchange="acc_chart_accounts_change_by_id('."'t'".')"','n')?>
                </td>
                <td>Date</td><td><input type="text" class="cdatepicker" id="acc_date"></td>
            </tr>
            <tr>
                <td>Chart Accounts</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts_f','caID','caTitle','','purchase_select_box search_select_drop','',
                        'onchange="acc_chart_accounts_change_by_id('."'f'".')"','n');?>
                </td>
                <td>Chart Accounts</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts_t','caID','caTitle','','purchase_select_box search_select_drop','',
                        'onchange="acc_chart_accounts_change_by_id('."'t'".')"','n');?>
                </td>
                <td>Ref No</td><td><input type="text" disabled id="acc_ref_no"></td>
            </tr>
            <tr>
                <td>Ledger</td><td><select id="acc_ladger_f" class="purchase_select_box search_select_drop"><option value="">Select</option></select></td>
                <td>Ledger</td><td><select id="acc_ladger_t" class="purchase_select_box search_select_drop"><option value="">Select</option></select></td>
                <td class="al_right">Voucher No</td><td><input type="text" disabled id="acc_voucher_id"></td>
            </tr>
            <tr>
                <td>Particulars</td>
                <td><input type="text" id="b2b_particular"></td>
                <td>Amount</td>
                <td><input type="text" id="jve_amount"></td>
                <td>
                    <input type="button" value="@" onclick="branchToBranchParticularSet()">
                </td>
                <td>
                    <input type="button" value="Save" id="jve_draft_btn" onclick="jve_b2b_submit('draft')" class="purchase_btn purchase_btn_widtd">
                    <input type="button" value="Post" id="jve_submit_btn" onclick="jve_b2b_submit('m')" class="purchase_btn purchase_btn_widtd">
                </td>
            </tr>
        </table>

        <div style="min-height: 100px;">
            <table class="purchase_table_report table-hover only_show">
                <tr>
                    <th style="width: 3%;">SN</th>
                    <th style="width: 15%;">CA</th>
                    <th style="width: 15%;">Ledger</th>
                    <th style="width: 15%;">Terms</th>
                    <th>Particulars</th>
                    <th style="width: 8%;" class="amount_td">Debit</th>
                    <th style="width: 8%;" class="amount_td">Credit</th>
                </tr>
                <tbody id="jve_details_list">

                </tbody>
                <tfoot>
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td class="amount_td"><b id="jve_t_dr">0</b></td>
                        <td class="amount_td"><b id="jve_t_cr">0</b></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <?php
    }
?>