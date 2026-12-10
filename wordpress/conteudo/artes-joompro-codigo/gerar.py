"""JoomPro com cupom: MARKETFACIL10 na primeira compra (Lucas, 10/12/2026).

Refaz as 12 artes explicativas da JoomPro, que diziam "sem código confirmado", com o código.
Reaproveita o gerador original (seo-cupons-artes/artes/cupons-explicativas/renderizar.py) pelo
carregador de ../artes-sem-link/gerar.py, com as mesmas trocas sem a palavra "link".

Uso:  python wordpress/conteudo/artes-joompro-codigo/gerar.py [pasta cupons-explicativas]
Saída: saida/*.webp, ticket-joompro-marketfacil10.png, manifesto.json e previa-200px.jpg

Regra: nenhum percentual nem valor. O benefício do código não está publicado pela JoomPro
(conferido em 10/12/2026 em joom.pro/pt-br e nos termos de uso); as artes dizem só que o
cupom vale na primeira compra.
"""
import importlib.util, io, json, re, sys
from pathlib import Path

AQUI = Path(__file__).resolve().parent
SAIDA = AQUI / 'saida'
TICKET = AQUI / 'ticket-joompro-marketfacil10.png'
CODIGO = 'MARKETFACIL10'

spec = importlib.util.spec_from_file_location('sem_link', AQUI.parent / 'artes-sem-link' / 'gerar.py')
SL = importlib.util.module_from_spec(spec)
spec.loader.exec_module(SL)

JOOMPRO = dict(
    codigo=CODIGO,
    passos=[('Copie o código', f'Copie {CODIGO} e acesse a JoomPro pela Marketfacil.'),
            ('Crie a conta e cote', 'Crie a conta da empresa e peça a cotação no catálogo ou com um especialista.'),
            ('Use na primeira compra', f'Use {CODIGO} na primeira importação e confira a cotação antes de fechar.')],
    publico=[('Vai fazer a primeira importação', f'Use {CODIGO} na primeira compra pela JoomPro.'),
             ('Precisa calcular a margem', 'Peça a cotação com impostos e frete antes de comprar.'),
             ('Quer receber no próprio estoque', 'Confira os detalhes da entrega na cotação.')],
    faq=[('Qual é o cupom?', f'{CODIGO}, na primeira compra pela JoomPro.'),
         ('Quanto é o desconto?', 'A JoomPro define o benefício. Confira na cotação antes de fechar.'),
         ('É para pessoa física?', 'O site apresenta o serviço como importação para empresas.')],
    aplicar='Na primeira compra pela JoomPro; confira a cotação antes de fechar.',
    extras=[('joompro cupom', 'Cupom da primeira compra', f'{CODIGO} é o cupom da Marketfacil para a primeira importação pela JoomPro.'),
            ('cupom joompro primeira compra', f'Primeira compra: {CODIGO}', 'Use o código na primeira importação. O benefício e as regras são definidos pela JoomPro.'),
            ('joompro importação', 'Da China para empresas', 'A JoomPro oferece cotação em reais, com impostos e frete inclusos, segundo o site.'),
            ('joompro vale a pena', 'A margem decide', 'Compare a cotação final com seu preço de venda usando as calculadoras da Marketfacil.'),
            ('cupom joom pro', f'Cupom {CODIGO}', f'Acesse a JoomPro pela Marketfacil e use {CODIGO} na primeira compra.'),
            ('joompro é confiável', 'Antes de um pedido grande', 'Peça a cotação e confira prazo, frete e impostos incluídos antes de fechar.')],
)


def ticket(page, ns):
    """Ticket da Gaja com o código, no mesmo lugar do "Link Marketfacil" pintado na pose original."""
    origem = SL.ORIGEM / 'personagem' / 'gaja-3d' / 'ticket-joompro.png'
    from PIL import Image
    w, h = Image.open(origem).size
    html = f'''<!doctype html><meta charset="utf-8"><style>{ns['FONTS']}
    *{{margin:0}}html,body{{width:{w}px;height:{h}px;background:transparent}}
    img{{position:absolute;left:0;top:0;width:{w}px;height:{h}px}}
    .t{{position:absolute;left:293px;top:197px;width:372px;height:168px;transform:translate(-50%,-50%) rotate(-10.5deg);
       background:linear-gradient(180deg,#fbe9d6,#f7e3cf);border-radius:6px;display:flex;align-items:center;justify-content:center;
       font-family:'Urbanist',sans-serif;font-weight:800;color:#0b0b0b;line-height:1;letter-spacing:-1.5px;white-space:nowrap}}</style>
    <img src="{ns['uri'](origem)}"><div class="t"><span id="c">{CODIGO}</span></div>'''
    page.set_viewport_size({'width': w, 'height': h})
    page.set_content(html)
    page.evaluate('document.fonts.ready')
    page.wait_for_function('Array.from(document.images).every(i=>i.complete&&i.naturalWidth>0)')
    page.evaluate('''()=>{const c=document.getElementById('c');let s=64;c.style.fontSize=s+'px';
        while(c.getBoundingClientRect().width>340&&s>20){s-=1;c.style.fontSize=s+'px'}}''')
    page.screenshot(path=str(TICKET), omit_background=True)


def main():
    from PIL import Image
    from playwright.sync_api import sync_playwright
    ns = SL.carregar_gerador()
    ns['TICKET'] = TICKET
    ns_original = SL.carregar_gerador(corrigir=False)
    import conteudo
    original = next(p for p in conteudo.P if p['slug'] == 'joompro')
    p = SL.trocar({**original, **JOOMPRO})
    originais = {r['index']: r for r in ns_original['records'](original)}
    SAIDA.mkdir(exist_ok=True)
    linhas, miniaturas = [], []
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True, executable_path=SL.CHROME)
        try:
            page = browser.new_page(device_scale_factor=1)
            ticket(page, ns)
            for r in ns['records'](p):
                altura = ns['HEIGHTS'][r['index']]
                assert not re.search('link', SL.texto_desenhado(p, r) + r['file'] + r['alt'] + r['caption'], re.I), r['file']
                assert re.search('[0-9]+ ?%|R\\$', SL.texto_desenhado(p, r) + r['alt'] + r['caption']) is None, (r['file'], 'percentual ou valor')
                page.set_viewport_size({'width': 1200, 'height': altura})
                page.set_content(ns['document'](p, r))
                page.evaluate('document.fonts.ready')
                page.wait_for_function('Array.from(document.images).every(i=>i.complete&&i.naturalWidth>0)')
                caixas = page.locator('.codigo,.indicacao,.servico,h1,.item,footer').evaluate_all(
                    'es=>es.map(e=>{let r=e.getBoundingClientRect();return {x:r.x,right:r.right,bottom:r.bottom,sw:e.scrollWidth,cw:e.clientWidth}})')
                assert all(c['x'] >= 0 and c['right'] <= 1200 and c['bottom'] <= altura and c['sw'] <= c['cw'] for c in caixas), (r['file'], caixas)
                caixa = page.locator('.conteudo').bounding_box()
                assert caixa['y'] + caixa['height'] < altura - 52, (r['file'], 'texto passou do limite')
                visivel = page.evaluate('document.body.innerText')
                assert 'link' not in visivel.lower(), (r['file'], visivel)
                assert CODIGO in visivel, (r['file'], 'sem o código')
                arte = SAIDA / r['file']
                foto = Image.open(io.BytesIO(page.screenshot())).convert('RGB')
                for q in [91, 87, 83, 79, 75, 71, 67, 63, 59]:
                    foto.save(arte, 'WEBP', quality=q, method=6)
                    if arte.stat().st_size <= 60000:
                        break
                assert arte.stat().st_size <= 60000, (arte, arte.stat().st_size)
                antes = originais[r['index']]
                linhas.append(dict(parceiro=p['nome'], slug=p['slug'], pagina='joompro', indice=r['index'], arquivo=r['file'],
                                   arquivo_site=r['file'], arquivo_antes=antes['file'],
                                   alt=r['alt'], legenda=r['caption'], alt_antes=antes['alt'], legenda_antes=antes['caption'],
                                   largura=1200, altura=altura, bytes=arte.stat().st_size))
                miniaturas.append(Image.open(arte).resize((200, round(altura / 6)), Image.Resampling.LANCZOS))
                print('ok', r['file'], arte.stat().st_size, flush=True)
        finally:
            browser.close()
    (AQUI / 'manifesto.json').write_text(json.dumps(linhas, ensure_ascii=False, indent=2), encoding='utf8')
    grade = Image.new('RGB', (6 * 212 + 12, 2 * 262 + 12), '#e9e8ff')
    for i, im in enumerate(miniaturas):
        grade.paste(im, (12 + (i % 6) * 212, 12 + (i // 6) * 262))
    grade.save(AQUI / 'previa-200px.jpg', quality=90)
    print('TOTAL', len(linhas))


if __name__ == '__main__':
    main()
