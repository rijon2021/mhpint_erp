<?php
    $leID= intval($_GET['ledger_entry']);
    $le            = $db->get_rowData($general->table(60),'leID',$leID);
    if(!empty($le)){
        $lID    = $le['lID'];
        $cInfo  = $db->get_rowData($general->table(2),'id',1);
        $l      = $erp->accLedgerInfoByID($lID);
        $v      = $db->get_rowData($general->table(59),'veID',$le['veID']);
        $veCode = $v['veCode'];

        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Money Recit PDF');
        $pdf->SetSubject('Multilink');
        $pdf->SetKeywords('Mulitlink, optimal');
        $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE,1);
        $pdf->AddPage('P','A4');
        $pdf->Ln(10);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // Set font
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(0,0,'<b>Voucher</b>',0,'J',false,1,179,20,true,0,true);
        $pdf->MultiCell(0,0,$db->get_data($general->table(65),'vcID',$v['vcID'],'vcTitle'),0,'J',false,1,171,25,true,0,true);

        $pdf->MultiCell(60,5,'Ledger ID',0,'L',false,1,6,42);       $pdf->MultiCell(60,5,'Voucher ID',0,'L',false,1,120,42);  
        $pdf->MultiCell(60,5,'Ledger',0,'L',false,1,6,46);          $pdf->MultiCell(60,5,'Reference ID',0,'L',false,1,120,46);
        /**/                                                        $pdf->MultiCell(60,5,'Date',0,'L',false,1,120,50);        
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(60,5,':',0,'L',false,1,28,42);      $pdf->MultiCell(60,5,$veCode,0,'L',false,1,30,42);//Ledger ID
        $pdf->MultiCell(60,5,':',0,'L',false,1,140,42);     $pdf->MultiCell(60,5,$veCode,0,'L',false,1,145,42);//Voucher ID
        $pdf->MultiCell(60,5,':',0,'L',false,1,28,46);      $pdf->MultiCell(60,5,$v['refID'],0,'L',false,1,30,46);//Ledger
        $pdf->MultiCell(60,5,':',0,'L',false,1,140,46);     $pdf->MultiCell(60,5,$veCode,0,'L',false,1,145,46);//Reference ID
        $pdf->MultiCell(60,5,':',0,'L',false,1,140,50);     $pdf->MultiCell(60,5,date('d-M-y',$v['veTime']),0,'L',false,1,145,50);//Date
        //        $pdf->MultiCell(73,5,'Print Date : '.date('d-M-y',TIME).'     Print Time: '.date('h:i:sA',TIME),0,'L',false,1,122,55);


        $fs=10;
        $w=12;
        $x=20;
        $c1w=145;$c2w=40;
        $cY=61;

        $i=1;

        $ccH=8;
        $cX=7;
        $pdf->setCellPaddings(2,2,5,2);
        $border = array('LTRB' => array('width' => .4));
        $pdf->MultiCell($c1w,$ccH,'Particulars.',$border,'L','','',$cX,$cY);
        $cX+=$c1w;
        $pdf->MultiCell($c2w,$ccH,'Amount',1,'R','','',$cX,$cY);
        $cX=7;
        $cY+=$ccH;
        $ccH+=($ccH*3);
        $border = array('LTRB' => array('width' => .4));
        $pdf->MultiCell($c1w,$ccH,$le['leParticulars'],$border,'L','','',$cX,$cY);
        $cX+=$c1w;
        $pdf->MultiCell($c2w,$ccH,number_format($le['leAmountDr']+$le['leAmountCr'],2),1,'R','','',$cX,$cY);
        $cY+=$ccH;
        $cX=7;
        $ccH=8;
        $border = array('LTRB' => array('width' => .4));
        $pdf->MultiCell($c1w,$ccH,'',$border,'L','','',$cX,$cY);
        $cX+=$c1w;
        $pdf->MultiCell($c2w,$ccH,number_format($le['leAmountDr']+$le['leAmountCr'],2),1,'R','','',$cX,$cY);
        $cY+=$ccH+10;
        $border = array('T' => array('width' => .2));
        $pdf->MultiCell(50,6,'',$border,'J',false,1,7,$cY);
        $cY+=1;
        $pdf->MultiCell(50,6,'<b>Prepared By</b>',0,'L',false,1,5,$cY,true,0,true);
        $pdf->MultiCell(50,6,'',$border,'J',false,1,143,$cY);
                $cY+=2;
        $pdf->SetFont('', 'B', 9);
        $pdf->setCellPaddings(0,0,0,0);
        $pdf->MultiCell(50,6,'Authorised Signature',0,'R',false,1,143,$cY);
        $cY+=10;
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(80,5,'Print Date : '.date('d-M-y',TIME).'     Print Time: '.date('h:i:sA',TIME),0,'L',false,1,5,$cY);
        $cY+=4;
        $pdf->MultiCell(80,5,'Software Printed: Multilink ERP Software',0,'L',false,1,5,$cY);
        $pdf->purchaseInvoiceLastImages();

        $pdf->Output('print_invoice/Ledger_Entry_'.$leID.'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/Ledger_Entry_'.$leID.'.pdf');
    }
    else{echo 'Invalid ledger entry.';}
?>
