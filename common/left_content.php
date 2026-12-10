<div class="col-sm-3 col-md-2 sidebar2">
    <div class="menuL">
        <?php
            $menuSet = array(
                0=>array(
                    'moduls',
                    'permissions'
                ),//developer

                1=>array(
                    'adjust_list',
                    'adjust_note',
                    'brands',
                    'delivery_list',
                    'delivery_note',
                    'inventory',
                    'item_statment',                   
                    'pr_category',
                    'product_transfer', 
                    'product_requisition',
                    'products',
                    'reserve_list',
                    'reserve_note',
                    'reserve_summary',
                    'requisition_ist',
                    'warranty',
                    'stock_moving',                    
                    'stock_transaction',
                    'stock_valuation',
                    'transfer_list'
                ),//products / inventory

                2=>array(
                    'pur_details',
                    'pur_summary',
                    'purchase',
                    'purchase_drafts',
                    'purchase_statement',
                    'delete_purchase_log',
                    'edit_purchase_log',
                    'purchase_edit',
                    'purchase_rt_inv',                    
                    'purchase_report',
                    'purchase_return',
                    'sale_price',  
                    'supplier'                                      
                ),//purchase

                3=>array(
                    'ageing_invoice',
                    'customer',
                    'profit_details',
                    'profit_summary',
                    'report_sale_detailed',                    
                    'sale',
                    'sale_customer_summary',
                    'sale_daily_collection',                                        
                    'sales_details',
                    'sale_drafts',
                    'sale_edit',
                    'delete_sales',
                    'edit_sales',
                    'sale_invoice_list',
                    'sale_itemwise_summary',
                    'sale_quotation',
                    'sale_quotation_list',
                    'sale_return',
                    'sale_rt_inv',
                    'sale_summary',
                    'salesperson_sales_report',
                    'stock_inquiry'
                    //                    'cus_due_payment'
                ),//sale

                4=>array(
                    'acc_branch_setup',
                    'acc_settings',
                    'acc_pm_rel',
                    'branches',
                    'co_carton_unit',
                    'co_unit',
                    'co_colors',
                    'co_info',
                    'co_weight_unit',                                        
                    'charts_accounts',
                    'dep_media',
                    'master_account',
                    'payment_mode',
                    'input_hints',
                    'exp_acc_setup',
                    'history_columns',
                    'pr_warranty',
                    'setup'
                ),//setup

                5=>array(
                    'user_type',
                    'users'
                ),//user
                6=>array(
                    'acc_br_2_br_transfer',
                    'accounts_payable',
                    'accounts_receivable',
                    'adjust_sales_invoice',
                    'cheque_n_advance',
                    'f_customer',
                    'f_supplier',
                    'finance',                                                                                                                        
                    'ledger_summary',
                    'income_statement',
                    'journal_voucher_draft',
                    'journal_voucher_entry',
                    'ledger',
                    'ledger_cash_book',
                    'ledger_customer_statement',
                    'ledger_bank_statment',
                    'ledger_expenditure_statement',
                    'ledger_group',
                    'ledger_loan_statement',
                    'ledger_statment',
                    'ledger_supplier_statement',                                                            
                    'product_unit_cost',
                    'trial_balance',
                    'balance_sheet',
                    'voucher_edit',
                    'voucher_edit_log',
                    'voucher_delete_log',
                    'payment_voucher',
                    'voucher_list'
                )//finange
            );
            $in = $general->ArrayTowDimensionalKeySearch($menuSet,$pSlug);

            if($in!=='false'){
                include 'common/left_cont_'.$in.'.php';
            }
            else{
            ?>
            <ul>
                <?php
                    $modulerole = $db->selectAll($general->table(29),'where uID='.UID);
                    $general->arrayIndexChange($modulerole,'cmId');
                    //                    print_r($modulerole);
                    $lModuls = $db->selectAll($general->table(1),'where cmParent=0 and IsActive=1 order by cmOrder asc');
                    foreach($lModuls as $m){
                        $u = '?'.MODULE_URL.'='.$m['cmSlug'];
                        if(USER_ROLE_TYPE!=SUPERADMIN_USER){
                            if(array_key_exists($m['cmId'],$modulerole)){?><li><a href="<?=$u?>"><?=$m['cmTitle']?></a></li><?php }
                        }
                        else{ ?><li><a href="<?=$u?>"><?=$m['cmTitle']?></a></li><?php }
                    }
                ?>  
            </ul>
            <?php
            }
        ?>  
    </div>
</div>
