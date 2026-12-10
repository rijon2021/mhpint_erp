<ul>
    <li><a href="javascript:void()">Product</a>
        <ul>
            <?php
                if(isset($_GET['add'])&&$pSlug=='products'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(1,'products&add','New Products',$a);
                $erp->leftMenuLiCreate(1,'products','Product List',$l);                                                                
                $erp->leftMenuLiCreate(52,'product_transfer','Transfer',$pUrl);
                if(isset($_GET['edit'])&&$pSlug=='product_transfer'){
                    ?><li><a href="javascript:void();" class="subactive">Transfer Edit</a></li><?php
                    }                                                                                                              
                $erp->leftMenuLiCreate(108,'warranty','Product Warrenty',$pUrl);
                $erp->leftMenuLiCreate(55,'transfer_list','Transfer List',$pUrl);
                $erp->leftMenuLiCreate(13,'delivery_note','Delivery note',$pUrl);
                $erp->leftMenuLiCreate(32,'delivery_list','Delivery List',$pUrl);
                $erp->leftMenuLiCreate(95,'product_requisition','Product Requisition',$pUrl);
                $erp->leftMenuLiCreate(96,'requisition_ist','Requisition List',$pUrl);
                $erp->leftMenuLiCreate(60,'adjust_note','Adjust Note',$pUrl);
                $erp->leftMenuLiCreate(62,'adjust_list','Adjust List',$pUrl);
                $erp->leftMenuLiCreate(61,'reserve_note','Reserve note',$pUrl);
                $erp->leftMenuLiCreate(63,'reserve_list','Reserve List',$pUrl);
                $erp->leftMenuLiCreate(94,'reserve_summary','Reserve Summary',$pUrl);
                $erp->leftMenuLiCreate(11,'pr_category','Product Category',$pUrl);
                $erp->leftMenuLiCreate(8,'brands','Brands',$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">Report</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(33,'inventory','Stock Status',$pUrl);
                $erp->leftMenuLiCreate(31,'item_statment','Item Statement',$pUrl);
                $erp->leftMenuLiCreate(69,'stock_moving','Stock Moving',$pUrl);
                $erp->leftMenuLiCreate(48,'stock_transaction','Stock Transaction',$pUrl);
                $erp->leftMenuLiCreate(93,'stock_valuation','Stock Valuation',$pUrl);
            ?>
        </ul>
    </li>
</ul>