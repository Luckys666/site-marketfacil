"""Artes explicativas do Bling e do Olist Envios (10/12/2026), no padrão das outras 9 páginas.

Reaproveita o gerador original pelo carregador de ../artes-sem-link/gerar.py (mesmas trocas sem a palavra "link").
Cores da marca de cada parceiro, Lucas de camiseta preta (personagem/escolhido.png) nas artes 9 e 11.

Uso:  python wordpress/conteudo/artes-bling-envios/gerar.py [pasta cupons-explicativas]
Saída: saida/*.webp, manifesto.json e previa-200px.jpg

Regras: nenhuma data, nenhum "R$", nenhum percentual e nenhuma palavra "link". O benefício dos dois códigos
não foi confirmado na página pública do parceiro (10/12/2026), então as artes só mostram o código e o caminho.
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

COD = 'MARKETFACIL'

TEMAS = {
    'bling': ('#002726', '#effde9', 'Gestão de vendas',
              '<rect x="20" y="40" width="160" height="120" rx="14"/><path d="M20 75h160M50 105h40m-40 25h60m50-30 10 10 20-24"/>'),
    'olist-envios': ('#0a4ee4', '#eef5ff', 'Frete e etiquetas',
                     '<path d="M15 60h105v80H15zM120 85h40l25 30v25h-65z"/><circle cx="50" cy="150" r="16"/><circle cx="150" cy="150" r="16"/><path d="M35 85h50M35 110h35"/>'),
}

PAGINAS = [
    dict(slug='bling', nome='Bling', logo='bling.svg', codigo=COD, categoria='ERP para quem vende online', url='cupons/bling', busca='bling',
         o_que='O que o Bling faz',
         passos=[('Copie o código', f'Copie {COD} e acesse o Bling pela Marketfacil.'),
                 ('Escolha o plano', f'A página de planos aberta pela Marketfacil já guarda o {COD}.'),
                 ('Crie a conta', 'Comece o teste grátis e confira a condição antes de pagar.')],
         recursos=[('Vendas multicanal', 'Integre marketplaces, loja virtual e loja física.'),
                   ('Notas fiscais', 'Emita notas no mesmo sistema dos pedidos.'),
                   ('Estoque e financeiro', 'Controle estoque, contas a pagar e a receber.')],
         publico=[('Vende em marketplace', 'Centralize os pedidos de vários canais.'),
                  ('Emite muitas notas', 'Emita a nota no fluxo do pedido.'),
                  ('Está escolhendo ERP', 'Compare com o Olist Tiny antes de decidir.')],
         faq=[('Tem teste grátis?', 'Sim, sem cartão, segundo a página de planos do Bling.'),
              ('Quanto é o desconto?', 'O Bling define a condição do código. Confira antes de pagar.'),
              ('Bling ou Olist Tiny?', 'Veja o comparativo da Marketfacil antes de escolher.')],
         aplicar=f'Acesse pela Marketfacil: o {COD} vai junto para o cadastro.',
         extras=[('bling cupom', f'Código {COD}', 'A página de planos aberta pela Marketfacil já guarda o código para o cadastro.'),
                 ('bling erp cupom', 'ERP para quem vende online', 'Pedidos, estoque, notas fiscais e financeiro no mesmo sistema.'),
                 ('bling planos', 'Plano pelo volume de pedidos', 'Os planos mudam conforme os pedidos de marketplace no mês.'),
                 ('bling vale a pena', 'Teste antes de pagar', 'Comece pelo teste grátis e veja se o Bling serve para a sua operação.'),
                 ('cupom de desconto bling erp', 'O código vai no cadastro', 'Acesse pela Marketfacil e confira o código antes de assinar.'),
                 ('bling desconto', 'Confira antes de pagar', 'O Bling define a condição do código. Confira o valor na tela de pagamento.')]),
    dict(slug='olist-envios', nome='Olist Envios', logo='olist.svg', codigo=COD, categoria='Frete para quem vende online', url='cupons/olist-envios',
         busca='olist envios', o_que='O que o Olist Envios faz',
         passos=[('Escolha o botão', 'Conta nova: cadastro pela Marketfacil. Já usa o Tiny: segundo botão.'),
                 ('Confira o código', f'O acesso pela Marketfacil leva o {COD} para o cadastro.'),
                 ('Simule e envie', 'Informe CNPJ e CEP de coleta e simule o frete antes de enviar.')],
         recursos=[('Várias transportadoras', 'Frete sem contrato com cada transportadora.'),
                   ('Etiquetas', 'Etiqueta avulsa ou em massa, por planilha.'),
                   ('Coleta ou postagem', 'Coleta no endereço ou postagem em ponto parceiro.')],
         publico=[('Vende em qualquer canal', 'Marketplace, loja própria ou rede social.'),
                  ('Já usa o Olist Tiny', 'Ative o Envios dentro do ERP.'),
                  ('Quer comparar frete', 'Simule prazo e preço antes de fechar.')],
         faq=[('Precisa de CNPJ?', 'Sim. A Olist pede CNPJ e nota fiscal para usar o Envios.'),
              ('Precisa do ERP da Olist?', 'Não. Funciona integrado ao ERP ou sozinho.'),
              ('Quanto é o desconto?', 'A Olist define a condição do código. Confira antes de pagar.')],
         aplicar='Conta nova: botão de cadastro. Já usa o Tiny: botão do Envios no ERP.',
         extras=[('olist envios cupom', f'Código {COD}', 'O acesso pela Marketfacil leva o código para o cadastro do Envios da Olist.'),
                 ('envios da olist cupom', 'Já usa o Olist Tiny?', 'Ative o Envios dentro do ERP pelo segundo botão da página.'),
                 ('olist envios etiqueta', 'Etiqueta avulsa ou em massa', 'Gere uma etiqueta por vez ou várias de uma vez, por planilha.'),
                 ('olist envios vale a pena', 'Simule antes de enviar', 'Compare prazo e preço das transportadoras antes de gerar a etiqueta.'),
                 ('cupom de desconto envios da olist', 'O código vai no cadastro', 'Acesse pela Marketfacil e confira o código antes do primeiro envio.'),
                 ('olist envios frete', 'Coleta ou ponto de postagem', 'Escolha a coleta no endereço ou a postagem num ponto parceiro.')]),
]


def corrigir_genero(p, r):
    """O gerador escreve "O que a {nome} faz"; Bling e Olist Envios são masculinos."""
    errado = f'O que a {p["nome"]} faz'
    if r['title'] == errado:
        r['title'] = p['o_que']
        r['alt'] = r['alt'].replace(errado, p['o_que'])
        r['caption'] = r['caption'].replace(errado, p['o_que'])
    return r


def main():
    from PIL import Image
    from playwright.sync_api import sync_playwright
    ns = SL.carregar_gerador()
    ns['T'].update(TEMAS)
    linhas, miniaturas, vistos = [], [], set()
    SAIDA.mkdir(exist_ok=True)
    with sync_playwright() as pw:
        browser = pw.chromium.launch(headless=True, executable_path=SL.CHROME)
        try:
            page = browser.new_page(device_scale_factor=1)
            for p in PAGINAS:
                p = SL.trocar(p)
                for r in ns['records'](p):
                    r = corrigir_genero(p, r)
                    altura = ns['HEIGHTS'][r['index']]
                    tudo = SL.texto_desenhado(p, r) + r['file'] + r['alt'] + r['caption']
                    assert not re.search('link', tudo, re.I), r['file']
                    assert 'R$' not in tudo and not re.search(r'\b20\d\d\b|\d{1,2}/\d{1,2}', tudo), (r['file'], 'data ou valor')
                    assert not re.search(r'\d+ ?%', tudo), (r['file'], 'percentual')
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
                    assert COD in visivel, (r['file'], 'sem o código')
                    assert r['file'] not in vistos, ('nome repetido', r['file']); vistos.add(r['file'])
                    arte = SAIDA / r['file']
                    foto = Image.open(io.BytesIO(page.screenshot())).convert('RGB')
                    for q in [91, 87, 83, 79, 75, 71, 67, 63, 59]:
                        foto.save(arte, 'WEBP', quality=q, method=6)
                        if arte.stat().st_size <= 60000:
                            break
                    assert arte.stat().st_size <= 60000, (arte, arte.stat().st_size)
                    secao = ['passos', 'lead', 'para_quem', 'faq', 'resumo'][r['index']] if r['index'] < 5 else 'galeria'
                    linhas.append(dict(parceiro=p['nome'], slug=p['slug'], pagina=p['slug'], indice=r['index'], secao=secao,
                                       arquivo=arte.name, arquivo_site=arte.name, alt=r['alt'], legenda=r['caption'],
                                       personagem=bool(r['character']), largura=1200, altura=altura, bytes=arte.stat().st_size))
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
