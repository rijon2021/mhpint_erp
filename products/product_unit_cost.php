<?php
    $eStatus=$db->modulePermission(86,'all');
    if(isset($_GET['edit'])){
        if($eStatus==false){$general->redirect($pUrl,59,'Product Unit Cost');}
        $pID=intval($_GET['edit']);
        $p=$erp->productInfoByID($pID);
        if(empty($p)){$general->redirect($pUrl,63,'Product');}
        $cStock=$db->fetchQuery("select sum(st.currentQuantity) as currentQuantity from stock st where st.pID=".$pID);
        $cStock=intval($cStock[0]['currentQuantity']);
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void();'=>$p['pName'],1=>'Edit');$general->breadcrumb($data);
        if(isset($_POST['edit'])){
            $cost=floatval($_POST['cost']);
            if($cost<0){$error=__LINE__;SetMessage(63,'Unit cost. minimum 0 need');}
            if(!isset($error)){
                $data=array(
                    'pPurchase' =>$cStock,
                    'tPrice'    =>($cStock*$cost),
                    'pUnitCost' =>$cost
                );
                $where=array('pID'=>$pID);
                $update=$db->update($general->table(8),$data,$where);
                if($update){$general->redirect($pUrl,30,'Unit cost');}else{$error=__LINE__;SetMessage(66);}
            }
        }
        show_msg();
    ?>
    <div class="col-lg-12">
        <div class="col-lg-5">
            <form action="" method="POST">
                <table class="table only_show">
                    <tr><td>Brand</td><td><?=$p['brTitle']?></td></tr>
                    <tr><td>Category</td><td><?=$p['pcTitle']?></td></tr>
                    <tr><td>Product Name</td><td><?=$p['pName']?></td></tr>
                    <tr><td>Current Unit Cost</td><td><?=number_format($p['pUnitCost'],2)?></td></tr>
                    <tr><td>Current Stock</td><td><?=$cStock?></td></tr>
                    <tr><td>New Cost</td><td><input type="text" value="<?=round($p['pUnitCost'],2)?>" name="cost" <?=NUMERIC_INPUT?>></td></tr>
                    <tr><td>&nbsp;</td><td><input type="submit" class="btn btn-success" value="Update" onclick="return(confirm('Are you sure to update Unit Cost?'))" name="edit"></td></tr>
                </table>
            </form>
        </div>
    </div>
    <?php
    }
    else{
        $nLink = array();
        $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);

        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_br'){$searchOrder = ' order by brTitle '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by PcTitle '.$orderBy;}
            elseif($sby=='sb_pc'){$searchOrder = ' order by prdCode '.$orderBy;}
            elseif($sby=='sb_pr'){$searchOrder = ' order by pPartNo '.$orderBy;}
            elseif($sby=='sb_pn'){$searchOrder = ' order by pName '.$orderBy;}
            elseif($sby=='sb_up'){$searchOrder = ' order by pUnitCost '.$orderBy;}
            else{$searchOrder=' order by pcOrder,pName asc';}
        }
        else{
            $searchOrder=' order by pcOrder,pName asc';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){
            $searchArray = array(
                'c_brand' =>'brID',
                'c_cate'   =>'pcID',
                'pc_code'  =>'prdCode',
                'pc_part'  =>'pPartNo',
                'pc_name'  =>'pName'
            );
            $query=array();
            foreach($searchArray as $k=>$v){
                $q=$general->searchQueryCreate($k,$v);
                if(!empty($q['q'])){
                    $query[]=$q['q'];
                    $nLink[$q['u'][0]]=$q['u'][1];
                    $nLink['s']='s';
                }
            }
        }
        $nextLink = '';
        if(!empty($nLink)){
            foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}
        }
        if(!empty($query)){$sQuery = ' and '. implode(' and ',$query);}
        else{$sQuery='';}
                $rowPP = 100;
//        $rowPP = 2000;
        $sqlQuery = "where pID > 0 ".$sQuery.' '.$searchOrder;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        $pageination= $general->pagination_init($general->table(101),$rowPP,$cp,$sqlQuery);
        $products   = $db->selectAll($general->table(101),$sqlQuery.$pageination['limit']);
        $general->arrayContentShow($products);
        $total      = $pageination['start'];
        $tUrl       = $pUrl.$nextLink;
        $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
    ?>
    <?php show_msg();?>
    <div class="col-lg-12 special_input">  
    <form action="" method="GET">
        <table class="table table-striped table-bordered only_show">
            <thead>
                <tr>
                    <th style="width: 3%;">SN</th>
                    <th style="width: 8%;"><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Brand</a></th>
                    <th style="width: 16%;"><a href="<?=$general->sorting($sby,$ord,'sb_ct',$tUrl)?>">Category</a></th>
                    <th style="width: 10%;"><a href="<?=$general->sorting($sby,$ord,'sb_pc',$tUrl)?>">Product ID</a></th>
                    <th style="width: 10%;"><a href="<?=$general->sorting($sby,$ord,'sb_pr',$tUrl)?>">Part</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_pn',$tUrl)?>">Item</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_up',$tUrl)?>">U.Price</a></th>
                    <?php if($eStatus==true){ ?><th>&nbsp;</th><?php } ?>
                </tr>
            </thead>
            <tr>
                <td>
                    <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                </td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['pc_brand'],'col-sm-12 select_box_pro_list search_select_drop','',' onchange="product_brand_cat_change()"','All Brand');?></td>
                <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',@$_GET['pc_cat'],'select_box_pro_list search_select_drop','','','All Category');?></td>
                <td><input type="text" name="pc_code" value="<?=@$_GET['pc_code']?>" class="col-sm-10"></td>
                <td><input type="text" name="pc_part" value="<?=@$_GET['pc_part']?>" class="col-sm-10"></td>
                <td><input type="text" name="pc_name" value="<?=@$_GET['pc_name']?>" class="col-sm-9"><input type="submit" name="s" class="btn btn-success" value="Search"></td>
                <?php if($eStatus==true){ ?><td>&nbsp;</td><?php } ?>
                <td></td>

            </tr>
            <?php
                foreach($products as $p){
                ?>
                <tr>
                    <td><?=$total++?></td>
                    <td><?=$p['brTitle']?></td>
                    <td><?=$p['pcTitle']?></td>
                    <td><?=$p['prdCode']?></td>
                    <td><?=$p['pPartNo']?></td>
                    <td><?=$p['pName']?></td>
                    <td class="al_right"><?=number_format($p['pUnitCost'],2)?></td>
                    <?php if($eStatus==true){ ?><td>
                            <a href="<?=$pUrl?>&edit=<?=$p['pID']?>" class="btn btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></a>
                        </td><?php } ?>

                </tr>
                <?php
                }    
            ?>
        </table>
    </form>
    <div class="pagined_footer">
        <ul class="pagination">
            <?php
                $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn');
            ?>
        </ul>
    </div>
    <?php
    }
?>