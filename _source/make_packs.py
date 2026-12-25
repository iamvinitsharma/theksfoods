# Generates illustrative placeholder pack SVGs. Replace with original pack photos when supplied.
import os
OUT='assets/img/packs'
WORD='''<text x="{cx}" y="{y}" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-weight="700" font-size="{fs}" fill="{c}" letter-spacing="1">KS Khandaan</text>'''

def jar(name, label='#500C20', title='PREMIUM SAFFRON', hindi='केसर', sub='Kesar · Hand-sorted strands'):
    strands=''.join(f'<path d="M{70+i*11%150} {150+(i*37)%150} q{8-(i%5)*4} {-14-(i%3)*4} {10+(i%4)*3} {-26}" stroke="#B5140C" stroke-width="2.4" fill="none" stroke-linecap="round" opacity=".85"/>' for i in range(46))
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 400" role="img" aria-label="KS Khandaan {title.title()} jar (illustration)">
<defs>
<linearGradient id="g" x1="0" x2="1"><stop offset="0" stop-color="#7a5418"/><stop offset=".25" stop-color="#f3d58e"/><stop offset=".5" stop-color="#c9a45c"/><stop offset=".8" stop-color="#8a6420"/><stop offset="1" stop-color="#e8c77d"/></linearGradient>
<linearGradient id="gl" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity=".35"/><stop offset=".12" stop-color="#fff" stop-opacity=".05"/><stop offset=".85" stop-color="#fff" stop-opacity=".02"/><stop offset=".95" stop-color="#fff" stop-opacity=".28"/><stop offset="1" stop-color="#fff" stop-opacity=".05"/></linearGradient>
<linearGradient id="lb" x1="0" x2="1"><stop offset="0" stop-color="{label}" stop-opacity=".92"/><stop offset=".5" stop-color="{label}"/><stop offset="1" stop-color="#1a0509"/></linearGradient>
<radialGradient id="sh" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".45"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
<clipPath id="jc"><rect x="52" y="108" width="196" height="262" rx="26"/></clipPath>
</defs>
<ellipse cx="150" cy="384" rx="118" ry="12" fill="url(#sh)"/>
<rect x="52" y="108" width="196" height="262" rx="26" fill="#2a0a10" fill-opacity=".35"/>
<g clip-path="url(#jc)">{strands}</g>
<rect x="52" y="108" width="196" height="262" rx="26" fill="url(#gl)" stroke="#fff" stroke-opacity=".35" stroke-width="2"/>
<rect x="44" y="40" width="212" height="74" rx="12" fill="url(#g)"/>
<g stroke="#6d4a12" stroke-opacity=".35">{''.join(f'<line x1="{52+i*8}" y1="46" x2="{52+i*8}" y2="108"/>' for i in range(26))}</g>
<rect x="44" y="40" width="212" height="10" rx="5" fill="#fff" fill-opacity=".28"/>
<rect x="60" y="176" width="180" height="150" rx="6" fill="url(#lb)"/>
<rect x="68" y="184" width="164" height="134" rx="3" fill="none" stroke="#C9A45C" stroke-width="1.2"/>
<path d="M150 192 l6 8 l-6 8 l-6 -8z" fill="#E89B24"/>
{WORD.format(cx=150,y=232,fs=24,c="#F3D58E")}
<line x1="96" y1="244" x2="204" y2="244" stroke="#C9A45C" stroke-width=".8"/>
<text x="150" y="264" text-anchor="middle" font-family="Manrope, Arial, sans-serif" font-weight="700" font-size="11.5" letter-spacing="3" fill="#FFF8EC">{title}</text>
<text x="150" y="288" text-anchor="middle" font-family="serif" font-size="17" fill="#E89B24">{hindi}</text>
<text x="150" y="308" text-anchor="middle" font-family="Manrope, Arial, sans-serif" font-size="8" letter-spacing="1.5" fill="#C9A45C">{sub.upper()}</text>
</svg>'''

def box():
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 400" role="img" aria-label="KS Khandaan Saffron Rice Kit box (illustration)">
<defs>
<linearGradient id="f" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FFF8EC"/><stop offset="1" stop-color="#F1E2C6"/></linearGradient>
<linearGradient id="s" x1="0" x2="1"><stop offset="0" stop-color="#3a0a16"/><stop offset="1" stop-color="#500C20"/></linearGradient>
<radialGradient id="bw" cx=".5" cy=".3" r=".7"><stop offset="0" stop-color="#F6C453"/><stop offset=".7" stop-color="#E89B24"/><stop offset="1" stop-color="#B86E12"/></radialGradient>
<radialGradient id="sh" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".4"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
</defs>
<ellipse cx="160" cy="386" rx="140" ry="12" fill="url(#sh)"/>
<path d="M232 52 l52 -22 v318 l-52 30z" fill="url(#s)"/>
<path d="M36 52 l52 -22 h196 l-52 22z" fill="#E9D6B0"/>
<rect x="36" y="52" width="196" height="326" fill="url(#f)"/>
<rect x="36" y="52" width="196" height="72" fill="#500C20"/>
{WORD.format(cx=134,y=86,fs=24,c="#F3D58E")}
<text x="134" y="108" text-anchor="middle" font-family="Manrope, Arial, sans-serif" font-size="8.5" letter-spacing="3" fill="#C9A45C">ROYAL KITCHEN SERIES</text>
<text x="134" y="158" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-style="italic" font-size="30" fill="#500C20">Saffron</text>
<text x="134" y="186" text-anchor="middle" font-family="Cormorant Garamond, Georgia, serif" font-size="30" fill="#500C20">Rice Kit</text>
<ellipse cx="134" cy="266" rx="70" ry="22" fill="url(#bw)"/>
{''.join(f'<ellipse cx="{84+(i*29)%100}" cy="{254+(i*13)%22}" rx="7" ry="1.8" transform="rotate({(i*47)%180} {84+(i*29)%100} {254+(i*13)%22})" fill="{"#FFF3D6" if i%3 else "#F9D27A"}"/>' for i in range(40))}
{''.join(f'<path d="M{100+i*9} {256+(i%3)*5} q4 -5 9 -6" stroke="#B5140C" stroke-width="1.6" fill="none" stroke-linecap="round"/>' for i in range(8))}
<path d="M64 266 q70 70 140 0 v8 q-10 40 -70 44 q-60 -4 -70 -44z" fill="#9a6a24"/>
<path d="M64 266 q70 50 140 0" fill="none" stroke="#F3D58E" stroke-width="2"/>
<rect x="36" y="338" width="196" height="40" fill="#E89B24"/>
<text x="134" y="363" text-anchor="middle" font-family="Manrope, Arial, sans-serif" font-weight="700" font-size="10" letter-spacing="2.4" fill="#290D16">BASMATI · SAFFRON · SPICES</text>
</svg>'''

def pouch(slug, title, hindi, body, accent, dark, light='#FFF8EC', motif='dust'):
    if motif=='grain':
        m=''.join(f'<ellipse cx="{70+(i*37)%160}" cy="{250+(i*23)%70}" rx="11" ry="2.6" transform="rotate({(i*53)%180} {70+(i*37)%160} {250+(i*23)%70})" fill="#FFFDF6" stroke="#d8c7a2" stroke-width=".6"/>' for i in range(46))
    elif motif=='seed':
        m=''.join(f'<ellipse cx="{70+(i*37)%160}" cy="{250+(i*23)%70}" rx="6" ry="1.9" transform="rotate({(i*53)%180} {70+(i*37)%160} {250+(i*23)%70})" fill="#8a6a40"/>' for i in range(70))
    else:
        m=f'<ellipse cx="150" cy="290" rx="86" ry="34" fill="{accent}"/><ellipse cx="150" cy="282" rx="62" ry="20" fill="{accent}" style="filter:brightness(1.15)"/>'+''.join(f'<circle cx="{70+(i*37)%160}" cy="{248+(i*23)%80}" r="{1+(i%3)*.6}" fill="{accent}" opacity=".7"/>' for i in range(40))
    return f'''<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 300 400" role="img" aria-label="KS Khandaan {title.title()} pack (illustration)">
<defs>
<linearGradient id="p" x1="0" x2="1"><stop offset="0" stop-color="{body}" style="filter:brightness(.8)"/><stop offset=".15" stop-color="{body}"/><stop offset=".55" stop-color="{body}"/><stop offset=".9" stop-color="{dark}"/></linearGradient>
<linearGradient id="hl" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".2" stop-color="#fff" stop-opacity=".22"/><stop offset=".32" stop-color="#fff" stop-opacity="0"/><stop offset=".8" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".25"/></linearGradient>
<radialGradient id="sh" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#000" stop-opacity=".4"/><stop offset="1" stop-color="#000" stop-opacity="0"/></radialGradient>
<clipPath id="pc"><path d="M48 30 h204 l6 330 q-108 18 -216 0z"/></clipPath>
</defs>
<ellipse cx="150" cy="384" rx="118" ry="11" fill="url(#sh)"/>
<path d="M48 30 h204 l6 330 q-108 18 -216 0z" fill="url(#p)"/>
<g clip-path="url(#pc)">
<rect x="40" y="30" width="230" height="22" fill="{dark}"/>
<line x1="40" y1="62" x2="270" y2="62" stroke="#000" stroke-opacity=".18" stroke-width="2"/>
<rect x="66" y="84" width="168" height="128" rx="64" fill="{light}"/>
{WORD.format(cx=150,y=128,fs=22,c=dark)}
<line x1="104" y1="140" x2="196" y2="140" stroke="{accent}" stroke-width="1"/>
<text x="150" y="164" text-anchor="middle" font-family="Manrope, Arial, sans-serif" font-weight="800" font-size="12" letter-spacing="2.6" fill="{dark}">{title}</text>
<text x="150" y="190" text-anchor="middle" font-family="serif" font-size="16" fill="{accent}">{hindi}</text>
{m}
<rect x="40" y="0" width="230" height="400" fill="url(#hl)"/>
</g>
</svg>'''

os.makedirs(OUT,exist_ok=True)
files={
 'saffron-jar.svg':jar('saffron'),
 'saffron-jar-gold.svg':jar('saffron2',label='#290D16',title='SAFFRON SELECT',sub='Kesar · Long red threads'),
 'rice-kit.svg':box(),
 'basmati.svg':pouch('basmati','PREMIUM BASMATI','बासमती चावल','#F4E7CB','#C9A45C','#500C20',motif='grain'),
 'turmeric.svg':pouch('turmeric','TURMERIC POWDER','हल्दी','#E3A21A','#F2C230','#5a1a08'),
 'red-chilli.svg':pouch('chilli','RED CHILLI POWDER','लाल मिर्च','#B3261E','#D83A22','#3d0a0a'),
 'cumin.svg':pouch('cumin','WHOLE CUMIN','जीरा','#6B4A2B','#8a6a40','#2b1a0d',motif='seed'),
 'garam-masala.svg':pouch('garam','GARAM MASALA','गरम मसाला','#5b1d1d','#9b4a24','#24211D'),
}
for f,s in files.items():
    open(os.path.join(OUT,f),'w',encoding='utf-8').write(s)
print('ok',list(files))
