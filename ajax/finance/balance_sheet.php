<?php
    $pbStatus       = $db->modulePermission(112,'bID');
    $bID            = intval($_GET['balance_sheet']);


    $q_cl[]='s.bID in('.implode(',',$pbStatus).')';
    if($bID!=0){
        $q_cl[]='s.bID='.$bID;
    }
    $sq_cl=' where '.implode(' and ',$q_cl);

    $query_cl="select sum(cus.totalValue) as total from (
    select (sum(s.currentQuantity) *p.pUnitCost) as totalValue
    from stock s
    left join productlist p on(s.pID=p.pID)"
    .$sq_cl." 
    group by p.pID 
    ) cus";
    $inventories=$db->fetchQuery($query_cl);
    $inventories=$inventories[0]['total'];

    $q[]='l.bID in('.implode(',',$pbStatus).')';
    if($bID!=0){
        $q[]='l.bID='.$bID;
    }
    $sq='where '.implode(' and ',$q);
    $query="
    SELECT
    ca.caID,ca.caTitle,ca.caCode,
    sum(le.leAmountDr) as leAmountDr,
    sum(le.leAmountCr) as leAmountCr,
    (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance
    from acc_ledger_entry le
    left join acc_voucher_entry ve on(ve.veID=le.veID)
    left join acc_ledger l on(l.lID=le.lID)
    left join acc_charts_accounts ca on(ca.caID=l.caID)
    ".$sq."
    group by l.caID
    ";
    $ledgers=$db->fetchQuery($query);

    if(1==2){ ?><script type="text/javascript"> var d= <?php } ?>
    {
        "status": 1,
        "message": "",
        "pdfPageType": "a4",
        "upMainJson": "Yes",
        "htmlSetId":"balance_sheet",
        "tableClass":"only_show fht-table",
        "pdfName":"Balance Sheet",
        "pdfPageType": "a4",
        "tmeta":[
            {"title":"Balance Sheet"},
            {
                "info":
                [
                    {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"},
                    {"t":"Date","v":"<?=$general->make_date(time())?>"}
                ]
            }
        ],
        "thead":[{
            "a":[{"t":"Assets","pw":"70","width":"300"}],
            "c":[{"t":"Amount Tk","pw":"30","class":"amount_td"}]
        }],
        "tbody":[
            <?php
            $fixed_assets_caCode=0;
            $accounts_receivable_caCode=0;
            $others_receivable_caCode=0;
            $employee_loan_caCode=0;
            $cash_in_hand_caCode=0;
            $cash_in_bank_caCode=0;
            $account_payable_caCode=0;
            $others_payable_caCode=0;
            $short_term_loan_caCode=0;
            $fixed_assets=0;
            $accounts_receivable=0;
            $others_receivable=0;
            $employee_loan=0;
            $cash_in_hand=0;
            $cash_in_bank=0;
            $account_payable=0;
            $others_payable=0;
            $short_term_loan=0;
                foreach($ledgers as $s){
                    if($s['caID']==15){$fixed_assets=$s['balance'];$fixed_assets_caCode=$s['caCode'];}
                    if($s['caID']==1){$accounts_receivable=$s['balance'];$accounts_receivable_caCode=$s['caCode'];}
                    if($s['caID']==11){$others_receivable=$s['balance'];$others_receivable_caCode=$s['caCode'];}
                    if($s['caID']==8){$employee_loan=$s['balance'];$employee_loan_caCode=$s['caCode'];}
                    if($s['caID']==6){$cash_in_hand=$s['balance'];$cash_in_hand_caCode=$s['caCode'];}
                    if($s['caID']==7){$cash_in_bank=$s['balance'];$cash_in_bank_caCode=$s['caCode'];}
                    if($s['caID']==2){$account_payable=$s['balance'];$account_payable_caCode=$s['caCode'];}
                    if($s['caID']==12){$others_payable=$s['balance'];$others_payable_caCode=$s['caCode'];}
                    if($s['caID']==21){$short_term_loan=$s['balance'];$short_term_loan_caCode=$s['caCode'];}
                }

                $total_assets=$fixed_assets+$accounts_receivable+$others_receivable+$inventories+$employee_loan+$cash_in_hand+$cash_in_bank;


                $total_iabilities=+$account_payable+$others_payable+$short_term_loan;
                if($total_iabilities<0){$total_iabilities=-($total_iabilities);}
                $net_capital=$total_assets-$total_iabilities;

            ?>
            {
                "a":[{"t":"Fixed Assets","trg":"b","class":"boldIm","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$fixed_assets_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($fixed_assets)){echo number_format($fixed_assets,2);}else{echo '0.00';}?>","class":"boldIm"}]
            },
            {
                "a":[{"t":""}],
                "c":[{"t":""}]  
            },
            {
                "a":[{"t":"Current Assets:","class":"boldIm"}],
                "c":[{"t":""}]
            },
            {
                "a":[{"t":"Accounts Receivable","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$accounts_receivable_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($accounts_receivable)){echo number_format($accounts_receivable,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Others Receivable","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$others_receivable_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($others_receivable)){echo number_format($others_receivable,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Employee Loan and Advance","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$employee_loan_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($employee_loan)){echo number_format($employee_loan,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Closing Inventories"}],
                "c":[{"t":"<?php if(isset($inventories)){echo number_format($inventories,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Cash in Hand","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$cash_in_hand_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($cash_in_hand)){echo number_format($cash_in_hand,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Cash in Bank","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$cash_in_bank_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($cash_in_bank)){echo number_format($cash_in_bank,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":""}],  
                "b":[{"t":""}] 
            },
            {
                "a":[{"t":"Total Assets","class":"boldIm"}],
                "c":[{"t":"<?php if(isset($total_assets)){echo number_format($total_assets,2);}else{echo '0.00';}?>","class":"boldIm"}]
            },
            {
                "a":[{"t":""}],  
                "b":[{"t":""}] 
            },
            {
                "a":[{"t":"LIABILITIES","class":"boldIm"}],
                "b":[{"t":""}]
            },
            {
                "a":[{"t":""}],  
                "b":[{"t":""}]
            },
            {
                "a":[{"t":"Current Liabiliteis","class":"boldIm"}],
                "b":[{"t":""}]
            },
            {
                "a":[{"t":"Account Payable","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$account_payable_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($account_payable)){echo number_format(-$account_payable,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Other Payable","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$others_payable_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($others_payable)){echo number_format(-$others_payable,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":"Bank Loans","class":"boldIm"}],
                "c":[{"t":""}]
            },
            {
                "a":[{"t":"Short-Term Loan","trg":"b","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$short_term_loan_caCode?>&acc_branch=<?=$bID?>"}],
                "c":[{"t":"<?php if(isset($short_term_loan)){echo number_format(-$short_term_loan,2);}else{echo '0.00';}?>"}]
            },
            {
                "a":[{"t":""}],  
                "b":[{"t":""}]
            },
            {
                "a":[{"t":"Total Liabilities","class":"boldIm"}],
                "c":[{"t":"<?php if(isset($total_iabilities)){echo number_format($total_iabilities,2);}else{echo '0.00';}?>","class":"boldIm"}]
            },
            {
                "a":[{"t":""}],  
                "b":[{"t":""}]
            },
            {
                "a":[{"t":"Net Capital","class":"boldIm"}],
                "c":[{"t":"<?php if(isset($net_capital)){echo number_format($net_capital,2);}else{echo '0.00';}?>","class":"boldIm" }]
            }
        ]
    }
    <?php  if(1==2){ ?></script><?php } 