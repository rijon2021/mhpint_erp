<?php
    $transfer_details= $_GET['transfer_details'];
    $t = $db->get_rowData($general->table(42),'voucherID',$transfer_details);
    if(empty($t)){$error='Invalid Transfer Voucher' ;}
    if(!isset($error)){
        $ptrID=$t['ptrID'];
        $products = $db->selectAll($general->table(43),'where ptrID='.$ptrID);
        //        $general->arrayContentShow($products);
        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pageMaxY=245;
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $t['f']=$erp->branchInfoByID($t['ptrFbID']);
        $t['t']=$erp->branchInfoByID($t['ptrTbID']);
        $pdf->setBranchVar($t['f']);
        $pdf->setTransferVar($t);
        $u=$erp->userInfoByID($t['createdBy']);
        $pdf->setUserVar($u);
        //$pdf->setCustomerVar($c);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Transfer Invoice PDF');
        $pdf->SetSubject('Multilink');
        $pdf->SetKeywords('Mulitlink, optimal');
        $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE,1); 
        $pdf->AddPage('P','A4');
        $pdf->Ln(10);
        $pdf->setWidthVar(array(5=>56));
        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetFont('', 'B',10);
        $pgw=$pdf->getPageWidth();
        $txtwidth=$pdf->GetStringWidth('TRANSFER NOTE');
        $pdf->MultiCell($txtwidth+4,0,'TRANSFER NOTE',0,'L',false,0,($pgw-$txtwidth)-16,20);
        $pdf->SetFont('', '', 9);


        $yPosition=30;
        $fs=10;
        $cY=$pdf->transferInvoiceHeader(50);
        $w=12;
        $x=20;
        //$cY+=17.4;
        $cY=$pdf->trnsferInvoiceTableHeader($cY);

        $cH=4;
        $i=1;
        $currntPageHeight=ceil($pdf->getPageHeight()-$pdf->GetY())-50;
        $pageTotal=0;
        foreach($products as $p){
            $pd=$db->get_rowData($general->table(101),'pID',$p['pID']);
            $general->arrayContentShow($pd);
            $currentY=$pdf->GetY();
            $ccH=ceil($pdf->getStringHeight($pdf->c3w,$pd['pName']));
            $cX=$pdf->leftMargin;
            if($ccH<$cH)$ccH=$cH;
            $nextY=$ccH+$cY;
            if($nextY>$pdf->salePageMaxY){
                $pdf->transferInvoiceFooter($cY,$pageTotal);
                $pdf->SetPrintHeader(true);
                $pdf->SetPrintFooter(true);  
                $pdf->AddPage('P','A4');
                $pdf->SetFont('', 'B',10);
                $pgw=$pdf->getPageWidth();
                $txtwidth=$pdf->GetStringWidth('TRANSFER NOTE');
                $pdf->MultiCell($txtwidth+4,0,'TRANSFER NOTE',0,'L',false,1,($pgw-$txtwidth)-17,20);
                $pdf->SetFont('', '', 9);
                $cY=$pdf->transferInvoiceHeader(50);
                //$cY=90;
                $pageTotal=0;
                $cY=$pdf->trnsferInvoiceTableHeader($cY);
            }
            $pdf->setCellPaddings(2,2,0,0);
            $pdf->MultiCell($pdf->c1w,$ccH,$i,'L','C','','',$cX,$cY);
            $cX+=$pdf->c1w;
            $pdf->MultiCell($pdf->c2w,$ccH,$pd['pPartNo'],'L','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->MultiCell($pdf->c3w,$ccH,$pd['pName'],'L','L','','',$cX,$cY);
            $cX+=$pdf->c3w;
            $pdf->setCellPaddings(2,2,2,2);
            $pdf->MultiCell($pdf->c4w,$ccH,$p['quantity'].'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
            $cX+=$pdf->c4w;
            $pdf->MultiCell($pdf->c5w,$ccH,$p['remarks'],'LR','L','','',$cX,$cY);
            $cY+=$ccH;
            $i++;
            $pageTotal+=$p['quantity'];
        }
        //        $cY-=$cH;
        if($cY+34>$pdf->salePageMaxY){
            $pdf->transferInvoiceFooter($cY,$pageTotal);
            $pdf->SetPrintHeader(true);
            $pdf->SetPrintFooter(true);  
            //        $pdf->SetPrintFooter(false);   
            $pdf->AddPage('P','A4');
            $pdf->SetFont('', 'B',10);
            $pgw=$pdf->getPageWidth();
            $txtwidth=$pdf->GetStringWidth('TRANSFER NOTE');
            $pdf->MultiCell($txtwidth+4,0,'TRANSFER NOTE',0,'L',false,1,($pgw-$txtwidth)-17,20);
            $pdf->SetFont('', '', 9);
            $cY=$pdf->transferInvoiceHeader(50);
            //            $cY=90;
            $cY=$pdf->trnsferInvoiceTableHeader($cY);
            $pdf->SetLineStyle(array('dash'=>0));
        }
        $pdf->transferInvoiceFooter($cY,$pageTotal);

        $pdf->Output('print_invoice/'.$t['voucherID'].'.pdf', 'I');
        //$pdf->Output('print_invoice/'.$t['voucherID'].'.pdf', 'F');
        //$general->redirect(URL.'/print_invoice/'.$t['voucherID'].'.pdf');
    }
    else{echo $error;}
?>