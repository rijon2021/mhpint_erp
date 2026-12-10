<?php

    $bootstrapRequire = '<span class="text-error" style="font-size: 18px;"> *</span>';
    class Site{
        public  $name;
        public  $url;
        public function site_root(){
            if($_SERVER['SERVER_NAME'] ==LOCAL_SERVER_NAME){
                $cu ='http://'.LOCAL_SERVER_NAME.'/oitl/mhp_erp';
            }
            elseif($_SERVER['SERVER_NAME']=='www.sales.mhpint.com'||$_SERVER['SERVER_NAME']=='sales.mhpint.com'){
                $cu='https://www.sales.mhpint.com';
                if(!preg_match("/www./i", $_SERVER['SERVER_NAME'])){header('location:'.$cu);}
            }
            else{$cu='http://erp.multilinkbd.com';}
            return $cu;
        }
        function __construct(){
            $this->name         = 'MHP Sales ERP';
            $this->url          = $this->site_root();
        }
        public $tableOrdArray = array(
            1=>array(
                'id'    =>'cmId',
                'title' =>'cmTitle',
                'order' =>'cmOrder'
            ),
            2=>array(
                'id'    =>'pcID',
                'title' =>'pcTitle',
                'order' =>'pcOrder'
            ),
            3=>array(
                'id'    =>'brID',
                'title' =>'brTitle',
                'order' =>'brOrder'
            ),
            4=>array(
                'id'    =>'pID',
                'title' =>'pName',
                'order' =>'pOrder'
            ),
            5=>array(
                'id'    =>'bID',
                'title' =>'bName',
                'order' =>'bOrder'
            )
        );

        public function mail_send($mailto,$subject,$message,$from_mail,$attachmentURL='',$attachmentName='') {
            if($attachmentURL!=''){
                /*$file_size = filesize($filename);
                $handle = fopen($filename, "r");
                $content = fread($handle, $file_size);
                fclose($handle);
                */
                $content = chunk_split(base64_encode(file_get_contents($attachmentURL))); 
                //                $content = chunk_split(base64_encode($content));
            }
            $uid = md5(uniqid(time()));
            $name = basename($attachmentName);
            $header = "From: ".$this->name." <".$from_mail.">\r\n";
            $header .= "Reply-To: ".$from_mail."\r\n";
            //            $header .= 'Cc: do@ubsbd.com.bd,info@ubsbd.com.bd' . "\r\n";
            $header .= "MIME-Version: 1.0\r\n";
            $header .= "Content-Type: multipart/mixed; boundary=\"".$uid."\"\r\n\r\n";
            $header .= "This is a multi-part message in MIME format.\r\n";
            $header .= "--".$uid."\r\n";
            $header .= "Content-type:text/html; charset=iso-8859-1\r\n";
            $header .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
            $header .= "$message\r\n\r\n";
            $header .= "--".$uid."\r\n";
            if($attachmentURL!=''){
                $header .= "Content-Type: application/octet-stream; name=\"".$attachmentName."\"\r\n"; // use different content types here
                $header .= "Content-Transfer-Encoding: base64\r\n";
                $header .= "Content-Disposition: attachment; filename=\"".$attachmentName."\"\r\n\r\n";
                $header .= $content."\r\n\r\n";
            }
            $header .= "--".$uid."--";
            //            $mailto='salam.optimal@gmail.com';
            if(mail($mailto,$subject,"",$header)){return true;}else{return false;}
        }

        public function mail_body($to,$subject, $title, $mainBody,$attachment='',$fileName='',$from =''){
            $body = '
            <html> 
            <head> 
            <title>'.$subject.'</title> 
            <meta content="text/html; charset=utf-8" http-equiv="Content-Type" /> 
            <style>
            .bg {
            background:url('.$this->url.'/images/bg.jpg) repeat-x;
            }
            </style>
            </head> 
            <body marginheight="0" topmargin="0" marginwidth="0" bgcolor="#444444" leftmargin="0"  style="background:url('.$this->url.'/images/bg.jpg) repeat;"> 
            <table cellspacing="0" border="0" height="100%"  cellpadding="0" width="100%">
            <tr> 
            <td valign="top"> 
            <table cellspacing="0" border="0" align="center" cellpadding="0" width="500"> 
            <tr>
            <td valign="top"> 
            <table cellspacing="0" border="0" cellpadding="0" width="100%">
            <tr> 
            <td height="14" valign="top">  </td> 
            </tr>
            <tr>
            <td valign="top">
            <table cellspacing="0" border="0" cellpadding="0" width="100%">
            <tr>
            <td height="18" valign="top" valign="middle" style="font-size:37px; color:#FFFFFF; font-family: Gerogia, serif; font-style: italic; padding-left: 20px; font-weight:bold;">
            <img src="'.$this->url.'/images/logo.png" alt="'.$this->name.'" title="'.$this->name.'" style="display: block; ">
            </td>
            </tr>
            </table>
            </td>
            </tr>
            <tr>
            <td valign="top">
            <table cellspacing="0" border="0" cellpadding="0" width="100%">
            <tr>
            <td height="20" valign="top" bgcolor="#FF0000">&nbsp;</td>
            </tr>
            </table>
            </td>
            </tr>

            <tr>
            <td height="2"></td>
            </tr>
            <tr>
            <td valign="top">
            <table cellspacing="0" border="0" cellpadding="0" width="100%">
            <tr>
            <td valign="top" style="background-color: #FFFFFF; font-family: Gerogia, serif; font-size: 12px; color: #2b2b2b; line-height: 18px; padding-left: 20px; padding-right: 20px;">
            <h2>'.$title.'</h2>
            <p>
            '.$mainBody.'</p>
            </td>
            </tr>
            <tr>
            <td height="15" style="background-color:#FFFFFF;"></td>
            </tr>
            </table>
            </td>
            </tr>
            <tr>
            <td valign="top">
            <table cellspacing="0" border="0" cellpadding="0" width="100%">
            <tr>
            <td height="70" style="background-color:#1F3580; font-family: Arial, Helvetica, sans-serif; font-size: 11px; color:#fff;padding-left: 20px; line-height: 18px;">
            </td>
            </tr>
            <tr> 
            </tr>
            </table>
            </td>
            </tr>    
            </table> 
            </td> 
            </tr> 
            </table> 
            </body> 
            </html>';

            $this->mail_send($to,$subject,$body,($from=='')?'no-reply@ubsbd.com.bd':$from,$attachment,$fileName);
        }

        public function qutation_mail($sqID,$to,$subject,$title,$mainBody,$attachment='',$fileName='',$from=''){

            $u=URL.'/?print=quotation_details&quotation_id='.$sqID.'&lg_tocken='.$_SESSION[LOGIN_SESSION_NAME].'&attach='.$attachment;
            $this->mail_body($to,$subject,$title,$mainBody,$u,$fileName,$from);
        }
        public function dbBackupMail($fileName){
            $to='salam.optimal@gmail.com';
            $from='info@erp.multilinkbd.com';
            $subject='Multilink ERP Database Auto Backup';
            $title=$subject;
            $mainBody='
            Please download and keep secure this file.<br>
            download link<br>
            '.URL.'/crn/'.$fileName;
            $db=new DB();
            $general=new General();
            $ci = $db->get_rowData($general->table(2),'id',COMPANY_INFO_ROW);
            if(!empty($ci['dbBackupEmail'])){$this->mail_body($ci['dbBackupEmail'],$subject,$title,$mainBody,'','',$from);}
            $this->mail_body('salam.optimal@gmail.com',$subject,$title,$mainBody,'','',$from);
            return true;
        }
    }
?>