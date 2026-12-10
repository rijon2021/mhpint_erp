<?php       


    $bID = intval($_GET['pur_branch']);
    if(isset($_GET['pur_summery_option'])){
        $pur_summery = $_GET['pur_summery_option'];
        switch($pur_summery){
            case 'sup_pur_am':
            case 'sup_pur_prd':
                $suppliers=$db->selectAll($general->table(6),'where IsActive=1');
                foreach($suppliers as $s){ ?><option value="<?=$s['supID']?>"><?=$s['supCompanyName']?></option><?php }
                break;
            case 'sale_by_am':
            case 'sale_by_prd':
            case 'pur_by_am':
            case 'pur_by_prd':
            case 'sales_persons':
            case 'sale_by_one':
                $users=$erp->allUsers();
                ?><option value="">All</option><?php
                foreach($users as $s){ ?><option value="<?=$s['uID']?>"><?=$s['uFullName']?></option><?php }
                break;
            case 'cus_sale_am':
            case 'cus_sale_prd':
            case 'salse_by_cus':
                if($bID!=0){
                    $customers=$db->selectAll($general->table(22),'where bID='.$bID.' order by cCompanyName asc');
                    if(!empty($customers)){
                        foreach($customers as $s){ ?><option value="<?=$s['cID']?>"><?=$s['cCompanyName']?></option><?php }
                    }else{echo '<option value="">Empty list</option>';}
                }else{echo '<option value="">Empty branch</option>';}
                break;
            case 'cus_sale_one':
                if($bID!=0){
                    $cus_group=$db->selectAll($general->table(40),' where IsActive=1');
                    echo '<option value="">Select</option>';
                    foreach($cus_group as $cg){?><option value="<?=$cg['ccID']?>"><?=$cg['ccTitle']?></option><?php }
                }else{echo '<option value="">Empty branch</option>';}
                break;
            case 'cat_all_s':
            case 'sl_grand':
            ?>
            <option value="1">Summary</option>
            <option value="2">Details</option>
            <?php
                break;
            case 'all_cus':
                $cusCats=$db->selectAll($general->table(40));
                $s=$db->selectAll($general->table(40),'','max(ccID) as ccID');

            ?><option value="0">Summary</option><option value="<?=$s[0]['ccID']+5?>">Details</option><?php foreach($cusCats as $s){ ?><option value="<?=$s['ccID']?>"><?=$s['ccTitle']?></option><?php }
                break;
            case 'all_cus_stock':
                $cusCats=$db->selectAll($general->table(40));
                $s=$db->selectAll($general->table(40),'','max(ccID) as ccID');

            ?><?php foreach($cusCats as $s){ ?><option value="<?=$s['ccID']?>"><?=$s['ccTitle']?></option><?php }
                break;
            case 'cus_cat':
                $cusCats=$db->selectAll($general->table(40));
                $s=$db->selectAll($general->table(40),'','max(ccID) as ccID');
                foreach($cusCats as $s){ ?><option value="<?=$s['ccID']?>"><?=$s['ccTitle']?></option><?php }
                break;
            case 'pur_cat_all':
            case 'pur_cat':
            case 'cat':
            ?>
            <table>
                <tr>
                    <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','search_select_drop','',' onchange="dropDownBrandChange('."''".')"');?></td>
                    <td><select id="c_cate" class="width100 search_select_drop"><option value="">Select</option></select></td>
                </tr>
            </table>
            <?php
                break;
            case 'brand':
            ?>
            <table>
                <tr>
                    <td><?php $db->dropdownInputB(3,'c_brand','brID','brTitle','','search_select_drop');?></td>
                </tr>
            </table>
            <?php
                break;
            case 'item':
                $categorys=$db->selectAll($general->table(7));
            ?>
            <style type="text/css">
                .report_box_table select{
                    max-width: 200px;
                }
            </style>
            <table class="report_box_table">
                <tr>
                    <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle','','search_select_drop','',' onchange="dropDownBrandChange('."'cat_change'".')"');?></td>
                    <td><select id="c_cate" style="margin:0 3px;" onchange="dropDownCategoryChange()" class="width100 search_select_drop"><option value="">Select</option></select></td>
                    <td><select id="c_i_code" class="width200 search_select_drop"><option value="">Select</option></select></td></tr>
            </table>
            <?php
                break;
            case 'slow_moving':
                echo '<b>Qnty <=: </b><input type="text" id="mov" value="1" style="width:50px">';
                break;
            case 'fast_moving':
                echo '<b>Qnty >=: </b><input type="text" id="mov" value="1" style="width:50px">';
                break;
        }

    }
    else{
        $ccID=$_GET['pur_customer_group_option'];
        if($bID!=0){
            $customers=$db->selectAll($general->table(22),'where bID='.$bID.' AND ccID='.$ccID.' order by cCompanyName asc');
            if(!empty($customers)){
                ?>
                <option value="cc_<?php echo $ccID;?>">All</option>
                <?php
                foreach($customers as $s){ ?><option value="<?=$s['cID']?>"><?=$s['cCompanyName']?></option><?php }
            }else{echo '<option value="">Empty list</option>';}
        }else{echo '<option value="">Empty branch</option>';}
    }
?>