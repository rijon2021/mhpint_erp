<?php
  $supID=intval($_GET['sup_info']);
      $s=$db->get_rowData($general->table(6),'supID',$supID);
      if(!empty($s)){
          echo $s['supCompanyName'].'|--*--|'.$general->content_show($s['supAddress']);
      }
?>
