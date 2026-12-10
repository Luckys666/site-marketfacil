"""Conteúdo de /cupons/bling/ e /cupons/olist-envios/ (10/12/2026, LUC-588, item 12).

Uso:  python wordpress/conteudo/cupons-novos/montar.py
Saída: paginas.json (campos por página) e a checagem das regras.

O que foi conferido, só lendo, sem cadastro e sem checkout (10/12/2026):
- Bling: https://www.bling.com.br/planos-e-precos/MARKETFACIL/ responde 200 (301 para a URL sem a barra final) e
  traz <input id="cupom_parceiro_planos" value="MARKETFACIL">; o scripts.js do tema grava o código no
  localStorage (cupom_parceiro_planos). Os preços mostrados são os mesmos da página sem o código. Nenhum
  desconto de parceiro aparece: sem número e sem conta em reais.
- Olist Envios: https://olist.com/envios/?parceiro=MARKETFACIL responde 200, grava o cookie codigoParceiro=MARKETFACIL
  e mostra o mesmo texto da página sem o parâmetro. Nenhum desconto do código aparece: sem número.
- erp.tiny.com.br/olist_envios?cupom=MARKETFACIL leva ao login do ERP (erp.olist.com), com o cupom guardado no
  redirecionamento. Não entramos.

Os campos "so_145" só existem na REST a partir do plugin 1.4.5 (mf_vantagem, mf_link2, mf_link2_rotulo,
mf_conferido_fonte). Com o 1.4.1 eles são ignorados, então o segundo destino do Olist Envios também vai
no texto (passos e resumo), com o mesmo rel, para a página funcionar nas duas versões.
"""
import json, re
from pathlib import Path

AQUI = Path(__file__).resolve().parent
REL = 'sponsored nofollow noopener'
HOJE = '2026-12-10'
COD = 'MARKETFACIL'

BLING = 'https://www.bling.com.br/planos-e-precos/MARKETFACIL/'
ENVIOS = 'https://olist.com/envios/?parceiro=MARKETFACIL'
ENVIOS_TINY = 'https://erp.tiny.com.br/olist_envios?cupom=MARKETFACIL'
POST_TINY_BLING = 'https://marketfacil.com.br/martketplaces/qual-o-melhor-tiny-ou-bling/'


def a(href, texto):
    return f'<a href="{href}" rel="{REL}" target="_blank">{texto}</a>'


PERMANENTE = f'{COD} é um cupom exclusivo e permanente da Marketfacil, não uma promoção com prazo.'

PAGINAS = [
    {
        'slug': 'bling',
        'title': 'Cupom de desconto Bling',
        'menu_order': 7,
        'capa': {'arquivo': 'cupom-bling-codigo-marketfacil.webp', 'alt': f'Cupom Bling {COD} - Marketfacil',
                 'legenda': f'Cupom Bling: {COD}', 'titulo': f'Cupom Bling {COD}'},
        'card': {'arquivo': 'cupom-bling-codigo-marketfacil-600x600.webp', 'alt': f'Cupom Bling {COD} - Marketfacil',
                 'legenda': f'Cupom Bling: {COD}', 'titulo': f'Cupom Bling {COD} (card)'},
        'meta': {
            'mf_parceiro': 'Bling',
            'mf_codigo': COD,
            'mf_codigo_status': 'confirmado',
            'mf_conferido_em': HOJE,
            'mf_link': BLING,
            'mf_link_rotulo': 'Ir para o Bling',
            'mf_site': 'https://www.bling.com.br/',
            'mf_tipo': 'sistema',
            'mf_categoria': 'ERP para quem vende online',
            'mf_beneficio': '',
            'mf_h1': f'Cupom Bling: código {COD} para assinar o ERP',
            'mf_titulo_seo': 'Cupom Bling {mes} {ano}: código ' + COD,
            'mf_meta_desc': f'Cupom Bling {COD}: a página de planos aberta pela Marketfacil já guarda o código. Veja como usar, para quem serve e o teste grátis do Bling.',
            'mf_resposta': (f'O cupom do Bling pela Marketfacil é <strong>{COD}</strong>. Em 10/12/2026, a página de planos do Bling '
                            'aberta pelo botão da Marketfacil já guardava esse código para o cadastro. A página pública não mostra '
                            'um desconto específico para o código: a condição é do Bling, e você confere o valor na tela de pagamento.'),
            'mf_resumo': [
                ['Código', f'<code>{COD}</code> (vai junto pelo botão da Marketfacil)'],
                ['Benefício', 'Definido pelo Bling. A página pública não mostra um desconto para o código (10/12/2026)'],
                ['Teste grátis', 'Sem cartão de crédito, nos planos Cobalto, Titânio e Diamante, segundo a página de planos'],
                ['O que é', 'Sistema de gestão (ERP) para quem vende em marketplace, loja virtual e loja física'],
                ['Conferido em', '10/12/2026: página de planos aberta com o código'],
            ],
            'mf_passos': [
                f'Copie o código <code>{COD}</code> no botão "Copiar".',
                'Acesse o Bling pelo botão "Ir para o Bling". A página de planos abre com o código da Marketfacil.',
                'Escolha o plano pelo número de pedidos de marketplace por mês e clique em "Comece grátis".',
                f'No cadastro ou na contratação, se aparecer o campo de cupom, confira se está <code>{COD}</code>. Confira o valor antes de pagar.',
            ],
            'mf_para_quem': [
                'Quem vende em marketplace e precisa juntar pedidos, estoque e notas fiscais num sistema só.',
                'Quem emite muitas notas e quer emitir no fluxo do pedido.',
                'Quem está escolhendo entre Bling e Olist Tiny e quer testar antes de pagar.',
            ],
            'mf_nao_serve': [
                'Quem já usa outro ERP e não quer migrar agora.',
                'Quem precisa trabalhar sem internet: o Bling é online e não tem modo offline, segundo a página de planos.',
            ],
            'mf_faq': [
                {'p': 'Qual é o cupom do Bling?',
                 'r': f'O cupom da Marketfacil é {COD}. Pelo botão da Marketfacil, a página de planos do Bling já abre com o código. Conferimos em 10/12/2026.'},
                {'p': 'Quanto de desconto o cupom dá?',
                 'r': 'A página pública do Bling não mostra um desconto específico para o código. A condição é do Bling: confira o valor na tela de pagamento antes de assinar.'},
                {'p': 'O cupom do Bling tem validade?',
                 'r': f'Não. {PERMANENTE} A Marketfacil confere de tempos em tempos se o código continua aceito.'},
                {'p': 'O Bling tem teste grátis?',
                 'r': 'Sim. Em 10/12/2026, a página de planos mostrava teste grátis sem cartão de crédito nos planos Cobalto, Titânio e Diamante. O plano Elite é contratado com o time de vendas.'},
                {'p': 'Quais são os planos do Bling?',
                 'r': 'Em 10/12/2026: Cobalto, Titânio, Diamante e Elite. Eles mudam pelo número de pedidos de marketplace por mês, pelos usuários e pelo armazenamento. Os preços estão na página do Bling.'},
                {'p': 'Bling ou Olist Tiny: qual escolher?',
                 'r': f'A Marketfacil tem um comparativo: <a href="{POST_TINY_BLING}">Qual o melhor: Tiny ou Bling?</a> O Olist Tiny também tem cupom: <a href="/cupons/olist-tiny/">cupom do Olist Tiny</a>.'},
                {'p': 'Preciso de certificado digital para emitir nota pelo Bling?',
                 'r': 'Para emitir nota fiscal eletrônica da empresa, sim. Veja a <a href="/parceiros/certificado-digital-para-mercado-livre/">página do certificado digital da Saiber ID</a>.'},
            ],
            'mf_historico': [{'data': HOJE, 'texto': f'Página publicada com o cupom {COD}. A página de planos do Bling, aberta pela Marketfacil, guardava o código; nenhum desconto específico aparecia.'}],
            'mf_sameas': [],
            'mf_slugs_antigos': [],
            'mf_guia_url': POST_TINY_BLING,
            'mf_guia_titulo': 'Qual o melhor: Tiny ou Bling?',
        },
        'so_145': {
            'mf_conferido_fonte': 'checagem',
            'mf_vantagem': {'titulo': 'Por que assinar com o cupom da Marketfacil', 'itens': [
                PERMANENTE,
                'O código vai junto pelo botão: a página de planos do Bling já abre com ele.',
                'Você confere o valor final na tela de pagamento do Bling antes de assinar.',
            ]},
        },
    },
    {
        'slug': 'olist-envios',
        'title': 'Cupom de desconto Olist Envios',
        'menu_order': 6,
        'capa': {'arquivo': 'cupom-olist-envios-codigo-marketfacil.webp', 'alt': f'Cupom Olist Envios {COD} - Marketfacil',
                 'legenda': f'Cupom Olist Envios: {COD}', 'titulo': f'Cupom Olist Envios {COD}'},
        'card': {'arquivo': 'cupom-olist-envios-codigo-marketfacil-600x600.webp', 'alt': f'Cupom Olist Envios {COD} - Marketfacil',
                 'legenda': f'Cupom Olist Envios: {COD}', 'titulo': f'Cupom Olist Envios {COD} (card)'},
        'meta': {
            'mf_parceiro': 'Olist Envios',
            'mf_codigo': COD,
            'mf_codigo_status': 'confirmado',
            'mf_conferido_em': HOJE,
            'mf_link': ENVIOS,
            'mf_link_rotulo': 'Criar conta no Olist Envios',
            'mf_site': 'https://olist.com/envios/',
            'mf_tipo': 'sistema',
            'mf_categoria': 'Frete e etiquetas para quem vende online',
            'mf_beneficio': '',
            'mf_h1': f'Cupom Olist Envios: código {COD} para o frete',
            'mf_titulo_seo': 'Cupom Olist Envios {mes} {ano}: ' + COD,
            'mf_meta_desc': f'Cupom Olist Envios {COD}: cadastro pela Marketfacil ou ativação dentro do Olist Tiny. Veja como usar, para quem serve e o que a Olist pede.',
            'mf_resposta': (f'O cupom do Olist Envios (o Envios da Olist) pela Marketfacil é <strong>{COD}</strong>. Quem ainda não tem conta '
                            'usa o botão de cadastro; quem já usa o Olist Tiny ativa o Envios dentro do ERP. Em 10/12/2026, a página do Envios '
                            'aberta pela Marketfacil guardava o código, mas não mostrava um desconto específico para ele: a condição é da Olist.'),
            'mf_resumo': [
                ['Código', f'<code>{COD}</code>'],
                ['Conta nova', a(ENVIOS, 'Cadastro no Olist Envios pela Marketfacil')],
                ['Já usa o Olist Tiny', a(ENVIOS_TINY, 'Ativar o Envios no ERP com o código')],
                ['Benefício', 'Definido pela Olist. A página pública não mostra um desconto para o código (10/12/2026)'],
                ['Exige', 'CNPJ e emissão de nota fiscal, segundo a Olist'],
                ['Conferido em', '10/12/2026: página do Envios aberta com o código'],
            ],
            'mf_passos': [
                f'Copie o código <code>{COD}</code> no botão "Copiar".',
                'Se você ainda não tem conta, use o botão "Criar conta no Olist Envios". Informe o CEP de coleta, o CNPJ e o volume de pedidos por mês.',
                'Se você já usa o Olist Tiny, ' + a(ENVIOS_TINY, 'ative o Envios dentro do ERP') + f' com o código {COD}, depois de entrar na sua conta.',
                'Simule o frete, escolha a transportadora e gere a etiqueta. Confira o valor antes de pagar.',
            ],
            'mf_para_quem': [
                'Quem vende em marketplace, loja virtual ou rede social e quer frete sem contrato com cada transportadora.',
                'Quem já usa o Olist Tiny e quer gerar etiquetas dentro do ERP.',
                'Quem quer comparar prazo e preço de várias transportadoras antes de enviar.',
            ],
            'mf_nao_serve': [
                'Quem não tem CNPJ: a Olist pede CNPJ e nota fiscal para usar o Envios.',
                'Quem envia tudo pelo frete do próprio marketplace e não tem pedidos de outros canais.',
            ],
            'mf_faq': [
                {'p': 'Qual é o cupom do Olist Envios?',
                 'r': f'O cupom da Marketfacil é {COD}. A página do Envios aberta pela Marketfacil já guarda o código. Conferimos em 10/12/2026.'},
                {'p': 'Quanto de desconto o cupom dá?',
                 'r': 'A página pública da Olist não mostra um desconto específico para o código. A condição é da Olist: confira o valor na simulação de frete antes de gerar a etiqueta.'},
                {'p': 'O cupom do Olist Envios tem validade?',
                 'r': f'Não. {PERMANENTE} A Marketfacil confere de tempos em tempos se o código continua aceito.'},
                {'p': 'Já uso o Olist Tiny. Onde ativo o Envios?',
                 'r': 'Entre na sua conta e ' + a(ENVIOS_TINY, 'ative o Envios no ERP com o código') + '. Veja também o <a href="/cupons/olist-tiny/">cupom do Olist Tiny</a>.'},
                {'p': 'Preciso usar o ERP da Olist?',
                 'r': 'Não. Segundo a Olist, o Envios funciona integrado ao ERP da Olist ou de forma independente.'},
                {'p': 'Preciso ter CNPJ?',
                 'r': 'Sim. A Olist pede CNPJ e emissão de nota fiscal para usar o Envios.'},
                {'p': 'Posso enviar pedidos vendidos no Instagram ou no WhatsApp?',
                 'r': 'Sim, segundo a Olist. Sem integração com a loja, a etiqueta é gerada à mão.'},
            ],
            'mf_historico': [{'data': HOJE, 'texto': f'Página publicada com o cupom {COD}, com o cadastro novo e a ativação dentro do Olist Tiny. A página do Envios guardava o código; nenhum desconto específico aparecia.'}],
            'mf_sameas': [],
            'mf_slugs_antigos': [],
            'mf_guia_url': '',
            'mf_guia_titulo': '',
        },
        'so_145': {
            'mf_conferido_fonte': 'checagem',
            'mf_link2': ENVIOS_TINY,
            'mf_link2_rotulo': 'Já uso o Olist Tiny: ativar o Envios',
            'mf_vantagem': {'titulo': 'Por que usar o cupom da Marketfacil', 'itens': [
                PERMANENTE,
                'Dois caminhos com o mesmo código: cadastro novo ou ativação dentro do Olist Tiny.',
                'O valor final aparece na simulação de frete: confira antes de gerar a etiqueta.',
            ]},
        },
    },
]

# Ligação nos dois sentidos com /cupons/olist-tiny/ (pergunta nova no FAQ dela; o resto da página não muda).
OLIST_TINY_FAQ_NOVA = {'p': 'O Olist Tiny tem cupom para o frete?',
                       'r': f'O Envios da Olist tem o código {COD}, para conta nova ou para ativar dentro do ERP. Veja a <a href="/cupons/olist-envios/">página do cupom Olist Envios</a>.'}


def sem_href(s):
    return re.sub(r'href="[^"]*"', '', s)


def checar():
    erros = []
    def ver(onde, v):
        if isinstance(v, str):
            if re.match(r'^https?://', v):
                return
            if re.search('link', sem_href(v), re.I):
                erros.append(('"link"', onde, v))
            for m in re.finditer(r'href="([^"]+)"', v):
                if m.group(1).startswith('http') and 'marketfacil.com.br' not in m.group(1) and f'rel="{REL}"' not in v:
                    erros.append(('rel', onde, v))
        elif isinstance(v, list):
            for i, x in enumerate(v):
                ver(f'{onde}[{i}]', x)
        elif isinstance(v, dict):
            for k, x in v.items():
                ver(f'{onde}.{k}', x)
    for p in PAGINAS:
        ver(p['slug'], {k: v for k, v in p.items()})
        m = p['meta']
        if len(m['mf_meta_desc']) > 160:
            erros.append(('meta_desc > 160', p['slug'], len(m['mf_meta_desc'])))
        t = m['mf_titulo_seo'].replace('{mes}', 'dezembro').replace('{ano}', '2026')
        if len(t) > 60:
            erros.append(('title > 60', p['slug'], t))
        if re.search(r'\d+ ?%|R\$', json.dumps(m, ensure_ascii=False)):
            erros.append(('número de benefício', p['slug']))
    ver('olist-tiny', OLIST_TINY_FAQ_NOVA)
    assert PAGINAS[0]['meta']['mf_link'] == 'https://www.bling.com.br/planos-e-precos/MARKETFACIL/'
    assert PAGINAS[1]['meta']['mf_link'] == 'https://olist.com/envios/?parceiro=MARKETFACIL'
    assert PAGINAS[1]['so_145']['mf_link2'] == 'https://erp.tiny.com.br/olist_envios?cupom=MARKETFACIL'
    return erros


if __name__ == '__main__':
    erros = checar()
    for e in erros:
        print('ERRO', e)
    (AQUI / 'paginas.json').write_text(json.dumps({'paginas': PAGINAS, 'olist_tiny_faq_nova': OLIST_TINY_FAQ_NOVA}, ensure_ascii=False, indent=2) + '\n', encoding='utf8')
    for p in PAGINAS:
        print(p['slug'], 'meta_desc', len(p['meta']['mf_meta_desc']), 'title', p['meta']['mf_titulo_seo'])
    print('OK' if not erros else f'{len(erros)} erros')


def json_de_teste(com_145):
    """cupons.json no formato do teste local (wordpress/tests/renderizar-local.php), com ids falsos para as artes."""
    manifesto = json.loads((AQUI.parent / 'artes-bling-envios' / 'manifesto.json').read_text(encoding='utf8'))
    saida = []
    for n, p in enumerate(PAGINAS):
        meta = dict(p['meta'])
        if com_145:
            meta.update(p['so_145'])
        meta['mf_imagens'] = [dict(id=9000 + n * 100 + a['indice'], secao=a['secao'], alt=a['alt'], legenda=a['legenda'],
                                   arquivo=a['arquivo_site'], mensal=False, w=a['largura'], h=a['altura'])
                              for a in manifesto if a['pagina'] == p['slug']]
        saida.append(dict(slug=p['slug'], title=p['title'], menu_order=p['menu_order'],
                          capa=p['capa']['arquivo'], card=p['card']['arquivo'], meta=meta))
    return saida


if __name__ == '__main__':
    for nome, com in (('teste-141.json', False), ('teste-145.json', True)):
        (AQUI / nome).write_text(json.dumps(json_de_teste(com), ensure_ascii=False, indent=1) + '\n', encoding='utf8')
    print('teste-141.json e teste-145.json gravados')
