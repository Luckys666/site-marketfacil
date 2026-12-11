"""Artes com o benefício confirmado em 10/12/2026: Jodda.ia (MARKETFACIL30 = 30% por 3 meses) e JoomPro (MARKETFACIL10 = 10% na primeira compra).

As artes de 09/12 diziam "o parceiro define o valor", o que contradiz o benefício publicado agora.
Reaproveita o gerador original pelo carregador de ../artes-sem-link/gerar.py (mesmas trocas sem a palavra "link")
e, para a JoomPro, o ticket da Gaja de ../artes-joompro-codigo/gerar.py.

Uso:  python wordpress/conteudo/artes-cupom-percentual/gerar.py [pasta cupons-explicativas]
Saída: saida/*-v5.webp, manifesto.json e previa-200px.jpg

Regras: nenhuma data, nenhum "R$", nenhuma palavra "link"; o único percentual permitido é o do benefício da página.
Nome no site: o mesmo da arte que está no ar com "-v5" (as mídias antigas ficam na biblioteca, sem uso).
"""
import importlib.util, io, json, re, sys
from pathlib import Path

AQUI = Path(__file__).resolve().parent
SAIDA = AQUI / 'saida'


def carregar(nome, arquivo):
    spec = importlib.util.spec_from_file_location(nome, arquivo)
    m = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(m)
    return m


SL = carregar('sem_link', AQUI.parent / 'artes-sem-link' / 'gerar.py')
JP = carregar('joompro_codigo', AQUI.parent / 'artes-joompro-codigo' / 'gerar.py')

J30 = 'MARKETFACIL30'
JODDA = dict(
    passos=[('Acesse pela Marketfacil', f'O botão da Marketfacil já leva o {J30} preenchido no pagamento.'),
            ('Escolha o plano', 'Escolha o plano pelo volume mensal de pedidos.'),
            ('Confira os 30%', f'Sem o botão, digite {J30}. Confira o desconto antes de pagar.')],
    faq=[('Funciona com ERP?', 'Segundo a Jodda.ia, lê Bling, Tiny e UpSeller sem alterar os dados.'),
         ('Tem aplicativo?', 'A página consultada informa app para iPhone e Android.'),
         ('Quanto é o desconto?', f'30% por 3 meses na assinatura, com o {J30}.')],
    aplicar='Já vai preenchido pelo botão da Marketfacil; sem ele, digite no pagamento.',
    extras_troca={
        'jodda desconto': ('30% por 3 meses', f'Com o {J30}, a assinatura sai com 30% de desconto nos 3 primeiros meses.'),
        'jodda planos': ('Plano pelo volume de pedidos', f'Escolha o plano pelos pedidos do mês. O {J30} dá 30% por 3 meses.'),
    },
)

J10 = JP.CODIGO
JOOMPRO = dict(JP.JOOMPRO)
JOOMPRO['passos'] = [JOOMPRO['passos'][0], JOOMPRO['passos'][1],
                     ('Use na primeira compra', f'{J10} dá 10% na primeira importação. Confira a cotação antes de fechar.')]
JOOMPRO['faq'] = [(p, ('10% na primeira compra. Confira na cotação antes de fechar.' if p == 'Quanto é o desconto?' else r)) for p, r in JOOMPRO['faq']]
JOOMPRO['extras'] = [(k, f'Primeira compra: 10%', f'{J10} dá 10% de desconto na primeira importação pela JoomPro.') if k == 'cupom joompro primeira compra' else (k, t, x)
                     for k, t, x in JOOMPRO['extras']]

PAGINAS = [
    ('jodda-ia', J30, '30%', JODDA),
    ('joompro', J10, '10%', JOOMPRO),
]


def site(nome):
    return nome[:-5] + '-v5.webp'


def main():
    from PIL import Image
    from playwright.sync_api import sync_playwright
    ns = SL.carregar_gerador()
    ns['TICKET'] = JP.TICKET
    ns_original = SL.carregar_gerador(corrigir=False)
    import conteudo
    linhas, miniaturas = [], []
    SAIDA.mkdir(exist_ok=True)
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True, executable_path=SL.CHROME)
        try:
            page = browser.new_page(device_scale_factor=1)
            for slug, codigo, pct, mudar in PAGINAS:
                original = next(p for p in conteudo.P if p['slug'] == slug)
                mudar = dict(mudar)
                troca = mudar.pop('extras_troca', {})
                base = {**original, **mudar}
                if troca:
                    base['extras'] = [(k, *troca[k]) if k in troca else (k, t, x) for k, t, x in base['extras']]
                p = SL.trocar(base)
                if slug == 'joompro':
                    p = SL.trocar({**original, **JOOMPRO, 'codigo': codigo})
                originais = {r['index']: r for r in ns_original['records'](original)}
                atuais = {r['index']: r for r in ns['records'](SL.trocar({**original, **(JP.JOOMPRO if slug == 'joompro' else {})}))}
                for r in ns['records'](p):
                    altura = ns['HEIGHTS'][r['index']]
                    tudo = SL.texto_desenhado(p, r) + r['file'] + r['alt'] + r['caption']
                    assert not re.search('link', tudo, re.I), r['file']
                    assert 'R$' not in tudo and not re.search(r'\b20\d\d\b|\d{1,2}/\d{1,2}', tudo), (r['file'], 'data ou valor')
                    assert set(re.findall(r'\d+ ?%', tudo)) <= {pct}, (r['file'], re.findall(r'\d+ ?%', tudo))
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
                    assert codigo in visivel, (r['file'], 'sem o código')
                    arte = SAIDA / site(r['file'])
                    foto = Image.open(io.BytesIO(page.screenshot())).convert('RGB')
                    for q in [91, 87, 83, 79, 75, 71, 67, 63, 59]:
                        foto.save(arte, 'WEBP', quality=q, method=6)
                        if arte.stat().st_size <= 60000:
                            break
                    assert arte.stat().st_size <= 60000, (arte, arte.stat().st_size)
                    antes = atuais.get(r['index'], originais[r['index']])
                    linhas.append(dict(parceiro=p['nome'], slug=p['slug'], pagina=slug, indice=r['index'], arquivo=arte.name,
                                       arquivo_site=arte.name, arquivo_antes=antes['file'],
                                       alt=r['alt'], legenda=r['caption'], alt_antes=antes['alt'], legenda_antes=antes['caption'],
                                       largura=1200, altura=altura, bytes=arte.stat().st_size))
                    miniaturas.append(Image.open(arte).resize((200, round(altura / 6)), Image.Resampling.LANCZOS))
                    print('ok', arte.name, arte.stat().st_size, flush=True)
        finally:
            browser.close()
    (AQUI / 'manifesto.json').write_text(json.dumps(linhas, ensure_ascii=False, indent=2) + '\n', encoding='utf8')
    grade = Image.new('RGB', (6 * 212 + 12, 4 * 262 + 12), '#e9e8ff')
    for i, im in enumerate(miniaturas):
        grade.paste(im, (12 + (i % 6) * 212, 12 + (i // 6) * 262))
    grade.save(AQUI / 'previa-200px.jpg', quality=90)
    print('TOTAL', len(linhas))


if __name__ == '__main__':
    main()
