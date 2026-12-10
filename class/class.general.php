<?php
    class General
    {
        public function table($no){
            $tbl_1  = 'cor_module';                     $tbl_2  = 'companyinfo';
            $tbl_3  = 'brands';                         $tbl_4  = 'countries';
            $tbl_5  = 'citys';                          $tbl_6  = 'supplier';
            $tbl_7  = 'product_category';               $tbl_8  = 'productlist';
            $tbl_9  = 'adjust_note';                    $tbl_10 = 'colors';
            $tbl_11 = 'carton_unit';                    $tbl_12 = 'weight_unit';
            $tbl_13 = 'stock';                          $tbl_14 = 'product_unit_cost_log';
            $tbl_15 = 'purchase';                       $tbl_16 = 'purchase_details';
            $tbl_17 = 'useraccount';                    $tbl_18 = 'user_login_session';
            $tbl_19 = 'permissions';                    $tbl_20 = 'role';
            $tbl_21 = 'role_permission';                $tbl_22 = 'customer';
            $tbl_23 = 'pricetable';                     $tbl_24 = 'pricehistory';
            $tbl_25 = 'dep_media';                      $tbl_26 = 'cus_deposit';
            $tbl_27 = 'transactions';                   $tbl_28 = 'cus_ballance_log';
            $tbl_29 = 'cor_module_permissions';         $tbl_30 = 'sale';
            $tbl_31 = 'sale_details';                   $tbl_32 = 'sale_payment_log';
            $tbl_33 = 'stock_log';                      $tbl_34 = 'sale_return';
            $tbl_35 = 'sale_return_details';            $tbl_36 = 'purchase_return_details';
            $tbl_37 = 'cus_deposit_return';             $tbl_38 = 'purchase_return';
            $tbl_39 = 'branch';                         $tbl_40 = 'cus_category';
            $tbl_41 = 'price_category';                 $tbl_42 = 'product_transfer';
            $tbl_43 = 'product_transfer_details';       $tbl_44 = 'remarks';
            $tbl_45 = 'draft_purchase';                 $tbl_46 = 'draft_purchase_details';
            $tbl_47 = 'draft_sale';                     $tbl_48 = 'draft_sale_details';
            $tbl_49 = 'sale_quotation';                 $tbl_50 = 'sale_quotation_details';
            $tbl_51 = 'stock_reserve';                  $tbl_52 = 'stock_reserve_details';
            $tbl_53 = 'stock_reserve_details_log';      $tbl_54 = 'product_warranty';
            $tbl_55 = 'delivery';                       $tbl_56 = 'delivery_details';
            $tbl_57 = 'delivery_serial';                $tbl_58 = 'json_data';

            $tbl_59 = 'acc_voucher_entry';              $tbl_60 = 'acc_ledger_entry';
            $tbl_61 = 'acc_master_account';             $tbl_62 = 'acc_charts_accounts';
            $tbl_63 = 'draft_sale_prd_serial';          $tbl_64 = 'acc_ledger';
            $tbl_65 = 'acc_voucher_category';           $tbl_66 = 'acc_settings';
            $tbl_67 = 'acc_payment_mode';               $tbl_68 = 'acc_pm_rel';
            $tbl_69 = 'acc_draft_voucher_entry';        $tbl_70 = 'acc_draft_ledger_entry';
            $tbl_71 = 'acc_cheque_n_advance';           $tbl_72 = '';
            $tbl_73 = 'product_requisition';            $tbl_74 = 'product_requisition_details';
            $tbl_75 = 'history_column';                 $tbl_76 = 'input_history';  
        
            $tbl_99 = 'v_delivery_list';                $tbl_100= 'v_delivery_details';
            $tbl_101= 'v_productlist';                  $tbl_102= 'v_brand_cat_relation';
            $tbl_103= 'v_customer';                     $tbl_104= 'v_supplier';
            $tbl_105= 'v_purchase_details';             $tbl_106= 'v_sales_details';
            $tbl_107= 'v_draft_purchase_details';       $tbl_108= 'v_draft_sales_details';
            $tbl_109= 'v_sale_quotation_details';       $tbl_110= 'v_adjust_note';
            $tbl_111= 'v_reserve_details';              $tbl_112= 'v_product_requisition_details';
            $tbl_113= 'v_role_permission';              $tbl_114= 'acc_exp_acc';
            $tbl_115= 'acc_exp_acc_ledgers';            $tbl_116= 'v_acc_recivable_help';
            $tbl_121= 'v_acc_charts_accounts';          $tbl_122= 'v_acc_ledger_group';
            $tbl_123= 'v_acc_ledger';                   $tbl_124= 'v_acc_ledger_statment';
            $tbl_125= 'v_acc_ledger_entry';             $tbl_126= 'v_acc_draft_ledger_entry';
            $tbl_150= 'delete_acc_voucher_entry';       $tbl_151= 'delete_acc_ledger_entry';
            $tbl_152= 'delete_sale';                    $tbl_153= 'delete_sale_details';
            $tbl_154= 'delete_purchase';                $tbl_155= 'delete_purchase_details';
            $tbl = 'tbl_'.$no;
            return ${$tbl};
        }
        public function arrayIndexChange(&$array,$arrayIndex){
            $return = array();
            if(is_array($array)){
                foreach($array as $a){
                    $return[$a[$arrayIndex]]=$a;
                }
            }
            $array=$return;
            return $return;
        }
        public function ArrayTowDimensionalKeySearch($array,$value){
            $r='false';
            foreach($array as $k=>$v){
                if(in_array($value,$v)){$r=$k;break;}
            }
            return $r;
        }
        public function ArrayTowDimensionalOrderSet(&$array){$i=0;foreach($array as $k=>$v){$array[$k]['cOrder']=$i;$i++;}}

        //array_sort_by_column($allPurchases, 'ccTitle',SORT_DESC);
        public function arraySortByColumn(&$arr, $col, $dir = SORT_ASC) {
            $sort_col = array();
            foreach ($arr as $key=> $row){$sort_col[$key]=$row[$col];}
            array_multisort($sort_col, $dir, $arr);
        }
        public function arrayValueIntval(&$array){
            $intArray = array();
            foreach($array as $k=>$a){
                if(!is_array($a)){$intArray[$k]=intval($a);}
                else{$this->arrayValueIntval($a);}
            }
            $array=$intArray;
        }
        public function breadcrumb($data,$extraHtml=''){
        ?>
        <div class="col-lg-13 header_bred">
            <ul class="breadcrumb">
                <li><a href="<?=URL?>">Home</a></li>
                <?php
                    foreach($data as $d=>$key){
                        if($d == 1){
                        ?>
                        <li class="active"><?=$key?></li>
                        <?php
                        }
                        else{
                        ?>
                        <li><a href="<?=$d?>"><?=$key?></a></li>
                        <?php
                        }
                    }    
                ?>
                <li></li>
            </ul>
            <div style="float: right;"><?=$extraHtml?></div>
        </div>
        <?php             
        }
        public function make_url($requestUrl){
            return $url=strtolower(preg_replace('#[^\w-]#',"",str_ireplace(' ', '_',trim($requestUrl))));
        }
        public function make_future_timestamp($day,$timestamp){return strtotime("+$day day", $timestamp);}
        public function make_date($timestamp,$st='',$y_m_d='',$time='') {
            if($timestamp==''){return '';}
            else{
                if($st){
                    if($st== 'time'){
                        return $date=date('d-m-Y: h:i:s A', $timestamp);
                    }
                    elseif($st == 'y_m_d'){
                        return $date=date('y-m-d', $timestamp);
                    }
                    elseif($st == 'm_d_y'){
                        return $date=date('m/d/Y', $timestamp);
                    }
                    elseif($st == 'd/m/y'){
                        return $date=date('m/d/Y', $timestamp);
                    }
                    else{
                        return $date=date('d-m-Y', $timestamp);
                    }
                }
                else{
                    return $date=date('d-M-Y', $timestamp);
                }
            }
        }
        public function make_date_difference($start, $end){
            $diff=$start - $end;
            //return $diff;
            return round($diff / 86400);
        }
        public function timestampDate($startTime,$endTime){
            if($startTime<$endTime){

            }
            else{return false;}
        }
        public function makeTimestampToDate($time){
            $time   = date('d-m-Y', $time);
            $time   = strtotime($time);
            return $this->make_future_timestamp(1,$time);
        }
        public function checked($valu1,$value2='myNameisSalam'){
            if($value2 == 'myNameisSalam'){
                if($valu1 == 1){
                    $return = 'checked="checked"';
                }
                else{
                    $return = '';
                }
            }
            else{
                if(!is_array($valu1)){
                    if($valu1 == $value2){
                        $return = 'checked="checked"';
                        //echo $value.'-'.$value;
                    }
                    else{
                        //echo $value.'-'.$value;
                        $return = '';
                    }
                }
                else{
                    if(in_array($value2,$valu1)){
                        $return = 'checked="checked"';
                    }
                    else{
                        $return = '';
                    } 
                }
            }
            return $return;
        }
        public function selected($valu1,$value2){
            if(!is_array($valu1)){
                if($valu1 == $value2){
                    $return = 'selected="selected"';
                }
                else{
                    $return = '';
                }
            }
            else{
                if(in_array($value2,$valu1)){
                    $return = 'selected="selected"';
                }
                else{
                    $return = '';
                }
            }
            return $return;

        }
        public function content_show($content,$rn='no'){
            $content = html_entity_decode(stripcslashes($content));
            $content=preg_replace('/\s+/', ' ', $content);
            if($rn=='br'){
                $content = str_ireplace("\r\n",'<br>',$content);
            }
            return $content;
            // my mind out why return there. but it's work.
            $cont =
            str_ireplace('\r\n','',
                str_ireplace('\\','',
                    str_ireplace('"&quot;','"',
                        str_ireplace('&quot;"','"',
                            str_ireplace('\"','',$content)))));

            $cont =
            str_ireplace('"&quot;','"',
                str_ireplace('&quot;"','"',$cont));
            $cont=preg_replace('/\s+/', '', $cont);
            return $cont;
        }
        public function arrayContentShow(&$v) {
            $data = $v;
            $output = array();
            if(is_array($data)) {foreach($data as $k=>$d) {$output[$k] = $this->arrayContentShow($d);}}
            else{$output = $this->content_show($data);}
            $v = $output;
            return $v;
        }
        public function arrayTabRemove(&$v) {
            $data = $v;
            $output = array();
            if(is_array($data)) {foreach($data as $k=>$d) {$output[$k] = $this->arrayTabRemove($d);}}
            else{
                $output=preg_replace('/\s+/', ' ',$data);
            }
            $v = $output;
            return $v;
        }
        public function redirect($url,$message=''){
            if($message!=''){
                if(!is_array($message)){$a=func_get_args();$n=func_num_args();$m=array();for($i=1;$i<$n;$i++){$m[]=$a[$i];}}else{$m=$message;}
                SetMessage($m);
            }
            header('location:'.$url);exit();
        }
        public function pagination_init_customQuery($query,$rowPerPage, $currentPage){ 
            $numbers         = mysqli_query($GLOBALS['connection'],$query);
            $numRows         = mysqli_num_rows($numbers);
            $a['total']      = $numRows;
            $a['TotalPage']  =ceil($numRows / $rowPerPage);
            $a['currentPage']=intval($currentPage);

            if ($a['currentPage'] > $a['TotalPage'])
            {
                $a['currentPage']=$a['TotalPage'];
            }

            if ($a['currentPage'] < 1 || !$a['currentPage'])
            {
                $a['currentPage']=1;
            }

            $a['start']=($a['currentPage'] - 1) * $rowPerPage;
            $a['limit']=" LIMIT " . $a['start'] . ", " . $rowPerPage;

            if ($a['start'] < 1)
            {
                $a['start']=1;
            }
            else
            {
                $a['start']=$a['start'] + 1;
            }

            return $a;
        }
        public function pagination_init($table,$rowPerPage, $currentPage, $where = ''){ 
            $query           = "SELECT COUNT(*) FROM `$table` $where";
            $numbers         = mysqli_query($GLOBALS['connection'],$query);
            $totalrows       = mysqli_fetch_row($numbers);
            $numRows         = $totalrows[0];
            $a['total']      = $numRows;
            $a['TotalPage']  =ceil($numRows / $rowPerPage);
            $a['currentPage']=intval($currentPage);

            if ($a['currentPage'] > $a['TotalPage'])
            {
                $a['currentPage']=$a['TotalPage'];
            }

            if ($a['currentPage'] < 1 || !$a['currentPage'])
            {
                $a['currentPage']=1;
            }

            $a['start']=($a['currentPage'] - 1) * $rowPerPage;
            $a['limit']=" LIMIT " . $a['start'] . ", " . $rowPerPage;

            if ($a['start'] < 1)
            {
                $a['start']=1;
            }
            else
            {
                $a['start']=$a['start'] + 1;
            }

            return $a;
        }
        public function pagination($currentPage,$totalPage, $pageLink,$class=''){
            if(is_array($pageLink)){
                $link   = $pageLink[0];
                $link2  = '?'.$pageLink[1];
            }
            else{
                $link = $pageLink;
                $link2 = '';
            }
            if($class == ''){
                $class = 'btn-box';
            }

            if ($currentPage > 1){
                $prvPage=$currentPage - 1;
                echo "<li><a class='".$class."' href='".$link."1".$link2."'> First </a></li> <li><a class='".$class."' href='$link$prvPage$link2'> Prev </a></li> ";
            }

            $range=3;

            for ($x=($currentPage - $range); $x < (($currentPage + $range) + 1); $x++){
                if (($x > 0) && ($x <= $totalPage)){
                    if ($x == $currentPage){
                        echo " <li><a class='".$class." active'>$x</a></li>  ";
                    }
                    else{
                        echo "<li><a class='".$class."' href='$link$x$link2'>$x</a></li>";
                    }
                }
            }

            if ($currentPage != $totalPage){
                $nextPage=$currentPage + 1;
                echo "<li><a class='".$class."' href='$link$nextPage$link2'> Next </a></li> <li><a class='".$class."' href='$link$totalPage$link2'> Last </a></li>";
            }
        }
        public function paginationAjax($currentPage,$totalPage, $script){
            $class='btn';
            if ($currentPage > 1){
                $prvPage=$currentPage - 1;
                $s=str_ireplace('SET_PAGE_NAME',1,$script);
                echo '
                <li>
                <span>
                <a class="'.$class.'" href="javascript:void();" onclick="'.$s.'"> First </a>
                </span>
                </li>';
                $s=str_ireplace('SET_PAGE_NAME',$prvPage,$script);
                echo '
                <li>
                <span>
                <a class="'.$class.'" href="javascript:void();"  onclick="'.$s.'"> Prev </a>
                </span>
                </li> ';
            }

            $range=3;

            for ($x=($currentPage - $range); $x < (($currentPage + $range) + 1); $x++){

                if (($x > 0) && ($x <= $totalPage)){
                    if ($x == $currentPage){
                        echo '<li class=current><span>'.$x.'</span></li>';
                    }
                    else{
                        $s=str_ireplace('SET_PAGE_NAME',$x,$script);
                        echo '<li><a class="'.$class.'" href="javascript:void()" onclick="'.$s.'">'.$x.'</a></li>';
                    }
                }
            }

            if ($currentPage < $totalPage){
                $nextPage=$currentPage + 1;
                $s=str_ireplace('SET_PAGE_NAME',$nextPage,$script);
                echo '<li><a class="'.$class.'" href="javascript:void();" onclick="'.$s.'"> Next </a></li>';
                $s=str_ireplace('SET_PAGE_NAME',$totalPage,$script);
                echo '<li><a class="'.$class.'" href="javascript:void();" onclick="'.$s.'"> Last </a></li>';
            }
        }
        public function word_limit($text, $limit=70){
            $explode = explode(' ',$text);
            $string  = '';
            if(count($explode)>$limit){
                $dots = '...';
                if(count($explode) <= $limit){
                    $dots = '';
                }
                for($i=0;$i<$limit;$i++){
                    $string .= $explode[$i]." ";
                }

                return $string.$dots;
            }
            else{
                return $text;
            }

        }
        public function onclickChangeBTN($id,$checkest=''){
        ?>
        <input type="checkbox"
            class="check_box" <?=$checkest?>
            onclick="actinact('<?=$id?>',this.checked);"
            id="act_<?=$id?>"
            name="act_<?=$id?>">
        <label for="act_<?=$id?>"></label>
        <?php
        }
        public function onclickChangeJavaScript($tbl,$name){
        ?>
        <script type="text/javascript">
            function actinact(pId,chekValue){
                var stch = '<?=$tbl?>';
                var name = '<?=$name?>';
                if(chekValue==true){var ch=1;}else{var ch=0;}
                if (window.XMLHttpRequest){xmlhttp=new XMLHttpRequest();}
                else{xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");}
                xmlhttp.onreadystatechange=function(){
                    if (xmlhttp.readyState==4 && xmlhttp.status==200){}
                }
                xmlhttp.open("GET","ajax/operation.php?stch="+stch+"&ch_id="+pId+'&action='+ch+'&name='+name,true);
                xmlhttp.send();
            }
        </script>
        <?php
        }
        public function remove_html($s, $l,$e='&hellip;',$isHTML = true){
            $s = trim($s);
            $e = (strlen(strip_tags($s)) > $l) ? $e : '';
            $i = 0;
            $tags = array();
            if($isHTML) {
                preg_match_all('/<[^>]+>([^<]*)/', $s, $m, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
                foreach($m as $o) {
                    if($o[0][1] - $i >= $l) {
                        break;                  
                    }
                    $t = substr(strtok($o[0][0], " \t\n\r\0\x0B>"), 1);
                    if($t[0] != '/') {
                        $tags[] = $t;                   
                    }
                    elseif(end($tags) == substr($t, 1)) {
                        array_pop($tags);                   
                    }
                    $i += $o[1][1] - $o[0][1];
                }
            }
            $output = substr($s, 0, $l = min(strlen($s), $l + $i)) . (count($tags = array_reverse($tags)) ? '</' . implode('></', $tags) . '>' : '') . $e;
            return $output;
        }
        public function percentage($percent,$percenNumber){$percent=floatval($percent);$percenNumber=floatval($percenNumber);$b=$percent*$percenNumber;$a=$b/100;return $a;}
        public function sorting($currentSby,$cOrd,$sby,$mUrl='No'){
            $url = '&sby='.$sby.'&ord=';
            if($currentSby == ''){
                if($mUrl!='No'){$url=$mUrl.$url;}
                $url .= 'a';
            }
            else{
                if($mUrl != 'No'){
                    if($currentSby==$sby){if($cOrd=='a'){$url.='d';}else{$url.= 'a';}}else{$url.= 'a';}
                    $url=$mUrl.$url;
                }
                else{$url.= $cOrd;}
            }
            return $url;
        }
        public function sortingFunction($fName,$sby,$cSby,$cOrd){
            if($sby==$cSby){if($cOrd=='a'){$ord='d';}else{$ord='a';}}else{$ord='a';}
            $r=$fName."('".$sby."','".$ord."')";
            return $r;
        }
        public function JSONsortingFunction($sby,$cSby,$cOrd){
            if($sby==$cSby){if($cOrd=='a'){$ord='d';}else{$ord='a';}}else{$ord='a';}
            return '[{"sb":"'.$sby.'","or":"'.$ord.'"}]';
        }
        public function sortingTh($txt,$fName,$sby,$cSby,$cOrd,$class=''){

        ?><th <?=($class=='')?'':'class="'.$class.'"'?>><a href="javascript:void();" onclick="<?php echo $this->sortingFunction($fName,$sby,$cSby,$cOrd)?>"><?=$txt?></a></th><?php
        }

        function searchOrder($sby,$ord,$sOrder){
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if(array_key_exists($sby,$sOrder)){
                $searchOrder=' order by '.$sOrder[$sby];
            }else{$searchOrder='';}
            if($searchOrder!='')$searchOrder.=' '.$orderBy;
            return $searchOrder;
        }
        public function search_result_show($searchValue,$result){
            return str_ireplace($searchValue,'<b>'.$searchValue.'</b>',$result);
        }
        public function searchQueryCreate($index,$column){
            $return=array();
            if(isset($_GET[$index])){
                $search=$_GET[$index];
                if(!empty($search)){
                    if(is_array($column)){
                        if($column['t']=='i'){
                            $return['q'] = $column['col']." = '".$search."'";
                        }else{
                            $return['q'] = $column." like '%".$search."%'";
                        }
                    }
                    else{
                        $return['q'] = $column." like '%".$search."%'";
                    }
                    $return['u'] = array($index,$search);
                }else{$return['q']='';$return['u']='';}
            }else{$return['q']='';$return['u']='';}
            return $return;
        }
        public function convert_number_to_words($number){
            //            $number=str_ireplace(',','',$number);
            $hyphen      = '-';
            $conjunction = ' and ';
            $separator   = ', ';
            $negative    = 'negative ';
            $decimal     = ' point ';
            $dictionary  = array(
                0                   => 'zero',
                1                   => 'one',
                2                   => 'two',
                3                   => 'three',
                4                   => 'four',
                5                   => 'five',
                6                   => 'six',
                7                   => 'seven',
                8                   => 'eight',
                9                   => 'nine',
                10                  => 'ten',
                11                  => 'eleven',
                12                  => 'twelve',
                13                  => 'thirteen',
                14                  => 'fourteen',
                15                  => 'fifteen',
                16                  => 'sixteen',
                17                  => 'seventeen',
                18                  => 'eighteen',
                19                  => 'nineteen',
                20                  => 'twenty',
                30                  => 'thirty',
                40                  => 'fourty',
                50                  => 'fifty',
                60                  => 'sixty',
                70                  => 'seventy',
                80                  => 'eighty',
                90                  => 'ninety',
                100                 => 'hundred',
                1000                => 'thousand',
                1000000             => 'million',
                1000000000          => 'billion',
                1000000000000       => 'trillion',
                1000000000000000    => 'quadrillion',
                1000000000000000000 => 'quintillion'
            );

            if (!is_numeric($number)) {return false;}

            if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
                // overflow
                trigger_error(
                    'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                    E_USER_WARNING
                );
                return false;
            }

            if ($number < 0) {
                return $negative . $this->convert_number_to_words(abs($number));
            }

            $string = $fraction = null;

            $d = explode('.',$number);if(isset($d[1])){if(intval($d[1])==0){$number=$d[0];}}

            if (strpos($number, '.') !== false) {
                list($number, $fraction) = explode('.', $number);
            }

            switch (true) {
                case $number < 21:
                    $string = $dictionary[$number];
                    break;
                case $number < 100:
                    $tens   = ((int) ($number / 10)) * 10;
                    $units  = $number % 10;
                    $string = $dictionary[$tens];
                    if ($units) {
                        $string .= $hyphen . $dictionary[$units];
                    }
                    break;
                case $number < 1000:
                    $hundreds  = $number / 100;
                    $remainder = $number % 100;
                    $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
                    if ($remainder) {
                        $string .= $conjunction .$this->convert_number_to_words($remainder);
                    }
                    break;
                default:
                    $baseUnit = pow(1000, floor(log($number, 1000)));
                    $numBaseUnits = (int) ($number / $baseUnit);
                    $remainder = $number % $baseUnit;
                    $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
                    if ($remainder) {
                        $string .= $remainder < 100 ? $conjunction : $separator;
                        $string .= $this->convert_number_to_words($remainder);
                    }
                    break;
            }

            if (null !== $fraction && is_numeric($fraction)) {
                $string .= $decimal;
                $words = array();
                foreach (str_split((string) $fraction) as $number) {
                    $words[] = $dictionary[$number];
                }
                $string .= implode(' ', $words);
            }
            $string=str_ireplace('Only.','',$string);
            if($string!='')$string.=' Only.';
            $string=str_ireplace('  ',' ',$string);

            return ucfirst($string);
        }
        public function tableScrolScript($clasName='',$tf='f'){
            if($clasName=='')$clasName='table_fixed_header';
        ?>
        <script type="text/javascript">
            $(document).ready(function() {
                $('.<?=$clasName?>').fixedHeaderTable({footer: true });
                $('.<?=$clasName?>').fixedHeaderTable('show', 700);
            });
        </script>
        <?php
        }
        public function getRatio($kotorJonno,$kotoDiba,$akonKotoAse){return (($kotoDiba*$akonKotoAse)/$kotorJonno);}
        public  function imageRation($originalWidth,$originalHeight,$targetWidth,$targetHeight){
            $ratio = $originalWidth / $originalHeight;
            if ($ratio < 1) {
                $targetWidth = $targetHeight * $ratio;
            } else {
                $targetHeight = $targetWidth / $ratio;
            }
            return array($targetWidth,$targetHeight);
        }
    }
?>