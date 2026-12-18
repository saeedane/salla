<?php
define('THEME', getenv('THEME_DIR'));
define('OUT', getenv('OUT_DIR'));
require __DIR__.'/shim.php';
require __DIR__.'/elementor_stub.php';
foreach (glob(__DIR__.'/stubs/*.php') as $f) require $f;
require __DIR__.'/extract.php';
require THEME.'/inc/helper-functions.php';
foreach (['salla_hex_rgba','salla_adjust_brightness','salla_inline_css'] as $f) eval(extract_func(THEME.'/functions.php',$f));
require THEME.'/inc/elementor-widgets.php';

$S = $GLOBALS['STORE'];
/* أعمدة الفوتر (كانت ودجات في لوحة ووردبريس) */
$GLOBALS['FOOTER']=[
 'footer-1'=>'<div class="widget"><h3 class="widget-title">عن المتجر</h3><p>'.$S['name'].' — وجهتك لأحدث صيحات الأزياء بجودة عالية وتصاميم راقية تناسب جميع المناسبات.</p></div>',
 'footer-2'=>'<div class="widget"><h3 class="widget-title">روابط سريعة</h3><ul><li><a href="/">الرئيسية</a></li><li><a href="/shop/">المتجر</a></li><li><a href="/about/">من نحن</a></li><li><a href="/contact/">تواصل معنا</a></li><li><a href="/cart/">السلة</a></li></ul></div>',
 'footer-3'=>'<div class="widget"><h3 class="widget-title">تواصل معنا</h3><p>'.$S['phone'].'</p><p>'.$S['email'].'</p></div>',
];

function head_html($title,$desc,$canon){
  global $S;
  $css = '';
  ob_start(); salla_inline_css(); $css=ob_get_clean();
  $v='?v=static1';
  return '<meta name="description" content="'.esc_attr($desc).'">'."\n".
   '<title>'.esc_html($title).'</title>'."\n".
   '<meta property="og:title" content="'.esc_attr($title).'"><meta property="og:type" content="website"><meta property="og:locale" content="ar_AR">'."\n".
   '<link rel="icon" href="/assets/img/favicon.svg" type="image/svg+xml">'."\n".
   '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>'."\n".
   '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Readex+Pro:wght@400;500;600;700;800&display=swap">'."\n".
   '<link rel="stylesheet" href="/assets/css/theme.min.css'.$v.'">'."\n".
   '<link rel="stylesheet" href="/assets/css/product-card.css'.$v.'">'."\n".
   '<link rel="stylesheet" href="/assets/css/footer-row.css'.$v.'">'."\n".'<link rel="stylesheet" href="/assets/css/static-overrides.css'.$v.'">'."\n".
   '<style>@media (max-width: 767px){body.single-product .salla-single-main .single-thumbs-row .thumb{width:68px!important;height:68px!important;flex:0 0 68px!important}body.single-product .salla-single-main .single-main-img-wrap{width:100%!important;height:auto!important;min-height:0!important;aspect-ratio:3/2!important}body.single-product .salla-single-main .single-swatches{min-width:0;max-width:100%;column-gap:6px;row-gap:6px}body.single-product .salla-single-main .single-swatches .swatch{width:24px;height:24px;flex:0 0 24px}}</style>'."\n".
   $css."\n";
}
function foot_html(){
  global $S;
  $data = ['ajaxUrl'=>'/static-ajax','nonce'=>'static','cartUrl'=>'/cart/','currency'=>$S['currency'],'isRtl'=>'true','lang'=>'ar','langSwitchUrl'=>['ar'=>'#','en'=>'#'],'i18n'=>['addedToCart'=>'تمت الإضافة للسلة','addedToWish'=>'تمت الإضافة للمفضلة','removedFromWish'=>'تمت الإزالة من المفضلة','viewCart'=>'عرض السلة','error'=>'حدث خطأ، يرجى المحاولة مرة أخرى']];
  file_put_contents(OUT.'/assets/js/store-data.js','window.SALLA_STORE='.json_encode(['whatsapp'=>$S['whatsapp'],'currency'=>$S['currency'],'name'=>$S['name'],'colors'=>$GLOBALS['COLORS'],'products'=>$GLOBALS['PRODUCTS']],JSON_UNESCAPED_UNICODE).';');
  return '<script>var sallaData='.json_encode($data,JSON_UNESCAPED_UNICODE).';</script>'."\n".'<script src="/assets/js/store-data.js?v=static1"></script>'."\n".
   '<script src="/assets/js/jquery.min.js"></script>'."\n".
   '<script src="/assets/js/static-store.js?v=static1"></script>'."\n".
   '<script src="/assets/js/main.min.js?v=static1" defer></script>'."\n";
}
function render_page($title,$desc,$path,$body_class,$main_html){
  $GLOBALS['SALLA_PAGE']=['title'=>$title,'body_class'=>$body_class,'desc'=>$desc];
  $GLOBALS['SALLA_HEAD']=head_html($title,$desc,$path);
  $GLOBALS['SALLA_FOOT']=foot_html();
  ob_start(); get_header(); echo $main_html; get_footer(); $h=ob_get_clean();
  /* قص مبدّل اللغة (الموقع بالعربية فقط) */
  $h=preg_replace('#<!-- ════ LANGUAGE SWITCHER ════ -->.*?<!-- /\.lang-switcher -->#s','',$h);
  /* البحث يذهب لصفحة المتجر */
  $h=preg_replace('#(<form role="search" method="get" action=")/(")#','$1/shop/$2',$h);
  $h=preg_replace('#<div class="nav-action-item">\s*<a [^>]*nav-account-btn.*?</a>\s*</div>#s','',$h);
  $h=preg_replace('#<li[^>]*>\s*<a [^>]*>\s*حسابي\s*</a>\s*</li>#su','',$h);
  return $h;
}
function write_page($rel,$html){ $f=OUT.'/'.$rel; @mkdir(dirname($f),0777,true); file_put_contents($f,$html); echo "wrote $rel (".strlen($html)." bytes)\n"; }

/* ── الصفحة الرئيسية: تُبنى من JSON الديمو عبر ودجات القالب نفسها ── */
$widgetMap=['salla_hero_carousel'=>'Salla_Widget_Hero_Carousel','salla_categories'=>'Salla_Widget_Categories','salla_featured_products'=>'Salla_Widget_Featured_Products','salla_exclusive_slider'=>'Salla_Widget_Exclusive_Slider','salla_testimonials'=>'Salla_Widget_Testimonials','salla_service_highlights'=>'Salla_Widget_Service_Highlights','salla_video_section'=>'Salla_Widget_Video_Section','salla_product_tabs'=>'Salla_Widget_Product_Tabs','salla_banner_split'=>'Salla_Widget_Banner_Split','salla_cta_banner'=>'Salla_Widget_CTA_Banner'];
$GLOBALS['_named']=[9001=>'cta',9002=>'banner',9003=>'video'];
function fix_images($settings,$named){
  foreach($settings as $k=>$v){ if(is_array($v)){ if(isset($v['url'])&&preg_match('#^https?://#',$v['url'])&&!str_contains($v['url'],'youtube')&&!str_contains($v['url'],'.svg')){ $v['url']='/assets/img/'.$named.'.jpg'; $v['id']=array_search($named,$GLOBALS['_named'])?:9002; $settings[$k]=$v; } elseif(!isset($v['url'])) $settings[$k]=fix_images($v,$named); } }
  return $settings;
}
$demo=json_decode(file_get_contents(THEME.'/inc/homepage-demo.json'),true);
$home='<main id="site-content" class="salla-main salla-homepage" role="main">';
foreach($demo['content'] as $sec){
  $home.='<section class="elementor-section elementor-top-section elementor-element elementor-element-'.$sec['id'].' elementor-section-full_width"><div class="elementor-container elementor-column-gap-no">';
  foreach($sec['elements'] as $col){
    $home.='<div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-'.$col['id'].'"><div class="elementor-widget-wrap elementor-element-populated">';
    foreach($col['elements'] as $w){
      $cls=$widgetMap[$w['widgetType']]??null; if(!$cls||!class_exists($cls)){echo "skip widget {$w['widgetType']}\n";continue;}
      if($w['widgetType']==='salla_service_highlights'){ $m=['truck','quality','support','delivery']; foreach($m as $i=>$n) $w['settings']['service_icon_'.($i+1)]=['value'=>['url'=>'/assets/img/icon-'.$n.'.svg','id'=>0],'library'=>'svg']; }
      $named=['salla_cta_banner'=>'cta','salla_video_section'=>'video'][$w['widgetType']]??'banner';
      $w['settings']=fix_images($w['settings'],$named);
      if($w['widgetType']==='salla_hero_carousel'){ $w['settings']['slides']=[
        ['image'=>'/assets/img/hero1.jpg','badge'=>'مجموعة جديدة','title'=>'أناقة تليق بكِ في كل مناسبة','text'=>'اكتشفي أحدث تشكيلاتنا المختارة بعناية لتعكس شخصيتكِ المميزة.','button_text'=>'تسوقي الآن','product_url'=>['url'=>'/shop/']],
        ['image'=>'/assets/img/hero2.jpg','badge'=>'عروض حصرية','title'=>'تألقي بأجمل الأزياء العصرية','text'=>'مجموعة فاخرة من أرقى التصاميم التي تجمع بين الأصالة والحداثة.','button_text'=>'اكتشفي العروض','product_url'=>['url'=>'/shop/']],
        ['image'=>'/assets/img/hero3.jpg','badge'=>'جودة عالية','title'=>'إشراقة جمالك تبدأ من هنا','text'=>'أجود الخامات وأحدث التصاميم لتكوني دائماً في قمة الأناقة.','button_text'=>'اكتشفي المزيد','product_url'=>['url'=>'/shop/']]]; }
      $inst=new $cls(['id'=>$w['id'],'settings'=>$w['settings']]);
      $out=$inst->render_to_string();
      $out=salla_apply_live_title_alignment($out,$inst);
      $home.='<div class="elementor-element elementor-element-'.$w['id'].' elementor-widget elementor-widget-'.$w['widgetType'].'"><div class="elementor-widget-container">'.$out.'</div></div>';
    }
    $home.='</div></div>';
  }
  $home.='</div></section>';
}
$home.='</main>';
write_page('index.html',render_page($S['name'].' — الرئيسية','تسوقي أحدث الأزياء والعبايات بجودة عالية.','/','home page-template-elementor',$home));

/* ── صفحات المنتجات: قالب single-product.php نفسه ── */
function render_template($file,$title,$desc,$path,$body_class){
  $GLOBALS['SALLA_PAGE']=['title'=>$title,'body_class'=>$body_class,'desc'=>$desc];
  $GLOBALS['SALLA_HEAD']=head_html($title.' — '.$GLOBALS['STORE']['name'],$desc,$path); $GLOBALS['SALLA_FOOT']=foot_html();
  ob_start(); include $file; $h=ob_get_clean();
  $h=preg_replace('#<!-- ════ LANGUAGE SWITCHER ════ -->.*?<!-- /\.lang-switcher -->#s','',$h);
  $h=preg_replace('#(<form role="search" method="get" action=")/(")#','$1/shop/$2',$h);
  $h=preg_replace('#<div class="nav-action-item">\s*<a [^>]*nav-account-btn.*?</a>\s*</div>#s','',$h);
  $h=preg_replace('#<li[^>]*>\s*<a [^>]*>\s*حسابي\s*</a>\s*</li>#su','',$h);
  return $h;
}
foreach($GLOBALS['PRODUCTS'] as $p){
  $GLOBALS['_cur_id']=$p['id']; $GLOBALS['_loop_pending']=true; $GLOBALS['salla_single_product_rendered']=false;
  $GLOBALS['product']=wc_get_product($p['id']);
  write_page('product/'.$p['slug'].'/index.html', render_template(THEME.'/woocommerce/single-product.php',$p['name'],$p['desc'],'/product/'.$p['slug'].'/',['single-product','woocommerce']));
}

/* ── المتجر ── */
$wp_query=(object)['found_posts'=>count($GLOBALS['PRODUCTS'])];
$GLOBALS['wp_query']=$wp_query;
$GLOBALS['_queue']=array_column($GLOBALS['PRODUCTS'],'id'); $GLOBALS['_loop_pending']=false;
write_page('shop/index.html', render_template(THEME.'/woocommerce/archive-product.php','المتجر','تصفحي جميع منتجاتنا','/shop/',['woocommerce','post-type-archive-product']));

$GLOBALS["_cur_id"]=0;
/* ── السلة وإتمام الطلب: هيكل ثابت يملؤه static-store.js بنفس أصناف القالب ── */
$svgCart='<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>';
$trust='<div class="mw-cart-trust"><div class="mw-trust-item"><span>دفع آمن ومشفر ١٠٠٪</span></div><div class="mw-trust-item"><span>توصيل سريع</span></div><div class="mw-trust-item"><span>ضمان الجودة وإمكانية الإرجاع</span></div></div>';
$cartMain='<main id="site-content" class="salla-wc-main site-main woocommerce-cart" role="main"><div class="container"><div class="mw-cart-wrap" id="cart-root">
 <div class="mw-cart-header"><h1 class="mw-cart-title">'.$svgCart.' سلة التسوق</h1>
 <div class="mw-checkout-steps"><span class="mw-step mw-step--active"><span class="mw-step-num">1</span> سلة التسوق</span><span class="mw-step-sep">←</span><span class="mw-step"><span class="mw-step-num">2</span> تفاصيل الطلب</span><span class="mw-step-sep">←</span><span class="mw-step"><span class="mw-step-num">3</span> تأكيد الطلب</span></div></div>
 <div id="cart-body"></div></div></div></main>';
write_page('cart/index.html',render_page('سلة التسوق — '.$S['name'],'سلة التسوق','/cart/',['woocommerce-cart','woocommerce-page'],$cartMain));

$field=function($id,$label,$ph='',$type='text',$req=true,$cls='form-row-wide'){return '<p class="form-row '.$cls.'"><label for="'.$id.'">'.$label.($req?' <abbr class="required" title="مطلوب">*</abbr>':'').'</label><span class="woocommerce-input-wrapper"><input type="'.$type.'" class="input-text" name="'.$id.'" id="'.$id.'" placeholder="'.$ph.'"'.($req?' required':'').'></span></p>';};
$co='<main id="site-content" class="salla-wc-main site-main woocommerce-checkout-page" role="main"><div class="sco-page" id="checkout-root">
 <header class="sco-header"><div class="sco-header__steps"><a href="/cart/" class="sco-hstep sco-hstep--done"><span class="sco-hstep__num">✓</span><span class="sco-hstep__text">سلة التسوق</span></a><span class="sco-hstep sco-hstep--active"><span class="sco-hstep__num">2</span><span class="sco-hstep__text">تفاصيل الطلب</span></span><span class="sco-hstep sco-hstep--pending"><span class="sco-hstep__num">3</span><span class="sco-hstep__text">تأكيد الطلب</span></span></div></header>
 <form name="checkout" class="checkout woocommerce-checkout sco-layout" id="checkout-form" novalidate>
  <div class="sco-left"><div class="sco-left__inner">
   <div class="sco-card" id="sco-billing"><div class="sco-card__head"><span class="sco-card__step-num">1</span><div><h2 class="sco-card__title">بيانات التوصيل</h2><p class="sco-card__sub">اسمك وعنوانك لإتمام الطلب</p></div></div><div class="sco-card__body"><div class="woocommerce-billing-fields__field-wrapper">'
   .$field('name','الاسم الكامل','الاسم الكامل').$field('phone','رقم الجوال','05xxxxxxxx','tel').$field('city','المدينة','المدينة').$field('address','العنوان','الحي، الشارع، رقم المبنى').'</div></div></div>
   <div class="sco-card" id="sco-notes"><div class="sco-card__head"><span class="sco-card__step-num">2</span><div><h2 class="sco-card__title">ملاحظات إضافية</h2><p class="sco-card__sub">أي تعليمات خاصة للتوصيل؟</p></div></div><div class="sco-card__body"><p class="form-row form-row-wide"><textarea name="notes" id="notes" class="input-text" rows="3" placeholder="ملاحظات الطلب (اختياري)"></textarea></p></div></div>
   <div class="sco-card" id="sco-payment"><div class="sco-card__head"><span class="sco-card__step-num">3</span><div><h2 class="sco-card__title">طريقة الدفع</h2><p class="sco-card__sub">اختاري الطريقة المناسبة لكِ</p></div></div><div class="sco-card__body"><div class="mw-pay-options">
    <label class="mw-pay-opt is-active"><input type="radio" name="payment_method" value="card" checked><span class="mw-pay-opt__radio"></span><span class="mw-pay-opt__text"><strong>الدفع بالبطاقة</strong><small>مدى / فيزا / ماستركارد</small></span><span class="mw-pay-opt__ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="5" width="20" height="14" rx="3"/><path d="M2 10h20"/></svg></span></label>
    <label class="mw-pay-opt"><input type="radio" name="payment_method" value="cod"><span class="mw-pay-opt__radio"></span><span class="mw-pay-opt__text"><strong>الدفع عند الاستلام (كاش)</strong><small>ادفعي نقداً عند وصول الطلب</small></span><span class="mw-pay-opt__ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="3"/></svg></span></label>
   </div></div></div>
   <div class="sco-secure-note"><span class="sco-secure-note__text">بياناتك آمنة ولا يتم تخزين أي معلومات دفع.</span></div>
  </div></div>
  <div class="sco-right"><div class="sco-right__sticky"><div class="sco-summary"><div class="sco-summary__head"><h3 class="sco-summary__title">ملخّص طلبك</h3><span class="sco-summary__count" id="co-count"></span></div>
   <div class="sco-summary__items" id="co-items"></div>
   <div class="sco-summary__totals"><div id="order_review" class="woocommerce-checkout-review-order"><table class="shop_table woocommerce-checkout-review-order-table"><tfoot><tr class="cart-subtotal"><th>المجموع الفرعي</th><td id="co-sub"></td></tr><tr class="shipping"><th>الشحن</th><td>يُحدد عند التأكيد</td></tr><tr class="order-total"><th>الإجمالي</th><td><strong id="co-total"></strong></td></tr></tfoot></table>
   <button type="submit" class="button alt" id="place_order" style="width:100%;margin-top:1rem;height:52px;border-radius:999px;background:var(--brand);color:#fff;border:0;font-weight:700;font-size:15px;cursor:pointer">تأكيد الطلب والدفع</button></div></div></div></div></div>
 </form></div></main>';
write_page('checkout/index.html',render_page('إتمام الطلب — '.$S['name'],'إتمام الطلب','/checkout/',['woocommerce-checkout','woocommerce-page'],$co));

/* صفحات ثابتة */
$page=function($h,$body){ return '<main id="site-content" class="salla-main page-main" role="main"><div class="container" style="padding-block:48px;max-width:860px"><div class="section-header centered"><h1 class="section-title"><span class="salla-title-text">'.$h.'</span></h1></div><div class="entry-content" style="line-height:2;font-size:16px;color:var(--dark)">'.$body.'</div></div></main>'; };
write_page('about/index.html',render_page('من نحن — '.$S['name'],'تعرفي على متجرنا','/about/',['page'],$page('من نحن','<p>'.$S['name'].' متجر متخصص في الأزياء النسائية الراقية، نختار قطعنا بعناية من أجود الخامات لنقدّم لكِ إطلالة تليق بكِ في كل مناسبة.</p><p>نؤمن بأن الأناقة تبدأ من الجودة، ولذلك نحرص على التفاصيل من التصميم حتى التوصيل، مع خدمة عملاء جاهزة للرد على استفساراتك.</p><p>استبدلي هذا النص بقصة متجرك الحقيقية من ملف <code>data.php</code> أو من صفحة about مباشرة.</p>')));
$wa='https://wa.me/'.$S['whatsapp'];
write_page('contact/index.html',render_page('تواصل معنا — '.$S['name'],'طرق التواصل معنا','/contact/',['page'],$page('تواصل معنا','<p>يسعدنا تواصلك معنا في أي وقت:</p><ul><li>الجوال: <a href="tel:'.preg_replace('/[^0-9+]/','',$S['phone']).'">'.$S['phone'].'</a></li><li>البريد: <a href="mailto:'.$S['email'].'">'.$S['email'].'</a></li><li>واتساب: <a href="'.$wa.'" target="_blank" rel="noopener">راسلينا الآن</a></li></ul>')));
write_page('404.html',render_page('الصفحة غير موجودة — '.$S['name'],'404','/404',['error404'],$page('الصفحة غير موجودة','<p style="text-align:center">عذراً، لم نعثر على الصفحة المطلوبة.</p><p style="text-align:center"><a class="mw-cart-cta-btn" href="/">العودة للرئيسية</a></p>')));

file_put_contents(OUT.'/robots.txt',"User-agent: *\nAllow: /\n");
file_put_contents(OUT.'/vercel.json',json_encode(['cleanUrls'=>true,'trailingSlash'=>true,'headers'=>[
 ['source'=>'/assets/(.*)','headers'=>[['key'=>'Cache-Control','value'=>'public, max-age=31536000, immutable']]],
 ['source'=>'/(.*)','headers'=>[['key'=>'X-Content-Type-Options','value'=>'nosniff'],['key'=>'Referrer-Policy','value'=>'strict-origin-when-cross-origin']]]]],JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES));
echo "done\n";
