<div class="dashboard_img">
<h2 class="sub-header"><?=$site->name?> Dashboard</h2>
	<?php show_msg();?>
	<div class="row" style="background:transparent">
		<div class="dashboard_list">
			<div class="panel panel-primary">
				<div class="panel-heading">
					<div class="row"  style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-bar-chart  fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				//            if($db->checkRole(16,'m')==true){
				//            if($db->checkRole(67,'m')==true){
				if($db->modulePermission(67)==true){
					$u='?'.MODULE_URL.'=finance';
				?>
				<a href="<?=$u?>">
					<div class="panel-footer">
						<span class="pull-left">Finance</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="dashboard_list">
			<div class="panel panel-green">
				<div class="panel-heading">
					<div class="row"  style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-cart-plus  fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				}
				if($db->modulePermission(16)==true){
					$u='?'.MODULE_URL.'=purchase';
				?>
				<a href="<?=$u?>">
					<div class="panel-footer">
						<span class="pull-left">Purchase</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="dashboard_list">
			<div class="panel panel-yellow">
				<div class="panel-heading">
					<div class="row"  style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-shopping-cart fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				}
				//            if($db->checkRole(28,'m')==true){
				if($db->modulePermission(28)==true){
					$u='?'.MODULE_URL.'=sale';
				?>
				<a href="<?=$u?>">
					<div class="panel-footer">
						<span class="pull-left">Sales</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="dashboard_list">
			<div class="panel panel-megenta">
				<div class="panel-heading">
					<div class="row" style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-cubes fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				}
				//            if($db->checkRole(33,'m')==true){
				if($db->modulePermission(33)==true){
					$u='?'.MODULE_URL.'=inventory';
				?>
				<a href="<?=$u?>">
					<div class="panel-footer">
						<span class="pull-left">Inventory</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="dashboard_list">
			<div class="panel panel-gray">
				<div class="panel-heading">
					<div class="row" style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-user  fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				}
				//            if($db->checkRole(26,'m')==true){.
				if($db->modulePermission(26)==true){
					$u='?'.MODULE_URL.'=users';
				?>
				<a href="<?=$u?>">
					<div class="panel-footer">
						<span class="pull-left">Users</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
			</div>
		</div>
		<div class="dashboard_list">
			<div class="panel panel-red">
				<div class="panel-heading">
					<div class="row" style="background:transparent">
						<div style="text-align:center;" class="col-xs-12">
							<i class="fa fa-fw fa-wrench fa-5x"></i>
						</div>
					</div>
				</div>
				<?php
				}
				//            if($db->checkRole(24,'m')==true){
				if($db->modulePermission(24)==true){
					$u='?'.MODULE_URL.'=setup';
				?>
				<a href="?<?=MODULE_URL?>=setup">
					<div class="panel-footer">
						<span class="pull-left">Setting</span>
						<span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
						<div class="clearfix"></div>
					</div>
				</a>
				<?php
					}
				?>
			</div>
		</div>
	</div>

    </div>