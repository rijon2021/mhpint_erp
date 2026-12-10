<?php
    $pbStatus=$db->modulePermission(112,'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>


<div class="col-sm-12">
    <div class="col-sm-12">
        <table style="margin-bottom:6px;">
            <tr>
                <td class="al_right">Branch: &nbsp; </td>
                <td><?php $erp->dropdownBranch('acc_branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                <td class="al_right">&nbsp; Export: &nbsp;</td>
                <td colspan="2">
                    <?php $erp->reportDownloadButton();?>
                </td>
                <td> <input type="button" onclick="balance_sheet('','')" class="btn btn-success" value="Search" style="margin:0 4px;"></td>
            </tr>
        </table>
        <?php
            if(isset($_GET['et'])){
            ?>
            <script type="text/javascript">$(document).ready(function(){balance_sheet('','')});</script>
            <?php
            }
        ?>
    </div>
</div>
<div id="message_show_box"><?php show_msg();?></div>
<div id="balance_sheet" class="col-sm-12 small_image small_image"></div>
<?php
?>
