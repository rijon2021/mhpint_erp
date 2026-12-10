<?php
    if(isset($_GET['add'])){
        $data = array($pUrl=>$rModule['cmTitle'],1=>'Add Product');$general->breadcrumb($data);
        if(isset($_POST['add'])){
            $manufacturer   =intval($_POST['manufacturer']);
            $brand          =intval($_POST['brand']);
            $category       =intval($_POST['pc_category']);
            $name           =$_POST['itemName'];
            $model          =$_POST['model'];
            $color          =intval($_POST['color']);
            $cartor_size    =intval($_POST['cartor_size']);
            $c_unit         =intval($_POST['c_unit']);
            $weight         =intval($_POST['weight']);
            $w_unit         =intval($_POST['w_unit']);
            $taxable        =intval($_POST['taxable']);
            $stock_warning  =intval($_POST['stock_warning']);
            if($manufacturer==0){SetMessage(31);$error=1;}
            if($brand==0){SetMessage(32);$error=1;}
            if($category==0){SetMessage(33);$error=1;}
            if(empty($name)){SetMessage(34);}
            if(!isset($error)){
                $data = array(
                    'pManufacturer' => $manufacturer,
                    'pBrand'        => $brand,
                    'PcID'          => $category,
                    'pName'         => $name,
                    'pPartNo'       => $cartor_size,
                    'cuID'          => $c_unit,
                    'colorID'       => $color,
                    'pWeight'       => $weight,
                    'weID'          => $w_unit,
                    'pModelNo'      => $model,
                    'pTaxable'      => $taxable,
                    'pWarningAt'    => $stock_warning
                );
                $pID = $db->insert($general->table(8),$data,'getId');
                if($pID){$general->redirect($pUrl,35);}
            }
        }
    ?>
    <h2 class="sub-header">Product add</h2>
    <?php show_msg();?> 
    <!--<form class="form-horizontal" role="form">-->
    <div class="col-sm-12">
    <form class="form-horizontal" role="form" method="POST">
        <table class="table table-striped table-bordered table-hover d_table">
            <tr>
                <td>Manufacture : </td>
                <td>
                    <select name="manufacturer" onchange="brands_for_manufacturer(this.value)" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $manufactured = $db->selectAll($general->table(3),'where mbParent=0 and IsActive=1 order by mbTitle');
                            foreach($manufactured as $m){
                            ?>
                            <option value="<?=$m['mbId']?>"><?=$m['mbTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
                <td>Brand : </td>
                <td>
                    <select name="brand" id="pr_brand" class="chosen-select">
                        <option value="">Select brand</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Category : </td>
                <td>
                    <select name="pc_category" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $categorys = $db->selectAll($general->table(7),'where IsActive=1 order by PcTitle');
                            $general->arrayContentShow($categorys);
                            foreach($categorys as $m){
                            ?>
                            <option value="<?=$m['PcID']?>"><?=$m['PcTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
                <td>Item Name : *</td>
                <td>
                    <input type="text" value="" class="span3" name="itemName">
                </td>
            </tr>
            <tr>
                <td>Model no : </td>
                <td>
                    <input type="text" value="" class="span3" name="model">
                </td>
                <td>Color : </td>
                <td>
                    <select name="color" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $colors = $db->selectAll($general->table(10),'where IsActive=1 order by colorTitle');
                            $general->arrayContentShow($colors);
                            foreach($colors as $c){
                            ?>
                            <option value="<?=$c['colorID']?>"><?=$c['colorTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Carton size : </td>
                <td>
                    <input type="number" value="" name="cartor_size" class="inline">
                    <select name="c_unit" class="select_inline ">
                        <option value="">Select</option>
                        <?php
                            $colors = $db->selectAll($general->table(11),'where IsActive=1 order by cuTitle');
                            $general->arrayContentShow($colors);
                            foreach($colors as $c){
                            ?>
                            <option value="<?=$c['cuID']?>"><?=$c['cuTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
                <td>Weight : </td>
                <td>
                    <input type="number" value="" name="weight" class="inline">
                    <select name="w_unit" class="select_inline">
                        <option value="">Select</option>
                        <?php
                            $colors = $db->selectAll($general->table(12),'where IsActive=1 order by weTitle');
                            $general->arrayContentShow($colors);
                            foreach($colors as $c){
                            ?>
                            <option value="<?=$c['weID']?>"><?=$c['weTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Stock level warning : </td>
                <td>
                    <input type="number" value="" class="span3" name="stock_warning">
                </td>
                <td>Taxable : </td>
                <td>
                    <label class="radio-inline">
                        <input type="radio" value="1" name="taxable">Yes
                    </label>
                    <label class="radio-inline">
                        <input type="radio" value="0" checked="checked" name="taxable">No
                    </label>
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" name="add" class="btn btn-success" value="Submit"></td>
            </tr>
        </table>
    </form>
    </div>
    
    <?php
    }
    elseif(isset($_GET['edit'])){
        $edit = intval($_GET['edit']);
        $p = $db->get_rowData($general->table(8),'pID',$edit);
        if(empty($p)){$general->redirect($pUrl,array(37,'product'));}
        $general->arrayContentShow($p);
        if(isset($_POST['edit'])){
            $manufacturer   =intval($_POST['manufacturer']);
            $brand          =intval($_POST['brand']);
            $category       =intval($_POST['pc_category']);
            $name           =$_POST['itemName'];
            $model          =$_POST['model'];
            $color          =intval($_POST['color']);
            $cartor_size    =intval($_POST['cartor_size']);
            $c_unit         =intval($_POST['c_unit']);
            $weight         =intval($_POST['weight']);
            $w_unit         =intval($_POST['w_unit']);
            $taxable        =intval($_POST['taxable']);
            $stock_warning  =intval($_POST['stock_warning']);
            if($manufacturer==0){SetMessage(31);$error=1;}
            if($brand==0){SetMessage(32);$error=1;}
            if($category==0){SetMessage(33);$error=1;}
            if(empty($name)){SetMessage(34);}
            if(!isset($error)){
                $data = array(
                    'pManufacturer' => $manufacturer,
                    'pBrand'        => $brand,
                    'PcID'          => $category,
                    'pName'         => $name,
                    'pPartNo'   => $cartor_size,
                    'cuID'          => $c_unit,
                    'colorID'       => $color,
                    'pWeight'       => $weight,
                    'weID'          => $w_unit,
                    'pModelNo'      => $model,
                    'pTaxable'      => $taxable,
                    'pWarningAt'    => $stock_warning
                );
                $where = array('pID'=>$edit);
                $update = $db->update($general->table(8),$data,$where);
                if($update){$general->redirect($pUrl,array(30,'Product'));}
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$p['pName'],1=>'Edit');$general->breadcrumb($data);
    ?>
    <h2 class="sub-header">Product edit</h2>
    <?php show_msg();?>
    <form class="form-horizontal" role="form" method="POST">
        <table class="table table-striped table-bordered table-hover span4">
            <tr>
                <td>Manufacture : </td>
                <td class="col-lg-3">
                    <select name="manufacturer" onchange="brands_for_manufacturer(this.value)" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $manufactured = $db->selectAll($general->table(3),'where mbParent=0 and IsActive=1 order by mbTitle');
                            foreach($manufactured as $m){
                            ?>
                            <option value="<?=$m['mbId']?>" <?=$general->selected($m['mbId'],$p['pManufacturer'])?>><?=$m['mbTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Brand : </td>
                <td>
                    <select name="brand" id="pr_brand" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $manufactured=$db->selectAll($general->table(3),'where mbParent='.$p['pManufacturer'].' and IsActive=1 order by mbTitle','','d');
                            foreach($manufactured as $m){
                            ?>
                            <option value="<?=$m['mbId']?>" <?=$general->selected($m['mbId'],$p['pBrand'])?>><?=$m['mbTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Category : </td>
                <td>
                    <select name="pc_category" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $categorys = $db->selectAll($general->table(7),'where IsActive=1 order by PcTitle');
                            $general->arrayContentShow($categorys);
                            foreach($categorys as $m){
                            ?>
                            <option value="<?=$m['PcID']?>" <?=$general->selected($m['PcID'],$p['PcID'])?>><?=$m['PcTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Item Name : *</td>
                <td>
                    <input type="text" class="span3" value="<?=$p['pName']?>" name="itemName">
                </td>
            </tr>
            <tr>
                <td>Model no : </td>
                <td>
                    <input type="text" class="span3" name="model" value="<?=$p['pModelNo']?>">
                </td>
            </tr>
            <tr>
                <td>Color : </td>
                <td>
                    <select name="color" class="chosen-select">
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
            </tr>
            <tr>
                <td>Carton size : </td>
                <td>
                    <input type="number" name="cartor_size" class="inline span3" value="<?=$p['pCartonSize']?>">
                    <select name="c_unit" class="chosen-select">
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
            </tr>
            <tr>
                <td>Weight : </td>
                <td>
                    <input type="number" name="weight" class="span3" value="<?=$p['pWeight']?>">
                    <select name="w_unit" class="chosen-select">
                        <option value="">Select</option>
                        <?php
                            $colors = $db->selectAll($general->table(12),'where IsActive=1 order by weTitle');
                            $general->arrayContentShow($colors);
                            foreach($colors as $c){
                            ?>
                            <option value="<?=$c['weID']?>" <?=$general->selected($c['weID'],$p['weID'])?>><?=$c['weTitle']?></option>
                            <?php
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Stock level warning : </td>
                <td>
                    <input type="number" class="span3" name="stock_warning" value="<?=$p['pWarningAt']?>">
                </td>
            </tr>

            <tr>
                <td>Taxable : </td>
                <td>
                    <label class="radio-inline">
                        <input type="radio" value="1" <?=$general->checked(1,$p['pTaxable'])?> name="taxable">Yes
                    </label>
                    <label class="radio-inline">
                        <input type="radio" value="0" <?=$general->checked(0,$p['pTaxable'])?> name="taxable">No
                    </label>
                </td>
            </tr>
            <tr>
                <td>&nbsp;</td>
                <td><input type="submit" name="edit" class="btn btn-success" value="Update"></td>
            </tr>
        </table>
    </form>
    <?php
    }
    else{
        $data = array(1=>$rModule['cmTitle']);$general->breadcrumb($data);
        $rowPP = 5;
        $sqlQuery = "";
        if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
        $pageination    = $general->pagination_init($general->table(101),$rowPP,$cp,$sqlQuery);
        $products   = $db->selectAll($general->table(101),$sqlQuery.$pageination['limit']);
        $total = $pageination['start'];

    ?>
    <h2 class="sub-header"><?=$rModule['cmTitle']?></h2>
    <?php show_msg();?>
    <table class="table table-striped table-bordered table-hover">
        <tr>
            <td>Brand</td>
            <td>Category</td>
            <td>Item Name</td>
            <td>Manufacture</td>
            <td>Model no</td>
            <td>Color</td>
        </tr>
        <?php
            foreach($products as $p){
            ?>
            <tr>
                <td><?=$p['PcTitle']?></td>
                <td><?=$p['pName']?></td>
                <td><?=$p['pModelNo']?></td>
                <td><?=$p['colorTitle']?></td>
                <td><?=$p['pPartNo']?> <?=$p['cuTitle']?> </td>
                <td><?=$p['colorTitle']?></td>
            </tr>
            <?php
            }    
        ?>
    </table>
    <?php
    }
?>