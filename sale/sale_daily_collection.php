<?php $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);?>
<div id="message_show_box"></div>
<?php show_msg();?>

<style type="text/css">
    #sell_detail_daily_report tr td:nth-child(5){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(6){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(7){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(8){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(9){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(10){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(11){text-align: right;}
    #sell_detail_daily_report tr td:nth-child(12){text-align: right;}
</style>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table class="table_sell_customer_summary" style="width: 100%;" id="sell_search_rpt">
            <tr>
                <?php if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER){?>
                    <td>Distributor</td>
                    <td>
                        <select id="sell_dist" class="sale_rpt" onchange="sale_dist_change(this.value)">
                            <option value="d">All</option>
                            <?php
                                $tos=$db->selectAll($general->table(22),'where cFor='.ROOT_CID.' and cID!='.ROOT_CID);
                                foreach($tos as $t){
                                ?>
                                <option value="<?=$t['cID']?>"><?=$t['cCompanyName']?></option>
                                <?php } ?>
                        </select>
                        <script type="text/javascript">
                            function sale_dist_change(distID){$('#sell_to').html('<option>Loading..</option>');
                                jx.load('ajax/operation.php?to_list_by_option='+distID,function(data){$('#sell_to').html(data);});}
                        </script>
                    </td>
                    <?php } ?>
                <?php if(USER_ROLE_TYPE==SUPERADMIN_USER||USER_ROLE_TYPE==ADMIN_USER||USER_ROLE_TYPE==BRANCH_USER){?>
                    <td>TO</td>
                    <td>
                        <select id="sell_to" class="sale_rpt" onchange="sale_to_change(this.value)">
                            <?php if(USER_ROLE_TYPE==BRANCH_USER){?>
                                <option value="">All</option>
                                <?php
                                    $tos = $db->selectAll($general->table(17),'where rlID!='.BRANCH_USER.' and cID='.USER_BID);
                                    foreach($tos as $t){
                                    ?>
                                    <option value="<?=$t['uID']?>"><?=$t['uFullName']?></option>
                                    <?php
                                    }
                                }
                            ?>
                        </select>
                        <script type="text/javascript">
                            function sale_to_change(toId){$('#sell_cus').html('<option>Loading..</option>');
                                jx.load('ajax/operation.php?to_cus_list_by_option='+toId,function(data){$('#sell_cus').html(data);});}
                        </script>
                    </td>
                    <?php
                    }
                ?>
                <td>Customer</td>
                <td>
                    <select id="sell_cus" class="sale_rpt">
                        <?php if(USER_ROLE_TYPE==SALSE_USER){?>
                            <option value="">All</option>
                            <?php
                                $tos = $db->selectAll($general->table(22),'where toID='.$userData['uID']);
                                foreach($tos as $t){
                                ?>
                                <option value="<?=$t['cID']?>"><?=$t['cCompanyName']?></option>
                                <?php
                                }
                            }
                        ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td> From </td><td><input type="text" id="startdate" class="datepicker sale_rpt"></td><td>&nbsp;</td>
                <td> To </td><td><input type="text" id="enddate" class="cdatepicker sale_rpt"></td><td>&nbsp;</td>
                <td>Invoice</td>
                <td><input type="text" id="sale_invoice"></td>
                <td>
                    <input type="button" onclick="sell_report()" class="btn btn-success" value="Filter">
                    <input type="button" onclick="sell_report()" class="btn btn-success" value="Reset">
                    <button type="button" class="btn btn-success"><img width="14" src="images/printer-icon.png" alt="print"/> Print</button>
                </td>
            </tr>
        </table><br>
        <script type="text/javascript">
            function sell_report(){
                var sString='';
                $('.sale_rpt').each(function(){
                    sString+='&'+this.id+'='+$(this).val();
                });
                $('#sale_daily_report').html(loadingImage);
                jx.load('ajax/operation.php?sale_daily_collection=1'+sString,function(data){
                    $('#sale_daily_report').html(data);
                });
            }
        </script>

        <div id="sale_daily_report" class="col-sm-12 small_image"></div>
    </div>
</div>
<?php
?>
