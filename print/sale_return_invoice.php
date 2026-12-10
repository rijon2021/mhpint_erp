<?php
    $invoiceNumber = $_GET['sale_return_invoice'];
    $sr = $db->get_rowData($general->table(34),'invoiceNumber',$invoiceNumber);
    if(empty($sr)){$error='Invalid sell invoice' ;}
    if(!isset($error)){
        $s=$db->get_rowData($general->table(30),'sID',$sr['sID']);
        $sID=$s['sID'];
        $c = $erp->customerInfoByID($s['cID']);
        $b = $erp->branchInfoByID($s['bID']);
        $cInfo = $db->get_rowData($general->table(2),'id',1);
        $products = $db->selectAll($general->table(106),'where sID='.$sID);
        $general->arrayContentShow($products);
        $general->arrayIndexChange($products,'pID');
        $rProducts=$db->selectAll($general->table(35),'where srID='.$sr['srID']);
        $b              =$erp->branchInfoByID($s['bID']);
        $general->arrayIndexChange($rProducts,'pID');
        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pageMaxY=245;
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setBranchVar($b);
        $pdf->setSaleVar($s);
        $pdf->setBranchVar($b);
        $pdf->setsReturnVar($sr);
        $u=$erp->userInfoByID($s['createdBy']);
        $pdf->setUserVar($u);
        $pdf->setCustomerVar($c);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Sale Invoice PDF');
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
        $cY=$pdf->saleReturnInvoiceHeader(50);
        $pdf->MultiCell(0,0,'<b>Sales Return Invoice</b>',0,'J',false,1,152,20,true,0,true);
        $w=12;
        $x=20;
        $c1w=$pdf->c1w;$c2w=$pdf->c2w;$c3w=$pdf->c3w;$c4w=$pdf->c4w;$c5w=$pdf->c5w;$c6w=$pdf->c6w;
        $cY+=17.4;
        $cY=$pdf->saleInvoiceTableHeader($cY);

        $cH=10;
        $i=1;
        $currntPageHeight=ceil($pdf->getPageHeight()-$pdf->GetY())-50;
            $pageTotal=0;
            $invTotal=0;
        for($abc=1;$abc<=1;$abc++){
            foreach($rProducts as $rp){
                
                $p=$products[$rp['pID']];
                $pAm=$p['unitPrice']*$rp['quantity'];
                $pageTotal+=$pAm;
                $invTotal+=$pAm;
                
                $pd=$db->get_rowData($general->table(101),'pID',$p['pID']);
                $general->arrayContentShow($pd);
                $currentY=$pdf->GetY();
                $ccH=ceil($pdf->getStringHeight($c3w,$p['pName']."\n".$pd['pDescription']))+10;
                $cX=7;
                if($ccH<$cH)$ccH=$cH;
                $nextY=$ccH+$cY;
                if($nextY>$pdf->salePageMaxY){
                    $pdf->saleReturnInvoiceFooter($cY,$pageTotal);
                    $pdf->SetPrintHeader(false);
                    $pdf->SetPrintFooter(false);   
                    $pdf->AddPage('P','A4');
                    $pdf->saleInvoiceHeader(10);
                    $cY=90;
                    $pageTotal=0;
                    $cY=$pdf->saleInvoiceTableHeader($cY);
                }
                $pdf->setCellPaddings(2,2,0,0);
                $pdf->MultiCell($c1w,$ccH,$i,'L','C','','',$cX,$cY);
                $cX+=$c1w;
                $pdf->MultiCell($c2w,$ccH,$p['pPartNo'],'L','C','','',$cX,$cY);
                $cX+=$c2w;
                $pdf->MultiCell($c3w,$ccH,$p['pName']."\n".$pd['pDescription'],'L','L','','',$cX,$cY);
                $cX+=$c3w;
                $pdf->setCellPaddings(0,2,2,0);
                $pdf->MultiCell($c4w,$ccH,$rp['quantity'].'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
                $cX+=$c4w;
                $pdf->MultiCell($c5w,$ccH,number_format($p['unitPrice'],2),'L','R','','',$cX,$cY);
                $cX+=$c5w;
                $pdf->MultiCell($c6w,$ccH,number_format($pAm,2),'LR','R','','',$cX,$cY);
                $cY+=$ccH;
                $i++;
            }
        }
        $cY-=$cH;
        if($cY+39>$pdf->salePageMaxY){
            $pdf->saleReturnInvoiceFooter($cY,$pageTotal);
            $pdf->SetPrintHeader(false);
            //        $pdf->SetPrintFooter(false);   
            $pdf->AddPage('P','A4');
            $pdf->saleInvoiceHeader(10);
            $cY=90;
            $cY=$pdf->saleInvoiceTableHeader($cY);
            $pdf->SetLineStyle(array('dash'=>0));
        }
        $cY=$pdf->saleReturnInvoiceLastRow($cY);
        $pdf->saleReturnInvoiceFooter($cY,$pageTotal);

        $pdf->Output('print_invoice/'.$sr['invoiceNumber'].'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/'.$sr['invoiceNumber'].'.pdf');
    }else{echo $error;}
?>