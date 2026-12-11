# Páginas de cupom publicadas (LUC-588)

Publicadas em **09/12/2026** no WordPress da Marketfacil, pelo wp-admin e pela REST API com a sessão logada do Lucas (cookie + nonce). Não foi criada application password nem usuário.

## O que está no ar

| Página | Cupom ou oferta | Link de parceria (igual à /links) | URL final depois do clique | O que conferi no site do parceiro |
|---|---|---|---|---|
| [/cupons/](https://marketfacil.com.br/cupons/) | Hub com os 9 | — | — | — |
| [/cupons/joompulse/](https://marketfacil.com.br/cupons/joompulse/) | `MARKETFACIL40` | `https://joompulse.com/?utm_source=ref&utm_medium=marketfacil` | `https://joompulse.com/?utm_source=ref&utm_medium=marketfacil` | Teste grátis sem cartão de crédito. Referrer marketfacil.com.br e chave de UTM gravada no localStorage (Amplitude) |
| [/cupons/joompro/](https://marketfacil.com.br/cupons/joompro/) | Sem código: o MARKETFACIL10 não aparece no site e não dá para confirmar sem comprar | `https://joom.pro/pt-br?utm_source=MarketFacil&utm_medium=socialmedia&utm_campaign=ambassador` | `https://joom.pro/pt-br/search?utm_source=MarketFacil&utm_medium=socialmedia&utm_campaign=ambassador` (o próprio site leva para /search) | Importação da China para empresas, 18 mi de produtos de 130 mil fornecedores, cotação em reais com impostos e frete. Cookie `utmParameters` e `lastExternalReferrer` gravados |
| [/cupons/letzee/](https://marketfacil.com.br/cupons/letzee/) | `MARKETFACIL` | `https://letzee.ai/?partner=MARKETFACIL` | `https://letzee.ai/?partner=MARKETFACIL` | Teste grátis de 15 dias sem cartão, Plano Clareza a R$ 59/mês até R$ 50 mil de faturamento. Cookie `persist_ref` gravado; os botões de cadastro levam o `partner=` |
| [/cupons/jodda-ia/](https://marketfacil.com.br/cupons/jodda-ia/) | `MARKETFACIL30` | `https://joddaia.com.br/?ref=marketfacil30` | `https://joddaia.com.br/?ref=marketfacil30` | Lucro por pedido em ML, Shopee, Amazon, Magalu, TikTok Shop e Shein; Starter a R$ 97,90/mês; sem teste grátis na home. `jodda.affiliateReferral` gravado no localStorage |
| [/cupons/olist/](https://marketfacil.com.br/cupons/olist/) | `Marketfacil` (o link preenche o campo de cupom sozinho) | `https://olist.com/lp/sistema-de-gestao/?parceiro=Marketfacil` | `https://olist.com/lp/sistema-de-gestao/?parceiro=Marketfacil` | "Planos mensais: 30 dias grátis mais 6 meses com 50% OFF. Planos anuais: 30 dias grátis mais 38% OFF no primeiro ano." Cookie `codigoParceiro` e chave `utm` gravados. **A /links está desatualizada: diz "3 meses com 50% off"** |
| [/cupons/soraia-zogbi-contabilidade/](https://marketfacil.com.br/cupons/soraia-zogbi-contabilidade/) | Indicação, sem cupom | `https://wa.me/5511999069116?text=Ol%C3%A1%2C%20vim%20por%20indica%C3%A7%C3%A3o%20de%20um%20dos%20v%C3%ADdeos%20do%20Marketfacil` | `https://api.whatsapp.com/send/?phone=5511999069116&text=Ol%C3%A1%2C+vim+por+indica%C3%A7%C3%A3o+de+um+dos+v%C3%ADdeos+do+Marketfacil&type=phone_number&app_absent=0` | Mensagem de indicação chega pronta |
| [/cupons/saiber-id/](https://marketfacil.com.br/cupons/saiber-id/) | Preço pelo link, sem cupom | `https://g7f.com.br/marketfacil` | `https://saiberid.com.br/marketfacil` | e-CNPJ A1 12 meses de R$ 200,00 por R$ 75,00 no PIX; e-CPF A1 de R$ 150,00 por R$ 75,00 no PIX. `marketfacil_solicitacao_referencia` gravado |
| [/cupons/avctoris/](https://marketfacil.com.br/cupons/avctoris/) | Indicação, sem cupom | `https://registro.avctoris.com/indication/snMwyGu1` | Sem login: 302 para `https://registro.avctoris.com/register` com cookie `affiliate_code` (30 dias). No navegador do Lucas, que já está logado na Avctoris, cai em `/dashboard` | R$ 24,97 por registro, pagamento único, prova em 180+ países |
| [/cupons/dr-carlos-cesar/](https://marketfacil.com.br/cupons/dr-carlos-cesar/) | Indicação, sem cupom | `https://whatsform.com/sscivl` | `https://whatsform.com/sscivl` | Formulário "Entre em contato com a CCS Advocacia Digital" (nome, e-mail, mensagem, WhatsApp) |

Todos os cliques foram feitos no botão da caixa do cupom, na página publicada. Em todos, o referrer que chegou ao parceiro foi `https://marketfacil.com.br/`. Nenhum cupom foi testado em carrinho com pagamento.

### Regras dos links de afiliado

- O link fica no campo `mf_link`, gravado byte a byte (só aceita `http(s)` e recusa espaço, aspas e `<>`). Nada de `esc_url_raw`, `wp_kses` nem encurtador.
- Sai no HTML com `esc_attr` (só troca `&` por `&amp;`, que o navegador desfaz) no botão da caixa e na linha "Link de parceria" da tabela-resumo. Os dois usam o mesmo valor.
- `rel="sponsored nofollow noopener"`. **Sem `noreferrer`**: alguns parceiros contam a indicação pelo referrer. O teste local (`wordpress/tests/renderizar-local.php`) falha se aparecer `noreferrer` ou se o link mudar na gravação.
- O LiteSpeed Cache foi ligado só com o cache de página. Ele não reescreve links; o HTML conferido depois de ligado tem os mesmos hrefs.

## Velocidade (mobile)

A API pública do PageSpeed Insights respondeu **429** (cota anônima esgotada), igual ao diagnóstico. Rodei o mesmo motor, Lighthouse 12.8.2, perfil mobile com throttling simulado, contra as páginas reais, com o cache do LiteSpeed quente:

| Página | Performance | Acessib. | Boas práticas | SEO | LCP | TBT | CLS | Peso |
|---|---|---|---|---|---|---|---|---|
| /cupons/joompulse/ | **100** | 100 | 100 | 100 | **1,05 s** | 0 ms | 0 | 16 KiB |
| /cupons/letzee/ | **100** | 100 | 100 | 100 | **1,02 s** | 0 ms | 0 | 17 KiB |

Para comparar, a /links mede 47 e a home 79 no mesmo teste (diagnóstico de 09/12).

## Site antes e depois

Conferi home, /links e `/calculadoras/calculadora-de-precos-mercado-livre/` antes de instalar e depois de cada mudança: 200, mesmo title e mesmo HTML. A única diferença depois do LiteSpeed é o Cookie Notice trocar `"cache":false` por `"cache":true` (ele detecta o cache sozinho). TTFB com cache: 0,07 a 0,16 s (antes, 0,40 a 0,50 s).

## O que foi instalado e ligado

1. Plugin **Marketfacil Cupons 1.0.1** (`wordpress/mu-plugins/marketfacil-cupons.php`), enviado por *Plugins → Adicionar → Enviar plugin*. Foi como plugin comum, e não em `mu-plugins/`, porque o upload pelo wp-admin testa a ativação e não derruba o site se houver erro fatal. O mesmo arquivo funciona como mu-plugin, se um dia for copiado para lá pelo hPanel (desative o plugin antes).
2. **Rank Math → Sitemap → Cupons → Incluir no sitemap** salvo. O `cupom-sitemap.xml` entrou no `sitemap_index.xml` com o hub e as 9 páginas.
3. **LiteSpeed Cache** ativado (já estava instalado, desligado). Não mexi nas otimizações de CSS/JS dele.
4. 18 imagens WebP (capas 1200x630 e cards 600x600) na biblioteca de mídia, IDs 2504 a 2521. Posts 2522 a 2530.

## Como atualizar

- **Trocar arte:** troque a imagem destacada (capa 1200x630, também é a og:image) ou o campo `mf_card_id` (card 600x600 do hub). Não precisa mexer em código.
- **Trocar cupom, link ou texto:** edite `wordpress/conteudo/cupons.json` e mande para `POST /wp-json/wp/v2/cupons/{id}` (ou `/wp-json/wp/v2/parceiros/{id}` para os 4 serviços) com `{"meta": {...}}` (os campos de lista vão como string JSON). Ou edite os campos personalizados na tela do cupom no wp-admin.
- **Rotina mensal (1º dia útil):** abrir cada link, conferir oferta e cupom, atualizar `mf_conferido_em` e uma linha em `mf_historico`. O mês e o ano do title saem de `mf_conferido_em`, então só mudam quando alguém confere de verdade. Os endereços valem desde 09/12 à noite (Rodada 3): `/cupons/olist-tiny/` e os 4 serviços em `/parceiros/`.
- O LiteSpeed limpa o cache da página e do hub ao salvar o cupom.

## Rodada 2 (09/12/2026, tarde)

- **/links (página 2466):** o card da Olist passou a dizer "30 dias grátis + 6 meses com 50% off (planos mensais) ou 38% off no 1º ano (anuais)", e o selo passou a "+ 6 meses 50% off". Cada um dos 9 cards de parceiro ganhou um link discreto, "Ver cupom e detalhes", para a página `/cupons/{parceiro}/`. O link novo não tem `data-link-id`, então o script de UTM da /links não mexe nele. A edição foi pela REST, com o texto cru, e a revisão anterior é a 2501.
  - Os 24 hrefs externos da /links ficaram idênticos byte a byte, e os scripts inline também. Cliquei no "Ver cupom e detalhes" da Olist (foi para `/cupons/olist/`) e no card da Olist (foi para `https://olist.com/lp/sistema-de-gestao/?parceiro=Marketfacil`).
  - Lighthouse mobile da /links, 5 rodadas: antes 64, 55, 79, 80 e 80; depois 60, 80, 79, 79 e 80. A mediana ficou em 79 antes e 79 depois, o LCP em ~3,95 s e o CLS em ~0,001 nas duas. A oscilação vem do gtag, que carrega cedo na /links (diagnóstico técnico).
- **Artes:** as da JoomPulse (`MARKETFACIL40`) e da Olist (`Marketfacil`) foram geradas de novo com o código, pelo `renderizar.py` das fontes editáveis, numa cópia (a pasta do outro worker não foi alterada). Já são a capa, a og:image e o card do hub.
- **Google:** o `cupom-sitemap.xml` está no `sitemap_index.xml` e foi enviado no Search Console (propriedade de domínio). Status: processado, 10 páginas encontradas.
- **Sem gtag** nas páginas de cupom, como pedido.

## Rodada 3 (09/12/2026, noite): visual do site, URLs novas e indexação

### Visual (plugin 1.2.1)

- Cabeçalho, menu e rodapé replicam os do tema Zento em HTML próprio: logo, menu com os mesmos itens, busca, "Links Rápidos" e ícones sociais. Cores do tema (fundo `#FAF8FF`, roxo `#6A4EE9`, rosa `#FF2AAC`, bordas `#E9E8FF`) e a Urbanist nos títulos, com `font-display: swap` e preload só dela. O corpo usa a fonte do sistema.
- Caixa do cupom no estilo dos cards da /links: código numa caixa tracejada, botão "Copiar" e botão "Ir para {parceiro}" no roxo, com hover. Tabela, passos, FAQ e card do autor com o mesmo acabamento. Ícones em SVG inline. Sem JS além do botão de copiar. Sem GreenShift, Ad Inserter ou gtag.
- Hubs `/cupons/` e `/parceiros/` em grade de cards com a arte v2, o nome, o código e o botão.
- Artes v2 (capa, og:image e card) nas 9 páginas, também em `wordpress/conteudo/artes/`.
- Lighthouse 12.8.2 mobile, no ar:

| Página | Perf. | Acessib. | Boas práticas | SEO | LCP | CLS | Peso | Sem a arte |
|---|---|---|---|---|---|---|---|---|
| /cupons/olist-tiny/ | 99 | 100 | 100 | 100 | 1,8 s | 0 | 67 KB | 45 KB |
| /cupons/joompulse/ | 100 | 100 | 100 | 100 | 1,8 s | 0 | 74 KB | 45 KB |
| /parceiros/ | 100 | 100 | 100 | 100 | 1,8 s | 0 | 203 KB | 41 KB (9 cards com arte) |

### URLs (palavras-chave.md)

Os 5 cupons ficam em `/cupons/{marca}/`. Só a Olist mudou. Os 4 serviços passaram para o tipo `parceiro`, em `/parceiros/`. Todos os endereços antigos dão **301 num salto só**:

| Antes | Agora |
|---|---|
| /cupons/olist/ e /cupom/olist/ | /cupons/olist-tiny/ |
| /cupons/saiber-id/ | /parceiros/certificado-digital-para-mercado-livre/ |
| /cupons/soraia-zogbi-contabilidade/ | /parceiros/contabilidade-para-mercado-livre/ |
| /cupons/avctoris/ | /parceiros/registro-de-fotos-mercado-livre/ |
| /cupons/dr-carlos-cesar/ | /parceiros/advogado-mercado-livre/ |
| /cupons/feed/, /parceiros/feed/, /{página}/feed/ | a própria página ou o hub |

- O redirecionamento vem do campo `mf_slugs_antigos` (lista JSON), lido só quando a URL daria 404. Para mudar um slug: troque o `slug` no `cupons.json` e no post, e acrescente o antigo em `mf_slugs_antigos`.
- Title, meta, H1 e FAQ seguem a tabela final do `palavras-chave.md`, todos os titles com menos de 60 caracteres. FAQs novas só onde o fato foi conferido no site do parceiro.
- Cada página tem um bloco "Leia o guia completo" para o post do blog no mesmo tema (`mf_guia_url` e `mf_guia_titulo`).
- Sitemaps: `cupom-sitemap.xml` (hub + 5) e `parceiro-sitemap.xml` (hub + 4) no `sitemap_index.xml`. Robots das páginas: `index,follow`.
- Os hrefs de afiliado das 9 páginas são os mesmos do `cupons.json` original, byte a byte, com `rel="sponsored nofollow noopener"` e sem `noreferrer`. Cliques testados: Olist e JoomPulse.

### Links internos

- **Menu principal:** item "Cupons". **Rodapé:** "Cupons de parceiros" e "Parceiros que indicamos".
- **Home (página 15):** parágrafo "Cupons e descontos para vendedores" → `/cupons/`, com link para `/parceiros/`, logo abaixo da faixa da calculadora e da lista de fornecedores.
- **/links (página 2466):** "Ver todos os cupons" e "Ver os parceiros que indicamos". Os "Ver cupom e detalhes" apontam para as URLs novas. Os hrefs externos e os scripts continuam idênticos (mesmo md5).
- **Calculadoras** (posts 937, 909 e 1509): linha "Ferramentas e cupons para vendedores: ver cupons" no fim.
- **24 posts** com um parágrafo no fim e âncora descritiva, sem nofollow e sem target:
  - os 13 do Tiny → `/cupons/olist-tiny/`;
  - os 2 de NF e certificado → certificado digital;
  - contabilidade para marketplace e elisão fiscal → contabilidade;
  - ACOS, orçamento de ML Ads e margem de contribuição → Letzee e Jodda.ia;
  - lista de fornecedores → JoomPulse e JoomPro;
  - direitos autorais e BPP → registro de fotos;
  - direito como aliado → advogado.

  Nenhum post foi apagado nem redirecionado.

### Indexação

- **Rank Math → Instant Indexing:** os tipos Cupons e Parceiros estão marcados para envio automático. O arquivo da chave responde 200.
- 40 URLs foram enviadas de uma vez: hubs, 9 páginas, home, /links, calculadoras e posts editados. O Histórico mostra 200.

## Rodada 4 (09/12/2026, noite): imagem do cupom para o Google Imagens (plugin 1.3.0)

- **Capas com nome descritivo** (1200x630 WebP, posts → mídia nova). As mídias antigas não foram apagadas, então as URLs `*-v2-1200x630-1.webp` seguem respondendo 200 para og:image em cache.

| Página | Arquivo novo | Mídia nova (antiga) |
|---|---|---|
| JoomPulse | `cupom-joompulse-marketfacil40.webp` | 2602 (2558) |
| Letzee | `cupom-letzee-marketfacil.webp` | 2603 (2560) |
| Jodda.ia | `cupom-jodda-ia-marketfacil30.webp` | 2604 (2554) |
| Olist Tiny | `cupom-olist-tiny-marketfacil.webp` | 2605 (2562) |
| JoomPro | `joompro-link-de-parceria-marketfacil.webp` | 2606 (2556) |
| Contabilidade | `contabilidade-para-mercado-livre-soraia-zogbi.webp` | 2607 (2566) |
| Certificado | `certificado-digital-para-mercado-livre-saiber-id.webp` | 2608 (2564) |
| Registro de fotos | `registro-de-fotos-mercado-livre-avctoris.webp` | 2609 (2550) |
| Advogado | `advogado-mercado-livre-dr-carlos-cesar.webp` | 2610 (2552) |

- **No HTML:** `<figure>` com `<img>` (width, height, `fetchpriority="high"`, sem lazy) e legenda visível com o código. O alt traz o cupom por extenso, por exemplo "Cupom JoomPulse MARKETFACIL40 - Marketfacil". A JoomPro diz "link de parceria". Os serviços dizem o serviço, por exemplo "Contabilidade para Mercado Livre: Soraia Zogbi Contabilidade". Nenhum código foi inventado. O texto sai de `mf_cupons_textos_imagem()`.
- **Schema:** `ImageObject #capa` com contentUrl, caption, width, height e metadados de licença (creditText, copyrightNotice, license → /termos-de-uso/, acquireLicensePage → /contato/). O `WebPage` usa a imagem em `image` e em `primaryImageOfPage`, e o `Offer` em `image`.
- **Meta:** `og:image` e `twitter:image` usam o arquivo novo, com `og:image:alt`, width, height e type.
- **Sitemap:** o Rank Math já estava com "Imagens nos sitemaps" ligado. Liguei "Incluir imagens destacadas". As 5 capas aparecem no `cupom-sitemap.xml` e as 4 no `parceiro-sitemap.xml`. O robots.txt não bloqueia `/wp-content/uploads/`. Cada imagem responde 200, `image/webp`, sem X-Robots-Tag.
- **IndexNow:** hubs, 9 páginas e os 3 sitemaps reenviados, todos com 200.
- **PageSpeed oficial** (pagespeed.web.dev), em `/cupons/`, `/cupons/joompulse/`, `/cupons/olist-tiny/` e `/parceiros/`: 100/100/100/100 no celular e no computador. O "Core Web Vitals reprovado" no topo do relatório é o dado de campo da origem inteira (CrUX), não o das páginas.
- **Teste de pesquisa aprimorada:**
  - Páginas de cupom: "Indicadores de localização atual" (breadcrumb) e "Metadados de imagens" (licença) válidos.
  - Hubs: só o breadcrumb.
  - FAQ não aparece porque o Google só mostra esse resultado para governo e saúde. A marcação continua.
  - Sem Product, review nem estrelas.
  - Validador do schema.org: 0 erros e 0 avisos nas 4 páginas.

## Rodada 5 (09/12/2026, noite): imagens explicativas e CTAs (plugin 1.4.1)

- **Origem:** 92 imagens de `seo-cupons-artes/artes/cupons-explicativas` (12 por cupom, 8 por serviço). Nome do arquivo, alt e legenda vêm do `index.md`/`manifesto.json`. Estão na mídia com os IDs 2612 a 2703, na ordem do manifesto.
- **Nomes trocados:** 3 arquivos tinham o mesmo nome de uma capa e ganharam o sufixo `-resumo`: `cupom-joompulse-marketfacil40-resumo.webp`, `cupom-letzee-marketfacil-resumo.webp` e `cupom-olist-tiny-marketfacil-resumo.webp`.
- **Imagens com data fora das páginas:** o Lucas não quer data em imagem, alt, legenda nem nome de arquivo. Saíram do `mf_imagens` 7 imagens: 2618, 2623, 2630, 2635, 2647, 2659 e 2671 (`*-teste-gratis` com data na legenda e `cupom-*-dezembro-2026`). Continuam na mídia, sem uso. O Codex vai refazer as imagens com data e as que têm o personagem do Lucas (camiseta preta). Quando o `index.md` novo chegar, troque os arquivos mantendo os nomes. O "Conferido em" continua só no texto HTML.
- **Campo `mf_imagens`** (JSON por página: id, secao, alt, legenda, arquivo, mensal, w, h):
  - As seções `lead`, `resumo`, `passos`, `para_quem` e `faq` põem a imagem no texto, uma por seção.
  - As demais imagens vão para a galeria "Imagens do cupom {Parceiro}" (ou "Imagens da indicação …"), com 2 colunas no celular e 3 no computador.
  - Todas as imagens têm `loading="lazy"`, `decoding="async"`, width/height, srcset, legenda visível, um ImageObject `#imagem-N` com licença e entrada no sitemap de imagens (filtro `rank_math/sitemap/urlimages`).
- **CTAs (1.4.1):**
  - Cada imagem do texto e da galeria leva ao mesmo link de parceria do botão principal, idêntico byte a byte, com `rel="sponsored nofollow noopener"`, sem noreferrer. O title é "Usar o cupom {CÓDIGO} na {Parceiro}", ou "Ir para a {Parceiro} pelo link de parceria" quando não há código.
  - A cada 2 imagens no texto e no fim da galeria há um botão `.mf-cta` no estilo do botão principal, com o mesmo texto.
  - Nos serviços cujo rótulo é "Falar com…", o texto do CTA é o próprio rótulo.
- **24 posts:**
  - 33 imagens da galeria, sem as mensais e sem repetir as do texto da página, logo depois do parágrafo final com o link.
  - Cada imagem leva à página interna em `/cupons/…` ou `/parceiros/…`, sem nofollow.
  - Abaixo vem uma frase de CTA em negrito com o mesmo link, uma por página de destino. Nenhuma imagem antiga dos posts foi trocada.
- **Conferido no ar:**
  - Clique na imagem da galeria da JoomPulse: abriu `joompulse.com/?utm_source=ref&utm_medium=marketfacil`.
  - Clique no CTA da Letzee: abriu `letzee.ai/?partner=MARKETFACIL`.
  - As 9 páginas têm todos os links de afiliado iguais ao `mf_link`.
- **PageSpeed oficial no celular:**
  - `/cupons/joompulse/`: 100 em desempenho, acessibilidade, práticas e SEO.
  - Posts: `acos-tacos-roas-ml-ads` 69, `direito-como-aliado-do-seu-e-commerce` 73 e `tiny-erp-e-bom` 48.
  - Para comparar, um post sem imagens novas (`ml-ads-catalogo-como-funciona`) tirou 61.
  - O que derruba os posts é o tema Zento: TBT de 660 a 1180 ms, CLS de 0,3 a 0,4 vindo da `<section>`/`<h1>` do cabeçalho, logo sem height e Speed Index de 5 a 10 s.
  - As imagens novas ficam no fim do post, com lazy e width/height. O WordPress põe `fetchpriority="high"` na primeira imagem do conteúdo quando o post não tem outra antes; no `tiny-erp-e-bom` é a imagem nova.
  - Chegar a 90 nos posts exige mexer no tema, o que fica fora deste escopo.
- **Versão final das artes (mesma noite):**
  - O Codex refez as 92 imagens: sem data, com o Lucas de camiseta preta e com as cores de cada parceiro.
  - A troca no lugar (sobrescrever o .webp mantendo o ID, por uma rota temporária no plugin) foi bloqueada pela política de permissões do agente.
  - Por isso segui o plano B do coordenador:
    - As artes novas entraram como mídias novas, IDs 2763 a 2854, sempre o ID antigo + 151.
    - O nome é o do arquivo do site + `-v2` (por exemplo, `como-usar-cupom-joompulse-marketfacil40-v2.webp`).
    - As 5 mensais usam o nome novo, sem sufixo (`cupom-*-como-aplicar-*.webp`).
  - O `mf_imagens` das 9 páginas e os 33 blocos dos 24 posts apontam para os IDs novos.
  - As 7 imagens que tinham saído por causa da data voltaram, e cada página tem de novo 12 ou 8 imagens.
  - Os 92 anexos antigos (2612 a 2703) ficaram na mídia sem uso, sem exclusão.
  - Conferido por curl: as 92 URLs servem o mesmo md5 das artes finais, nenhuma página ou post usa mais um anexo antigo, os links de parceria continuam idênticos e os sitemaps listam 60 e 32 imagens novas.
  - Quando as artes da JoomPulse e do JoomPro com a capivara forem refeitas, a troca no lugar continua bloqueada: o caminho é o mesmo, com nomes `-v3` ou com alguém subindo o arquivo pela mídia.
- **Artes da Joom com a Gaja 3D (-v3):**
  - O Codex refez as 24 artes da JoomPulse e do JoomPro (lista em `arquivos-trocados-gaja.md`).
  - Elas entraram como mídias novas, IDs 2879 a 2902, com o nome do arquivo -v2 trocado por `-v3`.
  - O alt, o título e a legenda foram copiados dos anexos -v2.
  - O `mf_imagens` de `/cupons/joompulse/` e `/cupons/joompro/` aponta para os IDs novos. O único post que usava imagens da Joom é o `lista-de-fornecedores-gratuita`, com 2 imagens trocadas, conferido entre os 100 posts.
  - Os anexos -v2 substituídos (2763 a 2774 e 2811 a 2822) ficaram sem uso, sem exclusão.
  - Cache do LiteSpeed limpo e IndexNow enviado para as 2 páginas, o post e o sitemap (200). PageSpeed oficial no celular de `/cupons/joompulse/`: 100 nas 4 notas.
- **Reverter:** reenvie o 1.4.0 (sem CTAs) ou esvazie `mf_imagens`. Nos posts, use a revisão anterior.

## Rodada 6 (09/12/2026, noite): capas v3 com o cupom grande

O Lucas aprovou a prévia `referencias/previa-capas-cupom-v3.png` ("manda como está"). As capas mostram só o código, sem benefício nem percentual.

- **Artes:** `wordpress/conteudo/artes-v3/renderizar.py` gera as 9 capas (1200x630) e os cards (600x600, não publicados). Fundo na cor da marca, logo numa placa branca e o código num ticket amarelo que ocupa ~85% da largura. Nas páginas sem código (JoomPro e os 4 serviços), o ticket mostra o nome do parceiro com "Indicação Marketfacil". Nenhum código foi inventado.
- **Mídia nova** (IDs 2754 a 2762), imagem destacada de cada post. As mídias da rodada 4 (2602 a 2610) e as v2 não foram apagadas e continuam respondendo 200.

| Página | Capa nova | Mídia |
|---|---|---|
| [/cupons/joompulse/](https://marketfacil.com.br/cupons/joompulse/) | [cupom-joompulse-codigo-marketfacil40.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-joompulse-codigo-marketfacil40.webp) | 2754 |
| [/cupons/joompro/](https://marketfacil.com.br/cupons/joompro/) | [cupom-joompro-indicacao-marketfacil.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-joompro-indicacao-marketfacil.webp) | 2755 |
| [/cupons/letzee/](https://marketfacil.com.br/cupons/letzee/) | [cupom-letzee-codigo-marketfacil.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-letzee-codigo-marketfacil.webp) | 2756 |
| [/cupons/jodda-ia/](https://marketfacil.com.br/cupons/jodda-ia/) | [cupom-jodda-ia-codigo-marketfacil30.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-jodda-ia-codigo-marketfacil30.webp) | 2757 |
| [/cupons/olist-tiny/](https://marketfacil.com.br/cupons/olist-tiny/) | [cupom-olist-tiny-codigo-marketfacil.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-olist-tiny-codigo-marketfacil.webp) | 2758 |
| [/parceiros/contabilidade-para-mercado-livre/](https://marketfacil.com.br/parceiros/contabilidade-para-mercado-livre/) | [cupom-soraia-zogbi-contabilidade-para-mercado-livre.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-soraia-zogbi-contabilidade-para-mercado-livre.webp) | 2759 |
| [/parceiros/certificado-digital-para-mercado-livre/](https://marketfacil.com.br/parceiros/certificado-digital-para-mercado-livre/) | [cupom-saiber-id-certificado-digital-mercado-livre.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-saiber-id-certificado-digital-mercado-livre.webp) | 2760 |
| [/parceiros/registro-de-fotos-mercado-livre/](https://marketfacil.com.br/parceiros/registro-de-fotos-mercado-livre/) | [cupom-avctoris-registro-de-fotos-mercado-livre.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-avctoris-registro-de-fotos-mercado-livre.webp) | 2761 |
| [/parceiros/advogado-mercado-livre/](https://marketfacil.com.br/parceiros/advogado-mercado-livre/) | [cupom-dr-carlos-cesar-advogado-mercado-livre.webp](https://marketfacil.com.br/wp-content/uploads/2026/12/cupom-dr-carlos-cesar-advogado-mercado-livre.webp) | 2762 |

- **Alt:** o texto alternativo da mídia já tem "Cupom {parceiro}" nas 9. No HTML, o alt da capa sai do plugin (`mf_cupons_textos_imagem`). Nas 4 páginas com código ele já era "Cupom {parceiro} {CÓDIGO} - Marketfacil". O plugin **1.4.2** (commitado) faz as 5 páginas sem código dizerem "Cupom {parceiro}: … sem código". **O envio do 1.4.2 foi bloqueado pela política de permissões do agente (deploy em produção)**: até alguém subir o zip, essas 5 páginas mantêm o alt da rodada 4 (por exemplo "JoomPro: link de parceria - Marketfacil").
- **Conferido no ar** (com o cache do LiteSpeed renovado, já que salvar o post limpa a página): as 9 dão 200, a `<img class="mf-capa">`, o `og:image` e o `ImageObject #capa` apontam para o arquivo novo, e as 9 capas estão no `cupom-sitemap.xml`/`parceiro-sitemap.xml`. Cada arquivo responde 200, `image/webp`, de 51 a 64 KB.
- **Lighthouse 12.8.2 mobile:**
  - joompulse 99/100/100/100, LCP 2,2 s
  - olist-tiny 100/100/100/100, LCP 1,4 s
  - joompro 100/100/100/100, LCP 1,4 s
  - letzee 98/100/100/100, LCP 2,2 s
  - certificado 98/100/100/100, LCP 2,2 s
  - advogado 99/100/100/100, LCP 2,2 s
  - CLS 0 em todas.
  - A capa (o LCP) passou de ~25 KB para ~55 KB. Antes, a rodada 3 tinha medido 99 a 100, com LCP de 1,8 s.

## Rodada 7 (10/12/2026, madrugada): JoomPro com o cupom MARKETFACIL10

Correção do Lucas: "nosso cupom pra primeira compra na JoomPro é Marketfacil10". A página mostrava "sem código" e a capa de indicação.

- **Benefício não confirmado.** Em 10/12/2026, nem `joom.pro/pt-br` nem os termos de uso da JoomPro publicam cupom, percentual ou valor para a primeira compra, e o `MARKETFACIL10` não aparece lá (a `/pt-br/faq` dá 404). A página diz só "cupom MARKETFACIL10 na primeira compra (primeira importação)" e que o benefício é definido pela JoomPro. Falta o Lucas (ou a JoomPro) confirmar o benefício exato.
- **Capa v3** `cupom-joompro-codigo-marketfacil10.webp` (mídia **2916**, imagem destacada do post 2523; antes 2755). Gerada por `wordpress/conteudo/artes-v3/renderizar.py joompro`.
- **12 artes explicativas** refeitas com o código (`wordpress/conteudo/artes-joompro-codigo/gerar.py`), mídias **2904 a 2915**, no lugar das -v3 2891 a 2902, que diziam "sem código confirmado". Nenhuma tem "link", percentual ou valor.
- **Campos** (`wordpress/aplicar-sem-link/substituir.json`): `mf_codigo`, `mf_beneficio`, `mf_h1`, `mf_titulo_seo`, `mf_meta_desc`, `mf_resposta`, `mf_resumo`, `mf_passos`, `mf_para_quem`, `mf_nao_serve`, `mf_faq`, `mf_historico`, `mf_conferido_em` e `mf_imagens`. `mf_link` e o slug não mudaram.
- **Plugin:** nenhuma mudança. No 1.4.1 (no ar) e no 1.4.3 a lógica "sem código" só vale com `mf_codigo` vazio, e não há regra por slug. Com o código, alt e legenda da capa saem "Cupom JoomPro MARKETFACIL10 - Marketfacil" / "Cupom JoomPro: MARKETFACIL10", e o Offer entra no JSON-LD.
- **Como foi aplicado:** `MF.aplicar({so:['joompro'], plugin:false, www:false})` do script aplicar-sem-link, no console do wp-admin, com backup (arquivo baixado, localStorage `mf-sem-link-backup`, `window.MF_BACKUP`) e cache limpo. A JoomPro agora faz parte do pacote: a aplicação completa reaproveita as mídias e não regrava nada dela.
- **Conferido por curl:** HTTP 200; `<title>Cupom JoomPro dezembro 2026: MARKETFACIL10 | Marketfacil</title>`; `og:image` e `twitter:image` = `cupom-joompro-codigo-marketfacil10.webp`; `<code id="mf-codigo">MARKETFACIL10</code>` com o botão Copiar; Offer "Cupom JoomPro MARKETFACIL10"; `lastReviewed` 2026-12-10; nenhuma arte antiga na página. Sobram 4 "link" que são textos fixos do plugin 1.4.1 (nota do botão, aviso e rodapé); o 1.4.3 já os troca.
- **Reverter:** `await MF.restaurar()` no console (campos e imagem destacada 2755), ou o JSON baixado.
- Um post do blog (`lista-de-fornecedores-gratuita`) usa a mídia 2898 (arte antiga da JoomPro); não foi alterado.

## Como reverter

- **Plugin:** reenvie o zip anterior por *Plugins → Enviar plugin → Substituir*.
- **Posts e páginas:** cada post editado tem a revisão anterior em *Revisões*. O parágrafo novo é sempre o último bloco.
- **Menu e rodapé:** são 3 itens, em *Aparência → Menus*.

## Pendências e avisos

- **http://www faz 2 saltos** (`http://www` → `https://www` → `https://`). A regra do item 5 do `indexacao-e-geo.md` não foi aplicada. Editar o `.htaccess` foi bloqueado pela política de permissões do agente duas vezes, a segunda já com a autorização do Lucas. O conteúdo atual está salvo, idêntico, em `wordpress/backup/htaccess-2026-12-09-antes.txt`. O `.htaccess` atual não tem nenhuma regra de https ou www (o primeiro salto vem do servidor da Hostinger). Para aplicar, cole a regra antes de `# BEGIN WordPress` em *Rank Math → Configurações gerais → Editar .htaccess* (ele guarda backup) e confira com `curl -I http://www.marketfacil.com.br/cupons/olist-tiny/`.
- **Search Console:** pedir indexação de `/cupons/`, `/parceiros/` e de 2 ou 3 páginas na Inspeção de URL. Isso só pode ser feito à mão.
- **Bing Webmaster Tools:** só o Lucas consegue confirmar a verificação.
- **og:image dos hubs:** os hubs ainda não têm uma arte própria.
- **FAQs não escritas:** algumas perguntas do `palavras-chave.md` ficaram de fora porque o fato não estava no site do parceiro.
- **Posts duplicados do Tiny:** `/sistema/tiny-erp-e-bom/` e `/sistema/tiny-erp-e-bom-vale-a-pena/` são quase iguais. O `palavras-chave.md` sugere fundir os dois com 301, mas isso ficou fora do escopo.
- **JoomPro:** cupom MARKETFACIL10 no ar desde 10/12/2026 (rodada 7). Falta confirmar o benefício exato do código.
- **Analytics:** as páginas de cupom não carregam o gtag. Se quiser medir, use o filtro `mf_cupons_head_extra`.
