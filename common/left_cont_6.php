<ul>
    <li><a href="javascript:void()">Finance</a>
        <ul>
            <?php
                if(isset($_GET['add'])&&$pSlug=='ledger'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(38,'ledger&add','New Ledger',$a);
                $erp->leftMenuLiCreate(39,'journal_voucher_entry','Journal-Voucher',$pUrl);
                $erp->leftMenuLiCreate(116,'payment_voucher','Payment Voucher',$pUrl);
                if($pUrl=='voucher_edit'){$erp->leftMenuLiCreate(98,'voucher_edit','Voucher Edit',$pUrl);}
                $erp->leftMenuLiCreate(75,'journal_voucher_draft','Pending Voucher',$pUrl);
                $erp->leftMenuLiCreate(74,'voucher_list','Voucher List',$pUrl);
                $erp->leftMenuLiCreate(76,'acc_br_2_br_transfer','Branch Adjustment',$pUrl);
                $erp->leftMenuLiCreate(41,'cheque_n_advance','Cheque & Advance Register',$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">View</a>
        <ul>
            <?php
                if(isset($_GET['add'])&&$pSlug=='f_supplier'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(6,'f_supplier','Supplier List',$l);
                if(isset($_GET['add'])&&$pSlug=='f_customer'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(27,'f_customer','Customer List',$l);
                $erp->leftMenuLiCreate(38,'ledger','Ledger List',$l);
                $erp->leftMenuLiCreate(86,'product_unit_cost','Product Cost Update',$pUrl);
                if($pSlug=='voucher_delete_log'){
                    $erp->leftMenuLiCreate(106,'javascript:void();','Voucher Edit Log',$pUrl);
                }
                $erp->leftMenuLiCreate(107,'voucher_delete_log','Voucher Delete Log',$pUrl);
            ?>
        </ul>
    </li>
    <li>
        <a href="javascript:void()">Report</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(45,'ledger_summary','Ledger Summary',$pUrl);
                $erp->leftMenuLiCreate(42,'ledger_statment','Ledger Statement',$pUrl);
                $erp->leftMenuLiCreate(79,'ledger_cash_book','Cash Book',$pUrl);
                $erp->leftMenuLiCreate(92,'accounts_receivable','Accounts Receivable',$pUrl);
                $erp->leftMenuLiCreate(101,'accounts_payable','Accounts Payable',$pUrl);
                $erp->leftMenuLiCreate(80,'ledger_bank_statment','Bank Statement',$pUrl);
                $erp->leftMenuLiCreate(81,'ledger_loan_statement','Loan Statement',$pUrl);
                $erp->leftMenuLiCreate(82,'ledger_expenditure_statement','Expenditure Statement',$pUrl);
                $erp->leftMenuLiCreate(83,'ledger_customer_statement','Customer Statement',$pUrl);
                $erp->leftMenuLiCreate(84,'ledger_supplier_statement','Supplier Statement',$pUrl);
                $erp->leftMenuLiCreate(85,'trial_balance','Trial Balance',$pUrl);
                $erp->leftMenuLiCreate(97,'income_statement','Income Statement',$pUrl);
                $erp->leftMenuLiCreate(112,'balance_sheet','Balance Sheet',$pUrl);
            ?>
        </ul>
    </li>

</ul>