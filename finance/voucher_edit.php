<?php
    $pbStatus=$db->modulePermission(98,'bID');
    $veCode=$_GET['edit'];
    $v=$db->get_rowData($general->table(59),'veCode',$veCode);
    if(empty($v)){$error=__LINE__;SetMessage(37,'Voucher');}
    elseif(!in_array($v['bID'],$pbStatus)){$error=__LINE__;SetMessage(37,'Voucher');}
    if(!isset($error)){
        $bID=$v['bID'];
        $data=array('javascript:void();'=>'Voucher Edit',MODULE_VOUCHER_LIST.'&v_code='.$veCode=>$veCode,1=>'Edit');$general->breadcrumb($data);
    ?>
    <div id="message_show_box"></div>
    <div id="draft_no" style="display: none;"></div>
    <div class="purchase_page">
        <table class="purchase_table" style="width:700px;margin-bottom:5px;">
            <tr>
                <td class="al_right">Branch :</td>
                <td>
                    <?=$erp->branchNameByID($bID)?>
                    <input type="hidden" value="<?=$bID?>" id="acc_branch">
                </td>
                <td class="al_right">Date :</td>
                <td> <input type="text" id="acc_date" value="<?=$general->make_date($v['veTime'],'d')?>" class="datepicker"></td>
                <td class="al_right">Voucher :</td>
                <td>
                    <?php $entTypes=$db->selectAll($general->table(65),'where vcOnlySystem=0 and IsActive=1 order by vcOrder asc'); ?>
                    <select id="acc_v_type" class="search_select_drop">
                        <?php
                            foreach($entTypes as $vc){
                            ?>
                            <option value="<?=$vc['vcID']?>" <?=$general->selected($vc['vcID'],$v['vcID'])?>><?=$vc['vcTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td class="al_right">Ref ID :</td><td><input type="text" id="acc_ref" value="<?=$v['refID']?>" class="purchase_text_box"></td>
                <td class="al_right">Voucher ID :</td><td><input type="text" disabled id="acc_voucher_id" value="<?=$v['veCode']?>"></td>
            </tr>
        </table>

        <div style="min-height: 100px;">
            <table class="purchase_table_report table-hover only_show">
                <tr>
                    <th style="width: 3%;">SN</th>
                    <th style="width: 15%;">CA</th>
                    <th style="width: 15%;">Ledger</th>
                    <th style="width: 15%;">Ledger ID</th>
                    <th style="width: 15%;">Terms</th>
                    <th>Particulars</th>
                    <th style="width: 8%;" class="amount_td">Debit</th>
                    <th style="width: 8%;" class="amount_td">Credit</th>
                </tr>
                <tbody id="jve_details_list">
                    <?php
                        $i=1;
                        $ledgers=$db->selectAll($general->table(60),'where veID='.$v['veID']);
                        foreach($ledgers as $le){
                            $l=$erp->accLedgerInfoByID($le['lID']);
                            $pm=$erp->accPMInfoByID($le['pmID']);
                        ?>
                        <tr id="jve_inve_ed_tr<?=$le['leID']?>" class="jve_tr">
                            <td>
                                <span class="tr_sl_no"><?=$i++?></span>
                                <div style="display: none;">
                                    <input type="hidden" class="jve_tr_v_lg" value="<?=$le['lID']?>">
                                </div>
                            </td>
                            <td class="jve_tr_s_ca"><?=$db->get_data($general->table(62),'caID',$l['caID'],'caTitle')?></td>
                            <td class="jve_tr_s_lg"><?=$l['lTitle']?></td>
                            <td class="jve_tr_s_lg"><?=$l['lCode']?></td>
                            <td class="jve_tr_s_pm"><?=$pm['pmTitle']?></td>
                            <td class="jve_tr_s_pr" contenteditable="true"><?=$le['leParticulars']?></td>
                            <td class="jve_tr_s_dr amount_td" contenteditable="true" <?=NUMERIC_INPUT?>><?=(float)$le['leAmountDr']?></td>
                            <td class="jve_tr_s_cr amount_td" contenteditable="true" <?=NUMERIC_INPUT?>><?=(float)$le['leAmountCr']?></td>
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
                        <td>&nbsp;</td>
                        <td class="amount_td"><b id="jve_t_dr">0</b></td>
                        <td class="amount_td"><b id="jve_t_cr">0</b></td>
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
                            <input type="button" value="Update" id="jve_submit_btn" onclick="jve_edit_submit('<?=$veCode?>')" class="purchase_btn purchase_btn_widtd">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <script type="text/javascript">
        $(document).on('keyup','.amount_td',function(){jve_tr_total_drcr()});
        $(document).ready(function(){jve_tr_total_drcr();});
    </script>
    <?php
    }else{show_msg();}
?>
