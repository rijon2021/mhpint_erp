<?php
if(isset($_POST['txtJsonData'])){
        $pJson=urldecode($_POST['txtJsonData']);
        if(intval($pJson)>0){
            $jTbl=$db->get_data($general->table(58),'jdID',intval($pJson),'jdData');
            $jTbl=str_ireplace("\'","'",$jTbl);
            $jTbl=preg_replace('/\s+/', '', $jTbl);
            $jTbl=json_decode($jTbl);
        }else{
            $pJson=str_ireplace("\'","'",$pJson);
            $jTbl=json_decode($pJson);
        }
    }
    else{$jTbl=array();}
    if(!isset($jTbl->thead)){$error=__LINE__; echo 'Invalid request L:'.__LINE__;}
    elseif(!isset($jTbl->tbody)){$error=__LINE__; echo 'Invalid request L:'.__LINE__;}
    //print_r($pJson);
    $cw=0;


    if(!isset($error))
    {
        if($_POST['output_type']=='e'){
            include 'PHPExcel.php';
            $ex = new PHPExcel();
            $ex->getProperties()->setCreator("Abdus Salam");
            $ex->getProperties()->setLastModifiedBy("Abdus Salam");
            $ex->getProperties()->setTitle("Office 2007 XLSX Test Document");
            $ex->getProperties()->setSubject("Office 2007 XLSX Test Document");
            $ex->getProperties()->setDescription("Final Test file");
            $cols=array(0,'a','b','c','d');
            $ex->setActiveSheetIndex(0);
            $headArray=array();
            $i=0;
            $row=1;

            $totalWidth=282;
            foreach($jTbl->thead as $key=>$jt){
                foreach($jt as $dt){
                    foreach($dt as $gt){
                        if(isset($gt->class)){
                            if($gt->class=='amount_td'){
                                $headArray[$i]['align']='R';
                            }else{$headArray[$i]['align']='L';}
                        }
                        else{$headArray[$i]['align']='L';}
                        if(!isset($gt->onlyhtml)){
                            $headArray[$i]['t']=$gt->t;
                        } 
                        if(isset($gt->numeric)){
                            $headArray[$i]['n']=$gt->numeric;
                        }
                        if($gt->pw!='auto'){
                            $headArray[$i]['w']=$gt->pw;
                            $cw+=$gt->pw;
                        }
                        else{
                            $setAutoWidth=$i;
                        }
                        if(isset($gt->optional)||isset($gt->onlyhtml)){
                            $headArray[$i]['optional']='yes';
                        }
                        $i++;
                    }
                }
            }

            if(isset($setAutoWidth)){
                $headArray[$setAutoWidth]['w']=$totalWidth-$cw;
            }
            $cols=array(0,'a','b','c','d','e','f','g','h','i','j','k','l','m','n','o','p','q','r','s','t','u','v','w','x','y','z');
            $i=1;
            $lr='A1';
            foreach($headArray as $ha){
                if(!isset($ha['optional'])){
                    $ex->getActiveSheet()->SetCellValue($cols[$i].$row,$ha['t']);
                    $a=170/$totalWidth;
                    $xwidth=$a*$ha['w'];
                    $ex->getActiveSheet()->getColumnDimension($cols[$i])->setWidth($xwidth);
                    $lr=$cols[$i].$row;
                }
                $i++;
            }
            $row++;
            $col=1;
            $i=0;
            foreach($jTbl->tbody as $key=>$jt){
                foreach($jt as $dt){
                    foreach($dt as $gt){
                        if(!isset($headArray[$i]['optional'])){
                            if($headArray[$i]['align']=='R'){
                                $ctt = str_ireplace(',','',$gt->t);
                            }
                            else{
                                $ctt=$gt->t;
                            }
                            if(isset($headArray[$i]['n'])){
                                $ctt = str_ireplace(',','',$ctt); 
                            }
                            $ex->getActiveSheet()->SetCellValue($cols[$col].$row,$ctt);
                            $lr=$cols[$col].$row;
                        }
                        $i++;
                        $col++;
                    }
                }
                $col=1;
                $i=0;
                $row++;
            }
            if(isset($jTbl->tfoot)){
                foreach($jTbl->tfoot as $key=>$jt){
                    $i=0;
                    foreach($jt as $dt){
                        foreach($dt as $gt){
                            if(!isset($headArray[$i]['optional'])){
                                if($headArray[$i]['align']=='R'){
                                    $ctt = str_ireplace(',','',$gt->t);
                                }
                                else{
                                    $ctt=$gt->t;
                                }
                                if(isset($headArray[$i]['n'])){
                                    $ctt = str_ireplace(',','',$ctt); 
                                }
                                $ex->getActiveSheet()->SetCellValue($cols[$col].$row,$ctt);
                                $lr=$cols[$col].$row;
                            }
                            $i++;
                            $col++;
                        }
                    }
                }
            }
            $ex->getActiveSheet()->getStyle('a1:'.$lr)->applyFromArray(
                array(
                    'borders' => array(
                        'allborders' => array(
                            'style' => PHPExcel_Style_Border::BORDER_THIN
                        )
                    )
                )
            );
            if(isset($jTbl->pdfName)){$pdfName=$jTbl->pdfName;}
            else{$pdfName='Report';}

            $ex->setNameAndHeader($pdfName);
            $objWriter = PHPExcel_IOFactory::createWriter($ex, 'Excel2007');
            $objWriter->save('php://output');
        }
        else{
            //echo '<pre>';
            //print_r($jTbl);exit;
            $cInfo = $db->get_rowData($general->table(2),'id',1);
            require_once('tcpdf/tcpdf.php');
            include_once("multilink_pdf_functions.php");
            $pageMaxY=245;
            $pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
            $u=$erp->userInfoByID(UID);
            $pdf->setUserVar($u);
            if(isset($jTbl->extSig)){$pdf->setExtSigVar();}
            if(isset($jTbl->tmeta)){$pdf->setjMetaVar($jTbl->tmeta);}
            $cusMargin=$pdf->leftMargin;
            if(isset($jTbl->customLeftMargin)){
                $cusMargin=$jTbl->customLeftMargin;
            }
            if(isset($jTbl->pdfType)){$pdfType='cell';}else{$pdfType='html';}
            $pdf->SetCreator(PDF_CREATOR);
            $pdf->SetAuthor('ABDUS SALAM');
            $pdf->SetTitle('Report PDF');
            $pdf->SetSubject('Abdus Salam');
            $pdf->setFontSubsetting(false);
            $pdf->SetKeywords('Abdus salam, optimal');
            $pdf->SetMargins(1,1, PDF_MARGIN_RIGHT);
            $pdf->SetAutoPageBreak(TRUE,1);
            if(isset($jTbl->customFontSize)){
                $fontSize=$jTbl->customFontSize;
            }
            else{
                $fontSize=10;
            }
            $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
            $pageType='L';
            $totalWidth=282;
            if(isset($jTbl->pdfPageType)){
                if($jTbl->pdfPageType=='a4'){
                    $pageType='P';
                    $totalWidth=192;
                    $pdf->setReportPageMaxY(270);
                }
                elseif($jTbl->pdfPageType=='custom'){
                    $pageType='P';
                    $totalWidth=$jTbl->customWidth;
                    $pdf->setReportPageMaxY(270);
                }
            }
            $pdf->AddPage($pageType,'A4');
            $pdf->Ln(10);

            $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
            if(isset($jTbl->tmeta)){$y=$pdf->jsonInvoiceHeader();}
            else{$y=43;}
            $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
            $pdf->SetXY(6,$y);
            $headArray=array();
            $i=0;
            $hHeight=5;

            foreach($jTbl->thead as $key=>$jt){
                foreach($jt as $dt){
                    foreach($dt as $gt){
                        if(isset($gt->class)){
                            if($gt->class=='amount_td'){
                                $headArray[$i]['align']='R';
                            }else{$headArray[$i]['align']='L';}
                        }
                        else{$headArray[$i]['align']='L';}
                        if(!isset($gt->onlyhtml)){
                            $headArray[$i]['t']=$gt->t;
                            $ccH=ceil($pdf->getStringHeight($gt->pw,$gt->t));
                            if($ccH>$hHeight){$hHeight=$ccH;}
                        } 
                        if($gt->pw!='auto'){
                            $headArray[$i]['w']=$gt->pw;
                            $cw+=$gt->pw;
                        }
                        else{
                            $setAutoWidth=$i;
                        }
                        if(isset($gt->optional)||isset($gt->onlyhtml)){
                            $headArray[$i]['optional']='yes';
                        }
                        $i++;
                    }
                }
            }

            if(isset($setAutoWidth)){
                $headArray[$setAutoWidth]['w']=$totalWidth-$cw;
            }
            $cX=$cusMargin;

            foreach($headArray as $ha){
                if(!isset($ha['optional'])){
                    $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
                    $pdf->MultiCell($ha['w'],$hHeight,$ha['t'],1,$ha['align'],'','',$cX,$y);
                    $cX+=$ha['w'];
                }
            }
            $y+=$hHeight;
            $pdf->SetFont(INVOICE_FONT_NAME,'',$fontSize);
            foreach($jTbl->tbody as $key=>$jt){
                $i=0;
                $hHeight=4;
                foreach($jt as $dt){
                    foreach($dt as $gt){
                        if(!isset($headArray[$i]['optional'])){
                            $ccH=ceil($pdf->getStringHeight($headArray[$i]['w'],$gt->t));
                            if($ccH>$hHeight){
                                $hHeight=$ccH;
                            }
                        }
                        $i++;
                    }
                }
                $i=0;
                $cX=$cusMargin;
                foreach($jt as $dt){
                    foreach($dt as $gt){
                        if(!isset($headArray[$i]['optional'])){
                            if(isset($gt->tb)){$pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);}
                            $pdf->MultiCell($headArray[$i]['w'],$hHeight,$gt->t,1,$headArray[$i]['align'],'','',$cX,$y);
                            if(isset($gt->tb)){$pdf->SetFont(INVOICE_FONT_NAME,'',$fontSize);}
                            $cX+=$headArray[$i]['w'];
                        }
                        $i++;
                    }
                }
                if($y>$pdf->reportPageMaxY){
                    $pdf->jsonInvoiceFooter();
                    $pdf->AddPage($pageType,'A4');
                    if(isset($jTbl->tmeta)){$y=$pdf->jsonInvoiceHeader();}
                    else{$y=43;}
                    $cX=$cusMargin;
                    $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
                    foreach($headArray as $ha){
                        if(!isset($ha['optional'])){
                            $pdf->MultiCell($ha['w'],$hHeight,$ha['t'],1,$ha['align'],'','',$cX,$y);
                            $cX+=$ha['w'];
                        }
                    }
                    $pdf->SetFont(INVOICE_FONT_NAME,'',$fontSize);
                    $y+=$hHeight;
                }
                else{
                    $y+=$hHeight;
                }
            }
            $pdf->SetFont(INVOICE_FONT_NAME,'B',$fontSize);
            if(isset($jTbl->tfoot)){
                foreach($jTbl->tfoot as $key=>$jt){
                    $i=0;
                    foreach($jt as $dt){
                        $hHeight=4;
                        foreach($dt as $gt){
                            if(isset($gt->class)){$cl='class="'.$gt->class.'"';}else{$cl='';}
                            $ccH=ceil($pdf->getStringHeight($headArray[$i]['w'],$gt->t));
                            if($ccH>$hHeight){
                                $hHeight=$ccH;
                            }
                            $i++;
                        }
                    }
                    $i=0;
                    $cX=$cusMargin;
                    foreach($jt as $dt){
                        foreach($dt as $gt){
                            if(!isset($headArray[$i]['optional'])){
                                $ccH=ceil($pdf->getStringHeight($headArray[$i]['w'],$gt->t));
                                $pdf->MultiCell($headArray[$i]['w'],5,$gt->t,1,$headArray[$i]['align'],'','',$cX,$y);
                                $cX+=$headArray[$i]['w'];
                            }
                            $i++;
                        }
                    }
                    $y+=5;
                }
            }
            $pdf->jsonInvoiceFooter();
            if(isset($jTbl->pdfName)){$pdfName=$jTbl->pdfName;}
            else{$pdfName='report';}
            if($_SERVER['SERVER_NAME']!=LOCAL_SERVER_NAME){
                $pdf->Output('print_invoice/'.$pdfName.'.pdf', 'F');
                $general->redirect(URL.'/print_invoice/'.$pdfName.'.pdf');
                //                $pdf->Output('print_invoice/'.$pdfName.'.pdf', 'I');
            }
            else{
                //                $pdf->Output('print_invoice/'.$pdfName.'.pdf', 'F');
                //                $general->redirect(URL.'/print_invoice/'.$pdfName.'.pdf');
                $pdf->Output('print_invoice/'.$pdfName.'.pdf', 'I');
            }
        }
    }

?>
