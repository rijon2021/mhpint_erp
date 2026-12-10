<?php
    $draft_no=intval($_GET['draft_no']);
    $draft=$db->get_rowData($general->table(69),'veID',$draft_no);
    if(empty($draft)){$general->redirect($pUrl,63,'Draft edit request');}
    $bID=$draft['bID'];
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
?>
<div id="message_show_box"><?php show_msg();?></div>
<div id="draft_no" style="display: none;"><?=$draft_no?></div>
<div class="purchase_page">
    <table class="purchase_table" style="width:100%;margin-bottom:5px;">
        <tr>
            <td class="al_right">Branch :</td>
            <td>
                <?php $erp->dropdownBranch('acc_branch',$pbStatus,$draft['bID'],'width150','','onchange="acc_chart_accounts_change()"')?> 
            </td>
            <td class="al_right">Date :</td>
            <td> <input type="text" id="acc_date" value="<?=$general->make_date($draft['veTime'],'d')?>" class="purchase_text_box datepicker"></td>
            <td class="al_right">Voucher:</td>
            <td>
                <?php $entTypes=$db->selectAll($general->table(65),'where vcOnlySystem=0 and IsActive=1 order by vcOrder asc'); ?>
                <select id="acc_v_type" class="purchase_select_box" onchange="entry_column_type()">
                    <?php
                        foreach($entTypes as $vc){
                        ?>
                        <option value="<?=$vc['vcID']?>" <?=$general->selected($vc['vcID'],$draft['vcID'])?>><?=$vc['vcTitle']?></option>
                        <?php
                        }
                    ?>
                </select>
                <script type="text/javascript">
                    function entry_column_type(){
                        currentValue = $('#acc_v_type').val();
                        var chType=new Array;
                        <?php
                            foreach($entTypes as $a){echo 'chType['.$a['vcID'].']='.$a['maColumnType'].';';}
                        ?>
                        $('#acc_column_type').val(chType[currentValue]);
                    }
                </script>
            </td>
        </tr>
        <tr>
            <td class="al_right">Ref ID : </td><td><input type="text" id="acc_ref" value="<?=$draft['veCode']?>" class="width148"></td>
            <td class="al_right">Voucher ID : </td><td><input type="text" class="purchase_text_box" disabled id="acc_voucher_id" value="<?=$draft['veCode']?>"></td>
        </tr>
        <tr>
            <td class="al_right">Dr/Cr : </td>
            <td>
                <select id="acc_column_type" class="width150">
                    <option value="<?=ACCOUNT_COLUMN_TYPE_DEBIT?>"><?=$erp->accColumnNameById(ACCOUNT_COLUMN_TYPE_DEBIT)?></option>
                    <option value="<?=ACCOUNT_COLUMN_TYPE_CREDIT?>"><?=$erp->accColumnNameById(ACCOUNT_COLUMN_TYPE_CREDIT)?></option>
                </select>
            </td>
            <td class="al_right">Chart Accounts : </td>
            <td>
                <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle','','purchase_select_box','','onchange="acc_chart_accounts_change()"','n');?>
                <script type="text/javascript">
                    $(document).ready(function(){
                        acc_chart_accounts_change();
                        entry_column_type();
                    });
                </script>
            </td>
            <td class="al_right">Ledger : </td>
            <td><select id="acc_ladger" class="width250"></select></td>
            <td class="al_right">Amount : </td>
            <td><input type="text" class="width100" <?=NUMERIC_INPUT?> id="jve_amount"></td>
        </tr>
        <tr>
            <td class="al_right">Mode : </td>
            <td>
                <select id="jvc_pm" class="width150">
                    <?php
                        $pms= $db->selectAll($general->table(67),'where IsActive=1');
                        foreach($pms as $i){ ?><option value="<?=$i['pmID']?>"><?=$i['pmTitle']?></option><?php }
                    ?>
                </select>
            </td>
            <td class="al_right">Particulars : </td>
            <td colspan="3"><input type="text" id="jve_particulars" style="width:490px;"></td>
            <td colspan="2">
                <input type="button" id="jve_set_btn" value="Set" style="padding:4px 15px;" onclick="jve_tr_set('n')" class="btn btn-success">
                <input type="button" id="jve_edit_btn" value="Update" onclick="jve_tr_set('e')" class="btn btn-success" style="display: none;">
                <input type="reset" id="jve_edit_cancle_btn" value="Cancle" onclick="jve_tr_set_reset()" class="btn btn-success" style="display: none;">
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
                <th style="width: 2%;">X</th>
                <th style="width: 2%;">E</th>
            </tr>
            <tbody id="jve_details_list">
                <?php
                $i=1;
                    $ledgers=$db->selectAll($general->table(70),'where veID='.$draft_no);
                    foreach($ledgers as $le){
                        $l=$erp->accLedgerInfoByID($le['lID']);
                        $pm=$erp->accPMInfoByID($le['pmID']);
                    ?>
                    <tr id="jve_inve_ed_tr<?=$le['leID']?>" class="jve_tr">
                        <td>
                            <span class="tr_sl_no"><?=$i++?></span>
                            <div style="display: none;">
                                <input type="hidden" class="jve_tr_v_b" value="<?=$bID?>">
                                <input type="hidden" class="jve_tr_v_ca" value="<?=$l['caID']?>">
                                <input type="hidden" class="jve_tr_v_lg" value="<?=$le['lID']?>">
                                <input type="hidden" class="jve_tr_v_bt" value="<?=($le['leAmountDr']==0)?ACCOUNT_COLUMN_TYPE_CREDIT:ACCOUNT_COLUMN_TYPE_DEBIT?>">
                                <input type="hidden" class="jve_tr_v_pm" value="<?=$le['pmID']?>">
                            </div>
                        </td>
                        <td class="jve_tr_s_ca"><?=$db->get_data($general->table(62),'caID',$l['caID'],'caTitle')?></td>
                        <td class="jve_tr_s_lg"><?=$l['lTitle']?></td>
                        <td class="jve_tr_s_pm"><?=$pm['pmTitle']?></td>
                        <td class="jve_tr_s_pr"><?=$le['leParticulars']?></td>
                        <td class="jve_tr_s_dr amount_td"><?=(float)$le['leAmountDr']?></td>
                        <td class="jve_tr_s_cr amount_td"><?=(float)$le['leAmountCr']?></td>
                        <td><a href="javascript:void()" onclick="remove_row_by_id('jve_inve_ed_tr<?=$le['leID']?>');jve_tr_total_drcr();">&#9746</a></td>
                        <td><a href="javascript:void()" onclick="jve_tr_edit('jve_inve_ed_tr<?=$le['leID']?>');">&#9997</a></td>
                    </tr>
                    <?php
                    }
                ?>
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
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="purchase_bottom_area">
    <div class="purchase_bottom_area_left"></div>
    <div class="purchase_bottom_area_right">
        <table class="purchase_bottom_right_table">
            <tbody>
                <tr>
                    <td>&nbsp;</td>
                    <td>
                        <input type="button" value="Submit" id="jve_submit_btn" onclick="jve_submit('draft')" class="purchase_btn purchase_btn_widtd">
                        <input type="button" value="Post" id="jve_submit_btn" onclick="jve_submit('m')" class="purchase_btn purchase_btn_widtd">
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    </div>
    <script type="text/javascript">
    $(document).ready(function(){jve_tr_total_drcr();});
    </script>