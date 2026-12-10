<?php
    $time=time();
    define('TIME'                               ,$time);
    define('URL'                                ,$site->url);
    define('ROOT_PATH'                          ,__DIR__);
    define('SHOW_ERROR_LINE'                    ,'Yes');//when "Yes" then not show error line
    define('SUPERADMIN_USER'                    ,1);
    define('ADMIN_USER'                         ,2);
    define('BRANCH_USER'                        ,3);
    define('SALSE_USER'                         ,4);
    define('MODULE_URL'                         ,'module');
    define('SUB_MODULE_URL'                     ,'action');
    define('COMPANY_INFO_ROW'                   ,'1');
    define('PAGE_INATION_CURRENT_PAGE_NAME'     ,'current_page');
    define('BANGLADES_CUNTRY_ID'                ,'1');
    define('NUMERIC_INPUT'                      ,'onkeypress="return isNumberKey(event)"');
    define('LOGIN_SESSION_STRING'               ,'aj%mon)hoib&');
    define('LOGIN_SESSION_NAME'                 ,'mult_auth');
    define('DEVELOPER_PASSWORD'                 ,'ha#aba@a,la^95');
    define('SELL_PAYMENT_TYPE_CASH'             ,1);
    define('SELL_PAYMENT_TYPE_ADJUST'           ,2);
    define('ROOT_CID'                           ,1);
    define('PRODUCT_ST_CH_BY_PURCHASE'          ,1);
    define('PRODUCT_ST_CH_BY_PURCHASE_RETURN'   ,2);
    define('PRODUCT_ST_CH_BY_SELL'              ,3);
    define('PRODUCT_ST_CH_BY_SELL_RETURN'       ,4);
    define('PRODUCT_ST_CH_BY_TRANSFER_IN'       ,5);
    define('PRODUCT_ST_CH_BY_TRANSFER_OUT'      ,6);
    define('PRODUCT_ST_CH_BY_PURCHASE_EDIT'     ,7);
    define('PRODUCT_ST_CH_BY_SELL_EDIT'         ,8);
    define('PRODUCT_ST_CH_BY_RESERVE_IN'        ,9);
    define('PRODUCT_ST_CH_BY_RESERVE_OUT'       ,10);
    define('PRODUCT_ST_CH_BY_TRANSFER_OUT_EDIT' ,13);
    define('PRODUCT_ST_CH_BY_TRANSFER_IN_EDIT'  ,14);
    define('PRODUCT_STOCK_IN'                   ,11);
    define('PRODUCT_STOCK_OUT'                  ,12);
    define('BALANCE_CHANGE_BY_DEPOSIT'          ,4);
    define('BALANCE_CHANGE_BY_SELL'             ,5);
    define('BALANCE_CHANGE_BY_DEPOSIT_RETURN'   ,6);
    define('DUE_CHANGE_BY_NEW_SALE'             ,8);
    define('DUE_CHANGE_BY_DUE_PAYMENT'          ,9);
    define('DELIVERY_STATUS_FULL_DRAFT'         ,11);
    define('DELIVERY_STATUS_FULL_COMPLETE'      ,12);
    define('DELIVERY_STATUS_PARTIAL_DRAFT'      ,22);
    define('DELIVERY_STATUS_PARTIAL_COMPLETE'   ,33);

    define('CHART_OF_ACCOUNT_RECEIVABLE'        ,1);
    define('CHART_OF_ACCOUNT_PAYABLE'           ,2);

    define('ACCOUNT_COLUMN_TYPE_DEBIT'          ,1);
    define('ACCOUNT_COLUMN_TYPE_CREDIT'         ,2);


    define('ACCOUNT_CH_N_ADVANCE_TYPE_ENTRY'    ,3);
    define('ACCOUNT_CH_N_ADVANCE_TYPE_POST'     ,4);
    define('ACCOUNT_CH_N_ADVANCE_FOR_ADVANCE'   ,5);
    define('ACCOUNT_CH_N_ADVANCE_FOR_DUE'       ,6);


    define('MODULE_ITEM_STATMENT'               ,'?module=item_statment');
    define('MODULE_LEDGER_STATMENT'             ,'?module=ledger_statment');
    define('MODULE_VOUCHER_EDIT'                ,'?module=voucher_edit');
    define('MODULE_SALSE_DETAILS'               ,'?module=sales_details');
    define('MODULE_VOUCHER_LIST'                ,'?module=voucher_list');
    define('MODULE_TRIAL_BALANCE'               ,'?module=trial_balance');
    define('MODULE_LEDGER_SUMMERY'              ,'?module=ledger_summary');
    define('MODULE_PURCHASE_REPORT'             ,'?module=purchase_report');
    define('MODULE_TRANSFER_NOTE'               ,'?module=product_transfer');
    define('MODULE_TRANSFER_LIST'               ,'?module=transfer_list');
    define('MODULE_SALES_SUMMARY'               ,'?module=sale_summary');
    define('MODULE_SALE_INVOICE_LIST'           ,'?module=sale_invoice_list');
    define('MODULE_PROFIT_SUMMARY'              ,'?module=profit_summary');
    define('MODULE_STOCK_MOVING'                ,'?module=stock_moving');
    define('MODULE_INCOME_STATMENT'             ,'?module=income_statement');

    define('ACCOUNT_OPENING_BALANCE_VCID'       ,6);
    define('ACCOUNT_PAYMENT_VCID'               ,1);
    define('ACCOUNT_SALSE_VCID'                 ,5);
    define('ACCOUNT_PURCHASE_VCID'              ,4);
    define('ACCOUNT_OPENING_BALANCE_PMID'       ,18);
    define('ACCOUNT_CASH_BALANCE_PMID'          ,16);
    define('ACCOUNT_CHEQUE_BALANCE_PMID'        ,17);
    define('ACCOUNT_CASH_ACC_CAID'              ,6);

    define('VE_TYPE_SALE'                       ,1);
    define('VE_TYPE_SALE_CASH_PAY'              ,2);
    define('VE_TYPE_SALE_EDIT'                  ,3);
    define('VE_TYPE_SALE_RETURN'                ,4);
    define('VE_TYPE_PURCHASE'                   ,5);
    define('VE_TYPE_PURCHASE_EDIT'              ,6);
    define('VE_TYPE_PURCHASE_RETURN'            ,7);
    define('VE_TYPE_OPENING_BALANCE'            ,8);

    define('VE_MANUAL_REMOVE'                   ,2);
    define('VE_SALE_REMOVE'                     ,3);
    define('VE_SALE_RETURN_REMOVE'              ,4);
    define('VE_PURCHASE_REMOVE'                 ,5);
    define('VE_PURCHASE_RETURN_REMOVE'          ,6);

    /*define language*/
    define('PRODUCT_NAME'                       ,'Product');
    define('INVOICE_FONT_NAME'                  ,'arial');

    $ttm = strtotime('today');
    $ytm = strtotime('yesterday');
    $tmtm = strtotime('tomorrow');
    $l2yTime = strtotime('-2 year',time());
    define('YESTERDAY_TIME',$ytm);
    define("TODAY_TIME",$ttm);
    define("TOMORROW_TIME",$tmtm);
    define("TOW_YEAR_BEFOR_TIME",$l2yTime);
    $continueUrl = base64_encode("http://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]");
    if(!isset($_SESSION[LOGIN_SESSION_NAME])){
        if(isset($_COOKIE['uls'])){
            $_SESSION[LOGIN_SESSION_NAME]=$_COOKIE['uls'];
        }
    }

    if(isset($_SESSION[LOGIN_SESSION_NAME])){
        $userPut    = $_SESSION[LOGIN_SESSION_NAME];
        $lSessino   = base64_decode($userPut);
        $lSessino   = explode(md5(LOGIN_SESSION_STRING),$lSessino);
        $lSessino   = $lSessino[1];
        $lData   = $db->get_rowData($general->table(18),'ulsString',$lSessino);
        if(!empty($lData)){
            if($lData['ulsStatus']==1){
                if($lData['ulsValidity']>=TIME){
                    $userData = $db->get_rowData($general->table(17),'uID',$lData['uID']);
                    if(!empty($userData)){
                        $loginUpTime = strtotime("-1 hour", $lData['ulsValidity']);
                        if(TIME>$loginUpTime){
                            $logoutTime = strtotime("+3 hour", TIME);
                            $data = array('ulsValidity'=>$logoutTime,);
                            $where = array('ulsID'=>$lData['ulsID']);
                            $update = $db->update($general->table(18),$data,$where);
                            setcookie('uls',$_SESSION[LOGIN_SESSION_NAME],$logoutTime,'/');
                        }
                        define('USER_ROLE_TYPE',$userData['rlID']);
                        define('USER_BID',$userData['bID']);
                        define('UID',$userData['uID']);
                        $logdIn=1;
                    }else{SetMessage(47);unset($_SESSION[LOGIN_SESSION_NAME]);}
                }else{
                    SetMessage(48);
                    unset($_SESSION[LOGIN_SESSION_NAME]);
                    $data = array('ulsEndTime'=>TIME,'ulsStatus'=>0);
                    $where = array('ulsID'=> $lData['ulsID']);
                    $update = $db->update($general->table(18),$data,$where);
                }
            }else{SetMessage(47);unset($_SESSION[LOGIN_SESSION_NAME]);}
        }else{SetMessage(47);unset($_SESSION[LOGIN_SESSION_NAME]);}
    }
    if(isset($logdIn)){
        $tb=$db->selectAll($general->table(39),'','count(bID) as total');
        $tb=$tb[0]['total'];
        define('TOTAL_BRANCH',$tb);
    }
?>
