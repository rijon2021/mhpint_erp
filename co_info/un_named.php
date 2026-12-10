<?php
    if($db->checkRole(6)==false){$general->redirect(URL,array(52,$rModule['cmTitle']));}
    $data = array($pUrl=>$rModule['cmTitle']);$general->breadcrumb($data);
?>

<div class="col-sm-12 content_space">
    <table class="table_sell_customer_summary" style="width: 100%;" id="sell_search_rpt">
        <tr>
            <td>Distributor</td>
            <td>
                <select id="sell_dist" class="sale_rpt" onchange="sale_dist_change(this.value)">
                    <option value="d">All</option>
                    <option value="4">Al Mamun Pharmacy</option>
                    <option value="5">AMBS - Sylhet</option>
                </select>
                <script type="text/javascript">
                    function sale_dist_change(distID){$('#sell_to').html('<option>Loading..</option>');
                        jx.load('ajax/operation.php?to_list_by_option='+distID,function(data){$('#sell_to').html(data);});}
                </script>
            </td>

            <td> From </td><td><input type="text" id="startdate" class="datepicker sale_rpt"></td><td>&nbsp;</td>

            <td> To </td><td><input type="text" id="enddate" class="cdatepicker sale_rpt"></td><td>&nbsp;</td>

            <td>
                <input type="button" onclick="" class="btn btn-success" value="Filter">
                <input type="button" onclick="" class="btn btn-success" value="Reset">
                <button type="button" class="btn btn-success"><img width="14" src="images/printer-icon.png" alt="print"/> Print</button>
            </td>
        </tr>
        <tr>



        </tr>
    </table>
</div>


<div class="col-sm-12">
    <table class="table table-striped table-bordered table-hover only_show table_border">

        <tr>
            <th>SN</th>
            <th>Distribution House Name</th>
            <th>Area</th>
            <th>TO Name</th>
            <th>Sales</td>
            <th>Commission</th>
            <th colspan="2">Net Sales</th>
            <th>Total Sales</th>
            <th>Total Commission</th>
            <th>Total Net Sales</th>
            <th colspan="2">Collection</th>
        </tr>

        <tr>
            <td rowspan="2">1</td>
            <td rowspan="2">AL-MAMUN PHARMACY</td>
            <td rowspan="2">MIRPUR</td>
            <td>Md. Abdul Mannan</td>
            <td>55,332.00 </td>
            <td>3,723.00 </td>
            <td>51,609.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td rowspan="2">123,466.00 </td>
            <td rowspan="2">8,232.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td>  41,125.00 </td>
            <td rowspan="2">84,561.00 </td>
        </tr>
        <tr>
            <td>Md. Abdul Motin</td>
            <td>68,134.00 </td>
            <td>4,509.00 </td>
            <td>63,625.00 </td>
            <td>43,436.00 </td>
        </tr>



        <tr>
            <td rowspan="2">2</td>
            <td rowspan="2">AL-MAMUN PHARMACY</td>
            <td rowspan="2">MIRPUR</td>
            <td>Md. Abdul Mannan</td>
            <td>55,332.00 </td>
            <td>3,723.00 </td>
            <td>51,609.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td rowspan="2">123,466.00 </td>
            <td rowspan="2">8,232.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td>  41,125.00 </td>
            <td rowspan="2">84,561.00 </td>
        </tr>
        <tr>
            <td>Md. Abdul Motin</td>
            <td>68,134.00 </td>
            <td>4,509.00 </td>
            <td>63,625.00 </td>
            <td>43,436.00 </td>
        </tr>


        <tr>
            <td rowspan="2">3</td>
            <td rowspan="2">AL-MAMUN PHARMACY</td>
            <td rowspan="2">MIRPUR</td>
            <td>Md. Abdul Mannan</td>
            <td>55,332.00 </td>
            <td>3,723.00 </td>
            <td>51,609.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td rowspan="2">123,466.00 </td>
            <td rowspan="2">8,232.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td>  41,125.00 </td>
            <td rowspan="2">84,561.00 </td>
        </tr>
        <tr>
            <td>Md. Abdul Motin</td>
            <td>68,134.00 </td>
            <td>4,509.00 </td>
            <td>63,625.00 </td>
            <td>43,436.00 </td>
        </tr>



        <tr>
            <td rowspan="2">4</td>
            <td rowspan="2">AL-MAMUN PHARMACY</td>
            <td rowspan="2">MIRPUR</td>
            <td>Md. Abdul Mannan</td>
            <td>55,332.00 </td>
            <td>3,723.00 </td>
            <td>51,609.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td rowspan="2">123,466.00 </td>
            <td rowspan="2">8,232.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td>  41,125.00 </td>
            <td rowspan="2">84,561.00 </td>
        </tr>
        <tr>
            <td>Md. Abdul Motin</td>
            <td>68,134.00 </td>
            <td>4,509.00 </td>
            <td>63,625.00 </td>
            <td>43,436.00 </td>
        </tr>


        <tr>
            <td rowspan="2">5</td>
            <td rowspan="2">AL-MAMUN PHARMACY</td>
            <td rowspan="2">MIRPUR</td>
            <td>Md. Abdul Mannan</td>
            <td>55,332.00 </td>
            <td>3,723.00 </td>
            <td>51,609.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td rowspan="2">123,466.00 </td>
            <td rowspan="2">8,232.00 </td>
            <td rowspan="2">115,234.00 </td>
            <td>  41,125.00 </td>
            <td rowspan="2">84,561.00 </td>
        </tr>
        <tr>
            <td>Md. Abdul Motin</td>
            <td>68,134.00 </td>
            <td>4,509.00 </td>
            <td>63,625.00 </td>
            <td>43,436.00 </td>
        </tr>
    </table>

</div>

