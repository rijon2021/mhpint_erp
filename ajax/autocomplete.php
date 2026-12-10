<?php
    header('Content-Type: application/json');
    $autoString=$_POST['autocomplete'];
    $jsArray=array();
    if(!empty($autoString)){
        $autoFields=explode('--*--',$autoString);
        foreach($autoFields as $af){
            $af=sanitize($af);
            if(!empty($af)){
                $hc=$db->get_rowData($general->table(75),'hcSlug',$af);
                if(!empty($hc)){
                    $ihs=$db->selectAll($general->table(76),'where hcID='.$hc['hcID'].' and uID='.UID);
                    if(!empty($ihs)){
                        foreach($ihs as $ih){
                            $jsArray[$af][]=$ih['ihTxt'];
                        }
                    }
                }
            }
        }
    }
    echo json_encode($jsArray);
?>
