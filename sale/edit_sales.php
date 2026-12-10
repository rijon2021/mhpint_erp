<?php
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    $pbStatus=$db->modulePermission(102,'bID');
    $query='';
    $q[]=(!empty($pbStatus))?'s.bID in('.implode(',',$pbStatus).')':'s.bID=0';
    $nextLink = '';
    if(isset($_GET['s'])){
        $start  = strtotime($_GET['st']);
        $en     = strtotime($_GET['et']);
        $en     = date('d-m-Y', $en);
        $en     = strtotime($en);
        $en     = $general->make_future_timestamp(1,$en);
        if(empty($start)){$start =TODAY_TIME;}
        if(empty($en)){$en=TOMORROW_TIME;}
        
        $bID    = intval($_GET['sale_branch']);


        $p_inv_id=(isset($_GET['p_inv_id']))?$_GET['p_inv_id']:'';
        if(!empty($_GET['p_inv_id'])){
            $q[]="s.invoiceNumber='".$p_inv_id."'";
        }
        else{
            if($_GET['search_date']=='b'){
            $q[]='s.modifiedOn between '.$start.' and '.$en;
            }else{
            $q[]='s.billingDate between '.$start.' and '.$en;
            }
            if($bID!=0){$q[]='s.bID='.$bID;}
        }

        if(isset($_GET['s'])){
            $searchArray = array(
                'sd'      =>'brID'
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
        $q[]='s.modifiedOn between '.TODAY_TIME.' and '.TOMORROW_TIME;
    }
    if(isset($_GET['sby'])){
        $sby = $_GET['sby'];
        $ord = @$_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_cm'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_dt'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        elseif($sby=='sb_ba'){$searchOrder = ' order by s.total '.$orderBy;}
        elseif($sby=='sb_ds'){$searchOrder = ' order by s.discount '.$orderBy;}
        elseif($sby=='sb_vt'){$searchOrder = ' order by vatTax '.$orderBy;}
        elseif($sby=='sb_ns'){$searchOrder = ' order by s.netAmount '.$orderBy;}
        elseif($sby=='sb_ed'){$searchOrder = ' order by s.modifiedOn '.$orderBy;}
        else{$searchOrder= ' order by s.modifiedOn asc';}
    }
    else{
        $searchOrder=' order by s.modifiedOn asc';
        $sby='';
        $ord='';
    }
    $q[]='s.sID in(select sd.sID from sale_details sd group by sd.sID,sd.pID having count(sd.pID)>1)';
    $query='
    select s.sID,s.invoiceNumber,c.lCode,c.cCompanyName,s.billingDate,s.modifiedOn,s.total,s.discount,s.netAmount,
    (s.VAT+s.TAX) as vatTax,
    u.uFullName,du.uFullName as modifiedByName
    from '.$general->table(30).' s
    left join '.$general->table(22).' c on(c.cID=s.cID)
    left join '.$general->table(17).' u on(u.uID=s.createdBy)
    left join '.$general->table(17).' du on(du.uID=s.modifiedBy)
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
                            <option value="e" <?=$general->selected("e",@$_GET["search_date"])?>>Edit Date</option>
                            <option value="b" <?=$general->selected("b",@$_GET["search_date"])?>>Invoice Date</option>
                        </select>
                    </td>
                    <td> From &nbsp; </td><td><input type="text" name="st" value="<?=(isset($_GET['st']))?$_GET['st']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                    <td>&nbsp;  To &nbsp; </td><td><input type="text" name="et" value="<?=(isset($_GET['et']))?$_GET['et']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                    <td class="al_right">Branch : &nbsp; </td>
                    <td><?php $erp->dropdownBranch('sale_branch',$pbStatus,(isset($_GET['sale_branch']))?$_GET['sale_branch']:USER_BID,'width100 search_select_drop','','','All Branch');?></td>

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
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_in',$tUrl)?>">Invoice No</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_cm',$tUrl)?>">Company</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_dt',$tUrl)?>">Invoice Date</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ba',$tUrl)?>">Bill Amount</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ds',$tUrl)?>">Discount</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_vt',$tUrl)?>">Vat & Tax</a></th>
                            <th class="amount_td"><a href="<?=$general->sorting($sby,$ord,'sb_ns',$tUrl)?>">Net Sale</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_cb',$tUrl)?>">Created By</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_ed',$tUrl)?>">Edit By</a></th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $i=1;
                            foreach($swllData as $s){
                            ?>
                            <tr id="sale_return_tr<?=$s['sID']?>" class="sale_return_tr">
                                <td><?=$i++?></td>
                                <td><?=$s['invoiceNumber']?></td>
                                <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$s['lCode']?>"><?=$s['cCompanyName']?></a></td>
                                <td><?=date('d/m/Y',$s['billingDate'])?></td>
                                <td class="amount_td"><?=$s['total']?></td>
                                <td class="amount_td"><?=$s['discount']?></td>
                                <td class="amount_td"><?=$s['vatTax']?></td>
                                <td class="amount_td"><?=$s['netAmount']?></td>
                                <td><?=$s['uFullName']?></td>
                                <td><?=$s['modifiedByName']?></td>
                                <td><a href="javascript:void();" onclick="editSaleDetails('<?=$s['sID']?>');">Details</a></td>
                            </tr>
                            <tr id="s_r_d_tr_<?=$s['sID']?>" class="s_r_d_tr small_image" style="display: none;">
                                <td id="s_r_d_<?=$s['sID']?>" class="s_r_d" colspan="11" style="background-color: #D8EDF9;"></td>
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
