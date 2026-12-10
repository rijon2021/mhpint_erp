<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(107,'bID');
    if(!empty($pbStatus)){
    ?>
    <div class="col-sm-12">
        <div class="col-sm-12">
            <form action="">
                <table>
                    <tr>
                        <td class="al_right">Branch :</td>
                        <td><?php $erp->dropdownBranch('sale_branch',$pbStatus,'','purchase_select_box search_select_drop','','','All Branch');?></td>
                        <td>&nbsp;</td>
                        <td>Search By :</td>
                        <td>
                            <select name="search_date" id="search_date">
                                <option value="in" <?=$general->selected("in",@$_GET["search_date"])?>>Invoice Date</option>
                                <option value="re" <?=$general->selected("re",@$_GET["search_date"])?>>Remove Date</option>
                            </select>
                        </td>
                        <td>&nbsp;</td>
                        <td> From :</td><td><input type="text" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                        <td> To :</td><td><input type="text" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                        <td> <input type="button" onclick="voucher_delete_log()" class="btn btn-success" value="Search"></td>
                    </tr>
                </table><br>
            </form>
            <div id="voucher_delete_log" class="col-sm-12 small_image"></div>
        </div>
    </div>
    <?php
    }
?>
