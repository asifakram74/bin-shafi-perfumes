<?php
$sw = get_option('sidebars_widgets');
$wa = get_option('bs_settings'); 
$digits='923280328481'; $local='0328 0328481';
$logo = get_option('bs_brand_assets')['stack'] ?? '';
$t = get_option('widget_text', array());
$id2 = null; foreach ((array)$sw['sidebar-2'] as $w) { if (0===strpos($w,'text-')) $id2=(int)substr($w,5); }
$t[$id2] = array('title'=>'','text'=>'<img class="bs-footer-logo" src="'.esc_url($logo).'" alt="Bin Shafi Perfumes" width="230" height="200">','filter'=>true);
$next = max(array_merge(array(1), array_filter(array_keys($t),'is_int')))+1;
$t[$next] = array('title'=>'Contact','text'=>'<p>WhatsApp &amp; calls:<br><a href="tel:+'.$digits.'">'.$local.'</a></p>[bs_social]','filter'=>true);
$t['_multiwidget']=1; update_option('widget_text',$t);
$sw['sidebar-6']=array('text-'.$next); update_option('sidebars_widgets',$sw);
$et=get_option('et_divi'); $et['footer_columns']='5'; update_option('et_divi',$et);
echo "done $id2 $next\n";
