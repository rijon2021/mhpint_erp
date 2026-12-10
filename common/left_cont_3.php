<ul>
    <?php
        if($db->modulePermission(27)==true){
        ?>
        <li><a href="javascript:void()">Customer</a>
            <ul>
                <?php
                    if(isset($_GET['add'])&&$pSlug=='customer'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                    if($db->permission(14)==true){$erp->leftMenuLiCreate(27,'customer&add','New Customer',$a);}
                    $erp->leftMenuLiCreate(27,'customer','Customer List',$l);
                    //                    $erp->leftMenuLiCreate(46,'cus_due_payment','Customer Due Payment',$l);
                ?>
            </ul>
        </li>
        <?php
        }
    ?>
    <li><a href="javascript:void()">Sales</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(28,'sale'                   ,'New Sales Invoice'            ,$pUrl);
                if($pSlug=='sale_edit'){ ?><li><a href="javascript:void();" class="subactive">Sale edit</a></li><?php }
                $erp->leftMenuLiCreate(57,'sale_drafts'             ,'Sales Draft list'         ,$pUrl);
                $erp->leftMenuLiCreate(35,'sale_invoice_list'       ,'Sales Invoice list'       ,$pUrl);
                $erp->leftMenuLiCreate(58,'sale_quotation'          ,'New Sales Quotation'       ,$pUrl);
                $erp->leftMenuLiCreate(59,'sale_quotation_list'     ,'Sales Quotation list'      ,$pUrl);
                $erp->leftMenuLiCreate(36,'sale_return'             ,'Sales Return'             ,$pUrl);
                $erp->leftMenuLiCreate(88,'sale_rt_inv'             ,'Sales Return Invoice list' ,$pUrl);
                $erp->leftMenuLiCreate(100,'stock_inquiry'          ,'Stock Inquiry'            ,$pUrl);
                $erp->leftMenuLiCreate(103,'edit_sales'             ,'Edit Sales Log'            ,$pUrl);
                $erp->leftMenuLiCreate(102,'delete_sales'           ,'Delete Sales Log'          ,$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">Report</a>
        <ul>
            <?php    
                $erp->leftMenuLiCreate(99,'salesperson_sales_report','Salesperson Sales Report'  ,$pUrl);
                $erp->leftMenuLiCreate(90,'ageing_invoice'          ,'Ageing & Overdue Invoice'  ,$pUrl);
                $erp->leftMenuLiCreate(87,'profit_summary'          ,'Profit Summary'            ,$pUrl);
                $erp->leftMenuLiCreate(91,'profit_details'          ,'Profit Details'            ,$pUrl);
                $erp->leftMenuLiCreate(40,'sale_summary'            ,'Sales Summary'             ,$pUrl);
                $erp->leftMenuLiCreate(44,'sales_details'           ,'Sales Details'             ,$pUrl);
            ?>
        </ul>
    </li>
</ul>