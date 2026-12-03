<?php
$src=file_get_contents('E:/Work/Apps/Bin_Shafi_Perfumes/scripts/build-site.php');
function ic($k,$src){ preg_match("/'$k'\s*=> '(<svg.*?<\/svg>)'/",$src,$m); return $m[1]; }
$ul='<ul class="bs-hero-points"><li>'.ic('cod',$src).'Cash on Delivery</li><li>'.ic('gift',$src).'Free delivery with bank transfer</li><li>'.ic('chat',$src).'Order on WhatsApp</li></ul>';
$esc=substr(json_encode($ul),1,-1);
$id=(int)get_option('page_on_front'); $c=get_post($id)->post_content;
if(strpos($c,'bs-hero-points')!==false){echo "already\n";return;}
$anchor='Try the Discovery Set</a></div>';
if(substr_count($c,$anchor)!==1){echo "anchor count ".substr_count($c,$anchor)."\n";return;}
wp_update_post(array('ID'=>$id,'post_content'=>wp_slash(str_replace($anchor,$anchor.$esc,$c)))); echo "restored\n";
