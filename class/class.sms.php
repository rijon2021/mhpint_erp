<?php
    class Sender{
        var $host;
        var $port;
        var $strUserName;
        var $strPassword;
        var $strSender;
        var $strMobile;
        var $strMessage;
        var $strMessageType;
        var $strDlr;

        public function sms_unicode($message){
            $hex1='';
            if(function_exists('iconv')){
                $latin = @iconv('UTF-8', 'ISO-8859-1',$message);
                if(strcmp($latin, $message)){
                    $arr = unpack('H*hex',@iconv('UTF-8', 'UCS-2BE',$message));
                    $hex1 = strtoupper($arr['hex']);
                }
                if($hex1 ==''){
                    $hex2 = '';

                    $hex = '';

                    for($i=0;$i < strlen($message); $i++){
                        $hex = dechex(ord($message[$i]));
                        $len = strlen($hex);
                        $add = 4 - $len;
                        if($len < 4){
                            for($j=0;$j<$add;$j++){
                                $hex="0".$hex;
                            }
                        }
                        $hex2.=$hex;
                    }
                    return $hex2;
                }
                else{
                    return $hex1;
                }
            }
            else{
                print 'iconv Function Not Exists !';
            }
        }
        //Constructor
        public function Sender(){
            $this->host='121.241.242.114';
            $this->port='8080';
            $this->strUserName='sumo-salam';
            $this->strPassword='111111aa';
            $this->strMessageType='2';
            $this->strDlr='1';
        }
        public function Submit($strSender,$message,$mobile){
            if($this->strMessageType=="2" ||
                $this->strMessageType=="6"){
                //Call The Function of String To HEX.
                $message = $this->sms_unicode($message);
                try{
                    
//                    $live_url="http://www.toptensbd.com";
//                  echo  $live_url="http://121.241.242.114:8080/bulksms/bulksms?username=sumo-salam&password=111111aa&type=2&dlr=1&destination=".$mobile."&source=".$strSender."&message=".$message."";
//                  echo '<br>'; 
                  echo   $live_url="http://".$this->host.":".$this->port."/bulksms/bulksms?username=".$this->strUserName."&password=".$this->strPassword."&type=".$this->strMessageType."&dlr=".$this->strDlr."&destination=".$mobile."&source=".$strSender."&message=".$message."";
                    echo '<br>'; 
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $live_url); 
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                    curl_setopt($ch, CURLOPT_TIMEOUT, '3');
                    $content = trim(curl_exec($ch));
                    curl_close($ch);
                     print $content;
                }
                catch(Exception $e){
                    echo 'Message:'.$e->getMessage();
                }
            }
            else
            $message=urlencode($message);
            try{
//                $live_url="http://www.toptensbd.com";
                $live_url="http://".$this->host.".".$this->port."/bulksms/bulksms?username=".$this->strUserName."&password=".$this->strPassword."&type=".$this->strMessageType."&dlr=".$this->strDlr."&destination=".$mobile."&source=".$strSender."&message=".$message."";
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $live_url); 
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
                curl_setopt($ch, CURLOPT_TIMEOUT, '3');
                $content = trim(curl_exec($ch));
                curl_close($ch);
                 print $content;
            }
            catch(Exception $e){
                echo 'Message:'.$e->getMessage();
            }
        }
    }
    //Call the Constructor

    
//    $obj->Submit("A Test SMS Send By Abdus Salam","8801730912895");

?>