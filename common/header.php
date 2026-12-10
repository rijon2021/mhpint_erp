<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="https://getbootstrap.com/assets/ico/favicon.ico">
    <title><?=$thisPageTitle?>-<?=$site->name?></title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/font-awesome.min.css" rel="stylesheet">
    <link href="css/ace.min.css" rel="stylesheet">
    <!--    <link href="css/ace-skins.min.css" rel="stylesheet">-->
    <!--    <link href="css/ace-rtl.min.css" rel="stylesheet">-->
    <!--    <link href="css/bootstrap.css" rel="stylesheet">-->
    <link rel="stylesheet" type="text/css" href="css/notification.css">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/signin.css" rel="stylesheet">
    <script type="text/javascript" src="js/jquery-2.1.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide(700);});});</script>
    <!--<link href='http://fonts.googleapis.com/css?family=Orienta' rel='stylesheet' type='text/css'>-->
    <!--Fixed header-->
    <script src="js/jquery.fixedheadertable.js"></script>
    <link rel="stylesheet" type="text/css" href="css/table_fixed_header.css">
    <!--Fixed header-->
    <script type="text/javascript" src="js/jx.js"></script>
    <link rel="stylesheet" type="text/css" href="css/jquery-ui-datepekar.css">
    <script type="text/javascript" src="js/jquery-ui-datepekar.js"></script>
    <script>
        $(function() {
            $(".datepicker,.cdatepicker").datepicker({ dateFormat: "dd-mm-yy",changeMonth: true,changeYear: true}).val(); 
            $(".cdatepicker").datepicker("setDate", new Date()); 
        });
        var SITE_URL='<?=URL?>';
        var ACCOUNT_COLUMN_TYPE_CREDIT='<?=ACCOUNT_COLUMN_TYPE_CREDIT?>';
        var ACCOUNT_COLUMN_TYPE_DEBIT='<?=ACCOUNT_COLUMN_TYPE_DEBIT?>';
        var PAGE_INATION_CURRENT_PAGE_NAME='<?=PAGE_INATION_CURRENT_PAGE_NAME?>';
    </script>
    <script type="text/javascript" src="js/autocomplete.js"></script>


    <!--<script type="text/javascript">
    $(document).ready(function() {$('input[id=form-field-6]').tooltip({'trigger':'focus'});});
    </script>-->
    <!--Popup-->
    <link rel="stylesheet" type="text/css" href="css/popup_css.css">
    <script type="text/javascript" src="js/tinybox.js"></script>
    <script type="text/javascript" src="js/select2.min.js"></script>
    <link rel="stylesheet" type="text/css" href="css/select2.css">
    <!--Popup-->
</head>
<body>
<div class="navbar navbar-inverse navbar-fixed-top" role="navigation">
    <div class="container-fluid main_content_box">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                <span class="sr-only">Toggle navigation</span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
            </button>
            <div class="logo-box header_menu">
                <?php if(isset($logdIn)){?>
                    <?php
                        if(!isset($_COOKIE['popupset'])){
                        ?>
                        <script type="text/javascript">
                            var newWin = window.open(SITE_URL+'?popupset=1');
                            if(!newWin || newWin.closed || typeof newWin.closed=='undefined') 
                            { 
                                alert('Please allow popup for continue');
                            }

                        </script>
                        <?php
                        }
                    ?>
                    <ul>
                        <li><a href="<?=URL?>" <?=($pUrl==URL)?'class="active_header_menu"':''?>><img src="images/home-icon.png"><br>Home</a></li>
                        <?php
                            if(USER_ROLE_TYPE==SUPERADMIN_USER){
                                $u='?'.MODULE_URL.'=moduls';
                            ?>
                            <li><a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>><img src="images/developer.png"><br>Moduls</a></li>
                            <?php
                            }
                            //                        if($db->checkRole(33,'m')==true){
                            if($db->modulePermission(67)==true){
                                $u='?'.MODULE_URL.'=finance';
                            ?>
                            <li>
                                <a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>>
                                    <img src="images/finance_icon.png"><br>Finance</a>
                            </li>

                            <?php
                            }
                            //                        if($db->checkRole(16,'m')==true){
                            if($db->modulePermission(16)==true){
                                $u='?'.MODULE_URL.'=purchase';
                            ?>
                            <li><a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>><img src="images/purchase.png"><br>Purchase</a></li>
                            <?php
                            }
                            //                        if($db->checkRole(28,'m')==true){
                            if($db->modulePermission(28)==true){
                                $u='?'.MODULE_URL.'=sale';
                            ?>
                            <li>
                                <a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>>
                                    <img src="images/sales.png"><br>Sales
                                </a>
                            </li>
                            <?php
                            }
                            //                        if($db->checkRole(33,'m')==true){
                            if($db->modulePermission(33)==true){
                                $u='?'.MODULE_URL.'=inventory';
                            ?>
                            <li>
                                <a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>>
                                    <img src="images/inventory.png"><br>Inventory</a>
                            </li>
                            <?php
                            }
                            //                        if($db->checkRole(26,'m')==true){
                            if($db->modulePermission(26)==true){
                                $u='?'.MODULE_URL.'=users';
                            ?>
                            <li>
                                <a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>>
                                    <img src="images/user.png"><br>Users</a>
                            </li>
                            <?php
                            }
                            //                        if($db->checkRole(24,'m')==true){
                            if($db->modulePermission(24)==true){
                                $u='?'.MODULE_URL.'=setup';
                            ?>
                            <li>
                                <a href="<?=$u?>" <?=($u==$pUrl)?'class="active_header_menu"':''?>>
                                    <img src="images/settings.png" alt="settings"><br>Settings</a>
                            </li>
                            <?php
                            }
                        ?>

                    </ul>
                    <?php } ?>
                <!--
                <a class="navbar-brand" href="<?=URL?>/">
                <img src="images/logo.png" width="" height="" alt="">
                <?=$site->name?>
                </a>
                -->
            </div>
        </div>
        <?php if(isset($logdIn)) include("common/navbar.php"); ?>
    </div>
</div>
<div class="container-fluid main_content_box">
<div class="row">
<?php if(isset($logdIn)){
    include_once("common/left_content.php");$lc='col-md-10 main';}else{$lc='col-md-12';}?>
<div style="display: none;">
    <form id="pdf_json_form" action="<?=URL?>/?print=fromjson" method="POST" target="_blank">
        <input id="pdf_json" type="hidden" name="txtJsonData" value="">
        <select id="json_form_type" name="output_type"><option value="p">p</option><option value="e">e</option></select>
        <input type="submit" value="download" name="fewf">
    </form>
    </div>
<div class="<?=$lc?>" style="min-height: 550px;">
<div class="main_body_box special_input">