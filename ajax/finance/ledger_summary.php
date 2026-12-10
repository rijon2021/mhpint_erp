<?php
    $pbStatus=$db->modulePermission(45,'bID');
    $bID            = intval($_GET['acc_branch']);
    $start          = strtotime($_GET['st']);
    $en             = strtotime($_GET['et']);
    $caID           = intval($_GET['ch_acc']);
    $date_between   = intval($_GET['date_between']);
    //$skip_ziro      = intval($_GET['skip_ziro']);
    $q=array();
    if($caID!=0){
        $ca=$db->get_rowData($general->table(62),'caID',$caID);
        if(empty($ca)){
        ?>
        {
        "status": 0,
        "htmlSetId":"finance_ledger_summery",
        "message": [{"m":"Invalid Chart of accounts."}]
        }
        <?php
            $error=__LINE__;}
    }
    if(!isset($error)){
        if(isset($ca)){
            if($bID!=0){
                if($date_between==1){
                    $q[]= 'veTime between '.$start.' and '.$en;
                }
                $q[]='b.bID in('.implode(',',$pbStatus).')';
                //$b=$erp->branchInfoByID($bID);if(empty($b)){echo 'Invalid branch.<br>';$error=__LINE__;}
                $q[]='b.bID='.$bID;
                $q[]='ca.caID='.$caID;
                $sby = $_GET['sby'];
                $ord = $_GET['ord'];
                //if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
                $sOrder=array(
                    'sb_ca'=>'ca.caTitle',
                    'sb_lc'=>'ca.caCode',
                    'sb_lt'=>'ca.caTitle',
                    'sb_db'=>'leAmountDr',
                    'sb_cr'=>'leAmountCr',
                    'sb_bl'=>'balance',
                );
                $searchOrder=$general->searchOrder($sby,$ord,$sOrder);
                $sq=' where '.implode(' and ',$q);
                $having='';
                // if($skip_ziro==1){$having='having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0';}
                $query="select le.bID,le.caTitle,le.lTitle,le.lCode,le.leAmountDr,leAmountCr,balance from ".$general->table(124)." le".$sq."
                group by le.lID ".$having." ".$searchOrder;
                //$ledgers=$db->selectAll($general->table(124).' le',$query.' group by le.lID'.$searchOrder,'');
               // $ledgers=$db->fetchQuery($query); 
                
                $query="
                SELECT
                b.bName,b.bID,
                ca.caID,ca.caTitle,ca.caCode,l.lCode,l.lTitle ,
                sum(le.leAmountDr) as leAmountDr,
                sum(le.leAmountCr) as leAmountCr,
                (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance
                from ".$general->table(60)." le
                left join ".$general->table(59)." ve on(ve.veID=le.veID)
                left join ".$general->table(64)." l on(l.lID=le.lID)
                left join ".$general->table(62)." ca on(ca.caID=l.caID)
                left join ".$general->table(39)." b on(b.bID=l.bID)
                ".$sq."
                group by l.lID
                ".$having;

                $ledgers=$db->fetchQuery($query);

                if(1==2){ ?><script type="text/javascript"> var d= <?php }
                ?>
                {
                    "status":1,
                    "message":"",
                    "fixedHeader":"",
                    "upMainJson":"Yes",
                    "tableClass":"only_show fht-table table_fixed_header",
                    "htmlSetId":"finance_ledger_summery",
                    "sortingFunction":"finance_ledger_summary",
                    "divClass":"report_table",
                    "pdfName":"Ledger Summary",
                    "pdfPageType":"a4",
                    "tmeta":[
                        {"title":"Ledger Summary"},
                        {
                            "info":
                            [
                                {"t":"Chart of accounts","v":"<?=$ca['caTitle']?>","width":"300"},
                                {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                            ]
                        }
                    ],
                    "thead":[{
                        "a":[{"t":"Chart of Accounts","sby":"sb_ca","pw":"30","width":"300"}],
                        "b":[{"t":"Ledger ID","sby":"sb_lc","pw":"20"}],
                        "c":[{"t":"Ledger","sby":"sb_lt","pw":"auto"}],
                        "d":[{"t":"Debit","sby":"sb_db","pw":"24","class":"amount_td"}],
                        "e":[{"t":"Credit","sby":"sb_cr","pw":"24","class":"amount_td"}],
                        "f":[{"t":"Balance","sby":"sb_bl","pw":"24","class":"amount_td"}]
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
                            {"a":[{"t":"<?=$l['caTitle']?>",
                                "hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$ca['caCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>&acc_branch=<?=$bID?>"}],
                                "b":[{"t":"<?=$l['lCode']?>",
                                    "hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>&acc_branch=<?=$bID?>","trg":"b"}],
                                "c":[{"t":"<?=$l['lTitle']?>",
                                    "hrf":"<?=MODULE_LEDGER_STATMENT.'&l_code='.$l['lCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>&acc_branch=<?=$bID?>","trg":"b"}],"d":[{"t":"<?=number_format($l['leAmountDr'],2)?>"}],"e":[{"t":"<?=number_format($l['leAmountCr'],2)?>"}],"f":[{"t":"<?=number_format($l['balance'],2)?>"}]}<?php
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
                        "a":[{"t":"TOTAL"}],
                        "b":[{"t":""}],
                        "c":[{"t":""}],
                        "d":[{"t":"<?=$tdr?>","class":"amount_td"}],
                        "e":[{"t":"<?=$tcr?>","class":"amount_td"}],
                        "f":[{"t":"<?=$bal?>","class":"amount_td"}]
                    }],
                    "total":[{
                        "type":"table",
                        "table":{
                            "status": 1,
                            "htmlSetId":"f_total",
                            "tableClass":"purchase_bottom_right_table balance_check",
                            "tbody":[
                                {"a":[{"t":"DEBIT :"}],"b":[{"t":"<?=$tdr?>"}]},
                                {"c":[{"t":"CREDIT :"}],"d":[{"t":"<?=$tcr?>"}]},
                                {"e":[{"t":"BALANCE :"}],"f":[{"t":"<?=$bal?>"}]}
                            ]
                        }
                    }]
                }
                <?php
                if(1==2){ ?></script><?php }
            }
            else{

                $q[]='ca.caID='.$caID;
                $q[]='b.bID in('.implode(',',$pbStatus).')';
                if($date_between==1){
                    $q[]= 've.veTime between '.$start.' and '.$en;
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
                $having='';
                //                if($skip_ziro==1){$having='having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0';}
                $query="
                SELECT
                b.bName,b.bID,
                ca.caID,ca.caTitle,ca.caCode,
                sum(le.leAmountDr) as leAmountDr,
                sum(le.leAmountCr) as leAmountCr,
                (sum(le.leAmountDr)-sum(le.leAmountCr)) as balance
                from ".$general->table(60)." le
                left join ".$general->table(59)." ve on(ve.veID=le.veID)
                left join ".$general->table(64)." l on(l.lID=le.lID)
                left join ".$general->table(62)." ca on(ca.caID=l.caID)
                left join ".$general->table(39)." b on(b.bID=l.bID)
                ".$sq."
                group by l.caID,b.bID
                ".$having;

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
                    "htmlSetId":"finance_ledger_summery",
                    "sortingFunction": "finance_ledger_summary",
                    "divClass":"report_table",
                    "pdfName":"Ledger Summary",
                    "pdfPageType":"a4",
                    "tmeta":[
                        {"title":"Ledger Summary"},
                        {
                            "info":
                            [
                                {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"}
                            ]
                        }
                    ],
                    "thead":[{
                        "a":[{"t":"Branch","pw":"16"}],
                        "b":[{"t":"Chart of Accounts","sby":"sb_ca","pw":"auto","width":"300"}],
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
                                "a":[{"t":"<?=$l['bName']?>"}],
                                "b":[{"t":"<?=$l['caTitle']?>","hrf":"<?=MODULE_LEDGER_STATMENT.'&ca='.$l['caCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>&acc_branch=<?=$l['bID']?>","trg":"b"}],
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
                                {"a":[{"t":"DEBIT :"}],"b":[{"t":"<?=$tdr?>"}]},
                                {"c":[{"t":"CREDIT :"}],"d":[{"t":"<?=$tcr?>"}]},
                                {"e":[{"t":"BALANCE :"}],"f":[{"t":"<?=$bal?>"}]}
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
        else{
            if($date_between==1){
                $q[]= 've.veTime between '.$start.' and '.$en;
            }
            $q[]='l.bID in('.implode(',',$pbStatus).')';
            if($bID!=0){$q[]='l.bID='.$bID;}
            $sby = $_GET['sby'];
            $ord = $_GET['ord'];

            $sOrder=array(
                'sb_ca'=>'caTitle',
                'sb_db'=>'sum(le.leAmountDr)',
                'sb_cr'=>'sum(le.leAmountCr)',
                'sb_bl'=>'balance',
            );
            $having='';
            //            if($skip_ziro==1){$having='having (sum(le.leAmountDr)-sum(le.leAmountCr))!=0';}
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
            ".$having.' '.$searchOrder;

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
                "htmlSetId":"finance_ledger_summery",
                "sortingFunction": "finance_ledger_summary",
                "divClass":"report_table",
                "cSby":"<?=$sby?>",
                "cOrd":"<?=$ord?>",
                "pdfName":"Ledger Summary",
                "pdfPageType":"a4",
                "tmeta":[
                    {"title":"Ledger Summary"},
                    {
                        "info":
                        [
                            {"t":"Date Range","v":"<?=($date_between==0)?"All":$general->make_date($start).' to '.$general->make_date($en)?>"},
                            {"t":"Branch","v":"<?=($bID!=0)?$erp->branchNameByID($bID):'All'?>"}
                        ]
                    }
                ],
                "thead":[{
                    "a":[{"t":"SL","pw":"6"}],
                    "b":[{"t":"Chart of Accounts","sby":"sb_ca","pw":"auto","width":"300"}],
                    "c":[{"t":"Debit","sby":"sb_db","pw":"24","class":"amount_td"}],
                    "d":[{"t":"Credit","sby":"sb_cr","pw":"24","class":"amount_td"}],
                    "e":[{"t":"Balance","sby":"sb_bl","pw":"24","class":"amount_td"}]
                }],
                "tbody":[
                    <?php
                        $tdr=$tcr=$bal=0;
                        $nShow=array(3,4,5,17,15);
                        $count=1;

                        $i=1;
                        foreach($ledgers as $l){if(!in_array($l['caID'],$nShow)){$count++;}}
                        foreach($ledgers as $l){
                            $tdr+=$l['leAmountDr'];
                            $tcr+=$l['leAmountCr'];
                            $bal+=round($l['balance'],4);
                            if(!in_array($l['caID'],$nShow)){
                            ?>
                            {
                                "a":[{"t":"<?=$i?>"}],
                                "b":[{"t":"<?=$l['caTitle']?>","hrf":"<?=MODULE_LEDGER_SUMMERY.'&ca='.$l['caCode']?>&st=<?=$_GET['st']?>&et=<?=$_GET['et']?>&dtbd=<?=$date_between?>&acc_branch=<?=$bID?>"}],
                                "c":[{"t":"<?=number_format($l['leAmountDr'],2)?>"}],
                                "d":[{"t":"<?=number_format($l['leAmountCr'],2)?>"}],
                                "e":[{"t":"<?=number_format($l['balance'],2)?>"}]
                            }
                            <?php
                                $i++;
                                if($i<$count){echo ',';}
                            }
                            // 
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
                            {"a":[{"t":"DEBIT :"}],"b":[{"t":"<?=$tdr?>"}]},
                            {"c":[{"t":"CREDIT :"}],"d":[{"t":"<?=$tcr?>"}]},
                            {"e":[{"t":"BALANCE :"}],"f":[{"t":"<?=$bal?>"}]}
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
