<?php
    $pbStatus=$db->permission(43,'bID');
    $data = array($pUrl=>$rModule['cmTitle'],1=>'Journal-Voucher');$general->breadcrumb($data);
    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
    if(isset($_GET['draft_no'])){
        include("jve_draft_edit.php");
    }
    else{
    ?>
    <div id="message_show_box"><?php show_msg();?></div>
    <div id="draft_no" style="display: none;">none</div>
    <div class="purchase_page">
        <table class="purchase_table" style="width:100%;margin-bottom:5px;">
            <tr>
                <td class="al_right">Branch :</td>
                <td>
                    <?php $erp->dropdownBranch('acc_branch',$pbStatus,(isset($_GET['acc_branch']))?$_GET['acc_branch']:USER_BID,'width150 search_select_drop','','onchange="acc_chart_accounts_change()"')?> 
                </td>
                <td class="al_right">Date :</td>
                <td> <input type="text" id="acc_date" value="" class="purchase_text_box cdatepicker"></td>
                <td class="al_right">Voucher :</td>
                <td>
                    <?php $entTypes=$db->selectAll($general->table(65),'where vcOnlySystem=0 and IsActive=1 order by vcOrder asc'); ?>
                    <select id="acc_v_type" class="purchase_select_box search_select_drop" onchange="entry_column_type()">
                        <?php foreach($entTypes as $vc){ ?><option <?=$general->selected($vc['vcID'],@$_GET['acc_v_type'])?> value="<?=$vc['vcID']?>"><?=$vc['vcTitle']?></option><?php } ?>
                    </select>
                    <script type="text/javascript">
                        function entry_column_type(){
                            currentValue = $('#acc_v_type').val();
                            var chType=[];
                            var caSelect=[];
                            <?php foreach($entTypes as $a){echo 'chType['.$a['vcID'].']='.$a['maColumnType'].';';echo 'caSelect['.$a['vcID'].']='.$a['vcCaIDRel'].';';} ?>
                            $('#acc_column_type').val(chType[currentValue]);
                            if(caSelect[currentValue]!=0&&caSelect[currentValue]!=undefined){
                                $('#acc_chart_accounts').val(caSelect[currentValue]);
                                acc_chart_accounts_change();
                            }
                            $(".search_select_drop").select2();
                        }
                    </script>
                </td>
            </tr>
            <tr>
                <td class="al_right">Ref ID :</td>
                <td><input type="text" id="acc_ref" class="width148"></td>
                <td class="al_right">Voucher ID :</td><td><input type="text" class="purchase_text_box" disabled id="acc_voucher_id" value="Auto Voucher ID"></td>
            </tr>
            <tr>
                <td class="al_right">Dr/Cr :</td>
                <td><?php $erp->accColumnNameSelectOption(@$_POST['column_type'],'acc_column_type','width150');?></td>
                <td class="al_right">Chart Accounts :</td>
                <td>
                    <?php $db->dropdownInput(62,'acc_chart_accounts','caID','caTitle','','purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change()"','n');?>
                    <script type="text/javascript">
                        $(document).ready(function(){
                            if(acc_chart_accounts_change()==true){
                                setTimeout(function(){entry_column_type();},2000);
//                                setInterval(entry_column_type,1000,1);
//                                entry_column_type();
                            }
                        });
                    </script>
                </td>
                <td class="al_right">Ledger :</td>
                <td><select id="acc_ladger" class="width250 search_select_drop"></select></td>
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
                <input type="text" value="" id="jve_particulars" list="particular_complete" style="width:494px;">
                <?php
                    $oldEntry = $db->fetchQuery("select le.leParticulars from acc_ledger_entry le where le.createdBy=".UID." order by le.createdOn desc limit 300");$general->arrayIndexChange($oldEntry,'leParticulars');
                ?>
                <datalist id="particular_complete"><?php foreach($oldEntry as $o){ ?><option value="<?=$o['leParticulars']?>"><?php } ?></datalist>
                </td>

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
                            <input type="button" value="Save" id="jve_draft_btn" onclick="jve_submit('draft')" class="purchase_btn purchase_btn_widtd">
                            <input type="button" value="Post" id="jve_submit_btn" onclick="jve_submit('m')" class="purchase_btn purchase_btn_widtd">
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    <?php
    }
?>