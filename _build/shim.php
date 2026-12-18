<?php
/* WordPress / WooCommerce / Elementor shim — يشغّل قوالب القالب كما هي لإنتاج HTML ثابت */
define('ABSPATH', __DIR__.'/');
define('SALLA_URI', '');
define('SALLA_DIR', THEME);
define('SALLA_VERSION','static');
define('YEAR_IN_SECONDS',31536000);
define('ELEMENTOR_VERSION','3.20.0');
require __DIR__.'/data.php';
$GLOBALS['STORE']=$STORE;$GLOBALS['CATS']=$CATS;$GLOBALS['PRODUCTS']=$PRODUCTS;
$GLOBALS['salla_widget_settings']=[];
$GLOBALS['SALLA_PAGE']=['title'=>'','body_class'=>[],'desc'=>''];
$GLOBALS['_hooks']=[];

/* ── i18n / escaping ── */
function __($t,$d=null){return $t;} function _e($t,$d=null){echo $t;}
function esc_html__($t,$d=null){return htmlspecialchars($t);} function esc_html_e($t,$d=null){echo htmlspecialchars($t);}
function esc_attr__($t,$d=null){return htmlspecialchars($t);} function esc_attr_e($t,$d=null){echo htmlspecialchars($t);}
function _x($t,$c,$d=null){return $t;} function _n($s,$p,$n,$d=null){return $n==1?$s:$p;}
function esc_html($t){return htmlspecialchars((string)$t,ENT_QUOTES);} function esc_attr($t){return htmlspecialchars((string)$t,ENT_QUOTES);}
function esc_url($u){return htmlspecialchars((string)$u,ENT_QUOTES);} function esc_url_raw($u){return (string)$u;} function esc_js($t){return addslashes((string)$t);}
function esc_textarea($t){return htmlspecialchars((string)$t);}
function wp_kses_post($t){return $t;} function wp_kses($t,$a=[]){return $t;} function force_balance_tags($t){return $t;}
function absint($n){return abs((int)$n);} function sanitize_text_field($t){return trim(strip_tags((string)$t));}
function sanitize_title($t){return strtolower(trim(preg_replace('/[^\p{L}\p{N}]+/u','-',$t),'-'));} function sanitize_key($t){return strtolower(preg_replace('/[^a-z0-9_\-]/i','',(string)$t));}
function wp_unslash($v){return $v;} function wp_strip_all_tags($t){return strip_tags((string)$t);} function wp_json_encode($d,$f=0){return json_encode($d,$f|JSON_UNESCAPED_UNICODE);}
function wp_parse_args($a,$d=[]){return array_merge($d,(array)$a);} function wp_list_pluck($l,$k){return array_map(fn($x)=>is_object($x)?$x->$k:$x[$k],$l);}
function __return_true(){return true;} function __return_false(){return false;}
/* ── hooks ── */
function add_action($t,$cb,$p=10,$a=1){$GLOBALS['_hooks'][$t][]=$cb;return true;} function add_filter($t,$cb,$p=10,$a=1){return add_action($t,$cb);}
function do_action($t,...$a){} function apply_filters($t,$v,...$a){return $v;} function has_action(){return false;} function remove_action(){return true;} function remove_filter(){return true;}
function add_shortcode(){} function do_shortcode($c){return '';}
/* ── urls / site ── */
function home_url($p=''){return '/'.ltrim($p,'/');} function site_url($p=''){return home_url($p);} function get_site_url(){return '/';}
function get_template_directory_uri(){return '';} function get_stylesheet_directory_uri(){return '';} function get_template_directory(){return THEME;} function get_stylesheet_directory(){return THEME;}
function get_bloginfo($k=''){return ['name'=>$GLOBALS['STORE']['name'],'description'=>'متجر أزياء','charset'=>'UTF-8','language'=>'ar','url'=>'/'][$k]??'';} function bloginfo($k){echo get_bloginfo($k);}
function language_attributes(){echo 'lang="ar"';} function get_locale(){return 'ar';} function is_rtl(){return true;} function is_admin(){return false;}
function get_search_query(){return '';} function is_user_logged_in(){return false;} function current_user_can(){return false;}
function body_class($c=''){echo 'class="'.esc_attr(trim($c.' '.implode(' ',(array)$GLOBALS['SALLA_PAGE']['body_class']))).'"';} function wp_body_open(){}
function has_custom_logo(){return false;} function wp_attachment_is_image(){return false;}
function wp_nav_menu($a){ if(!empty($a['fallback_cb'])) ($a['fallback_cb'])(); }
function is_active_sidebar($id){return !empty($GLOBALS['FOOTER'][$id]);} function dynamic_sidebar($id){echo $GLOBALS['FOOTER'][$id]??'';return true;}
function get_theme_mod($k,$d=false){ static $o=null; if($o===null)$o=[ 'salla_topbar_enable'=>true,'salla_topbar_email'=>$GLOBALS['STORE']['email'],'salla_topbar_phone'=>$GLOBALS['STORE']['phone'],'salla_phone'=>$GLOBALS['STORE']['whatsapp'],'salla_social_whatsapp'=>$GLOBALS['STORE']['whatsapp'],'salla_social_instagram'=>$GLOBALS['STORE']['instagram']?:'#','salla_social_twitter'=>$GLOBALS['STORE']['twitter']?:'#','salla_social_facebook'=>$GLOBALS['STORE']['facebook']?:'#','salla_social_tiktok'=>$GLOBALS['STORE']['tiktok']?:'#']; return $o[$k]??$d; }
function get_option($k,$d=false){return $d;} function get_post_meta(){return '';} function metadata_exists(){return false;}
function salla_get_current_lang(){return 'ar';} function salla_lang_switch_url($l){return '#';}
function salla_render_elementor_header(){return false;} function salla_render_elementor_footer(){return false;}
function wp_head(){ echo $GLOBALS['SALLA_HEAD']??''; } function wp_footer(){ echo $GLOBALS['SALLA_FOOT']??''; }
function get_header(){require THEME.'/header.php';} function get_footer(){require THEME.'/footer.php';}
function get_template_part($slug,$name=null){ $f=THEME.'/'.$slug.($name?"-$name":'').'.php'; if(file_exists($f)) include $f; }
/* ── attachments → صور بديلة ── */
function salla_img_map($id){
  $id=(int)$id;
  if($id>=1001&&$id<=1100) return '/assets/img/products/p'.($id-1000).'.jpg';
  if($id>=2001&&$id<=2010) return '/assets/img/cat'.(($id-2001)%6+1).'.jpg';
  if($id>=3001&&$id<=3010) return '/assets/img/avatar'.(($id-3001)%6+1).'.svg';
  return ['hero1'=>'/assets/img/hero1.jpg','hero2'=>'/assets/img/hero2.jpg','hero3'=>'/assets/img/hero3.jpg','banner'=>'/assets/img/banner.jpg','cta'=>'/assets/img/cta.jpg','video'=>'/assets/img/video.jpg'][$GLOBALS['_named'][$id]??'']??'/assets/img/banner.jpg';
}
function wp_get_attachment_image_url($id,$size='full'){return salla_img_map($id);}
function wp_get_attachment_image($id,$size='',$icon=false,$attr=[]){ $a=''; foreach((array)$attr as $k=>$v)$a.=' '.$k.'="'.esc_attr($v).'"'; return '<img src="'.salla_img_map($id).'"'.$a.'>'; }
function wp_get_attachment_image_src($id,$size='full'){return [salla_img_map($id),600,600];} function wp_get_attachment_image_srcset(){return false;}
/* ── WooCommerce ── */
class WooCommerce{} 
class SallaCartStub{function get_cart_contents_count(){return 0;} function is_empty(){return true;} function get_cart(){return [];} function get_cart_url(){return '/cart/';}}
function WC(){static $w=null;if(!$w){$w=new stdClass;$w->cart=new SallaCartStub;}return $w;}
function wc_get_page_id($p){return 'page:'.$p;} function wc_get_cart_url(){return '/cart/';} function wc_get_checkout_url(){return '/checkout/';}
function get_woocommerce_currency(){return 'SAR';} function get_woocommerce_currency_symbol(){return $GLOBALS['STORE']['currency'];} function get_woocommerce_currencies(){return ['SAR'=>'ريال سعودي'];}
function wc_price($p){return '<span class="woocommerce-Price-amount amount"><bdi>'.number_format((float)$p,0).'&nbsp;<span class="woocommerce-Price-currencySymbol">'.$GLOBALS['STORE']['currency'].'</span></bdi></span>';}
function wc_placeholder_img_src(){return '/assets/img/products/p1.jpg';}
function get_permalink($id=0){ if(is_string($id)&&str_starts_with($id,'page:')){$p=substr($id,5);return $p==='myaccount'?'/cart/':'/'.$p.'/';} foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id) return '/product/'.$p['slug'].'/'; return '/'; }
function taxonomy_exists($t){return true;}
function get_terms($a){ $o=[];foreach($GLOBALS['CATS'] as $i=>$c){$o[]=(object)['term_id'=>$i+1,'name'=>$c['name'],'slug'=>$c['slug'],'count'=>5];} return array_slice($o,0,$a['number']??99);}
function get_term_meta($id,$k,$s=true){ if($k==='thumbnail_id')return 2000+$id; if($k==='product_color'&&$id>=101){return $GLOBALS['COLORS'][$id-101]??'';} return ''; } function get_term_link($t){return '/shop/?cat='.$t->slug;}
function is_wp_error($x){return false;}
class Salla_Product{ public $d; function is_visible(){return true;} function __call($n,$a){return "";} function __construct($d){$this->d=$d;}
 function get_id(){return $this->d['id'];} function get_name(){return $this->d['name'];} function get_slug(){return $this->d['slug'];}
 function get_image_id(){return 1000+$this->d['id'];} function get_average_rating(){return $this->d['rating'];} function get_rating_count(){return $this->d['count'];}
 function get_permalink(){return '/product/'.$this->d['slug'].'/';} function get_price(){return $this->d['sale']?:$this->d['price'];} function get_regular_price(){return $this->d['price'];} function get_sale_price(){return $this->d['sale']?:'';}
 function is_on_sale(){return (bool)$this->d['sale'];} function is_in_stock(){return true;} function is_purchasable(){return true;} function is_type($t){return $t==='simple';}
 function get_price_html(){ return $this->d['sale'] ? '<del>'.wc_price($this->d['price']).'</del> <ins>'.wc_price($this->d['sale']).'</ins>' : wc_price($this->d['price']); }
 function get_short_description(){return $this->d['desc'];} function get_description(){return $this->d['desc'];}
 function get_gallery_image_ids(){return [];} function get_attributes(){ $c=[]; foreach($this->d['colors'] as $h){$i=array_search($h,$GLOBALS['COLORS']); $c[]=101+$i;} return ['pa_color'=>new Salla_Attr('pa_color',true,$c),'pa_size'=>new Salla_Attr('pa_size',false,$this->d['sizes'])]; } function get_children(){return [];} function get_available_variations(){return [];} function get_rating_counts(){return [];} function get_upsell_ids(){return [];} function get_related(){return [];} function get_category_ids(){return [];} function get_sku(){return 'SKU-'.$this->d['id'];} function get_review_count(){return $this->d['count'];}
}
function wc_get_product($id){ foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id) return new Salla_Product($p); return false; }
function wc_get_products($a){ $l=$GLOBALS['PRODUCTS']; if(!empty($a['featured'])) $l=array_values(array_filter($l,fn($p)=>$p['featured'])); if(($a['tag']??'')==='exclusive') $l=array_values(array_filter($l,fn($p)=>$p['exclusive'])); if(!empty($a['category'])){$c=(array)$a['category'];$l=array_values(array_filter($l,fn($p)=>in_array($p['cat'],$c)));} if(($a['orderby']??'')==='rand'){} return array_map(fn($p)=>new Salla_Product($p),array_slice($l,0,$a['limit']??10)); }
function salla_get_optimized_image_url($img,$size='full'){return is_array($img)?($img['url']??''):$img;} function salla_resolve_elementor_image_size($s,$f='full'){return $f;}
function salla_asset_version($p){return '1';}
function wp_is_mobile(){return false;} function is_shop(){return false;} function is_product(){return false;} function is_cart(){return false;} function is_checkout(){return false;} function is_singular(){return false;} function is_front_page(){return false;} function is_home(){return false;}
function wp_reset_postdata(){} function have_posts(){return !empty($GLOBALS['_loop_pending'])||!empty($GLOBALS['_queue']);} function the_post(){ if(!empty($GLOBALS['_queue'])) $GLOBALS['_cur_id']=array_shift($GLOBALS['_queue']); $GLOBALS['_loop_pending']=false;$GLOBALS['product']=wc_get_product($GLOBALS['_cur_id']);} function get_the_title($id=0){ if($id){foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id) return $p['name'];} if(!empty($GLOBALS['_cur_id'])){foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$GLOBALS['_cur_id']) return $p['name'];} return $GLOBALS['SALLA_PAGE']['title'];} function the_title(){echo $GLOBALS['SALLA_PAGE']['title'];}
function sanitize_hex_color($c){return preg_match('/^#([A-Fa-f0-9]{3}|[A-Fa-f0-9]{6})$/',(string)$c)?$c:'';} function is_customize_preview(){return false;}
class WP_Query{ public $posts=[]; public $i=-1; public $found_posts=0;
 function __construct($a=[]){ if(($a['post_type']??'')!=='product') return; $l=$GLOBALS['PRODUCTS'];
   if(!empty($a['tax_query'])){$t=(array)$a['tax_query'][0]['terms'];$l=array_values(array_filter($l,fn($p)=>in_array($p['cat'],$t)));}
   $mk=$a['meta_key']??''; $ob=$a['orderby']??'date';
   if($mk==='_price'){usort($l,fn($x,$y)=>(($x['sale']?:$x['price'])<=>($y['sale']?:$y['price']))*(($a['order']??'ASC')==='DESC'?-1:1));}
   elseif($mk==='_wc_average_rating'){usort($l,fn($x,$y)=>$y['rating']<=>$x['rating']);}
   elseif($ob==='popularity'||$mk==='total_sales'){usort($l,fn($x,$y)=>$y['count']<=>$x['count']);}
   elseif($ob==='rand'){}
   $this->found_posts=count($l); $this->posts=array_slice($l,0,$a['posts_per_page']??12); }
 function have_posts(){return $this->i+1<count($this->posts);} function the_post(){$this->i++; $GLOBALS['_cur_id']=$this->posts[$this->i]['id']; $GLOBALS['product']=wc_get_product($GLOBALS['_cur_id']);} }
function get_the_ID(){return $GLOBALS['_cur_id']??0;}
function wc_product_class($c='',$p=null){echo 'class="product '.esc_attr(is_array($c)?implode(' ',$c):$c).'"';}
function wc_get_template_part($slug,$name=''){ $f=THEME.'/woocommerce/'.$slug.'-'.$name.'.php'; if(file_exists($f)) include $f; }
function wp_trim_words($t,$n=20){return $t;}
class Salla_WPDB_Stub{public $comments='comments',$commentmeta='commentmeta'; function prepare($q,...$a){return $q;} function get_results(){return [];} function get_var(){return 0;}}
$GLOBALS['wpdb']=new Salla_WPDB_Stub;
function get_the_permalink($id=0){return get_permalink($id?:($GLOBALS['_cur_id']??0));} function get_the_post_thumbnail_url($id=0,$s=''){return '';}

function salla_get_product_colors($id,$max=4){ foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id){ $n=['#1f1f1f'=>'أسود','#004d40'=>'أخضر','#8b5e3c'=>'بني','#c9a27e'=>'بيج','#6d2b3a'=>'عنابي','#223a5e'=>'كحلي']; return array_map(fn($h)=>['hex'=>$h,'label'=>$n[$h]??$h],array_slice($p['colors'],0,$max)); } return []; }

function the_ID(){echo get_the_ID();} function wp_create_nonce(){return 'static';} function wp_nonce_field(){} function the_title_attribute(){echo esc_attr($GLOBALS['SALLA_PAGE']['title']);} function the_content(){echo $GLOBALS['product']?->get_description();}
function add_query_arg($a,$b=null,$c=null){ if(is_array($a)){$u=$b??''; return $u.(str_contains($u,'?')?'&':'?').http_build_query($a);} return ($c??'').'?'.$a.'='.$b; } function remove_query_arg($k,$u=''){return $u;}
class WP_Comment_Query{public $comments=[]; function __construct($a=[]){} function query(){return [];}}
function get_comments(){return [];} function comments_open(){return false;}

function get_post_field($f,$id){ foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id) return ['post_name'=>$p['slug'],'post_content'=>$p['desc'].' '.$p['id'],'post_excerpt'=>$p['name']][$f]??''; return ''; }
function get_post_thumbnail_id($id=0){return 1000+(int)$id;}
function wc_get_related_products($id,$n=5){ $cat=null; foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']==$id)$cat=$p['cat']; $o=[]; foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']!=$id&&$p['cat']===$cat) $o[]=$p['id']; foreach($GLOBALS['PRODUCTS'] as $p) if($p['id']!=$id&&!in_array($p['id'],$o)) $o[]=$p['id']; return array_slice($o,0,$n); }

class Salla_Attr{ function __construct(public $n,public $t,public $o){} function get_name(){return $this->n;} function is_taxonomy(){return $this->t;} function get_options(){return $this->o;} function get_variation(){return true;} }
function wc_attribute_label($n){return ['pa_color'=>'اللون','pa_size'=>'المقاس'][$n]??$n;}
function get_term($id,$tax=''){ $n=['#1f1f1f'=>'أسود','#004d40'=>'أخضر','#8b5e3c'=>'بني','#c9a27e'=>'بيج','#6d2b3a'=>'عنابي','#223a5e'=>'كحلي']; $h=$GLOBALS['COLORS'][(int)$id-101]??null; if($h===null) return null; return (object)['term_id'=>(int)$id,'name'=>$n[$h]??$h,'slug'=>'c'.$id]; }
function get_term_by($f,$v,$t=''){return null;}

function woocommerce_product_loop(){return true;} function wc_set_loop_prop(){} function get_query_var($k,$d=''){return $d;} function wc_get_page_permalink($p){return '/'.$p.'/';} function is_product_category(){return false;} function get_queried_object(){return null;}
function checked($a,$b=true,$e=true){$r=((string)$a===(string)$b)?' checked="checked"':'';if($e)echo $r;return $r;} function selected($a,$b=true,$e=true){$r=((string)$a===(string)$b)?' selected="selected"':'';if($e)echo $r;return $r;}

/* ── فلاتر المتجر: ألوان/مقاسات من بيانات المتجر ── */
if(!function_exists('salla_get_shop_attribute_taxonomy_for_filter')){ function salla_get_shop_attribute_taxonomy_for_filter($t='color'){ return 'pa_'.$t; } }
if(!function_exists('salla_resolve_attribute_filter_slugs')){ function salla_resolve_attribute_filter_slugs($v){ return array_values(array_filter(explode(',',(string)$v))); } }
if(!function_exists('salla_filter_size_terms')){ function salla_filter_size_terms($t){ return $t; } }
if(!function_exists('salla_get_shop_attribute_terms')){ function salla_get_shop_attribute_terms($tax){
  $names=['أسود','أخضر','بني','بيج','عنابي','كحلي']; $o=[];
  if($tax==='pa_color'){ foreach($GLOBALS['COLORS'] as $i=>$h){ $o[]=(object)['term_id'=>101+$i,'slug'=>ltrim($h,'#'),'name'=>$names[$i]??$h,'taxonomy'=>'pa_color']; } }
  else { foreach(['S','M','L','XL'] as $s){ $o[]=(object)['term_id'=>0,'slug'=>$s,'name'=>$s,'taxonomy'=>'pa_size']; } }
  return $o; } }
