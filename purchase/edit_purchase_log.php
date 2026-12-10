<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(104,'bID');
    $query='';
    $q[]=(!empty($pbStatus))?'pur.bID in('.implode(',',$pbStatus).')':'pur.bID=0';
    $nextLink = '';
    if(isset($_GET['s'])){
        $start  = strtotime($_GET['st']);
        $en     = strtotime($_GET['et']);
        if(empty($start)){$start =TODAY_TIME;}
        if(empty($en)){$en=TOMORROW_TIME;}
        $en=$general->makeTimestampToDate($en);
        
        $bID    = intval($_GET['pur_branch']);


        $p_inv_id=(isset($_GET['p_inv_id']))?$_GET['p_inv_id']:'';
        if(!empty($_GET['p_inv_id'])){
            $q[]="pur.invoiceNumber='".$p_inv_id."'";
        }
        else{
            if($_GET['search_date']='d'){
            $q[]='pur.modifiedOn between '.$start.' and '.$en;
            }else{
            $q[]='pur.billingDate between '.$start.' and '.$en;
            }
            if($bID!=0){$q[]='pur.bID='.$bID;}
        }

        if(isset($_GET['s'])){
            $searchArray = array(
                'da'      =>'brID'
            );
            foreach($searchArray as $k=>$v){
                $qq=$general->searchQueryCreate($k,$v);
                if(!empty($qq['q'])){
                    $nLink[$qq['u'][0]]=$qq['u'][1];
                    $nLink['s']='s';
                }
            }
        }
        if(!empty($nLink)){
            foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}
        }

    }
    else{
        $q[]='pur.modifiedOn between '.TODAY_TIME.' and '.TOMORROW_TIME;
    }
    if(isset($_GET['sby'])){
        $sby = $_GET['sby'];
        $ord = @$_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_in'){$searchOrder = ' order by pur.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_cm'){$searchOrder = ' order by sup.supCompanyName '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by pur.orderDate '.$orderBy;}
        elseif($sby=='sb_ba'){$searchOrder = ' order by pur.grandTotal '.$orderBy;}
        elseif($sby=='sb_ds'){$searchOrder = ' order by pur.discount '.$orderBy;}
        elseif($sby=='sb_ns'){$searchOrder = ' order by pur.payableAmount '.$orderBy;}
        elseif($sby=='sb_ed'){$searchOrder = ' order by pur.modifiedOn '.$orderBy;}
        else{$searchOrder= ' order by pur.modifiedOn asc';}
    }
    else{
        $searchOrder=' order by pur.modifiedOn asc';
        $sby='';
        $ord='';
    }
    $q[]='pur.purID in(select purd.purID from '.$general->table(16).' purd group by purd.purID,purd.pID having count(purd.pID)>1)';
    $query='
    select pur.purID,pur.invoiceNumber,sup.lCode,sup.supCompanyName,pur.orderDate,pur.modifiedOn,pur.grandTotal,pur.discount,pur.payableAmount,
    u.uFullName,du.uFullName as modifiedByName
    from '.$general->table(15).' pur
    left join '.$general->table(6).' sup on(sup.supID=pur.supID)
    left join '.$general->table(17).' u on(u.uID=pur.createdBy)
    left join '.$general->table(17).' du on(du.uID=pur.modifiedBy)
    where '.implode(' and ',$q).' '.$searchOrder;
    $rowPP = 200;
    if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
    $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
    $swllData = $db->fetchQuery($query.' '.$pageination['limit']);
    $tUrl       = $pUrl.$nextLink;
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<div class="col-sm-12">
    <div class="col-sm-12">
        <form action="">
            <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
            <table>
                <tr>
                    <td>
                        <select class="search_select_drop" name="search_date">
                            <option value="e">Edit Date</option>
                            <option value="b">Invoice Date</option>
                        </select>
                    </td>
                    <td> From &nbsp; </td><td><input type="text" name="st" value="<?=(isset($_GET['st']))?$_GET['st']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                    <td>&nbsp;  To &nbsp; </td><td><input type="text" name="et" value="<?=(isset($_GET['et']))?$_GET['et']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                    <td class="al_right">Branch : &nbsp; </td>
                    <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['pur_branch']))?$_GET['pur_branch']:USER_BID,'width100 search_select_drop','','','All Branch');?></td>

                    <td>&nbsp;  <input type="text" name="p_inv_id" value="<?=@$_GET['p_inv_id']?>" value="" placeholder="Invoice ID"></td>
                    <td> &nbsp; <input type="submit" name="s" class="btn btn-success" value="Search"></td>
                </tr>
            </table>
        </form>
        <?php
            if(!empty($swllData)){
                //                $general->tableScrolScript();
            ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_in',$tUrl)?>">INVOICE NO</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_cm',$tUrl)?>">COMPANY</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_dt',$tUrl)?>">INVOICE DATE</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ba',$tUrl)?>">BILL AMOUNT</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ds',$tUrl)?>">DISCOUNT</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ns',$tUrl)?>">NET PURCHASE</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_cb',$tUrl)?>">CREATED BY</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_ed',$tUrl)?>">Edit BY</a></th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i=1;
                            foreach($swllData as $pur){
                            ?>
                            <tr id="sale_return_tr<?=$pur['purID']?>" class="sale_return_tr">
                                <td><?=$i++?></td>
                                <td><?=$pur['invoiceNumber']?></td>
                                <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$pur['lCode']?>"><?=$pur['supCompanyName']?></a></td>
                                <td><?=date('d/m/Y',$pur['orderDate'])?></td>
                                <td class="amount_td"><?=$pur['grandTotal']?></td>
                                <td class="amount_td"><?=$pur['discount']?></td>
                                <td class="amount_td"><?=$pur['payableAmount']?></td>
                                <td><?=$pur['uFullName']?></td>
                                <td><?=$pur['modifiedByName']?></td>
                                <td><a href="javascript:void();" onclick="editPurchaseDetails('<?=$pur['purID']?>');">Details</a></td>
                            </tr>
                            <tr id="s_r_d_tr_<?=$pur['purID']?>" class="s_r_d_tr small_image" style="display: none;">
                                <td id="s_r_d_<?=$pur['purID']?>" class="s_r_d" colspan="11" style="background-color: #D8EDF9;"></td>
                            </tr>
                            <?php
                            }
                        ?>
                    </tbody>
                </table>
            <div class="pagined_footer">
                <ul class="pagination">
                    <?php $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$tUrl.'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=','btn'); ?>
                </ul>
            </div>
            <?php
            }else{echo m(222);}
        ?>
    </div>
</div>
<?php
?>
