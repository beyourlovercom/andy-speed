<?php
if(PHP_SAPI!=='cli')exit(1);
$mode=$argv[1]??'off';if(!in_array($mode,['off','on','kill'],true))exit(2);
$_SERVER['REQUEST_METHOD']='GET';$_SERVER['HTTP_HOST']='local.beyourlover.com';$_SERVER['SERVER_NAME']='local.beyourlover.com';$_SERVER['SERVER_PORT']='443';$_SERVER['HTTPS']='on';$_SERVER['REQUEST_URI']='/';$_SERVER['QUERY_STRING']='';
$_GET=[];$_POST=[];$_COOKIE=[];
define('WP_USE_THEMES',true);
$opts=['mode'=>$mode==='off'?'audit':'safe','emergency_off'=>$mode!=='on','byl_home_offscreen_images'=>$mode!=='off','byl_home_first_image_preload'=>$mode!=='off','byl_responsive_logo'=>$mode!=='off'];
$GLOBALS['wp_filter']['pre_option_andy_speed_settings_v1'][10][]=['function'=>static function()use($opts){return $opts;},'accepted_args'=>0];
require __DIR__.'/wordpress/wp-load.php';
if(DB_NAME!=='andy_speed_fixture'||home_url('/')!=='https://local.beyourlover.com/')throw new RuntimeException('Wrong isolated fixture');
$seed=get_option('andy_speed_fixture_seed');
if(!is_array($seed))throw new RuntimeException('Missing fixture seed');
$out=['mode'=>$mode,'wc'=>WC_VERSION,'checks'=>[],'events'=>[]];
function verify($ok,$msg){global $out;if(!$ok)throw new RuntimeException($msg);$out['checks'][]=$msg;}
function near($a,$b){return abs((float)$a-(float)$b)<0.011;}
class AndySpeedNoSubmitGateway extends WC_Payment_Gateway {
 public static int $validated=0;
 public function __construct(){ $this->id='fixture_no_submit';$this->enabled='yes';$this->title='Synthetic validation only';$this->method_title='Synthetic no-submit';$this->has_fields=false; }
 public function validate_fields(){ self::$validated++;return true; }
 public function process_payment($order_id){throw new RuntimeException('PAYMENT SUBMISSION FORBIDDEN');}
}
add_filter('woocommerce_available_payment_gateways',static function($gateways){return ['fixture_no_submit'=>new AndySpeedNoSubmitGateway()];},PHP_INT_MAX);
foreach(['woocommerce_add_to_cart','woocommerce_applied_coupon','woocommerce_removed_coupon','woocommerce_cart_item_removed','woocommerce_cart_item_restored','woocommerce_after_checkout_validation'] as $hook){
 add_action($hook,static function()use($hook,&$out){$out['events'][$hook]=($out['events'][$hook]??0)+1;},PHP_INT_MAX,0);
}
wp();
verify(is_front_page(),'actual WP home query');
verify(Andy_Speed_Byl_Images::page_scope(true),'anonymous empty home context allowed');
$attrs=['loading'=>'eager','fetchpriority'=>'high'];
$actual=Andy_Speed_Byl_Images::offscreen($attrs,'minaka','https://img.beyourlover.com/2026/06/16065328/minaka-main-pictures.png');
verify($actual===($mode==='on'?['loading'=>'lazy','fetchpriority'=>'low']:$attrs),'only intended home attrs change');
$_SERVER['REQUEST_URI']='/?utm_source=fixture';$_GET=['utm_source'=>'fixture'];
verify(!Andy_Speed_Byl_Images::page_scope(),'attribution query fails closed');$_SERVER['REQUEST_URI']='/';$_GET=[];
verify(WC()->cart instanceof WC_Cart,'real Woo cart');
WC()->cart->empty_cart(true);
WC()->customer->set_billing_location('US','CA','90001','Fixture City');
WC()->customer->set_shipping_location('US','CA','90001','Fixture City');
WC()->customer->set_calculated_shipping(true);
WC()->session->set('chosen_shipping_methods',['flat_rate:'.$seed['shipping_method']]);
$cart=WC()->cart;
$key=$cart->add_to_cart($seed['product'],2);
verify(is_string($key)&&$cart->get_cart_contents_count()===2,'real add quantity two');
verify(!Andy_Speed_Byl_Images::page_scope(),'nonempty cart excludes images');
verify(Andy_Speed_Byl_Images::offscreen($attrs,'minaka','https://img.beyourlover.com/2026/06/16065328/minaka-main-pictures.png')===$attrs,'nonempty cart exact pass-through');
$cart->calculate_totals();verify(near($cart->get_subtotal(),80),'subtotal 80');
verify(near($cart->get_shipping_total(),5),'actual synthetic flat shipping 5');
verify(near($cart->get_cart_contents_tax(),8),'actual synthetic product tax 8');
verify(near($cart->get_shipping_tax(),.5),'actual synthetic shipping tax 0.5');
$invalid=$cart->apply_coupon('fixture-invalid-code');verify(!$invalid,'invalid coupon rejected');wc_clear_notices();
verify($cart->apply_coupon('fixture10'),'valid coupon applied');$cart->calculate_totals();
verify(near($cart->get_discount_total(),10),'discount 10');
verify(near($cart->get_cart_contents_tax(),7),'discounted product tax 7');
verify(near($cart->get_total('edit'),82.5),'total 82.5');wc_clear_notices();
$out['totals']=['subtotal'=>$cart->get_subtotal(),'discount'=>$cart->get_discount_total(),'shipping'=>$cart->get_shipping_total(),'product_tax'=>$cart->get_cart_contents_tax(),'shipping_tax'=>$cart->get_shipping_tax(),'total'=>$cart->get_total('edit')];
verify($cart->set_quantity($key,3,true),'quantity increase');verify(near($cart->get_subtotal(),120),'increased subtotal 120');
verify($cart->set_quantity($key,2,true),'quantity reduce');verify(near($cart->get_total('edit'),82.5),'reduced total 82.5');
$vk=$cart->add_to_cart($seed['variable'],1,$seed['variations']['Small'],['attribute_size'=>'Small']);
verify(is_string($vk)&&$cart->get_cart_contents_count()===3,'actual variation selection');
$cart->calculate_totals();verify(near($cart->get_subtotal(),105),'variant price 25');
$reject=$cart->add_to_cart($seed['variable'],6,$seed['variations']['Small'],['attribute_size'=>'Small']);
verify(!$reject,'actual variant stock limit 5');wc_clear_notices();
verify($cart->remove_cart_item($vk),'remove variation');
$cart->calculate_totals();verify(near($cart->get_total('edit'),82.5),'removed variant totals restore');
verify($cart->restore_cart_item($vk),'restore variation');$cart->calculate_totals();
verify(near($cart->get_subtotal(),105),'restored variant subtotal');
verify($cart->remove_cart_item($vk),'remove restored variation');$cart->calculate_totals();
verify(near($cart->get_total('edit'),82.5),'final cart totals exact');
$currency_off=get_woocommerce_currency();verify($currency_off==='USD','real base currency USD');
add_filter('woocommerce_currency',static fn()=> 'EUR',100);
verify(get_woocommerce_currency()==='EUR','synthetic currency display filter EUR preserved');
$out['currency']=['base'=>$currency_off,'filtered'=>get_woocommerce_currency(),'total'=>$cart->get_total('edit')];
remove_all_filters('woocommerce_currency',100);
// Exercise the actual Checkout validator only, never process_checkout/create_order.
$checkout=WC()->checkout();
$fields=$checkout->get_checkout_fields();
verify(isset($fields['billing']['billing_email'],$fields['billing']['billing_country'],$fields['shipping']['shipping_country']),'actual checkout address fields');
$available=WC()->payment_gateways()->get_available_payment_gateways();
verify(array_keys($available)===['fixture_no_submit'],'only synthetic nonpayment validator available');
$data=['billing_first_name'=>'Fixture','billing_last_name'=>'Customer','billing_company'=>'','billing_country'=>'US','billing_address_1'=>'1 Fixture Way','billing_address_2'=>'','billing_city'=>'Fixture City','billing_state'=>'CA','billing_postcode'=>'90001','billing_phone'=>'2025550100','billing_email'=>'fixture@example.invalid','shipping_first_name'=>'Fixture','shipping_last_name'=>'Customer','shipping_company'=>'','shipping_country'=>'US','shipping_address_1'=>'1 Fixture Way','shipping_address_2'=>'','shipping_city'=>'Fixture City','shipping_state'=>'CA','shipping_postcode'=>'90001','order_comments'=>'','payment_method'=>'fixture_no_submit','terms'=>1,'terms-field'=>0,'ship_to_different_address'=>true,'createaccount'=>false,'woocommerce_checkout_update_totals'=>false];
$method=new ReflectionMethod($checkout,'validate_checkout');$method->setAccessible(true);
$errors=new WP_Error();$method->invokeArgs($checkout,[&$data,&$errors]);
if($errors->has_errors()){ $out['valid_validation_error_codes']=$errors->get_error_codes(); }
verify(!$errors->has_errors(),'actual checkout valid address/selected shipping/validation gateway');
$bad=$data;$bad['billing_email']='not-an-email';$bad['billing_country']='';$badErrors=new WP_Error();$method->invokeArgs($checkout,[&$bad,&$badErrors]);verify($badErrors->has_errors(),'actual checkout missing country/invalid email rejected');
$out['checkout']=['billing_fields'=>array_keys($fields['billing']),'shipping_fields'=>array_keys($fields['shipping']),'valid_error_codes'=>$errors->get_error_codes(),'invalid_error_codes'=>$badErrors->get_error_codes(),'synthetic_gateway_validation_count'=>AndySpeedNoSubmitGateway::$validated];
wc_clear_notices();
// Real Woo attribution scripts and checkout custom element, no third-party SDK.
$controller=wc_get_container()->get(Automattic\WooCommerce\Internal\Orders\OrderAttributionController::class);
$names=$controller->get_field_names();verify(in_array('utm_source',$names,true),'actual Woo attribution fields');
ob_start();$controller->stamp_html_element();$element=ob_get_clean();verify(str_contains($element,'wc-order-attribution-inputs'),'actual attribution checkout element');
do_action('wp_enqueue_scripts');
$scripts=wp_scripts();
verify(wp_script_is('sourcebuster-js','enqueued')&&wp_script_is('wc-order-attribution','enqueued'),'actual attribution scripts queued');
$node=$scripts->registered['wc-order-attribution'];
verify(in_array('sourcebuster-js',$node->deps,true),'actual attribution dependency order');
$out['attribution']=['field_names'=>$names,'element'=>$element,'script_dep'=>$node->deps,'queue'=>array_values(array_filter($scripts->queue,fn($x)=>in_array($x,['sourcebuster-js','wc-order-attribution'],true))),'localized_present'=>str_contains((string)$scripts->get_data('wc-order-attribution','data'),'wc_order_attribution')];
$cart->empty_cart(true);
verify($cart->is_empty(),'synthetic cart emptied');
verify(count(wc_get_orders(['limit'=>100,'return'=>'ids']))===0,'zero orders created');
verify((int)wc_get_product($seed['product'])->get_stock_quantity()===20 && (int)wc_get_product($seed['variations']['Small'])->get_stock_quantity()===5,'no inventory decremented');
$out['order_count']=0;
ksort($out['events']);
echo json_encode($out,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES)."\n";
