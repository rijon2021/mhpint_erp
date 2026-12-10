<?php
    //echo 's|';
    $sell_p_pid         = $_GET["sell_p_pid"];
    $sell_p_inv_qty     = $_GET["sell_p_inv_qty"];
    $sell_p_un_prc      = $_GET["sell_p_un_prc"];
    $sale_remarks       = $_GET["sale_remarks"];
    $pay_terms          = $_GET["pay_terms"];
    $discount           = floatval($_GET['discount']);
    $cID                = intval($_GET["cus_i_code"]);
    $sale_branch        = intval($_GET["sale_branch"]);

    $sale_exp_date      = strtotime($_GET['sale_exp_date']);if($sale_exp_date<1)$sale_exp_date=$general->make_future_timestamp(2,TODAY_TIME);
    $sell_delivery_date = strtotime($_GET['sell_delivery_date']);if($sell_delivery_date<1)$sell_delivery_date=TODAY_TIME;
    $b=$erp->branchInfoByID($sale_branch);
    if(!empty($b)){
        if($cID==0){SetMessage(array(36,'Customar'));$error=__LINE__;}
        else{
            $c = $db->get_rowData($general->table(22),'cID',$cID);
            if(empty($cID)){SetMessage(array(36,'Customar'));$error=__LINE__;}
            elseif($c['bID']!=$sale_branch){SetMessage(65);$error=__LINE__;}
        }
    }
    else{SetMessage(array(63,'Branch'));$error=__LINE__;}

    if(!isset($error)){
        $sell_p_pid     = explode(',',$sell_p_pid);
        $sell_p_inv_qty = explode(',',$sell_p_inv_qty);
        $sell_p_un_prc  = explode(',',$sell_p_un_prc);
        $cp = array();
        $i=0;
        $products       = array();
        foreach($sell_p_pid as $pr){
            $pr=intval($pr);
            $inv_qnt = intval($sell_p_inv_qty[$i]);
            $p=$db->get_rowData($general->table(8),'pID',$pr);
            $unit_price = intval($sell_p_un_prc[$i]);
            if(!empty($p)){
                if(!isset($error)){
                    $cp[]=$pr;
                    $products[]= array(
                        'pID'           => $pr,
                        'quantity'      => $inv_qnt,
                        'unitPrice'     => $unit_price,
                        'uID'           => $userData['uID'],
                        'sdTime'        => TIME
                    );
                }
            }
            $i++;
        }
        if(empty($products)){SetMessage(108);$error=__LINE__;}
        if(!isset($error)){
            $billAmount = 0;
            if(!empty($products)){
                foreach($products as $p){
                    $subTotal=$p['quantity']*$p['unitPrice'];
                    $billAmount+=$subTotal;
                }
            }
            $netSell = $billAmount-$discount;
            if($netSell<=0){SetMessage(109);$error=__LINE__;}
        }
        if(!isset($error)){
            $quotationID        = ($db->maxID($general->table(49),'sqID'))+1;
            $sale_quotation_id  = $b['bInvPrf'].'-SPQ'.str_pad($quotationID,4,0,STR_PAD_LEFT);
            $trStart            =$db->transactionStart();
            $data = array(
                'quotationID'   => $sale_quotation_id,
                'bID'           => $sale_branch,
                'cID'           => $c['cID'],
                'total'         => $billAmount,
                'expDate'       => $sale_exp_date,
                'deliveryDate'  => $sell_delivery_date,
                'discount'      => $discount,
                'netAmount'     => $netSell,
                'remarks'       => $sale_remarks,
                'payTerms'      => $pay_terms,
                'sTime'         => TIME
            );
            $erp->arrayUserInfoAdd($data);
            $sqID=$db->insert($general->table(49),$data,'getId');
            if($sqID){
                foreach($products as $p){
                    $p['sqID']=$sqID;
                    $insert=$db->insert($general->table(50),$p);
                    if(!$insert){break;SetMessage(66);$error=__LINE__;}
                }
                if(!isset($error)){$np=1;SetMessage(110);}
            }
            else{$error=__LINE__;}
        }
    }
    //    $error=__LINE__;
    if(SHOW_ERROR_LINE=='Yes'){if(isset($error)){SetMessage(array(63,'Error Line : '.$error));}}
    if(isset($trStart)){
        if(!isset($error)){$ac='COMMIT';}else{$ac='ROLLBACK';}mysqli_query($GLOBALS['connection'], $ac);
    }
    if(isset($np)){echo 's|'.$sqID.'|';}else{echo 'e|none|';}
    show_msg();
?><script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>
