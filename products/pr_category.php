<?php
    if($rModule['cmSlug']=='pr_category'){
        $shIn           = $db->permission(62,'all');
        $tPTbl          = 7;
        $tpID           = 'pcID';
        $tpTitle        = 'pcTitle';
        $pageTitle      = 'Product category';
        $titleFieldName = 'Title';
        $orderArrayNo   =2;
    }
    elseif($rModule['cmSlug']=='co_colors'){
        $tPTbl          = 10;
        $tpID           = 'colorID';
        $tpTitle        = 'colorTitle';
        $pageTitle      = 'Color';
        $titleFieldName = 'Color title';
    }
    elseif($rModule['cmSlug']=='co_carton_unit'){
        $tPTbl          = 11;
        $tpID           = 'cuID';
        $tpTitle        = 'cuTitle';
        $pageTitle      = 'Carton unit';
        $titleFieldName = 'Unit title';
    }
    elseif($rModule['cmSlug']=='customer_category'){
        $tPTbl          = 40;
        $tpID           = 'ccID';
        $tpTitle        = 'ccTitle';
        $pageTitle      = 'Customer Category';
        $titleFieldName = 'Category title';
    }
    elseif($rModule['cmSlug']=='price_category') {
        $tPTbl          = 41;
        $tpID           = 'prcID';
        $tpTitle        = 'prcTitle';
        $pageTitle      = 'Price Category';
        $titleFieldName = 'Category title';
    }
    elseif($rModule['cmSlug']=='brands'){
        $shIn           = $db->permission(61,'all');
        $tPTbl          = 3;
        $tpID           = 'brID';
        $tpTitle        = 'brTitle';
        $pageTitle      = 'Brands';
        $titleFieldName = 'Brand title';
        $orderArrayNo   =3;
    }
    elseif($rModule['cmSlug']=='pr_warranty'){
        $tPTbl          = 54;
        $tpID           = 'pwID';
        $tpTitle        = 'pwTitle';
        $pageTitle      = 'Warranty';
        $titleFieldName = 'Title';
    }
    elseif($rModule['cmSlug']=='voucher_category'){
        $tPTbl          = 65;
        $tpID           = 'vcID';
        $tpTitle        = 'vcTitle';
        $pageTitle      = 'Voucher Category';
        $titleFieldName = 'Title';
    }
    elseif($rModule['cmSlug']=='payment_mode'){
        $tPTbl          = 67;
        $tpID           = 'pmID';
        $tpTitle        = 'pmTitle';
        $pageTitle      = 'Payment mode';
        $titleFieldName = 'Title';
    }
    if(isset($tPTbl)){
        if(isset($_GET['order'])){
            if(isset($orderArrayNo)){
                $data = array($pUrl=>$pageTitle,$pUrl.'&order'=>'Rearrange');$general->breadcrumb($data);
                $db->dragNdropOrder($tPTbl,$orderArrayNo,'where IsActive=1');
            }else{$general->redirect($pUrl);}
        }
        else{
            if(isset($_GET['add'])){
                $data = array($pUrl=>$pageTitle,'1'=>'Add');$general->breadcrumb($data);
                if(isset($_POST['add'])){
                    $title= trim($_POST["title"]);
                    if(empty($title)){SetMessage(array(36,$titleFieldName));$error=1;}
                    if(!isset($error)){

                        $data = array(
                            $tpTitle=> $title,
                            'createdBy' => UID,
                            'createdOn' => TIME,
                            'modifiedBy'=> UID,
                            'modifiedOn'=> TIME
                        );
                        $insert = $db->insert($general->table($tPTbl),$data);
                        if($insert){
                            $general->redirect($pUrl,array(29,$pageTitle));
                        }
                    }
                }
            ?>

            <h2 class="sub-header"><?=$pageTitle?> Add</h2>
            <?php show_msg();?>
            <div class="col-lg-5">
                <form method="post" action="">
                    <div class="control-group">
                        <label class="control-label" for="title"><?=$titleFieldName?> : <span>*</span></label>
                        <div class="controls  controls-box">
                            <input type="text" id="title" required="required" class="span3" value="" placeholder="<?=$titleFieldName?>..." name="title">
                        </div>
                    </div>
                    <div class="button_box">
                        <div class="left_submit">
                            <div class="control-group">
                                <label class="control-label" for="">&nbsp;</label>
                                <div class="controls  controls-box">
                                    <input type="submit" class="btn btn-success" name="add" value="Save">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <?php
            }
            elseif(isset($_GET['edit'])){
                $edit = intval($_GET['edit']);
                $s = $db->get_rowData($general->table($tPTbl),$tpID,$edit);
                $general->arrayContentShow($s);
                if(empty($s)){$general->redirect($pUrl,array(37,$pageTitle));}
                $data = array($pUrl=>$pageTitle,'javascript:void()'=>$s[$tpTitle],'1'=>'Edit');$general->breadcrumb($data);
                if(isset($_POST['edit'])){
                    $title= $_POST["title"];
                    if(empty($title)){SetMessage(array(36,$titleFieldName));$error=1;}
                    if(!isset($error)){
                        $data = array(
                            $tpTitle    => $title,
                            'modifiedBy'=> UID,
                            'modifiedOn'=> TIME
                        );
                        $where = array($tpID=>$edit);
                        $update = $db->update($general->table($tPTbl),$data,$where);
                        if($update){
                            $general->redirect($pUrl,array(30,$pageTitle));
                        }
                    }
                }
            ?>
            <h2 class="sub-header"><?=$pageTitle?> edit</h2>
            <div class="col-lg-5">
                <form method="post" action="">
                    <div class="control-group">
                        <label class="control-label" for="title">Title : <span>*</span></label>
                        <div class="controls  controls-box">
                            <input type="text" id="title" required="required" class="span3" value="<?=$s[$tpTitle]?>" required="required" name="title">
                        </div>
                    </div>
                    <div class="button_box">
                        <div class="left_submit">
                            <div class="control-group">
                                <label class="control-label" for="">&nbsp;</label>
                                <div class="controls  controls-box">
                                    <input type="submit" class="btn btn-success" name="edit" value="Update">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <?php
            }
            else{
                if(isset($shIn)){
                    if(isset($_GET['inactives_'.$pSlug])){
                        $tu='';
                        $tg='&inactives_'.$pSlug.'=1';
                        $tt='Active '.$pageTitle;
                    }
                    else{
                        $tt='Inactive '.$pageTitle;
                        $tu='&inactives_'.$pSlug.'=1';
                        $tg='';
                    }
                    $nLink = array();
                    $addBtn = '<a href="'.$pUrl.'&add"><button type="button" class="btn btn-default">Add new</button></a>';
                    if(isset($orderArrayNo)){
                    $addBtn .= '<a href="'.$pUrl.'&order"><button type="button" class="btn btn-default">Re Arrance</button></a>';
                    }
                    if(!empty($shIn)){$addBtn.='&nbsp;&nbsp;<a href="'.$pUrl.$tu.'" class="btn btn-default">'.$tt.'</a>';}
                }
                else{
                    $addBtn = '<a href="'.$pUrl.'&add" class="btn btn-success btn-sm">Add new</a>';
                }
                $data = array(1=>$pageTitle);$general->breadcrumb($data,$addBtn);
            ?>
            <?php show_msg();?>
            <div class="col-lg-12">
                <?php
                    $rowPP          = 20;
                    if(isset($_GET['inactives_'.$pSlug])){
                        if(empty($shIn)){$general->redirect($pUrl,52,'Inactive '.$pageTitle);}
                        $sqlQuery='where IsActive=0';
                    }
                    else{$sqlQuery='where IsActive=1';}
                    $sqlQuery       .= " order by ".$tpTitle." asc";
                    if(isset($_GET[PAGE_INATION_CURRENT_PAGE_NAME])){$cp=$_GET[PAGE_INATION_CURRENT_PAGE_NAME];}else{$cp=1;}
                    $pageination    = $general->pagination_init($general->table($tPTbl),$rowPP,$cp,$sqlQuery);
                    $categorys      = $db->selectAll($general->table($tPTbl),$sqlQuery.$pageination['limit']);
                    $total          = $pageination['start'];
                    $link       = $pUrl.'&'.PAGE_INATION_CURRENT_PAGE_NAME.'=';
                ?>
                <table class="table table-striped table-bordered table-hover only_show">
                    <thead>
                        <tr>
                            <th>SN</th>
                            <?php
                                if(isset($orderArrayNo)){
                                    ?>
                                    <th>C Order</th>
                                    <?php
                                }
                            ?>
                            <th>Title</th>
                            <th>Edit</th>
                            <th>Status</th>
                        </tr>
                    </thead> 
                    <tbody>
                        <?php
                            foreach($categorys as $c){
                            ?>
                            <tr>
                                <td><?=$total++?></td>
                            <?php
                                if(isset($orderArrayNo)){
                                    ?>
                                    <td><?=$c[$site->tableOrdArray[$orderArrayNo]['order']]?></td>
                                    <?php
                                }
                            ?>
                                <td><?=$c[$tpTitle]?></td>
                                <td><a href="<?=$pUrl?>&edit=<?=$c[$tpID]?>">
                                        <button class="btn btn-xs btn-info">
                                            <i class="ace-icon fa fa-pencil bigger-120"></i>
                                        </button>
                                    </a>
                                </td>
                                <td><?php $general->onclickChangeBTN($c[$tpID],$general->checked($c['IsActive']));?></td>
                            </tr>
                            <?php
                            }
                        ?>
                    </tbody>
                </table>

                <div class="pagined_footer">
                    <ul class="pagination">
                        <?php
                            $general->pagination($pageination['currentPage'],$pageination['TotalPage'],$link,'btn');
                        ?>
                    </ul>
                </div>
            </div>
            <?php
                $general->onclickChangeJavaScript($tPTbl,$tpID);
            }
        }
    }
    else{echo'Invalid Request';}
?>
