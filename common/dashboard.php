
<h2 class="sub-header"><?=$site->name?> Dashboard</h2>          
<div class="table-responsive">
    <?php show_msg();?>
    <div class="row-fluid">
        <?php
            //            if($db->checkRole(16,'m')==true){
            //            if($db->checkRole(67,'m')==true){
            if($db->modulePermission(67)==true){
                $u='?'.MODULE_URL.'=finance';
            ?>
            <a href="<?=$u?>">
                <div class="menu-icon-box">
                    <img src="images/finance.png" alt="Finance" />
                    <h2>Finance</h2>
                </div>
            </a>
            <?php
            }
            if($db->modulePermission(16)==true){
                $u='?'.MODULE_URL.'=purchase';
            ?>
            <a href="<?=$u?>">
                <div class="menu-icon-box">
                    <img src="images/purchase_b.png" alt="Purchase" />
                    <h2>Purchase</h2>
                </div>
            </a> 
            <?php
            }
            //            if($db->checkRole(28,'m')==true){
            if($db->modulePermission(28)==true){
                $u='?'.MODULE_URL.'=sale';
            ?>
            <a href="<?=$u?>">
                <div class="menu-icon-box">
                    <img src="images/sells_b.png" alt="Sales" />
                    <h2>Sales</h2>
                </div>
            </a>
            <?php
            }
            //            if($db->checkRole(33,'m')==true){
            if($db->modulePermission(33)==true){
                $u='?'.MODULE_URL.'=inventory';
            ?>
            <a href="<?=$u?>">
                <div class="menu-icon-box">
                    <img src="images/inventory_b.png" alt="Inventory" />
                    <h2>Inventory</h2>
                </div>
            </a>
            <?php
            }
            //            if($db->checkRole(26,'m')==true){.
            if($db->modulePermission(26)==true){
                $u='?'.MODULE_URL.'=users';
            ?>
            <a href="<?=$u?>">
                <div class="menu-icon-box">
                    <img src="images/user_b.png" alt="Users" />
                    <h2>Users</h2>
                </div>
            </a>
            <?php
            }
            //            if($db->checkRole(24,'m')==true){
            if($db->modulePermission(24)==true){
                $u='?'.MODULE_URL.'=setup';
            ?>
            <a href="?<?=MODULE_URL?>=setup">
                <div class="menu-icon-box">
                    <img src="images/settings_b.png" alt="settings" />
                    <h2>Settings</h2>
                </div>
            </a>
            <?php
            }
        ?>
    </div>
</div>