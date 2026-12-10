function t(t){console.log(t);}
var loadingImage = '<img src="images/loading.gif" alt="Wait Loading...." title="Wait Loading....">';
var jveNewVoucherBranch=0;//This variable use for jve_set function need to check same branch for "jve_tr_set" function.
var CurrentDtlsNo = 1;
var currentSelectBrand='no';
var mainJson;
function paymentReciveVoucher(type,action){
    var setBtnID='jve_set_btn',setBtnVal='Set';
    $('#form_for_history').submit();
    $('#'+setBtnID).val(setBtnVal+'...');
    $('.hideit').click();
    var acc_branch          = parse_int($('#acc_branch').val());
    var acc_ladger          = parse_int($('#acc_ladger').val());
    var jvc_pm              = parse_int($('#jvc_pm').val());
    var jve_particulars     = encodeURIComponent($('#jve_particulars').val());
    var jve_amount          = parse_float($('#jve_amount').val());var acc_date       = $('#acc_date').val();
    var errorSet            = 0;
    if(acc_ladger==0){creat_message_forhtml('','Please select a valid Ledger.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);}
    if(jve_amount<=0){creat_message_forhtml('','Please enter Amount.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);}
    if(jveNewVoucherBranch!=0){
        if(jveNewVoucherBranch!=acc_branch){
            creat_message_forhtml('','All ledeger must me samse branch.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);
        }
    }
    if(errorSet==0){
        var queryString = 'ajax/operation.php?specialvoucher='+type+'&ledger='+acc_ladger+'&acc_branch='+acc_branch+'&jvc_pm='+jvc_pm+'&jve_particulars='+jve_particulars+'&jve_amount='+jve_amount+'&acc_date='+acc_date;
        jx.load(queryString,function(data){
            var cString = data.split('|');
            if(cString[0]=='s'){
                //jve_tr_set_reset();
                if(action=='n'){
                    location.reload();
                }
                else if(action=='c'){
                    $('#form_for_history').submit();
                    window.location = SITE_URL;  
                }
                else{
                    $('#form_for_history').submit();
                }
            }
            if(cString[1]!=''){
                $('#message_show_box').html(cString[1]);
                $('#message_show_box').show();
            }
        });
    }
}
function acc_chart_accounts_change(){
    if(arguments[1]!=undefined){
        var argOne=arguments[1];
        if(argOne!=''){
            var acc_ladger=argOne;
            var acc_chart_accounts = acc_ladger+'_ch';
        }
        else{
            var acc_ladger='acc_ladger';
            var acc_chart_accounts = 'acc_chart_accounts';
        }
    }else{
        var acc_ladger='acc_ladger';
        var acc_chart_accounts = 'acc_chart_accounts';
    }
    $('#'+acc_ladger).html('<option value="">Loading...</option>');
    var chart_accounts = parse_int($('#'+acc_chart_accounts).val());
    $(".search_select_drop").select2();

    var acc_branch= parse_int($('#acc_branch').val());
    var acc_ladger_id= parse_int($('#acc_ladger_id').val());
    var lgId=0;
    var urlString='ajax/operation.php?acc_chart_accounts='+chart_accounts+'&acc_branch='+acc_branch+'&acc_ladger_id='+acc_ladger_id;
    if(arguments[0]!=undefined){
        var ziroArgument = arguments[0];
        if(parse_int(ziroArgument)<=0){
            if(ziroArgument=='all'){
                //alert(arguments[0])
                urlString+='&show_all=1';
            }
            else if(ziroArgument!=''){
                //                alert(arguments[0])
                urlString+='&show_all='+arguments[0];
            }
        }else{lgId=ziroArgument;}
    }
    jx.load(urlString,function(data){
        $('#'+acc_ladger).html(data);
        if(lgId!=0){$('#'+acc_ladger).val(lgId);}
        $(".search_select_drop").select2();
    });
    return true;
}
function acc_chart_accounts_change_by_id(id_char){
    var leger_id    ='acc_ladger_'+id_char;
    var chart_id    ='acc_chart_accounts_'+id_char;
    var branch_id   ='acc_branch_'+id_char;
    $('#'+leger_id).html('<option value="">Loading...</option>');
    var chart_accounts = parse_int($('#'+chart_id).val());
    var acc_branch= parse_int($('#'+branch_id).val());
    var lgId=0;
    var urlString='ajax/operation.php?acc_chart_accounts='+chart_accounts+'&acc_branch='+acc_branch;
    /*if(arguments[0]!=undefined){
    if(arguments[0]=='all'){
    urlString+='&show_all=1';
    }
    else{
    lgId=arguments[0];
    }
    }*/
    //    alert(branch_id+' '+urlString);
    $(".search_select_drop").select2();
    jx.load(urlString,function(data){
        $('#'+leger_id).html(data);
        $(".search_select_drop").select2();
        //        if(lgId!=0){$('#'+leger_id).val(lgId);}
    });
}
function accounts_payable(sby,ord){
    $('#accounts_payable').html(loadingImage);
    var acc_branch      = $('#pur_branch').val();
    var filter_by       = $('#filter_by').val();
    var filter_sub      = $('#filter_sub').val();
    var skip_ziro           = 0;
    checkbox = $('#skip_ziro');if(checkbox[0].checked == true){skip_ziro=1;}
    var searchString= 'ajax/operation.php?accounts_payable='+filter_by+'&filter_sub='+filter_sub+'&acc_branch='+acc_branch+'&sby='+sby+'&ord='+ord;
    if(skip_ziro==1){searchString+='&ziro='+skip_ziro;}
    jx.load(searchString,function(data){
        //         alert(data)
        jsonToTable(data);});
}
function accounts_receivable(sby,ord){
    $('#accounts_receivable').html(loadingImage);
    var acc_branch      = $('#pur_branch').val();
    var filter_by       = $('#filter_by').val();
    var filter_sub      = $('#filter_sub').val();
    var skip_ziro           = 0;
    checkbox = $('#skip_ziro');if(checkbox[0].checked == true){skip_ziro=1;}
    var searchString= 'ajax/operation.php?accounts_receivable='+filter_by+'&filter_sub='+filter_sub+'&acc_branch='+acc_branch+'&sby='+sby+'&ord='+ord;
    if(skip_ziro==1){searchString+='&ziro='+skip_ziro;}
    jx.load(searchString,function(data){jsonToTable(data);});
}
function accTypeChange(){
    var ch_type=$('#ch_type').val();
    $('#ch_posting_debit').html('<h4>Loading...</h4>');
    if(ch_type=='3'){
        if(arguments[0]!=undefined){
            if(arguments[0]=='c'){
                $('#cna_id').val('');
                $('.ch_inve_tr').attr('class','ch_inve_tr font_normal');
            }
        }
        $('#ch_posting_debit').html('');
        $('#acc_branch').attr('disabled',false);
        $('#acc_chart_accounts').attr('disabled',false);
        $('#acc_ladger').attr('disabled',false);
        $('#ch_submit').show();
        $('#ch_post').hide();
    }
    else if(ch_type==4){
        $('#acc_branch').attr('disabled',true);
        $('#acc_chart_accounts').attr('disabled',true);
        $('#acc_ladger').attr('disabled',true);
        var acc_branch=$('#acc_branch').val();
        var searchString='ajax/operation.php?cheque_n_advance_type_change='+acc_branch;
        jx.load(
            searchString,function(data){
                $('#ch_posting_debit').html(data);
                var ch_id=$('#ch_id').val();
                if(ch_id!=''){
                    $('#ch_submit').hide();
                    $('#ch_post').show();
                }
                $(".search_select_drop").select2();
        });
    }
    else{
        $('#acc_branch').attr('disabled',false);
        $('#acc_chart_accounts').attr('disabled',false);
        $('#ch_posting_debit').html('Invalid Entry / Posting');
        $('#acc_ladger').html('Invalid Entry / Posting');
        $('#ch_submit').show();
        $('#ch_post').hide();
    }
}
function autocoplete_sup_city(string){
    var oldString = $('#sup_country_olsn').val();
    if(oldString != string){
        jx.load('ajax/operation.php?get_city='+string,function(data){
            $('#com_citys').html(data);
            $('#sup_country_olsn').val(string);
        });
    }
}
function adjust_submit(){
    clear_message('');
    var submitBtnId='#invoice_submit_btn';
    var submitBtnTxt='Post';
    $(submitBtnId).val(submitBtnTxt+'....');

    var adj_branch      = parse_int($('#adj_branch').val());
    var adj_date        = $('#adj_date').val();
    var adj_mode        = $('#adj_mode').val();
    var iId             = name_array_value('sell_p_pid','v');
    var adj_qty         = name_array_value('adjust_qty','h');
    var adj_remarks     = name_array_value('adj_remarks','v')
    var errorSet        =0;
    var allString       =[];
    //alert(adj_branch);

    if(adj_branch==0){creat_message_forhtml('','Please select a branch.','m');errorSet=1;$('#invoice_submit_btn').val('Post');}
    else if(iId==0){creat_message_forhtml('','Please select a valid product.','m');errorSet=1;$('#invoice_submit_btn').val('Post');}
        else if(adj_qty==0){creat_message_forhtml('','Please enter adjust quantity.','m');errorSet=1;$('#invoice_submit_btn').val('Post');}
            else if(adj_remarks==0){creat_message_forhtml('','Please enter adjust remarks.','m');errorSet=1;$('#invoice_submit_btn').val('Post');}

    var sendString='new_adjust='+adj_branch+'&adj_date='+adj_date+'&adj_mode='+adj_mode+'&iId='+iId+'&adj_qty='+adj_qty+'&adj_remarks='+adj_remarks;

    if(allString.length>0){
        for(i=0;i<allString.length;i++){
            sendString+='&'+allString[i];
        }
    }else{sendString+='&del=N/A';} 
    if(errorSet==0){     
        $.ajax({
            type: "POST",
            url: "ajax/operation.php",
            data: sendString,
            success:function(data){   
                var cStrint = data.split('|');
                if(cStrint[0]=='s'){
                    var resetArray = ['c_i_code','adj_qty','adj_remarks'];
                    var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                    $('#adjust_note_list').html('');
                    $('#form_auto_submit_btn').val('submit');
                    onlySubmitJavascriptNeed();
                    $('#form_auto_submit').submit();
                    $('#draft_no').html('none');
                }
                creat_message_forhtml('',cStrint[1],'');$('#invoice_submit_btn').val('Post');
            }
        });
    }

} 
function chAndAdvRmrks(){
    $("#yourdropdownid option:selected").text();
    var remarskTxt='Receive(';
    remarskTxt+=$("#ch_for option:selected").text();
    remarskTxt+=')fr ';
    remarskTxt+=$("#ch_for option:selected").text();
    remarskTxt+=' ';
    remarskTxt+=$("#acc_ladger option:selected").text();
    remarskTxt+=',';
    remarskTxt+=$("#ch_cheque").val();
    $('#ch_remarks').val(remarskTxt);
}
function chAndAdvRmrksPost(){
    clear_message('');
    var submitBtnId='#ch_post';
    var submitBtnTxt='Post';
    $(submitBtnId).val(submitBtnTxt+'...');

    var cna_id           = parse_int($('#cna_id').val());
    var ch_r_date       = $('#ch_r_date').val();
    var ch_p_date       = $('#ch_p_date').val();
    var ch_t_ladger  = parse_int($('#ch_t_ladger').val());
    var ch_amount       = parse_float($('#ch_amount').val());
    var ch_cheque       = encodeURIComponent($('#ch_cheque').val());
    var ch_remarks      = encodeURIComponent($('#ch_remarks').val());
    var ch_for          = $('#ch_for').val();
    var errorSet=0;
    if(cna_id<1){creat_message_forhtml('','Invalid Selection.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    else if(ch_t_ladger<1){creat_message_forhtml('','Invalid Debit Ledger.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
        else if(ch_amount<=0){creat_message_forhtml('','Invalid Amount.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
            else if(ch_remarks==''){creat_message_forhtml('','Remarks cannot be empty.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    /* var searchString='ajax/operation.php?finance_jve_submit=1&from_ch='+cna_id+
    '&ch_for='+ch_for+
    '&ch_r_date='+ch_r_date+
    '&ch_p_date='+ch_p_date+
    '&ch_amount='+ch_amount+
    '&ch_t_ladger_ch='+ch_t_ladger_ch+
    '&ch_ref='+ch_cheque+
    '&ch_remarks='+ch_remarks;
    */
    var ajaxSrting= 'ajax/operation.php?finance_jve_submit=1&from_ch='+cna_id+
    '&ch_t_ladger_ch='+ch_t_ladger+
    '&ch_p_date='+ch_p_date+
    '&ch_ref='+ch_cheque+
    '&ch_amount='+ch_amount+
    '&ch_remarks='+ch_remarks;

    if(errorSet==0){
        //            alert(ajaxSrting);
        jx.load(ajaxSrting,function(data){
            //                                        alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                $('#cna_id').val('');
                $('#ch_inve_tr'+cna_id).remove();
            }
            creat_message_forhtml('',rData[2],'d');
            $(submitBtnId).val(submitBtnTxt);
            setTrSerial();
        });
    }

}
function chAndAdvRmrksSubmit(){
    clear_message('');
    var submitBtnId='#ch_submit';
    var submitBtnTxt='Save';
    $(submitBtnId).val(submitBtnTxt+'...');
    var cna_id=parse_int($('#cna_id').val());
    var acc_branch=$('#acc_branch').val();
    var acc_ladger=$('#acc_ladger').val();
    var ch_type=$('#ch_type').val();
    var ch_for=$('#ch_for').val();
    var ch_r_date=$('#ch_r_date').val();
    var ch_p_date=$('#ch_p_date').val();
    var ch_amount=parse_float($('#ch_amount').val());
    var ch_cheque=encodeURIComponent($('#ch_cheque').val());
    var ch_remarks=encodeURIComponent($('#ch_remarks').val());
    var errorSet=0;
    if(ch_amount<=0){creat_message_forhtml('','Invalid Amount.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    if(ch_remarks==''){creat_message_forhtml('','Remarks cannot be empty.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    if(errorSet==0){
        var searchString='ajax/operation.php?cheque_n_advance='+acc_branch+
        '&cna_id='+cna_id+
        '&acc_ladger='+acc_ladger+
        '&ch_type='+ch_type+
        '&ch_for='+ch_for+
        '&ch_r_date='+ch_r_date+
        '&ch_p_date='+ch_p_date+
        '&ch_amount='+ch_amount+
        '&ch_ref='+ch_cheque+
        '&ch_remarks='+ch_remarks;
        jx.load(
            searchString,function(data){
                //                                        alert(data);
                var rData = data.split('|');
                if(rData[0]=='s'){
                    if(cna_id==0){
                        $('#ch_details_list').prepend(rData[1]);   
                    }else{
                        $('#ch_inve_tr'+cna_id).after(rData[1]);
                        $('#ch_inve_tr'+cna_id).remove();
                        $('#cna_id').val('');
                    }
                    setTrSerial();
                }
                else{creat_message_forhtml('',rData[1],'d');}
                $(submitBtnId).val(submitBtnTxt);
        });
    }
}
function chRemove(trId){
    if(confirm('Are you sure to parmanent remove this?')){
        var selecttrId  ='#ch_inve_tr'+trId;
        var searchString='ajax/operation.php?cheque_n_advance_remove='+trId;
        jx.load(
            searchString,function(data){
                //                alert(data);
                var rData = data.split('|');
                if(rData[0]=='s'){
                    $(selecttrId).hide();   
                }
                else{
                    creat_message_forhtml('',rData[1],'d');
                }
        });
    }
}
function chSelectForPost(trId){
    accTypeChange();
    //        trId='#'+trId;
    var selecttrId  ='#ch_inve_tr'+trId;

    $('.ch_inve_tr').attr('class','ch_inve_tr font_normal');
    $(selecttrId).attr('class','ch_inve_tr font_bold');
    //        alert(selecttrId)
    var cna_branch  = $(selecttrId+' .cna_branch').val();   $('#acc_branch').val(cna_branch);
    var ch_r_date   = $(selecttrId+' .ch_r_date').html();   $('#ch_r_date').val(ch_r_date);
    var ch_p_date   = $(selecttrId+' .ch_p_date').html();   $('#ch_p_date').val(ch_p_date);
    var ch_amount   = $(selecttrId+' .ch_amount').val();    $('#ch_amount').val(ch_amount);
    var ch_id       = $(selecttrId+' .cna_id').val();       $('#cna_id').val(ch_id);
    var ch_remarks  = $(selecttrId+' .ch_remarks').html();  $('#ch_remarks').val(ch_remarks);
    var ch_ch_no    = $(selecttrId+' .ch_ch_no').html();    $('#ch_cheque').val(ch_ch_no);
    var cna_chart   = $(selecttrId+' .cna_chart').val();    $('#acc_chart_accounts').val(cna_chart);
    var cna_ledger  = $(selecttrId+' .cna_ledger').val();
    acc_chart_accounts_change(cna_ledger);
}
function deleteSaleDetails(sellId){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+sellId).html(loadingImage);
    $('#s_r_d_tr_'+sellId).show();
    $('#s_r_d_'+sellId).show();
    jx.load('ajax/operation.php?delete_sale_details='+sellId,function(data){
        $('#s_r_d_'+sellId).html(data);
    });
}
function deletePurchaseDetails(purID){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+purID).html(loadingImage);
    $('#s_r_d_tr_'+purID).show();
    $('#s_r_d_'+purID).show();
    jx.load('ajax/operation.php?delete_purchas_details='+purID,function(data){
        $('#s_r_d_'+purID).html(data);
    });
}
function delivery_details(deliveryId){
    $('#delivery_details').html(loadingImage);
    $('.delivery_list').attr('class','delivery_list font_normal');
    $('#delivery_list_'+deliveryId).attr('class','delivery_list font_bold');
    var searchString= 'ajax/operation.php?delivery_details='+deliveryId;
    jx.load(searchString,function(data){$('#delivery_details').html(data);});
}
function delivery_serial(deliveryId,pId){
    $('.delivery_details').attr('class','delivery_details font_normal');
    $('#delivery_details_'+deliveryId+pId).attr('class','delivery_details font_bold');

    $('#delivery_serial').html(loadingImage);
    var searchString= 'ajax/operation.php?delivery_serial='+deliveryId+'&p_id='+pId;
    jx.load(searchString,function(data){$('#delivery_serial').html(data);});
}
function delivery_need_search(){
    $('#delivery_need_search').html(loadingImage);
    $('#delivery_prd_show').html('');
    $('#delivery_details').html('');
    $('#delivery_serial').html('');
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var branch = $('#branch').val();
    jx.load('ajax/operation.php?delivery_sale_report=1&st='+sDate+'&et='+eDate+'&branch='+branch,function(data){
        $('#delivery_need_search').html(data);
    });
}
function delivery_invoice_select(saleId){
    $('#delivery_prd_show').html(loadingImage);
    jx.load('ajax/operation.php?delivery_sale_details='+saleId,function(data){
        $('#delivery_prd_show').html(data);
    });
}
function delivery_full(saleId){
    if(confirm('Are you sure to full delivery?')){
        $('#delivery_details').html(loadingImage);
        jx.load('ajax/operation.php?delivery_full_new='+saleId,function(data){
            $('#delivery_details').html(data);
            $('#dl_p_'+saleId).html('&nbsp;');
            var contest_for_serial=$('#contest_for_serial').html();
            $('#contest_for_serial').html('');
            $('#delivery_serial').html(contest_for_serial);
        });
    }
}
function delivery_partial(saleId){
    if(confirm('Are you sure to block this invoice for partial delivery?')){
        $('#delivery_details').html(loadingImage);
        jx.load('ajax/operation.php?delivery_partial_form='+saleId,function(data){
            $('#delivery_details').html(data);
            $('#dl_f_'+saleId).html('&nbsp;');
            var contest_for_serial=$('#contest_for_serial').html();
            $('#contest_for_serial').html('');
            $('#delivery_serial').html(contest_for_serial);
        });
    }
}
function delivery_get_serial(deliveryCode){
    $('.dl_p_serial').hide();
    $('#dl_p_serial_'+deliveryCode).show();

}
function delivery_note_submit(deliveryId){
    if(confirm('Are you sure to Post this?')){
        var allString=new Array;
        var sendString='';
        var dl_ship_address =encodeURIComponent($('#dl_ship_address').val());
        var dl_attention    =encodeURIComponent($('#dl_attention').val());
        var dl_delivery_by  =encodeURIComponent($('#dl_delivery_by').val());
        var dl_delivery_man =encodeURIComponent($('#dl_delivery_man').val());
        var dl_comments     =encodeURIComponent($('#dl_comments').val());
        var ps='',searchID,searchSerial,searchPo,j,i;
        $('#delivery_products_list .delivery_product').each(function(){
            ps=$(this).val();
            j=1;
            $('#serial_inputs_'+ps+' .delivery_serials').each(function(){
                searchID=this.id;
                allString.push('product['+ps+']['+j+'][s]='+$('#'+searchID+' .delivery_serials_serial').html());
                allString.push('product['+ps+']['+j+'][p]='+$('#'+searchID+' .delivery_serials_po').html());
                j++;
            });
        });
        sendString+='&delivery_full_update='+deliveryId;
        sendString+='&dl_ship_address='+dl_ship_address;
        sendString+='&dl_attention='+dl_attention;
        sendString+='&dl_delivery_by='+dl_delivery_by;
        sendString+='&dl_delivery_man='+dl_delivery_man;
        sendString+='&dl_comments='+dl_comments;
        for(i=0;i<allString.length;i++){
            sendString+='&'+allString[i];
        }
        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: sendString,
            success: function (data){
                //                    alert(data);
                var rData = data.split('|');
                creat_message_forhtml('',rData[1],'d');
                if(rData[0]=='s'){
                    window.open(SITE_URL+'?print=delivery_details&delivery_details='+rData[2], '_blank');
                    delivery_need_search();
                }
            }
        });
    }
}
function deliveryNotePartEditSubmit(dId){
    if(confirm('Are you sure to Post this?')){
        var allString=new Array;
        var sendString='';
        var dl_ship_address =encodeURIComponent($('#dl_ship_address').val());
        var dl_attention    =encodeURIComponent($('#dl_attention').val());
        var dl_delivery_by  =encodeURIComponent($('#dl_delivery_by').val());
        var dl_delivery_man =encodeURIComponent($('#dl_delivery_man').val());
        var dl_comments     =encodeURIComponent($('#dl_comments').val());
        var ps='',searchID,searchSerial,searchPo,j,i;
        $('#delivery_products_list .delivery_product').each(function(){
            ps=$(this).val();
            allString.push('prd_qty['+ps+']='+$('#prd_qty_'+ps).html());
            j=1;
            $('#serial_inputs_'+ps+' .delivery_serials').each(function(){
                searchID=this.id;
                allString.push('product['+ps+']['+j+'][s]='+$('#'+searchID+' .delivery_serials_serial').html());
                allString.push('product['+ps+']['+j+'][p]='+$('#'+searchID+' .delivery_serials_po').html());
                j++;
            });
        });
        sendString+='&delivery_part_edit_submit='+dId;
        sendString+='&dl_ship_address='+dl_ship_address;
        sendString+='&dl_attention='+dl_attention;
        sendString+='&dl_delivery_by='+dl_delivery_by;
        sendString+='&dl_delivery_man='+dl_delivery_man;
        sendString+='&dl_comments='+dl_comments;
        for(i=0;i<allString.length;i++){
            sendString+='&'+allString[i];
        }
        //        alert(sendString);
        $.ajax({
            type: "POST",
            url: "ajax/operation.php",
            data: sendString,
            success: function (data){
                //                alert(data);
                var rData = data.split('|');
                creat_message_forhtml('',rData[1],'d');
                if(rData[0]=='s'){
                    //delivery_need_search();
                }
            }
        });
    }
}
function delivery_note_part_submit(saleId){
    if(confirm('Are you sure to Post this?')){
        var allString=new Array;
        var sendString='';
        var dl_ship_address =encodeURIComponent($('#dl_ship_address').val());
        var dl_attention    =encodeURIComponent($('#dl_attention').val());
        var dl_delivery_by  =encodeURIComponent($('#dl_delivery_by').val());
        var dl_delivery_man =encodeURIComponent($('#dl_delivery_man').val());
        var dl_comments     =encodeURIComponent($('#dl_comments').val());
        var ps='',searchID,searchSerial,searchPo,j,i;
        $('#delivery_products_list .delivery_product').each(function(){
            ps=$(this).val();
            allString.push('prd_qty['+ps+']='+$('#prd_qty_'+ps).html());
            j=1;
            $('#serial_inputs_'+ps+' .delivery_serials').each(function(){
                searchID=this.id;
                allString.push('product['+ps+']['+j+'][s]='+$('#'+searchID+' .delivery_serials_serial').html());
                allString.push('product['+ps+']['+j+'][p]='+$('#'+searchID+' .delivery_serials_po').html());
                j++;
            });
        });
        sendString+='&delivery_note_part_submit='+saleId;
        sendString+='&dl_ship_address='+dl_ship_address;
        sendString+='&dl_attention='+dl_attention;
        sendString+='&dl_delivery_by='+dl_delivery_by;
        sendString+='&dl_delivery_man='+dl_delivery_man;
        sendString+='&dl_comments='+dl_comments;
        for(i=0;i<allString.length;i++){
            sendString+='&'+allString[i];
        }
        //                    alert(sendString);
        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: sendString,
            success: function (data){
                //                alert(data);
                var rData = data.split('|');
                creat_message_forhtml('',rData[1],'d');
                if(rData[0]=='s'){
                    window.open(SITE_URL+'?print=delivery_details&delivery_details='+rData[2], '_blank');
                    delivery_need_search();
                }
            }
        });
    }
}
function delivery_branch_change(){
    $('#cus_i_code').html('<option value="">Loading...</option>');
    $('#sales_by').html('<option value="">Loading...</option>');
    $('.search_select_drop').select2();
    var branchId=parse_int($('#sale_branch').val());
    if(branchId!=0){
        jx.load('ajax/operation.php?branch_customer_to_option='+branchId,function(data){$('#cus_i_code').html(data);$('.search_select_drop').select2();});
        jx.load('ajax/operation.php?branch_user_to_option='+branchId,function(data){$('#sales_by').html(data);$('.search_select_drop').select2();});
    }else{
        $('#cus_i_code').html('<option value="">Select branc for customer</option>');
        $('#sales_by').html('<option value="">All</option>');
    }
    $('.search_select_drop').select2();
}
function delivery_set_serial(deliveryCode){
    clear_message('cus_msg_show');
    //alert('#dl_p_serial_'+deliveryCode+' .dl_p_serial_input');
    var dl_p_serial_input=$('#dl_p_serial_'+deliveryCode+' .dl_p_serial_input').val();
    var dl_p_po_input=$('#dl_p_serial_'+deliveryCode+' .dl_p_po_input').val();
    if(dl_p_po_input==''&&dl_p_serial_input==''){
        creat_message_forhtml('cus_msg_show','Please inser value of any of Serial and PO.','m');
    }
    else{
        var cUniString=makeid();
        var curDelID='delivery_serials'+deliveryCode+'_'+cUniString;
        var nextHtml = '<tr id="'+curDelID+'" class="delivery_serials"><td contenteditable="true" class="delivery_serials_serial">'+
        dl_p_serial_input+'</td><td contenteditable="true" class="delivery_serials_po">'+
        dl_p_po_input+'</td><td><a href="javascript:void();" onclick="remove_row_by_id('+"'"+
        curDelID+"'"+')" style="color:red;">X</a></td></tr>';
        $('#serial_inputs_'+deliveryCode).prepend(nextHtml);
        $('#dl_p_serial_'+deliveryCode+' .dl_p_serial_input').val('');
        $('#dl_p_serial_'+deliveryCode+' .dl_p_po_input').val('');
    }
}
function dropDownBrandChange(returnType,haveAllOption,selectBrandId,selectCatId,selectItemId){
    $('#c_cate').html('<option value="">Loading...</option>');
    $('#c_i_code').html('<option value="">Loading...</option>');
    $(".search_select_drop").select2();
    var c_brand = $('#c_brand').val();
    var allItem = '';
    var searchString='ajax/operation.php?category_list='+c_brand;
    if(typeof haveAllOption !== "undefined") {
        if(haveAllOption!=''){
            searchString+='&all=1';
        }
        var haveAllItem=haveAllOption.split('|');
        if(haveAllItem[1]!='undefined'){
            allItem=haveAllItem[1];
        }
    }
    if(typeof selectBrandId === "undefined") {selectBrandId='';}
    if(typeof selectItemId === "undefined") {selectItemId='';}

    jx.load(searchString,function(data){
        if(returnType=='cat_change'){
            if(typeof selectCatId === "undefined") {
                $('#c_cate').html(data);
                selectCatId=$('#c_cate').val();
            }
            dropDownCategoryChange(data,allItem,selectBrandId,selectCatId,selectItemId)
        }else{
            $('#c_cate').html(data);
            $(".search_select_drop").select2();
        }
    });
}
function dropDownCategoryChange(catHtml,selectText,selectBrandId,selectCatId,selectItemId){
    var c_brand = '';
    var c_cate = '';
    var loadItem=0;
    if(typeof catHtml=== "undefined"){
        catHtml='';
        loadItem=1
    }
    else if(catHtml=='load'){
        catHtml='';
        loadItem=1
    }
    if(loadItem==1){
        $('#c_i_code').html('<option value="">Loading...</option>');
        $(".search_select_drop").select2();
    }
    if(typeof selectText    === "undefined"){selectText='';}
    if(typeof selectBrandId === "undefined"){selectBrandId='';}
    if(typeof selectCatId   === "undefined"){selectCatId='';}
    if(typeof selectItemId  === "undefined"){selectItemId='';}
    if(selectBrandId!=''){c_brand=selectBrandId;}else{c_brand=$('#c_brand').val();}
    if(selectCatId!=''){c_cate=selectCatId;}else{c_cate=$('#c_cate').val();}
    var searchString='ajax/operation.php?product_list=1&need_option=1&c_brand='+c_brand+'&c_cate='+c_cate;
    if(selectText!=''){searchString+='&all='+selectText;}

    jx.load(searchString,function(data){
        if(catHtml!=''){
            $('#c_cate').html(catHtml);
        }
        if(selectCatId!=''){
            $('#c_cate').val(selectCatId);
        }
        $('#c_i_code').html(data);
        selectItemId=parse_int(selectItemId);
        if(selectItemId!=0){
            $('#c_i_code').val(selectItemId);
        }
        $(".search_select_drop").select2();
    });
}
function dep_med_ch(dmId){
    $('#d_r_name').html($('#dep_ref_name_'+dmId).val());
}
function editPurchaseDetails(purID){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+purID).html(loadingImage);
    $('#s_r_d_tr_'+purID).show();
    $('#s_r_d_'+purID).show();
    jx.load('ajax/operation.php?edit_purchas_details='+purID,function(data){
        $('#s_r_d_'+purID).html(data);
    });
}
function editSaleDetails(sellId){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+sellId).html(loadingImage);
    $('#s_r_d_tr_'+sellId).show();
    $('#s_r_d_'+sellId).show();
    jx.load('ajax/operation.php?edit_sale_details='+sellId,function(data){
        $('#s_r_d_'+sellId).html(data);
    });
}
function financeSearchTermChange(checkedStatus){
    if(checkedStatus.checked){
        $('#startdate').attr('disabled',true);
        $('#enddate').attr('disabled',true);
    }
    else{
        $('#startdate').attr('disabled',false);
        $('#enddate').attr('disabled',false);
    }
}
function finance_ledger_statment(sby,ord){
    $('#finance_ledger_statment').html(loadingImage);
    var acc_branch          = $('#acc_branch').val();
    var sDate               = $('#startdate').val();
    var eDate               = $('#enddate').val();
    var acc_chart_accounts  = $('#acc_chart_accounts').val();
    var acc_ladger          = $('#acc_ladger').val();
    var acc_ladger_id       = $('#acc_ladger_id').val();
    var l_code              = $('#l_code').val();
    var date_between        = 1;
    var skip_ziro           = 0;
    var checkbox = $('#search_mode');if(checkbox[0].checked == true){date_between=0;}
    checkbox = $('#skip_ziro');if(checkbox[0].checked == true){skip_ziro=1;}

    var urlString= 'ajax/operation.php?ledger_statment=1&acc_branch='+acc_branch+'&st='+sDate+'&acc_ladger_id='+acc_ladger_id+'&et='+eDate+'&ch_acc='+acc_chart_accounts+'&acc_ladger='+acc_ladger+'&l_code='+l_code+'&date_between='+date_between+'&skip_ziro='+skip_ziro+'&sby='+sby+'&ord='+ord;
    jx.load(urlString,function(data){jsonToTable(data);});
}
function finance_ledger_summary(sby,ord){
    $('#finance_ledger_summery').html(loadingImage);
    var acc_branch          = $('#acc_branch').val();
    var sDate               = $('#startdate').val();
    var eDate               = $('#enddate').val();
    var acc_chart_accounts  = $('#acc_chart_accounts').val();
    var date_between        = 1;
    //    var skip_ziro           = 0;
    var checkbox            = $('#search_mode');if(checkbox[0].checked == true){date_between=0;}
    //    checkbox                = $('#skip_ziro');if(checkbox[0].checked == true){skip_ziro=1;}

    var urlString= 'ajax/operation.php?ledger_summary=1&acc_branch='+acc_branch+'&st='+sDate+'&et='+eDate+'&ch_acc='+acc_chart_accounts+'&date_between='+date_between+'&sby='+sby+'&ord='+ord;//+'&skip_ziro='+skip_ziro;
    jx.load(urlString,function(data){jsonToTable(data);});
}
function finance_trial_balance(sby,ord){
    $('#finance_trial_balance').html(loadingImage);
    var acc_branch          = $('#acc_branch').val();
    var sDate               = $('#startdate').val();
    var eDate               = $('#enddate').val();
    var acc_chart_accounts  = $('#acc_chart_accounts').val();
    var date_between        = 1;
    var checkbox = $('#search_mode');if(checkbox[0].checked == true){date_between=0;}

    var urlString= 'ajax/operation.php?finance_trial_balance=1&acc_branch='+acc_branch+'&st='+sDate+'&et='+eDate+'&ch_acc='+acc_chart_accounts+'&date_between='+date_between+'&sby='+sby+'&ord='+ord;
    jx.load(urlString,function(data){
        //            alert(data);
        jsonToTable(data);
    });
}
function final_total_count(n){
    var finalTotal  = parse_float(0);
    var tempTotal   = parse_float(0);
    $('.p_inv_total').each(function(){
        tempTotal=0;
        tempTotal = parse_float($(this).html());
        //        alert(tempTotal);
        finalTotal += tempTotal;
    });
    var discount = parse_float($('#fn_discount').val());
    var grand_total = finalTotal - discount;
    finalTotal = dicimalTow(finalTotal);
    grand_total = dicimalTow(grand_total);
    $('#fn_total').val(finalTotal);
    $('#fn_payable').val(grand_total);
    if(n!='dd')final_total_count('dd');
}
function instant_search_for_purchase(){
    var hideId = new Array;
    var i=0,d=0;
    var searchArray = ["ss_item","ss_manuf","ss_brand","ss_cate","ss_model","ss_color","ss_size","ss_wgt","ss_tax"];
    for(i=0;i<searchArray.length;i++){
        var idName= searchArray[i];
        var re = new RegExp($('#'+idName).val(),'i');
        $('.'+idName).each(function(){
            var parent_id = $(this).closest('tr ').attr('id'); 
            if($(this).html().match(re)){
                if(hideId.indexOf(parent_id)==-1){$('#'+parent_id).show();}
                else{hideId[d]=parent_id;d++;}
            }else{
                hideId[d]=parent_id;d++;
                $('#'+parent_id).hide();
            };
        });

    }
    for(i=0;i<hideId.length;i++){$('#'+hideId[i]).hide();}
}
function instant_search_for_sell_product(pt){
    var hideId = new Array;
    var i=0,d=0;
    var searchArray = ["ss_item","ss_manuf","ss_brand","ss_cate","ss_model","ss_color","ss_size","ss_wgt","ss_tax"];
    for(i=0;i<searchArray.length;i++){
        var className   = searchArray[i];
        var re = new RegExp($('#'+pt+searchArray[i]).val(),'i');
        $('#'+pt+'popupprd tr .'+className).each(function(){
            var parent_id = $(this).closest('tr ').attr('id'); 
            if($(this).html().match(re)){
                if(hideId.indexOf(parent_id)==-1){$('#'+parent_id).show();}
                else{hideId[d]=parent_id;d++;}
            }else{
                hideId[d]=parent_id;d++;
                $('#'+parent_id).hide();
            };
        });

    }
    for(i=0;i<hideId.length;i++){$('#'+hideId[i]).hide();}
}
function instant_search_for_customer(){
    var hideId = new Array;
    var i=0,d=0;
    var searchArray = ["cus_company","cus_acc_numb","cus_cont_person","cus_country","cus_city","cus_email","cus_ballance"];
    for(i=0;i<searchArray.length;i++){
        var idName= searchArray[i];
        var re = new RegExp($('#'+idName).val(),'i');
        $('.'+idName).each(function(){
            var parent_id = $(this).closest('tr ').attr('id'); 
            if($(this).html().match(re)){
                if(hideId.indexOf(parent_id)==-1){$('#'+parent_id).show();}
                else{hideId[d]=parent_id;d++;}
            }else{
                hideId[d]=parent_id;d++;
                $('#'+parent_id).hide();
            };
        });

    }
    for(i=0;i<hideId.length;i++){$('#'+hideId[i]).hide();}
}
function invoice_submit(save_type){
    if(save_type=='draft'){var submitBtnId='#invoice_draft_btn';var submitBtnTxt='Submit';}
    else{var submitBtnId='#invoice_submit_btn';var submitBtnTxt='Post';}
    $(submitBtnId).val(submitBtnTxt+'....');
    var order_date      = $('#order_date').val();
    var pm_date         = $('#pm_date').val();
    var sup_inv_no      = $('#sup_inv_no').val();
    var draft_no        = $('#draft_no').html();
    var invoice_no      = $('#invoice_no').val();
    var received_date   = $('#received_date').val();
    var pur_remarks     = encodeURIComponent($('#pur_remarks').val());
    var pay_terms       = encodeURIComponent($('#pay_terms').val());
    var branch          = parse_int($('#branch').val());
    var supplier_id     = parse_float($('#supplier_id').val());
    var invoice_total   = parse_float($('#fn_total').val());
    var discount        = parse_float($('#fn_discount').val());
    var net_payable     = parse_float($('#fn_payable').val());
    var p_pid           = name_array_value('p_inv_p_pid','v');
    var p_inv_qunt      = name_array_value('p_inv_qty','h');
    var p_unit_price    = name_array_value('p_inv_price','h');

    var errorSet=0;
    if(branch==0){
        creat_message_forhtml('','Please select a branch.','m');
        errorSet=1;$(submitBtnId).val(submitBtnTxt);
    }
    //    if(save_type!='draft'){
    if(supplier_id==0){
        creat_message_forhtml('','Please select a supplier.','m');
        $(submitBtnId).val(submitBtnTxt);
        errorSet=1;
    }
    else if(p_pid==''){
        creat_message_forhtml('','Item list is empty.','m');
        $(submitBtnId).val(submitBtnTxt);
        errorSet=1;
    }
    else if(discount>invoice_total){
        creat_message_forhtml('','Invalid discount amount.','m');
        $(submitBtnId).val(submitBtnTxt);
        errorSet=1;
    }
    else if(net_payable<=0){
        creat_message_forhtml('','Invalid net payable amount.','m');
        $(submitBtnId).val(submitBtnTxt);
        errorSet=1;
    }
    //    }
    //else{alert(save_type);}
    //errorSet=1;
    //alert('ajax/operation.php?new_purchase=1&save_type='+save_type+'&draft_no='+draft_no+'&order_date='+order_date+'&invoice_no='+invoice_no+'&received_date='+received_date+'&supplier_id='+supplier_id+'&pur_remarks='+pur_remarks+'&branch='+branch+'&invoice_total='+invoice_total+'&discount='+discount+'&p_pid='+p_pid+'&p_inv_qunt='+p_inv_qunt+'&p_unit_price='+p_unit_price);
    if(errorSet==0){
        var sendString = 'ajax/operation.php?new_purchase=1&save_type='+save_type+
        '&draft_no='+draft_no+
        '&pm_date='+pm_date+
        '&sup_inv_no='+sup_inv_no+
        '&order_date='+order_date+
        '&received_date='+received_date+
        '&supplier_id='+supplier_id+
        '&pur_remarks='+pur_remarks+
        '&pay_terms='+pay_terms+
        '&branch='+branch+
        '&invoice_total='+invoice_total+
        '&discount='+discount+
        '&p_pid='+p_pid+
        '&p_inv_qunt='+p_inv_qunt+
        '&p_unit_price='+p_unit_price;
        jx.load(sendString,function(data){
            //            alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                if(save_type!='draft'){
                    //var resetArray = ['supplier_id','fn_total','fn_discount','pur_remarks','fn_payable'];
                    //var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                    //$('#pr_dt_sh').html('');
                    //window.open(SITE_URL+'?print=purchase_details&purchase_details='+rData[1], '_blank');
                    //                    window.open(SITE_URL+'?module=purchase_report','_self');
                    $('#inv_no').html(rData[1]);
                    $('#sub_btns').html('');

                    //alert(SITE_URL+'?print=purchase_details&purchase_details='+rData[1]);
                    //alert('{'+save_type+"}\n{"+draft+"+");
                }
                else{
                    window.open(SITE_URL+'?module=purchase_drafts','_self');
                }
            }
            creat_message_forhtml('',rData[2],'d');
            $('#go_to_page_top').click();
            $(submitBtnId).val(submitBtnTxt);
        });
    }
}

function income_statement(){
    $('#income_statement').html(loadingImage);
    var acc_branch  = $('#acc_branch').val();
    var date_between  = 1;
    var checkbox = $('#search_mode');if(checkbox[0].checked == true){date_between=0;}
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var acc_exp_acc  = $('#acc_exp_acc').val();
    //    alert(acc_exp_acc)
    var sType       = $('input[name=s_type]:checked').val(); 
    var urlString= 'ajax/operation.php?income_statement='+acc_branch+'&acc_exp='+acc_exp_acc+'&date_between='+date_between+'&s_type='+sType+'&st='+sDate+'&et='+eDate;
    jx.load(urlString,function(data){jsonToTable(data);});
}

function balance_sheet(){
    $('#balance_sheet').html(loadingImage);
    var acc_branch  = $('#acc_branch').val();
    var urlString= 'ajax/operation.php?balance_sheet='+acc_branch;
    jx.load(urlString,function(data){jsonToTable(data);});
}

function jsonConvert(str) {
    clear_message('');
    try {
        var jsStr =JSON.parse(str);
        return jsStr;
    } catch (err) {
        var errTxt='{"status": "0","htmlSetId":"message_show_box","message": [{"m":"'+ encodeURIComponent(err+'<br><pre>'+str+'</pre>')+'"}]}';
        return JSON.parse(errTxt);
    }
}
//function jsonExportXls(){jsonToTable(mainJson,'Yes');}
function jsonExportXls(){
    try{
        var jsonString=JSON.stringify(mainJson);
        if(jsonString!=undefined){
            if(mainJson.fromdb=='undefined'||mainJson.fromdb==undefined){
                $('#pdf_json').val(encodeURIComponent(jsonString));}
            else{$('#pdf_json').val(mainJson.fromdb);}
            $('#json_form_type').val('e');
            $("#pdf_json_form").submit();
        }
        else{alert('Any Report not set');}
    }catch(err){alert('Any Report not set');}
}
function jsonToPDF(){
    try{
        var jsonString=JSON.stringify(mainJson);
        if(jsonString!=undefined){
            if(mainJson.fromdb=='undefined'||mainJson.fromdb==undefined){$('#pdf_json').val(encodeURIComponent(jsonString));}
            else{$('#pdf_json').val(mainJson.fromdb);}
            $('#json_form_type').val('p');
            setTimeout(function(){
                $("#pdf_json_form").submit();
                },200);

        }
        else{alert('Any Report not set');}
    }catch(err){alert('Any Report not set');}
}
function jsonToTable(rJson,excelOutput){
    var setClass=0;
    excelOutput = typeof excelOutput !== 'undefined' ? excelOutput : 'No';
    if(typeof rJson !== 'object'){ rJson = jsonConvert(rJson); }
    if(rJson.status==1){
        if (typeof rJson.upMainJson != 'undefined') {mainJson=rJson;setClass=1;}
        var html='';
        if(excelOutput!='Yes'){
            if (typeof rJson.divClass!='undefined') {html+='<div class="'+rJson.divClass+'">';}
            html+='<table class="'+rJson.tableClass+'">';
        }
        else{
            html+='<table>';
        }
        var tHeadStart=0;
        var tBodyStart=0;
        var tFootStart=0;
        var tmpString='';
        var tmpString2='';
        var classString='';
        var idString='';
        var labelString='';
        var nameString='';
        var onclickString='';
        var onclickArgs='';
        var onChangeString='';
        var inpChecked='';
        var onChangeArg='';
        var setIDname='';
        var fxHdCls='';

        $.each(rJson,function(ind,obj){
            if(ind=='thead'){
                if(excelOutput!='Yes'){
                    if(tHeadStart==0){html+='<thead>';tHeadStart=1;}
                }
                $.each(obj,function(ind2,obj2){
                    $.each(obj2,function(ind3,obj3){
                        $.each(obj3,function(ind4,obj4){
                            tmpString=obj4.t;
                            if(tmpString==''){tmpString='&nbsp;';}
                            if(excelOutput!='Yes'){
                                if (typeof obj4.sby != 'undefined') {
                                    tmpString='<a href="javascript:void();" onclick="'+sortingFunction(rJson.sortingFunction,obj4.sby,rJson.cSby,rJson.cOrd)+'">'+obj4.t+'</a>';
                                }
                                else if(typeof obj4.hrf != 'undefined') {
                                    tmpString='<a href="'+obj4.hrf+'">'+obj4.t+'</a>';
                                }
                            }
                            tmpString2='';
                            if(excelOutput!='Yes'){
                                if(typeof obj4.class!= undefined&&typeof obj4.class!= 'undefined') {
                                    tmpString2+='class="'+obj4.class+'"';
                                }
                                if(typeof obj4.width!= undefined&&typeof obj4.width!= 'undefined') {
                                    tmpString2+='style="width:'+obj4.width+'px"';
                                }
                            }
                            if(excelOutput=='Yes'){
                                if(typeof obj4.onlyhtml=='undefined') {
                                    html+='<th '+tmpString2+'>'+tmpString+'</th>';
                                }
                            }else{html+='<th '+tmpString2+'>'+tmpString+'</th>';}
                        });
                    });
                });
            }
            else if(ind=='tbody'){
                if(excelOutput!='Yes'){
                    if(tHeadStart==1){html+='</thead>';tHeadStart=2;}
                    if(tBodyStart==0){html+='<tbody>';tBodyStart=1;}
                }
                $.each(obj,function(ind2,obj2){
                    html+='<tr>';
                    $.each(obj2,function(ind3,obj3){
                        $.each(obj3,function(ind4,obj4){
                            if(typeof obj4.hrf!= 'undefined') {
                                if(typeof obj4.trg!= 'undefined') {
                                    tmpString2='';
                                    if(obj4.trg=='b') {
                                        tmpString2='target="_blank"';
                                    }
                                }
                                tmpString='<a href="'+obj4.hrf+'" '+tmpString2+'>'+obj4.t+'</a>';
                                tmpString2='';
                            }
                            else{tmpString=obj4.t;}
                            tmpString2='';
                            classString='';
                            onclickString='';
                            onChangeString='';
                            inpChecked='';
                            onChangeArg='';
                            idString='';
                            labelString='';
                            setIDname='';
                            if(excelOutput!='Yes'){
                                try{tmpString2= rJson.thead[0][ind3][0].class}catch(err){}
                                if(tmpString2!='undefined'&&tmpString2!=''&&tmpString2!=undefined){
                                    classString=tmpString2+' ';tmpString2='';
                                }else{tmpString2='';}
                                if(typeof obj4.class!= 'undefined') {
                                    classString+=obj4.class;
                                }
                                if(classString!=''){
                                    tmpString2='class="'+classString+'"';
                                }
                                if(typeof obj4.width!= undefined&&typeof obj4.width!= 'undefined') {
                                    tmpString2+='style="width:'+obj4.width+'px"';
                                }

                                try{boxInput= rJson.thead[0][ind3][0].input}catch(err){boxInput='';}
                                if(boxInput!=''&&boxInput!=undefined){
                                    try{classString= rJson.thead[0][ind3][0].input[0].class}catch(err){}
                                    if(classString!=''&&classString!=undefined){classString=' class="'+classString+'"'}
                                    try{idString= rJson.thead[0][ind3][0].input[0].inpID}catch(err){}
                                    if(idString!=''&&idString!=undefined){
                                        if(typeof obj4.input[0].inpID!= 'undefined'){idString+=obj4.input[0].inpID;}
                                        try{labelString= rJson.thead[0][ind3][0].input[0].inpLabel}catch(err){}
                                        if(labelString!=''&&labelString!=undefined){
                                            labelString='<label for="'+idString+'"><label>';
                                        }
                                        idString=' id="'+idString+'"'
                                    }
                                    try{nameString= rJson.thead[0][ind3][0].input[0].inpName}catch(err){}
                                    if(nameString!=''&&nameString!=undefined){
                                        if(typeof obj4.input[0].inpName!= 'undefined') {nameString+=obj4.input[0].inpName;}
                                        try{setIDname= rJson.thead[0][ind3][0].input[0].setIDname}catch(err){}
                                        if(setIDname!=''&&setIDname!=undefined){nameString+=obj4.input[0].inpID}
                                        nameString=' name="'+nameString+'"'
                                    }
                                    try{onChangeString= rJson.thead[0][ind3][0].onChange}catch(err){onChangeString='';}

                                    if(onChangeString!=''&&onChangeString!=undefined){
                                        onChangeString='onchange="'+onChangeString;
                                        try{onChangeArg= rJson.thead[0][ind3][0].onChangeArg}catch(err){onChangeArg='';}
                                        if(onChangeArg==undefined){onChangeArg='';}
                                        if(typeof obj4.input[0].onChangeArg!= 'undefined') {onChangeArg+=obj4.input[0].onChangeArg;}
                                        onChangeString+='('+onChangeArg+')"';


                                    }else{onChangeString='';}
                                    if(typeof obj4.input[0].inpChecked!= 'undefined') {inpChecked=obj4.input[0].inpChecked;}
                                    if(inpChecked==undefined){inpChecked='';}
                                    if(inpChecked!=''){
                                        if(inpChecked==1){inpChecked=' checked="checked"';}
                                    }
                                    tmpString='<input type="'+boxInput[0].type+'"'+idString+classString+nameString+onChangeString+inpChecked+'>'+labelString;

                                }else{
                                    try{onclickString= rJson.thead[0][ind3][0].onClick}catch(err){}
                                    if(onclickString!=''&&onclickString!=undefined){
                                        try{onclickArgs= rJson.thead[0][ind3][0].onClickArg}catch(err){}
                                        if(typeof onclickArgs=='undefined'){onclickArgs='';}
                                        if(typeof obj4.onclickArg!= 'undefined') {onclickArgs+=obj4.onclickArg;}
                                        if(onclickArgs!=''&&onclickArgs!='undefined'){
                                            onclickString+='('+onclickArgs+')';
                                        }
                                        tmpString='<a href="javascript:void();" onclick="'+onclickString+'">'+tmpString+'</a>';
                                    }
                                }
                            }
                            if(tmpString==''){tmpString='&nbsp;';}

                            if(typeof obj4.tb!= 'undefined') {tmpString='<b>'+tmpString+'</b>';}
                            if(excelOutput=='Yes'){
                                try{onclickString= rJson.thead[0][ind3][0].onlyhtml}catch(err){}
                                if(onclickString!=''&&onclickString!=undefined){onclickString=0;}else{onclickString=1;}
                            }else{onclickString=1;}
                            if(onclickString==1){
                                html+='<td '+tmpString2+'>'+tmpString+'</td>';
                            }
                        });
                    });
                    html+='</tr>';
                    //                    $('#'+rJson.htmlSetId).html(html);
                    //                    html='';
                });
            }
            else if(ind=='tfoot'){
                if(excelOutput!='Yes'){
                    if(tBodyStart==1){html+='</tbody';tBodyStart=2;}
                    if(tFootStart==0){html+='<tfoot>';tFootStart=1;}
                }
                $.each(obj,function(ind2,obj2){
                    html+='<tr>';
                    $.each(obj2,function(ind3,obj3){
                        $.each(obj3,function(ind4,obj4){
                            if(typeof obj4.hrf!= 'undefined') {
                                if(typeof obj4.trg!= 'undefined') {
                                    tmpString2='';
                                    if(obj4.trg=='b') {
                                        tmpString2='target="_blank"';
                                    }
                                }
                                tmpString='<a href="'+obj4.hrf+'" '+tmpString2+'>'+obj4.t+'</a>';
                                tmpString2='';
                            }
                            else{tmpString=obj4.t;}
                            tmpString2='';
                            classString='';
                            if(excelOutput!='Yes'){
                                try{
                                    tmpString2= rJson.thead[0][ind3][0].class
                                }catch(err){}
                                if(tmpString2!='undefined'&&tmpString2!=''&&tmpString2!=undefined){
                                    classString=tmpString2+' ';tmpString2='';
                                }else{tmpString2='';}
                                if(typeof obj4.class!= 'undefined') {
                                    classString+=obj4.class;
                                }
                                if(classString!=''){
                                    tmpString2='class="'+classString+'"';
                                }
                            }
                            if(tmpString==''){tmpString='&nbsp;';}
                            html+='<td '+tmpString2+'><b>'+tmpString+'</b></td>';
                        });
                    });
                    html+='</tr>';
                });
            }
            else if(ind=='total'){
                $.each(obj,function(ind2,obj2){
                    if(obj2.type=='table'){
                        jsonToTable(obj2.table);
                    }
                });
            }
            else if(ind=='total2'){
                $.each(obj,function(ind2,obj2){
                    if(obj2.type=='table'){
                        jsonToTable(obj2.table);
                    }
                });
            }
        });
        if(excelOutput!='Yes'){
            if(tHeadStart==1){html+='</thead>';}
            if(tBodyStart==1){html+='</tbody>';}
            if(tFootStart==1){html+='</tfoot>';}
        }
        html+='</table>';
        //    alert(html);
        if(excelOutput!='Yes'){
            if(typeof rJson.divClass!='undefined'){html+='</div>';}

            if(typeof rJson.fixedHeader!= 'undefined') {
                if(rJson.fixedHeader==''){fxHdCls='table_fixed_header';}else{fxHdCls=rJson.fixedHeader;}
                //        html+='<script type="text/javascript"> $(document).ready(function() {alert("ld");';
                //                        html+="alert($('."+fxHdCls+"').html());});</script>";
                html+='<script type="text/javascript"> $(document).ready(function() {';
                //                html+="$('."+fxHdCls+"').fixedHeaderTable({footer: true, fixedColumn: true });});</script>";
                html+="$('."+fxHdCls+"').fixedHeaderTable({footer: true});});</script>";
            }
            //alert(rJson.htmlSetId);
            $('#'+rJson.htmlSetId).html(html);
        }else{
            window.open('data:application/vnd.ms-excel,' +html);
            e.preventDefault();
        }
    }
    else{
        //alert(rJson.htmlSetId)
        html='';
        mainJson=0;
        var setClass='message_show_box';
        if(typeof rJson.htmlSetId!= 'undefined') {setClass=rJson.htmlSetId;}
        $.each(rJson.message,function(ind,m){html+=m.m;});
        $('#'+setClass).html(decodeURIComponent(html));
        $('#'+setClass).show();
    }
}
function jve_tr_set(setType){
    if(setType=='n'){
        var setBtnID='jve_set_btn',setBtnVal='Set';
    }
    else{
        var setBtnID='jve_edit_btn',setBtnVal='Update';
    }
    $('#'+setBtnID).val(setBtnVal+'...');
    $('.hideit').click();
    var acc_branch          = parse_int($('#acc_branch').val());
    var acc_column_type     = parse_int($('#acc_column_type').val());
    var acc_ladger          = parse_int($('#acc_ladger').val());
    var jvc_pm              = parse_int($('#jvc_pm').val());
    var jve_particulars     = encodeURIComponent($('#jve_particulars').val());
    var jve_amount          = parse_float($('#jve_amount').val());
    var errorSet            = 0;
    if(acc_ladger==0){creat_message_forhtml('','Please select a valid Ledger.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);}
    if(jve_amount<=0){creat_message_forhtml('','Please enter Amount.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);}
    if(jveNewVoucherBranch!=0){
        if(jveNewVoucherBranch!=acc_branch){
            creat_message_forhtml('','All ledeger must me samse branch.','m');errorSet=1;$('#'+setBtnID).val(setBtnVal);
        }
    }
    if(errorSet==0){
        var queryString = 'ajax/operation.php?finange_jve_create_tr='+acc_ladger+'&acc_branch='+acc_branch+'&jvc_pm='+jvc_pm+'&jve_particulars='+jve_particulars+'&jve_amount='+jve_amount+'&acc_column_type='+acc_column_type;
        jx.load(queryString,function(data){
            //alert(data);
            data  = data.replace(new RegExp("{CURRENT_SERIAL}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
            data  = data.replace(new RegExp("{CURRENT_SERIAL2}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
            var cString = data.split('|');
            if(cString[0]=='s'){
                if(setType=='n'){
                    $('#jve_details_list').append(cString[2]);
                    var nextLedger=cString[1].split(',');
                    if(nextLedger[0]>0){
                        $('#acc_chart_accounts').val(nextLedger[0]);
                        acc_chart_accounts_change(nextLedger[1]);
                    }
                    else{
                        //alert(cString[1]);
                    }

                    if(acc_column_type==ACCOUNT_COLUMN_TYPE_CREDIT){
                        $('#acc_column_type').val(ACCOUNT_COLUMN_TYPE_DEBIT);
                    }
                    else{
                        $('#acc_column_type').val(ACCOUNT_COLUMN_TYPE_CREDIT);
                    }
                }
                else{
                    $('#'+setType).after(cString[2]);
                    $('#'+setType).remove();
                }
                setTrSerial();
                jve_tr_set_reset();
                jve_tr_total_drcr();
                $('#acc_branch').attr('disabled','true');
                $('#'+setBtnID).val(setBtnVal);
                $(".search_select_drop").select2();
            }
            else{creat_message_forhtml('',cString[1],'d');$('#item_set_btn').val('Add to list');}
        });
    }
}
function jve_tr_total_drcr(){
    var tDr=sum_by_clas_name('jve_tr_s_dr','h');
    var tCr=sum_by_clas_name('jve_tr_s_cr','h');
    $('#jve_t_dr').html(tDr);
    $('#jve_t_cr').html(tCr);
}
function jve_tr_edit(editTr){
    $('.jve_tr').attr('class','jve_tr font_normal');
    $('#'+editTr).attr('class','jve_tr font_bold');

    var jve_tr_v_bt = parse_int($('#'+editTr+' .jve_tr_v_bt').val());
    $('#acc_column_type').val(jve_tr_v_bt);
    var jve_tr_v_ca = parse_int($('#'+editTr+' .jve_tr_v_ca').val());
    $('#acc_chart_accounts').val(jve_tr_v_ca);
    var jve_tr_v_lg = parse_int($('#'+editTr+' .jve_tr_v_lg').val());
    acc_chart_accounts_change(jve_tr_v_lg);
    var jve_tr_v_pm = parse_int($('#'+editTr+' .jve_tr_v_pm').val());
    $('#jvc_pm').val(jve_tr_v_pm);
    var jve_tr_s_pr = $('#'+editTr+' .jve_tr_s_pr').html();
    $('#jve_particulars').val(jve_tr_s_pr);
    if(jve_tr_v_bt==ACCOUNT_COLUMN_TYPE_DEBIT){var jve_tr_s_bl = $('#'+editTr+' .jve_tr_s_dr').html();}
    else if(jve_tr_v_bt==ACCOUNT_COLUMN_TYPE_CREDIT){var jve_tr_s_bl = $('#'+editTr+' .jve_tr_s_cr').html();}
    $('#jve_amount').val(jve_tr_s_bl);
    $('#jve_set_btn').hide();
    $('#jve_edit_btn').show();
    $('#jve_edit_btn').attr('onclick',"jve_tr_set('"+editTr+"')");
    $('#jve_edit_cancle_btn').show();
}
function jve_tr_set_reset(){
    var clearArray = new Array;
    clearArray = [];
    for(i=0; i<clearArray.length;i++){
        $('#'+clearArray[i]).val('');
    }

    $('#jve_set_btn').show();
    $('#jve_edit_btn').hide();
    $('#jve_edit_cancle_btn').hide();
    $('.jve_tr').attr('class','jve_tr font_normal');
}
function jve_submit(save_type){
    clear_message('');
    if(save_type=='draft'){var submitBtnId='#jve_draft_btn';var submitBtnTxt='Save';}
    else{var submitBtnId='#jve_submit_btn';var submitBtnTxt='Post';}
    $(submitBtnId).val(submitBtnTxt+'....');
    var acc_branch     = parse_int($('#acc_branch').val());
    var draft_no       = $('#draft_no').html();
    var acc_date       = $('#acc_date').val();
    var acc_v_type     = parse_int($('#acc_v_type').val());//voucher type(like payment,recive voucher);
    var acc_ref        = $('#acc_ref').val();

    var jve_tr_v_lg    = valuesFromClass('jve_tr_v_lg','v');//ledger id
    var jve_tr_v_bt    = valuesFromClass('jve_tr_v_bt','v');//Balance Type
    var jve_tr_v_pm    = valuesFromClass('jve_tr_v_pm','v');//Payment mode
    var jve_tr_s_pr    = valuesFromClass('jve_tr_s_pr','h');//Particulars
    var jve_tr_s_dr    = valuesFromClass('jve_tr_s_dr','h');//Debit balance
    var jve_tr_s_cr    = valuesFromClass('jve_tr_s_cr','h');//Credit balance
    var tDebit=0,tCredit=0,i;
    var ttD=jve_tr_s_dr.split('--*--');
    var ttc=jve_tr_s_cr.split('--*--');
    for(i=0;i<ttD.length;i++){
        tDebit  +=parse_float(ttD[i]);
        tCredit +=parse_float(ttc[i]);
    }
    var errorSet=0;
    if(acc_branch==0){creat_message_forhtml('','Please select a valid branch.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    if(jve_tr_v_lg==''){creat_message_forhtml('','Ledger list empty.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    if(tDebit!=tCredit){creat_message_forhtml('','Total Debit and Credit balance must be equal.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    //errorSet=1;
    var ajaxSrting= 'ajax/operation.php?finance_jve_submit=1&delimiter=1&save_type='+save_type+
    '&acc_branch='+acc_branch+
    '&draft_no='+draft_no+
    '&acc_date='+acc_date+
    '&acc_v_type='+acc_v_type+
    '&acc_ref='+acc_ref+
    '&jve_tr_v_lg='+jve_tr_v_lg+
    //    '&jve_tr_v_bt='+jve_tr_v_bt+
    '&jve_tr_s_pr='+jve_tr_s_pr+
    '&jve_tr_v_pm='+jve_tr_v_pm+
    '&jve_tr_s_dr='+jve_tr_s_dr+
    '&jve_tr_s_cr='+jve_tr_s_cr;

    if(errorSet==0){
        jx.load(ajaxSrting,function(data){
            //                        alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                if(save_type!='draft'){
                    var resetArray = ['acc_ref'];
                    var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                    $('#jve_details_list').html('');
                    $('#jve_t_dr').html(0);
                    $('#jve_t_cr').html(0);
                    $('#draft_no').html('none');
                }
                else{
                    var serverRt=rData[1].split('**');
                    $('#draft_no').html(serverRt[0]);
                    $('#acc_voucher_id').val(serverRt[1]);
                }
                $('#acc_branch').attr('disabled','false');
                //acc_v_type
                window.open(SITE_URL+'?module=journal_voucher_entry&acc_v_type='+acc_v_type+'&acc_branch='+acc_branch,'_self');
                //                location.reload();
            }
            creat_message_forhtml('',rData[2],'d');
            $('#go_to_page_top').click();
            $(submitBtnId).val(submitBtnTxt);
        });
    }
}
function jve_edit_submit(veId){
    clear_message('');
    var submitBtnId     ='#jve_submit_btn';var submitBtnTxt='Post';
    $(submitBtnId).val(submitBtnTxt+'....');
    var acc_ref        = encodeURIComponent($('#acc_ref').val());
    var acc_v_type     = parse_int($('#acc_v_type').val());//voucher type(like payment,recive voucher);
    var jve_tr_v_lg    = name_array_value('jve_tr_v_lg','v');//ledger id
    var jve_tr_v_bt    = name_array_value('jve_tr_v_bt','v');//Balance Type Debit or credit
    var jve_tr_s_pr    = valuesFromClass('jve_tr_s_pr','h');//Particulars
    var jve_tr_s_dr    = name_array_value('jve_tr_s_dr','h');//Debit balance
    var jve_tr_s_cr    = name_array_value('jve_tr_s_cr','h');//Credit balance
    var acc_date        = $('#acc_date').val();
    var tDebit=0,tCredit=0,i;

    for(i=0;i<jve_tr_v_lg.length;i++){
        tDebit  +=parse_float(jve_tr_s_dr[i]);
        tCredit +=parse_float(jve_tr_s_cr[i]);
    }
    var errorSet=0;
    if(tDebit!=tCredit){creat_message_forhtml('','Total Debit and Credit balance must be equal.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    //errorSet=1;
    var ajaxSrting= 'ajax/operation.php?finance_jve_edit_submit='+veId+'&pr_ed=1'+

    '&acc_ref='+acc_ref+
    '&acc_v_type='+acc_v_type+
    '&jve_tr_v_lg='+jve_tr_v_lg+
    '&jve_tr_v_bt='+jve_tr_v_bt+
    '&jve_tr_s_pr='+jve_tr_s_pr+
    '&jve_tr_s_dr='+jve_tr_s_dr+
    '&jve_tr_s_cr='+jve_tr_s_cr+
    '&acc_date='+acc_date;
    //        errorSet=1;
    //        alert(ajaxSrting);
    if(errorSet==0){
        jx.load(ajaxSrting,function(data){
            //                                                alert(data);
            var rData = data.split('|');
            /*if(rData[0]=='s'){
            var resetArray = ['acc_ref'];
            var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
            $('#jve_details_list').html('');
            $('#jve_t_dr').html(0);
            $('#jve_t_cr').html(0);
            $('#draft_no').html('none');
            }*/
            creat_message_forhtml('',rData[1],'d');
            $('#go_to_page_top').click();
            $(submitBtnId).val(submitBtnTxt);
        });
    }
}
function jve_b2b_submit(save_type){
    if(save_type=='draft'){var submitBtnId='jve_draft_btn';var submitBtnTxt='Save';}
    else{var submitBtnId='jve_submit_btn';var submitBtnTxt='Post';}
    $('#'+submitBtnId).val(submitBtnTxt+'...');
    //    alert('dl');
    $('.hideit').click();
    var draft_no            = $('#draft_no').html();
    var acc_branch_f        = parse_int($('#acc_branch_f').val());
    var acc_branch_t        = parse_int($('#acc_branch_t').val());
    var acc_date            = $('#acc_date').val();
    var acc_ladger_f        = parse_int($('#acc_ladger_f').val());
    var acc_ladger_t        = parse_int($('#acc_ladger_t').val());
    var b2b_particular      = encodeURIComponent($('#b2b_particular').val());
    var jve_amount          = parse_float($('#jve_amount').val());
    var errorSet            = 0;
    if(acc_branch_f==0){creat_message_forhtml('','Please select a valid Branch for From Branch.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}
    else if(acc_branch_t==0){creat_message_forhtml('','Please select a valid Branch for To Branch.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}
        else if(acc_branch_f==acc_branch_t){creat_message_forhtml('','Please select Two diffrance Branch.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}
            else if(acc_ladger_f==0){creat_message_forhtml('','Please select a valid Ledger for From Branch.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}
                else if(acc_ladger_t==0){creat_message_forhtml('','Please select a valid Ledger for To Branch.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}

    if(jve_amount<=0){creat_message_forhtml('','Please enter Amount.','m');errorSet=1;$('#'+submitBtnId).val(submitBtnTxt);}

    if(errorSet==0){
        var queryString = 
        'ajax/operation.php?finance_b2b_create_tr='+acc_branch_f+','+acc_branch_t+
        '&save_type='+save_type+
        '&draft_no='+draft_no+
        '&acc_ladger_f='+acc_ladger_f+
        '&acc_ladger_t='+acc_ladger_t+
        '&b2b_particular='+b2b_particular+
        '&jve_amount='+jve_amount+
        '&acc_date='+acc_date;
        jx.load(queryString,function(data){
            //                                    alert(data);
            var cString = data.split('|');
            if(cString[0]=='s'){
                $('#jve_details_list').html(cString[2]);
                jveB2bSubmitSecondPart(cString[1],submitBtnId,submitBtnTxt,save_type);
                jve_tr_total_drcr();
            }
            else{creat_message_forhtml('',cString[1],'d');$('#'+submitBtnId).val(submitBtnTxt);}
        });
    }
}
function jveB2bSubmitSecondPart(queryString,submitBtnId,submitBtnTxt,save_type){
    jx.load(queryString,function(data){
        //        alert(data);
        var cString = data.split('|');
        if(cString[0]=='s'){
            if(save_type!='draft'){
                //alert(save_type);
                $('#draft_no').html('none');
                $('#acc_ref_no').val('');
                $('#acc_voucher_id').val('');
                $('#jve_details_list').html('');
                jve_tr_total_drcr();
            }
            $('#'+submitBtnId).val(submitBtnTxt);
        }
        if(save_type=='draft'){
            var serverRt=cString[1].split('**');
            $('#draft_no').html(serverRt[0]);
            $('#acc_ref_no').val(serverRt[1]);
            $('#acc_voucher_id').val(serverRt[1]);
        }
        creat_message_forhtml('',cString[2],'d');$('#'+submitBtnId).val(submitBtnTxt);
    });
}
function moving_brand_change(){
    $('#c_cate').html('<option value="">Loading...</option>');
    $('.search_select_drop').select2();
    var c_brand = $('#c_brand').val();
    jx.load('ajax/operation.php?category_list='+c_brand+'&all=a',function(data){
        $('#c_cate').html(data);
        $('.search_select_drop').select2();
    });
}
function moving_cat_change(){
    $('#c_i_code').html('<option value="">Loading...</option>');
    $('.search_select_drop').select2();
    var c_brand = $('#c_brand').val();
    var c_cate = $('#c_cate').val();
    jx.load('ajax/operation.php?product_list=1&c_brand='+c_brand+'&c_cate='+c_cate+'&all=All%20Product&need_option=1',function(data){
        $('#c_i_code').html(data);
        $('.search_select_drop').select2();
    });
}
function valuesFromClass(className,valType){
    var name = [];
    $("."+className).each(function(){
        if(valType=='h'){var current_val = encodeURIComponent($(this).html());}
        else{var current_val = encodeURIComponent($(this).val());}
        if(current_val == ''){name.push('none');}
        else{name.push(current_val);}
    });
    var d=0,rString='';
    for(d=0;d<name.length;d++){if(d!=0){rString+='--*--'+name[d];}else{rString+=name[d];}}
    return rString;
}
function name_array_value(className,valType){
    var name = [];
    $("."+className).each(function(){
        if(valType=='h'){var current_val = $(this).html();}
        else{var current_val = $(this).val();}
        if(current_val == ''){name.push('none');}
        else{name.push(encodeURIComponent(current_val));}
    });
    return name;
}
function name_array_value_from_id_or_c(sourceName,valType){
    var name = [];
    $(sourceName).each(function(){
        if(valType=='h'){var current_val = $(this).html();}
        else{var current_val = $(this).val();}
        if(current_val == ''){name.push('none');}
        else{name.push(current_val);}
    });
    return name;
}
function openingBalanceEdit(veId,le1,le2){
    var opBalType=$('#column_type').val();
    var acc_date=$('#acc_date').val();
    var op_balance=$('#op_balance').val();
    var ajaxString='ajax/operation.php?finance_jve_edit_submit='+veId+'&acc_date='+acc_date+'&jve_tr_v_lg='+le1+','+le2;
    if(opBalType==ACCOUNT_COLUMN_TYPE_DEBIT){
        ajaxString+='&jve_tr_v_bt='+ACCOUNT_COLUMN_TYPE_DEBIT+','+ACCOUNT_COLUMN_TYPE_CREDIT+'&jve_tr_s_dr='+op_balance+',0&jve_tr_s_cr=0,'+op_balance+'';
    }
    else{
        ajaxString+='&jve_tr_v_bt='+ACCOUNT_COLUMN_TYPE_DEBIT+','+ACCOUNT_COLUMN_TYPE_CREDIT+'&jve_tr_s_dr=0,'+op_balance+'&jve_tr_s_cr='+op_balance+',0';
    }
    //    alert(ajaxString);
    jx.load(ajaxString,function(data){
        var rData = data.split('|');
        creat_message_forhtml('',rData[1],'d');
    });

}
function product_brand_cat_change(){
    var c_brand = $('#c_brand').val();
    if(currentSelectBrand!=c_brand){
        if(c_brand!=''){
            product_brand_change();
            currentSelectBrand=c_brand;
        }
    }
    else{
        if(c_brand!=''){
            product_category_change();
        }
    }
}
function product_brand_change(){
    $('#c_cate').html('<option value="">Loading...</option>');
    $('#c_i_code').html('<option value="">Loading...</option>');
    $(".search_select_drop").select2();
    var c_brand = $('#c_brand').val();
    var searchString='ajax/operation.php?category_list='+c_brand;
    if(arguments[0]!=undefined){
        if(arguments[0]==1){
            searchString+='&all=1';
        }
    }
    var callAll='n';
    if(arguments[1]!=undefined){
        if(arguments[1]=='all'){
            callAll='All Item';
        }
    }
    jx.load(searchString,function(data){
        $('#c_cate').html(data);
        $(".search_select_drop").select2();
        if(callAll=='n'){
            product_category_change();
        }else{product_category_change(callAll);}
    });
}
function product_category_change(){
    $('#c_i_code').html('<option value="">Loading...</option>');
    $(".search_select_drop").select2();
    var c_brand = $('#c_brand').val();
    var c_cate = $('#c_cate').val();
    var searchString='ajax/operation.php?product_list=1&need_option=1&c_brand='+c_brand+'&c_cate='+c_cate;
    if(arguments[0]!=undefined){
        searchString+='&all='+arguments[0];

    }
    jx.load(searchString,function(data){
        $('#c_i_code').html(data);
        $(".search_select_drop").select2();
        //alert($('#c_i_code').val());
    });
}
function purchase_draft_list(){
    $('#pr_dt_sh').html(loadingImage);
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var pur_by = $('#pur_by').val();
    var pur_branch = $('#pur_branch').val();
    jx.load('ajax/operation.php?purchase_draft_list=1&st='+sDate+'&et='+eDate+'&pur_by='+pur_by+'&pur_branch='+pur_branch,function(data){$('#pr_dt_sh').html(data);});
}
function purchase_statement(){
    $('#pr_st_sh').html(loadingImage);
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var pur_sup = $('#pur_sup').val();
    var pur_branch = $('#pur_branch').val();
    jx.load('ajax/operation.php?purchase_statement=1&st='+sDate+'&et='+eDate+'&pur_sup='+pur_sup+'&pur_branch='+pur_branch,function(data){$('#pr_st_sh').html(data);});
}
function purchase_branch_change(){
    branchId=parse_int($('#branch').val());
    if(branchId!=0){
        $('#supplier_id').html('<option value="">loading... </option>');
        $(".search_select_drop").select2();
        jx.load('ajax/operation.php?pur_branch_change='+branchId,function(data){
            $('#supplier_id').html(data);
            $(".search_select_drop").select2();
        });
    }else{
        $('#supplier_id').html('<option value="">Select Supplier </option>');
        $(".search_select_drop").select2();
    }
    if(typeof(postBr)!='undefined'){
        if(postBr.indexOf(branchId)!=-1){$('.sale_post_inv').show();}
        else{$('.sale_post_inv').hide();}
    }
}
function purchaseSupplierChange(supId){
    $('#sup_cnt_person').val('Loading...');
    $('#sup_c_address').val('Loading...');
    jx.load('ajax/operation.php?sup_info='+supId,function(data){
        var rData = data.split('|--*--|');
        $('#sup_cnt_person').val(rData[0]);
        $('#sup_c_address').val(rData[1]);
    });
}
function purchase_return_form(purId){
    $('.p_r_d_tr').hide();
    $('.p_r_d').html('');
    $('#p_r_d_'+purId).html(loadingImage);
    $('#p_r_d_tr_'+purId).show();
    $('#p_r_d'+purId).show();
    jx.load('ajax/operation.php?purchase_return_form='+purId,function(data){$('#p_r_d_'+purId).html(data);});
}
function purchase_return_full_set(currentValue){
    if(currentValue==true){
        var rQty,tId;
        $('.purchase_returns').each(function(){
            tId = $(this).attr('id')
            rQty= parse_int($('#'+tId+' .pur_r_p_qty').html());
            $('#'+tId+' .purchase_r_quantity').val(rQty);
        });
    }
}
function purchase_return_submit(purId){
    clear_message()
    clear_message('purchase_temp_msg');
    var btnID = '#purchase_r_submit_btn';
    $(btnID).val('Wait...');
    var tId,pid,quantity;
    var gString=Array();
    var remarks;
    var p=Array();
    $('.purchase_returns').each(function(){
        tId         = $(this).attr('id')
        pid         = $('#'+tId+' .purchase_p_r_pid').val();
        quantity    = $('#'+tId+' .purchase_r_quantity').val();
        remarks     = encodeURIComponent($('#'+tId+' .purchase_r_remarks').val());
        gString.push('quantity_'+pid+'='+quantity,'remarks_'+pid+'='+remarks);
        p.push(pid);
    });
    var pString = '';
    var i=0;
    for(i=0;i<gString.length;i++){
        pString+='&'+gString[i];
    }
    jx.load('ajax/operation.php?purchase_return_submit='+purId+'&p='+p+'&string='+pString,function(data){
        //                                                    alert(data);
        var rData = data.split('|');
        if(rData[0]=='s'){
            $('.p_r_d_tr').hide();
            //$('.p_r_d_tr').html('');
            creat_message_forhtml('',rData[1],'d');
        }
        else{
            creat_message_forhtml('purchase_temp_msg',rData[1],'d');
        }
        $(btnID).val('Submit');
    });
}
function purchse_return_cancel(){if(confirm("Are you sure to cancle return?")){$('.p_r_d_tr').hide();}}
function purchase_invoice_edit(purchaseId){
    $('#invoice_submit_btn').val('Submit....');
    var order_date      = $('#order_date').val();
    var received_date   = $('#received_date').val();
    var pur_remarks     = encodeURIComponent($('#pur_remarks').val());
    var supplier_id     = parse_float($('#supplier_id').val());
    var invoice_total   = parse_float($('#fn_total').val());
    var sup_inv_no      = parse_int($('#sup_inv_no').val());
    var discount        = parse_float($('#fn_discount').val());
    var net_payable     = parse_float($('#fn_payable').val());
    var p_pid           = name_array_value('p_inv_p_pid','v');
    var p_inv_qunt      = name_array_value('p_inv_qty','h');
    var p_unit_price    = name_array_value('p_inv_price','h');
    if(supplier_id==0){
        creat_message_forhtml('','Please select a supplier.','m');
        $('#invoice_submit_btn').val('Submit');
    }
    else if(p_pid==''){
        creat_message_forhtml('','Item list is empty.','m');
        $('#invoice_submit_btn').val('Submit');
    }
    else if(discount>invoice_total){
        creat_message_forhtml('','Invalid discount amount.','m');
        $('#invoice_submit_btn').val('Submit');
    }
    else if(net_payable<=0){
        creat_message_forhtml('','Invalid net payable amount.','m');
        $('#invoice_submit_btn').val('Submit');
    }
    else{
        jx.load('ajax/operation.php?purchase_edit='+purchaseId+'&sup_inv_no='+sup_inv_no+'&order_date='+order_date+'&received_date='+received_date+'&supplier_id='+supplier_id+'&pur_remarks='+pur_remarks+'&invoice_total='+invoice_total+'&discount='+discount+'&p_pid='+p_pid+'&p_inv_qunt='+p_inv_qunt+'&p_unit_price='+p_unit_price,function(data){
            //                        alert(data);
            var rData=data.split('|');
            creat_message_forhtml('',rData[1],'d');
            //            creat_message_forhtml('',data,'d');
            $('#btn-scroll-up').click();
            $('#invoice_submit_btn').val('Submit');
        });
    }
}
function purchaseDraftPost(draftId){
    var btnID='pur_draft_btn_'+draftId;
    $('#'+btnID).html('POST...');
    if(confirm('Are you sure to post this invoice?')){
        jx.load('ajax/operation.php?purchase_draft_post=1&draft_no='+draftId,function(data){
            //            alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){$('#pur_draft_tr_'+draftId).hide();}
            creat_message_forhtml('',rData[2],'d');
            $('#'+btnID).html('POST');
        });
    }
}
function pur_summary_report(){
    $('#pur_summary_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var pur_branch  = $('#pur_branch').val();
    var filter_by   = $('#filter_by').val();
    var filter_sub   = $('#filter_sub').val();
    var searchString= 'ajax/operation.php?pur_summary='+filter_by+'&st='+sDate+'&et='+eDate+'&pur_branch='+pur_branch+'&filter_sub='+filter_sub;
    switch(filter_by){
        case 'pur_cat':
            searchString+='&pur_cat_name='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data)});
}

function purchase_summery_type_change(){
    var filter_by   = $('#filter_by').val();
    var pur_branch  = $('#pur_branch').val();
    loadingOption   ='<option value="">Loading..</option>';
    $('#filter_sub').html(loadingOption);
    $(".search_select_drop").select2();
    var searchString= 'ajax/operation.php?pur_summery_option='+filter_by+'&pur_branch='+pur_branch;
    //    alert(searchString)
    switch(filter_by){
        case 'sup_pur_am':  
        case 'sl_grand':
        case 'sup_pur_prd':
        case 'pur_by_am':
        case 'pur_by_prd':
        case 'sale_by_one':
        case 'cus_sale_am':
        case 'cus_sale_prd':
        case 'sale_by_am':
        case 'sale_by_prd':
        case 'salse_by_cus':
        case 'sales_persons':
        case 'cat_all_s':
        case 'all_cus':
        case 'cus_cat':
            $('#custom_filter').show();
            $('#pur_multi_field').hide();
            $('#cus_group').hide();
            $('#pur_one_field').show();
            jx.load(searchString,function(data){$('#filter_sub').html(data);$(".search_select_drop").select2();});
            break;
        case 'pur_cat':
        case 'pur_cat_all':
        case 'item':
        case 'cat':
        case 'brand':
        case 'item':
            $('#custom_filter').hide();
            $('#pur_one_field').hide();
            $('#pur_multi_field').show();
            $('#custom_filter').show();
            $('#pur_multi_field').html(loadingImage);
            jx.load(searchString,function(data){
                $('#pur_multi_field').html(data);$(".search_select_drop").select2();}
            );
            break;
        case 'cus_sale_one':
            $('#cus_group').show();
            $('#custom_filter').hide();
            jx.load(searchString,function(data){$('#cus_group_filter').html(data);$(".search_select_drop").select2();});
            break;
        default:
            $('#custom_filter').hide();
            $('#filter_sub').html(loadingOption);
            $(".search_select_drop").select2();
            break;
    }
}
function purchase_customers_type_change(){
    var cus_group   = $('#cus_group_filter').val();
    var pur_branch  = $('#pur_branch').val();
    loadingOption   ='<option value="">Loading..</option>';
    $('#filter_sub').html(loadingOption);
    $(".search_select_drop").select2();
    var searchString= 'ajax/operation.php?pur_customer_group_option='+cus_group+'&pur_branch='+pur_branch;

    $('#custom_filter').show();
    $('#pur_multi_field').hide();
    $('#pur_one_field').show();
    jx.load(searchString,function(data){$('#filter_sub').html(data);$(".search_select_drop").select2();});
}
function purchase_invoice_qunt_change(tID){
    var p_inv_qty   = parse_int($('#'+tID+' .p_inv_qty').html());
    var p_inv_price = parse_float($('#'+tID+' .p_inv_price').html());
    var p_inv_total = p_inv_price*p_inv_qty;
    p_inv_total     = dicimalTow(p_inv_total);
    $('#'+tID+' .p_inv_total').html(p_inv_total);
    final_total_count('n');
}
function purchaseRemove(purchaseInvoice){
    if(confirm('Are you sure to parmanent remove this Invoice?')){
        var selecttrId  ='#pr_'+purchaseInvoice;
        var searchString='ajax/operation.php?purchase_remove='+purchaseInvoice;
        jx.load(searchString,function(data){
            //            alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                $(selecttrId).hide();   
            }
            creat_message_forhtml('',rData[1],'d');
        });
    }
}
function profit_summery_report(sby,ord,searchByCat,bId){
    $('#profit_summery_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    if(typeof bId != 'undefined'){var sale_branch= bId ;}
    else{var sale_branch = $('#pur_branch').val();}
    var filter_by   = $('#filter_by').val();
    var filter_sub  = $('#filter_sub').val();
    if(typeof searchByCat !== "undefined") {
        var searchString= 'ajax/operation.php?profit_summery=items&st='+sDate+'&et='+eDate+'&sale_branch='+sale_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord+'&items='+searchByCat;
    }
    else{
        var searchString= 'ajax/operation.php?profit_summery='+filter_by+'&st='+sDate+'&et='+eDate+'&sale_branch='+sale_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord;
        switch(filter_by){
            case 'brand':
                searchString+='&brand='+$('#c_brand').val();
                break;
            case 'cat':
                searchString+='&cat='+$('#c_cate').val();
                break;
            case 'item':
                searchString+='&c_i_code='+$('#c_i_code').val();
                break;
        }
    }

    jx.load(searchString,function(data){jsonToTable(data);});
}
function profit_summery_report_for_branch(sale_branch){
    $('#profit_summery_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var filter_by   = 'all_cus';
    var filter_sub  = 15;

    var searchString= 'ajax/operation.php?profit_summery='+filter_by+'&st='+sDate+'&et='+eDate+'&sale_branch='+sale_branch+'&filter_sub='+filter_sub+'&sby=&ord=';
    jx.load(searchString,function(data){jsonToTable(data);});
}
function profit_details_report(sby,ord){
    $('#profit_details_report').html(loadingImage);
    var sDate           = $('#startdate').val();
    var eDate           = $('#enddate').val();
    var search_type     = $('#search_type').val();
    var sales_branch    = $('#pur_branch').val();
    var filter_by       = $('#filter_by').val();
    var filter_sub      = $('#filter_sub').val();
    var searchString= 'ajax/operation.php?profit_details='+filter_by+'&st='+sDate+'&et='+eDate+'&search_type='+search_type+'&sales_branch='+sales_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord;
    switch(filter_by){
        case 'cat':
            searchString+='&cat_name='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data);});
}
function sales_due_pay(invoice_no){
    $('#pay_form').html(loadingImage);
    $('#invoice_no').html(invoice_no);

    var searchString='ajax/operation.php?sales_pay_info='+invoice_no;
    jx.load(searchString,function(data){
        var rData = data.split('|');
        $('#pay_form').html(rData[0]);
    });
}

function payment_submit(invoice_no){
    $('#myModal').modal('hide');

    var due = $('#due_amount').val();
    var pay = parse_int($('#pay_amount').val());

    var errorSet=0;
    if(pay>due){creat_message_forhtml('','Invalid Amount.','m');errorSet=1;}
    else if(pay<1){creat_message_forhtml('','Invalid Amount.','m');errorSet=1;}
    if(errorSet==0){
        var searchString='ajax/operation.php?sales_pay_submit='+invoice_no+
        '&due_amount='+due+
        '&pay_amount='+pay;

        jx.load(searchString,function(data){
            var rData = data.split('|');
            if(rData[0]=='s'){ 
                creat_message_forhtml('',rData[1],'d'); 
                sale_invoice_list('','');
            }else{
                creat_message_forhtml('',rData[1],'d');
            }

        });
    }
}


function purchase_report(sby,ord){
    $('#pr_dt_sh').html(loadingImage);
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var pur_by = $('#pur_by').val();
    var p_inv_id = $('#p_inv_id').val();
    var sup_inv_no = $('#sup_inv_no').val();
    var supplier_id = $('#supplier_id').val();
    var pur_branch = $('#branch').val();
    jx.load('ajax/operation.php?purchase_report=between&st='+sDate+
        '&et='+eDate+
        '&pur_by='+pur_by+
        '&pur_branch='+pur_branch+
        '&p_inv_id='+p_inv_id+
        '&sup_inv_no='+sup_inv_no+
        '&supplier_id='+supplier_id+
        '&sby='+sby+
        '&ord='+ord,function(data){
            $('#pr_dt_sh').html(data);
    });
}
function pur_details_report(){
    $('#pur_details_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var pur_branch  = $('#pur_branch').val();
    var filter_by   = $('#filter_by').val();
    var filter_sub   = $('#filter_sub').val();
    var searchString= 'ajax/operation.php?pur_details='+filter_by+'&st='+sDate+'&et='+eDate+'&pur_branch='+pur_branch+'&filter_sub='+filter_sub;
    switch(filter_by){
        case 'pur_cat':
            searchString+='&pur_cat_name='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data)});
}
function quantity_count_f_sell(){
    var qunt = parseInt($('#sell_inv_qty').val());if(isNaN(qunt))qunt=0;
    var free_qunt = parseInt($('#sell_inv_f_qty').val());;if(isNaN(free_qunt))free_qunt=0;
    var tQunt = qunt + free_qunt;
    if(isNaN(tQunt))tQunt=0;
    $('#sell_t_qty').val(tQunt);
}
function quantity_count_f_pur(){
    var tQunt = parseInt($('#c_inv_qnt').val());if(isNaN(qunt))qunt=0;
    if(isNaN(tQunt))tQunt=0;
    $('#c_inv_to_qnt').val(tQunt);
}
function requisition_submit(){
    clear_message('');
    var submitBtnId='#invoice_submit_btn';
    var submitBtnTxt='Post';
    $(submitBtnId).val(submitBtnTxt+'....');
    var requisition_date= $('#requisition_date').val();
    var requisition_id  = $('#requisition_id').val();
    var branch          = $('#branch').val();
    //    alert('dl');
    var supplier_id     = parse_int($('#supplier_id').val());
    var sell_p_pid      = name_array_value('sell_p_pid','v');
    var sell_p_inv_qty  = name_array_value('sell_p_inv_qty','h');
    var sell_p_un_prc   = name_array_value('sell_p_unt_prc','h');
    var sale_remarks    = encodeURIComponent($('#sale_remarks').val());
    var netSell         = sell_final_amount();
    var errorSet=0;
    if(supplier_id==0){creat_message_forhtml('','Please select a supplier for requisition.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    else if(sell_p_pid==''){creat_message_forhtml('','Item list is empty.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    /*errorSet=1;
    alert(
    'ajax/operation.php?new_requisition=1'+
    '&requisition_date='+requisition_date+
    '&requisition_id='+requisition_id+
    '&sale_branch='+branch+
    '&supplier_id='+supplier_id+
    '&sell_p_pid='+sell_p_pid+
    '&sell_p_inv_qty='+sell_p_inv_qty+
    '&sell_p_un_prc='+sell_p_un_prc+
    '&sale_remarks='+sale_remarks
    );*/
    if(errorSet==0){
        jx.load(
            'ajax/operation.php?new_requisition=1&'+
            '&requisition_date='+requisition_date+
            '&requisition_id='+requisition_id+
            '&sale_branch='+branch+
            '&supplier_id='+supplier_id+
            '&sell_p_pid='+sell_p_pid+
            '&sell_p_inv_qty='+sell_p_inv_qty+
            '&sell_p_un_prc='+sell_p_un_prc+
            '&sale_remarks='+sale_remarks
            ,function(data){
                alert(data);
                var rData = data.split('|');
                if(rData[0]=='s'){
                    var resetArray = [
                        'requisition_id',
                        'supplier_id',
                        'sup_cnt_person',
                        'sup_c_address',
                        'c_brand',
                        'c_cate',
                        'sale_remarks',
                        'sell_f_b_amount'
                    ];
                    var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                    $('#sell_details_list').html('');
                    creat_message_forhtml('',rData[2],'d');
                }
                else{
                    creat_message_forhtml('',rData[2],'d');
                }
                $('#go_to_page_top').click();
                $('#invoice_submit_btn').val('Submit');
        });
    }
}
function requisiton_list(){
    $('#requisiton_list').html(loadingImage);
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var sale_branch = $('#sale_branch').val();
    jx.load('ajax/operation.php?requisiton_list='+sale_branch+'&st='+sDate+'&et='+eDate,function(data){
        $('#requisiton_list').html(data);
    });
}
function voucher_delete_log(){
    $('#voucher_delete_log').html(loadingImage);
    var sDate = $('#startdate').val();
    var eDate = $('#enddate').val();
    var sale_branch = $('#sale_branch').val();
    var search_date = $('#search_date').val();
    jx.load('ajax/operation.php?voucher_delete_log='+sale_branch+'&search_date='+search_date+'&st='+sDate+'&et='+eDate,function(data){
        $('#voucher_delete_log').html(data);
    });
}
function reserve_submit(){
    $('#invoice_submit_btn').val('Wait...');
    remove_popup();
    var trf_date        = $('#trf_date').val();
    var trf_rq_date     = $('#trf_rq_date').val();
    var rsv_remarks     = $('#rsv_remarks').val();
    var rsv_from_branch = parse_int($('#rsv_from_branch').val());
    var iId             = parse_int($('#c_i_code').val());
    var rsv_qty         = parse_int($('#rsv_qty').val());
    if(rsv_from_branch==0){creat_message_forhtml('','Please select a branch.','m');$('#invoice_submit_btn').val('Post');}
    else if(iId==0){creat_message_forhtml('','Please select a valid product.','m');$('#invoice_submit_btn').val('Post');}
        else if(rsv_qty==0){creat_message_forhtml('','Please enter product quantity.','m');$('#invoice_submit_btn').val('Post');}
            else{
                jx.load('ajax/operation.php?new_reserve=1&trf_date='+trf_date+'&rsv_remarks='+rsv_remarks+'&trf_rq_date='+trf_rq_date+'&rsv_from_branch='+rsv_from_branch+'&iid='+iId+'&rsv_qty='+rsv_qty,function(data){
                    //                    alert(data);
                    var cStrint = data.split('|');
                    if(cStrint[0]=='s'){
                        var clearArray = new Array;
                        clearArray = ['c_i_code','rsv_qty','rsv_remarks'];
                        for(i=0; i<clearArray.length;i++){$('#'+clearArray[i]).val('');}
                        creat_message_forhtml('',cStrint[1],'');
                    }
                    else if(cStrint[0]=='e'){
                        creat_message_forhtml('',cStrint[1],'');
                    }else{
                        alert(data);
                    }
                    $('#invoice_submit_btn').val('Post');
                });
            }

}
function removeVoucherDetails(sellId){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+sellId).html(loadingImage);
    $('#s_r_d_tr_'+sellId).show();
    $('#s_r_d_'+sellId).show();
    jx.load('ajax/operation.php?remove_voucher_details='+sellId,function(data){
        $('#s_r_d_'+sellId).html(data);
    });
}
function reserve_back(rsvID){
    var rsv_back_qty = $('#rsv_back_qty').val();
    var rsv_back_remarks = $('#rsv_back_remarks').val();
    jx.load('ajax/operation.php?new_reserve_back='+rsvID+'&rsv_back_qty='+rsv_back_qty+'&rsv_back_remarks='+rsv_back_remarks,function(data){
        //        alert(data);
        var cStrint = data.split('|');
        if(cStrint[0]=='s'){
            creat_message_forhtml('',cStrint[1],'');
            $('.tclose').click();
        }
        else if(cStrint[0]=='e'){
            creat_message_forhtml('err_message_show',cStrint[1],'');
        }else{
            alert(data);
        }
    });
}
function sales_details_report(sby,ord){
    $('#sales_details_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var sales_branch= $('#pur_branch').val();
    var filter_by   = $('#filter_by').val();
    var filter_sub  = $('#filter_sub').val();
    var inv_code    = $('#inv_code').val();
    var searchString= 'ajax/operation.php?sales_details='+filter_by+'&st='+sDate+'&et='+eDate+'&sales_branch='+sales_branch+'&filter_sub='+filter_sub+'&inv_code='+inv_code+'&sby='+sby+'&ord='+ord;
    switch(filter_by){
        case 'cat':
            searchString+='&cat_name='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data)});
}
function sale_summery_report(sby,ord,searchByCat){
    $('#sale_summery_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var pur_branch  = $('#pur_branch').val();
    var filter_by   = $('#filter_by').val();
    var filter_sub  = $('#filter_sub').val();
    if(typeof searchByCat !== "undefined") {
        var searchString= 'ajax/operation.php?sale_summery=items&st='+sDate+'&et='+eDate+'&pur_branch='+pur_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord+'&items='+searchByCat;
    }
    else{
        var searchString= 'ajax/operation.php?sale_summery='+filter_by+'&st='+sDate+'&et='+eDate+'&pur_branch='+pur_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord;
    }
    switch(filter_by){
        case 'cat':
            searchString+='&cat='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data)});
}
function stock_moving_report(sby,ord,currentPage){
    $('#stock_moving_report').html(loadingImage);
    var filter_by   = $('#filter_by').val();
    var c_brand     = $('#c_brand').val();
    var c_cate      = $('#c_cate').val();
    var c_i_code    = $('#c_i_code').val();
    var st_type     = $("input:radio[name=stype]:checked").val();
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var sales_branch= $('#pur_branch').val();
    var filter_sub  = $('#filter_sub').val();
    var searchString= 'ajax/operation.php?stock_moving_report='+filter_by+'&c_brand='+c_brand+'&c_cate='+c_cate+'&c_i_code='+c_i_code+'&st_type='+st_type+'&st='+sDate+'&et='+eDate+'&sales_branch='+sales_branch+'&filter_sub='+filter_sub+'&sby='+sby+'&ord='+ord+'&'+PAGE_INATION_CURRENT_PAGE_NAME+'='+currentPage;
    switch(filter_by){
        case 'slow_moving':
        case 'fast_moving':
            searchString+='&mov='+$('#mov').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data);
        //        $('#stock_moving_report').html(data);
    });
}
function stock_moving_report_type_change(){
    var filter_by   = $('#filter_by').val();
    var pur_branch  = $('#pur_branch').val();
    loadingOption   ='<option value="">Loading..</option>';
    $('.search_select_drop').select2();
    $('#filter_sub').html(loadingOption);
    var searchString= 'ajax/operation.php?pur_summery_option='+filter_by+'&pur_branch='+pur_branch;
    switch(filter_by){
        case 'sales_persons':
        case 'salse_by_cus':
        case 'all_cus_stock':
            $('#custom_filter').show();
            $('#salse_by_cus').hide();
            $('#pur_multi_field').hide();
            $('#pur_one_field').show();
            jx.load(searchString,function(data){
                $('#filter_sub').html(data);
                $('.search_select_drop').select2();
            });
            break;
        case 'slow_moving':
        case 'fast_moving':
            $('#custom_filter').hide();
            $('#pur_one_field').hide();
            $('#pur_multi_field').show();
            $('#custom_filter').show();
            $('#pur_multi_field').html(loadingImage);
            jx.load(searchString,function(data){
                $('#pur_multi_field').html(data);
                $('.search_select_drop').select2();
            });
            break;
        default:
            $('#custom_filter').hide();
            $('#filter_sub').html(loadingOption);
            break;
    }
}
function sell_quotation_submit(){
    clear_message('');
    var submitBtnId='#invoice_submit_btn';
    var submitBtnTxt='Post';
    $(submitBtnId).val(submitBtnTxt+'....');
    var sell_delivery_date      = $('#sell_delivery_date').val();
    var sale_exp_date           = $('#sale_exp_date').val();
    var sale_branch             = $('#sale_branch').val();
    var cus_i_code              = parse_int($('#cus_i_code').val());
    var sell_p_pid              = name_array_value('sell_p_pid','v');
    var sell_p_inv_qty          = name_array_value('sell_p_inv_qty','h');
    var sell_p_un_prc           = name_array_value('sell_p_unt_prc','h');
    var sale_remarks            = encodeURIComponent($('#sale_remarks').val());
    var pay_terms            = encodeURIComponent($('#pay_terms').val());
    var discount                = parse_float($('#sell_f_com_amount').val());
    var tAmount                 = sell_final_amount();
    var netSell                 = tAmount-discount;
    var errorSet=0;
    if(cus_i_code==0){creat_message_forhtml('','Please select a customer for sale quotation.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    //    else if(sale_exp_date==''){creat_message_forhtml('','Expire Date field is required.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    //    else if(sale_quotation_id==''){creat_message_forhtml('','Quotation ID field is required.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    else if(sell_p_pid==''){creat_message_forhtml('','Item list is empty.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
        else if(discount>=tAmount){creat_message_forhtml('','Invalid discount amount.','m');errorSet=1;$(submitBtnId).val(submitBtnTxt);}
    /*errorSet=1;
    alert('ajax/operation.php?new_sell=1&save_type='+save_type+
    '&draft_no='+draft_no+
    '&sell_billing_date='+sell_billing_date+
    '&sell_delivery_date='+sell_delivery_date+
    '&sell_invoice_no='+sell_invoice_no+
    '&sell_ref_id='+sell_ref_id+
    '&sale_branch='+sale_branch+
    '&cus_i_code='+cus_i_code+
    '&sell_p_pid='+sell_p_pid+
    '&sell_p_inv_qty='+sell_p_inv_qty+
    '&sell_p_un_prc='+sell_p_un_prc+
    '&sale_remarks='+sale_remarks+
    '&discount='+discount);*/
    if(errorSet==0){
        jx.load(
            'ajax/operation.php?new_sale_quotaiton=1&'+
            '&sell_delivery_date='+sell_delivery_date+
            '&sale_exp_date='+sale_exp_date+
            '&sale_branch='+sale_branch+
            '&cus_i_code='+cus_i_code+
            '&sell_p_pid='+sell_p_pid+
            '&sell_p_inv_qty='+sell_p_inv_qty+
            '&pay_terms='+pay_terms+
            '&sell_p_un_prc='+sell_p_un_prc+
            '&sale_remarks='+sale_remarks+
            '&discount='+discount
            ,function(data){
                var rData = data.split('|');
                if(rData[0]=='s'){
                    var resetArray = [
                        'sale_quotation_id',
                        'cus_i_code',
                        'cus_ocnt_person',
                        'cus_c_address',
                        'c_brand',
                        'c_cate',
                        'sale_remarks',
                        'sell_f_b_amount',
                        'sell_f_net_sell',
                        'sell_f_com_amount'
                    ];
                    var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                    $('#sell_details_list').html('');
                    creat_message_forhtml('',rData[2],'d');
                }
                else{
                    creat_message_forhtml('',rData[2],'d');
                }
                $('#go_to_page_top').click();
                $('#invoice_submit_btn').val('Submit');
        });
    }
}
function sale_return_cancel(){if(confirm("Are you sure to cancle return?")){$('.s_r_d_tr').hide();}}
function sale_return_submit(sid){
    var btnID = '#sell_r_submit_btn';
    var btnTxt = 'Submit';
    $(btnID).val(btnTxt+'...');
    var tId,pid,quantity;
    var gString=Array();
    var remarks;
    var p=Array();
    var rq=0;
    $('.sell_returns').each(function(){
        tId         = $(this).attr('id');
        pid         = parse_int($('#'+tId+' .sell_p_r_pid').val());
        quantity    = parse_int($('#'+tId+' .sell_r_quantity').val());
        if(quantity>0){rq=1;}
        remarks     = encodeURIComponent($('#'+tId+' .sell_r_remarks').val());
        gString.push('quantity_'+pid+'='+quantity,'remarks_'+pid+'='+remarks);
        p.push(pid);
    });
    if(rq==0){
        creat_message_forhtml('sell_temp_msg','Please enter any product quantity for return.','m');
        $(btnID).val(btnTxt);
    }
    else{
        var pString = '';
        var i=0;
        for(i=0;i<gString.length;i++){pString+='&'+gString[i];}
        var sendString='ajax/operation.php?sale_return_submit='+sid+'&p='+p+pString;
        jx.load(sendString,function(data){
            //            alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                $('.s_r_d').html('');
                $('#s_r_d_tr').hide();
                creat_message_forhtml('',rData[1],'d');
                $('#go_to_page_top').click();
            }
            else{creat_message_forhtml('sell_temp_msg',rData[1],'d');}
            $(btnID).val('Submit');
        });
    }
}
function sell_return_form(sellId){
    $('.s_r_d_tr').hide();
    $('.s_r_d').html('');
    $('#s_r_d_'+sellId).html(loadingImage);
    $('#s_r_d_tr_'+sellId).show();
    $('#s_r_d_'+sellId).show();
    jx.load('ajax/operation.php?sale_return_form='+sellId,function(data){
        $('#s_r_d_'+sellId).html(data);
    });
}
function sale_return_full_set(currentValue){
    if(currentValue==true){
        var rQty,tId;
        $('.sell_returns').each(function(){
            tId = $(this).attr('id');
            rQty= parse_int($('#'+tId+' .sell_p_r_qty').html());
            $('#'+tId+' .sell_r_quantity').val(rQty);
        });

    }
}
function sale_customer_change(){
    sale_price_change();
    $('#invoice_to').val('Loading...');
    // $('#cus_ocnt_person').val('Loading...');
    $('#cus_c_address').val('Loading...');
    $('#previous_due').val('Loading...');
    var cusId=parse_int($('#cus_i_code').val());
    if(cusId!=0){
        jx.load('ajax/operation.php?sale_customer_info='+cusId,function(data){
            //                            alert(data);
            var rData = data.split('|--*--|');
            // $('#cus_ocnt_person').val(rData[0]);
            $('#cus_c_address').val(rData[1]);
            $('#previous_due').val(rData[2]);
            $('#invoice_to').val(rData[3]);
        });
    }else{
        $('#invoice_to').val('');
        $('#previous_due').val('');
        $('#cus_ocnt_person').val('');
        $('#cus_c_address').val('');
    }
}
function sale_price_change(){
    $('#sell_unit_prc').val('Loading...');
    var cusId=parse_int($('#cus_i_code').val());
    var proId=parse_int($('#c_i_code').val());

    if(cusId!=0){
        jx.load('ajax/operation.php?sale_price_info='+cusId+'&pro_id='+proId,function(data){
            var rData=jsonConvert(data);
            $('#sell_unit_prc').val(rData.price);
        });
    }else{
        $('#sell_unit_prc').val('');
    }
}
function sale_branch_change(){
    $('#cus_i_code').html('<option value="">Loading...</option>');
    $(".search_select_drop").select2();
    var branchId=parse_int($('#sale_branch').val());
    if(branchId!=0){
        jx.load('ajax/operation.php?branch_customer_to_option='+branchId,function(data){$('#cus_i_code').html(data);$(".search_select_drop").select2(); });
    }else{$('#cus_i_code').html('<option value="">Select branch for customer</option>');$(".search_select_drop").select2();}
    if(arguments[0]==undefined){
        if(cashBr.indexOf(branchId)!=-1){
            $('.can_cash_pay').show();
            $('#sell_f_paid').val(0);
        }
        else{$('.can_cash_pay').hide();}
        //    alert(postBr);
        if(postBr.indexOf(branchId)!=-1){$('.sale_post_inv').show();}
        else{$('.sale_post_inv').hide();}
    }
    $(".search_select_drop").select2();
    sell_final_count();
}
function saleDraftPost(draftId){
    clear_message('');
    var btnID='sale_draft_btn_'+draftId;
    $('#'+btnID).html('POST...');
    if(confirm('Are you sure to post this invoice?')){
        jx.load('ajax/operation.php?sale_draft_post=1&draft_no='+draftId,function(data){
            //alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){$('#sale_draft_tr_'+draftId).hide();}
            creat_message_forhtml('',rData[2],'d');
            $('#'+btnID).html('POST');
        });
    }
}
function saleDraftRemove(draftId){
    clear_message('');
    var btnID='sale_draft_r_btn_'+draftId;
    $('#'+btnID).html('DELETE...');
    if(confirm('Are you sure to delete this invoice?')){
        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: 'sale_draft_remove='+draftId,
            success: function (data){
                if(typeof data=='object'){
                    $('#sale_draft_tr_'+draftId).hide();
                    createMsgFromJson(data.m);
                }
                else{alert('Some problem of your request.');}
            }
        });
    }else{
        $('#'+btnID).html('DELETE');}
}
function purDraftRemove(draftId){
    clear_message('');
    var btnID='pur_draft_r_btn_'+draftId;
    $('#'+btnID).html('DELETE...');
    if(confirm('Are you sure to delete this invoice?')){
        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: 'pur_draft_remove='+draftId,
            success: function (data){
                if(typeof data=='object'){
                    $('#pur_draft_tr_'+draftId).hide();
                    createMsgFromJson(data.m);
                }
                else{alert('Some problem of your request.');}
            }
        });
    }else{
        $('#'+btnID).html('DELETE');}
}
function saleSetDelivery(pUnique,prdName){
    new_popup('delivery_popup');
    $('#delivery_title').html('Set Serial for '+prdName);
    $('#dl_p_serials').hide();
    $('#dl_p_serials').show(700);
    var delId='serial_inputs_'+pUnique;
    if(($('#'+delId).length)==0){
        $('#al_serials').append('<tbody id="'+delId+'" class="serial_inputs"></tbody>');
    }
    $('#delivery_set_btn').html('<input type="button" class="btn btn-info dl_p_serial_btn" onclick="saleDeliverySetSerial('+"'"+pUnique+"'"+')" value="Set">');
    $('.serial_inputs').hide();
    $('#'+delId).show();
}
function saleDeliverySetSerial(pUnique){
    clear_message('cus_msg_show');
    var dl_p_serial_input   = $('#dl_p_serial_input').val();
    var dl_p_po_input       = $('#dl_p_po_input').val();
    if(dl_p_po_input==''&&dl_p_serial_input==''){
        creat_message_forhtml('cus_msg_show','Please inser value of any of Serial and PO.','m');
    }
    else{
        var cUniString=makeid();
        var curDelID='delivery_serials'+pUnique+'_'+cUniString;
        var nextHtml = '<tr id="'+curDelID+'" class="delivery_serials"><td contenteditable="true" class="delivery_serials_serial">'+
        dl_p_serial_input+'</td><td contenteditable="true" class="delivery_serials_po">'+
        dl_p_po_input+'</td><td><a href="javascript:void();" onclick="remove_row_by_id('+"'"+
        curDelID+"'"+')" style="color:red;">X</a></td></tr>';
        $('#serial_inputs_'+pUnique).prepend(nextHtml);
        $('#dl_p_serial_input').val('');
        $('#dl_p_po_input').val('');
    }



}
function saleDeliveryClassRemove(pUnique){
    var delId='serial_inputs_'+pUnique;
    if(($('#'+delId).length)!=0){$('#'+delId).remove();}
}
function sell_tr_subtotal_with_discount(tID){
    var unitPrice = parse_float($('#'+tID+' .sell_p_unt_prc').html());
    var invQty = parse_int($('#'+tID+' .sell_p_inv_qty').html());
    //    alert(invQty);
    var totalAmount = dicimalTow(unitPrice*invQty);
    $('#'+tID+' .sell_p_subtotal').html(totalAmount);
    sell_final_count();
}
function set_sell_product(){
    $('#item_set_btn').val('Wait...');
    $('.hideit').click();
    var iId             = $('#c_i_code').val();
    var iInvQunt        = $('#sell_inv_qty').val();
    var sell_unit_prc   = parse_float($('#sell_unit_prc').val());
    if(iId==''){creat_message_forhtml('','Please select a valid product.','m');$('#item_set_btn').val('Add to list');}
    else if(iInvQunt==''){creat_message_forhtml('','Please enter product quantity.','m');$('#item_set_btn').val('Add to list');}
        else if(sell_unit_prc<0){creat_message_forhtml('','Please enter product price.','m');$('#item_set_btn').val('Add to list');}
            else{
                var searchString = 'ajax/operation.php?creat_invoice_tr_f_sell=1&iid='+iId+'&inv_qnt='+iInvQunt+'&sell_unit_prc='+sell_unit_prc;
                if(arguments[0]!=undefined){if(arguments[0]=='free'){searchString+='&free=1';}}
                jx.load(searchString,function(data){
                    //        alert(data);
                    data  = data.replace(new RegExp("{CURRENT_SERIAL}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
                    data  = data.replace(new RegExp("{CURRENT_SERIAL2}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
                    var cStrint = data.split('|');
                    if(cStrint[0]=='s'){
                        $('#sell_details_list').append(cStrint[1]);
                        setTrSerial()
                        final_total_count('n');
                        var clearArray = new Array;
                        clearArray = ['sell_i_code','sell_i_name','sell_brand','sell_cate','sell_cor_size','sell_inv_qty','sell_inv_f_qty','sell_t_qty','sell_unit_prc','sell_i_name_free','sell_inv_f_qty_free','sell_t_amount','sell_percentage_inp','sell_com_amount','sell_subtotal_amount'];
                        for(i=0; i<clearArray.length;i++){
                            $('#'+clearArray[i]).val('');
                        }
                        sell_final_count();
                        $('#item_set_btn').val('Add to list');
                        //            $('#c_i_name').focus();
                    }
                    else{creat_message_forhtml('',cStrint[1],'m');$('#item_set_btn').val('Add to list');}
                });
            }

}
function set_adjust_note(){
    $('#item_set_btn').val('Wait...');
    $('.hideit').click();
    var iId             = $('#c_i_code').val();
    var iInvQunt        = $('#adj_qty').val();
    var adjMode         = $('#adj_mode').val();  
    var adj_remarks    =  $('#item_remarks').val();  

    if(iId==''){creat_message_forhtml('','Please select a valid product.','m');$('#item_set_btn').val('Add to list');}
    else if(iInvQunt==''){creat_message_forhtml('','Please enter product quantity.','m');$('#item_set_btn').val('Add to list');} 
        else{
            var searchString = 'ajax/operation.php?creat_invoice_tr_f_adjust=1&iid='+iId+'&inv_qnt='+iInvQunt+'&adj_mode='+adjMode+'&adj_remarks='+adj_remarks;
            if(arguments[0]!=undefined){if(arguments[0]=='free'){searchString+='&free=1';}}
            jx.load(searchString,function(data){
                //        alert(data);
                data  = data.replace(new RegExp("{CURRENT_SERIAL}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
                data  = data.replace(new RegExp("{CURRENT_SERIAL2}", 'g'),CurrentDtlsNo);CurrentDtlsNo++;
                var cStrint = data.split('|');
                if(cStrint[0]=='s'){
                    $('#adjust_note_list').append(cStrint[1]);
                    setTrSerial()
                    final_total_count('n');
                    var clearArray = new Array;
                    clearArray =  ['c_i_code','adj_qty','adj_remarks'];
                    for(i=0; i<clearArray.length;i++){
                        $('#'+clearArray[i]).val('');
                    }
                    sell_final_count();
                    $('#item_set_btn').val('Add to list');
                    //            $('#c_i_name').focus();
                }
                else{creat_message_forhtml('',cStrint[1],'m');$('#item_set_btn').val('Add to list');}
            });
        }
}
function sell_subtotal_count(){
    var qunt = parse_int($('#sell_inv_qty').val());
    var unit_amount = parse_float($('#sell_unit_prc').val());
    var subtotal = qunt * unit_amount;
    subtotal = dicimalTow(subtotal);
    $('#sell_t_amount').val(subtotal);
}
function sell_final_amount(){
    var tAmount=0,tempAmount=0;
    $('.sell_p_subtotal').each(function(){tempAmount=parse_float($(this).html());tAmount+=tempAmount;});
    return dicimalTow(tAmount);
}
function sell_final_count(){
    var tAmounts= sell_final_amount();
    $('#sell_f_b_amount').val(tAmounts);
    var fCommission = parse_float($('#sell_f_com_amount').val());
    var fCommissionF     =dicimalTow(tAmounts*fCommission/100);
    var netSell = dicimalTow(tAmounts-fCommissionF);

    var sell_f_vatp = parse_float($('#sell_f_vatp').val());
    if(sell_f_vatp>0){var sell_f_vat=parse_float(dicimalTow(percentage(sell_f_vatp,netSell)));}
    else{var sell_f_vat=0;}
    var sell_f_taxp = parse_float($('#sell_f_taxp').val());
    if(sell_f_taxp>0){var sell_f_tax=parse_float(dicimalTow(percentage(sell_f_taxp,netSell)));}
    else{var sell_f_tax=0;}
    var sell_f_payable=dicimalTow((parse_float(netSell)+sell_f_vat)+sell_f_tax);
    var paidAm=parse_float($('#sell_f_paid').val());
    var netChange = dicimalTow(sell_f_payable-paidAm);

    $('#sell_f_net_sell').val(netSell);
    $('#sell_f_vat').val(sell_f_vat);
    $('#sell_f_tax').val(sell_f_tax);
    $('#sell_f_payable').val(sell_f_payable);
    $('#sell_f_due').val(netChange);
}
function sell_edit_invoice_submit(sell_invoice_no){
    clear_message('');
    $('#invoice_submit_btn').val('Submit....');
    var sell_billing_date   = $('#sell_billing_date').val();
    var cus_cont_person     = encodeURIComponent($('#cus_ocnt_person').val());
    var invoice_to          = encodeURIComponent($('#invoice_to').val());
    var cus_c_address       = encodeURIComponent($('#cus_c_address').val());
    var sell_ref_id         = encodeURIComponent($('#sell_ref_id').val());
    var pay_terms           = encodeURIComponent($('#pay_terms').val());
    var sell_delivery_date  = $('#sell_delivery_date').val();
    var sell_invoice_no     = $('#sell_invoice_no').val();
    var sale_branch         = $('#sale_branch').val();
    var cus_i_code          = parse_int($('#cus_i_code').val());
    var sell_p_pid          = name_array_value('sell_p_pid','v');
    var sell_p_inv_qty      = name_array_value('sell_p_inv_qty','h');
    var sell_p_un_prc       = name_array_value('sell_p_unt_prc','h');
    var sale_remarks        = encodeURIComponent($('#sale_remarks').val());
    var discount            = parse_float($('#sell_f_com_amount').val());
    var tAmount             = sell_final_amount();
    var netSell             = tAmount-discount;
    var print_serial            = 0;
    if ( $( '#print_serial' ).is( ":checked" ) ) {print_serial=1}

    var sell_f_vatp             = parse_float($('#sell_f_vatp').val());
    var sell_f_taxp             = parse_float($('#sell_f_taxp').val());
    if(sell_f_vatp>0){var sell_f_vat=parse_float(dicimalTow(percentage(sell_f_vatp,netSell)));}else{var sell_f_vat=0;}
    if(sell_f_taxp>0){var sell_f_tax=parse_float(dicimalTow(percentage(sell_f_taxp,netSell)));}else{var sell_f_tax=0;}
    var sell_f_payable=(parse_float(netSell)+sell_f_vat)+sell_f_tax;
    if(cus_i_code==0){creat_message_forhtml('','Please select a customer for sale.','m');sell_btn();}
    if(pay_terms==''){creat_message_forhtml('','Pay. Terms field is required.','m');errorSet=1; sell_btn(save_type);}
    else if(sell_p_pid==''){creat_message_forhtml('','Item list is empty.','m');sell_btn();}
        else if(discount>=tAmount){creat_message_forhtml('','Invalid discount amount.','m');sell_btn();}
            else{
                ajaxUrl=
                'ajax/operation.php?sale_edit='+sell_invoice_no+'&sell_billing_date='+sell_billing_date+
                '&invoice_to='+invoice_to+
                '&cus_cont_person='+cus_cont_person+
                '&cus_c_address='+cus_c_address+
                '&sell_delivery_date='+sell_delivery_date+
                '&sell_ref_id='+sell_ref_id+
                '&pay_terms='+pay_terms+
                '&sale_branch='+sale_branch+
                '&cus_i_code='+cus_i_code+
                '&sell_p_pid='+sell_p_pid+
                '&sell_p_inv_qty='+sell_p_inv_qty+
                '&sell_p_un_prc='+sell_p_un_prc+
                '&sale_remarks='+sale_remarks+
                '&discount='+discount+
                '&sell_f_vatp='+sell_f_vatp+
                '&sell_f_taxp='+sell_f_taxp+
                '&print_serial='+print_serial;
                jx.load(ajaxUrl,function(data){
                    //                    alert(data);
                    var rData = data.split('|');
                    creat_message_forhtml('',rData[1],'d');
                    $('#btn-scroll-up').click();
                    $('#invoice_submit_btn').val('Submit');
                });
            }
}
function sell_invoice_submit(save_type){
    clear_message('');
    if(save_type=='draft'){var submitBtnId='#invoice_draft_btn';var submitBtnTxt='Submit';}
    else{var submitBtnId='#invoice_submit_btn';var submitBtnTxt='Post';}
    $(submitBtnId).val(submitBtnTxt+'....');
    var draft_no            = $('#draft_no').html();
    var sell_billing_date   = $('#sell_billing_date').val();
    var sell_delivery_date  = $('#sell_delivery_date').val();
    var cus_cont_person     = encodeURIComponent($('#cus_ocnt_person').val());
    var invoice_to          = encodeURIComponent($('#invoice_to').val());
    var cus_c_address       = encodeURIComponent($('#cus_c_address').val());
    var sell_ref_id         = encodeURIComponent($('#sell_ref_id').val());
    var pay_terms           = encodeURIComponent($('#pay_terms').val());
    var sale_branch         = $('#sale_branch').val();
    var cus_i_code          = parse_int($('#cus_i_code').val());
    var sell_p_pid          = name_array_value('sell_p_pid','v');
    var sell_p_unique       = name_array_value('sell_p_unique','v');
    var sell_p_inv_qty      = name_array_value('sell_p_inv_qty','h');
    var sell_p_un_prc       = name_array_value('sell_p_unt_prc','h');
    var sale_remarks        = encodeURIComponent($('#sale_remarks').val());
    var discount            = parse_float($('#sell_f_com_amount').val());
    var sell_f_paid         = parse_float($('#sell_f_paid').val());
    var tAmount             = sell_final_amount();
    var netSell             = tAmount-discount;
    var allString=[];
    var withDelivery        = 0;
    var print_serial        = 0;
    if ( $( '#print_serial' ).is( ":checked" ) ) {print_serial=1}
    if ( $( '#with_delivery' ).is( ":checked" ) ) {
        withDelivery        =1;
        $(".sell_p_unique").each(function(){
            var ps = $(this).val();
            if(ps != ''){
                ps=$(this).val();
                j=1;
                $('#serial_inputs_'+ps+' .delivery_serials').each(function(){
                    searchID=this.id;
                    allString.push('del['+ps+']['+j+'][s]='+$('#'+searchID+' .delivery_serials_serial').html());
                    allString.push('del['+ps+']['+j+'][p]='+$('#'+searchID+' .delivery_serials_po').html());
                    j++;
                });

            }
        });
    }
    var sell_f_vatp             = parse_float($('#sell_f_vatp').val());
    var sell_f_taxp             = parse_float($('#sell_f_taxp').val());
    if(sell_f_vatp>0){var sell_f_vat=parse_float(dicimalTow(percentage(sell_f_vatp,netSell)));}else{var sell_f_vat=0;}
    if(sell_f_taxp>0){var sell_f_tax=parse_float(dicimalTow(percentage(sell_f_taxp,netSell)));}else{var sell_f_tax=0;}
    var sell_f_payable=(parse_float(netSell)+sell_f_vat)+sell_f_tax;



    var errorSet=0;
    if(cus_i_code==0){creat_message_forhtml('','Please select a customer for sale.','m');errorSet=1; sell_btn(save_type);}
    if(pay_terms==''){creat_message_forhtml('','Pay. Terms field is required.','m');errorSet=1; sell_btn(save_type);}
    //    if(save_type!='draft'){
    if(sell_p_pid==''){creat_message_forhtml('','Item list is empty.','m');errorSet=1;sell_btn(save_type);}
    else if(discount>=tAmount){creat_message_forhtml('','Invalid discount amount.','m');errorSet=1;sell_btn(save_type);}
        else if(sell_f_paid>sell_f_payable){creat_message_forhtml('','Invalid paid amount.','m');errorSet=1;sell_btn(save_type);}
    //    }
    //    errorSet=1;
    var sendString='new_sale=1&save_type='+save_type+
    '&invoice_to='+invoice_to+
    '&cus_cont_person='+cus_cont_person+
    '&cus_c_address='+cus_c_address+
    '&draft_no='+draft_no+
    '&sell_billing_date='+sell_billing_date+
    '&sell_delivery_date='+sell_delivery_date+
    '&sell_ref_id='+sell_ref_id+
    '&pay_terms='+pay_terms+
    '&sale_branch='+sale_branch+
    '&cus_i_code='+cus_i_code+
    '&sell_p_pid='+sell_p_pid+
    '&sell_p_unique='+sell_p_unique+
    '&sell_p_inv_qty='+sell_p_inv_qty+
    '&sell_p_un_prc='+sell_p_un_prc+
    '&sale_remarks='+sale_remarks+
    '&discount='+discount+
    '&sell_f_paid='+sell_f_paid+
    '&sell_f_vatp='+sell_f_vatp+
    '&sell_f_taxp='+sell_f_taxp+
    '&print_serial='+print_serial+
    '&with_delivery='+withDelivery;
    if(allString.length>0){
        for(i=0;i<allString.length;i++){
            sendString+='&'+allString[i];
        }
    }else{sendString+='&del=N/A';}
    if(errorSet==0){

        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: sendString,
            success: function (data){
                //                alert(data);
                var rData = data.split('|');
                if(rData[0]=='s'){
                    if(save_type!='draft'){
                        var resetArray = [
                            'sell_invoice_no',
                            'cus_i_code',
                            'cus_ocnt_person',
                            'cus_c_address',
                            'sell_invoice_no',
                            'c_brand',
                            'c_cate',
                            'c_i_code',
                            'sale_remarks',
                            'sell_f_b_amount',
                            'sell_f_net_sell',
                            'sell_f_com_amount'
                        ];
                        var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                        $('#sell_details_list').html('');
                        window.open(SITE_URL+'?print=sale_invoice&sale_invoice='+rData[1], '_blank');
                        $('#form_auto_submit_btn').val('submit');
                        onlySubmitJavascriptNeed();
                        $('#form_auto_submit').submit();
                        //window.open(SITE_URL+'?module=sale_invoice_list','_self');
                        $('#draft_no').html('none');
                    }
                    else{
                        $('#draft_no').html(rData[1]);
                        window.open(SITE_URL+'?module=sale_drafts','_self');
                    }
                    creat_message_forhtml('',rData[2],'d');
                }
                else{creat_message_forhtml('',rData[2],'d');}
                $('#go_to_page_top').click();$(submitBtnId).val(submitBtnTxt);
            }
        });
    }
}
function set_sale_price_from(thisID){
    clear_message('');
    new_popup('sell_price_popup');
    $('#price_edit').hide();
    $('#price_edit').html(loadingImage);
    $('#price_edit').show(700);
    jx.load('ajax/operation.php?get_sell_price='+thisID,function(data){
        var cString = data.split('|');
        if(cString[0]=='s'){
            $('#price_edit').html(cString[1]);
        }
        else{creat_message_forhtml('',cString[0],'d');$('#price_edit').html('');remove_popup();}
    });
}
function sell_btn(save_type){
    if(save_type=='draft'){var submitBtnId='#invoice_draft_btn';var submitBtnTxt='Submit';}
    else{var submitBtnId='#invoice_submit_btn';var submitBtnTxt='Post';}
    $(submitBtnId).val(submitBtnTxt);
    //    $('#invoice_submit_btn').val('Submit');   
}
function salesperson_sales_report(){
    $('#salesperson_sales_report').html(loadingImage);
    var sDate       = $('#startdate').val();
    var eDate       = $('#enddate').val();
    var pur_branch  = $('#pur_branch').val();
    var filter_by   = $('#filter_by').val();
    var filter_sub  = $('#filter_sub').val();
    var searchString= 'ajax/operation.php?salesperson_sales_report='+filter_by+'&st='+sDate+'&et='+eDate+'&pur_branch='+pur_branch+'&filter_sub='+filter_sub;
    switch(filter_by){
        case 'cat':
            searchString+='&cat='+$('#c_cate').val();
            break;
        case 'item':
            searchString+='&c_i_code='+$('#c_i_code').val();
            break;
    }
    jx.load(searchString,function(data){jsonToTable(data);});
}
function saleRemove(saleInvoice){
    if(confirm('Are you sure to parmanent remove this Invoice?')){
        var selecttrId  ='#sl_'+saleInvoice;
        var searchString='ajax/operation.php?sale_remove='+saleInvoice;
        jx.load(searchString,function(data){
            //                                alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                $(selecttrId).hide();   
            }
            creat_message_forhtml('',rData[1],'d');
        });
    }
}
function sale_quotation_Remove(quotationID){
    if(confirm('Are you sure to parmanent remove this Invoice?')){
        var selecttrId  ='#sl_'+quotationID;
        //alert(selecttrId);
        var searchString='ajax/operation.php?sale_quotation_Remove='+quotationID;
        jx.load(searchString,function(data){
            //     alert(data);
            var rData = data.split('|');
            if(rData[0]=='s'){
                $(selecttrId).hide();   
            }
            creat_message_forhtml('',rData[1],'d');
        });
    }
}
function set_purchase(){
    $('#item_set_btn').val('Wait...');
    $('.hideit').click();
    var iId       = $('#c_i_code').val();
    //    alert(iId);
    var iInvQunt    = $('#c_inv_qnt').val();
    var iUntPrc     = $('#c_inv_prc').val();
    jx.load('ajax/operation.php?creat_invoice_tr_f_pur=1&iid='+iId+'&inv_qnt='+iInvQunt+'&unit_price='+iUntPrc,function(data){
        data  = data.replace(new RegExp("{CURRENT_SERIAL}", 'g'),CurrentDtlsNo);
        var cStrint = data.split('|');
        if(cStrint[0]=='s'){
            $('#pr_dt_sh').append(cStrint[1]);CurrentDtlsNo++;
            final_total_count('n');
            var tr_sl_start=1;$('.pur_tr_sl').each(function(){$(this).html(tr_sl_start);tr_sl_start++;});
            $('#c_inv_qnt').val('');
            $('#c_inv_prc').val('');
            $('#c_inv_t_amount').val('');
            $('#item_set_btn').val('Add to list');
        }
        else{creat_message_forhtml('',cStrint[1],'m');$('#item_set_btn').val('Add to List');}
    });
}
function stock_transaction(sby,ord){
    $('#stock_transaction').html(loadingImage);
    var st_type = $('#st_type').val();
    var tr_type = $('#tr_type').val();
    var branch  = $('#branch').val();
    var sDate   = $('#startdate').val();
    var eDate   = $('#enddate').val();
    var c_brand = $('#c_brand').val();
    var c_cate  = $('#c_cate').val();
    var searchString= 'ajax/operation.php?stock_transaction='+branch+'&st_type='+st_type+'&tr_type='+tr_type+'&branch='+branch+'&st='+sDate+'&et='+eDate+'&c_brand='+c_brand+'&c_cate='+c_cate+'&sby='+sby+'&ord='+ord;
    jx.load(searchString,function(data){jsonToTable(data);});
}
function subtotal_count(){
    var qunt = parseInt($('#c_inv_qnt').val());
    var unit_amount = parseFloat($('#c_inv_prc').val());
    var subtotal = qunt * unit_amount;
    if(isNaN(subtotal))subtotal=0;
    subtotal = dicimalTow(subtotal);
    $('#c_inv_t_amount').val(subtotal);
}
function transfer_set(){
    $('#item_set_btn').val('Wait...');
    clear_message('');
    var iId         = parse_int($('#c_i_code').val());
    var iInvQunt    = parse_int($('#trf_qty').val());
    var item_remarks= encodeURIComponent($('#item_remarks').val());
    if(iId<1){
        creat_message_forhtml('','Please select a valid product for transfer.','m');$('#item_set_btn').val('Add to list');
    }
    else if(iInvQunt<1){
        creat_message_forhtml('','Please enter valid quantity for transfer.','m');$('#item_set_btn').val('Add to list');
    }
    else{
        jx.load('ajax/operation.php?trf_create_tr=1&iid='+iId+'&inv_qnt='+iInvQunt+'&item_remarks='+item_remarks,function(data){
            data  = data.replace(new RegExp("{CURRENT_SERIAL}", 'g'),CurrentDtlsNo);
            data  = data.replace(new RegExp("{CURRENT_SERIAL2}", 'g'),CurrentDtlsNo);
            var cStrint = data.split('|');
            if(cStrint[0]=='s'){
                $('#pr_dt_sh').append(cStrint[1]);CurrentDtlsNo++;
                var tr_sl_start=1;$('.trf_sl_no').each(function(){$(this).html(tr_sl_start);tr_sl_start++;});
                $('#trf_qty').val('');
                //                $('#c_brand').val('');
                //                $('#item_remarks').val('');
                //                $('#c_cate').val('');
                //                $('#c_i_code').val('');
                $('#item_set_btn').val('Add to list');
                $(".search_select_drop").select2();
            }
            else{creat_message_forhtml('',cStrint[1],'m');$('#item_set_btn').val('Add to list');}
        });
    }
}
function transfer_edit_submit(voucherId){
    clear_message('');
    $('#invoice_submit_btn').val('Update....');
    var trf_p_pid       = name_array_value('trf_p_pid','v');
    var trf_p_remarks   = name_array_value('trf_p_remarks','h');
    var trf_p_inv_qty   = name_array_value('trf_p_inv_qty','h');
    var trf_remarks     = encodeURIComponent($('#trf_remarks').val());
    if(trf_p_pid==''){creat_message_forhtml('','Product list is empty.','m');sell_btn();}
    else{
        jx.load('ajax/operation.php?transfer_edit='+voucherId+'&trf_p_pid='+trf_p_pid+'&trf_p_remarks='+trf_p_remarks+'&trf_p_inv_qty='+trf_p_inv_qty+'&trf_remarks='+trf_remarks,function(data){
            //            alert(data);
            var rData = data.split('|');
            creat_message_forhtml('',rData[1],'d');
            $('#btn-scroll-up').click();
            $('#invoice_submit_btn').val('Update');
        });
    }
}
function transfer_submit(){
    clear_message('');
    $('#invoice_submit_btn').val('Post....');
    var trf_date        = $('#trf_date').val();
    var trf_from_branch = parse_int($('#trf_from_branch').val());
    var trf_to_branch   = parse_int($('#trf_to_branch').val());
    var trf_p_pid       = name_array_value('trf_p_pid','v');
    var trf_p_remarks   = name_array_value('trf_p_remarks','h');
    var trf_p_inv_qty   = name_array_value('trf_p_inv_qty','h');
    var trf_remarks     = encodeURIComponent($('#trf_remarks').val());
    if(trf_from_branch==0){creat_message_forhtml('','From branch field is required.','m');sell_btn();}
    else if(trf_to_branch==0){creat_message_forhtml('','To branch field is required.','m');sell_btn();}
        else if(trf_p_pid==''){creat_message_forhtml('','Product list is empty.','m');sell_btn();}
            else{
                jx.load('ajax/operation.php?new_transfer=1&trf_date='+trf_date+'&trf_from_branch='+trf_from_branch+'&trf_to_branch='+trf_to_branch+'&trf_p_pid='+trf_p_pid+'&trf_p_remarks='+trf_p_remarks+'&trf_p_inv_qty='+trf_p_inv_qty+'&trf_remarks='+trf_remarks,function(data){
                    //alert(data);
                    var rData = data.split('|');
                    if(rData[0]=='s'){
                        var resetArray = [
                            'trf_from_branch',
                            'trf_to_branch',
                            'trf_remarks'
                        ];
                        var i=0;for(i=0;i<resetArray.length;i++){$('#'+resetArray[i]).val('');}
                        $('#pr_dt_sh').html('');
                        creat_message_forhtml('',rData[1],'d');
                        window.open(SITE_URL+'?print=transfer_details&transfer_details='+rData[2], '_blank');
                        sell_btn();
                        location.reload();
                    }
                    else{
                        creat_message_forhtml('',rData[1],'d');
                    }
                    $('#btn-scroll-up').click();
                    $('#invoice_submit_btn').val('Submit');
                });
            }
}
function transferProductStock(){
    $('#fStock').val('..');
    $('#tStock').val('..');
    var pId             = $('#c_i_code').val();
    var trf_from_branch = $('#trf_from_branch').val();
    var trf_to_branch   = $('#trf_to_branch').val();
    if(pId!=''&&trf_from_branch!=''&&trf_to_branch!=''){

        jx.load('ajax/operation.php?transfer_prd_stock='+pId+'&trf_from_branch='+trf_from_branch+'&trf_to_branch='+trf_to_branch,function(data){
            var rData = data.split('|');
            if(rData[0]=='s'){
                $('#fStock').val(rData[1]);
                $('#tStock').val(rData[2]);
            }

        });
    }
}
function vchRemove(vccode){
    if(confirm('Are you sure to parmanent remove this Voucher?')){
        var selecttrId  ='.vc_'+vccode;
        var searchString='ajax/operation.php?voucher_remove='+vccode;
        jx.load(
            searchString,function(data){
                //                                alert(data);
                var rData = data.split('|');
                if(rData[0]=='s'){
                    $(selecttrId).hide();   
                }
                creat_message_forhtml('',rData[1],'d');
        });
    }
}



$(document).ready(function(){
    $(".search_select_drop").select2();
    $('#c_inv_qnt,#c_inv_prc').keyup(function(){subtotal_count();});
    $('#c_inv_qnt,#c_inv_prc').change(function(){subtotal_count();});
    $('#c_inv_qnt').keyup(function(){quantity_count_f_pur();});
    $('#c_inv_qnt').change(function(){quantity_count_f_pur();});
    $('#fn_discount').keyup(function(){final_total_count('n');});
    $('#fn_discount').change(function(){final_total_count('n');});

    $('#sell_inv_qty,#sell_unit_prc').keyup(function(){sell_subtotal_count();quantity_count_f_sell();});
    $('#sell_inv_qty,#sell_unit_prc').change(function(){sell_subtotal_count();quantity_count_f_sell();});

    $("input[name=per]:radio").change(function(){
        sell_subtotal_count();
        var thisVal = $(this).val();
        if(thisVal == 'p'){$('#sell_percentage_inp').attr('disabled',false);}
        else{$('#sell_percentage_inp').attr('disabled',true);}
    });
    var autoString=[];
    var autoCount=0;
    var embString='';
    $("input[data-auto]").each(function(){
        autoString[autoCount]=$(this).data('auto');
        autoCount++;
    });
    if(autoString.length>0){
        var sendString = autoString.join('--*--');
        $.ajax({    
            type: "POST",
            url: "ajax/operation.php",
            data: 'autocomplete='+sendString,
            success: function (data){
                if(typeof data=='object'){
                    $.each(data,function(autoData,obj){
                        if(obj.length>0){
                            embString='<datalist id="'+autoData+'">';
                            var i=0;
                            for(i=0;i<obj.length;i++){
                                embString+='<option value="'+obj[i]+'">';
                            }
                            embString+='</datalist>';
                            $('#'+autoData+'_data').html(embString);
                        }
                    });
                }
            }
        });
    }
});
$(document).on('keyup','.sell_p_inv_qty,.sell_p_unt_prc',function(){
    var tID=$(this).closest('tr').attr('id');
    sell_tr_subtotal_with_discount(tID);
});
$(document).on('keyup','#sell_f_paid_am,#sell_f_com_amount',function(){sell_final_count();});
$(document).on('keyup','#sell_f_vatp,#sell_f_paid,#sell_f_taxp',function(){sell_final_count();});
$(document).on('keyup','.p_inv_qty,.p_inv_price',function(){
    var tID = $(this).closest('tr ').attr('id'); 
    purchase_invoice_qunt_change(tID);
});
$(document).on('keyup','.p_inv_qty,.p_inv_price',function(){
    var tID = $(this).closest('tr ').attr('id'); 
    purchase_invoice_qunt_change(tID);
});

/*common function*/
function sortingFunction(fName,sby,cSby,cOrd){
    if(sby==cSby){if(cOrd=='a'){ord='d';}else{ord='a';}}else{ord='a';}
    return fName+"('"+sby+"','"+ord+"')";

}
function setTrSerial(){var tr_sl_start=1;$('.tr_sl_no').each(function(){$(this).html(tr_sl_start);tr_sl_start++;});}
function clearInputBox(inputID){$('#'+inputID).val('');return true;}
function sum_by_clas_name(className,valType){
    var tAmount=0,tempAmount=0;
    if(valType=='h'){
        $('.'+className).each(function(){tempAmount=parse_float($(this).html());tAmount+=tempAmount;});
    }
    else{
        $('.'+className).each(function(){tempAmount=parse_float($(this).val());tAmount+=tempAmount;});
    }
    //    alert(tAmount);
    return tAmount;
}
function isNumberKey(evt){
    var charCode=(evt.which)?evt.which:event.keyCode;
    if(charCode>31&&(charCode<48|| charCode > 57)&&charCode!=46&&charCode!=13){
        return false;
    }
    return true;
}
function creat_message_forhtml(showId,msgData,msgDataType){
    if(showId=='')showId='message_show_box';
    $('#'+showId).hide();
    var msgJvs = '<script type="text/javascript">$(document).ready(function(){$(".hideit").click(function(){$(this).hide();});});</script>';
    if(msgDataType=='m'){
        var msgHtml = msgJvs+'<div class="notification failure hideit" style="display:none;"><p><b>'+msgData+'</b></p></div>';
    }else{msgHtml=msgJvs+msgData;}
    $('#'+showId).html(msgHtml);
    $('#btn-scroll-up').click();
    $('#'+showId+' .notification').show();
    $('#'+showId).show();
}
function createMsgFromJson(jsonMsg,showId){
    if(showId==undefined){showId='message_show_box';}
    var msgHtml='';
    $.each(jsonMsg,function(t,m){
        if(t=='s'){
            msgHtml+= '<div class="notification success hideit" style="display:none;"><p><b>'+m+'</b></p></div>';
        }
        else if(t=='e'){
            msgHtml+= '<div class="notification failure hideit" style="display:none;"><p><b>'+m+'</b></p></div>';
        }
        else if(t=='i'){
            msgHtml+= '<div class="notification information hideit" style="display:none;"><p><b>'+m+'</b></p></div>';
        }
    });
    creat_message_forhtml(showId,msgHtml)
}
function clear_message(showId){
    if(showId=='')showId='message_show_box';
    $('#'+showId).hide();
    //        alert(showId);
    return true;
}
function remove_row_by_id(rowId){
    var checkConfirm = confirm('Are you sure to delete tnis?');if(checkConfirm == true){$('#'+rowId).remove();}return true;//return currently not use
}
function dicimalTow(floatVal){return floatVal.toFixed(2);}
function new_popup(popUpBoxName){
    var popUpBox = '#'+popUpBoxName;
    $(popUpBox).fadeIn(100);
    var popMargTop=($(popUpBox).height()+24)/2; 
    var popMargLeft=($(popUpBox).width()+24)/2; 
    $(popUpBox).css({ 
        'margin-top':-popMargTop,
        'margin-left':-popMargLeft
    });
    $('body').append('<div id="mask"></div>');
    $('#mask').fadeIn(100);
    return false;
};
function remove_popup(){
    $('#mask , .login-popup').fadeOut(100,function() {
        $('#mask').remove();
    });
}
function myKeyPress(e){
    var keynum;
    if(window.event){ // IE                    
        keynum = e.keyCode;
    }else
        if(e.which){ // Netscape/Firefox/Opera                    
            keynum = e.which;
        }
    alert(String.fromCharCode(keynum));
}
function number_minus(firstNumber,secondNumber){
    firstNumber=parse_float(firstNumber);
    secondNumber=parse_float(secondNumber);
    return firstNumber-secondNumber;
}
function percentage(percent,percenNumber){percent=parse_float(percent);percenNumber=parse_float(percenNumber);a=percent/100;b=a*percenNumber;
    if(isNaN(b))b=0;return b;}
function parse_float(rString){rString=parseFloat(rString);if(isNaN(rString))rString=0.00;return rString;}
function parse_int(rString){rString=parseInt(rString);if(isNaN(rString))rString=0;return rString;}
$(document).keyup(function(e){if (e.keyCode == 27) {$('.close').click();}});
function makeid(){
    var text = "";
    var possible = "abcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyz0123456789";
    for( var i=0; i < 5; i++ )text += possible.charAt(Math.floor(Math.random() * possible.length));
    return text;
}
function onlySubmitJavascriptNeed(){
    var form_auto_submit_btn=$('#form_auto_submit_btn').val();
    if(form_auto_submit_btn=='submit'){return true;}
    else{return false;}
}
/*common function*/
