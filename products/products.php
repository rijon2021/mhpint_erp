<script type="text/javascript">
</script>
<?php
    $eStatus=$db->permission(4,'all');
    $aStatus=$db->permission(3,'all');
    $shInPrd=$db->permission(56,'all');
    if(isset($_GET['add'])){
        if($aStatus==false){$general->redirect($pUrl,array(52,'Product'));}
        $data = array($pUrl=>$rModule['cmTitle'],1=>'Add Product');$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $brand          =intval($_POST['brand']);
            $category       =intval($_POST['pc_category']);
            $name           =preg_replace('/\s+/', ' ',$_POST['itemName']);
            $prdCode        =$_POST['prd_code'];
            $model          =$_POST['model'];
            $color          =intval($_POST['color']);
            $part_no        =$_POST['part_no'];
            $c_unit         =intval($_POST['c_unit']);
            $taxable        =intval($_POST['taxable']);
            $stock_warning  =intval($_POST['stock_warning']);
            $warranty       =intval($_POST['warranty']);
            $description    =$_POST['description'];
            if($brand==0){SetMessage(32);$error=1;}
            if($category==0){SetMessage(33);$error=1;}
            if(empty($name)){SetMessage(34);$error=__LINE__;}
            if(!isset($error)){
                $data = array(
                    'brID'          => $brand,
                    'pcID'          => $category,
                    'pName'         => $name,
                    'prdCode'       => $prdCode,
                    'pPartNo'       => $part_no,
                    'cuID'          => $c_unit,
                    'pDescription'  => $description,
                    'pwID'          => $warranty,
                    'colorID'       => $color,
                    'pModelNo'      => $model,
                    'pTaxable'      => $taxable,
                    'pWarningAt'    => $stock_warning
                );
                $insert = $db->insert($general->table(8),$data);
                if($insert){$general->redirect($pUrl,35);}else{SetMessage(66);}
            }
        }
    ?>
    <h2 class="sub-header">Add Product</h2>
    <?php show_msg();?> 
    <div class="col-sm-5 pull-left">
        <form class="form-horizontal" role="form" method="POST">
            <table class="table table-bordered s_table" style="width:700px">
                <tr>
                    <td class="al_right">Brand :</td>
                    <td><?php $db->dropdownInput(3,'brand','brID','brTitle',@$_POST['brand'],'new_product_select search_select_drop','y');?></td>
                </tr>
                <tr>
                    <td class="al_right">Category : </td>
                    <td><?php $db->dropdownInput(7,'pc_category','pcID','pcTitle',@$_POST['pc_category'],'new_product_select search_select_drop','y');?></td>
                </tr>
                <tr>
                    <td class="al_right"><?=PRODUCT_NAME?> Name : </td>
                    <td>
                        <input type="text" value="<?=@$_POST['itemName']?>" id="prd_txt_input" class="new_product_text" name="itemName" required>
                        <script type="text/javascript">
                            $(document).on('keyup','#prd_txt_input',function(){product_entry_list();});
                            $(document).on('change','#prd_txt_input',function(){product_entry_list();});
                            function product_entry_list(){
                                var prd_name    = $('#prd_txt_input').val();
                                if(prd_name!=''){
                                    $('#temp_prd_info').html(loadingImage);
                                    jx.load('ajax/operation.php?product_entry_list='+prd_name,function(data){$('#temp_prd_info').html(data);});
                                }
                            }
                        </script>
                    </td>
                </tr>
                <tr>
                    <td class="al_right">Batch No: </td>
                    <td><input type="text" value="<?=@$_POST['prd_code']?>" class="new_product_text" name="prd_code"></td>
                </tr>
                <!--<tr>
                <td class="al_right">Model :</td>
                <td><input type="text" value="<?=@$_POST['model']?>" class="new_product_text" name="model"></td>
                </tr>
                <tr>
                <td class="al_right">Color : </td>
                <td>
                <select name="color" id="prd_color" class="new_product_select search_select_drop">
                <option value="">Select</option>
                <?php
                    $colors = $db->selectAll($general->table(10),'where IsActive=1 order by colorTitle');
                    $general->arrayContentShow($colors);
                    foreach($colors as $c){ ?><option value="<?=$c['colorID']?>"><?=$c['colorTitle']?></option><?php }
                ?>
                </select>
                </td>
                </tr>-->
                <tr>
                    <td class="al_right">UM :</td>
                    <td>
                        <select name="c_unit" style="width:100px;" class="search_select_drop">
                            <?php
                                $colors = $db->selectAll($general->table(11),'where IsActive=1 order by cuTitle');
                                $general->arrayContentShow($colors);
                                foreach($colors as $c){
                                ?><option value="<?=$c['cuID']?>" <?=$general->selected($c['cuID'],@$_POST['c_unit'])?>><?=$c['cuTitle']?></option><?php
                                }
                            ?>
                        </select>&nbsp; 
                        Pack size:
                        <select name="part_no" style="width:100px;" class="search_select_drop">
                            <option value="5s">5s</option>
                            <option value="10s">10s</option>
                            <option value="15s">15s</option>
                            <option value="20s">20s</option>
                            <option value="25s">25s</option>
                            <option value="28s">28s</option>
                            <option value="30s">30s</option>
                            <option value="100ml">100ml</option>
                            <option value="200ml">200ml</option>
                            <option value="450ml">450ml</option>
                            <option value="120ml">120gm</option>
                            <option value="500gm">500gm</option>
                        </select>

                    </td>
                </tr>
                <tr>
                    <td class="al_right">Warning at : </td>
                    <td><input type="text" <?=NUMERIC_INPUT?> value="" class="new_product_text" name="stock_warning"></td>
                </tr>
                <tr>
                    <td class="al_right" style="vertical-align:top">Description :</td>
                    <td><textarea name="description" rows="3" style="width: 244px;"><?=@$_POST['description']?></textarea></td>
                </tr>
                <!--<tr>
                <td class="al_right" style="vertical-align:top;">Taxable : </td>
                <td style="vertical-align:top;">
                <label class="radio-inline"><input type="radio" value="1" name="taxable">Yes</label>
                <label class="radio-inline"><input type="radio" value="0" checked="checked" name="taxable">No</label>
                </td>
                </tr>-->
                <!--<tr>
                <td class="al_right">Warranty :</td>
                <td><?php $db->dropdownInput(54,'warranty','pwID','pwTitle',@$_POST['warranty'],'new_product_select search_select_drop');?></td>
                </tr>-->
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="add" class="btn btn-info" value="Save"></td> 
                </tr>
            </table>
        </form>
    </div>
    <div class="col-lg-5 pull-right small_image" id="temp_prd_info"></div>
    <?php
    }
    elseif(isset($_GET['edit'])){
        if($eStatus==false){$general->redirect($pUrl,array(59,'Product'));}//edit
        $edit = intval($_GET['edit']);
        $p = $db->get_rowData($general->table(8),'pID',$edit);
        if(empty($p)){$general->redirect($pUrl,array(37,'product'));}
        $general->arrayContentShow($p);
        if(isset($_POST['edit'])){
            $brand          =intval($_POST['brand']);
            $category       =intval($_POST['pc_category']);
            $name           =preg_replace('/\s+/', ' ',$_POST['itemName']);
            $prdCode        =$_POST['prd_code'];
            $model          =$_POST['model'];
            $color          =intval($_POST['color']);
            $part_no        =$_POST['part_no'];
            $c_unit         =intval($_POST['c_unit']);
            $taxable        =intval($_POST['taxable']);
            $stock_warning  =intval($_POST['stock_warning']);
            $warranty       =intval($_POST['warranty']);
            $description    =$_POST['description'];
            if($brand==0){SetMessage(32);$error=1;}
            if($category==0){SetMessage(33);$error=1;}
            if(empty($name)){SetMessage(34);$error=__LINE__;}
            //            if(empty($part_no)){SetMessage(array(31,'Part no'));$error=__LINE__;}
            //            if(!empty($part_no)){
            //                if($db->check_available($general->table(8),"where pPartNo='".$part_no."' and pID!=".$edit)===false){SetMessage(113);$error=__LINE__;}
            //            }
            if(!isset($error)){
                $data = array(
                    'brID'          => $brand,
                    'pcID'          => $category,
                    'pName'         => $name,
                    'prdCode'       => $prdCode,
                    'pPartNo'       => $part_no,
                    'cuID'          => $c_unit,
                    'pDescription'  => $description,
                    'pwID'          => $warranty,
                    'colorID'       => $color,
                    'pModelNo'      => $model,
                    'pTaxable'      => $taxable,
                    'pWarningAt'    => $stock_warning
                );
                $where = array('pID'=>$edit);
                $update = $db->update($general->table(8),$data,$where);
                if($update){$general->redirect($pUrl,array(30,'Product'));}
                else{SetMessage(66);}
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$p['pName'],1=>'Edit');$general->breadcrumb($data);
    ?>
    <h2 class="sub-header"><?=PRODUCT_NAME?> edit</h2>
    <?php show_msg();?>

    <form class="form-horizontal" role="form" method="POST">




        <table class="table table-bordered s_table" style="width:700px">
            <tr>
                <td class="al_right">Brand :</td>
                <td><?php $db->dropdownInput(3,'brand','brID','brTitle',$p['brID'],'new_product_select search_select_drop','y');?></td>
            </tr>

            <tr>
                <td class="al_right">Category : </td>
                <td><?php $db->dropdownInput(7,'pc_category','pcID','pcTitle',$p['pcID'],'new_product_select search_select_drop','y');?></td>
            </tr>
            <tr>
                <td class="al_right"><?=PRODUCT_NAME?> Name : </td>
                <td>
                    <input type="text" class="new_product_text" value="<?=$p['pName']?>" name="itemName" required>
                </td>
            </tr>


            <tr>
                <td class="al_right"><?=PRODUCT_NAME?> ID : </td>
                <td><input type="text" class="new_product_text" value="<?=$p['prdCode']?>" name="prd_code"></td>

            </tr>
            <!-- <tr>
            <td class="al_right">Model :</td>
            <td><input type="text" class="new_product_text" name="model" value="<?=$p['pModelNo']?>"></td>
            </tr>
            <tr>
            <td class="al_right">Color : </td>
            <td>
            <select name="color" class="new_product_select search_select_drop">
            <option value="">Select</option>
            <?php
                $colors = $db->selectAll($general->table(10),'where IsActive=1 order by colorTitle');
                $general->arrayContentShow($colors);
                foreach($colors as $c){
                ?>
                <option value="<?=$c['colorID']?>" <?=$general->selected($c['colorID'],$p['colorID'])?>><?=$c['colorTitle']?></option>
                <?php
                }
            ?>
            </select>
            </td>
            </tr>-->
            <tr>
                <td class="al_right">UM :</td>
                <td>
                    <select name="c_unit" style="width:100px;" class="search_select_drop">
                        <?php
                            $colors = $db->selectAll($general->table(11),'where IsActive=1 order by cuTitle');
                            $general->arrayContentShow($colors);
                            foreach($colors as $c){
                            ?><option value="<?=$c['cuID']?>" <?=$general->selected($c['cuID'],$p['cuID'])?>><?=$c['cuTitle']?></option><?php
                            }
                        ?>
                    </select>&nbsp; 
                    Pack size:
                    <select name="part_no" style="width:100px;" class="search_select_drop">
                        <option <?php if($p['pPartNo']=='5s'){?> selected<?php } ?> value="5s">5s</option>
                        <option <?php if($p['pPartNo']=='10s'){?> selected<?php } ?> value="10s">10s</option>
                        <option <?php if($p['pPartNo']=='15s'){?> selected<?php } ?> value="15s">15s</option>
                        <option <?php if($p['pPartNo']=='20s'){?> selected<?php } ?> value="20s">20s</option>
                        <option <?php if($p['pPartNo']=='25s'){?> selected<?php } ?> value="25s">25s</option>
                        <option <?php if($p['pPartNo']=='28s'){?> selected<?php } ?> value="28s">28s</option>
                        <option <?php if($p['pPartNo']=='30s'){?> selected<?php } ?> value="30s">30s</option>
                        <option <?php if($p['pPartNo']=='100ml'){?> selected<?php } ?> value="100ml">100ml</option>
                        <option  <?php if($p['pPartNo']=='120ml'){?> selected<?php } ?> value="120ml">120ml</option>
                        <option <?php if($p['pPartNo']=='200ml'){?> selected<?php } ?> value="200ml">200ml</option>
                        <option  <?php if($p['pPartNo']=='120gm'){?> selected<?php } ?> value="120gm">120gm</option>
                        <option <?php if($p['pPartNo']=='500gm'){?> selected<?php } ?> value="500gm">500gm</option>
                    </select>

                </td>
            </tr>
            <!--            <tr>
            <td class="al_right">Part No : </td>
            <td>
            <input type="text" name="part_no"  style="width:100px;" value="<?=$p['pPartNo']?>">
            &nbsp; &nbsp; &nbsp;
            UM :
            <select name="c_unit" class="width100 search_select_drop">
            <option value="">Select</option>
            <?php
                $colors = $db->selectAll($general->table(11),'where IsActive=1 order by cuTitle');
                $general->arrayContentShow($colors);
                foreach($colors as $c){
                ?>
                <option value="<?=$c['cuID']?>" <?=$general->selected($c['cuID'],$p['cuID'])?>><?=$c['cuTitle']?></option>
                <?php
                }
            ?>
            </select>
            </td>
            </tr>-->
            <tr>
                <td class="al_right">Warning at : </td>
                <td><input type="number" class="new_product_text" name="stock_warning" value="<?=$p['pWarningAt']?>"></td>
            </tr>
            <tr>
                <td class="al_right" style="vertical-align:top">Description :</td>
                <td><textarea name="description" rows="3" style="width: 244px;"><?=$p['pDescription']?></textarea></td>
            </tr>
            <!--  <tr>
            <td class="al_right" style="vertical-align:top;">Taxable : </td>
            <td style="vertical-align:top;">
            <label class="radio-inline">
            <input type="radio" value="1" <?=$general->checked(1,$p['pTaxable'])?> name="taxable">Yes
            </label>
            <label class="radio-inline">
            <input type="radio" value="0" <?=$general->checked(0,$p['pTaxable'])?> name="taxable">No
            </label>
            </td>
            </tr>
            <tr>
            <td class="al_right">Warranty :</td>
            <td><?php $db->dropdownInput(54,'warranty','pwID','pwTitle',@$p['pwID'],'new_product_select search_select_drop');?></td>
            </tr>-->
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" name="edit" class="btn btn-success" value="Update"></td> 
            </tr>
        </table>
    </form>
    <?php
    }
    elseif(isset($_GET['order'])){
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>'Rearrange');$general->breadcrumb($data);
        $db->dragNdropOrder(8,4,'where IsActive=1');
    }
    else{
        $ordStatus = $db->permission(75);
        if(isset($_GET['inactives_prd'])){
            $tu='';
            $tg='&inactives_prd=1';
            $tt='Active Products';
            $tn='Inactive Products';
        }
        else{
            $tt='Inactive Products';
            $tn='Active Products';
            $tu='&inactives_prd=1';
            $tg='';
        }
        $nLink = array();
        $addBtn='';
        if($aStatus==true){$addBtn.= '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add product</button></a>';}
        if($ordStatus==true){$addBtn.= '<a href="'.$pUrl.'&order"><button type="button" class="btn btn-default">Custom Order</button></a>';}
        if(!empty($shInPrd)){$addBtn.='&nbsp;&nbsp;<a href="'.$pUrl.$tu.'" class="btn btn-default">'.$tt.'</a>';}
        $data = array($pUrl=>$rModule['cmTitle'],1=>$tn);$general->breadcrumb($data,$addBtn);

        if(isset($_GET['sby'])){
            $sby = $_GET['sby'];
            $ord = @$_GET['ord'];
            if($ord!=''){if($ord=='a'){$orderBy='asc';}else{$orderBy='desc';}}else{$orderBy='asc';}
            if($sby=='sb_br'){$searchOrder = ' order by brTitle '.$orderBy;}
            elseif($sby=='sb_ct'){$searchOrder = ' order by PcTitle '.$orderBy;}
            elseif($sby=='sb_pc'){$searchOrder = ' order by prdCode '.$orderBy;}
            elseif($sby=='sb_pr'){$searchOrder = ' order by pPartNo '.$orderBy;}
            elseif($sby=='sb_pn'){$searchOrder = ' order by pName '.$orderBy;}
            else{$searchOrder=' order by pcOrder,pName asc';}
        }
        else{
            $searchOrder=' order by pcOrder,pName asc';
            $sby='';
            $ord='';
        }
        if(isset($_GET['s'])){
            $searchArray = array(
                'c_brand' => array('t'=>'i','col'=>'brID'),
                'c_cate' => array('t'=>'i','col'=>'pcID '),
                //'c_cate'   =>'pcID',
                'pc_code'  =>'prdCode',
                'pc_part'  =>'pPartNo',
                'pc_name'  =>'pName'
            );
            $query=array();
            foreach($searchArray as $k=>$v){
                $q=$general->searchQueryCreate($k,$v);
                if(!empty($q['q'])){
                    $query[]=$q['q'];
                    $nLink[$q['u'][0]]=$q['u'][1];
                    $nLink['s']='s';
                }
            }
        }
        else{
            $query[]='pID=0';//as if no load all product list. when load all list then browser is hang
        }
        $nextLink = '';
        if(!empty($nLink)){
            foreach($nLink as $k=>$l){$nextLink.='&'.$k.'='.$l;}
        }
        if(isset($_GET['inactives_prd'])){
            if(empty($shInPrd)){$general->redirect($pUrl,52,'Inactive products');}
            $query[]='IsActive=0';
        }
        else{$query[]='IsActive=1';}
        $rowPP = 100;
        //        $rowPP = 20;
        $sqlQuery = "where ".implode(' and ',$query).' '.$searchOrder;
        //        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=intval($_GET[PAGE_INATION_CURRENT_PAGE_NAME]);}else{$cp=1;}
        //        $pageination= $general->pagination_init($general->table(101),$rowPP,$cp,$sqlQuery);
        $products   = $db->selectAll($general->table(101),$sqlQuery);
        $general->arrayContentShow($products);
        //        $total      = $pageination['start'];
        $tUrl       = $pUrl.$nextLink;
        $link       = $tUrl.$tg.$general->sorting($sby,$ord,$sby).'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
        $jsArray=array();
        if(!empty($products)){
            $db->transactionStart();
            $maxID=$db->maxID($general->table(58),'jdID');
            $maxID++;


            $jsArray=array(
                'status'=>1,
                'fromdb'=>$maxID,
                'message'=>'',
                'pdfPageType'=>'a4',
                'fixedHeader'=>'',
                'divClass'=>'report_table',
                'upMainJson'=>'Yes',
                'htmlSetId'=>'product_list',
                'tableClass'=>'only_show table_fixed_header',
                'pdfName'=>'Product List'
            );
            $col=1;
            $jsArray['thead'][0][$col++][]=array('t'=>'SN'          ,'pw'=>13);
            $jsArray['thead'][0][$col++][]=array('t'=>'Brand','pw'=>25,'hrf'=>$general->sorting($sby,$ord,'sb_br',$tUrl));
            $jsArray['thead'][0][$col++][]=array('t'=>'Category','pw'=>24,'hrf'=>$general->sorting($sby,$ord,'sb_pc',$tUrl));
            $jsArray['thead'][0][$col++][]=array('t'=>'Product ID','pw'=>24,'hrf'=>$general->sorting($sby,$ord,'sb_pr',$tUrl));
            $jsArray['thead'][0][$col++][]=array('t'=>'Pack Size'          ,'pw'=>20);
            $jsArray['thead'][0][$col++][]=array('t'=>'Item'          ,'pw'=>'auto');
            if($eStatus==true){
                $jsArray['thead'][0][$col++][]=array('t'=>'Edit'          ,'pw'=>'0','onlyhtml'=>'Yes');
            }
            $jsArray['thead'][0][$col++][]=array(
                't'=>'Status',
                'pw'=>'0',
                'onlyhtml'=>'Yes',
                'onChange'=>'actinact',
                'input'=>array(array(
                    'type'=>'checkbox',
                    'class'=>'check_box',
                    'inpID'=>'act_',
                    'inpName'=>'act_',
                    'setIDname'=>'Yes',
                    'inpLabel'=>'Yes'
                ))
            );
            $j=0;
            $i=1;
            foreach($products as $p){
                $col=1;
                $jsArray['tbody'][$j][$col++][]=array('t'=>$i);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['brTitle']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pcTitle']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['prdCode']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pPartNo']);
                $jsArray['tbody'][$j][$col++][]=array('t'=>$p['pName']);
                if($eStatus==true){
                    $jsArray['tbody'][$j][$col++][]=array('t'=>'Edit','hrf'=>$pUrl.'&edit='.$p['pID']);
                }
                $jsArray['tbody'][$j][$col++][]=array('t'=>'',
                    'input'=>array(array(
                        'onChangeArg'=>"'".$p['pID']."',this.checked",
                        'inpID'=>$p['pID'],
                        'inpChecked'=>$p['IsActive']
                    ))
                );
                $i++;
                $j++;
            }
        }
        /*
        $prData=<<<eof
        {"status":1,"fromdb":"{$maxID}","message":"","fixedHeader":"","upMainJson":"Yes","htmlSetId":"product_list","tableClass":"only_show table_fixed_header","divClass":"report_table","pdfName":"Product List","pdfPageType":"a4",

        "thead":[{"a":[{"t":"SN","pw":"13"}],
        "b":[{"t":"Brand","pw":"15","hrf":"{$general->sorting($sby,$ord,'sb_br',$tUrl)}"}],
        "c":[{"t":"Category","pw":"24","hrf":"{$general->sorting($sby,$ord,'sb_pc',$tUrl)}"}],
        "d":[{"t":"Product ID","pw":"24","hrf":"{$general->sorting($sby,$ord,'sb_pr',$tUrl)}"}],
        "e":[{"t":"Part","pw":"20"}],"f":[{"t":"Item","pw":"auto"}],
        eof;
        if($eStatus==true){$prData.='"g":[{"t":"Edit","pw":"0","onlyhtml":"Yes"}],';}

        $prData.=<<<eof
        "h":[{"t":"Status","pw":"0","onlyhtml":"Yes",
        "input":[{
        "type":"checkbox",
        "class":"check_box",
        "inpID":"act_",
        "inpName":"act_",
        "setIDname":"Yes",
        "inpLabel":"Yes"
        }],"onChange":"actinact"}]}],"tbody":[
        eof;
        $count=count($products);
        $i=1;
        foreach($products as $p){
        $prData.=<<<eof
        {"a":[{"t":"{$i}"}],
        "b":[{"t":"{$p['brTitle']}"}],
        "c":[{"t":"{$p['pcTitle']}"}],
        "d":[{"t":"{$p['prdCode']}"}],
        "e":[{"t":"{$p['pPartNo']}"}],
        "f":[{"t":"{$p['pName']}"}],             
        eof;

        if($eStatus==true){$prData.='"g":[{"t":"Edit","hrf":"'.$pUrl.'&edit='.$p['pID'].'"}],';        
        $prData.=<<<eof
        "h":[{"t":"","input":[{"onChangeArg":"'{$p['pID']}',this.checked","inpID":"{$p['pID']}","inpChecked":"{$p['IsActive']}"}]}]}
        eof;
        }
        if($i<$count){$prData.=',';}
        $i++;
        }
        $prData.=']}';
        */
        $prData=json_encode($jsArray);
        $jsonId=$db->insert($general->table(58),array('jdData'=>$prData,'jdCreateTime'=>TIME));
        mysqli_query($GLOBALS['connection'],'COMMIT');
    ?>
    <script type="text/javascript">var productData=

        <?php echo $prData.';';?>
        $(document).ready(function(){jsonToTable(productData);});
    </script>
    <?php show_msg();?>

    <div class="col-lg-12 special_input">  
    <form action="" method="GET">
        <table><tr>
                <td>
                    <input type="hidden" name="<?=MODULE_URL?>" value="<?=$rModule['cmSlug']?>">
                    <?php if($tg!=''){ ?><input type="hidden" name="inactives_prd" value="1"><?php } ?>
                </td>
                <td><?php $db->dropdownInput(3,'c_brand','brID','brTitle',@$_GET['c_brand'],'col-sm-12 select_box_pro_list search_select_drop','',' onchange="dropDownBrandChange('."'','All Category'".')"','All Brand');?></td>
                <td><?php
                        $db->dropdownInput(7,'c_cate','pcID','pcTitle','','select_box_pro_list search_select_drop','All Category');
                        if(isset($_GET['c_brand'])){
                        ?>
                        <script type="text/javascript">
                            $(document).ready(function(){dropDownBrandChange('','All Category','<?=@$_GET['c_cate']?>');});
                        </script>
                        <?php
                        }
                    ?>
                </td>
                <td><input type="text" name="pc_code" value="<?=@$_GET['pc_code']?>" placeholder="Product Code" class="col-sm-10"></td>
                <!--<td><input type="text" name="pc_part" value="<?=@$_GET['pc_part']?>" placeholder="Part ID" class="col-sm-10"></td>-->
                <td><input type="text" name="pc_name" value="<?=@$_GET['pc_name']?>" placeholder="Product Name" class="col-sm-10"></td>
                <td><input type="submit" name="s" class="btn btn-success" value="Search"></td>
                <td>&nbsp;</td>
            </tr>
        </table>
    </form>
    &nbsp; Export &nbsp;<?php $erp->reportDownloadButton();?>
    <div id="product_list"></div>
    <?php
        /*
        ?>
        <table class="table table-striped table-bordered only_show">
        <thead>
        <tr>
        <th style="width: 3%;">SN</th>
        <th style="width: 8%;"><a href="<?=$general->sorting($sby,$ord,'sb_br',$tUrl)?>">Brand</a></th>
        <th style="width: 16%;"><a href="<?=$general->sorting($sby,$ord,'sb_ct',$tUrl)?>">Category</a></th>
        <th style="width: 10%;"><a href="<?=$general->sorting($sby,$ord,'sb_pc',$tUrl)?>">Product ID</a></th>
        <th style="width: 10%;"><a href="<?=$general->sorting($sby,$ord,'sb_pr',$tUrl)?>">Part</a></th>
        <th><a href="<?=$general->sorting($sby,$ord,'sb_pn',$tUrl)?>">Item</a></th>
        <?php if($eStatus==true){ ?> <th>Edit</th><?php } ?>
        <th>Status</th>
        </tr>
        </thead>

        <?php
        foreach($products as $p){
        ?>
        <tr>
        <td><?=$total++?></td>
        <td><?=$p['brTitle']?></td>
        <td><?=$p['pcTitle']?></td>
        <td><?=$p['prdCode']?></td>
        <td><?=$p['pPartNo']?></td>
        <td><?=$p['pName']?></td>
        <?php if($eStatus==true){ ?><td><a href="<?=$pUrl?>&edit=<?=$p['pID']?>" class="btn btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></a></td><?php } ?>

        <td>
        <?=$general->onclickChangeBTN($p['pID'],$general->checked(1,$p['IsActive']))?></td>
        </tr>
        <?php
        }    
        ?>
        </table>
        <div class="pagined_footer">
        <ul class="pagination">
        <?php
        $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn');
        ?>
        </ul>
        </div>
        <?php

        $general->onclickChangeJavaScript(8,'pID');
        */
        $general->onclickChangeJavaScript(8,'pID');
    }

?>