"""Fonte da lista de links internos do lote 1 (SEO/GEO, 11/12/2026).

Gera wordpress/conteudo/links-internos-lote1.json e a tabela de
docs/seo-geo-lote1/links-internos.md a partir dos posts baixados do site.

Uso: python links-lote1-fonte.py <posts.json> <raiz-do-repo>
(posts.json = parágrafos dos 99 posts do post-sitemap, extraídos do HTML público.)

Cada item ACRESCENTA uma frase no fim de um parágrafo que já existe. O texto
do post não muda; só entra a frase nova, com 1 link para a página de cupom.
"""
import json, sys, os, html

CUPOM = {
    'joompulse': 'https://marketfacil.com.br/cupons/joompulse/',
    'joompro': 'https://marketfacil.com.br/cupons/joompro/',
    'olist-tiny': 'https://marketfacil.com.br/cupons/olist-tiny/',
}

# (post_id, índice do parágrafo, destino, frase com [âncora] entre colchetes)
ITENS = [
    # JoomPulse: pesquisa de produto, mais vendidos, concorrência, análise de mercado
    ('523', 3, 'joompulse', 'Se quiser ver as vendas por categoria sem repetir essa busca à mão, a Marketfacil indica a JoomPulse: veja o [cupom da JoomPulse para pesquisar produtos na Shopee].'),
    ('451', 0, 'joompulse', 'Antes de copiar, vale saber quais anúncios do concorrente vendem de verdade, e para isso existe a [JoomPulse, ferramenta de análise de concorrentes no Mercado Livre], parceira da Marketfacil.'),
    ('1283', 4, 'joompulse', 'O Google Trends mostra o interesse nas buscas do Google; para ver as vendas dentro do próprio marketplace, use uma [ferramenta de tendências do Mercado Livre e da Shopee] como a JoomPulse, parceira da Marketfacil.'),
    ('1374', 10, 'joompulse', 'Para conferir se o nicho vende antes de comprar estoque, veja [dados de venda por categoria com a JoomPulse], parceira da Marketfacil.'),
    ('104', 3, 'joompulse', 'Para descobrir quais nichos vendem mais no Mercado Livre, dá para [pesquisar os produtos mais vendidos com a JoomPulse], ferramenta parceira da Marketfacil.'),
    ('2131', 5, 'joompulse', 'Para medir a concorrência do seu nicho antes de entrar, a Marketfacil indica a JoomPulse: veja o [cupom de desconto para análise de mercado no Mercado Livre].'),
    ('1918', 1, 'joompulse', 'Para ver a sazonalidade e os concorrentes da sua categoria com dados de venda, a Marketfacil indica a [JoomPulse, com o cupom MARKETFACIL40].'),
    ('988', 3, 'joompulse', 'Para comparar seu anúncio com os que mais vendem na categoria, dá para usar a [JoomPulse e ver os anúncios mais vendidos], ferramenta parceira da Marketfacil.'),
    ('1924', 4, 'joompulse', 'Se quiser fazer parte dessa análise de mercado por conta própria, a Marketfacil indica a [JoomPulse, plataforma de dados do Mercado Livre e da Shopee].'),
    # JoomPro: importação, China, fornecedores
    ('1326', 1, 'joompro', 'Se você pensa em importar direto da China, veja também o [cupom da JoomPro para a primeira importação], plataforma de importação parceira da Marketfacil.'),
    ('2046', 3, 'joompro', 'Para importar como empresa, com cotação em reais já com impostos e frete, a Marketfacil indica a JoomPro: veja [como importar da China pela JoomPro com 10% na primeira compra].'),
    ('1947', 4, 'joompro', 'Para comparar com a importação feita como empresa, veja a [JoomPro, importação da China com impostos e frete na cotação], parceira da Marketfacil.'),
    ('1317', 2, 'joompro', 'Hoje, para comprar da China e ter estoque próprio, existem plataformas de importação para empresas, como a JoomPro, parceira da Marketfacil: veja o [cupom JoomPro MARKETFACIL10].'),
    # Olist Tiny: ERP, gestão, nota fiscal
    ('944', 1, 'olist-tiny', 'Um ERP como o Olist Tiny emite a NF-e e integra com os marketplaces: veja o [cupom do Olist Tiny para emitir nota fiscal].'),
    ('942', 5, 'olist-tiny', 'Se você ainda não tem ERP, veja o [cupom de desconto do Olist Tiny (antigo Tiny ERP)], sistema de gestão parceiro da Marketfacil.'),
    ('1322', 1, 'olist-tiny', 'Um [ERP para controlar o estoque por SKU, como o Olist Tiny], dá baixa no estoque a cada venda nos marketplaces integrados.'),
    ('1319', 1, 'olist-tiny', 'Com um sistema de gestão, o estoque e as vendas ficam no mesmo lugar e a conta fica mais fácil: veja o [cupom do sistema de gestão Olist Tiny].'),
    ('1330', 37, 'olist-tiny', 'Para emitir as notas de todos os marketplaces num lugar só, a Marketfacil indica o [ERP Olist Tiny, com cupom de desconto].'),
    ('481', 2, 'olist-tiny', 'Hoje o Tiny se chama Olist Tiny: veja o [cupom do Olist Tiny para integrar seus marketplaces].'),
    ('1314', 4, 'olist-tiny', 'Ela imprime as etiquetas geradas pelos marketplaces e por ERPs como o [Olist Tiny, que tem cupom da Marketfacil].'),
]


def main():
    posts = {o['id']: o for o in json.load(open(sys.argv[1], encoding='utf-8'))}
    raiz = sys.argv[2]
    saida = []
    for pid, idx, dest, frase in ITENS:
        o = posts[pid]
        par = o['paras'][idx]
        assert not par['hasa'], (pid, idx, 'parágrafo já tem link')
        a, resto = frase.split('[', 1)
        ancora, b = resto.split(']', 1)
        frase_html = html.escape(a, quote=False) + '<a href="' + CUPOM[dest] + '">' + html.escape(ancora, quote=False) + '</a>' + html.escape(b, quote=False)
        fim = par['t'][-90:].strip()
        assert sum(p['t'].endswith(fim) for p in o['paras']) == 1, (pid, 'fim do parágrafo não é único')
        saida.append({
            'post_id': int(pid),
            'post_url': o['url'],
            'post_titulo': o['title'].replace(' - Marketfacil', ''),
            'paragrafo_termina_com': fim,
            'frase_nova_texto': a + ancora + b,
            'frase_nova_html': ' ' + frase_html,
            'ancora': ancora,
            'destino': CUPOM[dest],
        })
    with open(os.path.join(raiz, 'wordpress/conteudo/links-internos-lote1.json'), 'w', encoding='utf-8', newline='\n') as f:
        json.dump(saida, f, ensure_ascii=False, indent=1)
        f.write('\n')
    linhas = ['| # | Post (ID) | Onde entra (fim do parágrafo) | Frase nova | Âncora | Destino |', '|---|---|---|---|---|---|']
    for i, s in enumerate(saida, 1):
        dest = s['destino'].replace('https://marketfacil.com.br', '')
        linhas.append('| %d | [%s](%s) (%d) | "…%s" | %s | %s | %s |' % (
            i, s['post_titulo'], s['post_url'], s['post_id'], s['paragrafo_termina_com'][-60:].replace('|', '/'),
            s['frase_nova_texto'].replace('|', '/'), s['ancora'], dest))
    print('\n'.join(linhas))


if __name__ == '__main__':
    main()
