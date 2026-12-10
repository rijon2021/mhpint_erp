<?php
    $pur_summery = $_GET['pur_summery_option'];
    $bID = intval($_GET['pur_branch']);
    switch($pur_summery){
        case 'sup_pur_am':
        case 'sup_pur_prd':
            $suppliers=$db->selectAll($general->table(6),'where IsActive=1');
            foreach($suppliers as $s){ ?><option value="<?=$s['supID']?>"><?=$s['supCompanyName']?></option><?php }
            break;
        case 'pur_by_am':
        case 'pur_by_prd':
            $suppliers=$db->selectAll($general->table(17),'where IsActive=1');
            foreach($suppliers as $s){ ?><option value="<?=$s['uID']?>"><?=$s['uFullName']?></option><?php }
            break;
        case 'pur_cat':
            $categorys=$db->selectAll($general->table(7));
        ?>
        <table>
            <tr>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box','',' onchange="product_brand_cat_change()"');?></td>
                <td><select id="c_cate"><option value="">Select</option></select></td>
            </tr>
        </table>
        <?php
            break;
        case 'item':
            $categorys=$db->selectAll($general->table(7));
        ?>
        <style type="text/css">
            .report_box_table select{
                width: 100px;
            }
        </style>
        <table class="report_box_table">
            <tr>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','purchase_text purchase_select_box','',' onchange="product_brand_cat_change()"');?></td>
                <td><select id="c_cate" onchange="product_brand_cat_change()"><option value="">Select</option></select></td>
                <td><select id="c_i_code"><option value="">Select</option></select></td></tr>
        </table>
        <?php
            break;
    }
?>