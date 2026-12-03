<?php
$id=(int)get_option('page_on_front'); $c=get_post($id)->post_content;
$new=preg_replace('#<ul class=\\\\"bs-hero-points\\\\">.*?</ul>#s','',$c,-1,$n);
if($n===1 && json_decode('"'.str_replace('"','\\"',"x").'"')!==null){ wp_update_post(array('ID'=>$id,'post_content'=>wp_slash($new))); echo "removed\n"; } else echo "matches: $n\n";
