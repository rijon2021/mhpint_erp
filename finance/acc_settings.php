<?php
    $eStatus=$db->checkRole(32);
    $chartsArray=array(
        'new_cus_ca'=>'New Customer Chart of accounts',
        'new_sup_ca'=>'New Supplier Chart of accounts',
        'ch_n_ad_ca'=>'Cheque and Advance Debit Chart of accounts'
    );
    if(isset($_GET['edit'])){
        $key = $_GET['edit'];
        if(!array_key_exists($key,$chartsArray)){$general->redirect($pUrl,array(37,'Charts Account'));}
        $as=$db->get_rowData($general->table(66),'asKey',$key);
        $chs=$db->selectAll($general->table(62),'where IsActive=1');
        $general->arrayIndexChange($chs,'caID');
        if(isset($_POST['edit'])){
            $s_key=intval($_POST['s_key']);
            if(!array_key_exists($s_key,$chs)){SetMessage(63,$chartsArray[$key]);$error=__LINE__;}
            if(!isset($error)){
                $data = array(
                    'asVal'     => $s_key,
                    'modifiedBy'=> UID,
                    'modifiedOn'=> TIME
                );
                $where=array('asKey'=>$key);
                $update=$db->update($general->table(66),$data,$where);
                if($update){$general->redirect($pUrl,29,$chartsArray[$key]);}else{SetMessage(66);}
            }
        }
        $data = array($pUrl=>$rModule['cmTitle'],'javascript:void()'=>$chartsArray[$key],1=>'Edit');$general->breadcrumb($data);

        show_msg();
    ?> 
    <div class="col-sm-12" style="margin-bottom: 10px;">
        <form class="form-horizontal" method="POST">
            <table class="table table-bordered s_table" style="width:700px">
                <tr>
                    <td><?=$chartsArray[$key]?></td>
                    <td>
                        <select name="s_key">
                            <?php
                                foreach($chs as $c){
                                ?>
                                <option value="<?=$c['caID']?>" <?=$general->selected($c['caID'],$as['asVal'])?>><?=$c['caTitle']?></option>
                                <?php
                                }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td><input type="submit" name="edit" class="btn btn-info" value="Update"></td>
                </tr>
            </table>
        </form>
    </div>
    <?php
    }
    else{
        $data=array(1=>$rModule['cmTitle']);$general->breadcrumb($data);
        show_msg();
    ?>
    <div class="col-lg-5 special_input">  
        <table class="table table-striped table-bordered only_show">
            <tr>
                <td>Name</td>
                <td>Value</td>
                <?php
                    if($eStatus==true){
                    ?>
                    <td>Edit</td>
                    <?php
                    }
                ?>
            </tr>
            <?php
                foreach($chartsArray as $k=>$v){
                    ?>
                    <tr>
                <td><?=$v?></td>
                <td><?=$erp->accChartOfAccountsTitleByID($erp->accSettingsValueByKey($k))?></td>
                <?php
                    if($eStatus==true){
                    ?>
                    <td><a href="<?=$pUrl?>&edit=<?=$k?>" class="btn btn-info">Edit</a></td>
                    <?php
                    }
                ?>
            </tr>
                    <?php
                }
            ?>
        </table>
    </div>
    <?php
    }
?>