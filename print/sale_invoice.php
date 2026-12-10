<?php
    $invoiceNumber = $_GET['sale_invoice'];
    $s = $db->get_rowData($general->table(30),'invoiceNumber',$invoiceNumber);
    if(empty($s)){$error='Invalid sale invoice' ;}
    if(!isset($error)){
        $sID=$s['sID'];
        $c = $db->get_rowData($general->table(22),'cID',$s['cID']);
        $b=$erp->branchInfoByID($s['bID']);
        $cInfo = $db->get_rowData($general->table(2),'id',1);

        $products = $db->selectAll($general->table(106),'where sID='.$sID);
        $general->arrayContentShow($products);
        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pageMaxY=245;
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setCompanyVar($cInfo);
        $pdf->setBranchVar($b);
        $pdf->setSaleVar($s);
        if($b['bCashCustomer']==$s['cID']){
            $u=$erp->userInfoByID($s['sRepBy']);
        }
        else{
            $u=$erp->userInfoByID($c['cRepBy']);
        }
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
        $pdf->SetFont(INVOICE_FONT_NAME, '', 9);


        $yPosition=30;
        $fs=10;
        $cY=$pdf->saleInvoiceHeader(30);
        $pgw=$pdf->getPageWidth();
        $pdf->SetFont(INVOICE_FONT_NAME, 'B',15);
        //$txtwidth=$pdf->GetStringWidth('INVOICE');
        //$pdf->MultiCell(0,0,'INVOICE',0,'L',false,10,($pgw-$txtwidth)-100,28);
        $pdf->SetFont(INVOICE_FONT_NAME, 'B', 10);
        $pdf->MultiCell(195,2,$pdf->sale['invoiceNumber'],0,'R',false,0,0,28);
        $w=12;
        $x=20;
        $c1w=$pdf->c1w;$c2w=$pdf->c2w;$c3w=$pdf->c3w;$c4w=$pdf->c4w;$c5w=$pdf->c5w;$c6w=$pdf->c6w;
        
        $cY=$pdf->saleInvoiceTableHeader($cY);

        $cH=5;
        $i=1;
        $currntPageHeight=ceil($pdf->getPageHeight()-$pdf->GetY())-50;
        $pageTotal=0;
        $totalQnty=0;
        $sd=$db->selectAll($general->table(55),'where sID='.$sID);
        foreach($products as $p){
            $pd=$db->get_rowData($general->table(101),'pID',$p['pID']);
            $general->arrayContentShow($pd);
            $currentY=$pdf->GetY();
            $ccH=ceil($pdf->getStringHeight($c3w,$p['pName']."\n".$pd['pDescription']));
            $cX=$pdf->leftMargin;

            $serials=array();
            if($s['sPrintSerial']==1){
                if(!empty($sd)){
                    foreach($sd as $d){
                        $dID=$d['dID'];
                        $dProducts= $db->selectAll($general->table(100),' where dID='.$dID.' and pID='.$p['pID']);
                        if(!empty($dProducts)){
                            $sr= $db->selectAll($general->table(57),'where dID='.$dID.' and pID='.$p['pID']);
                            if(!empty($sr)){
                                foreach($sr as $srr){
                                    $serials[]=$srr['srlNo'];
                                }
                            }
                        }
                    }
                }
            }
            if(!empty($serials)){
                $ccH+=(count($serials)*4)+3;
            }
            if($ccH<$cH)$ccH=$cH;
            $nextY=$ccH+$cY;
            if($nextY>$pdf->salePageMaxY){
                $pdf->saleInvoiceFooter($cY,$pageTotal);
                $pdf->SetPrintHeader(true);
                $pdf->SetPrintFooter(true);   
                $pdf->AddPage('P','A4');
                $newPage=1;
                $cY=$pdf->saleInvoiceHeader(50);
                $pageTotal=0;
                $cY=$pdf->saleInvoiceTableHeader($cY);
            }
            $pdf->setCellPaddings(2,2,0,0);
            $pdf->MultiCell($pdf->c1w,$ccH,$i,'1','C','','',$cX,$cY);
            $cX+=$pdf->c1w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['brTitle'],'1','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->MultiCell($pdf->c7w,$ccH,$p['pName']."\n".$pd['pDescription'],'1','L','','',$cX,$cY);
            $ccY=$cY+$pdf->getStringHeight($pdf->c7w,$p['pName']."\n".$pd['pDescription']);
            if(!empty($serials)){
                $ccY=$cY+$pdf->getStringHeight($pdf->c7w,$p['pName']."\n".$pd['pDescription']);
                $pdf->MultiCell($pdf->c7w,$ccH,'Serial:',1,'L','','',$cX,$ccY);
                $ccY+=3;
                $ccr=1;
                foreach($serials as $sr){
                    $pdf->MultiCell($pdf->c7w,$ccH,$ccr.' : '.$sr,0,'L','','',$cX,$ccY);
                    $ccr++;
                    $ccY+=3;
                }
            }
            $cX+=$pdf->c7w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['prdCode'],'1','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['pPartNo'],'1','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->setCellPaddings(0,2,2,0);
            $pdf->MultiCell($pdf->c5w,$ccH,$p['unitPrice'],'1','C','','',$cX,$cY);
            $cX+=$pdf->c5w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['quantity'],'1','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['amount'],'1','R','','',$cX,$cY);
            $cY+=$ccH;
           // $cX=$this->leftMargin;
            $i++;
            $pageTotal+=$p['amount'];
            $totalQnty+=$p['quantity'];

        }
        if(isset($newPage))$cY-=$cH;
       /* if($cY+20>$pdf->salePageMaxY){
            $pdf->saleInvoiceFooter($cY,$pageTotal);
            $pdf->SetPrintHeader(true);
            $pdf->AddPage('P','A4');
            $cY=$pdf->saleInvoiceHeader(50);
            //$cY=90;                        
            $cY=$pdf->saleInvoiceTableHeader($cY);
            $pdf->SetLineStyle(array('dash'=>0));
        }*/

        $serials=array();
        $pdf->saleInvoiceFooter($cY,array($pageTotal,$totalQnty));

        //$pdf->Output('print_invoice/'.$s['invoiceNumber'].'.pdf', 'I');
        $pdf->Output('print_invoice/'.$s['invoiceNumber'].'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/'.$s['invoiceNumber'].'.pdf');
    }
    else{echo $error;}
?>