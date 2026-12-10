<?php
    if(isset($_GET['edit'])){
        $eStatus=$db->permission(65,'bID');
        if(!empty($eStatus)){
            $dID=intval($_GET['edit']);
            $d=$db->get_rowData($general->table(55),'dID',$dID);
            if(!empty($d)){
                $sID=$d['sID'];
                $s=$db->get_rowData($general->table(30),'sID',$sID);
                if(in_array($s['bID'],$eStatus)){
                    if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
                    $data=array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
                ?>
                <div id="message_show_box"><?php show_msg();?></div>
                <div class="col-lg-12">
                    <div class="col-lg-8" style="height: 200px; overflow-y: auto; padding: 5px; border: 2px solid #3280BA; margin: 5px;">
                        <div id="delivery_need_search" class="col-lg-12 small_image">
                            <table class="table table-striped table-bordered table-hover only_show  purchase_draft_list_table">
                                <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Invoice ID</th>
                                        <th>Invoice Dt</th>
                                        <th>Sales By</th>
                                        <th>Customer</th>
                                    </tr>
                                </thead>
                                <tbody id="">
                                    <?php
                                        $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
                                        $general->arrayContentShow($c);
                                    ?>
                                    <tr>
                                        <td>1</td>
                                        <td><?=$s['invoiceNumber']?></td>
                                        <td><?=date('d/m/Y',$s['billingDate'])?></td>
                                        <td><?=$erp->userNameByID($s['createdBy'])?></td>
                                        <td><?=$c['cCompanyName']?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-lg-4" style="height: 200px; overflow-y: auto; float: right; border: 2px solid #3280BA; padding: 5px; margin: 5px;width: 28%;">
                        <div id="delivery_prd_show" class="col-sm-12 small_image">
                            <?php $products = $db->selectAll($general->table(106),'where sID='.$sID);?>
                            <table class="table table-striped table-bordered table-hover only_show">
                                <tr>
                                    <th>Item</th>
                                    <th>Qnty</th>
                                    <th>Delivery</th>
                                    <th>Status</th>
                                </tr>
                                <?php
                                    foreach($products as $p){
                                    ?>
                                    <tr>
                                        <td><?=$p['pName']?></td>
                                        <td><?=$p['quantity']?></td>
                                        <td>-</td>
                                        <td>-</td>
                                    </tr>
                                    <?php
                                    }
                                ?>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="col-lg-8" style="height: 200px; overflow-y: auto; padding: 5px; border: 2px solid #3280BA; margin: 5px;">
                        <div id="delivery_details" class="col-sm-12 small_image">

                            <div class="col-lg-12">
                                <table class="table table-striped table-bordered table-hover only_show">
                                    <tr>
                                        <td>Ship Address</td><td colspan="2"><input type="text" value="<?=$d['dShipAddres']?>" id="dl_ship_address" style="width: 88%;"></td>
                                        <td><input type="text" disabled="disabled" value="<?=$d['dInvoiceId']?>"></td>
                                    </tr>
                                    <tr>
                                        <td>Attention</td><td><input type="text" value="<?=$d['dAttention']?>" id="dl_attention"></td>
                                        <td>Delivery By</td><td><input type="text" value="<?=$d['dDeliveryBy']?>" id="dl_delivery_by"></td>
                                    </tr>
                                    <tr>
                                        <td>Delivery Man</td><td><input type="text" value="<?=$d['dDeliveryMan']?>" id="dl_delivery_man"></td>
                                        <td>Comments</td><td><input type="text" value="<?=$d['dComents']?>" id="dl_comments"></td>
                                    </tr>
                                </table><br>
                            </div>
                            <div class="col-lg-12">
                                <table class="table table-striped table-bordered table-hover only_show">
                                    <tr>
                                        <th>Item</th>
                                        <th>Delivery Order</th>
                                        <th>Total Delivered</th>
                                        <th>Partial Delivery</th>
                                        <th>Serial</th>
                                    </tr>
                                    <tbody id="delivery_products_list">
                                        <?php
                                            $tDelivery = $erp->getTotalDelivery($sID);
                                            $products = $db->selectAll($general->table(106),'where sID='.$sID);
                                            $dProducts   = $db->selectAll($general->table(100),' where dID='.$dID);
                                            $general->arrayIndexChange($dProducts,'pID');
                                            foreach($products as $p){
                                                if(isset($tDelivery[$p['pID']])){
                                                    $td=intval($tDelivery[$p['pID']]['total']);
                                                }else{$td=0;}
                                                if(isset($dProducts[$p['pID']])){
                                                    $thisDel=$dProducts[$p['pID']]['ddQty'];
                                                }else{$thisDel=0;}
                                                $rem=$p['quantity']-$td;
                                            ?>
                                            <tr id="prd_row_<?=$p['pID']?>">
                                                <td>
                                                    <input type="hidden" class="delivery_product" value="<?=$p['pID']?>">
                                                    <?=$p['pName']?>
                                                </td>
                                                <td><?=$p['quantity']?></td>
                                                <td><?=$td?> (<?=$thisDel?>)</td>
                                                <td contenteditable="true" id="prd_qty_<?=$p['pID']?>"><?=$thisDel?></td>
                                                <td><a href="javascript:void();" onclick="delivery_get_serial('<?=$p['pID']?>')">Change Serial</a></td>
                                            </tr>
                                            <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4" style="height: 200px; overflow-y: auto; float: right; border: 2px solid #3280BA; padding: 5px; margin: 5px; width: 280px;">
                        <div id="delivery_serial" class="col-sm-12 small_image">

                            <?php
                                foreach($products as $p){
                                    $pID=$p['pID'];
                                    $pSerials = $db->selectAll($general->table(57),'where dID='.$dID.' and pID='.$pID);

                                ?>
                                <div id="dl_p_serial_<?=$pID?>" class="col-lg-12 dl_p_serial" style="display: none;">
                                    <div class="col-lg-12">
                                        <div class="col-lg-12">
                                            <div id="cus_msg_show"></div>
                                            <div style="border: 1px solid #ccc; margin: 7px 0px; padding: 6px;">
                                                <table>
                                                    <tr>
                                                        <td>Serial &nbsp;</td>
                                                        <td><input type="text" class="dl_p_serial_input" style="margin-bottom:3px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>PO &nbsp;</td>
                                                        <td><input type="text" class="dl_p_po_input" style="margin-bottom:3px;"></td>
                                                    </tr>
                                                    <tr>
                                                        <td>&nbsp;</td>
                                                        <td><input type="button" class="btn btn-info dl_p_serial_btn" onclick="delivery_set_serial('<?=$pID?>')" value="Set"></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <table class="table table-bordered only_show">
                                                <tr>
                                                    <th>Serial</th>
                                                    <th>PO</th>
                                                    <th>X</th>
                                                </tr>
                                                <tbody id="serial_inputs_<?=$pID?>">
                                                    <?php
                                                        if(!empty($pSerials)){
                                                            foreach($pSerials as $ps){
                                                                $curId='delivery_serials'.$dID.$pID.$ps['dsID'].rand(0,99999).rand(0,99999);
                                                            ?>
                                                            <tr class="delivery_serials" id="<?=$curId?>">
                                                                <td contenteditable="true" class="delivery_serials_serial"><?=$ps['srlNo']?></td>
                                                                <td contenteditable="true" class="delivery_serials_po"><?=$ps['pO']?></td>
                                                                <td>
                                                                    <a style="color:red;" onclick="remove_row_by_id('<?=$curId?>')" href="javascript:void();">X</a>
                                                                </td>
                                                            </tr>
                                                            <?php
                                                            }
                                                        }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                }
                            ?>
                            <input type="button" value="Post" onclick="deliveryNotePartEditSubmit('<?=$dID?>')" class="btn btn-info">
                        </div>
                    </div>
                </div>
                <?php
                }else{$general->redirect('?'.MODULE_URL.'=delivery_list',59,'Delivery');}
            }else{$general->redirect('?'.MODULE_URL.'=delivery_list',37,'Delivery');}
        }else{$general->redirect('?'.MODULE_URL.'=delivery_list',59,'Delivery');}
    }
    else{
        $pbStatus=$db->modulePermission(13,'bID');
        if(USER_ROLE_TYPE==SUPERADMIN_USER){SetMessage(141);}
        $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
    ?>
    <div id="message_show_box"><?php show_msg();?></div>
    <div class="col-lg-12">
        <div class="col-lg-12">
            <table>
                <tr>
                    <td>From</td><td><input type="text" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                    <td>To</td><td><input type="text" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                    <td><?php $erp->dropdownBranch('branch',$pbStatus,USER_BID,'width100 search_select_drop','','','All Branch');?></td>
                    <td><input type="button" onclick="delivery_need_search()" class="btn btn-success" value="Search"></td>
                </tr>
            </table>
        </div>
        <div class="col-lg-12">
            <div class="col-lg-8" style="height: 200px; overflow-y: auto; padding: 5px; border: 2px solid #3280BA; margin: 5px;">
                <div id="delivery_need_search" class="col-lg-12 small_image"></div>
            </div>
            <div class="col-lg-4" style="height: 200px; overflow-y: auto; float: right; border: 2px solid #3280BA; padding: 5px; margin: 5px;width: 28%;">
                <div id="delivery_prd_show" class="col-sm-12 small_image"></div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="col-lg-8" style="height: 200px; overflow-y: auto; padding: 5px; border: 2px solid #3280BA; margin: 5px;">
                <div id="delivery_details" class="col-sm-12 small_image"></div>
            </div>
            <div class="col-lg-4" style="height: 200px; overflow-y: auto; float: right; border: 2px solid #3280BA; padding: 5px; margin: 5px; width: 280px;">
                <div id="delivery_serial" class="col-sm-12 small_image"></div>
            </div>
        </div>
    </div>
    <?php
    }
?>
