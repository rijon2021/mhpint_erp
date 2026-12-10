<?php
    $pbStatus = $db->modulePermission(100,'bID');
    if(!empty($pbStatus)){
        $nLink=$sq= array();
        $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_br'){$searchOrder = ' order by p.PcTitle '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by p.PcTitle '.$orderBy;}
            elseif($sby=='sb_pn'){$searchOrder = ' order by p.pName '.$orderBy;}
            elseif($sby=='sb_b'){
                $br=intval($_GET['br']);
                if(in_array($br,$pbStatus)){
                    $sby.='&br='.intval(@$_GET['br']);
                    $searchOrder = " order by MAX(CASE WHEN s.bID = ".$br." THEN s.currentQuantity end) ".$orderBy;   
                }
                else{
                    SetMessage(63,'Branch order request.');
                    $searchOrder='';
                }
            }else{$searchOrder='';}
        }
        else{
            $searchOrder='';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){

            $sq=array();
            $pID = intval($_GET['q_i_code']);
            if($pID!=0){
                $sq[]='p.pID='.$pID;
                $nLink['c_i_code']=$pID;
            }
            else{
                $pID=intval($_GET['c_i_code']);
                if($pID!=0){
                    $sq[]='p.pID='.$pID;
                    $nLink['c_i_code']=$pID;
                }
                $pcID=intval($_GET['c_cate']);
                if($pcID!=0){
                    $sq[]='p.pcID='.$pcID;
                    $nLink['c_cate']=$pcID;
                }
                $brID=intval($_GET['c_brand']);
                if($brID!=0){
                    $sq[]='p.brID='.$brID;
                    $nLink['c_brand']=$brID;
                }
            }


        }
        if(isset($_GET['branch'])){
            $bID=intval($_GET['branch']);
            if($bID!=USER_BID){if(!in_array($bID,$pbStatus)){SetMessage(63,'Branch');$error=__LINE__;}}
        }
        else{
            if(USER_BID!=''){$bID=USER_BID;}else{$bID=min($pbStatus);}
        }
        if(!isset($error)){
            $sq[]="s.bID=".$bID;
            $nextLink = '';
            if(!empty($nLink)){foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}}
            if(!empty($sq)){$sQuery = ' where '. implode(' and ',$sq);}
            else{$sQuery='';}
            $priceCat= $db->selectAll($general->table(41),'where IsActive=1','prcID,prcTitle');
            $pc=array();
            foreach($priceCat as $ct){$pc[]=$ct['prcID'];}
            $query="select p.brTitle,p.pcTitle,p.pPartNo,p.pName,p.cuTitle,s.currentQuantity,";
            $bq=array();foreach($pc as $b){$bq[]="MAX(CASE WHEN pr.prcID = ".$b." AND s.pID=p.pID THEN pr.salePrice end) '".$b."'";}
            $query.=implode(',',$bq);
            $query.="
            from ".$general->table(13)." s 
            left join ".$general->table(101)." p on(p.pID=s.pID)
            left join ".$general->table(23)." pr on(pr.pID=s.pID)
            ".$sQuery."
            group by p.pID ".$searchOrder;
            $rowPP = 100;
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
            $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
            $products   = $db->fetchQuery($query.$pageination['limit']);
            $general->arrayContentShow($products);
            $total      = $pageination['start'];
            $tUrl       = $pUrl.$nextLink;
            $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
            $bName      = $erp->brandNameByID($bID);
        ?>
        <?php show_msg();?>
        <div class="col-lg-12 special_input">
        <form action="" method="GET">
            <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
            <input type="hidden" name="s" value="">
            <table>
                <tr>
                    <td><?php $erp->dropdownBranch('branch',$pbStatus,$bID,'purchase_select_box search_select_drop','','','n');?></td>

                    <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['c_brand'],'search_select_drop select_box_pro_list','',' onchange="dropDownBrandChange('."'cat_change','All Category|All ".PRODUCT_NAME."'".')"');?></td>

                    <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',@$_GET['c_cate'],'search_select_drop select_box_pro_list','',' onchange="dropDownCategoryChange('."'load','All ".PRODUCT_NAME."','','','All ".PRODUCT_NAME."'".')"');?></td>

                    <td><select id="c_i_code" name="c_i_code" class="purchase_select_box search_select_drop"><option value="">Select product</option></select></td>
                    <td><input type="submit" name="sd" class="btn btn-success pull-right " value="Search"></td>
                    <td style="width: 25px">&nbsp;</td>
                    <td style="width: 250px;">
                        <select name="q_i_code" class="search_select_drop col-lg-12" onchange="this.form.submit()">
                            <option value="">All Product</option>
                            <?php
                                $prds=$db->selectAll($general->table(8),'where IsActive=1','pID,pName');
                                foreach($prds as $p){ ?><option value="<?=$p['pID']?>"><?=$p['pName']?></option><?php } ?>
                        </select>
                        <?php

                        ?>
                    </td>
                </tr>
            </table>
        </form>
        <table class="table table-striped table-bordered table-hover only_show">
            <tr>
                <th style="width: 3%;">SL</th>
                <th style="width: 8%;"><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Brand</a></th>
                <th style="width: 16%;"><a href="<?=$general->sorting($sby,$ord,'sb_ct',$tUrl)?>">Category</a></th>
                <th style="width: 9%;">Part No</th>
                <th><a href="<?=$general->sorting($sby,$ord,'sb_pn',$tUrl)?>">Item</a></th>
                <th><?=$bName?> Stock Status</th>
                <?php foreach($priceCat as $b){ ?><th style="width: 40px;"><a href="<?=$general->sorting($sby,$ord,'sb_b&br='.$b['prcID'],$tUrl)?>"><?=$b['prcTitle']?></a></th><?php } ?>
            </tr>
            <?php
                foreach($products as $p){
                ?>
                <tr>
                    <td><?=$total++?></td>
                    <td><?=$p['brTitle']?></td>
                    <td><?=$p['pcTitle']?></td>
                    <td><?=$p['pPartNo']?> <?=$p['cuTitle']?> </td>
                    <td><?=$p['pName']?></td>
                    <td><?=$p['currentQuantity']?></td>
                    <?php foreach($priceCat as $b){ ?><td><?=intval($p[$b['prcID']])?></td><?php } ?>
                </tr>
                <?php
                }
            ?>
        </table>
        <div class="pagined_footer">
            <ul class="pagination"><?php $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn'); ?></ul>
        </div>
        <?php
        if(isset($_GET['s'])){
                if( intval($_GET['q_i_code'])==0){
            ?>
            <script type="text/javascript">
                $(document).ready(function(){
                    dropDownBrandChange('cat_change','All Category|All <?=PRODUCT_NAME?>','<?=@$_GET['c_brand']?>','<?=@$_GET['c_cate']?>','<?=@$_GET['c_i_code']?>');
                });
            </script>
            <?php
            }}
        }else{show_msg();}
    }else{echo m(222);}
?>