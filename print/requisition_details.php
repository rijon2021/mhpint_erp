<?php
    $requisitionID= $_GET['requisition_id'];
    $rq = $db->get_rowData($general->table(73),'requisitionID',$requisitionID);
    if(empty($rq)){$error='Invalid requisition.';}
    else{
        $sup=$db->get_rowData($general->table(6),'supID',$rq['supID']);
        $products=$db->selectAll($general->table(112),'where rqID='.$rq['rqID']);
    }
    if(!isset($error)){
        $rqID           = $rq['rqID'];
        $cInfo          = $db->get_rowData($general->table(2),'id',1);
        $sup            = $erp->supplierInfoByID($rq['supID']);
        $uInfo          = $erp->userInfoByID($rq['createdBy']);
        $b              =$erp->branchInfoByID($rq['bID']);

        $general->arrayContentShow($products);
        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setBranchVar($b);
        $pdf->setRQVar($rq);
        $pdf->setSupplierVar($sup);
        $pdf->setUserVar($uInfo);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Product Requesition');
        $pdf->SetSubject('Multilink');
        $pdf->SetKeywords('Mulitlink, optimal');
        $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE,1);
        $pdf->AddPage('P','A4');
        $pdf->Ln(10);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        // Set font
        $pdf->SetFont('', '', 9);


        $yPosition=30;
        $fs=10;
        $cY=$pdf->productRequisitionInvoiceHeader();
        $w=12;
        $x=20;
        $c1w=$pdf->c1w;$c2w=$pdf->c2w;$c3w=$pdf->c3w;$c4w=$pdf->c4w;$c5w=$pdf->c5w;$c6w=$pdf->c6w;
        $cY+=10;
        $cY=$pdf->purchaseInvoiceTableHeader($cY);

        $cH=10;
        $i=1;
        $currntPageHeight=ceil($pdf->getPageHeight()-$pdf->GetY())-50;
        $pageTotal=0;
        foreach($products as $p){
            $pd=$db->get_rowData($general->table(101),'pID',$p['pID']);
            $general->arrayContentShow($pd);
            $currentY=$pdf->GetY();
            $ccH=ceil($pdf->getStringHeight($c3w,$p['pName']."\n".$p['pDescription']))+5;
            $cX=7;
            $nextY=$ccH+$cY;
            if($ccH<$cH)$ccH=$cH;
            if($cY>$pdf->purPageMaxY){
                $pdf->purchaseInvoiceFooter($cY,$pageTotal);
                $pdf->SetPrintHeader(false);
                $pdf->SetPrintFooter(false);   
                $pdf->AddPage('P','A4');
                $pdf->productRequisitionInvoiceHeader(10);
                $cY=90;
                $pageTotal=0;
                $cY=$pdf->purchaseInvoiceTableHeader($cY);
                //$cY+=$ccH;
            }
            $pdf->setCellPaddings(2,2,0,0);
            $pdf->MultiCell($c1w,$ccH,$i,'L','C','','',$cX,$cY);
            $cX+=$c1w;
            $pdf->MultiCell($c2w,$ccH,$p['pPartNo'],'L','C','','',$cX,$cY);
            $cX+=$c2w;
            $pdf->MultiCell($c3w,$ccH,$p['pName']."\n".$p['pDescription'],'L','L','','',$cX,$cY);
            $cX+=$c3w;
            $pdf->setCellPaddings(0,2,2,0);
            $pdf->MultiCell($c4w,$ccH,$p['quantity'].'  '.$p['cuTitle'],'L','R','','',$cX,$cY);
            $cX+=$c4w;
            $pdf->MultiCell($c5w,$ccH,number_format($p['unitPrice'],2),'L','R','','',$cX,$cY);
            $cX+=$c5w;
            $pdf->MultiCell($c6w,$ccH,number_format($p['amount'],2),'LR','R','','',$cX,$cY);
            $cY+=$ccH;
            $i++;
            $pageTotal+=$p['amount'];
        }
        //$cY+=$cH;
        if($cY>$pdf->purPageMaxY-20){
            $pdf->purchaseInvoiceFooter($cY,$pageTotal);
            $pdf->SetPrintHeader(false);
            //$pdf->SetPrintFooter(false);   
            $pdf->AddPage('P','A4');
            $pdf->productRequisitionInvoiceHeader(10);
            $cY=90;
            $cY=$pdf->purchaseInvoiceTableHeader($cY);
            $pdf->SetLineStyle(array('dash'=>0));
        }
        $cY=$pdf->productRequisitionInvoiceLastRow($cY);
        $pdf->purchaseInvoiceFooter($cY,$pageTotal);

        $pdf->Output('print_invoice/'.$requisitionID.'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/'.$requisitionID.'.pdf');
    }
    else{echo $error;}
?>