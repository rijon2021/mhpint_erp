<?php
    $pbStatus   = $db->permission(18,'bID');
    $dStatus    = $db->permission(48,'bID');
    //var_dump($pbStatus);
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $chs=$db->selectAll($general->table(71),'where status=0');
?>
<div id="message_show_box"></div>
<script type="text/javascript">
    $(document).ready(function(){acc_chart_accounts_change();});
</script>
<div id="draft_no" style="display: none;">none</div>
<div class="purchase_page">
    <div class="col-lg-4">
        <table class="purchase_table">
            <tr>
                <td class="al_right">Branch :</td>
                <td>
                <?php $erp->dropdownBranch('acc_branch',$pbStatus,'','purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?></td>
            </tr>
            <tr>
                <td class="al_right">Chart Accounts</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle',$erp->accSettingsValueByKey('new_cus_ca'),'purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?>
                </td>
            </tr>
            <tr>
                <td class="al_right">Ledger</td>
                <td><select id="acc_ladger" class="purchase_select_box search_select_drop"></select></td>
            </tr>
            <tr>
            </tr>
        </table>
    </div>
    <div class="col-lg-4" id="ch_posting_debit" style="margin-left:10px">
    </div>
    <div class="col-lg-12"><br></div>
    <div class="col-lg-12">
        <table class="purchase_table">
            <tr>
                <td>
                    Entry/Posting:<br>
                    <select class="purchase_select_box search_select_drop" id="ch_type" onchange="accTypeChange('c')">
                        <option value="<?=ACCOUNT_CH_N_ADVANCE_TYPE_ENTRY?>">Entry</option>
                        <option value="<?=ACCOUNT_CH_N_ADVANCE_TYPE_POST?>">Posting</option>
                    </select>
                    <input type="hidden" id="cna_id" value="">
                </td>
                <td>
                    For:<br>
                    <select class="purchase_select_box search_select_drop" id="ch_for">
                        <option value="<?=ACCOUNT_CH_N_ADVANCE_FOR_DUE?>">Due</option>
                        <option value="<?=ACCOUNT_CH_N_ADVANCE_FOR_ADVANCE?>">Advance</option>
                    </select>
                </td>
                <td>
                    Receive Date<br>
                    <input type="text" id="ch_r_date" class="cdatepicker">
                </td>
                <td>
                    Post Date<br>
                    <input type="text" id="ch_p_date" class="cdatepicker">
                </td>
                <td>
                    Amount:<br>
                    <input type="text" <?=NUMERIC_INPUT?> id="ch_amount">
                </td>
                <td>
                    Cheque #:<br>
                    <input type="text" id="ch_cheque" value="Chq#">
                </td>
            </tr>
            <tr>
                <td class="al_right">Remarks</td>
                <td colspan="4"><input type="text" id="ch_remarks" class="col-lg-11"><input type="button" onclick="chAndAdvRmrks();" value="@"></td>
                <td class="al_right">
                    <input type="button" class="btn btn-success" style="margin-right:6px;" id="ch_submit" onclick="chAndAdvRmrksSubmit()" value="Save">
                    <input type="button" class="btn btn-success" id="ch_post" style="display: none;" onclick="chAndAdvRmrksPost()" value="Post">

                </td>
            </tr>
        </table>
    </div>
    <div class="col-lg-12"><br><br></div>
    <div class="col-lg-12">
        <table class="purchase_table_report table-hover only_show">
            <tr>
                <th style="width: 3%;">#</th>
                <th>Date</th>
                <th>Post Date</th>
                <th>Ref ID</th>
                <th>For</th>
                <th>Ledger</th>
                <th>Due</th>
                <th>Advance</th>
                <th>Total</th>
                <th>Remarks</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>

            </tr>
            <tbody id="ch_details_list">
                <?php
                    $i=1;
                    if(!empty($chs)){
                        foreach($chs as $c){
                            if($c['caFor']==ACCOUNT_CH_N_ADVANCE_FOR_DUE){
                                $due    = $c['caAmount'];
                                $advance= 0;
                                $tota   = $c['caAmount'];
                            }
                            else{
                                $due    = 0;
                                $advance= $c['caAmount'];
                                $tota   = $c['caAmount'];
                            }
                            $l=$erp->accLedgerInfoByID($c['lID']);
                            if($c['caPostDate']==TODAY_TIME){
                                $bgcolor=' style="background-color:#FFD9A0;"';
                            }
                            else{
                                $bgcolor='';
                            }
                        ?>
                        <tr<?=$bgcolor?> class="ch_inve_tr" id="ch_inve_tr<?=$c['cnaID']?>">
                            <td>
                                <span class="tr_sl_no"><?=$i++?></span>
                                <input type="hidden" class="ch_amount" value="<?=(float)$c['caAmount']?>"> 
                                <input type="hidden" class="cna_id" value="<?=$c['cnaID']?>">
                                <input type="hidden" class="cna_branch" value="<?=$c['bID']?>">
                                <input type="hidden" class="cna_ledger" value="<?=$c['lID']?>">
                                <input type="hidden" class="cna_chart" value="<?=$l['caID']?>">
                            </td>
                            <td class="ch_r_date"><?=$general->make_date($c['caReciveDate'],'d')?></td>
                            <td class="ch_p_date"><?=$general->make_date($c['caPostDate'],'d')?></td>
                            <td class="ch_ch_no"><?=$c['caRef']?></td>
                            <td><?=($c['caFor']==ACCOUNT_CH_N_ADVANCE_FOR_DUE)?'Due':'Advance'?></td>
                            <td><?=$erp->accLedgerNameByID($c['lID'])?></td>
                            <td class="amount_td"><?=number_format($due,2)?></td>
                            <td class="amount_td"><?=number_format($advance,2)?></td>
                            <td class="amount_td"><?=number_format($tota,2)?></td>
                            <td class="ch_remarks"><?=$c['caRemarks']?></td>
                            <td><a href="javascript:void()" onclick="chSelectForPost('<?=$c['cnaID']?>');"><img src="images/sic.png"></a></td>
                            <td>
                                <?php
                                    if(in_array($c['bID'],$dStatus)){
                                    ?>
                                    <a href="javascript:void()" onclick="chRemove('<?=$c['cnaID']?>');"><img src="images/del.png"></a>
                                    <?php
                                    }else{echo '&nbsp;';}
                            ?>
                            </td>
                        </tr>
                        <?php
                        }
                    }
                ?>
            </tbody>
        </table>
    </div>
</div>
