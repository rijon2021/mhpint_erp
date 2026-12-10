<ul>
    <?php
        if($db->modulePermission(6)==true){
        ?>
        <li><a href="javascript:void()">Supplier</a>
            <ul>
                <?php
                    if(isset($_GET['add'])&&$pSlug=='supplier'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                    $erp->leftMenuLiCreate(6,'supplier&add','New Supplier',$a);
                    $erp->leftMenuLiCreate(6,'supplier','Supplier List',$l);
                ?>
            </ul>
        </li>
        <?php
        }
    ?>
    <li><a href="javascript:void()">Purchase</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(16,'purchase','New Purchase Invoice'                 ,$pUrl);
                if($pSlug=='purchase_edit'){ ?><li><a href="javascript:void();" class="subactive">Purchase Edit</a></li><?php }
                $erp->leftMenuLiCreate(56,'purchase_drafts','Purchase Draft List'           ,$pUrl);
                $erp->leftMenuLiCreate(34,'purchase_report','Purchase Invoice List'         ,$pUrl);
                $erp->leftMenuLiCreate(37,'purchase_return','Purchase Return'               ,$pUrl);
                $erp->leftMenuLiCreate(89,'purchase_rt_inv','Purchase Return Invoice list'  ,$pUrl);
                $erp->leftMenuLiCreate(30,'sale_price','Sales Price'                         ,$pUrl);
                $erp->leftMenuLiCreate(105,'edit_purchase_log','Edit Purchase Log'          ,$pUrl);
                $erp->leftMenuLiCreate(104,'delete_purchase_log','Delete Purchase Log'      ,$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">Report</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(65,'pur_summary','Purchase Summary'                  ,$pUrl);
                $erp->leftMenuLiCreate(66,'pur_details','Purchase Details'                  ,$pUrl);
                $erp->leftMenuLiCreate(115,'purchase_statement','Purchase Statement'                  ,$pUrl);
            ?>
        </ul>
    </li>
</ul>