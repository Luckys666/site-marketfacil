# SEO e GEO, lote 1 (11/12/2026)

Tudo aqui está **só no repositório**. Nada foi aplicado no site: nenhum acesso ao wp-admin, nenhuma escrita na REST API, sem IndexNow e sem deploy. As leituras do site foram GETs públicos.

## O que tem neste lote

| Item | Arquivo | Como entra no ar |
|---|---|---|
| 1. Links internos para JoomPulse, JoomPro e Olist Tiny (20 posts) | `wordpress/conteudo/links-internos-lote1.json` e a tabela abaixo | Editar os 20 posts no WordPress (os posts não estão no repositório) |
| 2. `/llms.txt` em pt-BR | `wordpress/mu-plugins/marketfacil-seo-geo/llms.txt` | O mu-plugin responde `/llms.txt` |
| 3. H1 da home e schema CollectionPage + Organization | `wordpress/mu-plugins/marketfacil-seo-geo.php` (seção 2) | Mu-plugin |
| 4. Página do curso IA Fácil em `/cursos/ia-facil/` | `wordpress/mu-plugins/marketfacil-seo-geo.php` (seção 3) | Mu-plugin + criar a página no WordPress |

## Passo a passo para aplicar depois da aprovação

1. **Subir o mu-plugin.** Copiar `wordpress/mu-plugins/marketfacil-seo-geo.php` e a pasta `wordpress/mu-plugins/marketfacil-seo-geo/` (com o `llms.txt`) para `wp-content/mu-plugins/` (Gerenciador de Arquivos da Hostinger). Não precisa ativar.
2. **Criar a página do IA Fácil.** Páginas > Adicionar nova: título `IA Fácil`, slug `ia-facil`, página mãe `Cursos` (ID 3025), conteúdo de uma linha (o plugin troca a saída inteira, como nas outras páginas de /cursos/), publicar. No Rank Math da página, deixar o schema em "Nenhum" (o plugin imprime o dele).
3. **Apontar o hub /cursos/ para a página nova.** No plugin Marketfacil Cursos (branch `Luckys666/i-ll-analyze-the`, ainda sem PR), em `mfcs_html_hub()`, trocar o terceiro valor do card do IA Fácil de `mfcs_lp_ia()` para `home_url( '/cursos/ia-facil/' )`. Hoje o card leva direto à página de venda.
4. **Links internos.** Para cada linha da tabela abaixo: abrir o post no editor, ir ao parágrafo que termina com o trecho da coluna "Onde entra", colocar o cursor no fim dele e colar a frase nova, com o link na âncora indicada (o HTML pronto está em `frase_nova_html` no JSON). Antes e depois, `python wordpress/ferramentas-seo/conferir-links-lote1.py` diz, só lendo o site, o que está `pendente`, `aplicado` ou `mudou`. Em 11/12/2026 deu `pendente=20`.
5. **Cache e conferência.** Limpar o cache do LiteSpeed e conferir:
   - `curl -sI https://marketfacil.com.br/llms.txt` → 200 e `content-type: text/plain; charset=utf-8`;
   - a home com `<h1 class="title ularge textcenter bordered">Marketfacil: app, cursos e cupons para Mercado Livre e Shopee</h1>` e, no JSON-LD do Rank Math, `CollectionPage` e nenhum `Article`;
   - `/cursos/ia-facil/` com 200 e Course, FAQPage e BreadcrumbList (Teste de Pesquisa Aprimorada do Google).
6. **Só então** enviar no IndexNow do Rank Math: a home, `/cursos/`, `/cursos/ia-facil/` e os 20 posts.

### Alternativas no próprio WordPress (se preferir não depender do plugin para a home)

- H1: dar o título `Marketfacil: app, cursos e cupons para Mercado Livre e Shopee` à página 15 (a home). O title do Rank Math não muda, porque ele é próprio. Com o título preenchido, o filtro do plugin não faz nada.
- Schema: Rank Math > editar a página 15 > Schema > apagar o "Article". O plugin continua trocando WebPage por CollectionPage e completando a Organization.

## 1. Links internos (1 por post)

Critério: o link só entra onde o parágrafo já fala do assunto (pesquisa de produto, concorrência e mercado → JoomPulse; importação, China e fornecedores → JoomPro; ERP, estoque e nota fiscal → Olist Tiny). Cada frase diz que a ferramenta é parceira da Marketfacil ou que tem cupom dela; o aviso completo de comissão já está na página de destino. O texto atual dos posts não muda: só entra uma frase no fim do parágrafo. Nenhum dos 20 parágrafos tinha link. As âncoras são todas diferentes e não usam a palavra "link".

Ficaram de fora posts onde o link seria forçado (Mercado Shops, B2W, golpes, impressoras jato de tinta etc.) e os que já linkam o mesmo destino (os tutoriais do Tiny e a lista de fornecedores, post 1467, que já linka JoomPulse e JoomPro).

| # | Post (ID) | Onde entra (fim do parágrafo) | Frase nova | Âncora | Destino |
|---|---|---|---|---|---|
| 1 | [Como vender mais na Shopee Aula 01 - Escolhendo os melhores produtos](https://marketfacil.com.br/martketplaces/como-vender-mais-na-shopee-aula-01-escolhendo-os-melhores-produtos/) (523) | "…m categorias cada vez mais específicas dentro do aplicativo." | Se quiser ver as vendas por categoria sem repetir essa busca à mão, a Marketfacil indica a JoomPulse: veja o cupom da JoomPulse para pesquisar produtos na Shopee. | cupom da JoomPulse para pesquisar produtos na Shopee | /cupons/joompulse/ |
| 2 | [Como Clonar Anúncio do Concorrente no Mercado Livre](https://marketfacil.com.br/martketplaces/clonar-anuncio-concorrente-mercado-livre/) (451) | "…dos já são os do fabricante a coisa fica muito mais simples." | Antes de copiar, vale saber quais anúncios do concorrente vendem de verdade, e para isso existe a JoomPulse, ferramenta de análise de concorrentes no Mercado Livre, parceira da Marketfacil. | JoomPulse, ferramenta de análise de concorrentes no Mercado Livre | /cupons/joompulse/ |
| 3 | [Google Trends básico para Marketplace](https://marketfacil.com.br/martketplaces/google-trends-basico-para-marketplace/) (1283) | "… pesquisar o histórico do produto e ver os picos do gráfico." | O Google Trends mostra o interesse nas buscas do Google; para ver as vendas dentro do próprio marketplace, use uma ferramenta de tendências do Mercado Livre e da Shopee como a JoomPulse, parceira da Marketfacil. | ferramenta de tendências do Mercado Livre e da Shopee | /cupons/joompulse/ |
| 4 | [16 Dicas Para Vendedores Iniciantes do Mercado Livre](https://marketfacil.com.br/martketplaces/mercado-livre/dicas-para-vendedores-iniciantes-do-mercado-livre/) (1374) | "…ar certo vender um produto no qual nem você mesmo(a) confia." | Para conferir se o nicho vende antes de comprar estoque, veja dados de venda por categoria com a JoomPulse, parceira da Marketfacil. | dados de venda por categoria com a JoomPulse | /cupons/joompulse/ |
| 5 | [Como vender no Mercado Livre - 2026](https://marketfacil.com.br/martketplaces/vender-no-mercado-livre/) (104) | "…tros canais com públicos específicos do seu nicho de vendas." | Para descobrir quais nichos vendem mais no Mercado Livre, dá para pesquisar os produtos mais vendidos com a JoomPulse, ferramenta parceira da Marketfacil. | pesquisar os produtos mais vendidos com a JoomPulse | /cupons/joompulse/ |
| 6 | [Vale a pena vender no Mercado Livre?](https://marketfacil.com.br/martketplaces/mercado-livre/vale-a-pena-vender-no-mercado-livre/) (2131) | "…e consumidores em busca de uma grande variedade de produtos." | Para medir a concorrência do seu nicho antes de entrar, a Marketfacil indica a JoomPulse: veja o cupom de desconto para análise de mercado no Mercado Livre. | cupom de desconto para análise de mercado no Mercado Livre | /cupons/joompulse/ |
| 7 | [Queda das suas VENDAS no Mercado Livre - Aprenda a Reverter](https://marketfacil.com.br/martketplaces/mercado-livre/queda-das-suas-vendas-no-mercado-livre-aprenda-a-reverter/) (1918) | "…ro e dezembro, enquanto biquínis são mais vendidos no verão." | Para ver a sazonalidade e os concorrentes da sua categoria com dados de venda, a Marketfacil indica a JoomPulse, com o cupom MARKETFACIL40. | JoomPulse, com o cupom MARKETFACIL40 | /cupons/joompulse/ |
| 8 | [Primeiras vendas no Mercado Livre mais rápido](https://marketfacil.com.br/martketplaces/primeiras-vendas-no-mercado-livre-mais-rapido/) (988) | "…os vai fazer com que seu produto tenha uma maior relevância." | Para comparar seu anúncio com os que mais vendem na categoria, dá para usar a JoomPulse e ver os anúncios mais vendidos, ferramenta parceira da Marketfacil. | JoomPulse e ver os anúncios mais vendidos | /cupons/joompulse/ |
| 9 | [Consultoria para Mercado Livre: O Caminho para o Sucesso no E-commerce](https://marketfacil.com.br/martketplaces/mercado-livre/consultoria-para-mercado-livre/) (1924) | "… de mercado, logística, pagamentos e atendimento ao cliente." | Se quiser fazer parte dessa análise de mercado por conta própria, a Marketfacil indica a JoomPulse, plataforma de dados do Mercado Livre e da Shopee. | JoomPulse, plataforma de dados do Mercado Livre e da Shopee | /cupons/joompulse/ |
| 10 | [Como Achar Fornecedores: Conheça 7 Maneiras](https://marketfacil.com.br/vendas/como-encontrar-fornecedores/) (1326) | "…dar um pouco sobre as técnicas para achar bons fornecedores." | Se você pensa em importar direto da China, veja também o cupom da JoomPro para a primeira importação, plataforma de importação parceira da Marketfacil. | cupom da JoomPro para a primeira importação | /cupons/joompro/ |
| 11 | [Importação Simplificada Vale a Pena?](https://marketfacil.com.br/logistica/importacao-simplificada-vale-a-pena/) (2046) | "…suem fretes menores e é possível revende-los a um bom preço." | Para importar como empresa, com cotação em reais já com impostos e frete, a Marketfacil indica a JoomPro: veja como importar da China pela JoomPro com 10% na primeira compra. | como importar da China pela JoomPro com 10% na primeira compra | /cupons/joompro/ |
| 12 | [Imposto de Importação Abaixo de 50 Dólares: O que Mudou e Como Isso Afeta os Pequenos Importadores](https://marketfacil.com.br/vendas/imposto-de-importacao-abaixo-de-50-dolares-o-que-mudou-e-como-isso-afeta-os-pequenos-importadores/) (1947) | "…s volumes e forçar importadores a repensar suas estratégias." | Para comparar com a importação feita como empresa, veja a JoomPro, importação da China com impostos e frete na cotação, parceira da Marketfacil. | JoomPro, importação da China com impostos e frete na cotação | /cupons/joompro/ |
| 13 | [Dropshipping em marketplace vale a pena?](https://marketfacil.com.br/loja-virtual/dropshipping-em-marketplace-vale-a-pena/) (1317) | "…m que a politica de entrega não era tão fechada como é hoje." | Hoje, para comprar da China e ter estoque próprio, existem plataformas de importação para empresas, como a JoomPro, parceira da Marketfacil: veja o cupom JoomPro MARKETFACIL10. | cupom JoomPro MARKETFACIL10 | /cupons/joompro/ |
| 14 | [Como emitir notas fiscais eletrônicas NF-e](https://marketfacil.com.br/contabilidade/como-emitir-notas-fiscais-eletronicas-nf-e/) (944) | "…sso muito simples, você pode pedir o auxilio de um contador." | Um ERP como o Olist Tiny emite a NF-e e integra com os marketplaces: veja o cupom do Olist Tiny para emitir nota fiscal. | cupom do Olist Tiny para emitir nota fiscal | /cupons/olist-tiny/ |
| 15 | [Certificado Digital A1 barato para emissão de NF-e](https://marketfacil.com.br/contabilidade/certificado-digital-a1-barato-para-emissao-de-nf-e/) (942) | "…pouco as promoções antes de decidir comprar seu certificado." | Se você ainda não tem ERP, veja o cupom de desconto do Olist Tiny (antigo Tiny ERP), sistema de gestão parceiro da Marketfacil. | cupom de desconto do Olist Tiny (antigo Tiny ERP) | /cupons/olist-tiny/ |
| 16 | [O que é SKU? Entenda como utilizar](https://marketfacil.com.br/loja-virtual/o-que-e-sku/) (1322) | "…a de métodos para controle de entradas e saídas de produtos." | Um ERP para controlar o estoque por SKU, como o Olist Tiny, dá baixa no estoque a cada venda nos marketplaces integrados. | ERP para controlar o estoque por SKU, como o Olist Tiny | /cupons/olist-tiny/ |
| 17 | [O que é Giro de estoque? Para que serve?](https://marketfacil.com.br/contabilidade/o-que-e-giro-de-estoque-para-que-serve/) (1319) | "…do estoque e identificar produtos que não são tão rentáveis." | Com um sistema de gestão, o estoque e as vendas ficam no mesmo lugar e a conta fica mais fácil: veja o cupom do sistema de gestão Olist Tiny. | cupom do sistema de gestão Olist Tiny | /cupons/olist-tiny/ |
| 18 | [Contabilidade para Marketplace: Entenda Tudo Sobre o Assunto](https://marketfacil.com.br/contabilidade/contabilidade-para-marketplace/) (1330) | "…o as vendas não possui, você irá precisar sim de um sistema." | Para emitir as notas de todos os marketplaces num lugar só, a Marketfacil indica o ERP Olist Tiny, com cupom de desconto. | ERP Olist Tiny, com cupom de desconto | /cupons/olist-tiny/ |
| 19 | [Copiar anuncio do Mercado Livre para outros Marketplaces](https://marketfacil.com.br/martketplaces/copiar-anuncio-mercado-livre-para-outro-marketplace/) (481) | "…o gerenciamento da empresa em uma única plataforma em nuvem." | Hoje o Tiny se chama Olist Tiny: veja o cupom do Olist Tiny para integrar seus marketplaces. | cupom do Olist Tiny para integrar seus marketplaces | /cupons/olist-tiny/ |
| 20 | [3 Melhores impressoras de etiqueta para quem vende online](https://marketfacil.com.br/loja-virtual/melhores-impressoras-termicas-de-etiquetas-para-quem-vende-na-internet/) (1314) | "…as melhores integrações e é muito comum entre os vendedores." | Ela imprime as etiquetas geradas pelos marketplaces e por ERPs como o Olist Tiny, que tem cupom da Marketfacil. | Olist Tiny, que tem cupom da Marketfacil | /cupons/olist-tiny/ |

Fonte da lista: `wordpress/ferramentas-seo/links-lote1-fonte.py` (gera o JSON e esta tabela a partir dos posts baixados).

## 2. /llms.txt

Hoje dá 404. O arquivo tem a descrição da Marketfacil, o aviso de afiliada, e com URL e uma linha cada: os 7 cupons (JoomPulse e JoomPro primeiro, depois Olist Tiny, Olist Envios, Bling, Letzee e Jodda.ia), as análises, os 4 parceiros, os cursos, as 5 calculadoras, o app e os guias principais. As 32 URLs do site responderam 200 em 11/12/2026. O IA Fácil aponta para a página de venda; depois do passo 2 acima, trocar por `https://marketfacil.com.br/cursos/ia-facil/`.

Vai com `X-Robots-Tag: noindex` (para não aparecer como página no Google; os leitores de IA leem do mesmo jeito). Se um dia alguém subir um `llms.txt` na raiz do site, o servidor entrega o arquivo estático e o plugin nem roda.

## 3. Home

- H1: hoje sai `<h1 class="title ularge textcenter bordered"></h1>` porque a página 15 tem título vazio e o tema Zento imprime o título no H1. O plugin preenche o título só dentro do loop principal da home (menu, title e admin não mudam). Se o tema imprimir fora do loop, uma segunda camada troca só aquele H1 vazio exato na saída. **Muda o visual**: o H1 passa a aparecer no topo do conteúdo da home, centralizado e com a borda do tema.
- Schema (filtro `rank_math/json_ld`, só na home): tira o `Article`, troca `WebPage` por `CollectionPage` com `ItemList` das 7 seções (cupons, cursos, parceiros, análises, 2 calculadoras e app), põe `about` e `publisher` na Organization, e completa a Organization com o logo quadrado e os 5 perfis oficiais (os mesmos do plugin Marketfacil Cursos). O `VideoObject` da calculadora fica. Fora da home nada muda.

## 4. /cursos/ia-facil/

Mesmo modelo de `/cursos/ads-facil/`: moldura, cabeçalho e rodapé do plugin Marketfacil Cursos, Course (com 11 `syllabusSections`, `hasCourseInstance` Online, `offers` de R$ 697), FAQPage com 13 perguntas, BreadcrumbList, WebPage e Organization. Todos os dados vêm da página oficial `lp.marketfacil.com.br/ia-facil`, lida em 11/12/2026: módulos e nomes das aulas, 75 aulas e materiais, 58 na hora e 17 no 8º dia, R$ 697 à vista ou 12x de R$ 72,09 (total R$ 865,08), renovação anual pelo mesmo valor, 7 dias de garantia, preços das ferramentas de IA (de 11/11/2026), para quem é e para quem não é, e o que o Lucas Sertori e o Breno Cunha fazem no curso. Igual ao Ads Fácil, uma rotina semanal no próprio site confere se o preço ainda está na página oficial e, se sumir 2 vezes seguidas, esconde o preço e as offers e manda e-mail ao admin.

Depende do plugin Marketfacil Cursos ativo (já está no ar, versão 1.1.2). Sem ele, ou sem a página criada, nada muda.

### O que falta (não inventei)

Nada obrigatório ficou sem dado: preço, módulos e o botão de compra (página oficial; o Ads Fácil também leva à página oficial, não ao checkout) estão na página de venda. Por isso não há marcador visível na página. Ficam em aberto:

- **Breno Cunha.** O sobrenome foi informado pelo dono em 11/12/2026 (a página oficial só mostra "@breno.dcunha"). Ele aparece como "Breno Cunha (@breno.dcunha)" na página, como `Person` "Breno Cunha" no schema e no llms.txt. Fica em aberto se ele deve ganhar página de especialista em /autor/.
- **Imagem própria do IA Fácil** para og:image e Course.image. Hoje usa a imagem padrão do site, como o Ads Fácil.
- **"Já fez o Ads Fácil?"**: a página oficial diz que no checkout dá para levar o Ads Fácil com 20% de desconto. Não pus isso na página do site porque a condição só aparece no checkout; confirmar se quer.

## Testes

`wordpress/tests/seo-geo-local.php` roda o mu-plugin fora do WordPress, com o plugin Marketfacil Cursos real e PHP 8.3.37 (a versão da Hostinger) pelo php-wasm. 34 verificações: llms.txt (ordem JoomPulse → JoomPro → Olist Tiny, 7 cupons, aviso de afiliada), H1 (só no loop da página 15, não mexe em título preenchido nem em outra página, a segunda camada troca só um H1 vazio), schema da home com o JSON-LD real do Rank Math de 11/12/2026 (`wordpress/tests/fixtures/`), e a página do IA Fácil (1 H1, JSON-LD válido com Course, FAQPage, BreadcrumbList, 11 módulos, offer de R$ 697, sem a palavra "link" no texto, rota só em cursos/ia-facil). Resultado: tudo ok.

```sh
npm i @php-wasm/node   # numa pasta temporária; run.mjs monta wordpress/ em /w e o Marketfacil Cursos em /c
node run.mjs <repo>/wordpress tests/seo-geo-local.php <worktree-grampus>/wordpress/plugins/marketfacil-cursos
```
