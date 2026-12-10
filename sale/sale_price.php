<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    if(isset($_GET['sby'])){
        $sby = $_GET['sby'];
        $ord = @$_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_br'){$searchOrder = ' order by brand '.$orderBy;}
        elseif($sby=='sb_cat'){$searchOrder = ' order by PcTitle '.$orderBy;}
        elseif($sby=='sb_in'){$searchOrder = ' order by pName '.$orderBy;}
        elseif($sby=='sb_mn'){$searchOrder = ' order by manufacturer '.$orderBy;}
        elseif($sby=='sb_pr'){$searchOrder = ' order by pPartNo '.$orderBy;}
        elseif($sby=='sb_pc'){$searchOrder = ' order by prdCode '.$orderBy;}
        else{$searchOrder=' order by pcOrder,pName asc';}
    }
    else{
        $searchOrder=' order by pcOrder,pName asc';
        $sby='';
        $ord='';
    }
    if(isset($_GET['s'])){
        $searchArray = array(
            'c_brand'   =>'brID',
            'c_cate'    =>'pcID',
            'pc_name'   =>'pName',
            'pc_code'   =>'prdCode',
            'pc_part'   =>'pPartNo'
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
    $sQuery = '';
    if(!empty($query)){
        $sQuery = 'where '. implode(' and ',$query);
    }
    $rowPP = 50;
    $sQuery.=$searchOrder;
    if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
    $pageination= $general->pagination_init($general->table(101),$rowPP,$cp,$sQuery);
    $products   = $db->selectAll($general->table(101),$sQuery.$pageination['limit']);
    $general->arrayContentShow($products);
    $tUrl       = $pUrl.$nextLink;
    $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
    $total = $pageination['start'];         
?>
<?php show_msg();?>
<div id="message_show_box"></div>
<div class="col-lg-12">
    <form action="" method="GET">
        <table><tr>
                <td>
                    <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                </td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['c_brand'],'col-sm-12 select_box_pro_list search_select_drop','',' onchange="product_brand_cat_change()"');?></td>
                <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',@$_GET['c_cate'],'select_box_pro_list search_select_drop');?></td>
                <td><input type="text" name="pc_part" value="<?=@$_GET['pc_part']?>" placeholder="Part ID" class="col-sm-10"></td>
                <td><input type="text" name="pc_code" value="<?=@$_GET['pc_code']?>" placeholder="Product Code" class="col-sm-10"></td>
                <td><input type="text" name="pc_name" value="<?=@$_GET['pc_name']?>" placeholder="Product Name" class="col-sm-10"></td>
                <td><input type="submit" name="s" class="btn btn-success" value="Search"></td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </form>
    <form action="<?=URL?>" method="GET">
        <table class="table table-striped table-bordered table-hover only_show">
            <thead>
                <tr>
                <th>#</th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Brand</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_cat',$tUrl)?>">Category</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_in',$tUrl)?>">Item Name</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_pr',$tUrl)?>">Part</a></th>
                    <th><a href="<?=$general->sorting($sby,$ord,'sb_pc',$tUrl)?>">Product Code</a></th>
                    <th>Unit Cost</th>
                    <?php
                        $prCat=$db->selectAll($general->table(41),'','');
                        foreach($prCat as $pr){
                        ?>
                        <th><?=$pr['prcTitle']?></th>
                        <?php
                        }
                    ?>
                    <th>Set price</th>
                </tr>
            </thead>
            <?php
                foreach($products as $p){
                ?>
                <tr id="pr_<?=$p['pID']?>" class="set_sell_price">
                <td><?=$total++?></td>
                    <td><?=$p['brTitle']?></td>
                    <td><?=$p['pcTitle']?></td>
                    <td><?=$p['pName']?></td>  
                    <td><?=$p['pPartNo']?></td>  
                    <td><?=$p['prdCode']?></td> 
                    <td class="amount_td"><?=number_format($p['pUnitCost'],2)?></td>
                    <?php
                        $cp=$erp->productAllSalePrice($p['pID'],$prCat);
                        foreach($prCat as $pr){
                        ?>
                        <td class="amount_td" id="prc_<?=$p['pID']?>_<?=$pr['prcID']?>"><?=$cp[$pr['prcID']]?></td>
                        <?php
                        }
                    ?>
                    <td><a class="btn btn-info" onclick="set_sale_price_from('pr_<?=$p['pID']?>');">Change Price</a></td>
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
</div>
<script type="text/javascript">
    function sell_price_set(priceName){
        clear_message('');
        var tID='';
        var tVal='';
        var tString='';
        $('#sell_p_set').val('wait...');
        $('.pr_price').each(function(){
            //            tID=this.id;
            tVal=$(this).val();
            tString+='&'+this.id+'='+tVal;
        });
        //        alert(tString);
        jx.load('ajax/operation.php?set_sell_price='+priceName+tString,function(data){
            //            alert(data);
            var cString = data.split('|');
            if(cString[0]=='s'){
                var priceses=cString[1].split('-*-');

                jQuery.each( priceses, function( i, prc ) {
                    var prhtml=prc.split('****');
                    //                    alert(prc);
                    $("#prc_"+priceName+'_'+prhtml[0]).html(prhtml[1]);
                });
                creat_message_forhtml('',cString[2],'d');
                remove_popup();
                $('#pr_'+priceName+' .pr_sell_price').html(cString[2]);
            }
            else{creat_message_forhtml('',cString[0],'d');}

            $('#sell_p_set').val('Update');
        });
    }
</script>
<div id="sell_price_popup" class="login-popup" style="width: 40%;">
    <a href="javascript:void()" class="close" onclick="remove_popup()">Close</a>
    <h2 class="sub-header">Set Price</h2>
    <div id="price_edit" class="small_image"></div>
</div>
