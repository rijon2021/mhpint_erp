<?php
    $veCode  = $_GET['voucher'];
    $leID= intval($_GET['leID']);
    $v            = $db->get_rowData($general->table(59),'veCode',$veCode);
    if(!empty($v)){
        $veID           = $v['veID'];
        $cInfo          = $db->get_rowData($general->table(2),'id',1);
        $l              = $db->get_rowData($general->table(60),'leID',$leID);
        $ledger         = $db->get_rowData($general->table(64),'lID',$l['lID']);
        

        $general->arrayContentShow($products);
        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Voucher PDF');
        $pdf->SetSubject('Multilink');
        $pdf->SetKeywords('Mulitlink, optimal');
        $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE,1);
        $pdf->AddPage('P','A4');
        $pdf->Ln(10);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // Set font
        $pdf->SetFont('', 'B', 12);
        //$pdf->MultiCell(0,0,'Voucher',0,'L',false,1,120,70);
        $description=$db->get_data($general->table(65),'vcID',$v['vcID'],'vcTitle');
        $pagelastX=$pdf->getPageWidth();
        $needWidth=$pdf->GetStringWidth($description)+5;
        $pdf->MultiCell($needWidth,0,$description,0,'R',false,1,$pagelastX-($needWidth+90),50);

        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(60,5,'Voucher NO',0,'L',false,1,6,42);  
        $pdf->MultiCell(60,5,'Ledger ID',0,'L',false,1,6,46);
        //$pdf->MultiCell(60,5,'Reference ID',0,'L',false,1,6,46);
        //$pdf->MultiCell(60,5,'Date',0,'L',false,1,6,50);        
        $pdf->SetFont('', '', 9);
        $pdf->MultiCell(60,5,':',0,'L',false,1,28,42);$pdf->MultiCell(60,5,$veCode,0,'L',false,1,30,42);
        $pdf->MultiCell(60,5,':',0,'L',false,1,28,46);$pdf->MultiCell(60,5,$ledger['lCode'],0,'L',false,1,30,46);
        $pdf->MultiCell(80,5,'Paid To:   '.$ledger['lTitle'],0,'L',false,1,6,58); 
       // $pdf->MultiCell(75,5,'','T','L','','',20,62); 
        $pdf->MultiCell(60,5,'Date:   '.date('d-M-y',$v['veTime']),0,'L',false,1,100,58);
        //$pdf->MultiCell(75,5,'','T','L','','',110,62);  
        // $pdf->MultiCell(60,5,':',0,'L',false,1,28,50);$pdf->MultiCell(60,5,date('d-M-y',$v['veTime']),0,'L',false,1,30,50);
        // $pdf->MultiCell(75,5,'Print Date : '.date('d-M-y',TIME).'Print Time: '.date('h:i:sA',TIME),0,'L',false,1,22,55);
        // $yPosition=30;
        $fs=10;
        //        $cY=$pdf->purchaseInvoiceHeader(50);
        $w=12;
        $x=20;

        $c1w=$pdf->c1w;$c2w=34;$c3w=66;$c4w=20;$c5w=$pdf->c5w;$c6w=$pdf->c6w;
        $cY=65;
        //        $cY=$pdf->purchaseInvoiceTableHeader($cY);

        $cH=10;
        $i=1;

        $ccH=8;
        $cX=7;
        $pdf->setCellPaddings(2,2,0,0);
        $border = array('LTRB' => array('width' => .4));
        /*$pdf->MultiCell($c1w,$ccH,'SL.',$border,'C','','',$cX,$cY);
        $cX+=$c1w;
        $pdf->MultiCell($c2w,$ccH,'Ledger',1,'C','','',$cX,$cY);
        $cX+=$c2w;*/
        $pdf->MultiCell(130,$ccH,'PERTICULARS',1,'L','','',$cX,$cY);
        $cX+=$c3w;
        /*$pdf->setCellPaddings(0,2,2,0);
        $pdf->MultiCell($c4w,$ccH,'Modes',1,'R','','',$cX,$cY);
        $cX+=$c4w;
        $pdf->MultiCell($c5w,$ccH,'Debit',1,'R','','',$cX,$cY);
        $cX+=$c5w;*/
        $pdf->MultiCell(56,$ccH,'AMOUNT',1,'R','','',137,$cY);
        $cY+=$ccH;

        $pageTotal=0;
        $tDr=0;
        $tCr=0;
        
            $li=$erp->accLedgerInfoByID($l['lID']);
            $th=ceil($pdf->getStringHeight($c2w,$li['lTitle']));
            if($th>$ccH){$ccH=$th+2;}
            //$th=ceil($pdf->getStringHeight($c3w,$li['leParticulars']));
            // if($th>$ccH){$ccH=$th+2;}
            $cX=7;
            $general->arrayContentShow($pd);
            $nextY=$ccH+$cY;
            $pdf->setCellPaddings(2,2,0,0);
            //$pdf->MultiCell($c1w,$ccH,$i,'L','C','','',$cX,$cY);
            //$cX+=$c1w;
            //$pdf->MultiCell($c2w,$ccH,$li['lTitle'],'L','C','','',$cX,$cY);
            //$cX+=$c2w;
            $pdf->MultiCell($c3w,$ccH,$l['leParticulars'],'L','L','','',$cX,$cY);
            $cX+=$c3w;
            $pdf->setCellPaddings(0,2,2,0);
            //$pdf->MultiCell($c4w,$ccH,'','L','R','','',$cX,$cY);
            //$cX+=$c4w;
            /*$pdf->MultiCell($c5w,$ccH,number_format($l['leAmountDr'],2),'L','R','','',$cX,$cY);
            $cX+=$c5w;*/
            $pdf->MultiCell(56,$ccH,number_format($l['leAmountDr']+$l['leAmountCr'],2),'LR','R','','',137,$cY);
            $cY+=$ccH;
            $ccH=8;
            //            $pageTotal+=$p['amount'];
        $cX=7;
        //$pdf->MultiCell($c1w+$c2w+$c3w+$c4w, $ccH,'Software Printed: Multilink ERP Software',"T",'L','','',$cX,$cY);
        $cX+=($c1w+$c2w+$c3w+$c4w);
        $pdf->MultiCell(130,$ccH,'Total','LTRB','R','','',7,$cY);
        $cX+=$c5w;
        $pdf->MultiCell(56,$ccH,number_format($l['leAmountDr']+$l['leAmountCr'],2),'LTRB','R','','',137,$cY);
        $cY+=$ccH;
        
        $total=$l['leAmountDr']+$l['leAmountCr'];
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(60,5,'Amount in words :',0,'L',false,1,7,110);
        $pdf->SetFont('', '', 9);
        //$pdf->MultiCell(157,5,'','T','L','','',37,116);
        $pdf->MultiCell(60,5,$general->convert_number_to_words($total),0,'L',false,1,37,110);
        
        $pdf->SetFont('', 'B', 9);
        $pdf->MultiCell(35,5,'','T','L','','',7,140);
        $pdf->MultiCell(35,5,'','T','L','','',80,140);
        $pdf->MultiCell(35,5,'','T','L','','',150,140);
        $pdf->MultiCell(35,5,'Accountant',0,'L',false,1,15,140);
        $pdf->MultiCell(35,5,'Approved by',0,'L',false,1,88,140);
        $pdf->MultiCell(35,5,'Received by',0,'L',false,1,158,140);
        
        //$cY+=$cH;
        /*if($cY>$pdf->purPageMaxY-20){
        $pdf->purchaseInvoiceFooter($cY,$pageTotal);
        $pdf->SetPrintHeader(false);
        //$pdf->SetPrintFooter(false);   
        $pdf->AddPage('P','A4');
        $pdf->purchaseInvoiceHeader(10);
        $cY=90;
        $cY=$pdf->purchaseInvoiceTableHeader($cY);
        $pdf->SetLineStyle(array('dash'=>0));
        }
        $cY=$pdf->purchaseInvoiceLastRow($cY);*/
        $pdf->purchaseInvoiceLastImages();

        /*$pdf->Output('print_invoice/'.$veCode.'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/'.$veCode.'.pdf'); */
        $pdf->Output('print_invoice/'.$veCode.'.pdf', 'I');
    }
    else{echo 'Invalid voucher.';}
?>
