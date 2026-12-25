"""Draws the KS Khandaan spice illustrations (placeholder product images until real photos exist).

Each image is a top view of a brass katori filled with the spice, on its own colour, with a few
whole pieces of the spice beside it. Output: assets/img/spices/<key>.svg (600 x 600).
Run:  python tools/spice_art.py
"""
import math, os, random

OUT = os.path.join(os.path.dirname(__file__), '..', 'assets', 'img', 'spices')

# key: (label, background, powder colour, whole-piece kind, whole colour, filled with whole pieces?)
SPICES = {
    'haldi':        ('Turmeric',      '#FCE3A0', '#E9A21B', 'root',   '#C47A1E', False),
    'lal-mirch':    ('Red chilli',    '#F8C8BC', '#C62A1E', 'chilli', '#B3141C', False),
    'kashmiri-mirch': ('Kashmiri chilli', '#F6CFC4', '#D8462B', 'chilli', '#A3121B', True),
    'jeera':        ('Cumin',         '#EBDAC3', '#8A5A2B', 'seed',   '#7A4E24', True),
    'dhaniya':      ('Coriander',     '#E4EBC9', '#A88A48', 'round',  '#B4935A', False),
    'elaichi':      ('Green cardamom','#DDE8C4', '#8FA34A', 'pod',    '#7E9640', True),
    'laung':        ('Cloves',        '#EBD5C7', '#5B3220', 'clove',  '#5A2E1B', True),
    'kali-mirch':   ('Black pepper',  '#DFD8D0', '#2E2522', 'round',  '#2A211E', True),
    'dalchini':     ('Cinnamon',      '#F0D7C2', '#9A5A2E', 'stick',  '#8E4F26', True),
    'rai':          ('Mustard seeds', '#EEDFC6', '#5E3A26', 'tiny',   '#4E2E1E', True),
    'ajwain':       ('Ajwain',        '#EFE7D0', '#A08A5A', 'seed',   '#9A8150', True),
    'kasuri-methi': ('Kasuri methi',  '#DEE8C8', '#6F8A3A', 'leaf',   '#5F7A30', True),
    'garam-masala': ('Garam masala',  '#EDD3BC', '#7A4A2A', 'mix',    '#5A2E1B', False),
    'chakra-phool': ('Star anise',    '#ECD8C9', '#6B3A22', 'star',   '#6B3A22', True),
    'kesar':        ('Saffron',       '#F6D7C9', '#8E0F16', 'thread', '#C8161E', True),
    'chawal':       ('Basmati rice',  '#E9EEF6', '#E8DFC9', 'grain',  '#FBF6EA', True),
}

# Combo images: several katoris on one wooden tray. key: (label, background, [spice keys])
COMBOS = {
    'combo-daily':   ('Daily Essentials Combo', '#FCD44B', ['lal-mirch', 'haldi', 'jeera', 'dhaniya', 'garam-masala']),
    'combo-biryani': ('Biryani Combo',          '#FFD9D2', ['chawal', 'kesar', 'garam-masala', 'elaichi', 'laung']),
    'combo-tadka':   ('Tadka Combo',            '#FFE0C2', ['jeera', 'rai', 'haldi', 'lal-mirch']),
    'combo-khada':   ('Whole Spices Combo',     '#F4EBDC', ['laung', 'elaichi', 'dalchini', 'kali-mirch', 'chakra-phool']),
    'combo-festive': ('Festive Sweets Combo',   '#F8C8BC', ['kesar', 'elaichi', 'chawal']),
}


def shade(hexc, f):
    h = hexc.lstrip('#')
    r, g, b = (int(h[i:i + 2], 16) for i in (0, 2, 4))
    if f < 1:
        r, g, b = (int(c * f) for c in (r, g, b))
    else:
        r, g, b = (int(c + (255 - c) * (f - 1)) for c in (r, g, b))
    return '#%02X%02X%02X' % (max(0, min(255, r)), max(0, min(255, g)), max(0, min(255, b)))


def piece(kind, x, y, rot, col, s=1.0, rnd=random):
    dk, lt = shade(col, .7), shade(col, 1.35)
    t = 'translate(%.1f %.1f) rotate(%.1f) scale(%.2f)' % (x, y, rot, s)
    if kind == 'seed':
        return ('<g transform="%s"><ellipse rx="10" ry="3.4" fill="%s" stroke="%s" stroke-width="1"/>'
                '<path d="M-8 0 H8" stroke="%s" stroke-width=".9"/></g>') % (t, col, dk, lt)
    if kind == 'round':
        return ('<g transform="%s"><circle r="7.5" fill="%s" stroke="%s" stroke-width="1.2"/>'
                '<circle cx="-2.4" cy="-2.6" r="2.2" fill="%s" opacity=".7"/></g>') % (t, col, dk, lt)
    if kind == 'tiny':
        return '<g transform="%s"><circle r="3.6" fill="%s"/><circle cx="-1" cy="-1.1" r="1.1" fill="%s" opacity=".7"/></g>' % (t, col, lt)
    if kind == 'pod':
        return ('<g transform="%s"><ellipse rx="17" ry="9.5" fill="%s" stroke="%s" stroke-width="1.4"/>'
                '<path d="M-14 -3 Q0 -6 14 -3 M-15 2 Q0 4 15 2" stroke="%s" stroke-width="1.1" fill="none"/>'
                '<circle cx="-17" r="2" fill="%s"/></g>') % (t, col, dk, dk, dk)
    if kind == 'clove':
        return ('<g transform="%s"><path d="M0 -3 L26 -1.6 L26 1.6 L0 3Z" fill="%s"/>'
                '<circle cx="-4" r="6.5" fill="%s" stroke="%s" stroke-width="1"/>'
                '<circle cx="-4" r="2.6" fill="%s"/></g>') % (t, col, col, dk, lt)
    if kind == 'chilli':
        return ('<g transform="%s"><path d="M-58 2 C-40 -16 22 -20 62 -4 C30 10 -34 18 -58 2Z" fill="%s" stroke="%s" stroke-width="1.5"/>'
                '<path d="M-40 -6 C-10 -14 20 -14 44 -6" stroke="%s" stroke-width="3" fill="none" opacity=".55" stroke-linecap="round"/>'
                '<path d="M-58 2 C-66 -2 -72 -4 -80 -12 M-60 -2 L-62 8 L-54 6Z" stroke="#3E6B1F" stroke-width="4" fill="#4E7A25" stroke-linecap="round"/></g>') % (t, col, dk, lt)
    if kind == 'root':
        return ('<g transform="%s"><path d="M-46 -10 C-30 -20 -6 -14 4 -16 C14 -30 30 -28 32 -16 C46 -14 54 0 44 10 C30 18 6 12 -8 16 C-26 22 -52 12 -46 -10Z" fill="%s" stroke="%s" stroke-width="1.6"/>'
                '<path d="M-30 -8 Q-28 2 -32 8 M-6 -10 Q-2 0 -6 10 M18 -12 Q22 0 18 10" stroke="%s" stroke-width="1.4" fill="none"/>'
                '<ellipse cx="46" cy="-2" rx="7" ry="10" fill="#F2A71E" stroke="%s" stroke-width="1.4"/></g>') % (t, col, dk, dk, dk)
    if kind == 'stick':
        return ('<g transform="%s"><rect x="-55" y="-9" width="110" height="18" rx="7" fill="%s" stroke="%s" stroke-width="1.4"/>'
                '<path d="M-50 -2 H48 M-50 4 H44" stroke="%s" stroke-width="1" opacity=".6"/>'
                '<path d="M55 -9 a9 9 0 1 1 0 18 a5 5 0 1 1 0 -10" fill="%s" stroke="%s" stroke-width="1.4"/></g>') % (t, col, dk, dk, lt, dk)
    if kind == 'leaf':
        return '<g transform="%s"><path d="M-9 0 Q0 -6 9 0 Q0 6 -9 0Z" fill="%s" stroke="%s" stroke-width=".8"/></g>' % (t, col, dk)
    if kind == 'star':
        arms = ''.join('<g transform="rotate(%d)"><path d="M0 0 L5 -6 L26 -2 Q30 0 26 2 L5 6Z" fill="%s" stroke="%s" stroke-width="1"/><ellipse cx="15" rx="4" ry="2.6" fill="#C08A3E"/></g>' % (a, col, dk) for a in range(0, 360, 45))
        return '<g transform="%s">%s<circle r="5" fill="%s"/></g>' % (t, arms, dk)
    if kind == 'thread':
        return ('<g transform="%s"><path d="M-16 0 C-8 -5 6 4 16 -2" stroke="%s" stroke-width="2.4" fill="none" stroke-linecap="round"/>'
                '<path d="M14 -2 l6 -3 M14 -2 l6 2" stroke="#F2A71E" stroke-width="1.6" stroke-linecap="round"/></g>') % (t, col)
    if kind == 'grain':
        return '<g transform="%s"><ellipse rx="12" ry="2.6" fill="%s" stroke="#D8CDB2" stroke-width=".8"/></g>' % (t, col)
    if kind == 'mix':
        k = rnd.choice(['clove', 'pod', 'round', 'star', 'stick'])
        c = {'clove': '#5A2E1B', 'pod': '#7E9640', 'round': '#2A211E', 'star': '#6B3A22', 'stick': '#8E4F26'}[k]
        return piece(k, x, y, rot, c, s * (.6 if k in ('star', 'stick') else 1), rnd)
    return ''


def draw(key, spec):
    label, bg, powder, kind, whole, full = spec
    rnd = random.Random(key)
    cx, cy, R = 300, 292, 196
    out = ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 600 600" role="img" aria-label="%s in a brass katori (illustration)">' % label,
           '<defs>',
           '<radialGradient id="rim" cx=".38" cy=".32" r=".8"><stop offset="0" stop-color="#F3D48A"/><stop offset=".55" stop-color="#C9963F"/><stop offset="1" stop-color="#8A5E22"/></radialGradient>',
           '<radialGradient id="pw" cx=".42" cy=".38" r=".7"><stop offset="0" stop-color="%s"/><stop offset=".7" stop-color="%s"/><stop offset="1" stop-color="%s"/></radialGradient>' % (shade(powder, 1.25), powder, shade(powder, .72)),
           '<radialGradient id="sh" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#3A1A0A" stop-opacity=".32"/><stop offset="1" stop-color="#3A1A0A" stop-opacity="0"/></radialGradient>',
           '<clipPath id="in"><circle cx="%d" cy="%d" r="%d"/></clipPath>' % (cx, cy, R - 22),
           '</defs>',
           '<rect width="600" height="600" fill="%s"/>' % bg,
           '<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="url(#sh)"/>' % (cx + 14, cy + 22, R + 30, R + 18),
           '<circle cx="%d" cy="%d" r="%d" fill="url(#rim)"/>' % (cx, cy, R),
           '<circle cx="%d" cy="%d" r="%d" fill="none" stroke="#FFF1C9" stroke-opacity=".55" stroke-width="3"/>' % (cx, cy, R - 6),
           '<circle cx="%d" cy="%d" r="%d" fill="#6E4716"/>' % (cx, cy, R - 20),
           '<g clip-path="url(#in)">',
           '<circle cx="%d" cy="%d" r="%d" fill="url(#pw)"/>' % (cx, cy, R - 22)]
    # speckle the powder so it reads as ground spice, not flat paint
    for _ in range(520):
        a, d = rnd.uniform(0, 6.283), (R - 24) * math.sqrt(rnd.random())
        out.append('<circle cx="%.1f" cy="%.1f" r="%.1f" fill="%s" opacity="%.2f"/>' % (
            cx + d * math.cos(a), cy + d * math.sin(a), rnd.uniform(.8, 2.4),
            shade(powder, rnd.choice([.6, .75, 1.3, 1.45])), rnd.uniform(.35, .8)))
    if full:
        n = {'thread': 260, 'grain': 300, 'seed': 230, 'round': 150, 'tiny': 520, 'pod': 46, 'clove': 70, 'stick': 9, 'leaf': 260, 'star': 13, 'chilli': 14}.get(kind, 60)
        for _ in range(n):
            a, d = rnd.uniform(0, 6.283), (R - 30) * math.sqrt(rnd.random())
            out.append(piece(kind, cx + d * math.cos(a), cy + d * math.sin(a), rnd.uniform(0, 360), whole, rnd.uniform(.85, 1.15), rnd))
    else:
        # a little heap in the centre with a highlight
        out.append('<ellipse cx="%d" cy="%d" rx="70" ry="52" fill="%s" opacity=".55"/>' % (cx - 18, cy - 22, shade(powder, 1.3)))
    out.append('</g>')
    out.append('<circle cx="%d" cy="%d" r="%d" fill="none" stroke="#5A3A10" stroke-opacity=".35" stroke-width="2"/>' % (cx, cy, R - 21))
    # whole pieces resting beside the katori
    spots = [(118, 520, -18), (486, 528, 24), (528, 452, 70), (80, 430, 40), (170, 560, 8)]
    if kind in ('chilli', 'root', 'stick'):
        spots = spots[:3]
    for x, y, r in spots:
        out.append(piece(kind, x, y, r + rnd.uniform(-10, 10), whole, 1.9 if kind in ('seed', 'round', 'tiny', 'clove', 'leaf') else (1.4 if kind in ('pod', 'mix', 'star') else 1), rnd))
        if kind in ('seed', 'round', 'tiny', 'leaf'):
            for _ in range(5):
                out.append(piece(kind, x + rnd.uniform(-26, 26), y + rnd.uniform(-18, 18), rnd.uniform(0, 360), whole, 1.6, rnd))
    out.append('</svg>')
    return '\n'.join(out)


def bowl(key, cx, cy, R, uid):
    """One katori seen from above, as an SVG group with its own ids (for combo images)."""
    label, bg, powder, kind, whole, full = SPICES[key]
    rnd = random.Random(key + uid)
    k = R / 196.0
    d = ['<radialGradient id="rim%s" cx=".38" cy=".32" r=".8"><stop offset="0" stop-color="#F3D48A"/><stop offset=".55" stop-color="#C9963F"/><stop offset="1" stop-color="#8A5E22"/></radialGradient>' % uid,
         '<radialGradient id="pw%s" cx=".42" cy=".38" r=".7"><stop offset="0" stop-color="%s"/><stop offset=".7" stop-color="%s"/><stop offset="1" stop-color="%s"/></radialGradient>' % (uid, shade(powder, 1.25), powder, shade(powder, .72)),
         '<clipPath id="in%s"><circle cx="%d" cy="%d" r="%d"/></clipPath>' % (uid, cx, cy, R - 22 * k)]
    b = ['<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="#3A1A0A" opacity=".22"/>' % (cx + 10 * k, cy + 18 * k, R + 8, R),
         '<circle cx="%d" cy="%d" r="%d" fill="url(#rim%s)"/>' % (cx, cy, R, uid),
         '<circle cx="%d" cy="%d" r="%.1f" fill="none" stroke="#FFF1C9" stroke-opacity=".55" stroke-width="2.5"/>' % (cx, cy, R - 6 * k),
         '<circle cx="%d" cy="%d" r="%.1f" fill="#6E4716"/>' % (cx, cy, R - 20 * k),
         '<g clip-path="url(#in%s)"><circle cx="%d" cy="%d" r="%.1f" fill="url(#pw%s)"/>' % (uid, cx, cy, R - 22 * k, uid)]
    for _ in range(int(380 * k)):
        a, dd = rnd.uniform(0, 6.283), (R - 24 * k) * math.sqrt(rnd.random())
        b.append('<circle cx="%.1f" cy="%.1f" r="%.1f" fill="%s" opacity="%.2f"/>' % (cx + dd * math.cos(a), cy + dd * math.sin(a), rnd.uniform(.8, 2.2), shade(powder, rnd.choice([.6, .75, 1.3, 1.45])), rnd.uniform(.35, .8)))
    if full:
        n = {'thread': 260, 'grain': 300, 'seed': 230, 'round': 150, 'tiny': 520, 'pod': 46, 'clove': 70, 'stick': 9, 'leaf': 260, 'star': 13, 'chilli': 14}.get(kind, 60)
        for _ in range(int(n * k * k * 1.3)):
            a, dd = rnd.uniform(0, 6.283), (R - 30 * k) * math.sqrt(rnd.random())
            b.append(piece(kind, cx + dd * math.cos(a), cy + dd * math.sin(a), rnd.uniform(0, 360), whole, rnd.uniform(.85, 1.15), rnd))
    else:
        b.append('<ellipse cx="%d" cy="%d" rx="%d" ry="%d" fill="%s" opacity=".55"/>' % (cx - 18 * k, cy - 22 * k, 70 * k, 52 * k, shade(powder, 1.3)))
    b.append('</g><circle cx="%d" cy="%d" r="%.1f" fill="none" stroke="#5A3A10" stroke-opacity=".35" stroke-width="2"/>' % (cx, cy, R - 21 * k))
    return d, b


LAYOUT = {  # bowl centres and radius on a 1200 x 960 canvas
    3: ([(345, 360), (855, 360), (600, 640)], 200),
    4: ([(370, 300), (830, 300), (370, 665), (830, 665)], 175),
    5: ([(250, 330), (600, 300), (950, 330), (425, 650), (775, 650)], 158),
}


def combo(key, spec):
    label, bg, items = spec
    pos, R = LAYOUT[len(items)]
    rnd = random.Random(key)
    defs, body = ['<linearGradient id="wood" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#B97E45"/><stop offset="1" stop-color="#8A5427"/></linearGradient>'], []
    for i, (it, (x, y)) in enumerate(zip(items, pos)):
        d, b = bowl(it, x, y, R, '%d' % i)
        defs += d; body += b
    out = ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 960" role="img" aria-label="%s: %s (illustration)">' % (label, ', '.join(SPICES[i][0] for i in items)),
           '<defs>'] + defs + ['</defs>',
           '<rect width="1200" height="960" fill="%s"/>' % bg,
           '<rect x="70" y="110" width="1060" height="760" rx="80" fill="#3A1A0A" opacity=".18" transform="translate(14 18)"/>',
           '<rect x="70" y="110" width="1060" height="760" rx="80" fill="url(#wood)"/>',
           '<rect x="92" y="132" width="1016" height="716" rx="62" fill="none" stroke="#E2B27A" stroke-opacity=".45" stroke-width="3"/>']
    for _ in range(26):
        y = rnd.uniform(150, 840)
        out.append('<path d="M110 %.0f Q600 %.0f 1090 %.0f" stroke="#6E3E18" stroke-opacity=".18" stroke-width="%.1f" fill="none"/>' % (y, y + rnd.uniform(-18, 18), y + rnd.uniform(-8, 8), rnd.uniform(1, 2.6)))
    out += body
    out.append('</svg>')
    return '\n'.join(out)


if __name__ == '__main__':
    os.makedirs(OUT, exist_ok=True)
    for k, v in SPICES.items():
        with open(os.path.join(OUT, k + '.svg'), 'w', encoding='utf-8') as f:
            f.write(draw(k, v))
    for k, v in COMBOS.items():
        with open(os.path.join(OUT, k + '.svg'), 'w', encoding='utf-8') as f:
            f.write(combo(k, v))
    print('wrote', len(SPICES), 'spice and', len(COMBOS), 'combo illustrations to', os.path.abspath(OUT))
