<?php
    $pbStatus=$db->modulePermission($rModule['cmId'],'bID');
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>
<div id="message_show_box"></div>
<?php show_msg();?>
<div class="col-sm-12">
    <div class="col-sm-12">
        <?php
            $q=array();
            $nextLink = '';
            if(isset($_GET['s'])){
                $start  = strtotime($_GET['st']);
                $en     = strtotime($_GET['et']);
                if(empty($start)){$start =TODAY_TIME;}
                if(empty($en)){$en=TOMORROW_TIME;}
                $bID    = intval($_GET['pur_branch']);
                $p_inv_id=(isset($_GET['p_inv_id']))?$_GET['p_inv_id']:'';
                if(!empty($_GET['p_inv_id'])){
                    $q[]="pur.invoiceNumber='".$p_inv_id."'";
                }
                else{
                    $q[]='pur.orderDate between '.$start.' and '.$en;
                    if($bID!=0){$q[]='pur.bID='.$bID;}
                }

                if(isset($_GET['s'])){
                    $searchArray = array(
                        'p_inv_id'  => 'brID',
                        'st'        => 'pcID',
                        'et'        => 'prdCode',
                        'pur_branch'=> 'pPartNo'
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
                $q[]='pur.orderDate between '.TODAY_TIME.' and '.TOMORROW_TIME;
            }


            if(isset($_GET['sby'])){
                $sby = $_GET['sby'];
                $ord = @$_GET['ord'];
                if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
                switch($sby){
                    case "sb_in":$searchOrder = ' order by pur.invoiceNumber '.$orderBy;break;
                    case "sb_sp":$searchOrder = ' order by sup.supCompanyName '.$orderBy;break;
                    case "sb_bl":$searchOrder = ' order by pur.grandTotal '.$orderBy;break;
                    case "sb_ds":$searchOrder = ' order by pur.discount '.$orderBy;break;
                    case "sb_dt":$searchOrder = ' order by pur.orderDate '.$orderBy;break;
                    default: $searchOrder=' order by pur.invoiceNumber desc';
                }
            }
            else{
                $searchOrder=' order by pur.invoiceNumber desc ';
                $sby='';
                $ord='';
            }
            $q[]='pur.bID in('.implode(',',$pbStatus).')';
            $sq='where '.implode(' and ',$q).$searchOrder;
            $query="
            select 
            pur.purID,pur.invoiceNumber,pur.grandTotal,pur.discount,pur.payableAmount,pur.orderDate,
            sup.supCompanyName,sup.lCode
            from ".$general->table(15)." pur
            left join ".$general->table(6)." sup on(pur.supID=sup.supID)
            ".$sq;
        ?>
        <div class="col-lg-12">
            <form action="">
                <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                <table style="margin-bottom:5px;">
                    <tr>
						<td>&nbsp; From &nbsp;</td><td><input type="text" name="st" value="<?=(isset($_GET['st']))?$_GET['st']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                        <td>&nbsp; To &nbsp;</td><td><input type="text" name="et" value="<?=(isset($_GET['et']))?$_GET['et']:$general->make_date(TODAY_TIME,'d')?>" class="width75 datepicker"></td><td>&nbsp;</td>
                        <td class="al_right">Branch &nbsp;</td>
                        <td><?php $erp->dropdownBranch('pur_branch',$pbStatus,(isset($_GET['pur_branch']))?$_GET['pur_branch']:USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                        
						
						<td>Search By &nbsp;&nbsp;</td>
						<td>
							<select id="pur_by" class="search_select_drop">
								<option value="">All</option>
                                
								<?php
									$allUsers = $erp->allUsers();
									foreach($allUsers as $au){
									?>
									<option value="<?=$au['uID']?>"><?=$au['uFullName']?></option>
									<?php
									}
								?>
							</select>
						</td>
						<td class="al_right">&nbsp;Invoice ID &nbsp;</td>
                        <td><input type="text" name="p_inv_id" value="<?=@$_GET['p_inv_id']?>" value="" placeholder="Invoice ID"></td>
                        <td>&nbsp; <input type="submit" name="s" class="btn btn-success" value="Search"></td>
                    </tr>
                </table>
            </form>
        </div>
        <?php
            $rowPP = 200;
            if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
            $pageination= $general->pagination_init_customQuery($query,$rowPP,$cp);
            $swllData = $db->fetchQuery($query.' '.$pageination['limit']);
            if(!empty($swllData)){
                $tUrl       = $pUrl.$nextLink;
                $general->tableScrolScript();
            ?>
            <div class="col-lg-12 report_table">
                <table class="table sale_return_table table_fixed_header">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <td><a href="<?=$general->sorting($sby,$ord,'sb_in',$tUrl)?>">Invoice No</a></td>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_sp',$tUrl)?>">Supplier</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_bl',$tUrl)?>">Bill Total</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_ds',$tUrl)?>">Discount</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_np',$tUrl)?>">Net Payable</a></th>
                            <th><a href="<?=$general->sorting($sby,$ord,'sb_dt',$tUrl)?>">Purchase Date</a></th>
                            <th>Return</th>
                        </tr>
                    </thead>
                    <tbody id="">
                        <?php
                            $i=$pageination['start'];
                            foreach($swllData as $p){
                            ?>
                            <tr>
                                <td><?=$i++?></td>
                                <td><a target="_blank" href="<?=MODULE_PURCHASE_REPORT.'&p_inv='.$p['invoiceNumber']?>"><?=$p['invoiceNumber']?></a></td>
                                <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$p['lCode']?>"><?=$p['supCompanyName']?></a></td>
                                <td><?=$p['grandTotal']?></td>
                                <td><?=$p['discount']?></td>
                                <td><?=$p['payableAmount']?></td>
                                <td><?=$general->make_date($p['orderDate'])?></td>
                                <td><input type="button" class="btn btn-info" value="Return" onclick="purchase_return_form('<?=$p['purID']?>');"></td>
                            </tr>
                            <tr id="p_r_d_tr_<?=$p['purID']?>" class="p_r_d_tr small_image" style="display: none;">
                                <td id="p_r_d_<?=$p['purID']?>" class="p_r_d" colspan="10" style="background-color: #D8EDF9;"></td>
                            </tr>
                            <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
                <div class="pagined_footer">
                    <ul class="pagination">
                        <?php
                            $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$tUrl.'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=','btn');
                        ?>
                    </ul>
                </div>
            <?php
            }else{echo m(222);}

        ?>

    </div>
</div>
<?php
?>
