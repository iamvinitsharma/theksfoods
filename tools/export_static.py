"""Export the PHP prototype to plain HTML for GitHub Pages.

Crawls the local XAMPP site (http://localhost/theksfoods/), saves every page as
.html, rewrites .php links, and copies assets. Output folder is the first argument.

    python tools/export_static.py C:/path/to/_site
"""
import re
import shutil
import sys
import urllib.error
import urllib.request
from pathlib import Path
from urllib.parse import parse_qs, urlsplit

ROOT = Path(__file__).resolve().parent.parent
BASE = '/theksfoods/'
ORIGIN = 'http://localhost'
OUT = Path(sys.argv[1])

LINK = re.compile(r'(?P<b>/theksfoods/|\\/theksfoods\\/)(?P<f>index|shop|product|page|checkout|account|404)\.php(?P<q>\?[^"\'\s<>)]*)?')


def static_name(f, q):
    """Map a PHP page plus its query string to a flat .html filename."""
    args = parse_qs((q or '').lstrip('?').replace('&amp;', '&'))
    if f == 'index':
        return ''
    if f == 'product' and 'p' in args:
        return 'product-' + args['p'][0] + '.html'
    if f == 'page' and 'p' in args:
        return 'page-' + args['p'][0] + '.html'
    if f == 'shop' and 'cat' in args:
        return 'shop-' + args['cat'][0] + '.html'
    return f + '.html'


def split_hash(q):
    q = q or ''
    return (q.split('#', 1)[0], '#' + q.split('#', 1)[1]) if '#' in q else (q, '')


def rewrite(html):
    def sub(m):
        q, frag = split_hash(m.group('q'))
        return m.group('b') + static_name(m.group('f'), q) + frag
    return LINK.sub(sub, html)


def fetch(path):
    try:
        with urllib.request.urlopen(ORIGIN + path) as r:
            return r.read().decode('utf-8')
    except urllib.error.HTTPError as e:  # 404.php answers with status 404 on purpose
        return e.read().decode('utf-8')


def main():
    if OUT.exists():
        shutil.rmtree(OUT)
    OUT.mkdir(parents=True)
    todo, seen = [BASE + 'index.php', BASE + '404.php'], set()
    while todo:
        path = todo.pop()
        m = LINK.match(path)
        key = static_name(m.group('f'), split_hash(m.group('q'))[0]) if m else ''
        if key in seen:
            continue
        seen.add(key)
        html = fetch(path)
        for lm in LINK.finditer(html):
            url = BASE + lm.group('f') + '.php' + split_hash(lm.group('q'))[0].replace('&amp;', '&')
            q = parse_qs(urlsplit(url).query)
            if 's' in q or 'sort' in q:
                continue
            todo.append(url)
        (OUT / (key or 'index.html')).write_text(rewrite(html), encoding='utf-8')
    shutil.copytree(ROOT / 'assets', OUT / 'assets')
    js = OUT / 'assets' / 'js' / 'ks.js'
    js.write_text(rewrite(js.read_text(encoding='utf-8')).replace("'checkout.php'", "'checkout.html'"), encoding='utf-8')
    shutil.copy(ROOT / 'robots.txt', OUT / 'robots.txt')
    (OUT / '.nojekyll').write_text('')
    print(len(seen), 'pages:', ', '.join(sorted(seen)))
    left = [str(p.relative_to(OUT)) for p in OUT.glob('*.html') if re.search(r'theksfoods/[a-z0-9]+\.php', p.read_text(encoding='utf-8'))]
    print('pages with local .php links left:', left or 'none')


if __name__ == '__main__':
    main()
