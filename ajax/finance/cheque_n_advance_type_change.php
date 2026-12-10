<?php
    $bID=intval($_GET['cheque_n_advance_type_change']);
    $b=$erp->branchInfoByID($bID);
    if(empty($b)){echo '<h3>Invalid Branch</h3>';$error=__LINE__;}
    if(!isset($error)){
    ?>
    <table class="purchase_table">
        <tr>
            <td>&nbsp;</td>
            <td><h3 style="margin-top:3px">Debit</h3></td>
        </tr>
        <tr>
            <td class="al_right">Chart Accounts</td>
            <td>
                <?php $db->dropdownInput(62,'ch_t_ladger_ch','caID','caTitle',$erp->accSettingsValueByKey('ch_n_ad_ca'),'purchase_select_box search_select_drop','','onchange="acc_chart_accounts_change('."'','ch_t_ladger'".')"','n');?>
                <script type="text/javascript">$(document).ready(function(){acc_chart_accounts_change('','ch_t_ladger');});</script>
            </td>
        </tr>
        <tr>
            <td class="al_right">Ledger</td>
            <td><select id="ch_t_ladger" class="purchase_select_box search_select_drop"></select></td>
        </tr>
    </table>
    <?php
    }
?>