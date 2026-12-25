#!/usr/bin/env python3
"""Build a private candidate from the owner-supplied, hash-pinned Dec 25 WWW source.
Does not deploy, overwrite its input, or read configuration. Production approval is separate.
"""
import argparse
import hashlib
import re
from pathlib import Path

EXPECTED = '3a6ce834dbaa63077a5690b3e620da111e249b401e88025e378b6963750d7ba9'
CANDIDATE = '96723d0b3dccc6e82a825c2170804a9e7fe59a7426dd7540ba38dffd90d16c6e'
MOBILE = 'https://img.beyourlover.com/2026/12/18083748/mobile-home-banner17.jpg'
DESKTOP = 'https://img.beyourlover.com/2026/12/18083754/home-banner17.jpg'
TARGETS = {
    'rugos': 'https://img.beyourlover.com/2026/11/28093759/rugos.jpg',
    'minaka': 'https://img.beyourlover.com/2026/06/16065328/minaka-main-pictures.png',
    'creator': 'https://img.beyourlover.com/2026/09/14054606/creator-signed-edtions-scaled.png',
}

def one(s, old, new):
    if s.count(old) != 1:
        raise ValueError('Unexpected template shape')
    return s.replace(old, new, 1)

def adapt(data):
    if hashlib.sha256(data).hexdigest() != EXPECTED:
        raise ValueError('Input hash differs; review fresh source, do not force-patch')
    s = data.decode('utf-8')
    handoff = """// Optional Andy Speed handoff, site-owned image source remains authoritative.
$byl_speed_hero = array(
    'mobile' => '"""+MOBILE+"""',
    'desktop' => '"""+DESKTOP+"""',
    'mobile_media' => '(max-width: 768px)',
    'desktop_media' => '(min-width: 769px)',
);
do_action('andy_speed_byl_home_hero', $byl_speed_hero);
get_header(); """
    s = one(s, 'get_header(); ', handoff)
    s = one(s, '<source media="(max-width: 768px)" srcset="'+MOBILE+'">', '<source media="<?php echo esc_attr($byl_speed_hero[\'mobile_media\']); ?>" srcset="<?php echo esc_url($byl_speed_hero[\'mobile\']); ?>">')
    s = one(s, '<img src="'+DESKTOP+'"', '<img src="<?php echo esc_url($byl_speed_hero[\'desktop\']); ?>"')
    for slot, url in TARGETS.items():
        pattern = r'<img\b[^>]*?src="'+re.escape(url)+r'"[^>]*?>'
        matches = list(re.finditer(pattern, s))
        if len(matches) != 1:
            raise ValueError('Unexpected named slot: '+slot)
        original = matches[0].group()
        old = 'loading="eager" fetchpriority="high"'
        replacement = """<?php $byl_speed_attrs = apply_filters('andy_speed_byl_home_image_attributes', array('loading' => 'eager', 'fetchpriority' => 'high'), '"""+slot+"""', '"""+url+"""'); echo 'loading="' . esc_attr($byl_speed_attrs['loading']) . '" fetchpriority="' . esc_attr($byl_speed_attrs['fetchpriority']) . '"'; ?>"""
        s = one(s, original, one(original, old, replacement))
    out = s.encode('utf-8')
    if hashlib.sha256(out).hexdigest() != CANDIDATE:
        raise ValueError('Candidate hash mismatch')
    return out

def main():
    p = argparse.ArgumentParser(description=__doc__)
    p.add_argument('input', type=Path)
    p.add_argument('output', type=Path)
    args = p.parse_args()
    if args.input.resolve() == args.output.resolve():
        p.error('Input and output must differ')
    content = adapt(args.input.read_bytes())
    with args.output.open('xb') as out:
        out.write(content)
    args.output.chmod(0o600)
    print(CANDIDATE, len(content), args.output.name)

if __name__ == '__main__':
    main()
