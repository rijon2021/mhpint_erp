<?php
  $brID=intval($_GET['category_list']);
  $categorys=$db->selectAll($general->table(102),'where brID='.$brID.' and brActive=1 and pcActive=1');
  if(isset($_GET['all'])){ ?><option value="">All Category</option><?php }
  foreach($categorys as $c){ ?><option value="<?=$c['pcID']?>"><?=$c['pcTitle']?></option><?php }
?>
