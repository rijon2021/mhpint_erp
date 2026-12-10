<?php
    class MYPDF extends TCPDF {
        public $pur=array(),$sale=array(),$delivery=array(),$customer=array(),$user=array(),$supplier=array(),$transfer=array();
        public $sReturn=array(),$pReturn=array(),$branch=array(),$sq=array(),$rq=array(),$jMeta=array(),$company=array();
        public $extSig=false;
        public $c1w=10,$c2w=21,$c3w=75,$c4w=23,$c5w=28,$c6w=28,$c7w=45,$purPageMaxY=235,$reportPageMaxY=185,$salePageMaxY=230,$transferPageMaxY=225,$deliveryPageMaxY=240,$leftMargin=10,$sqMaxY=260;
        public function setPurchaseVar($pur){$this->pur=$pur;}
        public function setWidthVar($widthVar){
            if(isset($widthVar[1])){$this->c1w=$widthVar[1];}
            if(isset($widthVar[2])){$this->c2w=$widthVar[2];}
            if(isset($widthVar[3])){$this->c3w=$widthVar[3];}
            if(isset($widthVar[4])){$this->c4w=$widthVar[4];}
            if(isset($widthVar[5])){$this->c5w=$widthVar[5];}
            if(isset($widthVar[6])){$this->c6w=$widthVar[6];}
            if(isset($widthVar[7])){$this->c7w=$widthVar[7];}
        }
        public function setReportPageMaxY($rPageMaxY){$this->reportPageMaxY=$rPageMaxY;}
        public function setTransferVar($t){$this->transfer=$t;}
        public function setCompanyVar($company){$this->company=$company;}
        public function setSaleVar($sale){$this->sale=$sale;}
        public function setSQVar($sq){$this->sq=$sq;}
        public function setRQVar($rq){$this->rq=$rq;}
        public function setBranchVar($b){$this->branch=$b;}
        public function setpReturnVar($pr){$this->pReturn=$pr;}
        public function setsReturnVar($sr){$this->sReturn=$sr;}
        public function setdeliveryVar($delivery){
            $this->delivery=$delivery;
            if($delivery['dType']==DELIVERY_STATUS_PARTIAL_DRAFT){
                $this->c2w=18;$this->c3w=65;$this->c4w=12;$this->c5w=15;$this->c6w=15;
            }
        }
        public function setCustomerVar($customer){$this->customer=$customer;}
        public function setSupplierVar($supplier){$this->supplier=$supplier;}
        public function setUserVar($user){$this->user=$user;}
        public function setExtSigVar(){$this->extSig=true;}
        public function setjMetaVar($jMeta){$this->jMeta=$jMeta;}
        public function setLeftMargin($leftMargin){$this->leftMargin=$leftMargin;}
        //Page header
        public function Header() {
            $general=new General();
            if(!isset($_GET['pad'])){
                /*-------------company logo start----------*/
                if($_GET['print']!='fromjson'){
                    $cX=10;
                    $this->SetFont(INVOICE_FONT_NAME,'B',15);
                    $this->setCellPaddings(2, 2, 2, 0);
                    if(isset( $_GET['sale_invoice'])){
                        $this->MultiCell(30,10,'INVOICE',1,'C',false,0,85,5);   
                    }
                }
                if($_SERVER['SERVER_NAME']==LOCAL_SERVER_NAME){$imSrc='images';}
                else{$imSrc=ROOT_PATH.'/images';}
                $this->Image($imSrc.'/logo.jpg',0,1,60,12,'JPEG', 'http://mhpint.com','L');
                $img=$imSrc.'/plogo1.jpg';
                $aW=7;
                $aH=7;
                if(file_exists($img)){
                    $this->Image($img,164,8.5,30,7,'JPEG');
                }
                $img=$imSrc.'/plogo2.jpg';
                if(file_exists($img)){
                    $this->Image($imSrc.'/plogo2.jpg',150,8.5,8,8,'JPEG');
                }
                $img=$imSrc.'/plogo3.jpg';
                if(file_exists($img)){
                    list($imgW, $imgH) = getimagesize($img);
                    $imgS=$general->imageRation($imgW,$imgH,$aW,$aH);
                    $this->Image($imSrc.'/plogo3.jpg',120.5,8.5,0,0,'JPEG');
                }

                /*------company logo end--------------*/

                if($_GET['print']!='fromjson'){
                    $this->CreateTextBox('M.H.P International',0,12.1,0,0,15,'B','L');
                    $cH=7;
                    $this->MultiCell(186,5,'','T','L','','',11,19); 
                    if(!empty($this->branch)){
                        $hf=8;
                        $cy=19;
                        if(!empty($this->branch['bAddress'])){$this->CreateTextBox($this->branch['bAddress'],7,$cy,0,0,$hf,'','L');}
                        if(!empty($this->branch['bAddress2'])){$cy+=0;$this->CreateTextBox($this->branch['bAddress2'],85,$cy,0,0,$hf);}
                        if(!empty($this->branch['bMobileNo'])){$cy+=0;$this->CreateTextBox($this->branch['bMobileNo'],135,$cy,0,0,$hf);}
                        if(!empty($this->branch['bEmail'])){$cy+=4;$this->CreateTextBox($this->branch['bEmail'],0,$cy,0,0,$hf,'','C');}
                        if(!empty($this->company)){
                            $cy+=4;$this->CreateTextBox($this->company['WebSite'],0,$cy,0,0,$hf);
                        }
                    }
                }elseif($_GET['print']='fromjson'){
                    $this->CreateTextBox('M.H.P International',0,12.1,0,0,15,'B','L');
                    $cH=7;
                    $this->MultiCell(186,5,'','T','L','','',11,19); 
                    if(!empty($this->branch)){
                        $hf=8;
                        $cy=19;
                        if(!empty($this->branch['bAddress'])){$this->CreateTextBox($this->branch['bAddress'],7,$cy,0,0,$hf,'','L');}
                        if(!empty($this->branch['bAddress2'])){$cy+=0;$this->CreateTextBox($this->branch['bAddress2'],85,$cy,0,0,$hf);}
                        if(!empty($this->branch['bMobileNo'])){$cy+=0;$this->CreateTextBox($this->branch['bMobileNo'],135,$cy,0,0,$hf);}
                        if(!empty($this->branch['bEmail'])){$cy+=4;$this->CreateTextBox($this->branch['bEmail'],0,$cy,0,0,$hf,'','C');}
                        if(!empty($this->company)){
                            $cy+=4;$this->CreateTextBox($this->company['WebSite'],0,$cy,0,0,$hf);
                        }
                    }
                }
                else{
                    if($_GET['print']!='fromjson'){
                        $x=$this->getPageWidth()-88;
                        $cy=8;
                        $this->CreateTextBox('M.H.P International.',$x,$cy,0,0,10.5,'B');
                        $hf=8;
                        $cy+=5;$this->CreateTextBox('Corporate Head Office :',$x,$cy,0,0,$hf+1);
                        $cy+=4;$this->CreateTextBox('UTC(Level 12), 8 Panthapath , Dhaka-1215, Bangladesh.',$x,$cy,0,0,$hf);
                        $cy+=4;$this->CreateTextBox('Tel: 9144359-60,9120873,8151606, Fax:8151607',$x,$cy,0,0,$hf);
                        $cy+=4;$this->CreateTextBox('E-mail: ml@multilinkbd.com, info@ml-online.com',$x,$cy,0,0,$hf);
                    }
                }
            }
        }
        // Page footer
        /*public function Footer() {
        if(!isset($_GET['pad'])){
        $c=$this->GetY();
        // margini del footer
        $this->SetY($this->purPageMaxY);
        // Set font
        $this->SetFont('helvetica', 'I', 8);
        // Page number
        $this->Cell(0, 0, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'R', 0, '', 0, false, 'T', 'B');
        $st=280;
        $fs=7;
        $this->Line(5,$st,203,$st,array('dash'=>1));
        $this->CreateTextBox('For Multilink International Co. Ltd.',-213,$st,80,10,8);
        }
        }*/
        public function CreateTextBox($textval, $x=0, $y, $width = 0, $height = 10, $fontsize = 8, $fontstyle = '', $align = 'L') {
            $this->SetXY($x+$this->leftMargin,$y); // 7 = margin left 
            $this->SetFont(INVOICE_FONT_NAME, $fontstyle, $fontsize);
            $this->Cell($width, $height, $textval, 0, false, $align);
        }
        public function CreateTextBoxForMultilink($txt,$y,$fontSize=10,$fontStyle='',$x=0){
            if($fontSize=='')$fontSize=10;
            $this->CreateTextBox($txt,$x,$y,80,10,$fontSize,$fontStyle);
        }
        public function jsonInvoiceFooter(){
            //            $startX=$this->getPageHeight();
            $printUser='Print By '.$this->user['uFullName'];
            $ccW=ceil($this->GetStringWidth($printUser))+5;
            //            $cY=$this->reportPageMaxY+10;
            if($this->extSig==true){
                $cY=$this->getPageHeight()-20;
                $this->setCellPaddings(0,.5,0,0);
                $ccH=4;
                $this->MultiCell(30,$ccH+2,' Director Signeture','T','C','','',$this->leftMargin+5,$cY);
                $this->MultiCell(40,$ccH+2,' Accountant Signeture','T','C','','',$this->getPageWidth()-50,$cY);
            }
            $cY=$this->getPageHeight()-8;
            $startX=($this->getPageWidth()-($ccW+5));
            $this->MultiCell($ccW,4,$printUser, 0,'R', false, 1, $startX,$cY);
            $startX=($this->getPageWidth()/2)-10;
            $pageInfo='Page '.$this->getAliasNumPage().' / '.$this->getAliasNbPages();
            $this->MultiCell(0,0,$pageInfo, 0,'L', false, 1, $startX,$cY);
            $this->MultiCell(0,5,'Developed by <a href="http://www.webaxisit.com/">Web Axis IT</a>',0,'J', false, 1, 6,$cY,true,0,true);
        }
        public function jsonInvoiceHeader($stY=20){
            $x1=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',10);
            $this->MultiCell(80,3,$this->jMeta[0]->title,0,'L','','',$x1,$stY);
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $stY+=6;
            if(isset($this->jMeta[1]->info)){
                if(isset($this->jMeta[1]->tf)){
                    $this->SetFont(INVOICE_FONT_NAME,'',$this->jMeta[1]->tf);
                    foreach($this->jMeta[1]->info as $jv){
                        $this->MultiCell(40,3,$jv->t,0,'L','','',$x1,$stY);
                        $this->MultiCell(3,3,':',0,'L','','',($x1+40),$stY);
                        $this->MultiCell(55,3,$jv->v,0,'L','','',($x1+45),$stY);
                        $stY+=5;
                    }
                }
                else{
                    foreach($this->jMeta[1]->info as $jv){
                        $this->MultiCell(40,3,$jv->t,0,'L','','',$x1,$stY);
                        $this->MultiCell(3,3,':',0,'L','','',($x1+40),$stY);
                        $this->MultiCell(55,3,$jv->v,0,'L','','',($x1+45),$stY);
                        $stY+=3;
                }}
            }
            $stY+3;
            if($stY<40){$stY=40;}else{$stY+=1;}
            return $stY;
        }
        public function deliveryInvoiceHeader($stY=50){
            //        print_r($this->sale);exit();
            $erp=new ERP();
            $c=$erp->customerInfoByID($this->sale['cID']);
            $fs=10;
            $this->CreateTextBoxForMultilink('Delivery to',$stY,8,'B');
            $this->CreateTextBox($this->customer['cCompanyName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $stY+=8;
            if($this->sale['sChAddr']==0){
                $caTxt=str_ireplace('\r\n',"\n",$this->customer['cAddress']);
            }
            else{
                $caTxt=str_ireplace('\r\n',"\n",$this->sale['sCusAddress']);
            }
            $cHh=(strlen($caTxt)<50)?4:7;
            $this->MultiCell(87,$cHh,$caTxt,0,'L',false,1,$this->leftMargin,$stY);
            $stY+=$cHh;
            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=98;
            $x2=$x1+33;
            $x3=$x2+33;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Delivery Date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Issue Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Delivery Note No',1,'C','','',$x2,$y1);
            $this->MultiCell($bw,$bh,'Invoice ID',1,'C','','',$x2,$y2);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            $this->MultiCell($bw,$bh,'Customer Order No.',1,'C','','',$x3,$y2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->delivery['dEntryTime']),0,'C',0,0,$x1,$y1+4);//Delivery Date
            $this->MultiCell($bw,2,date('d-M-y',$this->delivery['dEntryTime']),0,'C',0,0,$x1,$y2+4);//Issue Date
            $this->MultiCell($bw,2,$this->delivery['dInvoiceId'],0,'C',0,0,$x2,$y1+4);//Delivery Note No
            $this->MultiCell($bw,2,$this->sale['invoiceNumber'],0,'C',0,0,$x2,$y2+4);//Invoice ID
            $this->MultiCell(50,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3+1,$y1+4);
            $this->MultiCell($bw,2,$this->sale['refID'],0,'C',0,0,$x3,$y2+4);//Customer Order No.
            $y=$y1+27.12;
            $this->MultiCell(185,25.5,'',1,'L','','',$this->leftMargin,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',$this->leftMargin,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',$this->leftMargin,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',$this->leftMargin,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',$this->leftMargin,$y);
            $y-=16;
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=5;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=3.5;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=5;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;
            $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;
            $stx=$this->leftMargin;
            $this->MultiCell(37.5,10,'Customer No.',1,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(37.5,10,'Attention',1,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(35,10,'Delivery Type',1,'C','','',$stx,$y);
            $stx+=35;
            $this->MultiCell(37.5,10,'Carrier Name.',1,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(37.5,10,'Delivered By',1,'C','','',$stx,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $this->MultiCell(37.5,4,$this->customer['lCode'],$border,'C','','',7,$y);
            $this->MultiCell(37.5,4,'-',$border,'C','','',44.5,$y);
            $this->MultiCell(37.5,4,$erp->deliveryNameByID($this->delivery['dType']),$border,'C','','',82,$y);
            $this->MultiCell(36.5,4,'',$border,'C','','',119.5,$y);
            $this->MultiCell(34,4,$this->delivery['dDeliveryBy'],$border,'C','','',156,$y);
            $y-=3;
            //$pdf->MultiCell(0,0,'Comments.',0,'C','','',0,120);
            $y+=11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',$this->leftMargin,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->delivery['dComents'],0,'L',false,1,26,$y);
            return $y;
        }
        public function deliveryInvoiceTableHeader($cY){
            $cH=10;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);
            $this->MultiCell($this->c1w,$cH,'SL',1,'C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$this->c1w;
            $this->MultiCell($this->c2w,$cH,'Pack size',1,'C','','',$cX,$cY);
            $cX+=$this->c2w;
            if($this->delivery['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$this->delivery['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
                $this->MultiCell($this->c3w,$cH,'Description',1,'C','','',$cX,$cY);
                $cX+=$this->c3w;
                $this->MultiCell($this->c4w,$cH,'Delivery Order',1,'C','','',$cX,$cY);
                $cX+=$this->c4w;
                $this->MultiCell($this->c5w,$cH,'Total Delivered',1,'C','','',$cX,$cY);
                $cX+=$this->c5w;
                $this->MultiCell($this->c6w,$cH,'Partial Delivery',1,'C','','',$cX,$cY);
                $cX+=$this->c6w;
            }
            else{
                $this->MultiCell($this->c3w,$cH,'Description',1,'C','','',$cX,$cY);
                $cX+=$this->c3w;
                $this->MultiCell($this->c4w,$cH,'Quantity',1,'C','','',$cX,$cY);
                $cX+=$this->c4w;
            }
            $this->MultiCell($this->c7w,$cH,'Serial',1,'C','','',$cX,$cY);
            $cY+=$cH;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            return $cY;
        }
        public function deliveryInvoiceFooter($cY,$pageTotal=0){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;$c7w=$this->c7w;
            //page end row start
            $this->SetLineStyle(array('dash'=>0));
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);


            $cH=ceil($this->deliveryPageMaxY-$cY);
            if($cH>0){
                $this->MultiCell($c1w,$cH,'','LR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c2w;
                if($this->delivery['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$this->delivery['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
                    $this->MultiCell($c3w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c3w;
                    $this->MultiCell($c4w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c4w;
                    $this->MultiCell($c5w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c5w;
                    $this->MultiCell($c6w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c6w;
                }
                else{
                    $this->MultiCell($c3w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c3w;
                    $this->MultiCell($c4w,$cH,'','R','C','','',$cX,$cY);
                    $cX+=$c4w;
                }
                $this->MultiCell($this->c7w,$cH,'','R','C','','',$cX,$cY);
                $cY+=$cH;
            }
            $cH=7;
            $cX=$this->leftMargin;

            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell(($c1w+$c2w+$c3w),$cH,'PLEASE REFERENCE DELIVERY NO : '.$this->sale['invoiceNumber'] ,'LRTB','C','','',$cX,$cY);
            $cX+=$c1w+$c2w+$c3w;
            $this->setCellPaddings(0,2,2,0);
            $this->MultiCell($c4w,$cH,$pageTotal['o'].'  PCS','RTB','R','','',$cX,$cY);
            if($this->delivery['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$this->delivery['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,$pageTotal['t'].'  PCS','RTB','R','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,$pageTotal['d'].'  PCS','RTB','R','','',$cX,$cY);
                $cX+=$c6w;
            }else{
                $cX+=$c4w;
            }
            $this->MultiCell($this->c7w,$cH,'','TRB','C','','',$cX,$cY);
            $cY+=$cH;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'CUSTOMER/ORIGINAL','RTB','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
            if($this->delivery['dType']==DELIVERY_STATUS_PARTIAL_DRAFT||$this->delivery['dType']==DELIVERY_STATUS_PARTIAL_COMPLETE){
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c6w;
            }else{
                $cX+=$this->c4w;
            }
            $this->MultiCell($this->c7w,$cH,'','BR','C','','',$cX,$cY);
            //page end row end
            $cX=$this->leftMargin;$cY+=8;

            $ccH=floor($this->getStringHeight(169,'# '.$this->sale['sWarranty']))-2;
            if($ccH<4)$ccH=4;
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $cX+=13;
            $this->setCellPaddings(0,0,0,0);
            $this->MultiCell(15,$ccH,'Warranty : ',0,'L','','',$this->leftMargin,$cY);

            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell(182,4,'#'.$this->company['Warranty'],0,'L','','',22,$cY);
            $cY+=$ccH;;$this->MultiCell(182,4,$this->company['Warranty2'],0,'L','','',$this->leftMargin,$cY);
            $cY+=15;
            $this->SetFont(INVOICE_FONT_NAME,'B',10);
            $this->MultiCell(65,$ccH,'Ready for Delivery','T','L','','',$this->leftMargin,$cY);
            //            $this->MultiCell(40,$ccH,'Customer Signature','T','L','','',150,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $cY+=5;
            $this->MultiCell(40,$ccH,'Store in Charge',0,'L','','',$this->leftMargin,$cY);
            //            $this->MultiCell(40,$ccH,'(Received product in good condition)',0,'L','','',150,$cY);
            $cY-=20;
            $this->SetFont(INVOICE_FONT_NAME,'B',10);
            $this->setCellPaddings(0,.5,0,0);
            $this->MultiCell(55,$ccH+2,' Product Received By:',1,'L','','',140,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $cY+=$ccH+2;$this->MultiCell(55,$ccH+2,' Name:',1,'L','','',140,$cY);
            $cY+=$ccH+2;$this->MultiCell(55,($ccH*2)+2,'',1,'','','',140,$cY);
            $cY+=$ccH+1;$this->MultiCell(0,0,'Customer Signature',0,'L','','',152,$cY);
            $this->pageFooter();
            //            $this->purchaseInvoiceLastImages();
            $cY+=10;
            //            $this->purchaseInvoiceLastImages();
            //            $cY+=10;

        }
        public function productRequisitionInvoiceHeader($stY=50){
            $erp=new ERP();
            $fs=10;
            $this->CreateTextBoxForMultilink('TO',$stY,8,'B');
            $this->CreateTextBox($this->supplier['supCompanyName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $this->CreateTextBox($this->supplier['supAddress'],0,$stY+=4.08,80,10,$fs-2);
            $this->MultiCell(0,0,'<b>Product Requisition</b>',0,'J',false,1,161,20,true,0,true);
            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=93;
            $x2=125.5;
            $x3=158;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Requisition Date',1,'C','','',$x1,$y1);
            //            $this->MultiCell($bw,$bh,'Expire Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Requisition ID',1,'C','','',$x2,$y1);
            //            $this->MultiCell($bw,$bh,'Order Number',1,'C','','',$x2,$y2);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            //            $this->MultiCell($bw,$bh,'Supplier Order No.',1,'C','','',$x3,$y2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->rq['requisitionDate']),0,'C',0,0,$x1,$y1+4);//Qutation Date
            //            $this->MultiCell($bw,2,'',0,'C',0,0,$x1,$y2+4);//Expire Date
            $this->MultiCell($bw,2,$this->rq['requisitionID'],0,'C',0,0,$x2,$y1+4);//Qutation ID
            //            $this->MultiCell($bw,2,'-',0,'C',0,0,$x2,$y2+4);//Order Number

            $this->MultiCell($bw,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3+7,$y1+4);

            //        $pdf->MultiCell($bw,2,'Page 1 of 1',0,'C',0,0,$x3,$y1+4);
            //            $this->MultiCell($bw,2,$this->pur['supInvNo'],0,'C',0,0,$x3,$y2+4);//Supplier Order No
            $y=$y1+27.12;
            $this->MultiCell(183,25.5,'',1,'L','','',7,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',10,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',10,$y);
            $y-=14.5;
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=3;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=4.9;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=4;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;//94.6
            $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;//101.6
            $this->MultiCell(37.5,10,'Supplier No.',1,'C','','',7,$y);
            $this->MultiCell(37.5,10,'Attention',1,'C','','',44.5,$y);
            $this->MultiCell(37.5,10,'Requisition Date.',1,'C','','',82,$y);
            $this->MultiCell(70.5,10,'Payments Terms.',1,'C','','',119.5,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $this->MultiCell(37.5,4,$this->supplier['lCode'],$border,'C','','',7,$y);
            $this->MultiCell(37.5,4,$this->supplier['supContactName'],$border,'C','','',44.5,$y);
            $this->MultiCell(37.5,4,date('d-M-y',$this->rq['requisitionDate']),$border,'C','','',82,$y);
            //            $this->MultiCell(70.5,4,$this->pur['payTerms'],$border,'C','','',119.5,$y);
            $y-=3;
            //$pdf->MultiCell(0,0,'Comments.',0,'C','','',0,120);
            $y+=11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',7,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->rq['remarks'],0,'L',false,1,26,$y);
            return $y;
        }
        public function sQuotationInvoiceHeader($stY=50){
            $erp=new ERP();
            $fs=10;
            $this->CreateTextBoxForMultilink('TO',$stY,8,'B');
            $this->CreateTextBox(
                $this->customer['cCompanyName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $stY+=8;
            //            $this->CreateTextBox($this->customer['cAddress'],0,$stY+=4.08,80,10,$fs-2);
            $caTxt=str_ireplace('\r\n',"\n",$this->customer['cAddress']);
            $cHh=(strlen($caTxt)<50)?4:7;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(87,$cHh,$caTxt,0,'L',false,1,$this->leftMargin,$stY);
            $bw=31;$bh=9;
            $stY+=$cHh;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=98;
            $x2=$x1+33;
            $x3=$x2+33;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Qutation Date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Expire Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Qutation ID',1,'C','','',$x2,$y1);

            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);

            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->sq['deliveryDate']),0,'C',0,0,$x1,$y1+4);//Qutation Date
            $this->MultiCell($bw,2,date('d-M-y',$this->sq['expDate']),0,'C',0,0,$x1,$y2+4);//Expire Date
            $this->MultiCell($bw,2,$this->sq['quotationID'],0,'C',0,0,$x2,$y1+4);//Qutation ID

            $this->MultiCell($bw,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3+7,$y1+4);

            $y=$y1+27.12;
            $this->MultiCell(183,25.5,'',1,'L','','',$this->leftMargin,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',$this->leftMargin,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',10,$y);
            $y-=14.5;
            //            $this->SetFont('tahoma','',8);
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=5;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=3.5;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=5;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;//94.6
            $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;//101.6
            $cHh=$this->getStringHeight(37.5,$this->sq['payTerms']);
            if($cHh>7){$cHh=13;}else{$cHh=10;}
            $stx=$this->leftMargin;
            $this->MultiCell(37.5,$cHh,'Customer No.',1,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(70,$cHh,'Attention',1,'C','','',$stx,$y);
            $stx+=70;
            $this->MultiCell(37.5,$cHh,'Delivery Date.',1,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(37.5,$cHh,'Payments Terms.',1,'C','','',$stx,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $stx=$this->leftMargin;
            $this->MultiCell(37.5,4,$this->customer['lCode'],$border,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(70,4,$this->customer['cContactPerson'],$border,'C','','',$stx,$y);
            $stx+=70;
            $this->MultiCell(37.5,4,date('d-M-y',$this->sq['deliveryDate']),$border,'C','','',$stx,$y);
            $stx+=37.5;
            $this->MultiCell(37.5,10,$this->sq['payTerms'],0,'C','','',$stx,$y);
            $y-=3;
            $y+=$cHh+1;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',$this->leftMargin,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->sq['remarks'],0,'L',false,1,29,$y);
            $y+=10;
            return $y;
        }
        public function productRequisitionInvoiceLastRow($cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            //            $cY+=10;
            $this->Line(7,$cY,$totalWidth+7,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=4;
            $cX=7;
            $this->MultiCell($c1w,$cH,'','LR','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'Invoice Total','R','L','','',$cX,$cY);

            //            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            //            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','R','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0,0,0,0);
            $cY+=2;
            //            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,number_format($this->sq['total'],2),0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->MultiCell($c5w,$sH,'Discount: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,number_format($this->sq['discount'],2),0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->MultiCell($c5w,$sH,'Special Discount: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,'0.00',0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->SetLineStyle(array('dash'=>2));
            //            $this->MultiCell($c5w,$sH,'VAT: ','B','R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,'0.00','B','R','','',$scx2,$cY);
            //            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->rq['netAmount'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        public function sQuotationInvoiceLastRow($cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            //            $cY+=10;
            //            $this->Line(7,$cY,$totalWidth+7,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=11;
            $cX=$this->leftMargin;
            $this->MultiCell($c1w,$cH,'','LR','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'','R','L','','',$cX,$cY);
            //            $this->MultiCell($c3w,$cH,'Invoice Total','R','L','','',$cX,$cY);

            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','R','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->setCellPaddings(0,0,0,0);
            //            $cY+=2;
            //            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,number_format($this->sq['total'],2),0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->MultiCell($c5w,$sH,'Discount: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,number_format($this->sq['discount'],2),0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->MultiCell($c5w,$sH,'Special Discount: ',0,'R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,'0.00',0,'R','','',$scx2,$cY);
            //            $cY+=$sH;
            //            $this->SetLineStyle(array('dash'=>2));
            //            $this->MultiCell($c5w,$sH,'VAT: ','B','R','','',$scx,$cY);
            //            $this->MultiCell($scw,$sH,'0.00','B','R','','',$scx2,$cY);
            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->sq['netAmount'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        
        public function pageFooter(){
            $cY=$this->getPageHeight()-11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell(100,0,'Software Developed By: WebAxisIT.com | Contact: 01722289239',0,'','','',$this->leftMargin,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->MultiCell(170,5,'Print Date: '.date('d-M-Y, h:i:s A',TIME).'___ Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0,'L', false, 1, 120,$cY);
            $cY+=10;
            
        }
        
        public function purchaseInvoiceLastRow($cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            //            $cY+=10;
            $this->Line($this->leftMargin,$cY,$totalWidth+9,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=18;
            $cX=$this->leftMargin;
            $this->MultiCell($c1w,$cH,'','LR','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c3w,$cH,'Invoice Total','R','L','','',$cX,$cY);

            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c4w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','R','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0,0,0,0);
            $cY+=2;
            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->pur['grandTotal'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->SetLineStyle(array('dash'=>2));
            $this->MultiCell($c5w,$sH,'Discount: ','B','R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->pur['discount'],2),'B','R','','',$scx2,$cY);
            //$cY+=$sH;
            //$this->MultiCell($c5w,$sH,'Special Discount: ','B','R','','',$scx,$cY);
            //$this->MultiCell($scw,$sH,'0.00','B','R','','',$scx2,$cY);
            //$cY+=$sH;
            //$this->MultiCell($c5w,$sH,'VAT: ','B','R','','',$scx,$cY);
            //$this->MultiCell($scw,$sH,'0.00','B','R','','',$scx2,$cY);
            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->pur['payableAmount'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        public function purchaseInvoiceTableHeader($cY){
            $cH=10;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);
            $this->MultiCell($this->c1w,$cH,'SL',1,'C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$this->c1w;
            $this->MultiCell($this->c3w,$cH,'Product Name',1,'C','','',$cX,$cY);
            $cX+=$this->c3w;
            $this->MultiCell($this->c2w,$cH,'Pack Size',1,'C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c4w,$cH,'Quantity',1,'C','','',$cX,$cY);
            $cX+=$this->c4w;
            $this->MultiCell($this->c5w,$cH,'Unit Price',1,'C','','',$cX,$cY);
            $cX+=$this->c5w;
            $this->MultiCell($this->c6w,$cH,'Amount',1,'C','','',$cX,$cY);
            //$cX+=$this->c6w;
            $cY+=$cH;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            return $cY;
        }
        public function purchaseInvoiceFooter($cY,$pageTotal=0){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //page end row start
            $this->SetLineStyle(array('dash'=>0));
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);


            $cH=ceil($this->getPageHeight()-$this->GetY())-65;
            if($cH>0){
                $this->MultiCell($c1w,$cH,'','LR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c3w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c4w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,'','R','C','','',$cX,$cY);

                $cY+=$cH;
            }
            $cH=7;
            $cX=$this->leftMargin;

            $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($c3w,$cH,'SUPPLIER/ORIGINAL','RTB','C','','',$cX,$cY);
            //$this->MultiCell($c3w,$cH,'PLEASE REFERENCE INVOICE NO : '.$this->pur['invoiceNumber'],'RTB','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c2w;
            //$this->MultiCell($c4w,$cH,'Quantity','RTB','C','','',$cX,$cY);
            $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c4w;
            $this->MultiCell($c5w,$cH,'Page Total','RTB','C','','',$cX,$cY);
            //$this->MultiCell($c5w,$cH,'AND PAY TAKA','RTB','C','','',$cX,$cY);
            $cX+=$c5w;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0, 3, 3, 0);
            //$this->MultiCell($c6w,$cH,$this->pur['payableAmount'],'RTB','R','','',$cX,$cY);
            $this->MultiCell($c6w,$cH,number_format($pageTotal,2),'RTB','R','','',$cX,$cY);
            $cY+=$cH;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->MultiCell($c3w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c4w;
            $this->MultiCell($c5w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c5w;
            $this->MultiCell($c6w,$cH,'','RTB','C','','',$cX,$cY);
            //page end row end
            $this->purchaseInvoiceLastImages();
            $cY+=10;

        }
        public function purchaseInvoiceLastImages(){
            $cY=$this->purPageMaxY+48;
            /*$cX=7;
            $cW=18;
            for($i=1;$i<=9;$i++){
            $this->Image('images/logo/'.$i.'.jpg',$cX,$cY,$cW,0, 'jpg', '','L',false,300,'',false,false,1);
            $cX+=$cW+3;
            }
            $cY+=13;*/
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell(60,0,'For MHP Sales ERP.',0,'','','',7,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            /*$this->MultiCell(40,0,'Develope by <a href="http://www.optimalbd.com/">Optimal IT LTD</a>',0,'J', false, 1, 153,$cY,true,0,true);
            $this->MultiCell(43,5,'Developed by <a href="http://www.optimalbd.com/">Optimal IT LTD</a>',0,'J', false, 1, 152,$cY,true,0,true);
            $cY+=5;*/
            $this->MultiCell(50,5,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0,'L', false, 1, 179,$cY);
        }
        public function purchaseReturnInvoiceHeader($stY=50){
            $erp=new ERP();
            $fs=10;
            $this->CreateTextBoxForMultilink('Return to',$stY,8,'B');
            $this->CreateTextBox($this->supplier['supCompanyName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $this->CreateTextBox($this->supplier['supAddress'],0,$stY+=4.08,80,10,$fs-2);

            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=93;
            $x2=125.5;
            $x3=158;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Invoice Date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Return Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Return ID',1,'C','','',$x2,$y1);
            $this->MultiCell($bw,$bh,'Purchase Invoice Ref',1,'C','','',$x2,$y2);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            $this->MultiCell($bw,$bh,'Supplier Order No.',1,'C','','',$x3,$y2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->pur['orderDate']),0,'C',0,0,$x1,$y1+4);//Invoice Date
            $this->MultiCell($bw,2,date('d-M-y',$this->pReturn['createdOn']),0,'C',0,0,$x1,$y2+4);//Return Date
            $this->MultiCell($bw,2,$this->pReturn['invoiceNumber'],0,'C',0,0,$x2,$y1+4);//Return ID
            $this->MultiCell($bw,2,$this->pur['invoiceNumber'],0,'C',0,0,$x2,$y2+4);//Purchase Invoice Ref

            $this->MultiCell(40,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3+4,$y1+4);

            //        $pdf->MultiCell($bw,2,'Page 1 of 1',0,'C',0,0,$x3,$y1+4);
            $this->MultiCell($bw,2,$this->pur['supInvNo'],0,'C',0,0,$x3,$y2+4);//Supplier Order No
            $y=$y1+27.12;
            $this->MultiCell(183,25.5,'',1,'L','','',7,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',10,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',10,$y);
            $y-=14.5;
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=3;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=4.9;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=4;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;//94.6
            $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;//101.6
            $this->MultiCell(37.5,10,'Supplier No.',1,'C','','',7,$y);
            $this->MultiCell(37.5,10,'Attention',1,'C','','',44.5,$y);
            $this->MultiCell(37.5,10,'Received Date.',1,'C','','',82,$y);
            $this->MultiCell(70.5,10,'Payments Terms.',1,'C','','',119.5,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $this->MultiCell(37.5,4,$this->supplier['lCode'],$border,'C','','',7,$y);
            $this->MultiCell(37.5,4,$this->supplier['supContactName'],$border,'C','','',44.5,$y);
            $this->MultiCell(37.5,4,date('d-M-y',$this->pur['orderDate']),$border,'C','','',82,$y);
            $this->MultiCell(70.5,4,$this->pur['payTerms'],$border,'C','','',119.5,$y);
            $y-=3;
            //$pdf->MultiCell(0,0,'Comments.',0,'C','','',0,120);
            $y+=11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',7,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->pur['remarks'],0,'L',false,1,26,$y);
            return $y;
        }
        public function purchaseInvoiceHeader($stY=50){
            $erp=new ERP();
            $fs=10;
            $this->CreateTextBoxForMultilink('INVOICE from',$stY,8,'B');
            $this->CreateTextBox($this->supplier['supCompanyName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $this->CreateTextBox($this->supplier['supAddress'],0,$stY+=4.08,80,10,$fs-2);
            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=93;
            $x2=125.5;
            $x3=158;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Invoice Date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Order Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Invoice ID',1,'C','','',$x2,$y1);
            $this->MultiCell($bw,$bh,'Order Number',1,'C','','',$x2,$y2);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            $this->MultiCell($bw,$bh,'Supplier Order No.',1,'C','','',$x3,$y2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->pur['orderDate']),0,'C',0,0,$x1,$y1+4);//Invoice Date
            $this->MultiCell($bw,2,date('d-M-y',$this->pur['orderDate']),0,'C',0,0,$x1,$y2+4);//Order Date
            $this->MultiCell($bw,2,$this->pur['invoiceNumber'],0,'C',0,0,$x2,$y1+4);//Invoice ID
            $this->MultiCell($bw,2,'-',0,'C',0,0,$x2,$y2+4);//Order Number

            $this->MultiCell(60,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3-4,$y1+4);

            //        $pdf->MultiCell($bw,2,'Page 1 of 1',0,'C',0,0,$x3,$y1+4);
            $this->MultiCell($bw,2,$this->pur['supInvNo'],0,'C',0,0,$x3,$y2+4);//Supplier Order No
            $y=$y1+27.12;
            $this->MultiCell(183,25.5,'',1,'L','','',7,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',10,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',10,$y);
            $y-=14.5;
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=3;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=4.9;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=4;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;//94.6
            // $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;//101.6
            $this->MultiCell(37.5,10,'Supplier No.',1,'C','','',7,$y);
            $this->MultiCell(37.5,10,'Attention',1,'C','','',44.5,$y);
            $this->MultiCell(37.5,10,'Received Date.',1,'C','','',82,$y);
            $this->MultiCell(70.5,10,'Payments Terms.',1,'C','','',119.5,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $this->MultiCell(37.5,4,$this->supplier['lCode'],$border,'C','','',7,$y);
            $this->MultiCell(37.5,4,$this->supplier['supContactName'],$border,'C','','',44.5,$y);
            $this->MultiCell(37.5,4,date('d-M-y',$this->pur['orderDate']),$border,'C','','',82,$y);
            $this->MultiCell(70.5,4,$this->pur['payTerms'],$border,'C','','',119.5,$y);
            $y-=3;
            //$pdf->MultiCell(0,0,'Comments.',0,'C','','',0,120);
            $y+=11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',7,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->pur['remarks'],0,'L',false,1,26,$y);
            return $y;
        }
        public function purchaseReturnInvoiceLastRow($invTotal,$cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            //            $cY+=10;
            $this->Line(7,$cY,$totalWidth+7,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=18;
            $cX=7;
            $this->MultiCell($c1w,$cH,'','LR','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'Invoice Total','R','L','','',$cX,$cY);

            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','R','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','R','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0,0,0,0);
            $cY+=2;
            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($invTotal,2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->SetLineStyle(array('dash'=>2));
            $this->MultiCell($c5w,$sH,'Discount: ','B','R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->pReturn['prDiscount'],2),'B','R','','',$scx2,$cY);
            /*$cY+=$sH;
            $this->MultiCell($c5w,$sH,'Special Discount: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,'0.00',0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->MultiCell($c5w,$sH,'VAT: ','B','R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,'0.00','B','R','','',$scx2,$cY);*/
            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($invTotal-$this->pReturn['prDiscount'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        public function saleReturnInvoiceHeader($stY=50){
            $erp=new ERP();
            $c=$erp->customerInfoByID($this->sale['cID']);
            $fs=10;
            $this->CreateTextBoxForMultilink('Return To',$stY,8,'B');
            $this->CreateTextBox($this->branch['bInvPrf'],0,$stY+=4.2,80,10,$fs-2,'B');
            //            $this->CreateTextBox($this->customer['cAddress'],0,$stY+=4.08,80,10,$fs-2);

            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=93;
            $x2=125.5;
            $x3=158;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Invoice Date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Return Date',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Return Invoice ID',1,'C','','',$x2,$y1);
            $this->MultiCell($bw,$bh,'Order Number',1,'C','','',$x2,$y2);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            $this->MultiCell($bw,$bh,'Sales Invoice Ref.',1,'C','','',$x3,$y2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->sale['billingDate']),0,'C',0,0,$x1,$y1+4);//Invoice Date
            $this->MultiCell($bw,2,date('d-M-y',$this->sReturn['createdOn']),0,'C',0,0,$x1,$y2+4);//Return Date
            $this->MultiCell($bw,2,$this->sReturn['invoiceNumber'],0,'C',0,0,$x2,$y1+4);//Invoice ID
            $this->MultiCell($bw,2,'',0,'C',0,0,$x2,$y2+4);//Order Number

            $this->MultiCell(50,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3+2,$y1+4);

            //        $pdf->MultiCell($bw,2,'Page 1 of 1',0,'C',0,0,$x3,$y1+4);
            $this->MultiCell($bw,2,$this->sale['invoiceNumber'],0,'C',0,0,$x3,$y2+4);//Sales Invoice Ref.
            $y=$y1+27.12;
            $this->MultiCell(183,25.5,'',1,'L','','',7,$y);
            $border=0;
            $y+=3.4;
            $this->MultiCell(90,3,'PLEASE DIRECT ALL INQURIES TO',$border,'C','','',10,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=6.5;
            $this->MultiCell(85,3,$this->user['uFullName'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uContact'],$border,'C','','',10,$y);
            $y+=4;
            $this->MultiCell(85,3,$this->user['uEmail'],$border,'C','','',10,$y);
            $y-=14.5;
            $this->MultiCell(100,3,'Item sold and received in good condition will not be returned or exchanged.',$border,'L','','',95,$y);
            $y+=3;
            $this->MultiCell(100,3,'Return and claims for loss or damage will not be accepted after days. All',$border,'L','','',95,$y);
            $y+=4.9;
            $this->MultiCell(100,3,'returns must be pre-authorised.',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',6.5);
            $y+=4;
            $this->MultiCell(100,3,'AN INTEREST OF 1% PER MONTH OR PART THEREOF SHALL BE ADDED IF',$border,'L','','',95,$y);
            $y+=3.2;//94.6
            $this->MultiCell(100,3,'PAYMENT IS NOT MADE WITHIN 30 DAYS FROM DATE OF INVOICE',$border,'L','','',95,$y);
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $y+=7;//101.6
            $this->MultiCell(37.5,10,'Customer No.',1,'C','','',7,$y);
            $this->MultiCell(37.5,10,'Attention',1,'C','','',44.5,$y);
            $this->MultiCell(37.5,10,'Delivery Date.',1,'C','','',82,$y);
            $this->MultiCell(70.5,10,'Payments Terms.',1,'C','','',119.5,$y);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $y+=4;
            $this->MultiCell(37.5,4,$c['lCode'],$border,'C','','',7,$y);
            $this->MultiCell(37.5,4,$this->customer['cContactPerson'],$border,'C','','',44.5,$y);
            $this->MultiCell(37.5,4,date('d-M-y',$this->sale['billingDate']),$border,'C','','',82,$y);
            $this->MultiCell(70.5,4,$this->sale['payTerms'],$border,'C','','',119.5,$y);
            $y-=3;
            //$pdf->MultiCell(0,0,'Comments.',0,'C','','',0,120);
            $y+=11;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->MultiCell(0,0,'Comments:',$border,'L','','',7,$y);
            //            $this->CreateTextBox('Comments:',0,$y,0,0,$fs-1,'B');
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(164,0,$this->sale['remarks'],0,'L',false,1,26,$y);
            return $y;
        }
        public function saleInvoiceHeader($stY=50){
            $erp=new ERP();
            $c=$erp->customerInfoByID($this->sale['cID']);
            $cc=$erp->customerCatByID($c['ccID']);
            $ct=$erp->customerCtByID($c['ctId']);
            $fs=11;
            $this->CreateTextBoxForMultilink('Invoice Date : '.date('d-M-y',$this->sale['billingDate']),30,9,'B');
            $this->CreateTextBoxForMultilink('Bill To:',$stY+=4.2,8,'B');
            $this->CreateTextBox('Customer ID : '.$c['lCode'],0,$stY+=4.2,80,10,$fs-2);
            $this->CreateTextBox('Customer Name : '.$c['cCompanyName'],0,$stY+=4.2,80,10,$fs-2);
            $this->CreateTextBox('Customer Address : '.$c['cAddress'],0,$stY+=4.2,80,10,$fs-2);
            $this->CreateTextBox('Category : '.$cc['ccTitle'],0,$stY+=4.2,80,10,$fs-2);
            $this->CreateTextBox('Phone Number : '.$c['cPhone'],0,$stY+=4.2,80,10,$fs-2);

            $this->CreateTextBoxForMultilink('Delivery Date :'.date('d-M-y',$this->sale['deliveryDate']),$stY-25,9,'B','120');
            $this->CreateTextBoxForMultilink('Customer Information :',$stY-21,8,'B','120');
            $this->CreateTextBox('District : '.$ct['ctName'],120,$stY-18,80,12,$fs-2);
            $this->CreateTextBox('MPO Code : '.$this->customer['cMpoCode'],120,$stY-15,80,14,$fs-2);
            $this->CreateTextBox('TO Name: '.$this->sale['sCusContPer'],120,$stY-12,80,16,$fs-2);
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $stY+=8;


            if(isset($caTxt)){
                $cHh=(strlen($caTxt)<50)?4:7;
                $this->MultiCell(87,$cHh,$caTxt,0,'L',false,1,$this->leftMargin,$stY);
                $stY+=$cHh;
            }

            //$this->MultiCell(87,0,$this->customer['cPhone'],0,'L',false,1,$this->leftMargin,$stY);
            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=98;
            $x2=$x1+33;
            $x3=$x2+33;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            // $this->setCellPaddings(0, 0, 0, 0);
            $y=$y1+10.12;
            return $y;
        }
        public function saleInvoiceTableHeader($cY){
            $cH=6;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $this->setCellPaddings(2, 2, 2, 0);
            $this->MultiCell($this->c1w,$cH,'SL N',1,'C',false,0,$cX,$cY);
            $cX+=$this->c1w;
            $this->MultiCell($this->c2w,$cH,'Brand',1,'C',false,0,$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c7w,$cH,'Item Name',1,'L','','',$cX,$cY);
            $cX+=$this->c7w;
            $this->MultiCell($this->c2w,$cH,'Batch No',1,'L','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c2w,$cH,'UMO',1,'C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c6w,$cH,'U.P',1,'C','','',$cX,$cY);
            $cX+=$this->c6w;
            $this->MultiCell($this->c2w,$cH,'Quantity',1,'C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c2w,$cH,'Amount',1,'R','','',$cX,$cY);
            $cX+=$this->c2w;
            $cY+=$cH;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            return $cY;
        }
        public function saleReturnInvoiceLastRow($cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            //            $cY+=10;
            $this->Line(7,$cY,$totalWidth+7,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=24;
            $cX=7;
            $this->MultiCell($c1w,$cH,'','L','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','L','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'Invoice Total','L','L','','',$cX,$cY);

            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','L','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','L','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','LR','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->setCellPaddings(0,0,0,0);
            $cY+=2;
            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->sReturn['srTotal'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->MultiCell($c5w,$sH,'Discount: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,$this->sReturn['srDiscount'],0,'R','','',$scx2,$cY);
            $cY+=$sH;
            // $this->MultiCell($c5w,$sH,'Special Discount: ',0,'R','','',$scx,$cY);
            // $this->MultiCell($scw,$sH,'0.00',0,'R','','',$scx2,$cY);
            // $cY+=$sH;
            $this->SetLineStyle(array('dash'=>2));
            $this->MultiCell($c5w,$sH,'VAT & TAX: ','B','R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->sReturn['srVat']+$this->sReturn['srTax'],2),'B','R','','',$scx2,$cY);
            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->sReturn['srReturnAble'],2),0,'R','','',$scx2,$cY);
            $cY+=$sH+1;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        public function saleInvoiceLastRow($cY){
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //Last Row Start
            $totalWidth=$c1w+$c2w+$c3w+$c4w+$c5w+$c6w;
            $this->Line(7,$cY,$totalWidth+7,$cY,array('dash'=>0));
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->setCellPaddings(2,4,0,0);

            $cH=24;
            $cX=$this->leftMargin;
            $this->MultiCell($c1w,$cH,'','L','C','','',$cX,$cY);
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','L','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'Invoice Total','L','L','','',$cX,$cY);

            $this->Line($cX,$cY+$cH,$cX+$c3w,$cY+$cH,array('dash'=>2));
            $this->SetLineStyle(array('dash'=>0));
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','L','R','','',$cX,$cY);
            $cX+=$c4w;
            $scx=$cX;
            $this->MultiCell($c5w,$cH,'','L','R','','',$cX,$cY);
            $cX+=$c5w;
            $scx2=$cX;
            $this->MultiCell($c6w,$cH,'','LR','R','','',$cX,$cY);
            //Last Row sub Start
            $sH=5;
            $scw=$c5w-2;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0,0,0,0);
            $cY+=2;
            $this->MultiCell($c5w,$sH,'Sub Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,$this->sale['total'],0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->MultiCell($c5w,$sH,'Discount: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,$this->sale['discount'],0,'R','','',$scx2,$cY);
            $cY+=$sH;
            $this->SetLineStyle(array('dash'=>2));
            $this->MultiCell($c5w,$sH,'VAT & TAX: ','B','R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,number_format($this->sale['vat']+$this->sale['vat'],2),'B','R','','',$scx2,$cY);
            $cY+=$sH;
            $this->setCellPaddings(0,2,0,0);
            $sH+=1;
            $this->MultiCell($c5w,$sH,'Total: ',0,'R','','',$scx,$cY);
            $this->MultiCell($scw,$sH,$this->sale['netAmount'],0,'R','','',$scx2,$cY);
            $cY+=$sH+1;
            //Last Row sub End
            //Last Row End
            return $cY;


        }
        public function saleReturnInvoiceFooter($cY,$pageTotal=0){
            $cX=7;
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //page end row start
            $this->SetLineStyle(array('dash'=>0));
            $cX=7;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);


            $cH=ceil($this->salePageMaxY-$cY);
            $tCHd=$cH;
            if($cH>0){
                $this->MultiCell($c1w,$cH,'','LR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c3w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c4w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,'','R','C','','',$cX,$cY);

                $cY+=$cH;
            }
            $cH=7;
            $cX=7;

            $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($c3w,$cH,'CUSTOMER/ORIGINAL ','RTB','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c4w;
            $this->MultiCell($c5w,$cH,'Page Total','RTB','C','','',$cX,$cY);
            $cX+=$c5w;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(0, 3, 3, 0);
            $this->MultiCell($c6w,$cH,number_format($pageTotal,2),'RTB','R','','',$cX,$cY);
            $cY+=$cH;
            $cX=7;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c3w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c4w;
            $this->MultiCell($c5w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$c5w;
            $this->MultiCell($c6w,$cH,'','RTB','C','','',$cX,$cY);
            //page end row end
            $cX=7;$cY+=8;

            $ccH=floor($this->getStringHeight(169,'# '.$this->sale['sWarranty']))-2;
            if($ccH<4)$ccH=4;
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $this->setCellPaddings(0,0,0,0);
            $this->MultiCell(15,$ccH,'Warranty : ',0,'L','','',$cX,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            if($this->sale['sWarranty']!=''){
                $cX+=13;
                $this->MultiCell(169,$ccH,'# '.$this->sale['sWarranty'],0,'L','','',$cX,$cY);
            }
            $cY+=$ccH;$this->MultiCell(182,4,'# PC, Printer, Scanner: 1 year warranty. Supply: No # Warranty for Toner & Cartrige must bring box',0,'L','','',7,$cY);
            $cY+=$ccH;$this->MultiCell(182,4,'# Using Compatible/Refill/Non HP Toner & Cartridge warranty is void.',0,'L','','',7,$cY);

            $cY+=15;
            $this->SetFont('','B',10);
            $this->MultiCell(65,$ccH,'For Multilink International Co. Ltd.','T','L','','',7,$cY);
            $this->MultiCell(50,$ccH,'Accounts Department','T','L','','',80,$cY);
            $this->MultiCell(40,$ccH,'Sales Department','T','L','','',150,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $cY+=5;
            $this->MultiCell(50,$ccH,'(Received product in good condition)',0,'L','','',150,$cY);
            $this->purchaseInvoiceLastImages();
            $cY+=10;

        }
        public function saleInvoiceFooter($cY,$pageTotal=0){
            $general=new General();
            $cX=$this->leftMargin;
            $c1w=$this->c1w;$c2w=$this->c2w;$c3w=$this->c3w;$c4w=$this->c4w;$c5w=$this->c5w;$c6w=$this->c6w;
            //page end row start
            $this->SetLineStyle(array('dash'=>0));
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);


            $cH=ceil($this->salePageMaxY-$cY);
            $tCHd=$cH;
            /* if($cH>0){
            $this->MultiCell($c1w,$cH,'','LR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$c1w;
            $this->MultiCell($c3w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c3w;
            $this->MultiCell($c2w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c2w;
            $this->MultiCell($c4w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c4w;
            $this->MultiCell($c5w,$cH,'','R','C','','',$cX,$cY);
            $cX+=$c5w;
            $this->MultiCell($c6w,$cH,'','R','C','','',$cX,$cY);

            $cY+=$cH;
            }*/
            $cH=7;
            $cX=$this->leftMargin;
            if(!is_array($pageTotal)){
                $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->SetFont(INVOICE_FONT_NAME,'',7);
                $this->MultiCell($c3w,$cH,'CUSTOMER/ORIGINAL ','RTB','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'Page Total','RTB','C','','',$cX,$cY);
                $cX+=$c5w;
                $this->SetFont(INVOICE_FONT_NAME,'',7);
                $this->setCellPaddings(0, 3, 3, 0);
                $this->MultiCell($c6w,$cH,number_format($pageTotal,2),'RTB','R','','',$cX,$cY);
                $cY+=$cH;
                $cX=$this->leftMargin;
                $this->SetFont(INVOICE_FONT_NAME,'',7);
                $this->MultiCell($c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c2w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c3w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c4w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'','RTB','C','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,'','RTB','C','','',$cX,$cY);
            }
            else{
                $cX=$this->leftMargin;
                $cH=7;
                $this->setCellPaddings(3, 2, 3,0);
                $this->SetFont(INVOICE_FONT_NAME,'',7);
                $this->MultiCell($c1w,$cH,'','','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c3w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c2w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c4w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->SetFont(INVOICE_FONT_NAME, 'B', 8);
                $this->MultiCell($c5w,$cH,'Total Price      :','','L','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,number_format($this->sale['total'],2),'','R','','',$cX,$cY);
                $cY+=$cH;
                $cX=$this->leftMargin;
                $this->MultiCell($c1w,$cH,'','','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c3w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c2w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c4w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->SetFont(INVOICE_FONT_NAME,'',8);
                $this->MultiCell($c5w,$cH,'Discount('.number_format( $this->sale['discountP'],0).'%)   :','','L','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,number_format($this->sale['discount'],2),'','R','','',$cX,$cY);

                $cY+=$cH;
                $cX=$this->leftMargin;
                $this->MultiCell($c1w,$cH,'','','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$c1w;
                $this->MultiCell($c3w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c3w;
                $this->MultiCell($c2w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c2w;
                $this->MultiCell($c4w,$cH,'','','C','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'Grand After Dis :','','L','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,number_format($this->sale['grandTotal'],2),'','R','','',$cX,$cY);

                $cY+=$cH;
                $cX=$this->leftMargin;
                $oneWidth=$c1w+$c2w+$c3w;
                $this->MultiCell($oneWidth,$cH,'Payment Terms  :  '.$this->sale['payTerms'],'','L',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                // $this->MultiCell($oneWidth,$cH,'Qnty ','','R','','',$cX,$cY);
                $cX+=$oneWidth;
                //$this->MultiCell($c4w,$cH,$pageTotal[1].' Pcs  ','','R','','',$cX,$cY);
                $cX+=$c4w;
                $this->MultiCell($c5w,$cH,'VAT/TAX          :','','L','','',$cX,$cY);
                $cX+=$c5w;
                //                $this->setCellPaddings(0, 3, 3, 0);
                $this->MultiCell($c6w,$cH,number_format($this->sale['vat']+$this->sale['tax'],2),'','R','','',$cX,$cY);
                $cY+=$cH;
                $cX=$this->leftMargin;
                $oneWidth+=$c4w;
                $this->SetFont(INVOICE_FONT_NAME,'B',8);
                // $this->MultiCell($oneWidth,$cH,' CUSTOMER/ORIGINAL','','L',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $this->MultiCell($oneWidth,$cH,'Amount In Word : '.$general->convert_number_to_words($this->sale['netAmount']),'','L',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$oneWidth;
                $this->SetFont(INVOICE_FONT_NAME, 'B', 8);
                $this->MultiCell($c5w,$cH,'Net Total         :','','L','','',$cX,$cY);
                $cX+=$c5w;
                $this->MultiCell($c6w,$cH,number_format($this->sale['netAmount'],2),'','R','','',$cX,$cY);

                $cY+=$cH;
                $this->SetFont(INVOICE_FONT_NAME, '', 8);
                $cX=$this->leftMargin;
                $oneWidth=$c1w+$c2w+$c3w;
                $this->MultiCell($oneWidth,$cH,'Previus Dues      : '.number_format($this->sale['sPrevDue'],2),'','L',false,0,$cX,$cY, true, 0, false, true, 0, 'M');

                $cY+=$cH+10;
                $cX=$this->leftMargin;
                $oneWidth=$c1w+$c2w+$c3w;
                $this->MultiCell($oneWidth,$cH,'Remarks    : '.$this->sale['remarks'],'','L',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cY+=$cH+10;
                $cX=$this->leftMargin;
                $oneWidth=$c1w+$c2w+$c3w;
                if($_SERVER['SERVER_NAME']==LOCAL_SERVER_NAME){$imSrc='images';}
                else{$imSrc=ROOT_PATH.'/images';}
                $this->Image($imSrc.'/pdftext.jpg',$cX,$cY,0,10,'JPEG', '','C');
            }
            //page end row end
            $cX=$this->leftMargin;$cY+=8;

            $ccH=floor($this->getStringHeight(169,'# '.$this->sale['sWarranty']))-2;
            if($ccH<4)
                $cY=260;
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->MultiCell(65,$ccH,'Sales Representative Sign','T','C','','',$this->leftMargin,$cY);
            $this->MultiCell(50,$ccH,'Authorized By','T','C','','',80,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell(50,$ccH,'(MD. Fariduzzaman)',0,'C','','',80,265);
            $this->MultiCell(50,$ccH,'Proprietor',0,'C','','',80,268);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->MultiCell(45,$ccH,'Customer Signature & Seal','T','L','','',155,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $cY+=5;
            $this->MultiCell(50,$ccH,'(Received product in good condition)',0,'L','','',155,$cY);
            $cY=$this->purPageMaxY-70;
            $ccH=4;
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $this->setCellPaddings(0,0,0,0);
            $cY=$this->purPageMaxY+40;
            $this->MultiCell(15,$ccH,'Warranty: ',0,'L','','',$cX,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell(182,4,'We hereby warranty that the goods described above, as sold by us, do not contravene any provision of Section 18 of the Drugs Act, 1940.',0,'L','','',22,$cY);
            $cY+=$ccH;
            $this->SetFont(INVOICE_FONT_NAME, 'B', 8);
            $this->MultiCell(102,4,'Goods sold are not to be returned',0,'L','','','80',$cY+1);
            $this->pageFooter();
        }

        public function noUseinvoiceLastImages(){
            $cY=$this->purPageMaxY+63;
            $cX=7;
            $cW=17.5;
            for($i=1;$i<=9;$i++){
                $this->Image('images/logo/'.$i.'.jpg',$cX,$cY,$cW,0, 'jpg', '','L',false,300,'',false,false,1);
                $cX+=$cW+3;
            }
            $cY+=13;
            $this->SetFont(INVOICE_FONT_NAME,'B',9);
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell(60,0,'For Multilink International Co. Ltd.',0,'','','',7,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->MultiCell(30,5,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0,'R', false, 1, 174.5,$cY);
        }
        public function trnsferInvoiceTableHeader($cY){
            $cH=10;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);
            $this->MultiCell($this->c1w,$cH,'SL',1,'C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$this->c1w;
            $this->MultiCell($this->c2w,$cH,'Part #','TBR','C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c3w,$cH,'Description','TBR','C','','',$cX,$cY);
            $cX+=$this->c3w;
            $this->MultiCell($this->c4w,$cH,'Quantity','TBR','C','','',$cX,$cY);
            $cX+=$this->c4w;
            $this->MultiCell($this->c5w,$cH,'Remarks','TBR','C','','',$cX,$cY);
            //            $cX+=$this->c6w;
            $cY+=$cH;
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            return $cY;
        }
        public function transferInvoiceHeader($stY=50){
            $erp=new ERP();
            $fs=10;
            $this->CreateTextBoxForMultilink('TRANSFER TO:',$stY,8,'B');
            $this->CreateTextBox($this->transfer['t']['bName'],0,$stY+=4.2,80,10,$fs-2,'B');
            $bw=31;$bh=9;

            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $x1=98;
            $x2=$x1+33;
            $x3=$x2+33;
            $y1=$stY-9.3;
            $y2=$y1+10;
            $yPosition=$stY-20;
            $yPosition+=15;
            $fy=$yPosition;
            $this->setCellPaddings(0, 0, 0, 0);
            $this->MultiCell($bw,$bh,'Transfer date',1,'C','','',$x1,$y1);
            $this->MultiCell($bw,$bh,'Transfer From',1,'C','','',$x1,$y2);
            $this->MultiCell($bw,$bh,'Transfer Note No',1,'C','','',$x2,$y1);
            $this->MultiCell($bw,$bh,'Pages',1,'C','','',$x3,$y1);
            $this->MultiCell(($bw*2)+2,$bh,'',1,'C','','',$x2,$y2,true,0,false,true,0,'M');//Voucher ID
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell($bw,2,date('d-M-y',$this->transfer['createdOn']),0,'C',0,0,$x1,$y1+4);//Transfer date
            $this->MultiCell($bw,2,$this->transfer['f']['bName'],0,'C',0,0,$x1,$y2+4);//Transfer From
            $this->MultiCell($bw,2,$this->transfer['voucherID'],0,'C',0,0,$x2,$y1+4);//Transfer Note No
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->MultiCell(($bw*2)+3,2,'    Voucher ID:        '.$this->transfer['voucherID'],0,'L',0,0,$x2,$y2+3);//Voucher ID
            $this->SetFont(INVOICE_FONT_NAME,'',8);
            $this->MultiCell(60,2,'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(),0,'C',0,0,$x3-7,$y1+4);
            $y=$y1+30;
            return $y;
        }
        public function transferInvoiceFooter($cY,$pageTotal=0){
            $cX=$this->leftMargin;
            //page end row start
            //            $this->SetLineStyle(array('dash'=>0));
            //            $cX=7;
            $this->SetFont(INVOICE_FONT_NAME,'B',8);
            $this->setCellPaddings(0, 3, 0, 0);

            $cH=ceil($this->salePageMaxY-$cY);
            $tCHd=$cH;
            $nWidth=$this->c3w+$this->c5w;
            if($cH>0){
                $this->MultiCell($this->c1w,$cH,'','LR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
                $cX+=$this->c1w;
                $this->MultiCell($this->c2w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$this->c2w;
                $this->MultiCell($this->c3w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$this->c3w;
                $this->MultiCell($this->c4w,$cH,'','R','C','','',$cX,$cY);
                $cX+=$this->c4w;
                $this->MultiCell($this->c5w,$cH,'','R','C','','',$cX,$cY);

                $cY+=$cH;
            }
            $cH=7;
            $cX=$this->leftMargin;

            $this->MultiCell($this->c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$this->c1w;
            $this->MultiCell($this->c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->setCellPaddings(2,2,2,2);
            $this->MultiCell($this->c3w,$cH,'Total Qnty: ','RTB','R','','',$cX,$cY);
            $cX+=$this->c3w;
            $this->MultiCell($this->c4w,$cH,$pageTotal.' PCS','RTB','R','','',$cX,$cY);
            $cX+=$this->c4w;
            $this->MultiCell($this->c5w,$cH,'','RTB','R','','',$cX,$cY);
            $cY+=$cH;
            $cX=$this->leftMargin;
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $this->MultiCell($this->c1w,$cH,'','LTBR','C',false,0,$cX,$cY, true, 0, false, true, 0, 'M');
            $cX+=$this->c1w;
            $this->MultiCell($this->c2w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$this->c2w;
            $this->MultiCell($this->c3w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$this->c3w;
            $this->MultiCell($this->c4w,$cH,'','RTB','C','','',$cX,$cY);
            $cX+=$this->c4w;
            $this->MultiCell($this->c5w,$cH,'','RTB','C','','',$cX,$cY);
            //page end row end
            $cX=$this->leftMargin;$cY+=8;

            $ccH=floor($this->getStringHeight(169,'#'))-2;
            if($ccH<4)$ccH=4;
            $this->SetFont(INVOICE_FONT_NAME,'B',7);
            $this->setCellPaddings(0,0,0,0);
            $this->MultiCell(15,$ccH,'Remarks  : ',0,'L','','',$cX,$cY);
            //            $this->SetFont('','',7);
            $cX+=15;
            $this->MultiCell(169,$ccH,$this->transfer['ptrRemarks'].'',0,'L','','',$cX,$cY);

            $cY+=15;
            $this->SetFont(INVOICE_FONT_NAME,'B',10);
            $this->MultiCell(65,$ccH,'Authorised Signature','T','L','','',$this->leftMargin,$cY);
            $this->MultiCell(50,$ccH,'Received Product By:','T','L','','',80,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $this->MultiCell(40,$ccH,'Inventory Department','0','L','','',$this->leftMargin,$cY+4);
            $this->MultiCell(40,$ccH,'Van Driver/Delivery Person','0','L','','',80,$cY+4);
            $this->SetFont(INVOICE_FONT_NAME,'',7);
            $cY-=10;
            $this->SetFont(INVOICE_FONT_NAME,'B',10);
            $this->setCellPaddings(0,.5,0,0);
            $this->MultiCell(55,$ccH+2,' Product Received By:','TLR','L','','',140,$cY);
            $this->SetFont(INVOICE_FONT_NAME,'',9);
            $cY+=$ccH+2;$this->MultiCell(55,$ccH+2,' Name:','TLR','L','','',140,$cY);
            $cY+=$ccH+2;$this->MultiCell(55,($ccH*2)+2,'',1,'','','',140,$cY);
            $cY+=$ccH+1;$this->MultiCell(0,0,'Authorised Signature',0,'L','','',151,$cY);
            $this->pageFooter();
            //            $cY+=10;

        }
    }

?>
