<?php
declare(strict_types=1);
define('ABSPATH', __DIR__);
$GLOBALS['options'] = [];
$GLOBALS['context'] = [];
function add_filter($hook,$callback,$priority=10,$args=1){$GLOBALS['filters'][$hook]=$callback;}
function add_action($hook,$callback,$priority=10,$args=1){$GLOBALS['actions'][$hook]=$callback;}
function wp_parse_args($a,$b){return array_merge($b,(array)$a);}
function get_option($key,$default=false){return $GLOBALS['options'][$key]??$default;}
function sanitize_key($key){return preg_replace('/[^a-z0-9_-]/','',strtolower((string)$key));}
function home_url($p){return $GLOBALS['context']['host']??'https://local.beyourlover.com/';}
function get_stylesheet(){return $GLOBALS['context']['theme']??'shoptimizer-child-theme';}
function is_user_logged_in(){return !empty($GLOBALS['context']['login']);}
function is_admin(){return !empty($GLOBALS['context']['admin']);}
function wp_doing_ajax(){return !empty($GLOBALS['context']['ajax']);}
function wp_doing_cron(){return !empty($GLOBALS['context']['cron']);}
function is_customize_preview(){return !empty($GLOBALS['context']['customizer']);}
function is_preview(){return !empty($GLOBALS['context']['preview']);}
function is_feed(){return !empty($GLOBALS['context']['feed']);}
function is_embed(){return !empty($GLOBALS['context']['embed']);}
function is_404(){return !empty($GLOBALS['context']['404']);}
function is_cart(){return !empty($GLOBALS['context']['cart']);}
function is_checkout(){return !empty($GLOBALS['context']['checkout']);}
function is_account_page(){return !empty($GLOBALS['context']['account']);}
function is_front_page(){return !empty($GLOBALS['context']['front']);}
function is_product(){return !empty($GLOBALS['context']['product']);}
function is_product_category(){return !empty($GLOBALS['context']['category']);}
function is_shop(){return !empty($GLOBALS['context']['shop']);}
function WC(){return (object)['session'=>new class {function has_session(){return !empty($GLOBALS['context']['session']);}},'cart'=>new class{function is_empty(){return empty($GLOBALS['context']['items']);}}];}
require dirname(__DIR__).'/andy-speed.php';
function check($condition,$message){if(!$condition){fwrite(STDERR,"FAIL $message\n");exit(1);} echo "PASS $message\n";}
function set_case($case=[],$uri='/',$method='GET',$cookies=[],$get=[],$post=[]){
    $GLOBALS['context']=$case;$_SERVER['REQUEST_URI']=$uri;$_SERVER['REQUEST_METHOD']=$method;$_COOKIE=$cookies;$_GET=$get;$_POST=$post;
}
$base=['front'=>true];
set_case($base);
check(Andy_Speed_Byl_Images::page_scope(true),'anonymous home allowed');
foreach (['admin','login','ajax','cron','customizer','preview','feed','embed','404','cart','checkout','account','session','items'] as $flag) {
    set_case($base+[$flag=>true]);
    check(!Andy_Speed_Byl_Images::page_scope(true),'deny '.$flag);
}
set_case($base+['host'=>'https://www.beyourlover.com/']);check(!Andy_Speed_Byl_Images::page_scope(),'deny WWW');
set_case($base+['theme'=>'beyourlover-v3']);check(!Andy_Speed_Byl_Images::page_scope(),'deny unrelated theme');
set_case($base,'/','POST');check(!Andy_Speed_Byl_Images::page_scope(),'deny POST');
set_case($base,'/?add-to-cart=1','GET',[],['add-to-cart'=>1]);check(!Andy_Speed_Byl_Images::page_scope(),'deny action query');
set_case($base,'/?x');check(!Andy_Speed_Byl_Images::page_scope(),'deny unknown query');
foreach (['woocommerce_items_in_cart','woocommerce_cart_hash','wp_woocommerce_session_abcd','wordpress_logged_in_x','wordpress_sec_x'] as $name) {
 set_case($base,'/','GET',[$name=>'1']);check(!Andy_Speed_Byl_Images::page_scope(),'deny '.$name);
}
set_case(['product'=>true],'/clock/');check(Andy_Speed_Byl_Images::page_scope()&&!Andy_Speed_Byl_Images::page_scope(true),'product logo only');
set_case(['category'=>true],'/all-vibrators/');check(Andy_Speed_Byl_Images::page_scope(),'category logo');
set_case(['shop'=>true],'/shop/');check(Andy_Speed_Byl_Images::page_scope(),'shop logo');
foreach (['/cart/','/checkout/','/my-account/','/order-pay/1/','/wp-json/wc/v3/'] as $path) {
 set_case(['product'=>true],$path);check(!Andy_Speed_Byl_Images::page_scope(),'transaction routing mismatch denied '.$path);
}
set_case(['product'=>true],'/clock/');$_SERVER['HTTP_HOST']='www.beyourlover.com';check(!Andy_Speed_Byl_Images::page_scope(),'host mismatch');unset($_SERVER['HTTP_HOST']);
set_case([], '/unknown/');check(!Andy_Speed_Byl_Images::page_scope(),'deny unknown context');
set_case($base);
check(!Andy_Speed_Byl_Images::feature_on(Andy_Speed_Byl_Images::LOGO),'default feature OFF');
check(!isset($GLOBALS['filters']['get_custom_logo']),'no new default hooks');
$GLOBALS['options'][Andy_Speed::OPTION]=['mode'=>'safe','emergency_off'=>false,'byl_home_offscreen_images'=>true,'byl_home_first_image_preload'=>true,'byl_responsive_logo'=>true];
check(Andy_Speed_Byl_Images::feature_on(Andy_Speed_Byl_Images::OFFSCREEN),'safe explicit feature ON');
$GLOBALS['options'][Andy_Speed::OPTION]['emergency_off']=true;check(!Andy_Speed_Byl_Images::feature_on(Andy_Speed_Byl_Images::OFFSCREEN),'kill switch wins');
$GLOBALS['options'][Andy_Speed::OPTION]['emergency_off']=false;
$GLOBALS['options'][Andy_Speed::OPTION]['mode']='advanced';check(!Andy_Speed_Byl_Images::feature_on(Andy_Speed_Byl_Images::OFFSCREEN),'advanced reserved for BYL');
$GLOBALS['options'][Andy_Speed::OPTION]['mode']='safe';
check(!Andy_Speed_Byl_Images::feature_on('bogus'),'unknown switch denied');
