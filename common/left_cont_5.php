<ul>
    <li><a href="javascript:void()">Settings</a>
        <ul>
            <?php
                $erp->leftMenuLiCreate(25,'user_type','User type',$pUrl);
                if(isset($_GET['perm'])&&$pSlug=='users'){$a = $pUrl.'&perm';$l = 'javascript:void()';}else{$a='javascript:void()';$l=$pUrl;}
                $erp->leftMenuLiCreate(26,'users','Users',$l);
                $erp->leftMenuLiCreate(26,'users&perm','User Permission',$a);
            ?>
        </ul>
    </li>
</ul>