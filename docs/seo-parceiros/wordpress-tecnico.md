# WordPress da Marketfacil: estado técnico e proposta para as páginas de parceiros (LUC-588)

Levantado em **09/12/2026**, sem login, só por leitura pública: HTML da home e da /links, `/wp-json/`, sitemap, `robots.txt` e cabeçalhos HTTP. Nada foi publicado, editado ou instalado.

## 1. O que está no ar

### Servidor, tema e builder

| Item | Achado | Como foi visto |
|---|---|---|
| Hospedagem | **Hostinger** (hPanel), servidor **LiteSpeed**, PHP 8.3.37, HTTP/3 anunciado | cabeçalhos `Server: LiteSpeed`, `platform: hostinger`, `panel: hpanel`, `alt-svc: h3` |
| WordPress | **7.1.5** | `<meta name="generator">` |
| Tema | **Zento 1.4.0** (Estudio Patagon), com tema filho **zento-child** | `wp-content/themes/zento` e `zento-child`; classes `wp-theme-zento wp-child-theme-zento-child` |
| Page builder | **GreenShift** (blocos Gutenberg: `greenshift-animation-and-page-builder-blocks`, `greenshiftgsap`, `greenshiftwoo`). Não é Elementor nem Divi | `wp-content/plugins/greenshift-*`; namespaces `greenshift/v1` e `greenshiftwoo/v1` |
| Modelo da /links | **"GreenShift Clean Canvas"** (`page-templates/canvas.php` do Zento), conteúdo num bloco HTML próprio (CSS e JS inline, prefixo `mfl-`) | `body.page-template-page-templatescanvas-php`; memória `project_luc156_links_estado_20261013` |
| SEO | **Rank Math** (com os módulos de AI Visibility e Content AI) | comentário "Otimização para mecanismos de pesquisa pelo Rank Math"; namespaces `rankmath/v1/*`; schema `rank-math-schema` |
| Outros plugins visíveis | Google **Site Kit** 1.191.0, **Ad Inserter** (AdSense), **Cookie Notice** 3.1.18, **Web Stories**, **Advanced DB Cleaner**, `cff-mcp/v1` (não identificado) | namespaces do `/wp-json/` e assets no HTML |
| Analytics | GA4 `G-58LNF55WEX`. Na home, o `gtag` só carrega na primeira interação ou 4 s depois do `load` (script `mf90-adiar`). **Na /links ele carrega cedo** e é o que mais pesa (ver seção 3) | HTML e Lighthouse |

### Cache e CDN

- **Não há cache de página ativo visível.** As respostas HTML não trazem `x-litespeed-cache`, `Age`, `cf-cache-status` nem `Cache-Control` de página. O HTML vem do PHP a cada pedido (TTFB medido daqui: 0,27 s na /links e 0,31 s na home, repetindo o pedido; o Lighthouse mediu 200 a 350 ms).
- A home tem comentários `<!-- W3TC-include-css -->` e `<!-- W3TC-include-js-head -->`, que são marcadores do W3 Total Cache, mas sem nenhum cabeçalho dele. Ou o plugin está inativo, ou só sobrou o marcador no tema. Precisa conferir no painel.
- **Sem CDN na frente** (nada de Cloudflare, `x-hcdn` da Hostinger ou similar). Os arquivos estáticos saem do próprio LiteSpeed com `Cache-Control: public, max-age=604800` (7 dias).
- Compressão **Brotli** ativa no HTML.
- O servidor é LiteSpeed, então o caminho natural é o **LiteSpeed Cache (LSCache)**, que vem no plano da Hostinger. Ver a seção 4.

### REST API

- **Aberta para leitura** (`GET /wp-json/` responde 200, com `X-Robots-Tag: noindex`).
- **Application passwords habilitadas**: o índice anuncia `authentication.application-passwords`. É o caminho para criar conteúdo por API sem usar o navegador.
- `GET /wp-json/wp/v2/users` responde **403** (listagem de usuários fechada, bom).
- `xmlrpc.php` responde 405 ao `HEAD`.
- Namespaces: `wp/v2`, `rankmath/v1` (+ `setupWizard`, `ai-visibility`, `ca`, `an`, `in`, `status`), `greenshift/v1`, `greenshiftwoo/v1`, `google-site-kit/v1`, `ad-inserter/v1`, `web-stories/v1`, `cookie-notice/v1`, `advanced-db-cleaner/v1`, `cff-mcp/v1`, `wp-site-health/v1`, `wp-block-editor/v1`, `wp-abilities/v1`, `oembed/1.0`.

### Tipos de post e taxonomias públicas

| Tipo | `rest_base` | Taxonomias |
|---|---|---|
| `post` | `posts` | `category`, `post_tag` |
| `page` | `pages` | — |
| `attachment` | `media` | `web_story_media_source` |
| `web-story` | `web-story` | `web_story_category`, `web_story_tag` |
| `wp_block`, `wp_template`, `wp_template_part`, `wp_global_styles`, `wp_navigation`, `wp_font_family` | (internos do editor) | `wp_pattern_category` |
| `gspbstylebook` (GreenShift), `rm_content_editor` (Rank Math) | (internos de plugin) | — |

**Não existe tipo de post de parceiro, fornecedor ou cupom.** Categorias de post (contagem): Martketplaces 49 (o slug tem erro de digitação: `martketplaces`), Mercado Livre 45, Sistema 16, Loja Virtual 13, Shopee 10, Contabilidade 9, B2W 8, Calculadoras 5, Jurídico 5, Amazon 4, Vendas 4, Magazine Luiza 3, Carrefour 2, Logística 2, Crossdocking 1, Notícias 1, Temu 1.

Hoje só a /links fala dos parceiros (a busca do WP por "joompro", "joompulse", "jodda" só acha a /links). Há posts antigos sobre o **Tiny/Olist** ("Tiny ERP é bom?", "Qual o melhor Tiny ou Bling?" etc.), que devem linkar para a página da Olist quando ela existir.

### Sitemap

- `robots.txt` aponta para `https://marketfacil.com.br/sitemap_index.xml` (do Rank Math). Bloqueia só `/wp-admin/`.
- O índice tem 4 sitemaps: `post-sitemap.xml` (**99** URLs), `page-sitemap.xml` (**8**), `web-story-sitemap.xml` (**8**) e `author-sitemap.xml`. Não há sitemap de categoria.
- Páginas: home, /links/, política de privacidade, termos de uso, quem somos, gerador de números da sorte, resultado do gerador, contato.
- Um tipo de post novo e público entra sozinho no sitemap do Rank Math depois de ativado em *Rank Math → Sitemap*.

### SEO on-page que já tem problema

- **`og:title` duplicado** na home e na /links, e a /links tem dois `og:image` (o logo antigo de 2024 vindo do tema e o `og-marketfacil.jpg` do Rank Math). O Zento grava as metas OG dele em toda página ("Estudio Patagon Meta Tags") e não dá para desligar por página (memória `project_luc156_links_estado_20261013`). Para as páginas de parceiro, isso tem que ser resolvido no modelo (ver seção 4).
- A meta description da home é texto de bloco solto ("Mais Recentes Ver Mais Calculadora de Preços para Shopee..."). Não é desta tarefa, mas vale corrigir no Rank Math.
- O schema do Rank Math na /links é `Article`. Para página de parceiro, o certo é `WebPage` + `Organization`/`Brand` do parceiro + `Offer` + `FAQPage` + `BreadcrumbList`.

### Armadilhas conhecidas do nosso WordPress (das memórias do squads)

- **wptexturize** quebra JS inline em bloco HTML: `<` vira tag e `&&` vira `&#038;&#038;`. O script da /links tem até um aviso "nada de sinal de menor nem e comercial". Em página de parceiro, nada de JS inline no conteúdo; o JS, se houver, vai em arquivo do tema.
- O modelo canvas não tem `#header`, e o JS do Zento lança `TypeError`. A /links contorna com `<div id="header" style="display:none">`.
- No modelo padrão, a imagem destacada vira capa de tela cheia.

## 2. O que este repositório (site-marketfacil) contém

**Não contém o tema nem nada do WordPress.** O repositório tem só as duas calculadoras em HTML/CSS/JS puro (`calc-mercado-livre.html`, `calc-shopee.html`, `css/`, `js/`, `test-env/`), as specs (`specifications.md`, `calc-mercado-livre-spec.md`) e dois scripts Python de refatoração. Não há pipeline de deploy, `.github/`, `package.json` nem configuração de SFTP. As calculadoras entram no WordPress como posts da categoria "Calculadoras" (`/calculadoras/calculadora-de-precos-mercado-livre/`), coladas no editor.

O `specifications.md` define o padrão visual que serve de base para as páginas de parceiro: CSS puro com variáveis no `:root`, prefixo `mf-`, fontes Inter/Outfit, sem jQuery e sem framework.

O código do tema filho `zento-child` só existe no servidor da Hostinger. Para mexer nele é preciso acesso ao hPanel (Gerenciador de Arquivos), SFTP ou ao Git da Hostinger.

## 3. Velocidade atual (mobile)

A API pública do PageSpeed Insights devolveu **HTTP 429** (cota diária da chave anônima esgotada) nas duas URLs. Por isso rodei o **mesmo motor**, o Lighthouse 12.8.2, localmente, no perfil mobile com throttling simulado (o mesmo do laboratório do PSI), num Chrome headless com perfil temporário. Os números de laboratório são comparáveis aos do PSI, mas não idênticos (a rede e a CPU daqui são outras). Para ter os dados de campo (CrUX), é preciso rodar no PSI quando a cota voltar ou com uma chave de API.

| Métrica | /links | Home |
|---|---|---|
| Nota de performance | **47** | **79** |
| FCP | 4,0 s | 3,2 s |
| **LCP** | **4,0 s** (ruim; meta ≤ 2,5 s) | **4,2 s** (ruim) |
| **CLS** | **0,001** (bom) | **0** (bom) |
| **TBT** | **1.630 ms** (ruim; meta ≤ 200 ms) | **90 ms** (bom) |
| Speed Index | 6,6 s | 3,2 s |
| TTFB do documento | 200 ms | 350 ms |
| **Peso total** | **547 KiB**, 34 pedidos | **684 KiB**, 24 pedidos |
| DOM | 466 elementos | 502 elementos |

### O que mais pesa

**/links**

1. **Google Tag Manager / gtag: 204 KiB e 1.626 ms de bloqueio da thread principal.** Sozinho, é todo o TBT da página. Na home, o gtag é adiado até a interação; na /links, não.
2. **Fontes do Google: 173 KiB** (Bricolage Grotesque 75 KiB, DM Sans 61 + 37 KiB) e mais a Urbanist do tema.
3. **HTML de 118 KiB comprimido (373 KiB cru)**: 162 KiB de CSS crítico do tema Zento inline (`epcl-theme-critical-css`, igual em toda página), 48 KiB do CSS da própria /links e **81 KiB de JS do Ad Inserter** inline, mesmo a /links estando excluída do AdSense.
4. **O LCP é o texto do aviso de cookies** (Cookie Notice), com 84% do tempo em "render delay": a tela espera CSS, fontes e JS antes de pintar.
5. Imagens não pesam (33 KiB, todas em WebP com `width`/`height`).

**Home**

1. **Imagens: 456 KiB.** `LISTA-DE-FORNECEDORES.png` com 142 KiB e destaques em JPG de 45 a 77 KiB. O Lighthouse estima 243 KiB de economia com WebP/AVIF e 142 KiB com lazy load das imagens fora da tela. Há imagens sem `width`/`height`.
2. O LCP é a imagem destacada do primeiro post (`fetchpriority="high"`, mas com 1,2 s de "load delay").
3. O mesmo HTML inchado: 162 KiB de CSS crítico do tema + 81 KiB do Ad Inserter + o AdSense.
4. jQuery + jQuery Migrate + scripts do Zento e do GreenShift (AOS, lazyload, inview): 67 KiB de JS.

**Conclusão para as páginas de parceiro:** o gargalo não é o servidor (TTFB bom). São o tema (CSS inline gigante e OG duplicado), os plugins que injetam código em toda página (Ad Inserter, Cookie Notice), o gtag sem adiamento e as fontes. Por isso a página de parceiro tem que sair do pipeline do Zento.

## 4. Proposta técnica: páginas de parceiro muito rápidas

### Caminho recomendado

**Um tipo de post `parceiro` registrado num mu-plugin pequeno, com modelo PHP próprio e leve, e o conteúdo criado pela REST API com application password.**

| Opção | Prós | Contras | Veredito |
|---|---|---|---|
| **A. CPT `parceiro` + modelo próprio (mu-plugin) + REST API** | URL limpa (`/parceiros/<slug>/`); campos estruturados (cupom, desconto, validade, link, logo) em um lugar só, que alimentam o texto, o JSON-LD e a /links; modelo sem Zento, sem GreenShift e sem jQuery; Rank Math cuida do título, do canonical e do sitemap; criação e atualização por script, sem navegador; o hub `/parceiros/` sai de graça como arquivo do CPT | Precisa subir 1 arquivo PHP uma vez (hPanel ou SFTP) | **Recomendado** |
| B. Páginas (`page`) filhas de `/parceiros/`, modelo canvas + bloco HTML, por REST | Funciona hoje, sem subir código | Herda o CSS crítico de 162 KiB, o Ad Inserter e o OG duplicado do Zento; cupom repetido no HTML de cada página (troca manual em N lugares); o wptexturize quebra JS inline | Só como plano B, se não houver acesso a arquivo |
| C. Editor pelo navegador logado | Nenhum código | Lento, sem versionamento, sujeito a erro manual e à trava do Chrome; não escala para 9+ páginas | Não |

Por que um **mu-plugin** e não o `functions.php` do `zento-child`: o CPT continua de pé se o tema mudar, e o arquivo fica versionado neste repositório (sugestão: `wordpress/mu-plugins/marketfacil-parceiros.php`), com deploy por cópia para `wp-content/mu-plugins/`. Não é plugin de terceiro e não precisa de "instalar plugin".

### Esboço do mu-plugin (para a fase de implementação, não aplicado)

- `register_post_type('parceiro', [ 'public' => true, 'has_archive' => 'parceiros', 'rewrite' => ['slug' => 'parceiros'], 'show_in_rest' => true, 'supports' => ['title','editor','excerpt','thumbnail','revisions','custom-fields'] ])`.
- Taxonomia `tipo_parceiro` (Sistemas, Serviços) com `show_in_rest`.
- `register_post_meta('parceiro', ...)` com `show_in_rest` para: `mf_cupom`, `mf_desconto` (texto: "40% no primeiro mês"), `mf_validade` (data ISO ou vazio = "sem prazo"), `mf_cupom_testado_em` (data), `mf_link` (URL de afiliado), `mf_link_rotulo`, `mf_o_que_vende`, `mf_faq` (JSON com perguntas e respostas).
- `template_include` → `single-parceiro.php` e `archive-parceiro.php` dentro do próprio mu-plugin.
- Nas páginas do CPT: `wp_dequeue_*` do CSS e JS do Zento, do GreenShift, do jQuery, do `wp-block-library` e do Ad Inserter; remover a ação das metas OG do Zento (`remove_action` da função do tema) para sobrar só o OG do Rank Math. Conferir os nomes exatos dos handles no servidor antes.
- Desligar o schema `Article` do Rank Math nessas páginas (`rank_math/json_ld` filter) e emitir o nosso.

### Modelo leve

- HTML semântico: `<main>`, `<article>`, um `<h1>`, seções com `<h2>`, `<dl>` para a ficha do cupom, `<details>` para o FAQ (sem JS).
- **CSS único inline no `<head>`, abaixo de 15 KiB**, no padrão do `specifications.md` (variáveis no `:root`, prefixo `mf-`, modo escuro). Nada de folha externa bloqueando.
- **Fontes:** fonte do sistema (`system-ui`), ou no máximo **uma** fonte variável **auto-hospedada** em WOFF2 com subset latino, `font-display: swap` e `preload`. Nada do Google Fonts nessas páginas (hoje elas custam 173 KiB na /links).
- **JS:** só o botão "Copiar cupom", em arquivo `.js` externo com `defer` (menos de 1 KiB), para escapar do wptexturize. O resto funciona sem JS.
- **Analytics:** reaproveitar o adiamento da home (`mf90-adiar`: gtag só na primeira interação ou 4 s depois do `load`). É o que tira os 1,6 s de TBT.
- **Cookie Notice:** se continuar, carregar o aviso depois do primeiro paint ou trocar por um banner leve próprio, para o LCP não ser o aviso.
- **Sem AdSense** nessas páginas. Página de cupom com anúncio de terceiro concorre com o próprio link de afiliado e pesa.
- Clique no link do parceiro com `rel="sponsored noopener"` e o aviso de afiliado visível perto do botão.

### Imagens

- Logo do parceiro em **SVG** sempre que der (normalmente 2 a 10 KiB). Sem SVG: **AVIF com fallback WebP** via `<picture>`, gerado no upload.
- Sempre `width` e `height` no `<img>` (o CLS já é bom e precisa continuar assim). `loading="lazy"` em tudo abaixo da dobra; `fetchpriority="high"` só na imagem do topo, se houver.
- Imagem de compartilhamento (OG) por parceiro em 1200×630 JPG/WebP, separada do logo.
- O WordPress converte os uploads para WebP ou AVIF com o filtro `image_editor_output_format` (dá para pôr no mesmo mu-plugin). Conferir no hPanel se o Imagick/GD do servidor gera AVIF.

### Schema JSON-LD

Um `@graph` por página, gerado a partir dos campos do CPT (os dados batem com o texto visível, regra do Google):

- `WebPage` (com `datePublished`, `dateModified`, `inLanguage: pt-BR`, `isPartOf` → `WebSite` da Marketfacil).
- `BreadcrumbList`: Início › Parceiros › <Parceiro>.
- `Organization` do parceiro (`name`, `url`, `logo`, `sameAs`).
- `Offer` (ou `Offer` dentro de um `Product`/`SoftwareApplication` quando for SaaS como JoomPulse, Letzee, Jodda.ia e Olist): `description` do desconto, `priceSpecification` só se houver preço real, `validThrough` = `mf_validade` (omitir quando "sem prazo"), `url` = link de afiliado, `seller` = parceiro. Não inventar `price`.
- `FAQPage` com as perguntas visíveis ("Como usar o cupom X?", "O cupom vale para quem já é cliente?", "Até quando vale?"). O Google mostra pouco FAQ rich result hoje, mas o FAQ estruturado ajuda nos motores de resposta (GEO).
- `author`/`publisher` = Organization Marketfacil, com a data do último teste do cupom (`mf_cupom_testado_em`) também escrita no texto. Isso é o "melhor que a Escola de Lojista": prova de que o cupom foi testado e quando.

### Sitemap

- Ativar o CPT `parceiro` (e o arquivo `/parceiros/`) em *Rank Math → Sitemap*. Ele gera `parceiro-sitemap.xml` e entra no `sitemap_index.xml` sozinho.
- Deixar a taxonomia `tipo_parceiro` fora do sitemap (são só 2 termos).
- `lastmod` muda quando o cupom muda, porque o meta atualiza o post. Mandar o sitemap no Search Console depois de publicar.

### Cache

1. **Ativar o LiteSpeed Cache** (plugin oficial do LiteSpeed, que a Hostinger costuma deixar pré-instalado), com cache de página para visitante. Com o modelo leve, o HTML cacheado sai em menos de 100 ms de TTFB. Antes, conferir se o W3 Total Cache está instalado: dois plugins de cache juntos dão conflito.
2. Purga automática ao salvar um `parceiro` (o LSCache já faz por post; incluir a purga do arquivo `/parceiros/` e da /links).
3. Estáticos já têm 7 dias de cache. Para os arquivos versionados do mu-plugin (`?ver=`), subir para 1 ano (`immutable`).
4. **CDN:** ativar o CDN da Hostinger (hPanel → CDN) ou Cloudflare na frente. Não é obrigatório para nota boa, mas ajuda o TTFB fora de São Paulo.
5. **Não** usar o "otimizador de CSS/JS" do LSCache nessas páginas (nada para otimizar, e ele costuma quebrar). Usar só cache de página e de navegador.

### Meta de desempenho das páginas de parceiro (mobile, laboratório)

| Métrica | Meta |
|---|---|
| Peso total | **< 60 KiB** (HTML + CSS + logo + JS do copiar), sem contar o gtag adiado |
| LCP | **< 1,8 s** |
| TBT | **< 50 ms** |
| CLS | **< 0,05** |
| Pedidos antes da interação | **≤ 5** |

### Passo a passo sugerido (implementação, outra tarefa)

1. Lucas responde às pendências do inventário (cupons, percentuais, validade, logos, aviso de afiliado).
2. Escrever o mu-plugin e os modelos neste repositório (pasta `wordpress/`), com uma página de teste estática para medir no Lighthouse antes de subir.
3. Subir o mu-plugin pelo hPanel (ação do Lucas, ou de um agente com acesso aprovado) e ativar o CPT no sitemap do Rank Math.
4. Criar um usuário editor dedicado (`agente-parceiros`, papel Editor) e uma **application password** só para ele. Guardar fora do repositório.
5. Criar os 9 parceiros por `POST /wp-json/wp/v2/parceiro` como **rascunho**, revisar e publicar.
6. Medir no PSI (com chave de API) e no Search Console. Depois, trocar os cards da /links para linkar as páginas novas.
