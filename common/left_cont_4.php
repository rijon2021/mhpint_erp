<ul>
	<li><a href="javascript:void()">Branch</a>
        <ul>
            <?php    
            if(isset($_GET['add'])&&$pSlug=='branches'){$a = $pUrl.'&add';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(49,'branches&add','Add Branch',$pUrl);
                $erp->leftMenuLiCreate(49,'branches','Branches',$pUrl);
                $erp->leftMenuLiCreate(43,'master_account','Master Account',$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">Settings</a>
        <ul>
            <?php    
                $erp->leftMenuLiCreate(111,'history_columns'    ,'History Columns'      ,$pUrl);
                $erp->leftMenuLiCreate(2,'co_info'              ,'Company Info'         ,$pUrl);
                $erp->leftMenuLiCreate(64,'pr_warranty'         ,'Warranty'             ,$pUrl);
                $erp->leftMenuLiCreate(12,'co_colors'           ,'Colors'               ,$pUrl);
                $erp->leftMenuLiCreate(14,'co_carton_unit'      ,'Weight unit'          ,$pUrl);
//                $erp->leftMenuLiCreate(32,'dep_media'       ,'Deposit Media'        ,$pUrl);
                $erp->leftMenuLiCreate(70,'acc_settings'        ,'Account Settings'     ,$pUrl);
            ?>
        </ul>
    </li>
    <li><a href="javascript:void()">Account Settings</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(68   ,'charts_accounts'  ,'Chart of Accounts'    ,$pUrl);
                $erp->leftMenuLiCreate(73   ,'acc_branch_setup' ,'Branch Account Setup' ,$pUrl);
                $erp->leftMenuLiCreate(25   ,'exp_acc_setup'    ,'Expense account Setup',$pUrl);
                $erp->leftMenuLiCreate(46   ,'payment_mode'     ,'Payment Mode'         ,$pUrl);
                $erp->leftMenuLiCreate(72   ,'acc_pm_rel'       ,'Payment Mode Relation',$pUrl);
                $erp->leftMenuLiCreate(110  ,'input_hints'      ,'Input Hints'          ,$pUrl);
            
            ?>
        </ul>
    </li>
    <?php
        if($db->modulePermission(113)==true){
    ?>
    <li><a href="javascript:void()">Backup</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(113   ,'db_bacup'        ,'DB Bacup'             ,$pUrl);
            ?>
        </ul>
    </li>
    <?php
        }
    ?>
</ul>