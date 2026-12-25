#!/usr/bin/env python3
"""Create a candidate copy of the exact verified LOCAL front-page.php, never overwrite input."""
import argparse, hashlib
from pathlib import Path

p=argparse.ArgumentParser()
p.add_argument("source",type=Path)
p.add_argument("candidate",type=Path)
a=p.parse_args()
base=a.source.read_bytes()
if hashlib.sha256(base).hexdigest()!="7faffa6a1904d202e30d658d45e09810560ca614948fbcd1d4ec71455da250da":
    raise SystemExit("Source drift: LOCAL theme must be re-audited")
s=base.decode("utf-8")
def one(old,new):
    global s
    if s.count(old)!=1: raise SystemExit("Unexpected source shape: "+old[:70])
    s=s.replace(old,new,1)
mobile="https://img.beyourlover.com/2026/11/13101232/black-friday-20262-mobile-scaled.webp"
desktop="https://img.beyourlover.com/2026/11/13101307/black-friday-20262-pc.webp"
old_header="get_header(); "
new_header="""// Andy Speed optional handoff. Existing source remains authoritative.
$byl_speed_hero = array(
    'mobile' => '%s',
    'desktop' => '%s',
    'mobile_media' => '(max-width: 768px)',
    'desktop_media' => '(min-width: 769px)',
);
do_action('andy_speed_byl_home_hero', $byl_speed_hero);
get_header(); """%(mobile,desktop)
one(old_header,new_header)
one('media="(max-width: 768px)" srcset="'+mobile+'"','media="<?php echo esc_attr($byl_speed_hero[\'mobile_media\']); ?>" srcset="<?php echo esc_url($byl_speed_hero[\'mobile\']); ?>"')
one('src="'+desktop+'"','src="<?php echo esc_url($byl_speed_hero[\'desktop\']); ?>"')
for slot,url in [
 ("minaka","https://img.beyourlover.com/2026/06/16065328/minaka-main-pictures.png"),
 ("creator","https://img.beyourlover.com/2026/09/14054606/creator-signed-edtions-scaled.png")
]:
    # Exactly the one img tag with matching src is changed; source variants remain unmodified.
    import re
    pat=r'<img\b[^>]*\bsrc="'+re.escape(url)+r'"[^>]*>'
    tags=re.findall(pat,s)
    if len(tags)!=1: raise SystemExit("Unexpected image slot: "+slot)
    old=tags[0]
    if old.count('loading="eager" fetchpriority="high"')!=1: raise SystemExit("Unexpected image attrs: "+slot)
    # Inert when plugin is absent/off. The original URL, dimensions, alt and order stay.
    expression="""<?php $byl_speed_attrs = apply_filters('andy_speed_byl_home_image_attributes', array('loading' => 'eager', 'fetchpriority' => 'high'), '%s', '%s'); echo 'loading="' . esc_attr($byl_speed_attrs['loading']) . '" fetchpriority="' . esc_attr($byl_speed_attrs['fetchpriority']) . '"'; ?>"""%(slot,url)
    one(old,old.replace('loading="eager" fetchpriority="high"',expression,1))
if a.candidate.exists(): raise SystemExit("Refuse to overwrite existing candidate")
a.candidate.write_bytes(s.encode("utf-8"))
print("CANDIDATE_SHA256="+hashlib.sha256(a.candidate.read_bytes()).hexdigest())
