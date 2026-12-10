<?php
    $dInvoiceId  = $_GET['delivery_details'];
    $d            = $db->get_rowData($general->table(55),'dInvoiceId',$dInvoiceId);
    if(!empty($d)){
        $s          = $db->get_rowData($general->table(30),'sID',$d['sID']);
        $dID        = $d['dID'];
        $c          = $erp->customerInfoByID($s['cID']);
        $cInfo      = $db->get_rowData($general->table(2),'id',1);
        $products   = $db->selectAll($general->table(100),' where dID='.$dID);
        $sProducts  = $db->selectAll($general->table(106),' where sID='.$d['sID'],'pID,quantity');
        $oldDelevery= $db->selectAll($general->table(55),'where dEntryTime<='.$d['dEntryTime'].' and sID='.$d['sID'],'dID');
        $b=$erp->branchInfoByID($s['bID']);
        //        var_dump($d['bID']);exit();
        $general->arrayIndexChange($sProducts,'pID');
        $general->arrayContentShow($products);
        $od=array();foreach($oldDelevery as $o){$od[$o['dID']]=$o['dID'];}

        require_once('tcpdf/tcpdf.php');
        include_once("multilink_pdf_functions.php");
        $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        $pdf->setCompanyVar($cInfo);
        $pdf->setBranchVar($b);
        $pdf->setSaleVar($s);
        $pdf->setCustomerVar($c);
        $u=$erp->userInfoByID($s['sRepBy']);
        $pdf->setUserVar($u);
        $pdf->setdeliveryVar($d);
        $pdf->SetCreator(PDF_CREATOR);
        $pdf->SetAuthor('ABDUS SALAM');
        $pdf->SetTitle('Delivery PDF');
        $pdf->SetSubject('Multilink');
        $pdf->SetKeywords('Mulitlink, optimal');
        $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
        $pdf->SetAutoPageBreak(TRUE,1);
        $pdf->AddPage('P','A4');
        $pdf->Ln(10);

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetFont('', 'B',10);
        $pgw=$pdf->getPageWidth();
        $txtwidth=$pdf->GetStringWidth('DELIVERY NOTE');
        $pdf->MultiCell(0,0,'DELIVERY NOTE',0,'L',false,1,($pgw-$txtwidth)-18,20);
        $pdf->SetFont('', '', 9);


        $yPosition=30;
        $fs=10;
        if($d['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$d['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
            $pdf->setWidthVar(array(6=>20,3=>50,4=>20,5=>20,7=>43));
        }
        else{
            $pdf->setWidthVar(array(3=>80,4=>23,7=>51));
        }
        $cY=$pdf->deliveryInvoiceHeader();
        $w=12;
        $x=20;
        $cY+=10;
        $cY=$pdf->deliveryInvoiceTableHeader($cY);

        $cH=10;
        $i=1;
        $pageTotal=array('o'=>0,'d'=>0,'t'=>0);
        foreach($products as $p){
            $pd=$db->get_rowData($general->table(101),'pID',$p['pID']);
            $serials = $db->selectAll($general->table(57),'where dID='.$dID.' and pID='.$p['pID']);

            $td=$db->selectAll($general->table(56),'where sID='.$d['sID'].' and pID='.$p['pID'].' and dID in('.implode(',',$od).')','sum(ddQty) as ddQty');
            $td=intval($td[0]['ddQty']);

            $sr=array();
            if(!empty($serials)){
                foreach($serials as $se){
                    $txt='';
                    if($se['srlNo']!='')$txt.=$se['srlNo'];
                    //                    if($se['pO']!='')$txt.=$se['pO'];
                    $sr[$se['dsID']]=$txt;
                }
            }
            $pDescTxt=$p['pName']."\n".$pd['pDescription'];
            $general->arrayContentShow($pd);
            $currentY=$pdf->GetY();
            $ccH=ceil($pdf->getStringHeight($pdf->c3w,$p['pName']));
            $ch1=$ccH;
            $ch2=0;
            if($pd['pDescription']!=''){
                $ch2=ceil($pdf->getStringHeight($pdf->c3w,$pd['pDescription']));
            }
            $ccH+=$ch2;
            if(!empty($sr)){
//                $ch3=ceil($pdf->getStringHeight($pdf->c3w,implode(",\n",$sr)));
//                $ccH+=$ch3;

                $count=count($sr);
                if($count>=2){$ccH+=($count*2.3);}

            }
            $cX=$pdf->leftMargin;
            $nextY=$ccH+$cY;
            //            print_r($sProducts[$p['pID']]);
            if($ccH<$cH)$ccH=$cH;
            //if($cY>($pageMaxY/2)){
            if($cY>($pdf->deliveryPageMaxY-10)){
                $pdf->deliveryInvoiceFooter($cY,$pageTotal);
                $pdf->SetPrintHeader(false);
                $pdf->SetPrintFooter(false);   
                $pdf->AddPage('P','A4');
                $pageTotal=array('o'=>0,'d'=>0,'t'=>0);
                $pdf->deliveryInvoiceHeader(10);
                $cY=90;
                $cY=$pdf->deliveryInvoiceTableHeader($cY);
            }
            $pageTotal['d']=$pageTotal['d']+$p['ddQty'];
            $pageTotal['t']=$pageTotal['t']+$td;
            $pageTotal['o']=$pageTotal['o']+$sProducts[$p['pID']]['quantity'];
            $pdf->setCellPaddings(2,2,0,0);
            $pdf->MultiCell($pdf->c1w,$ccH,$i,'L','C','','',$cX,$cY);
            $cX+=$pdf->c1w;
            $pdf->MultiCell($pdf->c2w,$ccH,$p['pPartNo'],'L','C','','',$cX,$cY);
            $cX+=$pdf->c2w;
            $pdf->MultiCell($pdf->c3w,$ccH,$p['pName']."\n".$pd['pDescription'],'L','L','','',$cX,$cY);
            $cX+=$pdf->c3w;
            $pdf->setCellPaddings(2,2,2,2);
            if($d['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$d['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
                $pdf->MultiCell($pdf->c4w,$ccH,$sProducts[$p['pID']]['quantity'].'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
                $cX+=$pdf->c4w;
                $pdf->MultiCell($pdf->c5w,$ccH,$td.'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
                $cX+=$pdf->c5w;
                $pdf->MultiCell($pdf->c6w,$ccH,$p['ddQty'].'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
                $cX+=$pdf->c6w;
            }
            else{
                $pdf->MultiCell($pdf->c4w,$ccH,$p['ddQty'].'  '.$pd['cuTitle'],'L','R','','',$cX,$cY);
                $cX+=$pdf->c4w;
            }
            $pdf->setCellPaddings(2,2,2,2);
                $pdf->MultiCell($pdf->c7w,$ccH,implode(",\n",$sr),'LR','L','','',$cX,$cY);
            $cY+=$ccH;
            $i++;
        }
        /*if($cY>$pdf->salePageMaxY-30){
        $pdf->deliveryInvoiceFooter($cY,$pageTotal);
        $pdf->SetPrintHeader(false);
        $pdf->AddPage('P','A4');
        $pdf->deliveryInvoiceHeader(10);
        $cY=90;
        $cY=$pdf->deliveryInvoiceTableHeader($cY);
        }*/
        $pdf->deliveryInvoiceFooter($cY,$pageTotal);

//                $pdf->Output('print_invoice/'.$dInvoiceId.'.pdf', 'I');
        $pdf->Output('print_invoice/'.$dInvoiceId.'.pdf', 'F');
        $general->redirect(URL.'/print_invoice/'.$dInvoiceId.'.pdf');
    }
    else{echo 'Invalid invoice.';}
?>
