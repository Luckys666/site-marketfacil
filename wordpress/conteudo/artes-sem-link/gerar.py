"""Refaz, sem a palavra "link", as artes explicativas que a tinham (regra do Lucas, 09/12/2026).

Reaproveita o gerador original (seo-cupons-artes/artes/cupons-explicativas/renderizar.py)
sem alterá-lo: lê o código dele, troca os textos e grava só as artes afetadas nesta pasta.

Uso:  python gerar.py [caminho da pasta cupons-explicativas]
Saída: saida/*.webp, ticket-joompro-indicacao.png, manifesto.json e previa-200px.jpg
"""
import io, json, re, sys
from pathlib import Path

AQUI = Path(__file__).resolve().parent
ORIGEM = Path(sys.argv[1] if len(sys.argv) > 1 else AQUI.parents[3] / 'seo-cupons-artes' / 'artes' / 'cupons-explicativas')
SAIDA = AQUI / 'saida'
TICKET = AQUI / 'ticket-joompro-indicacao.png'
CHROME = 'D:/marketfacil-pesado/caches/ms-playwright/chromium_headless_shell-1228/chrome-headless-shell-win64/chrome-headless-shell.exe'

# Trocas de texto, na ordem. Cada uma vale para qualquer texto do conteúdo do gerador.
TROCAS = [
    ('Copie MARKETFACIL30, abra o link e escolha', 'Copie MARKETFACIL30, acesse pela Marketfacil e escolha'),
    ('Abra pelo link', 'Acesse pela Marketfacil'),
    ('Entre na Olist pelo link de parceria da Marketfacil.', 'Entre na Olist pela indicação da Marketfacil.'),
    ('O link preenche o código?', 'O código já vem preenchido?'),
    ('No cadastro: o link preenche; se faltar', 'No cadastro: o código vem preenchido; se faltar'),
    ('O link da Marketfacil já preenche o código.', 'O acesso pela Marketfacil já preenche o código.'),
    ('Abra o link de parceria e confira o preenchimento', 'Acesse pela Marketfacil e confira o preenchimento'),
    ('Entre pelo link da Marketfacil e crie', 'Acesse pela Marketfacil e crie'),
    ('A indicação da Marketfacil vale pelo link de parceria.', 'A indicação da Marketfacil vale pelo botão da página.'),
    ('Abra o link de parceria e crie a conta da empresa', 'Acesse pela Marketfacil e crie a conta da empresa'),
    ('A Marketfacil indica pelo link de parceria.', 'A indicação é da Marketfacil.'),
    ('Primeira compra: use o link', 'Primeira compra: acesse pela Marketfacil'),
    ('Indicação pelo link', 'Indicação da Marketfacil'),
    ('a indicação segue no link de parceria', 'a indicação segue no acesso'),
    ('Entre pelo link da Marketfacil. Escolha', 'Acesse pela Marketfacil. Escolha'),
    ('aberta pelo link da Marketfacil', 'aberta pela Marketfacil'),
    ('Abra o link e escolha e-CNPJ', 'Acesse pela Marketfacil e escolha e-CNPJ'),
    ('Abra o link da Marketfacil, crie a conta', 'Acesse pela Marketfacil, crie a conta'),
    (' pelo link da Marketfacil', ' pela Marketfacil'),
]

# Trocas no código do gerador (rótulo da faixa, título da arte "como aplicar" e cena da Gaja com ticket).
TROCAS_CODIGO = [
    ("'Link de parceria Marketfacil'", "'Indicação Marketfacil'"),
    ("'Link de parceria<br>Marketfacil'", "'Indicação<br>Marketfacil'"),
    ("title='Use o link da Marketfacil'", "title='Acesse pela Marketfacil'"),
    ("uri(B/'personagem'/'gaja-3d'/pose)", "uri(TICKET if pose=='ticket-joompro.png' else B/'personagem'/'gaja-3d'/pose)"),
]


def trocar(obj):
    if isinstance(obj, str):
        for a, b in TROCAS:
            obj = obj.replace(a, b)
        return obj
    if isinstance(obj, list):
        return [trocar(x) for x in obj]
    if isinstance(obj, tuple):
        return tuple(trocar(x) for x in obj)
    if isinstance(obj, dict):
        return {k: trocar(v) for k, v in obj.items()}
    return obj


def carregar_gerador(corrigir=True):
    fonte = (ORIGEM / 'renderizar.py').read_text(encoding='utf8')
    fonte = re.sub(r"shutil\.copytree\([^\n]*\n", '', fonte)  # não escreve nada na pasta original
    fonte = fonte.replace("if __name__=='__main__':main()", '')
    for a, b in (TROCAS_CODIGO if corrigir else []):
        assert fonte.count(a) == 1, a
        fonte = fonte.replace(a, b)
    sys.path.insert(0, str(ORIGEM))
    ns = {'__file__': str(ORIGEM / 'renderizar.py'), '__name__': 'gerador_original', 'TICKET': TICKET}
    exec(compile(fonte, str(ORIGEM / 'renderizar.py'), 'exec'), ns)
    return ns


def texto_desenhado(p, r):
    """Tudo o que aparece escrito na arte."""
    partes = [r['title'], r['label'], p['nome'] + ' · Indicação Marketfacil']
    partes += [a + ' ' + b for a, b in r['items']]
    return ' '.join(partes)


def afetadas(ns, P):
    """Artes cujo texto desenhado ou nome de arquivo tinham "link" no gerador original."""
    out = set()
    for p in P:
        for r in ns['records'](p):
            hero = '' if p['codigo'] else ('Indicação Marketfacil' if p.get('servico') else 'Link de parceria Marketfacil')
            cena = 'Link Marketfacil' if p['slug'] == 'joompro' else ''
            if re.search('link', texto_desenhado(p, r) + hero + cena + r['file'], re.I):
                out.add((p['slug'], r['index']))
    return out


def ticket(page, ns):
    """Cobre o "Link Marketfacil" pintado no ticket da Gaja e escreve "Indicação Marketfacil" no mesmo lugar."""
    origem = ORIGEM / 'personagem' / 'gaja-3d' / 'ticket-joompro.png'
    from PIL import Image
    w, h = Image.open(origem).size
    html = f'''<!doctype html><meta charset="utf-8"><style>{ns['FONTS']}
    *{{margin:0}}html,body{{width:{w}px;height:{h}px;background:transparent}}
    img{{position:absolute;left:0;top:0;width:{w}px;height:{h}px}}
    .t{{position:absolute;left:293px;top:197px;width:372px;height:168px;transform:translate(-50%,-50%) rotate(-10.5deg);
       background:linear-gradient(180deg,#fbe9d6,#f7e3cf);border-radius:6px;display:flex;flex-direction:column;align-items:center;justify-content:center;
       font-family:'Urbanist',sans-serif;font-weight:800;color:#0b0b0b;line-height:1;letter-spacing:-1.5px;text-align:center}}
    .a{{font-size:62px}}.b{{font-size:62px}}</style>
    <img src="{ns['uri'](origem)}"><div class="t"><span class="a">Indicação</span><span class="b">Marketfacil</span></div>'''
    page.set_viewport_size({'width': w, 'height': h})
    page.set_content(html)
    page.evaluate('document.fonts.ready')
    page.wait_for_function('Array.from(document.images).every(i=>i.complete&&i.naturalWidth>0)')
    page.screenshot(path=str(TICKET), omit_background=True)


def main():
    from PIL import Image
    from playwright.sync_api import sync_playwright
    ns = carregar_gerador()
    ns_original = carregar_gerador(corrigir=False)
    import conteudo
    P_original = conteudo.P
    alvo = afetadas(ns_original, P_original)
    P = trocar(P_original)
    SAIDA.mkdir(exist_ok=True)
    linhas, miniaturas = [], []
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True, executable_path=CHROME)
        try:
            page = browser.new_page(device_scale_factor=1)
            ticket(page, ns)
            originais = {(p['slug'], r['index']): r for p in P_original for r in ns_original['records'](p)}
            for p in P:
                for r in ns['records'](p):
                    if (p['slug'], r['index']) not in alvo:
                        continue
                    altura = ns['HEIGHTS'][r['index']]
                    fonte = ns['document'](p, r)
                    assert not re.search('link', texto_desenhado(p, r) + r['file'] + r['alt'] + r['caption'], re.I), r['file']
                    page.set_viewport_size({'width': 1200, 'height': altura})
                    page.set_content(fonte)
                    page.evaluate('document.fonts.ready')
                    page.wait_for_function('Array.from(document.images).every(i=>i.complete&&i.naturalWidth>0)')
                    caixas = page.locator('.codigo,.indicacao,.servico,h1,.item,footer').evaluate_all(
                        'es=>es.map(e=>{let r=e.getBoundingClientRect();return {x:r.x,right:r.right,bottom:r.bottom,sw:e.scrollWidth,cw:e.clientWidth}})')
                    assert all(c['x'] >= 0 and c['right'] <= 1200 and c['bottom'] <= altura and c['sw'] <= c['cw'] for c in caixas), (r['file'], caixas)
                    conteudo_box = page.locator('.conteudo').bounding_box()
                    assert conteudo_box['y'] + conteudo_box['height'] < altura - 52, (r['file'], 'texto passou do limite')
                    visivel = page.evaluate('document.body.innerText')
                    assert 'link' not in visivel.lower(), (r['file'], visivel)
                    arte = SAIDA / r['file']
                    foto = Image.open(io.BytesIO(page.screenshot())).convert('RGB')
                    for q in [91, 87, 83, 79, 75, 71, 67, 63, 59]:
                        foto.save(arte, 'WEBP', quality=q, method=6)
                        if arte.stat().st_size <= 60000:
                            break
                    assert arte.stat().st_size <= 60000, (arte, arte.stat().st_size)
                    antes = originais[(p['slug'], r['index'])]
                    linhas.append(dict(parceiro=p['nome'], slug=p['slug'], pagina=p['url'].split('/')[-1], indice=r['index'], arquivo=r['file'],
                                       arquivo_site=r['file'][:-5] + '-v4.webp', arquivo_antes=antes['file'],
                                       alt=r['alt'], legenda=r['caption'], alt_antes=antes['alt'], legenda_antes=antes['caption'],
                                       largura=1200, altura=altura, bytes=arte.stat().st_size))
                    miniaturas.append(Image.open(arte).resize((200, round(altura / 6)), Image.Resampling.LANCZOS))
                    print('ok', r['file'], arte.stat().st_size, flush=True)
        finally:
            browser.close()
    (AQUI / 'manifesto.json').write_text(json.dumps(linhas, ensure_ascii=False, indent=2), encoding='utf8')
    colunas = 7
    grade = Image.new('RGB', (colunas * 212 + 12, ((len(miniaturas) + colunas - 1) // colunas) * 262 + 12), '#e9e8ff')
    for i, im in enumerate(miniaturas):
        grade.paste(im, (12 + (i % colunas) * 212, 12 + (i // colunas) * 262))
    grade.save(AQUI / 'previa-200px.jpg', quality=90)
    print('TOTAL', len(linhas))


if __name__ == '__main__':
    main()
