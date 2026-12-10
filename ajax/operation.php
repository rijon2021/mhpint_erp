<?php
    include_once '../class/class.db.php';
    include_once '../class/class.general.php';
    include_once '../class/class.settings.php';
    include_once("../class/class.erp.php");
    include_once("../class/messages.php");
    $db     = new DB();
    $general= new general();
    $site   = new Site();
    $erp   = new ERP();
    $jArray=array();
    $jArray['s']=0;
    include("../am_define.php");
    if(isset($logdIn)){
        if(isset($_GET['stch'])){
            $tbl    = intval($_GET['stch']);
            $op_id  = intval($_GET['ch_id']);
            $action = intval($_GET['action']);
            $name   = $_GET['name'];
            if($name!='set_roles'){
                $data   = array('IsActive'=>$action);
                $where  = array($name =>$op_id);
                $db->update($general->table($tbl),$data,$where);
            }
            else{

            }
        }
        elseif(isset($_POST['hs_ord']))                     {
            $cOrder = 1;
            $t_id = $site->tableOrdArray[intval($_POST['trg'])]['id'];
            $t_ord = $site->tableOrdArray[intval($_POST['trg'])]['order'];
            $table = $general->table(intval(($_POST['actn'])));
            $updateRecordsArray     = $_POST['recordsArray'];
            foreach ($updateRecordsArray as $rv) {
                $query = "UPDATE ".$table." SET ".$t_ord." = " . $cOrder . " WHERE ".$t_id." = " . $rv;
                if (!mysqli_query($GLOBALS['connection'], $query)) {
                    error_log('Failed to update order: ' . mysqli_error($GLOBALS['connection']));
                    http_response_code(500);
                    exit('Unable to update order.');
                }
                $cOrder++;
            }
        }
        elseif(isset($_GET['get_city']))                    {
            $c = intval($_GET['get_city']);
            if($c!=0){
                $citys = $db->selectAll($general->table(5),'where conId = '.$c);
                foreach($citys as $c){
                ?>
                <option value="<?=$c['ctName']?>">
                <?php
                }
            }
        }
        elseif(isset($_GET['get_brands_by_option']))        {
            $mbId = intval($_GET['get_brands_by_option']);
            $brands = $db->selectAll($general->table(3),'where mbParent='.$mbId.' and IsActive=1');
        ?>
        <option value="">Select</option>
        <?php
            foreach($brands as $b){
            ?>
            <option value="<?=$b['mbId']?>"><?=$b['mbTitle']?></option>
            <?php
            }
        ?>
        <?php
        }
        elseif(isset($_GET['to_list_by_option']))           {
            if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER){
                $cID=intval($_GET['to_list_by_option']);
                if($cID!=0){
                    if($cID!=ROOT_CID){
                        $c=$db->get_rowData($general->table(22),'cID',$cID);
                        if(!empty($c)){
                            $tos = $db->selectAll($general->table(17),'where cID='.$cID.' and rlID!='.BRANCH_USER);
                        ?><option value="">All</option><?php
                            foreach($tos as $t){
                            ?><option value="<?=$t['uID']?>"><?=$t['uFullName']?></option><?php
                            }
                        }else{echo '<option value="">Invalid distributor</option>';}
                    }else{echo '<option value="">Invalid distributor</option>';}
                }else{echo '<option value="">All</option>';}
            }else{echo '<option value="">You are not authorize to see this list</option>';}
        }
        elseif(isset($_GET['to_cus_list_by_option']))       {
            if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER||USER_ROLE_TYPE==BRANCH_USER){
                $uID=intval($_GET['to_cus_list_by_option']);
                if($uID!=0){
                    $u=$db->get_rowData($general->table(17),'uID',$uID);
                    if(!empty($u)){
                        if(USER_ROLE_TYPE==BRANCH_USER){
                            if($u['cID']!=USER_BID){
                                echo '<option value="">Invalid TO</option>';$error=__LINE__; 
                            }
                        }
                        if(!isset($error)){
                            $cus = $db->selectAll($general->table(22),'where toID='.$uID,'','d');
                        ?><option value="">All</option><?php
                            foreach($cus as $t){
                            ?><option value="<?=$t['cID']?>"><?=$t['cCompanyName']?></option><?php
                            }
                        }
                    }else{echo '<option value="">Invalid TO</option>';}
                }else{echo '<option value="">All</option>';}
            }else{echo '<option value="">You are not authorize to see this list</option>';}
        }
        elseif(isset($_GET['sale_customer_info']))          {
            $cID = intval($_GET['sale_customer_info']);
            $c=$erp->customerInfoByID($cID);
            if(!empty($c)){
                $l=$erp->accLedgerInfoBycode($c['lCode']);
                $due=$erp->currentDueByLID($l['lID']);
                echo $c['cContactPerson'].'|--*--|'.$c['cAddress'].'|--*--|'.number_format($due,2).'|--*--|'.$c['cCompanyName'];
            }
            else{
                echo ' |--*--| ';
            }
        }
        elseif(isset($_GET['sale_price_info']))          {
            $jsArray=array('status'=>0);
            $jsArray=array('price'=>0);

            $cID = intval($_GET['sale_price_info']);
            $pID = intval($_GET['pro_id']);
            $c=$erp->customerInfoByID($cID);
            $p=$erp->productInfoByID($pID);
            if(!empty($c)){
                if(!empty($p)){
                    $pr=$db->getRowData($general->table(23),'where pID='.$pID.' and prcID='.$c['prcID']);
                    if(!empty($pr)){
                        $jsArray['price']=(float) $pr['salePrice'];
                    }
                }
            }
            echo json_encode($jsArray);
        }
        elseif(isset($_GET['change_m_premessions']))        {
            $uID    = intval($_GET['change_m_premessions']);
            $cmId   = intval($_GET['mid']);
            $st     = intval($_GET['st']);
            $br     = $_GET['branch'];
            if($br=='all'){
                $branchs=$db->selectAll($general->table(39));
                foreach($branchs as $b){$erp->permissionSetForModule($uID,$cmId,$st,$b['bID']);}
            }
            else{
                $br=intval($br);
                $b=$erp->branchInfoByID($br);
                if(!empty($b)){$erp->permissionSetForModule($uID,$cmId,$st,$br);}
            }

        }
        elseif(isset($_GET['change_premessions']))          {
            $uID = intval($_GET['change_premessions']);
            $perID = intval($_GET['per']);
            $st = intval($_GET['st']);
            $br     = $_GET['branch'];
            if($br=='all'){
                $branchs=$db->selectAll($general->table(39));
                foreach($branchs as $b){$erp->permissionSetForPermission($uID,$perID,$st,$b['bID']);}
            }
            else{
                echo $br.' * ';
                $br=intval($br);
                $b=$erp->branchInfoByID($br);
                if(!empty($b)){$erp->permissionSetForPermission($uID,$perID,$st,$br);}
            }
        }
        elseif(isset($_GET['salse_rep_by_branch']))         {
            $bID=intval($_GET['salse_rep_by_branch']);
            $users=$erp->allUsers('and bID='.$bID);
            if(!empty($users)){
            ?> <option value="">All User</option><?php
                foreach($users as $u){
                ?><option value="<?=$u['uID']?>"><?=$u['uFullName']?></option><?php
                }
            }else{ ?> <option value="">Any User not set</option><?php
            }
        }
        elseif(isset($_GET['pur_branch_change']))           {
            $bID=intval($_GET['pur_branch_change']);
            $suppliers=$db->selectAll($general->table(6),'where bID='.$bID.' and IsActive=1');
        ?><option value="">Select Supplier</option><?php
            foreach($suppliers as $s){
            ?><option value="<?=$s['supID']?>"><?=$s['supCompanyName']?></option><?php
            }            
        }
        elseif(isset($_GET['sales_pay_info'])){
            $inv_number=$_GET['sales_pay_info'];
            $sData= $db->get_rowData($general->table(30),'invoiceNumber',$inv_number);

        ?>
        <div class="form-group">
            <label for="inputEmail3" class="col-sm-2 control-label">Due Amount</label>
            <div class="col-sm-6">
                <input type="text" value="<?php echo $sData['netAmount']-$sData['sPay'];?> " class="form-control" id="due_amount" readonly>
            </div>
        </div>
        <div class="form-group">
            <label for="inputPassword3" class="col-sm-2 control-label">Amount</label>
            <div class="col-sm-6">
                <input type="text" class="form-control" id="pay_amount" placeholder="Amount">
            </div>
        </div>

        <div class="form-group">
            <label class="col-sm-2 control-label">&nbsp;</label>
            <div class="col-sm-9">
                <button onclick="payment_submit('<?php echo $inv_number ;?> ')" class="btn btn-success btn-lg">Pay Now</button>
            </div>
        </div>
        <?php
        }
        elseif(isset($_GET['get_sell_price']))              {
            if($db->permission(20)==true){
                $setPrice = explode('_',$_GET['get_sell_price']);
                $pID = intval($setPrice[1]);
                $p = $db->get_rowData($general->table(101),'pID',$pID);
                if(!empty($p)){
                    echo 's|';
                ?>
                <table class="table">
                    <tr>
                        <td><b>Product Name</b></td>
                        <td><?=$p['pName']?></td>
                    </tr>
                    <tr>
                        <td><b>Current unit cost</b></td>
                        <td><?=$p['pUnitCost']?></td>
                    </tr>
                    <tr>
                        <td><b>Brand</b></td>
                        <td><?=$p['brTitle']?></td>
                    </tr>
                    <tr>
                        <td><b>Category</b></td>
                        <td><?=$p['pcTitle']?></td>
                    </tr>
                    <tr>
                        <td><b>Model No</b></td>
                        <td><?=$p['pModelNo']?></td>
                    </tr>
                    <?php
                        $prCat=$db->selectAll($general->table(41));
                        $cp=$erp->productAllSalePrice($pID,$prCat,'f');
                        foreach($prCat as $pr){
                        ?><tr><td><b><?=$pr['prcTitle']?></b></td><td><input type="text" class="pr_price" id="pr_<?=$pr['prcID']?>" value="<?=(float)$cp[$pr['prcID']]?>"></td></tr><?php
                        }
                    ?>
                    <tr>
                        <td>&nbsp;</td><td><input type="button" onclick="sell_price_set('<?=$pID?>');" id="sell_p_set" value="Update" class="btn btn-success"></td>
                    </tr>
                </table>
                <?php
                }else{SetMessage(57);}
            }else{SetMessage(array(59,'Set sell price.')); }
            show_msg(); 
        }
        elseif(isset($_GET['set_sell_price']))              {
            if($db->permission(20)==true){
                $pID = intval($_GET['set_sell_price']);
                $p = $db->get_rowData($general->table(8),'pID',$pID);
                if(!empty($p)){
                    $prCat=$db->selectAll($general->table(41));
                    $prices=array();
                    foreach($prCat as $pr){
                        if(!isset($_GET['pr_'.$pr['prcID']])){SetMessage(array(63,'price type. Please contact administrator'));$error=__LINE__;}
                        else{
                            $prData=$db->getRowData($general->table(23),'where pID='.$pID.' and prcID='.$pr['prcID']);
                            if(empty($prData)){
                                $data=array('pID'=>$pID,'prcID'=>$pr['prcID']);
                                $insert=$db->insert($general->table(23),$data);
                                if($insert===false){SetMessage(array(63,'price type. Please contact administrator'));$error=__LINE__;}
                                $prData=$db->getRowData($general->table(23),'where pID='.$pID.' and prcID='.$pr['prcID']);
                            }
                            $chpr=floatval($_GET['pr_'.$pr['prcID']]);
                            if($prData['salePrice']!=$chpr){
                                $prices[$pr['prcID']]=$chpr;
                            }

                        }
                    }
                    if(!isset($error)){
                        foreach($prices as $prcID=>$price){
                            $data   = array('salePrice'=>$price);
                            $where  = array('pID'=>$pID,'prcID'=>$prcID);
                            $update = $db->update($general->table(23),$data,$where);
                            if($update){
                                $data = array(
                                    'pID'           => $pID,
                                    'prcID'         => $prcID,
                                    'salePrice'     => $price,
                                    'modifiedBy'    => $userData['uID'],
                                    'modifiedOn'    => time()
                                );
                                $insert=$db->insert($general->table(24),$data);
                                if(!$insert){$error=__LINE__;}
                            }
                            else{SetMessage(66);}
                        }
                        if(!isset($error)){$np=1;SetMessage(60);}
                    }
                }else{SetMessage(57);}
            }else{SetMessage(array(59,'Set sell price.'));}
            if(isset($np)){echo 's|';}else{'e|';}
            if(isset($np)){
                $prData=$erp->productAllSalePrice($pID);
                foreach($prData as $prcID=>$pr){echo '-*-'.$prcID.'****'.$pr;}
                echo '|';
            }
            show_msg();
        }
        elseif(isset($_GET['finance_jve_edit_submit']))     {include("finance/jve_edit_submit.php");}
        elseif(isset($_GET['acc_chart_accounts']))          {include("finance/acc_chart_accounts.php");}
        elseif(isset($_GET['accounts_receivable']))         {include("finance/accounts_receivable.php");}
        elseif(isset($_GET['accounts_payable']))            {include("finance/accounts_payable.php");}
        elseif(isset($_GET['adjust_list']))                 {include("inventory/adjust_list.php");}
        //elseif(isset($_GET['adjust_sales_invoice_submit'])) {include("finance/adjust_sales_invoice_submit.php");}
        //elseif(isset($_GET['adjust_sales_invoice']))        {include("finance/adjust_sales_invoice.php");}
        elseif(isset($_GET['ageing_report']))               {include("sale/ageing_report.php");}
        elseif(isset($_GET['branch_customer_to_option']))   {include("others/branch_customer_to_option.php");}
        elseif(isset($_GET['branch_ledger_to_option']))     {include("others/branch_ledger_to_option.php");}
        elseif(isset($_GET['branch_user_to_option']))       {include("othersbranch_user_to_option.php");}
        elseif(isset($_GET['category_list']))               {include("inventory/category_list.php");}
        elseif(isset($_GET['cheque_n_advance_type_change'])){include("finance/cheque_n_advance_type_change.php");}
        elseif(isset($_GET['cheque_n_advance']))            {include("finance/cheque_n_advance_entry.php");}
        elseif(isset($_GET['cheque_n_advance_remove']))     {include("finance/cheque_n_advance_remove.php");}
        elseif(isset($_GET['salesperson_sales_report']))    {include("sale/salesperson_sales_report.php");}
        elseif(isset($_GET['creat_invoice_tr_f_sell']))     {include("sale/create_inv_tr.php");}
        elseif(isset($_GET['creat_invoice_tr_f_adjust']))   {include("inventory/create_adjust_tr.php");}
        elseif(isset($_GET['creat_invoice_tr_f_pur']))      {include("purchase/purchase_create_inv_tr.php");}
        elseif(isset($_GET['customer_entry_list']))         {include("customer_entry_list.php");}
        elseif(isset($_GET['edit_sale_details']))           {include("sale/edit_sale_details.php");}
        elseif(isset($_GET['edit_purchas_details']))        {include("purchase/edit_purchas_details.php");}
        elseif(isset($_GET['finance_b2b_create_tr']))       {include("finance/b2b_create_tr.php");}
        elseif(isset($_GET['finange_jve_create_tr']))       {include("finance/jve_create_tr.php");}
        elseif(isset($_GET['finance_jve_submit']))          {include("finance/jve_submit.php");}
        elseif(isset($_GET['ledger_summary']))              {include("finance/ledger_summary.php");}
        elseif(isset($_GET['finance_trial_balance']))       {include("finance/trial_balance.php");}
        elseif(isset($_GET['delete_sale_details']))         {include("sale/delete_sales.php");}
        elseif(isset($_GET['delete_purchas_details']))      {include("purchase/delete_purchas.php");}
        elseif(isset($_GET['delivery_sale_report']))        {include("delivery/sale_report.php");}
        elseif(isset($_GET['delivery_sale_details']))       {include("delivery/sale_details.php");}
        elseif(isset($_GET['delivery_full_new']))           {include("delivery/full_new.php");}
        elseif(isset($_POST['delivery_full_update']))       {include("delivery/full_update.php");}
        elseif(isset($_POST['delivery_note_part_submit']))  {include("delivery/note_part_submit.php");}
        elseif(isset($_POST['delivery_part_edit_submit']))  {include("delivery/delivery_part_edit_submit.php");}
        elseif(isset($_GET['delivery_partial_form']))       {include("delivery/partial_form.php");}
        elseif(isset($_GET['delivery_list']))               {include("delivery/list.php");}
        elseif(isset($_GET['delivery_details']))            {include("delivery/details.php");}
        elseif(isset($_GET['delivery_serial']))             {include("delivery/serial.php");}
        elseif(isset($_GET['get_premessions']))             {include("system/module_permission.php");}
        elseif(isset($_GET['income_statement']))            {include("finance/income_statement.php");}
        elseif(isset($_GET['balance_sheet']))               {include("finance/balance_sheet.php");}
        elseif(isset($_GET['item_statment']))               {include("inventory/item_statment.php");}
        elseif(isset($_GET['ledger_statment']))             {include("finance/ledger_statment.php");}
        elseif(isset($_GET['new_purchase']))                {include("purchase/new_add.php");}
        elseif(isset($_POST['new_adjust']))                  {include("inventory/new_adjust.php");}
        elseif(isset($_GET['new_reserve']))                 {include("inventory/new_reserve.php");}
        elseif(isset($_GET['new_requisition']))             {include("inventory/new_requisition.php");}
        elseif(isset($_GET['new_reserve_back']))            {include("inventory/new_reserve_back.php");}
        elseif(isset($_GET['new_sale_quotaiton']))          {include("sale/new_sale_quotaiton.php");}
        elseif(isset($_GET['new_transfer']))                {include("inventory/new_transfer.php");}
        elseif(isset($_POST['new_sale']))                   {include("sale/sale_new.php");}
        elseif(isset($_POST['autocomplete']))               {include("autocomplete.php");}
        elseif(isset($_GET['pur_details']))                 {include("purchase/pur_details.php");}
        elseif(isset($_GET['pur_summary']))                 {include("pur_summary.php");}
        elseif(isset($_GET['pur_summery_option']))          {include("pur_option.php");}
        elseif(isset($_GET['pur_customer_group_option']))   {include("pur_option.php");}
        elseif(isset($_GET['profit_details']))              {include("profit/profit_details.php");}
        elseif(isset($_GET['purchase_edit']))               {include("purchase/purchase_edit.php");}
        elseif(isset($_GET['purchase_report']))             {include("purchase/purchase_report.php");}
        elseif(isset($_GET['purchase_remove']))             {include("purchase/purchase_remove.php");}
        elseif(isset($_GET['purchase_draft_list']))         {include("purchase/purchase_draft_list.php");}
        elseif(isset($_GET['purchase_statement']))         {include("purchase/purchase_statement.php");}
        elseif(isset($_GET['purchase_draft_post']))         {include("purchase/new_add.php");}
        elseif(isset($_GET['purchase_return_form']))        {include("purchase/purchase_return_form.php");}
        elseif(isset($_GET['purchase_return_submit']))      {include("purchase/purchase_return_submit.php");}
        elseif(isset($_GET['product_list']))                {include("inventory/product_list.php");}
        elseif(isset($_GET['purchase_rt_inv']))             {include("purchase/purchase_rt_inv.php");}
        elseif(isset($_GET['profit_summery']))              {include("profit_summery.php");}
        elseif(isset($_GET['product_entry_list']))          {include("inventory/product_entry_list.php");}
        elseif(isset($_GET['reserve_back']))                {include("inventory/reserve_back.php");}
        elseif(isset($_GET['reserve_list']))                {include("inventory/reserve_list.php");}
        elseif(isset($_GET['requisiton_list']))             {include("inventory/requisiton_list.php");}
        elseif(isset($_GET['voucher_delete_log']))          {include("finance/voucher_delete_log.php");}
        elseif(isset($_GET['supplier_entry_list']))         {include("purchase/supplier_entry_list.php");}
        elseif(isset($_GET['sale_draft_post']))             {include("sale/sale_new.php");}
        elseif(isset($_POST['sale_draft_remove']))          {include("sale/sale_draft_remove.php");}
        elseif(isset($_POST['pur_draft_remove']))           {include("purchase/purchase_draft_remove.php");}
        elseif(isset($_GET['sale_quotation_list']))         {include("sale/sale_quotation_list.php");}
        elseif(isset($_GET['sale_edit']))                   {include("sale/sale_edit.php");}
        elseif(isset($_GET['sales_details']))               {include("sales_details.php");}
        elseif(isset($_GET['sale_invoice_list']))           {include("sale/sale_invoice_list.php");}
        elseif(isset($_GET['sale_draft_list']))             {include("sale/sale_drafts.php");}
        elseif(isset($_GET['sale_summery']))                {include("sale_summery.php");}
        elseif(isset($_GET['sale_return_form']))            {include("sale/return_form.php");}
        elseif(isset($_GET['sale_return_submit']))          {include("sale/return_submit.php");}
        elseif(isset($_GET['sales_pay_submit']))            {include("sale/sales_pay_submit.php");}
        /*elseif(isset($_GET['sale_daily_report']))           {include("sale_daily_report.php");}
        elseif(isset($_GET['sale_daily_collection']))       {include("sale_daily_collection.php");}*/
        elseif(isset($_GET['sale_remove']))                 {include("sale/sale_remove.php");}
        elseif(isset($_GET['sale_quotation_Remove']))       {include("sale/sale_quotation_Remove.php");}
        elseif(isset($_GET['sell_return_report']))          {include("sale/sale_return_report.php");}
        elseif(isset($_GET['stock_moving_report']))         {include("inventory/stock_moving_report.php");}
        elseif(isset($_GET['stock_transaction']))           {include("inventory/stock_transaction.php");}
        elseif(isset($_GET['stock_valuation_report']))      {include("inventory/stock_valuation_report.php");}
        elseif(isset($_GET['sup_info']))                    {include("purchase/sup_info.php");}
        elseif(isset($_GET['trf_create_tr']))               {include("inventory/trf_create_tr.php");}
        elseif(isset($_GET['transfer_list']))               {include("inventory/transfer_list.php");}
        elseif(isset($_GET['transfer_edit']))               {include("inventory/transfer_edit.php");}
        elseif(isset($_GET['transfer_details']))            {include("inventory/transfer_details.php");}
        elseif(isset($_GET['transfer_prd_stock']))          {include("inventory/transfer_prd_stock.php");}
        elseif(isset($_GET['voucher_list']))                {include("finance/voucher_list.php");}
        elseif(isset($_GET['voucher_remove']))              {include("finance/voucher_remove.php");}
        elseif(isset($_GET['remove_voucher_details']))      {include("finance/remove_voucher_details.php");}
        elseif(isset($_GET['warrenty_list']))               {include("inventory/warrenty_list.php");}
        elseif(isset($_GET['specialvoucher']))              {include("finance/specialvoucher.php");}
        else{
            echo 's|';
            print_r($_REQUEST);
        }
    }
    else{
        echo 'e|Invalid login. Please login';
    }
?>