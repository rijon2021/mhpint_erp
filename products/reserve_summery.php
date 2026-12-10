<?php
    $pbStatus = $db->modulePermission($rModule['cmId'],'bID');
    $nLink = array();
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
        $searchArray = array(
            'c_brand'  =>'p.brID',
            'c_cate'    =>'p.pcID',
            'pc_pr'     =>'p.pPartNo',
            'pc_name'   =>'p.pName',
        );
        $sq=array();
        foreach($searchArray as $k=>$v){
            $q=$general->searchQueryCreate($k,$v);
            if(!empty($q['q'])){
                $sq[]=$q['q'];
                $nLink[$q['u'][0]]=$q['u'][1];
                $nLink['s']='s';
            }
        }
/*        if(isset($_GET['ziro'])){
            $ziro=0;
        }else{
            $ziro=1;
        }*/
    }/*else{$ziro=0;}*/
    $nextLink = '';
    if(!empty($nLink)){foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}}
    if(!empty($sq)){$sQuery = ' where '. implode(' and ',$sq);}
    else{$sQuery='';}

    $query="select p.brTitle,p.pcTitle,p.pPartNo,p.pName,p.cuTitle,";
    $bq=array();foreach($pbStatus as $b){$bq[]="MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end)'".$b."'";}
    $query.=implode(',',$bq);
    $query.="
    from ".$general->table(51)." s
    left join ".$general->table(101)." p on(s.pID=p.pID)".$sQuery.' group by p.pID';
/*    if($ziro==0){
        $query.=' having (';
        $bq=array();foreach($pbStatus as $b){$bq[]="MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end)";}
        $query.=implode('+',$bq).')>0';
    }*/
    $query.=$searchOrder;

    $rowPP = 100;
    if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
    $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
    $products   = $db->fetchQuery($query.$pageination['limit']);
    $general->arrayContentShow($products);
    $total      = $pageination['start'];
    $tUrl       = $pUrl.$nextLink;
    $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
?>
<?php show_msg();?>
<div class="col-lg-12 special_input">
<form action="" method="GET">
    <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
    <!--<label><input type="checkbox" name="ziro" value="1" <?=(isset($_GET['ziro']))?'checked="checked"':((isset($_GET['s']))?'':'checked="checked"')?>> Skip 0</label>-->
    <table class="table table-striped table-bordered table-hover only_show">
        <?php
            $branchs= $db->selectAll($general->table(39),'where IsActive=1 and bID in('.implode(',',$pbStatus).')','bID,bName');
        ?>
        <tr>
            <th style="width: 3%;">SL</th>
            <th style="width: 8%;"><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Brand</a></th>
            <th style="width: 16%;"><a href="<?=$general->sorting($sby,$ord,'sb_ct',$tUrl)?>">Category</a></th>
            <th style="width: 9%;">Part No</th>
            <th><a href="<?=$general->sorting($sby,$ord,'sb_pn',$tUrl)?>">Item</a></th>
            <?php foreach($branchs as $b){ ?><th style="width: 40px;"><a href="<?=$general->sorting($sby,$ord,'sb_b&br='.$b['bID'],$tUrl)?>"><?=$b['bName']?></a></th><?php } ?>
        </tr>
        <tr>
            <td>&nbsp;</td>
            <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['c_brand'],'col-sm-12 select_box_pro_list search_select_drop','',' onchange="product_brand_cat_change()"');?></td>
            <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',@$_GET['c_cate'],'select_box_pro_list search_select_drop');?></td>
            <td><input type="text" name="pc_pr" value="<?=@$_GET['pc_pr']?>" class="col-sm-10"></td>
            <td><input type="text" name="pc_name" value="<?=@$_GET['pc_name']?>" class="col-sm-10"></td>
            <td colspan="<?=count($branchs)?>"><input type="submit" name="s" class="btn btn-success pull-right " value="Search"></td>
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
                <?php foreach($branchs as $b){ ?><td><?=intval($p[$b['bID']])?></td><?php } ?>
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
    $general->onclickChangeJavaScript(8,'pID');
?>