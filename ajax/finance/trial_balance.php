<?php
    $pbStatus=$db->modulePermission(85,'bID');
    $bID            = intval($_GET['acc_branch']);
    $start          = strtotime($_GET['st']);
    $en             = strtotime($_GET['et']);
    $caID           = intval($_GET['ch_acc']);
    $date_between   = intval($_GET['date_between']);
    $q=array();
    if($caID!=0){
        $ca=$db->get_rowData($general->table(62),'caID',$caID);
        if(empty($ca)){
        ?>
        {
        "status": 0,
        "htmlSetId":"finance_trial_balance",
        "message": [{"m":"Invalid Chart of accounts."}]
        }
        <?php
            $error=__LINE__;
        }
    }
    if(!isset($error)){
        if(isset($ca)){
            if($date_between==1){
                $q[]= 'veTime between '.$start.' and '.$en;
            }
            $q[]='bID in('.implode(',',$pbStatus).')';
            if($bID!=0){
                //        $b=$erp->branchInfoByID($bID);if(empty($b)){echo 'Invalid branch.<br>';$error=__LINE__;}
                $q[]='bID='.$bID;
            }

            $sby = $_GET['sby'];
            $ord = $_GET['ord'];
            //            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            $sOrder=array(
                'sb_ca'=>'le.caTitle',
                'sb_lc'=>'le.lCode',
                'sb_lt'=>'le.lTitle',
                'sb_db'=>'le.leAmountDr',
                'sb_cr'=>'le.leAmountCr',
                'sb_bl'=>'le.balance',
            );
            $searchOrder=$general->searchOrder($sby,$ord,$sOrder);
            $q[]='le.caID='.$caID;
            $query='where '.implode(' and ',$q);
            $ledgers=$db->selectAll($general->table(124).' le',$query.' group by le.lID'.$searchOrder,
                'le.bID,le.caTitle,le.lTitle,le.lCode,le.leAmountDr,leAmountCr,balance');
            if(1==2){ ?><script type="text/javascript"> var d= <?php }
            ?>
            {
                "status":1,
                "message":"",
                "fixedHeader":"",
                "upMainJson":"Yes",
                "tableClass":"only_show fht-table table_fixed_header",
                "htmlSetId":"finance_trial_balance",
                "sortingFunction":"finance_trial_balance",
                "divClass":"report_table",
                "pdfName":"Trial Balance",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Trial Balance"},
                    {
                        "info":
                        [
                            {"t":"Chart of accounts","v":"<?=$ca['caTitle']?>","width":"300"},
                            {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Chart Of Accounts","sby":"sb_ca","pw":"30","width":"300"}],
                    "c":[{"t":"LedgerId","sby":"sb_lc","pw":"20"}],
                    "d":[{"t":"Ledger","sby":"sb_lt","pw":"auto"}],
                    "e":[{"t":"Debit","sby":"sb_db","pw":"24","class":"amount_td"}],
                    "f":[{"t":"Credit","sby":"sb_cr","pw":"24","class":"amount_td"}],
                    "g":[{"t":"Balance","sby":"sb_bl","pw":"24","class":"amount_td"}]
                }],
                "tbody":[
                    <?php
                        $tdr=$tcr=$bal=0;
                        $count=count($ledgers);
                        $i=1;
                        foreach($ledgers as $l){
                            $tdr+=$l['leAmountDr'];
                            $tcr+=$l['leAmountCr'];
                            $bal+=round($l['balance'],4);
                        ?>{
                            "i":[{"t":"<?=$i?>"}],"a":[{"t":"<?=$l['caTitle']?>","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$ca['caCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>"}],"b":[{"t":"<?=$l['lCode']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>","trg":"b"}],"c":[{"t":"<?=$l['lTitle']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lTitle']?>","trg":"b"}],"d":[{"t":"<?=number_format($l['leAmountDr'],2)?>"}],"e":[{"t":"<?=number_format($l['leAmountCr'],2)?>"}],"f":[{"t":"<?=number_format($l['balance'],2)?> -- <?=$bal?>"}]}<?php
                            if($i<$count){echo ',';}
                            $i++;
                        }
                        //may be there have a php bug
                        if($bal>-0.000001&&$bal<0.000001){$bal=0;}
                        $tdr=number_format($tdr,2);
                        $tcr=number_format($tcr,2);
                        $bal=number_format($bal,2);
                    ?>
                ],
                "tfoot":[{
                    "a":[{"t":""}],
                    "b":[{"t":"TOTAL"}],
                    "c":[{"t":""}],
                    "d":[{"t":""}],
                    "e":[{"t":"<?=$tdr?>","class":"amount_td"}],
                    "f":[{"t":"<?=$tcr?>","class":"amount_td"}],
                    "g":[{"t":"<?=$bal?>","class":"amount_td"}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status": 1,
                        "htmlSetId":"f_total",
                        "tableClass":"purchase_bottom_right_table balance_check",
                        "tbody":[
                            {"a":[{"t":"Debit :"}],"b":[{"t":"<?=$tdr?>"}]},
                            {"c":[{"t":"Credit :"}],"d":[{"t":"<?=$tcr?>"}]},
                            {"e":[{"t":"Balance :"}],"f":[{"t":"<?=$bal?>"}]}
                        ]
                    }
                }]
            }
            <?php
            if(1==2){ ?></script><?php }
        }
        else{

            if($date_between==1){
                $q[]= 've.veTime between '.$start.' and '.$en;
            }
            $q[]='l.bID in('.implode(',',$pbStatus).')';
            if($bID!=0){
                //        $b=$erp->branchInfoByID($bID);if(empty($b)){echo 'Invalid branch.<br>';$error=__LINE__;}
                $q[]='l.bID='.$bID;
            }
            $sby = $_GET['sby'];
            $ord = $_GET['ord'];

            $sOrder=array(
                'sb_ca'=>'caTitle',
                'sb_db'=>'leAmountDr',
                'sb_cr'=>'leAmountCr',
                'sb_bl'=>'balance',
            );
            $searchOrder=$general->searchOrder($sby,$ord,$sOrder);
            $sq='where '.implode(' and ',$q);
            $query="
            SELECT
            ca.caID,ca.caTitle,ca.caCode,
            sum(le.leAmountDr) as leAmountDr,
            sum(le.leAmountCr) as leAmountCr,
            (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance
            from acc_ledger_entry le
            left join acc_voucher_entry ve on(ve.veID=le.veID)
            left join acc_ledger l on(l.lID=le.lID)
            left join acc_charts_accounts ca on(ca.caID=l.caID)
            ".$sq."
            group by l.caID
            ";

            $ledgers=$db->fetchQuery($query);
            if(1==2){
            ?>
            <script type="text/javascript">
                var d=
                <?php
                }
            ?>
            {
                "status": 1,
                "message": "",
                "upMainJson": "Yes",
                "tableClass":"only_show fht-table",
                "htmlSetId":"finance_trial_balance",
                "sortingFunction": "finance_trial_balance",
                "divClass":"report_table",
                "pdfName":"Trial Balance",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Trial Balance"},
                    {
                        "info":
                        [
                            {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Chart Of Accounts","sby":"sb_ca","pw":"auto","width":"300"}],
                    "c":[{"t":"Debit","sby":"sb_db","pw":"24","class":"amount_td"}],
                    "d":[{"t":"Credit","sby":"sb_cr","pw":"24","class":"amount_td"}],
                    "e":[{"t":"Balance","sby":"sb_bl","pw":"24","class":"amount_td"}]
                }],
                "tbody":[
                    <?php
                        $tdr=$tcr=$bal=0;
                        $count=count($ledgers);
                        $i=1;
                        foreach($ledgers as $l){
                            $tdr+=$l['leAmountDr'];
                            $tcr+=$l['leAmountCr'];
                            $bal+=round($l['balance'],4);
                        ?>
                        {
                            "a":[{"t":"<?=$i?>"}],
                            "b":[{"t":"<?=$l['caTitle']?>","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$l['caCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>"}],
                            "c":[{"t":"<?=number_format($l['leAmountDr'],2)?>"}],
                            "d":[{"t":"<?=number_format($l['leAmountCr'],2)?>"}],
                            "e":[{"t":"<?=number_format($l['balance'],2)?>"}]
                        }
                        <?php
                            if($i<$count){echo ',';}
                            $i++;
                        }
                        //may be there have a php bug
                        if($bal>-0.000001&&$bal<0.000001){$bal=0;}
                        $tdr=number_format($tdr,2);
                        $tcr=number_format($tcr,2);
                        $bal=number_format($bal,2);
                    ?>
                ],
                "tfoot":[{
                    "a":[{"t":""}],
                    "b":[{"t":"TOTAL"}],
                    "c":[{"t":"<?=$tdr?>","class":"amount_td"}],
                    "d":[{"t":"<?=$tcr?>","class":"amount_td"}],
                    "e":[{"t":"<?=$bal?>","class":"amount_td"}]
                }],
                "total":[{
                    "type":"table",
                    "table":{
                        "status": 1,
                        "htmlSetId":"f_total",
                        "tableClass":"purchase_bottom_right_table balance_check",
                        "tbody":[
                            {"a":[{"t":"Debit :"}],"b":[{"t":"<?=$tdr?>"}]},
                            {"c":[{"t":"Credit :"}],"d":[{"t":"<?=$tcr?>"}]},
                            {"e":[{"t":"Balance :"}],"f":[{"t":"<?=$bal?>"}]}
                        ]
                    }
                }]
            }
            <?php
                if(1==2){
                ?>
            </script>
            <?php
            }
        }
    }
?>
