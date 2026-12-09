# Indexação das páginas de cupom e recomendação em IA (LUC-588)

Levantado em **09/12/2026**, só com leitura pública por HTTP (curl a partir de uma conexão residencial no Brasil). Nada foi editado no site. As páginas auditadas são o hub [/cupons/](https://marketfacil.com.br/cupons/) e as 9 páginas de parceiro: olist, joompulse, joompro, letzee, jodda-ia, saiber-id, avctoris, dr-carlos-cesar e soraia-zogbi-contabilidade.

Resumo em três linhas:

1. **A parte técnica está quase toda certa.** As 10 páginas respondem 200 sem redirecionamento, trazem canonical próprio e `index,follow`, entregam todo o conteúdo no HTML sem JS e respondem 200, com o mesmo HTML, a todos os bots de busca e de IA testados.
2. **O problema grave são os links internos.** Nenhuma página do site leva ao hub /cupons/. A home, o menu, o rodapé e os 99 posts do blog não têm nenhum link para /cupons/. Só a /links aponta para as 9 páginas de parceiro, e a própria /links não recebe link da home nem dos posts. Para o Google e o Bing, hoje essas páginas só existem pelo sitemap.
3. **No lado da IA, o que pesa é ser citado fora do site** (YouTube, Reddit, fóruns, sites de terceiros) e ter a resposta curta e datada na página. llms.txt e schema não fazem milagre.

---

## Parte A. Auditoria de indexabilidade

### A.1 O que está OK

| Item | Evidência |
|---|---|
| **Status 200, sem cadeia** | As 10 URLs responderam `200` com `num_redirects=0`, TTFB de 0,05 a 0,07 s e `x-litespeed-cache: hit`. |
| **Variações redirecionam para a canônica com 1 salto** | `http://marketfacil.com.br/cupons/` → 301 → `https://marketfacil.com.br/cupons/`. Sem barra final (`/cupons/olist`) → 301 → `/cupons/olist/`. O slug antigo `/cupom/olist/` → 301 → `/cupons/olist/`. `?post_type=cupom&p=2522` → 301 → `/cupons/joompulse/`. |
| **robots.txt libera tudo** | `User-agent: *`, `Disallow: /wp-admin/`, `Allow: /wp-admin/admin-ajax.php` e `Sitemap: https://marketfacil.com.br/sitemap_index.xml`. Não há regra para nenhum bot de IA, então todos estão liberados. |
| **meta robots** | `<meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large">` em todas. `max-snippet:-1` é importante: com ele, o Google pode usar o texto inteiro em snippets e nos recursos de IA. |
| **X-Robots-Tag** | As páginas não mandam esse cabeçalho. Só o sitemap manda `X-Robots-Tag: noindex`, o que é o normal no Rank Math e está certo. |
| **canonical** | Absoluto e autorreferente em todas, por exemplo `<link rel="canonical" href="https://marketfacil.com.br/cupons/olist/">`. Com UTM (`?utm_source=x`) e em maiúsculas (`/cupons/OLIST/`), a página responde 200 com o canonical correto. |
| **hreflang** | Não se aplica. O site é só em pt-BR, `<html lang="pt-BR">`, `og:locale pt_BR` e `inLanguage: pt-BR`. Não adicione hreflang. |
| **Sitemap** | `cupom-sitemap.xml` está no `sitemap_index.xml` (lastmod `2026-12-09T17:13:40`), lista as 10 URLs, e o lastmod de cada uma bate com o `dateModified` do JSON-LD (Olist: `17:13:40` nos dois). O robots.txt aponta para o índice. |
| **HTML sem JS** | O HTML entregue tem tudo: H1, caixa do cupom, resposta direta, tabela, passo a passo, FAQ (em `<details>`, que fica no HTML), autoria, histórico e aviso de parceria. A página da Olist tem cerca de 630 palavras de texto e o hub tem 319. Há um único `<script>` inline, que só serve ao botão "Copiar", e nenhum JS externo. |
| **Bots de busca e de IA** | Curl com o user-agent de **Googlebot, Google-Extended, Bingbot, OAI-SearchBot, ChatGPT-User, GPTBot, PerplexityBot, Perplexity-User, ClaudeBot, Claude-SearchBot, Claude-User, Applebot, Applebot-Extended e CCBot** em `/cupons/`, `/cupons/olist/` e `/robots.txt`. Todos receberam **200 com o mesmo tamanho** (hub 13.300 bytes, Olist 15.597 bytes), com H1 e JSON-LD. Não há bloqueio por user-agent no LiteSpeed nem no Hostinger. |
| **Cloudflare fora do caminho** | O DNS está na Cloudflare (`ganz.ns.cloudflare.com`, `ulla.ns.cloudflare.com`), mas o registro A aponta direto para o Hostinger (`145.223.28.35`) e as respostas vêm com `Server: LiteSpeed`, sem `cf-ray`. Ou seja, o proxy (nuvem laranja) está desligado e o bloqueio de bots de IA da Cloudflare **não se aplica**. Veja o alerta em A.3. |
| **Dados estruturados** | Cada página tem um bloco `@graph` que passa no parse de JSON sem erro: `Organization` (Marketfacil), `Person` (Lucas Sertori), `Organization` (#parceiro), `Offer` (#oferta, em 5 das 9: Olist, JoomPulse, Letzee, Jodda.ia e Saiber ID), `WebPage`, `FAQPage` e `BreadcrumbList`. No hub há `CollectionPage` + `ItemList` com as 9. As perguntas do `FAQPage` aparecem no texto visível (conferi as 4 da Olist), como o Google pede. |
| **Datas visíveis e no schema** | "Conferido em 09/12/2026", "Publicado em · Atualizado em" e o histórico estão no texto, e `datePublished`, `dateModified`, `lastReviewed` e `article:modified_time` estão no código. Isso é o que dá sinal de frescor. |
| **Links de afiliado** | `rel="sponsored nofollow noopener"`, como o Google pede para links pagos. |

### A.2 O que está errado ou falta (por gravidade)

#### 1. Páginas órfãs: nada do site leva a /cupons/ (gravidade alta)

Evidência:

- **Home:** nenhum `href` com `cupons`. O menu principal (`#menu-menu-principal`, 9 itens) e o rodapé também não têm. A home também não tem link para `/links/`.
- **/links:** tem 9 links "Ver cupom e detalhes", um para cada página de parceiro, mas **nenhum para o hub `/cupons/`**.
- **Blog:** baixei os 99 posts do `post-sitemap.xml`. **Zero** contêm `cupons/`, e **zero** contêm `/links`.
- **Entre as páginas de cupom:** o cabeçalho de cada uma tem "Cupons" e "Links", e cada parceiro lista 4 outros mais "Ver todos os cupons". Esse bloco está bom, mas só funciona depois que o robô entra por algum lugar.

**Profundidade de clique a partir da home: as páginas são inalcançáveis.** O Google e o Bing só chegam a elas pelo sitemap (e o Bing, pelo IndexNow, se estiver ligado). Página sem link interno costuma ser indexada mais devagar, recebe menos rastreamento e não herda relevância. O guia do Google sobre recursos de IA cita "deixar o conteúdo fácil de achar por links internos" como fundamento ([Google Search Central, AI features and your website](https://developers.google.com/search/docs/appearance/ai-features)).

Há posts com tema que casa direto com as páginas e que hoje não têm link para elas:

| Página de cupom | Posts que deveriam linkar para ela |
|---|---|
| /cupons/olist/ | `/sistema/tiny-erp-e-bom/`, `/sistema/tiny-erp-e-bom-vale-a-pena/`, `/martketplaces/qual-o-melhor-tiny-ou-bling/`, `/martketplaces/cadastrar-produto-mercado-livre-pelo-tiny/`, `/martketplaces/relacionar-anuncios-mercado-livre-tiny-erp/`, `/martketplaces/como-criar-kits-de-produtos-no-tiny-erp/`, `/martketplaces/como-criar-produto-com-variacao-tiny-erp/`, `/martketplaces/como-criar-anuncio-variacao-dupla-tiny-erp/`, `/martketplaces/como-criar-anuncio-mercado-livre-pelo-tiny-erp/`, `/martketplaces/importar-anuncio-com-variacao-do-mercado-livre-tiny-erp/`, `/martketplaces/gerar-etiqueta-de-envios-marketplace-tiny-erp/`, `/contabilidade/importar-xml-nfe-tiny-erp/`, `/sistema/juntar-dois-produtos-tiny/` |
| /cupons/saiber-id/ | `/contabilidade/certificado-digital-a1-barato-para-emissao-de-nf-e/`, `/contabilidade/como-emitir-notas-fiscais-eletronicas-nf-e/` |
| /cupons/soraia-zogbi-contabilidade/ | `/contabilidade/contabilidade-para-marketplace/`, `/contabilidade/elisao-fiscal-o-que-e-aprenda-a-pagar-menos-impostos/` |
| /cupons/letzee/ e /cupons/jodda-ia/ | `/martketplaces/mercado-livre/acos-tacos-roas-ml-ads/` e `/martketplaces/mercado-livre/orcamento-inicial-ml-ads-quanto-investir/` (estes dois já têm link para um artigo do blog da Letzee, mas não para a nossa página), `/contabilidade/precificacao-por-margem-de-contribuicao-o-que-e/` |
| /cupons/joompulse/ e /cupons/joompro/ | `/vendas/lista-de-fornecedores-gratuita/` (está em destaque na home) |
| /cupons/ (hub) | As calculadoras (`/calculadoras/calculadora-de-precos-mercado-livre/`, `/calculadoras/calculadora-de-precos-shopee/` e `/calculadoras/calculadora-de-precos-amazon/`), que são as páginas de mais tráfego |

#### 2. IndexNow: o módulo parece ligado, mas não dá para confirmar que o tipo `cupom` está incluído (gravidade alta, verificação rápida)

- O `/wp-json/` anuncia as rotas `/rankmath/v1/in`, `/in/submitUrls`, `/in/getLog`, `/in/clearLog` e `/in/resetKey`. Elas são do módulo **Instant Indexing** (IndexNow) do Rank Math e só aparecem com ele ativo. Ou seja, **o módulo provavelmente está ligado**.
- Não dá para ver de fora **quais tipos de post ele envia sozinho**. Por padrão, o Rank Math vem com posts e páginas. Um tipo novo, como `cupom`, precisa ser marcado em *Rank Math → Instant Indexing → Settings → Auto-Submit Post Types* ([Rank Math KB, How to Use IndexNow](https://rankmath.com/kb/instant-indexing/)). O Rank Math não envia URL com noindex.
- O IndexNow vale para **Bing, Yandex, Seznam e Naver**. O Google não usa IndexNow. O Bing diz que o IndexNow ajuda os sistemas de IA a usar a versão mais nova da página ([Bing Webmaster Blog, julho de 2025](https://blogs.bing.com/webmaster/July-2025/Keeping-Content-Discoverable-with-Sitemaps-in-AI-Powered-Search)), e o Copilot e o grounding da Microsoft usam o índice do Bing ([SEJ sobre as diretrizes novas do Bing, 2026](https://www.searchenginejournal.com/bing-adds-geo-to-official-guidelines-expands-ai-abuse-definitions/568442/)).

#### 3. Bing Webmaster Tools: não dá para confirmar a verificação (depende do Lucas)

- A home **não** tem `<meta name="msvalidate.01">`, `/BingSiteAuth.xml` responde **404** e os TXT do DNS não têm registro do Bing (há do Google, Facebook, TikTok, Pinterest e Admitad).
- O site ainda pode estar verificado por **importação do Search Console** ou por **CNAME** (que não aparece numa consulta de TXT). **Só o Lucas consegue ver isso**, entrando em [bing.com/webmasters](https://www.bing.com/webmasters).
- Isso importa mais do que parece: o Bing alimenta o Copilot, e o Webmaster Tools tem desde fevereiro de 2026 o relatório **AI Performance**, que mostra citações no Copilot e nos resumos de IA do Bing ([Bing, fev/2026](https://blogs.bing.com/webmaster/February-2026/Introducing-AI-Performance-in-Bing-Webmaster-Tools-Public-Preview)) e, desde junho de 2026, a participação nas citações e as intenções ([Bing, jun/2026](https://blogs.bing.com/search/June-2026/New-AI-Visibility-Insights-in-Bing-Webmaster-Tools-Intents-Topics-Citation-Share-Compare)).

#### 4. Feeds devolvem a página inteira com 200 (gravidade baixa)

`https://marketfacil.com.br/cupons/olist/feed/` e `https://marketfacil.com.br/cupons/feed/` respondem **200 com o HTML completo da página** (o modelo próprio intercepta o template sem tratar `is_feed()`), e o LiteSpeed guarda isso no cache. O canonical aponta para a URL certa, então o risco de duplicação é pequeno, mas são URLs extras que o robô pode rastrear. O ideal é 301 para a página ou 404.

#### 5. `http://www` faz dois saltos (gravidade baixa)

`http://www.marketfacil.com.br/cupons/olist/` → 301 → `https://www.marketfacil.com.br/cupons/olist/` → 301 → `https://marketfacil.com.br/cupons/olist/`. É o site todo, não só os cupons. Dá para resolver com uma regra só (veja o bloco de mudanças técnicas).

#### 6. Ajustes nos dados estruturados (gravidade baixa, nenhum erro bloqueante)

Validei por análise do JSON (parse sem erro e conferência dos tipos com o schema.org e as regras do Google). Nenhum erro impede a leitura. Melhorias:

| Onde | O que está | O que fazer |
|---|---|---|
| `Organization #parceiro` | `logo` é a capa 1200x630 do cupom, não o logo da empresa | Usar `sameAs` com o site oficial (e LinkedIn/Instagram do parceiro) e tirar o `logo` ou trocar pelo logo de verdade. Isso ajuda a IA a ligar a página à entidade certa |
| `Person #lucas` | Só nome, cargo e `worksFor` | Adicionar `url` (`/quem-somos/`), `sameAs` (YouTube, Instagram e LinkedIn do Lucas) e `image`. Autoria verificável é um sinal de E-E-A-T |
| `Organization #organization` | `sameAs` só com Instagram e YouTube | Adicionar TikTok, LinkedIn e o que mais existir. Trocar o `logo` do favicon 300x300 por um logo 512x512 |
| `WebSite` | Aparece só aninhado no `isPartOf` | Declarar como nó próprio com `publisher` e `inLanguage` (opcional) |
| `CollectionPage` (hub) | Sem `datePublished`/`dateModified` | Adicionar `dateModified` igual ao lastmod do sitemap |
| `Offer` | Sem `validFrom` e sem `eligibleRegion` | Adicionar `validFrom` (a data do `mf_conferido_em`) e `eligibleRegion: BR`. Não inventar `price` nem `priceValidUntil` |
| `FAQPage` | Correto | Manter, mas sem expectativa de rich result: o Google limitou o rich result de FAQ a sites de governo e saúde em 2023 ([Google, 2023](https://developers.google.com/search/blog/2023/08/howto-faq-changes)) e parou de exibi-lo para todos em maio de 2026 ([documentação do FAQPage](https://developers.google.com/search/docs/appearance/structured-data/faqpage)). O valor agora é o texto das perguntas e respostas, que fica visível |
| Hub | `og:image` genérica (`og-marketfacil.jpg`) | Criar uma capa própria do hub |
| Data visível | "Conferido em 09/12/2026" é texto solto | Envolver em `<time datetime="2026-12-09">` |

#### 7. Observações para o agente de palavras-chave (não é desta tarefa)

- Os titles estão longos: Olist com 97 caracteres, JoomPro 98, Soraia Zogbi 95, Avctoris 88. O Google corta em ~60 caracteres no celular.
- O title da Olist repete a marca: "...Olist Tiny dezembro 2026: **Marketfacil** (30 dias grátis + 50% OFF) | **Marketfacil**". Faz sentido porque o cupom é a palavra Marketfacil, mas o sufixo "| Marketfacil" pode sair nessa página.
- O sitemap não tem `<image:image>`. Isso é opcional, porque as capas estão no HTML com `width` e `height`.

### A.3 Alertas para o futuro

- **Se alguém ligar o proxy da Cloudflare (nuvem laranja)**, a Cloudflare pode passar a bloquear os bots de IA. Desde 01/07/2025, ela bloqueia por padrão os crawlers de IA em domínios novos e tem o botão "Block AI bots" ([MIT Technology Review](https://www.technologyreview.com/2025/07/01/1119498/cloudflare-will-now-by-default-block-ai-bots-from-crawling-its-clients-websites/), [Search Engine Land](https://searchengineland.com/cloudflare-to-block-ai-crawlers-by-default-with-new-pay-per-crawl-initiative-457708)). Nesse caso, confira em *Security → Bots / AI Crawl Control* que OAI-SearchBot, ChatGPT-User, PerplexityBot, Perplexity-User, Claude-SearchBot, Claude-User e Bingbot estão permitidos.
- **O teste por user-agent não simula o IP real dos bots.** Se o Hostinger ou um WAF filtrar por IP ou ASN, um bloqueio desses não aparece no curl. Para confirmar com o tráfego real, veja os **logs de acesso no hPanel** (*Sites → Logs de acesso*) e procure `OAI-SearchBot`, `ChatGPT-User`, `PerplexityBot`, `Claude-SearchBot` e `bingbot` com status 200 em `/cupons/`.
- **GPTBot, ClaudeBot, Google-Extended, Applebot-Extended e CCBot são bots de treinamento**, não de busca. Bloqueá-los não tira o site do ChatGPT search, do Claude nem do Google. Hoje estão liberados. Liberar ou não é uma decisão do Lucas, e a recomendação é **deixar liberado**: uma marca pequena ganha mais aparecendo nos modelos do que perde.
- **Sem gtag nas páginas de cupom**, não dá para medir o tráfego vindo de IA nelas pelo GA4. Veja a Parte B.4.

---

## Parte B. Pesquisa: como aparecer como recomendação nas IAs (GEO)

### B.1 De onde cada IA puxa as fontes

| IA | De onde vem a fonte | Bot que precisa estar liberado | O que faz citar |
|---|---|---|---|
| **Google AI Overviews e AI Mode** | Do índice do Google. Basta a página estar indexada e poder aparecer com snippet; **não há requisito técnico extra** ([Google Search Central](https://developers.google.com/search/docs/appearance/ai-features)). Os dois usam **query fan-out**: dividem a pergunta em várias subconsultas e juntam os resultados, por isso podem citar páginas que não estão no top 10 da consulta original ([Google, guia de otimização para IA](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide)). | Googlebot. O `Google-Extended` **não** afeta a Busca, só o Gemini e o treinamento | SEO básico, conteúdo único e útil, texto que bate com a subpergunta, schema igual ao texto visível ([Google, maio/2025](https://developers.google.com/search/blog/2025/05/succeeding-in-ai-search)). Os cliques de IA entram no relatório de desempenho do Search Console |
| **Gemini (app)** | Busca do Google (grounding), com as mesmas regras acima | Googlebot | Igual ao Google |
| **ChatGPT (search)** | Índice próprio do OAI-SearchBot mais provedores de busca, sendo o Bing o principal histórico. A Seer viu que **87% das citações do SearchGPT batiam com o top do Bing** ([Seer Interactive](https://www.seerinteractive.com/insights/87-percent-of-searchgpt-citations-match-bings-top-results)). Estudos mais novos mostram a sobreposição caindo, ou seja, o ChatGPT faz as próprias subconsultas ([Ahrefs](https://ahrefs.com/blog/ai-search-overlap/)) | **OAI-SearchBot** (decide se aparece na busca) e ChatGPT-User (busca a página na hora, a pedido do usuário). A OpenAI recomenda liberar o OAI-SearchBot e os IPs publicados dela ([OpenAI, crawlers](https://developers.openai.com/api/docs/bots)) | Estar no Bing e no índice da OpenAI, ter menções da marca em fontes de terceiros e responder direto |
| **Microsoft Copilot** | Índice do Bing. As diretrizes do Bing de 2026 passaram a cobrir o Copilot e o grounding, e falam de GEO ([SEJ](https://www.searchenginejournal.com/bing-adds-geo-to-official-guidelines-expands-ai-abuse-definitions/568442/), [Bing, grounding](https://blogs.bing.com/search/February-2026/Elevating-the-Role-of-Grounding-on-the-AI-Web)) | Bingbot | Indexação no Bing, IndexNow, sitemap. `noindex` tira do Copilot, e `noarchive` impede o uso nas respostas |
| **Perplexity** | Índice próprio (PerplexityBot) mais a busca na hora (Perplexity-User) ([Perplexity, crawlers](https://docs.perplexity.ai/guides/perplexitybot)) | PerplexityBot e Perplexity-User | Página recente, resposta objetiva, fontes que ela já confia (Reddit, YouTube) |
| **Claude** | Busca na web via **Brave Search**, segundo a lista de subprocessadores da Anthropic ([TechCrunch](https://techcrunch.com/2025/03/21/anthropic-appears-to-be-using-brave-to-power-web-searches-for-its-claude-chatbot/), [Simon Willison](https://simonwillison.net/2025/Mar/21/anthropic-use-brave/)), mais os bots próprios | **Claude-SearchBot** (qualidade da busca) e Claude-User (busca a pedido do usuário). O ClaudeBot é só de treinamento ([Anthropic, crawlers](https://support.claude.com/en/articles/8896518-does-anthropic-crawl-data-from-the-web-and-how-can-site-owners-block-the-crawler)) | Estar no índice do Brave. O Brave descobre páginas por links e pelo próprio rastreamento, e não tem ferramenta de envio. Links externos e internos ajudam |

**Conclusão prática:** se o site estiver bem indexado no **Google, no Bing e no Brave**, ele está elegível em todas. O que decide **quem é citado** entre as páginas elegíveis é relevância para a subpergunta, clareza, frescor e, sobretudo, **reputação da marca fora do site**.

### B.2 O que funciona de verdade e o que é mito

| Tática | Veredito | Por quê |
|---|---|---|
| **Menções da marca em outros sites** (YouTube, Reddit, fóruns, blogs, notícias) | **Funciona, e é o fator mais forte medido** | Estudo da Ahrefs com 75 mil marcas: as menções na web têm a maior correlação com aparecer nos AI Overviews (0,664), acima do texto-âncora dos links (0,527) e do volume de busca da marca (0,392). Os links (DR, 0,326) pesam menos. O quartil com mais menções teve em média 169 aparições contra 14 do quartil seguinte ([Ahrefs, mai/2025](https://ahrefs.com/blog/ai-overview-brand-correlation/)). É correlação, não prova de causa |
| **YouTube** | **Funciona** | O YouTube aparece entre os domínios mais citados nos AI Overviews em vários estudos: o mais citado no SE Ranking, 5,6% das URLs citadas na Ahrefs e o segundo no Profound ([Search Engine Roundtable](https://www.seroundtable.com/chatgpt-google-aio-sources-39578.html), [SEJ](https://www.searchenginejournal.com/googles-ai-overviews-ditch-reddit-embrace-youtube-study/524200/), [Search Engine Land](https://searchengineland.com/ai-search-engines-cite-reddit-youtube-and-linkedin-most-study-473138)). **É o maior trunfo da Marketfacil** |
| **Reddit e fóruns** | Funciona, com variação | No Profound, o Reddit foi a fonte nº 1 dos AI Overviews (21%). Em outros estudos ele quase some. Vale **participar de verdade** em r/empreendedorismo, r/MercadoLivre e grupos de vendedores, sem spam de link |
| **Resposta direta no começo, listas, tabelas e comparativos** | **Funciona** | A IA extrai trechos que respondem a subperguntas do fan-out. O estudo GEO (Princeton e outros) mediu **cerca de +40% de visibilidade** ao incluir estatísticas, citações e fontes no texto ([Aggarwal et al., arXiv](https://arxiv.org/abs/2311.09735)), num teste com motor generativo e métrica do próprio modelo, não com cliques. As páginas de cupom já seguem o formato (resposta em 1 parágrafo, tabela-resumo e passo a passo) |
| **Dados próprios** (preço conferido, data, teste, número) | **Funciona** | É o que torna a página "única e útil", o critério que o Google mais repete ([guia de otimização para IA](https://developers.google.com/search/docs/fundamentals/ai-optimization-guide)). Para cupom: "conferido em 09/12/2026", o histórico da oferta e um print do desconto aplicado |
| **Frescor** | Funciona para cupom | Cupom é consulta de alta sensibilidade a data. O `dateModified` real, o "Conferido em" visível e o lastmod no sitemap/IndexNow precisam andar juntos. **Mudar a data sem conferir é arriscado**: a IA e o usuário percebem, e as diretrizes do Bing tratam manipulação como abuso |
| **Autoria** (pessoa real, página de autor, sameAs) | Ajuda indiretamente | Faz parte do E-E-A-T e ajuda a IA a ligar a marca ao Lucas e ao canal. Barato de fazer |
| **Schema (JSON-LD)** | Ajuda pouco, mas não atrapalha | O Google diz que **não é necessário** para a IA, que deve bater com o texto visível, e segundo relatos o AI Mode não lê o JSON-LD bruto na hora da consulta ([SEJ](https://searchenginejournal.com/google-shows-how-structured-data-reaches-ai-mode-answers/600308)). Serve para entidade, rich results e Bing. Manter, sem esperar milagre |
| **FAQ** | O texto funciona, o rich result não | O formato pergunta-resposta casa com subconsultas. O rich result de FAQ acabou no Google em 2026 |
| **llms.txt** | **Mito, por enquanto** | John Mueller (Google, jun/2025): "nenhum sistema de IA usa llms.txt" e dá para ver nos logs que nem pedem o arquivo. Gary Illyes disse que o Google não suporta nem pretende suportar ([Search Engine Roundtable](https://www.seroundtable.com/google-llms-txt-39607.html), [Search Engine Land](https://searchengineland.com/google-says-normal-seo-works-for-ranking-in-ai-overviews-and-llms-txt-wont-be-used-459422)). Custa pouco e não faz mal, mas é prioridade baixa |
| **Anúncio pago** | Não ajuda | Na Ahrefs, o tráfego de anúncio da marca teve correlação fraca (0,216) |
| **Texto gerado em massa e páginas "portal"** | Prejudica | As diretrizes novas do Bing ampliaram a definição de abuso com IA. O Google trata como spam de conteúdo em escala |

Vale saber também que **ser citado traz clique**. A Seer viu que as marcas citadas no AI Overview têm +35% de cliques orgânicos que as não citadas, embora o CTR geral com AI Overview tenha caído 61% ([Seer, set/2025](https://seerinteractive.com/insights/aio-impact-on-google-ctr-september-2025-update)). Na versão de 2026, ser citado deu +120% de cliques por impressão contra não ser citado ([Seer, 2026](https://seerinteractive.com/insights/aio-impact-on-google-ctr-2026-update)).

### B.3 Como isso se aplica à Marketfacil

**Páginas de cupom ("cupom olist tiny", "cupom joompulse" etc.)**

- Cupom é consulta de marca do parceiro, e a concorrência são os agregadores de cupom e o próprio parceiro. A IA tende a citar **quem tem o código, conferido e datado, e uma prova**. O formato atual está certo: resposta no 1º parágrafo, tabela, "Conferido em" e histórico.
- **Diferencial que agregador não tem: prova.** Coloque um print ou um vídeo curto do cupom aplicado no checkout, com data, e o "por que a Marketfacil recomenda" com a experiência real do Lucas usando a ferramenta. É o "dado próprio" que a IA usa.
- **Peça aos parceiros que linkem a página.** Muitos têm página de parceiros ou afiliados (Olist, Letzee, JoomPulse). Uma menção "cupom MARKETFACIL40 no site da Marketfacil" na página do parceiro é a fonte mais forte possível para "cupom JoomPulse".

**Consultas de recomendação ("melhor ferramenta para vendedor de Mercado Livre", "melhor ERP para Mercado Livre", "Tiny ou Bling")**

- Aqui a IA monta uma **lista**. Ela cita páginas de comparativo e repete marcas que aparecem em muitas fontes. Página de cupom sozinha não ganha essa consulta.
- Faça **comparativos honestos no blog**, que já tem base: "Qual o melhor: Tiny ou Bling?" e "Tiny ERP é bom?". Por exemplo: "Melhores ferramentas para vendedor de Mercado Livre em 2027 (testadas)", "ERP para Mercado Livre: Olist Tiny x Bling x ...", "Ferramentas de análise de mercado para ML: JoomPulse x ...". Use tabela com critério, preço conferido com data, para quem serve e para quem **não** serve, e incluir concorrentes que não são parceiros (sem isso, não é comparativo confiável). Cada comparativo linka para a página de cupom.
- **Cada vídeo do YouTube é uma menção indexável.** No título e na descrição, escreva a consulta por extenso ("Olist Tiny vale a pena? cupom Marketfacil"), coloque capítulos, o link para `/cupons/<parceiro>/` na descrição e no comentário fixado, e revise as legendas (a IA lê a transcrição). Os vídeos de review dos parceiros são exatamente o que os AI Overviews citam.
- **A comunidade** (grupo, alunos) gera menções orgânicas: incentive quem usou o cupom a comentar em fóruns e no Reddit **com a própria experiência**. Nada de roteiro pronto nem conta falsa.
- **A entidade "Marketfacil"** precisa ser consistente em todo lugar: mesmo nome (com a grafia "Marketfacil"), mesma descrição curta ("ensina a vender no Mercado Livre e na Shopee"), links cruzados entre site, YouTube, Instagram, TikTok e LinkedIn, e `sameAs` no schema. Isso ajuda a IA a reconhecer a marca como fonte de vendedor de marketplace.

### B.4 Como medir se aparecemos

**Consultas de teste** (rodar 1x por semana, em aba anônima e sem login quando der, sempre igual):

| Grupo | Consultas |
|---|---|
| Cupom (marca do parceiro) | "cupom olist tiny", "cupom de desconto olist", "cupom joompulse", "cupom letzee", "cupom jodda ia", "cupom joompro", "certificado digital A1 barato para vendedor", "registro de marca de imagem avctoris" |
| Recomendação | "melhor ERP para vendedor de Mercado Livre", "Tiny ou Bling, qual é melhor?", "melhor ferramenta para analisar mercado no Mercado Livre", "ferramenta para calcular lucro por venda no Mercado Livre", "contador para vendedor de marketplace", "advogado para vendedor de Mercado Livre" |
| Marca | "o que é a Marketfacil", "Marketfacil é confiável?", "cupons Marketfacil" |

Onde rodar: Google (com AI Overview e na aba **AI Mode**), Gemini, ChatGPT (com busca ligada), Copilot, Perplexity e Claude (com busca na web).

**Log de citações** (planilha, uma linha por consulta × IA × semana):

```
data | ia | consulta | apareceu_marketfacil (sim/não) | tipo (citação com link / só menção / recomendação) | url_citada | posição na lista | concorrentes citados | print (link)
```

**Ferramentas grátis ou baratas**

- **Google Search Console**: os cliques e impressões de AI Overviews e AI Mode entram no relatório de Desempenho, sem separação ([Google](https://developers.google.com/search/docs/appearance/ai-features)). Filtrar a página por `/cupons/` e acompanhar as impressões.
- **Bing Webmaster Tools → AI Performance** (grátis): citações no Copilot e nos resumos do Bing, participação nas citações e intenções. **É a única medição oficial de citação em IA hoje.**
- **Logs de acesso do Hostinger** (grátis): `ChatGPT-User`, `Perplexity-User` e `Claude-User` em `/cupons/...` indicam que **uma pessoa perguntou algo à IA e ela foi buscar a nossa página**. É o melhor sinal de uso real disponível. Já `OAI-SearchBot`, `PerplexityBot` e `Claude-SearchBot` indicam indexação.
- **Tráfego vindo de IA**: o ChatGPT costuma acrescentar `utm_source=chatgpt.com` aos links. Como as páginas de cupom não carregam o gtag, essa visita só aparece no log do servidor (pelo referrer e pelos parâmetros na URL) ou no destino do parceiro. Se o Lucas quiser medir no GA4, a saída é ligar o gtag adiado pelo filtro `mf_cupons_head_extra`, como na home.
- **Ferramentas pagas de monitoramento**, se um dia valer a pena: Otterly (~US$ 29/mês, a mais barata) e Peec AI (~€ 89/mês). O Profound é caro e corporativo. Os preços são de páginas de comparação de 2026 e mudam muito ([comparativo de preços](https://gracker.ai/blog/ai-visibility-tools-pricing-compared-2026)). **No começo, o log manual semanal basta.**

---

## Plano de ação priorizado

### Agora (no site, pelo agente do site)

1. **Links internos para /cupons/** (item 1 do bloco técnico): menu, rodapé, home, /links e posts. É o que mais muda a indexação.
2. **IndexNow**: marcar o tipo `cupom` no auto-submit do Rank Math e reenviar as 10 URLs.
3. **Ajustes de schema** (Person, parceiro, hub, Offer, `<time>`).
4. **Feeds dos cupons** com 301 para a página.
5. **Regra única** de `http://www` para `https://` sem www.
6. Capa própria do hub (`og:image`).

### Rotina semanal (15 a 30 min)

- Rodar as consultas de teste da B.4 e preencher o log de citações.
- Olhar no Search Console: cobertura do `cupom-sitemap.xml` (as 10 indexadas?) e impressões de `/cupons/`.
- Olhar no Bing Webmaster: AI Performance e URLs indexadas.
- Procurar `ChatGPT-User|Perplexity-User|Claude-User|OAI-SearchBot|bingbot` em `/cupons/` nos logs do Hostinger.
- **Mensal (1º dia útil, já previsto):** conferir cupom e oferta, atualizar `mf_conferido_em` e o histórico. O Rank Math manda o IndexNow sozinho ao salvar. Só mude a data quando conferir de verdade.

### Depende do Lucas

1. **Bing Webmaster Tools:** entrar, confirmar se o site está verificado (se não, *Importar do Google Search Console*, que é o mais rápido), enviar o `sitemap_index.xml` e ativar o AI Performance.
2. **YouTube:** nos vídeos que falam dos parceiros, colocar o link `/cupons/<parceiro>/` na descrição e no comentário fixado, título com a consulta por extenso e legenda revisada. Planejar 1 vídeo de comparativo ("melhores ferramentas para vendedor de ML") que leva para o hub.
3. **Parceiros:** pedir a cada um a menção ou o link para a página de cupom na página de parceiros ou afiliados deles.
4. **Menções externas:** responder em Reddit e fóruns de vendedores quando o assunto for ERP, certificado ou ferramenta, com a experiência dele (sem spam de link). Garantir perfis consistentes (LinkedIn da empresa e do Lucas) e passar as URLs para o `sameAs`.
5. **Treinamento de IA:** decidir se os bots de treinamento continuam liberados (recomendação: sim).
6. **Cloudflare:** se um dia ligar o proxy, liberar os bots de IA (alerta da A.3).

---

## Mudanças técnicas para aplicar

Instruções para o agente do site. Confira cada item depois com o curl indicado.

### 1. Links internos

1. **Menu principal** (*Aparência → Menus → "Menu principal"*): adicionar o item **"Cupons"** → `https://marketfacil.com.br/cupons/`.
2. **Rodapé do tema Zento** (widget ou menu do rodapé): adicionar "Cupons de parceiros" → `/cupons/`.
3. **Home**: um bloco ou link de texto "Cupons e descontos para vendedores" → `/cupons/`, perto das calculadoras ou da lista de fornecedores.
4. **/links (página 2466)**: adicionar um link **"Ver todos os cupons"** → `/cupons/` (sem `data-link-id`, como os "Ver cupom e detalhes"). Não mexer nos 24 hrefs externos nem nos scripts.
5. **Calculadoras** (ML, Shopee, Amazon): no fim de cada uma, uma linha "Ferramentas e cupons para vendedores: [ver cupons](/cupons/)".
6. **Posts do blog**, com uma frase contextual e âncora descritiva (nunca "clique aqui"), seguindo a tabela da seção A.2, item 1:
   - Nos 13 posts do Tiny: "Se for assinar, use o [cupom de desconto do Olist Tiny](/cupons/olist/)".
   - Nos 2 de nota fiscal e certificado: "[certificado digital A1 com desconto](/cupons/saiber-id/)".
   - Em `contabilidade-para-marketplace` e `elisao-fiscal`: "[contadora para vendedor de marketplace](/cupons/soraia-zogbi-contabilidade/)".
   - Em `acos-tacos-roas-ml-ads` e `orcamento-inicial-ml-ads-quanto-investir`: links para `/cupons/letzee/` e `/cupons/jodda-ia/`.
   - Em `lista-de-fornecedores-gratuita`: links para `/cupons/joompulse/` e `/cupons/joompro/`.
   - Links internos sem `nofollow` e sem `target="_blank"`.
   - Cuidado com o wptexturize: editar pelo editor de blocos ou pela REST com o texto cru.

Para conferir (deve dar mais de 0 em cada):

```sh
curl -s https://marketfacil.com.br/ | grep -c 'href="https://marketfacil.com.br/cupons/"'
curl -s https://marketfacil.com.br/links/ | grep -c '/cupons/"'
curl -s https://marketfacil.com.br/sistema/tiny-erp-e-bom/ | grep -c '/cupons/olist/'
```

### 2. Rank Math: IndexNow

1. *Rank Math → Painel → Módulos*: confirmar que **Instant Indexing** está ativo.
2. *Rank Math → Instant Indexing → Settings*: em **Auto-Submit Post Types**, marcar **Cupons (`cupom`)** além de Posts e Páginas. Confirmar que existe uma **API Key** e que o arquivo dela abre: `https://marketfacil.com.br/<key>.txt` deve devolver 200 com a própria chave.
3. *Instant Indexing → Submit URLs*: enviar de uma vez as 10 URLs (o hub e as 9 de parceiro) e também `/links/`, a home e os posts que ganharem link.
4. Na aba **History**, conferir que a resposta foi `200` ou `202`.
5. Não instalar o "Instant Indexing for Google" para essas páginas: a API de indexação do Google é só para vagas e transmissões ao vivo.

### 3. Rank Math: sitemap e robots

- **Não mudar o robots.txt.** Ele está certo. Não adicionar `Disallow` para nenhum bot de IA.
- *Rank Math → Sitemap → Cupons*: já está incluído. Opcional: ligar **Include Images** para as capas entrarem no sitemap.
- *Rank Math → Títulos e Meta → Cupons*: conferir que o robots padrão é `index` e que **"noarchive" não está marcado**, porque o Bing usa `noarchive` para tirar a página do Copilot.
- Opcional e de baixa prioridade: se a versão do Rank Math tiver o módulo **llms.txt**, ligar com o hub e as páginas de cupom. Não espere efeito.

### 4. Feeds dos cupons

No plugin Marketfacil Cupons, onde o template é interceptado, antes de renderizar:

```php
// Feed de um cupom ou do arquivo /cupons/ → 301 para a página
add_action( 'template_redirect', function () {
    if ( is_feed() && ( is_singular( 'cupom' ) || is_post_type_archive( 'cupom' ) ) ) {
        $alvo = is_singular( 'cupom' ) ? get_permalink( get_queried_object_id() ) : get_post_type_archive_link( 'cupom' );
        wp_safe_redirect( $alvo, 301 );
        exit;
    }
}, 1 );
```

Depois, limpar o cache do LiteSpeed e conferir:

```sh
curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" https://marketfacil.com.br/cupons/olist/feed/
# esperado: 301 https://marketfacil.com.br/cupons/olist/
```

### 5. Um salto só para http://www

No `.htaccess` (hPanel → Gerenciador de Arquivos), **antes** do bloco `# BEGIN WordPress`:

```apache
RewriteEngine On
RewriteCond %{HTTP_HOST} ^www\.marketfacil\.com\.br$ [NC,OR]
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://marketfacil.com.br/$1 [R=301,L]
```

Antes de mexer, compare com as regras que o Hostinger ou o LiteSpeed já tenham ali e evite duplicar. Para conferir: `curl -s -o /dev/null -w "%{http_code} %{redirect_url}\n" http://www.marketfacil.com.br/cupons/olist/` deve ir direto para `https://marketfacil.com.br/cupons/olist/`.

### 6. Schema (no JSON-LD gerado pelo plugin)

- `Person #lucas`: adicionar
  ```json
  "url": "https://marketfacil.com.br/quem-somos/",
  "sameAs": ["https://www.youtube.com/@market-facil", "https://www.instagram.com/market.facil/", "<LinkedIn do Lucas>"]
  ```
- `Organization #organization`: completar o `sameAs` (TikTok, LinkedIn) e trocar o `logo` por um `ImageObject` 512x512.
- `Organization #parceiro`: adicionar `sameAs` com o site oficial do parceiro, por exemplo `["https://olist.com/"]`. Tirar o `logo` que aponta para a capa 1200x630 ou trocar pelo logo real.
- `Offer`: adicionar `"validFrom": "<mf_conferido_em em AAAA-MM-DD>"` e `"eligibleRegion": {"@type": "Country", "name": "BR"}`. Não colocar preço que não esteja na página.
- Hub `CollectionPage`: adicionar `"dateModified"` (o mesmo valor do lastmod do `cupom-sitemap.xml` para `/cupons/`) e `"about": {"@id": "https://marketfacil.com.br/#organization"}`.
- Visível: trocar "Conferido em 09/12/2026" por `Conferido em <time datetime="2026-12-09">09/12/2026</time>`, e fazer o mesmo em "Publicado em · Atualizado em".
- Hub: `og:image` próprio, 1200x630.
- Depois de publicar, validar uma página de parceiro e o hub no [Teste de pesquisa aprimorada](https://search.google.com/test/rich-results) e no [Schema Markup Validator](https://validator.schema.org/).

### 7. Depois de aplicar tudo

1. Limpar o cache do LiteSpeed (*LiteSpeed Cache → Purge All*).
2. No Search Console, abrir **Inspeção de URL** em `/cupons/` e em 2 ou 3 páginas de parceiro e clicar em **Solicitar indexação**.
3. Reenviar as URLs pelo IndexNow (item 2).
4. Rodar de novo os curls desta página e anotar o resultado em `docs/seo-parceiros/cupons-publicados.md`.
