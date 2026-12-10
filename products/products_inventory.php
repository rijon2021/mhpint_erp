<?php
    $pbStatus = $db->modulePermission($rModule['cmId'],'bID');
    $nLink = array();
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
                $searchOrder=' order by  pcOrder, p.pName asc';
            }
        }else{$searchOrder=' order by  pcOrder, p.pName asc';}
    }
    else{
        $searchOrder=' order by pcOrder, p.pName asc';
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
        if(isset($_GET['ziro'])){
            $nLink['ziro']=1;
            $ziro=0;
        }else{
            $ziro=1;
            $nLink['ziro']=0;
        }
    }else{
        if(isset($_GET['ziro'])){
            if($_GET['ziro']==1){
                $ziro=0;
                $nLink['ziro']=1;
            }else{
                $ziro=1;
                $nLink['ziro']=0;
            }
        }else{
            $ziro=0;
            $nLink['ziro']=1;
        }
    }
    $nextLink = '';
    if(!empty($nLink)){foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}}
    $sq[]='p.IsActive=1';
    if(!empty($sq)){$sQuery = ' where '. implode(' and ',$sq);}
    else{$sQuery='';}

    //    $query="select p.pID, p.brTitle,p.pcTitle,p.pPartNo,p.pName,p.cuTitle,";
    $query="select br.brTitle,pc.pcTitle,p.pPartNo,p.pName,cu.cuTitle,";
    $bq=array();foreach($pbStatus as $b){$bq[]="MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end) '".$b."'";}
    $query.=implode(',',$bq);
    $query.="
    from stock s
    left join ".$general->table(8)." p on(s.pID=p.pID)
    left join ".$general->table(3)." br on(br.brID=p.brID)
    left join ".$general->table(7)." pc on(pc.pcID=p.pcID)
    left join ".$general->table(11)." cu on(cu.cuID=p.cuID)
    ".$sQuery.'
    group by p.pID';
    if($ziro==0){
        $query.=' having (';
        $bq=array();foreach($pbStatus as $b){$bq[]="ifnull(MAX(CASE WHEN s.bID = ".$b." THEN s.currentQuantity end),0)";}
        $query.=implode(' !=0 or ',$bq).')';
    }
    $query.=$searchOrder;
    if(!isset($_GET['all'])){
        $rowPP = 200;
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
        $products   = $db->fetchQuery($query.$pageination['limit']);
        $total      = $pageination['start'];
    }
    else{
        $products   = $db->fetchQuery($query);
        $total=1;
    }
    $general->arrayContentShow($products);
    $tUrl       = $pUrl.$nextLink;
    $link       = $tUrl.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
    $general->tableScrolScript();

    $addBtn='<a href="'.$tUrl.'&all=yes'.'">Show All</a>';
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data,$addBtn);
?>
<?php show_msg();?>
<div class="col-lg-12 special_input">
<form action="" method="GET">


    <table class="table" style="width:820px;">
        <tr height="30">
        <td colspan="3">
            &nbsp; <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
            <label><input type="checkbox" name="ziro" value="1"
                <?php if(isset($_GET['s'])){if(isset($_GET['ziro'])){echo 'checked="checked"';}}
                    else{
                        if(isset($_GET['ziro'])){
                            if($_GET['ziro']==1){
                                echo 'checked="checked"';
                            }
                        }else{
                            echo 'checked="checked"'; 
                        }    
                }?>
                > 0 Skip</label>  &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
        </td>
        <tr>
        <tr>
            <td>&nbsp;</td>
            <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['c_brand'],'col-sm-12 select_box_pro_list search_select_drop','',' onchange="product_brand_cat_change()"','All Brand');?></td>
            <td><?php $db->dropdownInput(7,'c_cate','pcID','pcTitle',@$_GET['c_cate'],'select_box_pro_list search_select_drop','','','All Category');?></td>
            <td><input type="text" name="pc_pr" value="<?=@$_GET['pc_pr']?>" placeholder="Part No" style="width:200px;"></td>
            <td><input type="text" name="pc_name" value="<?=@$_GET['pc_name']?>" placeholder="Item Name"  style="width:250px;"></td>

            <td><input type="submit" name="s" class="btn btn-success pull-right " value="Search"></td>

        </tr>
    </table>
</form>

<?php
    //$branchs= $db->selectAll($general->table(39),'where IsActive=1 and bID in('.implode(',',$pbStatus).')','bID,bName');
    $query='
    SELECT 
    bID,bName,bOrder
    FROM
    '.$general->table(39).'
    where IsActive=1 and bID in('.implode(',',$pbStatus).')
    ORDER by  bOrder
    ';
    $branchs=$db->fetchQuery($query);
    $db->transactionStart();
    $maxID=$db->maxID($general->table(58),'jdID');
    $maxID++;
    $jsArray=array(
        'status'=>1,
        'fromdb'=>$maxID,
        'message'=>'',
        'pdfPageType'=>'a4',
        'fixedHeader'=>'',
        'divClass'=>'report_table',
        'upMainJson'=>'Yes',
        'htmlSetId'=>'product_inventory',
        'tableClass'=>'only_show table_fixed_header',
        'pdfName'=>'Product Inventory'
    );

    //    $jsArray['tmeta'][0]=array('title'=>'Product Inventory');
    //    $jsArray['tmeta'][0]['info']['t']=array('Date');
    //    $jsArray['tmeta'][0]['info']['v']=array($general->make_date(TIME,'time'));
    $col=1;
    $jsArray['thead'][0][$col++][]=array('t'=>'SL'          ,'pw'=>9);
    $jsArray['thead'][0][$col++][]=array('t'=>'Brand'       ,'pw'=>20,'hrf'=>$general->sorting($sby,$ord,'sb_br',$tUrl));
    $jsArray['thead'][0][$col++][]=array('t'=>'Category'    ,'pw'=>30,'hrf'=>$general->sorting($sby,$ord,'sb_ct',$tUrl));
    $jsArray['thead'][0][$col++][]=array('t'=>'Pack Size'     ,'pw'=>20);
    $jsArray['thead'][0][$col++][]=array('t'=>'Item'        ,'pw'=>'auto','hrf'=>$general->sorting($sby,$ord,'sb_pn',$tUrl));
    foreach($branchs as $b){
        $jsArray['thead'][0][$col++][]=array('t'=>$b['bName']   ,'pw'=>8,'hrf'=>$general->sorting($sby,$ord,'sb_b&br='.$b['bID'],$tUrl),'class'=>'amount_td');
    }
    $jsArray['thead'][0][$col++][]=array('t'=>'Total'        ,'pw'=>'20','hrf'=>$general->sorting($sby,$ord,'sb_pn',$tUrl),'class'=>'amount_td');

    $j=0;
    foreach($products as $p){
        $col=1;
        $jsArray['tbody'][$j][$col++][]=array('t'=>$total++);
        $jsArray['tbody'][$j][$col++][]=array('t'=>$p['brTitle']);
        $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pcTitle']);
        $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pPartNo']);
        $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pName']);
        $totalcPq=0;
        foreach($branchs as $b){
            $cPq=intval($p[$b['bID']]);
            $totalcPq=$cPq+$totalcPq;
            if($cPq<0){
                $jsArray['tbody'][$j][$col++][]=array('t'=>"$cPq",'class'=>'invz');
            }
            else{
                $jsArray['tbody'][$j][$col++][]=array('t'=>"$cPq");
            }
        }
        if($totalcPq<0){
            $jsArray['tbody'][$j][$col++][]=array('t'=>$totalcPq,'class'=>'invz_bold');
        }else{$jsArray['tbody'][$j][$col++][]=array('t'=>$totalcPq);}

        $j++;
    }
    $prData=json_encode($jsArray);
    $jsonId=$db->insert($general->table(58),array('jdData'=>$prData,'jdCreateTime'=>TIME));
    mysqli_query($GLOBALS['connection'], 'COMMIT');
?>
<script type="text/javascript">var productData=
    <?php echo $prData.';';?>
    $(document).ready(function(){jsonToTable(productData);});
</script>
<div id="product_inventory"></div>
<?php
    if(!isset($_GET['all'])){
    ?>
    <div class="pagined_footer">
        <ul class="pagination"><?php $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn'); ?></ul>
    </div>
    <?php
    }
?>