<div class="navbar-collapse collapse">
    <div role="navigation" class="navbar-buttons navbar-header pull-right">
        <ul class="nav ace-nav">
            <li>
                <a href="<?=URL?>/" style="background-color:#FFFFFF; border-bottom: 1px solid #4997D1;"><img src="images/logo.png" style="height: 40px;" alt="Logo"/></a>
            </li>

            <li class="light-blue">
                <a class="dropdown-toggle" href="#" data-toggle="dropdown">
                    <span class="user-info">
                        <small>Welcome,</small>
                        <?=$userData['uFullName']?>
                    </span>

                    <i class="ace-icon fa fa-caret-down"></i>
                </a>

                <ul class="user-menu dropdown-menu-right dropdown-menu dropdown-yellow dropdown-caret dropdown-close">
                    <li>
                        <a href="#">
                            <i class="ace-icon fa fa-cog"></i>
                            <?=$db->get_data($general->table(20),'rlID',USER_ROLE_TYPE,'rlTitle')?>
                        </a>
                    </li>
					<!--
                    <li>
                        <a href="profile.html">
                            <i class="ace-icon fa fa-user"></i>
                            <?=$db->get_data($general->table(22),'cID',USER_BID,'cCompanyName')?>
                        </a>
                    </li>
					-->
                    <li>
                        <a href="<?=URL?>/?<?=MODULE_URL?>=profile">
                            <i class="ace-icon fa fa-user"></i>
                            Profile
                        </a>
                    </li>

                    <li class="divider"></li>

                    <li>
                        <a href="<?=URL?>/?logout=1">
                            <i class="ace-icon fa fa-power-off"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</div>