<?php
    define('SHWO_ALL_QUERY','No');//when not No then show all query
    //      define('SHWO_ALL_QUERY','Yes');//when not No then show all query

    include 'class.db.connection.php';

    class DB
    {
        private $general;
        private $con;

        private $site;
        function __construct(){
            //            $db = new DB_Class();
            $this->general  = new general();
            $this->con=$GLOBALS['connection'];
            $this->site     = new Site();
        }  
        public function update($table, $data, $where,$echo='No'){
            $count = count($data);$where_count = count($where);$sql = "UPDATE `".$table."` SET";
            $start = 0;
            foreach ($data as $k => $v){$start = $start + 1;if($start == $count){ $sql .= " `".$k."` = '".$v."'"; } else { $sql .= " `".$k."` = '".$v."', "; }
            }
            $sql .= " WHERE ";
            if($where_count == 1){ foreach($where as $m => $n) { $sql .= "`".$m."` = '".$this->esc($n)."'"; } }
            else{$x=0;foreach($where as $m=>$n){
                $x = $x + 1;if($x == $where_count){$sql.= "`".$m."`='".$this->esc($n)."'";}else{$sql.= "`".$m."`='".$this->esc($n)."' and ";}}}
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo $sql.'<br>';}
            $update = mysqli_query($this->con,$sql);
            if($update)return true;else return false;
        }
        public function insert($table,$data,$getId='',$echo='No'){
            $count = count($data);
            $sql = "INSERT INTO `".$table."` (";
            $start=0;
            foreach($data as $k=>$v){$start=$start+1;if($start==$count){$sql.= "`".$k."`";}else{$sql.="`".$k."`,";}}
            $sql.= ") value (";
            $number=0;
            foreach($data as $k=>$v){$number=$number+1;if($number==$count){$sql.="'".$this->esc($v)."'";}else{$sql.="'".$this->esc($v)."', ";}}
            $sql.= ")";if($echo!='No'||SHWO_ALL_QUERY!='No'){echo $sql.'<br>';}$insert=mysqli_query($this->con,$sql);
            if($echo!='No'||SHWO_ALL_QUERY!='No'){echo mysqli_error($this->con).'<br>';}
            if($insert){if($getId=='getId'){return mysqli_insert_id($this->con);}else{return true;}}else{return false;}
        }
        public function delete($table, $where,$echo = 'No'){
            $where_count = count($where);
            $sql = "DELETE FROM `".$table."` WHERE ";
            if($where_count == 1){foreach($where as $m => $n){$sql .= "`".$m."` = '".$this->esc($n)."'";}}
            else{$x = 0;foreach($where as $m => $n){$x = $x + 1;if($x == $where_count){$sql .= "`".$m."` = '".$this->esc($n)."'";} else {$sql .= "`".$m."` = '".$this->esc($n)."' and ";}}}
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo $sql.'<br>'; }
            $delete = mysqli_query($this->con,$sql);if($delete)return true;else return false;
        }
        public function esc($string){
            if(SHOW_ERROR_LINE=='Yes'){if(is_array($string)){print_r($string);}}
            return mysqli_real_escape_string($this->con,$string);}
        public function get_data($tableName, $where, $wherevalue, $rowname,$echo = 'No'){
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){
                echo "SELECT * FROM $tableName WHERE $where = '$wherevalue'<br>";
            }
            $sql = mysqli_query($this->con,"SELECT * FROM $tableName WHERE $where = '$wherevalue'");
            $row = mysqli_fetch_assoc($sql);
            return $row["$rowname"];
        }
        public function getData($tableName, $where, $rowname,$echo = 'No'){
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){
                echo "SELECT * FROM $tableName $where '<br>";
            }
            $sql = mysqli_query($this->con,"SELECT * FROM $tableName $where");
            $row = mysqli_fetch_assoc($sql);
            return $row["$rowname"];
        }
        public function get_rowData($tableName, $where, $wherevalue,$echo='No'){
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){
                echo "SELECT * FROM $tableName WHERE $where = '$wherevalue'<br>";   
            }
            $sql = mysqli_query($this->con,"SELECT * FROM $tableName WHERE $where = '$wherevalue'");
            return $row = mysqli_fetch_assoc($sql);

        }
        public function getRowData($tableName,$where,$echo='No'){
            $sql = mysqli_query($this->con,"SELECT * FROM $tableName $where");
            if($echo !='No'||SHWO_ALL_QUERY!='No'){
                echo "SELECT * FROM $tableName $where<br>";
            }
            return $row = mysqli_fetch_assoc($sql);
        }
        public function spSelectAll($table,$where,$whereValue,$fields='*', $echo = 'No'){return $this->selectAll($table,"where `".$where."`='".$whereValue."'",$fields,$echo);}
        public function fetchQuery($query,$echo = 'No'){
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo '<pre>'.$query.'</pre>';}
            $result = array();
            $all = mysqli_query($this->con,$query);
            while($table= mysqli_fetch_assoc($all)){$result[] = $table;}
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo mysqli_error($this->con).'<br>';}
            return $result;
        }
        public function selectAll($table, $where='', $fields='*', $echo = 'No'){
            $result = array();
            $data = $this->esc($table);
            if($fields == ''){$fields = '*';}
            //            if($echo == 'No'){
            $query = "SELECT ".$fields." FROM $data $where";
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo $query.'<br>';}
            $all = mysqli_query($this->con,$query);
            while($table= mysqli_fetch_assoc($all)){$result[] = $table;}
            if($echo != 'No'||SHWO_ALL_QUERY!='No'){echo mysqli_error($this->con).'<br>';}
            return $result;
        }
        public function check_available($table, $where ){
            $total = $this->selectAll($table,$where);$count = count($total);
            //echo "SELECT * FROM $table   $where<br>"; print_r($total); echo '<br>'.$count;
            if($count>0){return false;}else{return true;}
        }
        public function statusChance($table, $id, $whereFild, $where){
            // $tbl = 'tbl'.$table;

            mysqli_query($this->con,"UPDATE `$table` SET `status` = $id WHERE `$whereFild` = $where");
        }
        public function login($userLogin){
            $thisUser = $this->get_rowData($this->general->table(5),'username',$userLogin);
            if(empty($thisUser)){
                unset($_SESSION['halfuser']);
                header('location: '.$this->general->stting->url);
                exit();

            }
        }
        public function orderIncrement($tbl,$tIndex,$where=''){
            $order = mysqli_fetch_array(mysqli_query($this->con,"select max(".$tIndex.") from ".$tbl.' '.$where));
            //            echo "select max(".$tIndex.") from ".$tbl.' '.$where;
            $cOrder = intval($order[0])+1;
            return $cOrder;
        }
        public function dragNdropOrder($table,$no,$where=''){
            $id         = $this->site->tableOrdArray[$no]['id'];
            $order      = $this->site->tableOrdArray[$no]['order'];
            $title      = $this->site->tableOrdArray[$no]['title'];
            $mainArray  = $this->selectAll($this->general->table($table),$where.' order by '.$order);
        ?>
        <!--<script type="text/javascript" src="<?=URL?>/js/jquery-ui-1.7.1.custom.min.js"></script>-->
        <style type="text/css">
            #contentWrap {
                width: 700px;
                margin: 0 auto;
                height: auto;
                overflow: hidden;
            }
            #contentTop {
                width: 600px;
                padding: 10px;
                margin-left: 30px;
            }
            #contentLeft {
                float: left;
                width:100%;
            }
            #contentLeft li {
                background: url("images/left-meny.png") repeat-y scroll left top rgba(0, 0, 0, 0);
                border: 1px solid #CCCCCC;
                color: #0E0E0E;
                list-style: none outside none;
                margin: 0 0 4px;
                padding: 10px 0 10px 18px;
            }
            #contentLeft li:hover{
                cursor: move;
            }    
        </style>
        <script type="text/javascript">
            $(document).ready(function(){                    
                $(function() {
                    $("#contentLeft ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
                        var order = $(this).sortable("serialize") + '&hs_ord=ord&actn=<?=$table?>&trg=<?=$no?>'; 
                        $.post("ajax/operation.php", order, function(theResponse){
                            //                            alert(theResponse);
                        });                                                              
                        }                                  
                    });
                });

            });    
        </script>
        <div id="contentWrap">
            <div id="contentLeft">
                <ul>
                    <?php
                        foreach($mainArray as $h){
                        ?>
                        <li id="recordsArray_<?=$h[$id]?>"><?=$h[$order] . " ) " . $h[$title]?></li>
                        <?php } ?>
                </ul>
            </div>

        </div>
        <?php
        }
        /**
        * Set the block dimensions accounting for page breaks and page/column fitting
        * @param $table (string) database table name
        * @param $inputName (string) select tag name and id
        * @param $columnID (string) table colum id which set in option value
        * @param $columnTitle (string) table colum title which show in option
        * @param $currentValue (string) value will be selected
        * @param $inputClassName (string) select tag class name
        * @param $required (string) deafult No. Possible value are  No,y
        * @param $script (string) deafult n. Which embed in select tag Possible value any string 
        * @param $haveSelect (string) deafult ''. have option select. Possible value any '',n. when !=n or !='' then first select option of that text
        * @return no return
        */
        public function dropdownInput
        ($table,$inputName,$columnID,$columnTitle,$currentValue='',$inputClassName='',$required='No',$script='n',$haveSelect='')
        {
        ?>
        <select name="<?=$inputName?>" id="<?=$inputName?>" class="<?=$inputClassName?>" <?=($required=='y')?'required':''?> <?=($script!='n')?$script:''?> >
            <?php
                if($haveSelect!='n'){
                    if($haveSelect==''){
                    ?>
                    <option value="">Select</option>
                    <?php
                    }
                    else{
                    ?>
                    <option value=""><?=$haveSelect?></option>
                    <?php
                    }
                }
                $inputs= $this->selectAll($this->general->table($table),'where IsActive=1 order by '.$columnTitle);
                foreach($inputs as $i){
                ?>
                <option value="<?=$i[$columnID]?>" <?=$this->general->selected($currentValue,$i[$columnID])?>><?=$i[$columnTitle]?></option>
                <?php
                }
            ?>
        </select>
        <?php
        }
        public function dropdownInputB
        ($table,$inputName,$columnID,$columnTitle,$currentValue='',$inputClassName='',$required='No',$script='n',$haveSelect='')
        {
        ?>
        <select name="<?=$inputName?>" id="<?=$inputName?>" class="<?=$inputClassName?>" <?=($required=='y')?'required':''?> <?=($script!='n')?$script:''?> >
            <?php
                if($haveSelect!='n'){
                    if($haveSelect==''){
                    ?>
                    <option value="">All Brand</option>
                    <?php
                    }
                    else{
                    ?>
                    <option value=""><?=$haveSelect?></option>
                    <?php
                    }
                }
                $inputs= $this->selectAll($this->general->table($table),'where IsActive=1 order by '.$columnTitle);
                foreach($inputs as $i){
                ?>
                <option value="<?=$i[$columnID]?>" <?=$this->general->selected($currentValue,$i[$columnID])?>><?=$i[$columnTitle]?></option>
                <?php
                }
            ?>
        </select>
        <?php
        }
        public function settingsValue($key){
            $settings = $this->get_data($this->general->table(9),'sKey',$key,'sValue');return $settings;
        }
        public function settingsByOption($key){
            $settings = $this->selectAll($this->general->table(9),"where IsActive=1 and sKey='".$key."'");
            foreach($settings as $s){
            ?>
            <option value="<?=$s['sCode']?>"><?=$s['sValue']?></option>
            <?php
            }
        }
        public function settingsUpdate($value,$key){
            $data = array(
                'sValue' => $value
            );
            $where = array(
                'sKey' => $key
            );
            $this->update($this->general->table(9),$data,$where);
        }
        public function runQuery($query,$echo = 'No',&$jArray=array()){
            if(($echo != 'No'||SHWO_ALL_QUERY!='No')&&$echo!='array'){echo '<pre>'.$query.'</pre>';}
            $all = mysqli_query($this->con,$query);
            if($echo=='array'){$jArray[__LINE__][]=$query.' error='.mysqli_error($this->con);}
            if(mysqli_error($this->con)!=''){
                $backtrace = debug_backtrace();
                if($echo=='array'){
                    $jArray[__LINE__]=$backtrace;
                }
                textFileWrite(array('backtrace'=>date('d-m-Y h:i:s').' - '. json_encode($backtrace),'query'=>$query,'SQL Query error. '.mysqli_error($this->con)));
            }
            if($echo=='array'){
                $jArray[__LINE__]=$query.' error='.mysqli_error($this->con);
            }

            if(($echo != 'No'||SHWO_ALL_QUERY!='No')&&$echo!='array'){echo '<pre>'.mysqli_error($this->con).'</pre>';}
            else{return $all;}
        }

        public function checkRole($perId,$type='p',$bID='all'){
            if(USER_ROLE_TYPE==SUPERADMIN_USER){return true;}
            else{
                return false;
                if($type=='m'){
                    $md = $this->get_data($this->general->table(1),'cmID',$perId,'IsActive');
                    if($md==1){
                        $p = $this->getRowData($this->general->table(29),'where uID='.UID.' and cmID='.$perId);
                        if(!empty($p)){return true;}
                        else{return false;}
                    }else{return false;}
                }
                else{
                    $cmId = $this->get_data($this->general->table(19),'perID',$perId,'cmId');
                    if(!empty($cmId)){
                        $p = $this->getRowData($this->general->table(21),'where uID='.UID.' and perID='.$perId);
                        if(!empty($p)){return true;}else{return false;}
                    }else{return true;}
                }
            }
        }
        /**
        * This method return user access.<br />
        * @param $perID (int) permission number which provide module permission page.
        * @param $bID (string) branch id or for all branch. Possible values are:any or empty string (For any branch),Int number (Specic branch),all (for check all branch),bID: For return allowed branch id</li></ul>
        * @return bool whern $bID!=bID else array(list id of branch)
        */
        public function permission($perID,$bID='any'){
            if($bID=='any'){
                if(USER_ROLE_TYPE==SUPERADMIN_USER)return true;
                $p = $this->selectAll($this->general->table(21),'where uID='.UID.' and perID='.$perID,'count(bID) as total');
                $p=$p[0]['total'];
                if($p>0){return true;}else{return false;}
            }
            if($bID=='all'){
                if(USER_ROLE_TYPE==SUPERADMIN_USER)return true;
                $p = $this->selectAll($this->general->table(21),'where uID='.UID.' and perID='.$perID,'count(bID) as total');
                $p=$p[0]['total'];
                if($p==TOTAL_BRANCH){return true;}else{return false;}
            }
            elseif($bID=='bID'){
                if(USER_ROLE_TYPE==SUPERADMIN_USER){$p = $this->selectAll($this->general->table(39),'where IsActive=1','bID');}
                else{$p = $this->selectAll($this->general->table(21),'where uID='.UID.' and perID='.$perID,'bID');}
                $r=array();
                foreach($p as $d){$r[$d['bID']]=$d['bID'];}
                return $r;
            }
            else{
                if(USER_ROLE_TYPE==SUPERADMIN_USER)return true;
                $bID=intval($bID);
                $p=$this->getRowData($this->general->table(21),'where uID='.UID.' and perID='.$perID.' and bID='.$bID);
                if(!empty($p)){return true;}else{return false;}
            }
        }
        /**
        * This method return user access.<br />
        * @param $perID (int) module number which provide module permission page.
        * @param $bID (string) branch id or for all branch. Possible values are:1:-"any" or "empty" string: For Any branch, 2:-"Int number" for Specic branch,3:-"bID": For return allowed branch id,4:-"all" for all branch
        * @return bool whern $bID!=bID else array(list id of branch)
        */
        public function modulePermission($cmID,$bID='any'){
            $md = $this->get_data($this->general->table(1),'cmID',$cmID,'IsActive');
            if($md==1){
                if($bID=='any'){
                    if(USER_ROLE_TYPE==SUPERADMIN_USER){return true;}
                    $p = $this->selectAll($this->general->table(29),'where uID='.UID.' and cmID='.$cmID,'count(cmID) as total');
                    $p=$p[0]['total'];
                    if($p>0){return true;}else{return false;}
                }
                elseif($bID=='all'){
                    if(USER_ROLE_TYPE==SUPERADMIN_USER){return true;}
                    $p = $this->selectAll($this->general->table(29),'where uID='.UID.' and cmID='.$cmID,'count(cmID) as total');
                    $p=$p[0]['total'];
                    if($p==TOTAL_BRANCH){return true;}else{return false;}
                }
                elseif($bID=='bID'){
                    if(USER_ROLE_TYPE==SUPERADMIN_USER){
                        $p = $this->selectAll($this->general->table(39),'where IsActive=1','bID');
                    }
                    else{
                        $p = $this->selectAll($this->general->table(29),'where uID='.UID.' and cmID='.$cmID,'bID');
                    }
                    $r=array();
                    foreach($p as $d){$r[$d['bID']]=$d['bID'];}
                    return $r;
                }
                else{
                    if(USER_ROLE_TYPE==SUPERADMIN_USER){return true;}
                    $bID=intval($bID);
                    $p = $this->getRowData($this->general->table(29),'where uID='.UID.' and cmID='.$cmID.' and bID='.$bID);
                    if(!empty($p)){return true;}
                    else{return false;}
                }
            }else{return false;}
        }
        public function maxID($table,$id){
            $mi=$this->selectAll($table,'','max('.$id.') as maxID');
            return intval(@$mi[0]['maxID']);
        }
        public function transactionStart(){mysqli_query($this->con, 'SET AUTOCOMMIT=0;');mysqli_query($this->con, 'START TRANSACTION;');return true;}
    }
?>
