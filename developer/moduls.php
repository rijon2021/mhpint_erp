<?php
    if(USER_ROLE_TYPE!=SUPERADMIN_USER){$general->redirect(URL,array(52,$rModule['cmTitle']));}
//    if($db->checkRole(7)==false){$general->redirect(URL,array(52,$rModule['cmTitle']));}
    $tPTbl=1;
    if(isset($_GET['dr_order'])){
        $id     = $site->tableOrdArray[1]['id'];
        $order  = $site->tableOrdArray[1]['order'];
        $title     = $site->tableOrdArray[1]['title'];
        $mainArray = $db->selectAll($general->table(1),' where cmParent = 0 order by '.$order);
    ?>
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
                    var order = $(this).sortable("serialize") + '&hs_ord=ord&actn=<?=1?>&trg=1'; 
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
                    foreach($mainArray as $sm){
                        $childMenu = $db->selectAll($general->table(1),' where cmParent = '.$sm[$id].' order by '.$order);
                    ?>
                    <li id="recordsArray_<?=$sm[$id]?>"><?=$sm[$order] . ") " . $sm[$title]?>
                        <?php
                            if(!empty($childMenu)){
                            ?>
                            <ul>
                                <?php
                                    foreach($childMenu as $cm){
                                    ?>
                                    <li id="recordsArray_<?=$cm[$id]?>"><?=$cm[$order] . ") " . $cm[$title]?></li>
                                    <?php
                                    }
                                ?>
                            </ul>
                            <?php
                            }
                        ?>

                    </li>
                    <?php } ?>
            </ul>
        </div>

    </div>
    <?php
    }
    elseif(isset($_GET['permission'])){
        $edit = intval($_GET['permission']);
        $m = $db->get_rowData($general->table($tPTbl),'cmId',$edit);
        if(empty($m)){$general->redirect($pUrl,array(37,'module'));}
        $mUrl = $pUrl.'&permission='.$edit;
        if(isset($_GET['add'])){
            if(isset($_POST['add'])){
                $title = $_POST['title'];
                if(empty($title)){SetMessage(array(36,'Description'));$error=1;}
                if(!isset($error)){
                    $data = array(
                        'cmId'  => $edit,
                        'perDesc' => $title
                    );
                    $insert = $db->insert($general->table(19),$data);
                    if($insert){
                        $general->redirect($mUrl,array(29,'permission'));
                    }
                }
            }

            $data = array($pUrl=>'Moduls',$mUrl=>'Set permission',1=>'Add permission');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header">Add permission for <?=$m['cmTitle']?></h2>
        <?php show_msg();?>
        <form action="" method="POST">
            <table>
                <tr>
                    <td>Description</td>
                    <td><input type="text" name="title" maxlength="20"></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" class="btn btn-success" name="add" value="Submit"></td>
                </tr>
            </table>
        </form>
        <?php    
        }
        else{
            $data = array($pUrl=>'Moduls','javascript:void()'=>$m['cmTitle'],1=>'Set permission');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header">Set permission for <?=$m['cmTitle']?> <a href="<?=$mUrl?>&add" class="btn btn-success btn-sm">Add New permission</a></h2>
        <?php show_msg();?>
        <table class="table">
            <tr>
                <td>Id</td>
                <td>Description</td>
            </tr>
            <?php
                $per = $db->selectAll($general->table(19),'where cmId='.$edit);
                foreach($per as $p){
                ?>
                <tr>
                    <td><?=$p['perID']?></td>
                    <td><?=$p['perDesc']?></td>
                </tr>
                <?php
                }
            ?>
        </table>
        <?php    
        }
    }
    else{
        if(isset($_GET['add'])){
            if(isset($_POST['add'])){
                $title = $_POST["title"];
                $slug = $_POST["slug"];
                $folder = $_POST["folder"];
                $pageneame = $_POST["pageneame"];
                $parent = intval($_POST["parent"]);
                if(empty($title)){SetMessage(5);$error=1;}
                if(empty($slug)){$slug=$general->make_url($title);}

                if($parent!=0){
                    $pData = $db->get_rowData($general->table($tPTbl),'cmId',$parent);
                    if(!empty($pData)){if($pData['cmParent'] != 0){SetMessage(50);$error=1;}}
                    else{SetMessage(11);$error=1;}
                }
                if(!isset($error)){
                    $data = array(
                        'cmTitle'   => $title,
                        'cmParent'  => $parent,
                        'cmSlug'    => $slug,
                        'cmFolder'  => $folder,
                        'cmPageName'=> $pageneame
                    );
                    $insert = $db->insert($general->table($tPTbl),$data);
                    if($insert){$general->redirect($pUrl,array(29,'Module'));}
                }
            }
            $data = array($pUrl=>'Module','1'=>'Add');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header">Add module</h2>
        <?php show_msg();?>
        <form method="post">
            <table width="300" class="only_show">
                <tr>
                    <td>Title</td>
                    <td><input type="text" name="title" required="required" value=""></td>
                </tr>
                <tr>
                    <td>Slug</td>
                    <td><input type="text" name="slug" value=""></td>
                </tr>
                <tr>
                    <td>Folder</td>
                    <td><input type="text" name="folder" value=""></td>
                </tr>
                <tr>
                    <td>Pagename</td>
                    <td><input type="text" name="pageneame" value=""></td>
                </tr>
                <tr>
                    <td>Parent</td>
                    <td>
                        <select name="parent" class="select_box">
                            <option value="">Parent</option>
                            <?php
                                $sqlQuery = "where cmParent=0 order by cmTitle asc";
                                $mod   = $db->selectAll($general->table($tPTbl),$sqlQuery);
                                foreach($mod as $mo){
                                ?>
                                <option value="<?=$mo['cmId']?>"><?=$mo['cmTitle']?></option>
                                <?php
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="add" value="Submit" class="btn btn-success"></td>
                </tr>
            </table>
        </form>
        <?php
        }
        elseif(isset($_GET['edit'])){
            $edit = intval($_GET['edit']);
            $m = $db->get_rowData($general->table($tPTbl),'cmId',$edit);
            if(empty($m)){$general->redirect($pUrl,array(37,'module'));}

            if(isset($_POST['edit'])){
                $title = $_POST["title"];
                $slug = $_POST["slug"];
                $folder = $_POST["folder"];
                $pageneame = $_POST["pageneame"];
                $parent = intval($_POST["parent"]);
                if(empty($title)){SetMessage(5);$error=1;}
                if(empty($slug)){$slug=$general->make_url($title);}
                if($parent!=0){
                    $pData = $db->get_rowData($general->table($tPTbl),'cmId',$parent);
                    if(!empty($pData)){if($pData['cmParent'] != 0){SetMessage(50);$error=1;}}
                    else{SetMessage(51);$error=1;}
                }
                if(!isset($error)){
                    $data = array(
                        'cmTitle'   => $title,
                        'cmParent'  => $parent,
                        'cmSlug'    => $slug,
                        'cmFolder'  => $folder,
                        'cmPageName'=> $pageneame
                    );
                    $where = array('cmId'=>$edit);
                    $update = $db->update($general->table($tPTbl),$data,$where);
                    if($update){$general->redirect($pUrl,array(30,'Module'));}
                }
            }
            $data = array($pUrl=>'Module','1'=>'Edit');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header">Edit module</h2>
        <?php show_msg();?>
        <form method="post">
            <table>
                <tr>
                    <td>Title</td>
                    <td><input type="text" name="title" required="required" value="<?=$m['cmTitle']?>"></td>
                </tr>
                <tr>
                    <td>Slug</td>
                    <td><input type="text" name="slug" value="<?=$m['cmSlug']?>"></td>
                </tr>
                <tr>
                    <td>Folder</td>
                    <td><input type="text" name="folder" value="<?=$m['cmFolder']?>"></td>
                </tr>
                <tr>
                    <td>Pagename</td>
                    <td><input type="text" name="pageneame" value="<?=$m['cmPageName']?>"></td>
                </tr>
                <tr>
                    <td>Parent</td>
                    <td>
                        <select name="parent">
                            <option value="">Parent</option>
                            <?php
                                $sqlQuery = "where cmParent=0 order by cmTitle asc";
                                $mod   = $db->selectAll($general->table($tPTbl),$sqlQuery);
                                foreach($mod as $mo){
                                ?>
                                <option value="<?=$mo['cmId']?>" <?=$general->selected($mo['cmId'],$m['cmParent'])?>><?=$mo['cmTitle']?></option>
                                <?php
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="edit" value="Submit" class="btn btn-success"></td>
                </tr>
            </table>
        </form>
        <?php
        }
        else{
            $sqlQuery = " where cmParent=0 order by cmOrder asc";
            $mod   = $db->selectAll($general->table($tPTbl),$sqlQuery);
            $data = array(1=>'Moduls');$general->breadcrumb($data);
        ?>
        <h2 class="sub-header">
            Moduls <a href="<?=$pUrl?>&add" class="btn btn-success btn-sm">Add Module</a> <a href="<?=$pUrl?>&dr_order" class="btn btn-success btn-sm">Re arrange</a>
        </h2>
        <?php show_msg();?>
        <table class="table table-striped table-bordered table-hover only_show">
            <thead>
                <tr>
                    <th>cmID</th>
                    <th>Title</th>
                    <th>Parent</th>
                    <th>Slug</th>
                    <th>Folder</th>
                    <th>Pagename</th>
                    <th>Edit</th>
                    <th>Permission</th>
                    <th>Status</th>
                </tr>
            </thead>
            <?php
                foreach($mod as $m){
                    $sqlQuery = " where cmParent=".$m['cmId']." order by cmOrder asc";
                    $smod   = $db->selectAll($general->table($tPTbl),$sqlQuery);
                ?>
                <tr>
                    <td><b><?=$m['cmId']?></b></td>
                    <td><?=$m['cmTitle']?></td>
                    <td>-</td>
                    <td>?<?=MODULE_URL?>=<?=$m['cmSlug']?></td>
                    <td><?=$m['cmFolder']?></td>
                    <td><?=$m['cmPageName']?></td>
                    <td>
                        <a href="<?=$pUrl?>&edit=<?=$m['cmId']?>">
                            <button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
                        </a>
                    </td>
                    <td>
                        <a href="<?=$pUrl?>&permission=<?=$m['cmId']?>">
                            <button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
                        </a>
                    </td>
                    <td><?php $general->onclickChangeBTN($m['cmId'],$general->checked($m['IsActive']));?></td>
                </tr>
                <?php
                    if(!empty($smod)){
                        foreach($smod as $sm){
                        ?>
                        <tr>
                            <td><?=$sm['cmId']?></td>
                            <td><?=$sm['cmTitle']?></td>
                            <td><?=$m['cmTitle']?></td>
                            <td>?<?=MODULE_URL?>=<?=$sm['cmSlug']?></td>
                            <td><?=$sm['cmFolder']?></td>
                            <td><?=$sm['cmPageName']?></td>
                            <td>
                                <a href="<?=$pUrl?>&edit=<?=$sm['cmId']?>">
                                    <button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
                                </a>
                            </td>
                            <td>
                                <a href="<?=$pUrl?>&permission=<?=$sm['cmId']?>">
                                    <button class="btn btn-xs btn-info"><i class="ace-icon fa fa-pencil bigger-120"></i></button>
                                </a>
                            </td>
                            <td><?php $general->onclickChangeBTN($sm['cmId'],$general->checked($sm['IsActive']));?></td>
                        </tr>
                        <?php
                        }
                    }
                }
            ?>
        </table>
        <?php
            $general->onclickChangeJavaScript($tPTbl,'cmId');
        }
    }
?>