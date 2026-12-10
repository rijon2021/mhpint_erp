<?php
    $pbStatus=$db->modulePermission(35,'bID');
    $dStatus=$db->modulePermission(57,'bID');
    $eStatus=$db->modulePermission(54,'bID');
    $payStatus=$db->permission(78,'bID');

    if(empty($pbStatus)){
        echo '<h2>Sorry ! ! You are not authorize to see this report</h2>';
    }
    else{
        $q=array();
        $q[]='s.bID in ('.implode(',',$pbStatus).')';
        $start      = strtotime($_GET['st']);
        $en         = strtotime($_GET['et']);
        $bID        = intval($_GET['sale_branch']);
        $cID=$uID=$ccID=0;
        $sOrder = $_GET['sale_invoice_list'];
        if($sOrder=='cus_sale_one'){

            $cID        = $_GET['filter_sub'];
            $cc=explode('_',$cID);
            if($cc[0]=='cc'){
                $ccID=$cc[1];
                $cID=0;
            }
        }
        elseif($sOrder=='sale_by_one'){
            $uID        =intval($_GET['filter_sub']);
        }


        $p_inv_id=$_GET['p_inv_id'];
        if(empty($start)){$start =TODAY_TIME;}
        if(empty($en)){$en=TOMORROW_TIME;}

        if(!empty($p_inv_id)){
            $q[]="s.invoiceNumber='".$p_inv_id."'";
        }
        else{
            $q[]='s.billingDate between '.$start.' and '.$en;
            if($cID!=0){$q[]='s.cID='.$cID;}
            if($ccID!=0){$q[]='c.ccID='.$ccID;}
            if($uID!=0){$q[]='s.sRepBy='.$uID;}
            if($bID!=0){$q[]='s.bID='.$bID;}
        }
        $sby = $_GET['sby'];
        $ord = $_GET['ord'];
        if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
        if($sby=='sb_in'){$searchOrder = ' order by s.invoiceNumber '.$orderBy;}
        elseif($sby=='sb_cm'){$searchOrder = ' order by c.cCompanyName '.$orderBy;}
        elseif($sby=='sb_pt'){$searchOrder = ' order by s.payTerms '.$orderBy;}
        elseif($sby=='sb_bd'){$searchOrder = ' order by s.billingDate '.$orderBy;}
        elseif($sby=='sb_gr'){$searchOrder = ' order by s.grandTotal '.$orderBy;}
        elseif($sby=='sb_vt'){$searchOrder = ' order by s.vat '.$orderBy;}
        elseif($sby=='sb_tx'){$searchOrder = ' order by s.tax '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by s.netAmount '.$orderBy;}
        elseif($sby=='sb_pd'){$searchOrder = ' order by s.sPay '.$orderBy;}
        elseif($sby=='sb_du'){$searchOrder = ' order by due '.$orderBy;}
        elseif($sby=='sb_cb'){$searchOrder = ' order by u.uFullName '.$orderBy;}
        elseif($sby=='sb_pb'){$searchOrder = ' order by cu.uFullName '.$orderBy;}
        else{$searchOrder='';}
        $query="where ".implode(" and ",$q);
        //        $swllData = $db->selectAll($general->table(30),$query,'','d');
        $query="SELECT 
        s.bID,s.payTerms,s.billingDate,s.discountP,s.discount,s.total,s.netAmount,s.sPay,s.invoiceNumber,s.grandTotal,s.vat,s.tax,
        (s.netAmount-s.sPay) as due,
        c.cCompanyName,c.lCode,
        b.bName,
        u.uFullName,
        ib.uFullName as salesBy,
        cu.uFullName as cuFullName
        FROM ".$general->table(30)." s 
        left join ".$general->table(39)." b on(b.bID=s.bID)
        left join ".$general->table(17)." u on(u.uID=s.sBy)
        left join ".$general->table(22)." c on(c.cID=s.cID)
        left join ".$general->table(17)." cu on(cu.uID=s.createdBy)
        left join ".$general->table(17)." ib on(ib.uID=s.sRepBy)
        ".$query.$searchOrder;
        $swllData=$db->fetchQuery($query);
        if(!empty($swllData)){
            $general->tableScrolScript();
        ?>
        <div class="report_table">
            <table class="only_show table_fixed_header auto_with">
                <thead>
                    <tr>
                        <th>SN</th>
                        <?php
                            $general->sortingTh('Invoice ID'    ,'sale_invoice_list','sb_in',$sby,$ord,'nowrap');
                            $general->sortingTh('Customer'      ,'sale_invoice_list','sb_cm',$sby,$ord,'nowrap');
                            //$general->sortingTh('P Terms'       ,'sale_invoice_list','sb_pt',$sby,$ord,'ptms');
                            $general->sortingTh('Inv Date'      ,'sale_invoice_list','sb_bd',$sby,$ord,'nowrap');
                            $general->sortingTh('Total'         ,'sale_invoice_list','sb_bd',$sby,$ord,'nowrap');
                            $general->sortingTh('Discount'      ,'sale_invoice_list','sb_bd',$sby,$ord,'nowrap');
                            $general->sortingTh('Grand'         ,'sale_invoice_list','sb_gr',$sby,$ord,'nowrap');
                            $general->sortingTh('Vat'           ,'sale_invoice_list','sb_vt',$sby,$ord,'nowrap');
                            $general->sortingTh('Tax'           ,'sale_invoice_list','sb_tx',$sby,$ord,'nowrap');
                            $general->sortingTh('Payable'       ,'sale_invoice_list','sb_pb',$sby,$ord,'nowrap');
                            $general->sortingTh('Paid'          ,'sale_invoice_list','sb_pd',$sby,$ord,'nowrap');
                            $general->sortingTh('Due'           ,'sale_invoice_list','sb_du',$sby,$ord,'nowrap');
                            // $general->sortingTh('Sales By'      ,'sale_invoice_list','sb_ib',$sby,$ord,'nowrap');
                            $general->sortingTh('Inv By'        ,'sale_invoice_list','sb_cb',$sby,$ord,'nowrap');
                            $general->sortingTh('Post By'       ,'sale_invoice_list','sb_pb',$sby,$ord,'nowrap');
                        ?>
                        <th>View</th>
                        <?php if(!empty($eStatus)){ ?><th>Edit</th><?php } ?>
                        <?php if(!empty($dStatus)){ ?><th>&nbsp;</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $i=1;
                        $to=array();
                        $to['grandTotal']=0;
                        $to['vat']=0;
                        $to['tax']=0;
                        $to['netAmount']=0;
                        $to['sPay']=0;
                        $to['due']=0;
                        foreach($swllData as $s){
                            $to['grandTotal']+=$s['grandTotal'];
                            $to['vat']+=$s['vat'];
                            $to['tax']+=$s['tax'];
                            $to['netAmount']+=$s['netAmount'];
                            $to['sPay']+=$s['sPay'];
                            $to['due']+=$s['due'];
                        ?>
                        <tr id="sl_<?=$s['invoiceNumber']?>">
                            <td><?=$i++?></td>
                            <td><a target="_blank" href="<?=MODULE_SALSE_DETAILS.'&inv_code='.$s['invoiceNumber']?>"><?=$s['invoiceNumber']?></a></td>
                            <td><a target="_blank" href="<?=MODULE_LEDGER_STATMENT.'&l_code='.$s['lCode']?>"><?=$s['cCompanyName']?></a></td>
                            <!--<td class="nowrap"><?=$s['payTerms']?></td>-->
                            <td><?=date('d/m/Y',$s['billingDate'])?></td>
                            <td class="amount_td"><?=number_format($s['total'],2)?></td>
                            <td class="amount_td"><?=number_format($s['discount'],2)?>(<?=number_format($s['discountP'],0)?>%)</td>
                            <td class="amount_td"><?=number_format($s['grandTotal'],2)?></td>
                            <td class="amount_td"><?=number_format($s['vat'],2)?></td>
                            <td class="amount_td"><?=number_format($s['tax'],2)?></td>
                            <td class="amount_td"><?=number_format($s['netAmount'],2)?></td>
                            <td class="amount_td"><?=number_format($s['sPay'],2)?></td>
                            <td class="amount_td"><?=number_format($s['due'],2)?></td>
                            <!-- <td class="nowrap"><?=$s['salesBy']?></td>-->
                            <td class="nowrap"><?=$s['uFullName']?></td>
                            <td class="nowrap"><?=$s['cuFullName']?></td>
                            <td><a href="<?=URL?>/?print=sale_invoice&sale_invoice=<?=$s['invoiceNumber']?>" target="_blank"><img src="images/view_detailed.png" alt=""></a></td>
                            <?php if(!empty($eStatus)){ ?>
                                <td>
                                    <?php
                                        if(in_array($s['bID'],$eStatus)){ ?><a class="btn btn-info" href="?module=sale_edit&sale=<?=$s['invoiceNumber']?>"><i class="ace-icon fa fa-pencil bigger-120"></i></a><?php }else{echo '&nbsp;';}
                                    ?>
                                </td>
                                <?php } ?>

                            <td>      
                                <button <?php if($s['due']<=0){?>disabled <?php } ?> onclick="sales_due_pay('<?php echo $s['invoiceNumber'] ;?>')"  class="btn btn-info" data-toggle="modal" data-target="#myModal"><i class="ace-icon fa fa-money bigger-120"></i></button> 
                            </td>      


                            <?php if(!empty($dStatus)){ ?>
                                <td>
                                    <?php
                                        if(in_array($s['bID'],$dStatus)){ ?><a href="javascript:void()" onclick="saleRemove('<?=$s['invoiceNumber']?>');"><img src="images/del.png"></a><?php }else{echo '&nbsp;';}
                                    ?>
                                </td>
                                <?php } ?>
                        </tr>
                        <?php
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td>&nbsp;</td>
                        <td><b>Total</b></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td class="amount_td"><b><?=number_format($to['grandTotal'],2)?></b></td>
                        <td class="amount_td"><b><?=number_format($to['vat'],2)?></b></td>
                        <td class="amount_td"><b><?=number_format($to['tax'],2)?></b></td>
                        <td class="amount_td"><b><?=number_format($to['netAmount'],2)?></b></td>
                        <td class="amount_td"><b><?=number_format($to['sPay'],2)?></b></td>
                        <td class="amount_td"><b><?=number_format($to['due'],2)?></b></td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php
        }else{echo m(222);}
    }
?>
