<?php $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);?>
<div id="message_show_box"></div>
<?php show_msg();?>
<script type="text/javascript">
    function adjust_list(){
        $('#adjust_list').html(loadingImage);
        var sDate = $('#startdate').val();
        var eDate = $('#enddate').val();
        jx.load('ajax/operation.php?adjust_list=between&st='+sDate+'&et='+eDate,function(data){
            $('#adjust_list').html(data);
        });
    }
</script>
<div class="col-sm-12">
    <div class="col-sm-12">
        <table>
            <tr>
                <td> From </td><td><input type="text" id="startdate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> To </td><td><input type="text" id="enddate" class="cdatepicker"></td><td>&nbsp;</td>
                <td> <input type="button" onclick="adjust_list()" class="btn btn-success" value="Search"></td>
            </tr>
        </table><br>
        <div id="adjust_list" class="col-sm-12 small_image">
        </div>
    </div>
</div>