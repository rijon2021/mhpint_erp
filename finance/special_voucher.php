<?php
    if($rModule['cmId']==116){
        $postType='p';
    }
    else if($rModule['cmId']==115){
        $postType='r';
    }
    else{
        exit;
    }
    $pbStatus=$db->permission(43,'bID');
    $data = array($pUrl=>$rModule['cmTitle'],1=>'New Entry');$general->breadcrumb($data);
?>
<div id="message_show_box"><?php show_msg();?></div>
<div id="draft_no" style="display: none;">none</div>
<div class="purchase_page">
    <iframe name="for_history" style="display: none;"></iframe>
    <form action="no.php" target="for_history" method="POST" id="form_for_history">
        <table class="purchase_table" style="width:100%;margin-bottom:5px;">
            <tr>
                <td class="al_right">Branch :</td>
                <td>
                    <?php $erp->dropdownBranch('acc_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="acc_chart_accounts_change()"','n')?> 
                </td>
                <td class="al_right">Date :</td>
                <td>
                    <input type="text" id="acc_date" value="" class="purchase_text_box cdatepicker">
                </td>
            </tr>
            <tr>
                <td class="al_right">Chart Accounts :</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle','','purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?>
                    <script type="text/javascript">
                        $(document).ready(function(){acc_chart_accounts_change();});
                    </script>
                </td>
                <td class="al_right">Ledger :</td>
                <td><select id="acc_ladger" class="width250 search_select_drop" onchange="ledegerBalanceByID(this.value)"></select></td>
                <td class="al_right">Amount :</td>
                <td><input type="text" class="width100" <?=NUMERIC_INPUT?> id="jve_amount"></td>
            </tr>
            <tr>
                <td class="al_right">Mode :</td>
                <td>
                    <select id="jvc_pm" class="width150 search_select_drop">
                        <?php
                            $pms= $db->selectAll($general->table(67),'where IsActive=1');
                            foreach($pms as $i){ ?><option value="<?=$i['pmID']?>"><?=$i['pmTitle']?></option><?php }
                        ?>
                    </select>
                </td>
                <td class="al_right">Particulars :</td>
                <!--<td colspan="3"><input type="text" id="jve_particulars" style="width:494px;"></td>-->
                <td colspan="3">
                    <input type="text" value="" name="particular" id="jve_particulars" style="width:494px;" >
                </td>
                <td colspan="2">
                    <input type="button" id="jve_set_btn" value="Post" style="padding:4px 15px;" onclick="paymentReciveVoucher('<?php echo $postType;?>','p')" class="btn btn-success">
                </td>
            </tr>
        </table>
        <div class="col-lg-12">
            <input type="button" id="jve_set_btn" value="POST AND NEW POST" style="padding:4px 15px;" onclick="paymentReciveVoucher('<?php echo $postType;?>','n')" class="btn btn-success pull-right">
            <input type="button" id="jve_set_btn" value="POST AND NEW CLOSE" style="padding:4px 15px;" onclick="paymentReciveVoucher('<?php echo $postType;?>','c')" class="btn btn-success pull-right">
        </div>
    </form>
</div>