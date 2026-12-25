<?php
declare(strict_types=1);
require __DIR__.'/byl-page-scope.php';
$base=['loading'=>'eager','fetchpriority'=>'high','width'=>500,'height'=>500];
$minaka='https://img.beyourlover.com/2026/06/16065328/minaka-main-pictures.png';
$creator='https://img.beyourlover.com/2026/09/14054606/creator-signed-edtions-scaled.png';
foreach (['minaka'=>$minaka,'creator'=>$creator,'rugos'=>'https://img.beyourlover.com/2026/11/28093759/rugos.jpg'] as $slot=>$src) {
  $changed=Andy_Speed_Byl_Images::offscreen($base,$slot,$src);
  check($changed===array_replace($base,['loading'=>'lazy','fetchpriority'=>'low']),'native lazy/low '.$slot);
}
foreach (['https://img.beyourlover.com/other.png','https://evil.invalid/2026/06/16065328/minaka-main-pictures.png',$minaka.'?x=1',$minaka.'#a'] as $src) check(Andy_Speed_Byl_Images::offscreen($base,'minaka',$src)===$base,'changed URL rejected');
check(Andy_Speed_Byl_Images::offscreen($base,'rugos',$minaka)===$base,'unknown source/slot rejected');
$normal=['loading'=>'lazy','fetchpriority'=>'auto'];
check(Andy_Speed_Byl_Images::offscreen($normal,'minaka',$minaka)===$normal,'nonmatching attrs preserved');
$GLOBALS['options'][Andy_Speed::OPTION]['byl_home_offscreen_images']=false;
check(Andy_Speed_Byl_Images::offscreen($base,'minaka',$minaka)===$base,'feature OFF exact attribute rollback');
$GLOBALS['options'][Andy_Speed::OPTION]['byl_home_offscreen_images']=true;
set_case(['cart'=>true,'front'=>true]);check(Andy_Speed_Byl_Images::offscreen($base,'minaka',$minaka)===$base,'transaction no image change');
set_case(['front'=>true]);
$hero=['mobile'=>'https://img.beyourlover.com/a/mobile.webp','desktop'=>'https://img.beyourlover.com/a/desktop.webp','mobile_media'=>'(max-width: 768px)','desktop_media'=>'(min-width: 769px)'];
$GLOBALS['options']['active_plugins']=['wp-rocket/wp-rocket.php'];
Andy_Speed_Byl_Images::register_hero($hero);
check(!isset($GLOBALS['filters']['wp_preload_resources']),'Rocket owner preload skipped');
$GLOBALS['options']['active_plugins']=[];
Andy_Speed_Byl_Images::register_hero(array_replace($hero,['mobile_media'=>'all']));
check(!isset($GLOBALS['filters']['wp_preload_resources']),'unknown media shape skipped');
Andy_Speed_Byl_Images::register_hero($hero);
$other=[['href'=>'https://example.invalid/font.woff2','as'=>'font']];
$out=Andy_Speed_Byl_Images::hero_preloads($other);
check(count($out)===3&&$out[0]===$other[0]&&$out[1]['href']===$hero['mobile']&&$out[2]['href']===$hero['desktop']&&$out[1]['media']===$hero['mobile_media']&&$out[2]['media']===$hero['desktop_media'],'preload same-source per breakpoint, no font change');
$existing=[['href'=>'https://img.beyourlover.com/a/existing.webp','as'=>'image']];
check(Andy_Speed_Byl_Images::hero_preloads($existing)===$existing,'existing image preload protected');
$GLOBALS['options'][Andy_Speed::OPTION]['emergency_off']=true;
check(Andy_Speed_Byl_Images::hero_preloads($other)===$other,'preload kill rollback');
$GLOBALS['options'][Andy_Speed::OPTION]['emergency_off']=false;
Andy_Speed_Byl_Images::register_hero($hero);
check(Andy_Speed_Byl_Images::hero_preloads($other)===$other,'multiple handoffs fail closed');
check(Andy_Speed_Byl_Images::responsive_logo('<img>')==='<img>','missing WP tag processor fails closed');
