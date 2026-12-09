# Análise de concorrente: páginas de cupom da Escola de Lojista (SEO e GEO)

> Linear LUC-588 · coleta feita em 09/12/2026 · só HTTP, fetch e busca na web (sem navegador)
> Objetivo: entender por que a Escola de Lojista aparece em tudo nas buscas por cupom e definir o modelo das páginas de parceiro da Marketfacil.

---

## Resumo executivo

A Escola de Lojista não ganha por técnica. Ganha por **chegar antes**, com **página dedicada por parceiro**, **termo exato no título e na URL**, **código repetido em todo lugar** e **sinal de frescor todo mês**. Em SEO técnico eles têm falhas sérias: 13 de 18 páginas de cupom sem H1, conteúdo duplicado, nenhum schema de FAQ ou de oferta, links de afiliado sem `rel="sponsored"`, cerca de 1,4 MB por página e nenhuma CDN.

A concorrência no nicho de **cupons de ferramentas B2B para seller** é pequena. Os grandes agregadores (Cuponomia, Méliuz, Coupert) não têm os códigos de JoomPro, JoomPulse, Jodda ou Letzee e acabam ranqueando com páginas de marcas parecidas, como Joom e Joma. Quem tem página própria e código real aparece. Hoje são a Escola de Lojista, o Onicanal (`/parceiros/`) e o Geferson Alencar. A Marketfacil não aparece em nenhuma das 13 consultas testadas.

**Recomendação:** criar `/cupons/{parceiro}/` como tipo de post próprio no WordPress da Marketfacil (Rank Math já está instalado). O template deve ser leve, com:

- caixa do cupom acima da dobra, com botão de copiar e validade;
- resposta direta de 40 a 60 palavras;
- tabela-resumo;
- FAQ real;
- autoria com experiência de uso;
- histórico de códigos;
- schema `WebPage` + `Offer` + `FAQPage` + `BreadcrumbList` + `Person`.

A verificação deve ser **mensal**, com data visível.

---

## 0. Método e limitações

| Item | Como foi feito | Limitação |
|---|---|---|
| Páginas | `curl` em todas as 25 URLs do sitemap `avada_portfolio` + listagem + `/cupons/` + 1 categoria; extração com BeautifulSoup | Sem renderizar JS. Tudo que só aparece via JS ficou de fora (a Escola é renderizada no servidor, então quase nada se perde) |
| Velocidade | PageSpeed Insights API pública | **Cota diária esgotada (HTTP 429)** para a chave anônima, nas 6 tentativas (3 páginas × mobile/desktop). Sem chave própria no ambiente. LCP e CLS **não medidos**; em vez disso medi TTFB, peso por tipo de recurso e número de requisições via HTTP |
| Buscas | Bing (`mkt=pt-BR&cc=BR`) e DuckDuckGo HTML (`kl=br-pt`, usa índice do Bing) via `curl`; WebSearch do Claude como apoio | **Google bloqueia busca sem JS** (devolve página "enablejs"), então o top 10 do Google e a **resposta de IA do Google (AI Overview) não puderam ser lidos**. O Bing devolveu uma SERP genérica de "cupom" para várias consultas curtas (sinal de tráfego automatizado), e o DDG limitou algumas consultas (0 resultados). O WebSearch do Claude usa índice dos EUA e **não achou nenhuma página de cupom JoomPro/JoomPulse**, o que é útil como sinal de lacuna, mas não reflete o Google BR |
| GEO | Inferido pela estrutura das páginas citáveis + posição nas buscas que deu para ler | Não houve como capturar quem a IA do Google cita. Recomendo que o Lucas faça uma checagem manual de 5 consultas no Google logado (ver item 4.3) |

Arquivos brutos da coleta ficaram no scratchpad da sessão (não versionados).

---

## 1. As páginas `/fornecedor/`

### 1.1 Inventário

O sitemap `avada_portfolio-sitemap.xml` tem **25 URLs + a listagem**. "Fornecedor" é o tipo de post *Portfolio* do tema Avada com o slug trocado para `/fornecedor/` e a taxonomia em `/fornecedor_categoria/`.

| Tipo | Qtd. | Exemplos |
|---|---|---|
| Cupom de ferramenta/serviço | 18 | JoomPro, JoomPulse, Bling, Olist Tiny, Envios da Olist, SuperFrete, Melhor Envio, Frenet, Loggi, Ton, PagBank, Remessa Online (2), Nuvemshop, Yampi, WBuy, Vendizap, JivoChat |
| Fornecedor de atacado (moda infantil etc.) | 6 | Laços Blush, Lefante, Fábrica de Sonhos, Casulo de Anjo, Onda Marinha, Trend4Kids |
| Curso | 1 | Fotografia de produto com celular |

### 1.2 Página exemplo: JoomPro

URL: `/fornecedor/cupom-de-desconto-joompro-importacao-de-produtos-da-china/`

| Elemento | Valor |
|---|---|
| `<title>` | Cupom de Desconto JoomPro 10% OFF na Primeira Compra |
| Meta description | Use o cupom de desconto JoomPro ESCOLA10 e ganhe 10% de desconto na primeira compra para importar produtos da China. |
| H1 | **Nenhum.** O título visível ("Cupom de Desconto JoomPro 10% OFF na importação de produtos da China") não é H1 |
| H2 | 29, sendo **14 duplicados**. O bloco inteiro de conteúdo aparece duas vezes (linhas 3 e 5 do Fusion Builder, ambas visíveis) |
| H2 únicos (ordem) | Cupom de Desconto JoomPro · Cupom especial Black Friday 2026 · O que é a JoomPro? · Como funciona a JoomPro? · A JoomPro é confiável? · Qual o pedido mínimo…? · Como importar produtos da China pela JoomPro? · Quanto tempo demora para receber? · Compre da China e receba em até 30 dias · Pagamento Facilitado · Soluções Enterprise · Compre Agora e Receba em Lotes · Vale a pena importar da China para revender? · Como Economizar na Primeira Compra · Conclusão |
| Texto | ~2.500 palavras no `<main>`, **metade duplicada** (≈1.200 úteis). Parágrafos curtos, muitas listas, H3 numerados para os passos |
| Cupom | Texto simples em negrito: "Cupom JoomPro: ESCOLA10", mais ESCOLA12 (BF, primeira compra) e ESCOLA6 (recompra). **Sem botão de copiar, sem validade, sem data de verificação.** Código repetido ~10 vezes (título, meta, alt, legenda, conclusão) |
| Botões | "USAR CUPOM JOOMPRO" e "ACESSAR SITE JOOMPRO" (`fusion-button`), ambos para `joom.pro/pt-br/search?utm_source=Escola_dos_Lojistas&utm_medium=Partner_Program…` |
| FAQ | Não há seção FAQ formal; as perguntas viram H2 ("A JoomPro é confiável?", "Qual o pedido mínimo…?") |
| Schema (Yoast) | `WebPage` (datePublished 2026-06-17, dateModified 2026-11-23), `BreadcrumbList`, `ImageObject`, `WebSite` + `SearchAction`, `Organization` (com `vatID`, `legalName`, `sameAs`). **Sem `FAQPage`, `Offer`, `Article` nem `Person`** |
| Canonical | Autorreferente |
| OG | `og:type=article`, `og:image` = banner 1170 px do cupom, `article:modified_time` presente, sem `article:published_time` |
| Autor | "Amanda Garcia" num `span.vcard.rich-snippet-hidden`. A data aparece na tela como texto ISO cru ("2026-11-23T14:07:50+00:00"). O arquivo do autor `/author/amanda-garcia/` tem canonical para a home |
| Links externos | 13, todos para joom.pro com UTM, `rel="noopener"` ou `noopener noreferrer`. **Sem `nofollow`/`sponsored`** |
| Links internos | 17 no `<main>` (menu, rodapé, "Informações do Fornecedor"). Quase nenhum link contextual para outros cupons ou posts |
| Imagens | 11 (5 únicas, repetidas pela duplicação), PNG/JPG de 750 a 1.345 px, alt com palavra-chave ("Cupom de desconto Joompro ESCOLA10z", com erro de digitação) |
| Breadcrumb | Só no schema; **não há breadcrumb visível** |

### 1.3 Padrões nas 18 páginas de cupom

| Aspecto | O que encontrei |
|---|---|
| Title | Sempre "Cupom (de desconto) {Marca} {benefício} {Mês Ano}". Ex.: "Cupom SuperFrete Desconto R$ 25 em 5 envios Dezembro 2026", "Cupom Melhor Envio 20% de desconto em 10 envios**Nobembro** 2026" (erro), "Nuvemshop Cupom de Desconto **Janeiro 2026**" (desatualizado) |
| Meta description | Sempre traz o código e o benefício: "Use o cupom SuperFrete ESCOL e ganhe R$5…" |
| Slug | `cupom-de-desconto-{marca}` ou `{marca}-cupom-de-desconto`; o mais longo tem 9 palavras |
| H1 | **0 H1 em 13 de 18**; 2 ou 3 H1 em algumas (Bling, Olist Tiny, Remessa Conta Global). Só a Frenet tem 1 H1 correto |
| Tamanho | 620 a 3.500 palavras no `<main>` (média ≈ 1.200). As mais novas (Frenet, Olist Tiny, JoomPro) passam de 2.500 |
| Perguntas como subtítulo | Variam muito: 35 (Frenet), 19 (Olist Tiny), 14 (JoomPro), 13 (Ton), 0 (Melhor Envio) |
| Bloco "resposta direta" | Só nas páginas atualizadas em nov./dez.: "Qual é o melhor cupom SuperFrete hoje?", "Qual é o cupom da TON hoje? O cupom atualizado é: AMANDASANTOSVC". **Esse é o padrão mais "GEO" que eles têm** |
| "Atualizado em" visível | Só em 4 páginas (Frenet, Olist Tiny, SuperFrete, Ton) |
| Validade do cupom | Quase nunca. 1 menção ("válido até 30/06", Remessa Online) |
| Vídeo | YouTube embutido em 4 páginas (Ton, Remessa, Olist Tiny, SuperFrete), com lazy-load por iframe placeholder |
| Tabelas / `<details>` | Nenhuma |
| Schema | Idêntico em todas: só o grafo padrão do Yoast (`WebPage`, `BreadcrumbList`, `ImageObject`, `WebSite`, `Organization`). **Nenhum `FAQPage`, `Offer`, `Article`, `Review`, `Person`, `VideoObject`** |
| Datas | `datePublished`/`dateModified` no schema e `article:modified_time` no OG em todas |
| Links de afiliado | Só `noopener`/`noreferrer`; **nenhum `sponsored` ou `nofollow` em nenhuma das 25 páginas** |
| Imagens (25 páginas) | 202 `<img>`: 125 JPG, 73 PNG, 4 JPEG, **0 WebP/AVIF**. 199 com `srcset`, todas com `width`/`height`, 132 com lazyload por classe, 4 sem alt. Alt sempre recheado de palavra-chave |
| Banner do cupom | Cada página tem uma arte 1170 px com o código escrito na imagem (vira `og:image` e capa na listagem) |

### 1.4 CMS, tema e plugins visíveis

- **WordPress 7.0.9** (meta generator exposta)
- **Tema Avada** (Fusion Builder 3.15.3; CSS e JS combinados em `uploads/fusion-styles` e `fusion-scripts`), Font Awesome carregado inteiro
- **Yoast SEO Premium 27.6** (sitemap e schema)
- **WP Super Cache** (comentário "Cached page generated by WP-Super-Cache")
- Contact Form 7, PixelYourSite (pixels), TikTok for Business, Google Tag (GT-T9LQCH), **Google AdSense** (ca-pub-3626260462259827), **RD Station** (loader em cloudfront)
- Servidor Apache em hospedagem compartilhada (IP 108.179.253.234), **sem CDN**, imagens **sem `Cache-Control`**

---

## 2. Arquitetura

### 2.1 Listagem `/fornecedor/`

- Title "Arquivo Fornecedores - Escola de Lojista" (padrão do Yoast, nunca editado), **sem meta description**, H1 "Guia de Indicações".
- Schema `CollectionPage` + `BreadcrumbList`.
- **Página única com 24 cards**, sem paginação. Filtro por categoria via JS do Avada (Todos, Atendimento, Cursos, ERP, Fantasias, Ferramentas para Marketplace, Importadora China, Moda Adulto, Moda Infantil, Pagamentos, Pijamas, Plataforma de E-commerce, Plataforma de Envio).
- Cada card linka 3 vezes para a página, mais a imagem ("Galeria") e a categoria: 155 links internos.
- Está no menu como "GUIA DE INDICAÇÕES".

### 2.2 Hub `/cupons/` (página, não arquivo)

- Title "Cupons de Descontos - Ferramentas e Soluções para e-commerce", com meta description. **Sem H1**; usa H2 por categoria (Plataformas de Frete e Envios › Cupom de Desconto SuperFrete…).
- **26 links externos diretos para os parceiros e só 13 internos.** O hub manda autoridade e cliques para fora em vez de para as próprias páginas de cupom.
- Está no menu como "CUPONS". Assim o site tem **dois hubs concorrentes** (`/cupons/` e `/fornecedor/`).

### 2.3 Categorias `/fornecedor_categoria/{cat}/`

- 12 categorias no sitemap, **sem meta description e sem H1**.
- A página de categoria mostra o **conteúdo completo do item mais recente** (ex.: `/plataforma-de-envio/` repete os H2 da SuperFrete): conteúdo duplicado indexável.

### 2.4 Sitemap e frescor

Índice Yoast (`/wp-sitemap.xml` → `post`, `page`, `avada_portfolio`, `category`, `post_tag`, `portfolio_*`…). 93 posts, 12 páginas, 25 fornecedores.

`lastmod` das 25 páginas de fornecedor:

| Período | Páginas |
|---|---|
| 01/12/2026 | Olist Tiny, SuperFrete, Ton (+ listagem) |
| 18 a 23/11/2026 (semana da Black Friday) | Frenet, JoomPro, JoomPulse, Bling, Remessa Online PF/PJ, WBuy, Envios da Olist, Vendizap, Melhor Envio |
| jan. a jun./2026 | Loggi (jun.), PagBank (fev.), JivoChat, Remessa Conta Global, Yampi, Nuvemshop (jan.) |
| 2024–2025 | os 6 fornecedores de atacado e o curso |

**12 das 18 páginas de cupom foram mexidas nos últimos 21 dias.** Eles atualizam em lote, em datas de campanha (Black Friday, virada de mês), e trocam o mês no title. As que ficaram para trás têm title velho ("Janeiro 2026", "2025"). Exemplo: **a Nuvemshop, parada desde janeiro, já não aparece no top 10 de "cupom nuvemshop"** (item 4).

Publicação: 1 a 3 páginas novas por mês em 2025–2026 (Frenet 18/11, SuperFrete 22/11).

### 2.5 robots.txt

```
User-agent: *
Disallow: /wp-admin/
Allow: /wp-admin/admin-ajax.php
Sitemap: https://escoladelojista.com.br/wp-sitemap.xml
```

É o padrão. Não bloqueia nenhum robô de IA (GPTBot, Google-Extended, PerplexityBot etc.), então o conteúdo deles está livre para treino e para busca de IA.

---

## 3. Velocidade

**O PageSpeed Insights API não respondeu**: HTTP 429, cota diária esgotada para chamadas sem chave. LCP e CLS de laboratório e de campo (CrUX) **ficaram sem medição**. Medi por HTTP (perfil mobile, de São Paulo):

| Métrica | JoomPro | JoomPulse |
|---|---|---|
| HTML (gzip / bruto) | 52 KB / 177 KB | 41 KB / 142 KB |
| TTFB sem cache (query string nova) | 0,61–0,68 s | ~0,65 s |
| TTFB com cache (WP Super Cache) | 0,08–0,26 s | — |
| Requisições iniciais (antes dos anúncios expandirem) | 29 | 28 |
| JS | 608 KB (Fusion 214 KB, gtag 195 KB, AdSense 60 KB, PixelYourSite ~80 KB, jQuery 37 KB) | 609 KB |
| CSS | 228 KB (um arquivo só, render-blocking) | 228 KB |
| Fontes | 190 KB (Font Awesome solid + brands) | 190 KB |
| Imagens | 325 KB (JPG/PNG; maior 108 KB) | 215 KB |
| **Total transferido** | **≈ 1,4 MB** | **≈ 1,3 MB** |

Leitura:
- O peso é alto para uma página de texto: ~830 KB de CSS e JS, a maior parte de tema e rastreadores. O AdSense ainda carrega mais coisa depois (não entra na conta).
- Hero sem prioridade: o banner de 1170 px é PNG, não tem `fetchpriority` e o tema aplica lazyload por classe. É provável que o LCP seja essa imagem.
- CLS: todas as imagens têm `width`/`height`, mas o AdSense injeta blocos. **Não foi medido.**
- Sem CDN, sem cache de navegador para imagens. A primeira visita fica lenta (TTFB de 0,6 a 0,9 s quando o cache não está quente).

Para comparar: Geferson Alencar (tema próprio, WebP, `loading=eager` no hero) tem 147 KB de HTML e TTFB de 0,44 s. Onicanal é Wix: 590 KB só de HTML e quase nenhum texto renderizado no servidor (13 palavras sem JS).

---

## 4. Buscas

### 4.1 Top 10 que deu para ler (Bing BR / DuckDuckGo BR)

Posição orgânica (descontando anúncios). "—" = não está no top 10.

| # | Consulta | Escola de Lojista | Outros sites com página própria do parceiro | Marketfacil | Observação |
|---|---|---|---|---|---|
| 1 | cupom joompro | **#2 Bing / #2 DDG** | Onicanal `/parceiros/joompro` (#5 Bing, #5 DDG) | — | O resto é agregador de **Joom** (Coupert, Cupom Online, DealDrop, Picodi): resultado errado para a intenção |
| 2 | cupom de desconto joompro | **#2 DDG** | Onicanal #3 DDG | — | Bing devolveu SERP genérica de "cupom" |
| 3 | joompro cupom | #2 DDG; fora no Bing | Onicanal #3 DDG | — | Bing mostra só domínio da marca + Reclame Aqui |
| 4 | cupom de desconto joompulse | **#1 DDG** | Geferson Alencar (#2 e #4), Onicanal (#3), br-cupom, aurenconsultoria, joompulse.com/fast-track?promocode=… | — | Quem domina aqui são **criadores de conteúdo com código próprio** |
| 5 | joompulse cupom | — | — | — | Bing: só páginas da marca (joompulse.com, blog, Chrome Store) |
| 6 | cupom de desconto olist tiny | #3 DDG | Geferson Alencar #4, ocupom, **olist.com/lp/cupom-olist-erp** (página oficial de cupom da Olist) | — | — |
| 7 | jodda cupom | — | **Onicanal `/parceiros/jodda` #2 DDG** | — | Resto é domínio da marca |
| 8 | cupom avctoris | — | nenhum | — | Só páginas da Avctoris e Reclame Aqui. **Campo vazio** |
| 9 | cupom letzee | — | nenhum | — | Nenhuma busca trouxe página de cupom Letzee (WebSearch confunde com "Lez a Lez"). **Campo vazio** |
| 10 | cupom superfrete | #3 DDG | blog oficial SuperFrete, PegaDesconto, cupombr, host2b | — | — |
| 11 | cupom de desconto bling | **#4 Bing** | Cuponomia, Coupert, Cupom Online, brcupons | — | — |
| 12 | cupom melhor envio | #9 DDG | blog oficial Melhor Envio, HotDeals, Coupert | — | — |
| 13 | cupom nuvemshop | **—** | Cuponomia, HotDeals, Cupom Online | — | A página deles está com "Janeiro 2026" no título |

Conclusões das buscas:
1. **Em marca de ferramenta B2B (JoomPro, JoomPulse, Olist ERP, Jodda) quase não há concorrência real.** Os agregadores grandes não têm o código e ranqueiam com marca parecida (Joom, Joma, Pulse Sound). Uma página da Marketfacil com o código certo entra no top 5 com pouco esforço.
2. Em marca grande de consumo de seller (Bling, Nuvemshop, Melhor Envio), os agregadores grandes e os blogs oficiais estão na frente. A Escola fica de #3 a #9 ou cai quando a página envelhece.
3. **Avctoris e Letzee não têm nenhuma página de cupom indexada.** Quem publicar primeiro leva.
4. **Onicanal já usa exatamente o modelo que a Marketfacil quer** (`/parceiros/{marca}`) e aparece em JoomPro, JoomPulse e Jodda. Detalhes: title "Cupom de desconto JoomPro: 10% na primeira importação | Onicanal"; schema `WebPage` com `about` = `Organization` do parceiro, `author` = `Person` (Bruno Gontijo), `abstract`, `isAccessibleForFree`; mas é Wix, com quase todo o conteúdo vindo de JS.
5. **Geferson Alencar** é o mais avançado em dados estruturados: `Article` + `FAQPage` + `Offer` (com `validThrough`) + `Person` com `knowsAbout` + `VideoObject` + `speakable`; H1 correto; tabela comparativa; "Copiar cupom"; título com "Dez/2026". É o concorrente técnico a observar.

### 4.2 Respostas de IA

Não consegui ler o AI Overview do Google (busca exige JS). O que deu para ver:
- O WebSearch do Claude (índice dos EUA) respondeu "não encontrei cupom JoomPro/JoomPulse/Jodda/Letzee/Avctoris" e sugeriu Joom e Joma. **As IAs que não usam o índice do Google ainda não "conhecem" esses cupons.** Quem publicar conteúdo claro e rastreável tende a virar a fonte.
- Pelo formato, as frases que a IA do Google mais provavelmente extrai da Escola são as de resposta direta: "O cupom de desconto Ton válido para Dezembro de 2026 é 'AMANDASANTOSVC'…", "Melhor cupom SuperFrete hoje: 'ESCOL' – Ganhe R$5…".

### 4.3 Checagem manual sugerida (5 minutos, no Google)

Pesquisar no Google BR, em aba anônima: `cupom joompro`, `cupom joompulse`, `cupom olist erp`, `cupom jodda`, `qual o cupom da joompro`. Anotar quem aparece no AI Overview e no top 10. Isso fecha a lacuna desta análise.

---

## 5. Conclusões

### 5.1 Por que a IA e o Google citam a Escola de Lojista (GEO)

| Fator | Evidência |
|---|---|
| **Uma URL por parceiro com o termo exato** | Title, slug, meta, alt e legenda com "cupom de desconto {marca}". A IA monta a resposta a partir da página que responde exatamente à pergunta |
| **O código aparece como fato curto e repetido** | "Cupom JoomPro: ESCOLA10", repetido ~10 vezes; fácil de extrair |
| **Perguntas como subtítulo + resposta na primeira frase** | "A JoomPro é confiável?", "Qual é o cupom da TON hoje? O cupom atualizado é: …". É o formato que os sistemas de resposta procuram |
| **Frescor explícito** | Mês e ano no title, "Atualizado em: Dezembro 2026", `dateModified` no schema, atualização em lote antes da Black Friday |
| **Pouca concorrência com dado real** | Os agregadores não têm os códigos de parceiro; a Escola é uma das poucas fontes com o código certo |
| **Conteúdo informacional junto** | "O que é", "como funciona", "vale a pena", "pedido mínimo". A mesma página serve para perguntas de cupom e de produto |
| **Antiguidade e volume** | Páginas desde 2023, 93 posts, marca pessoal (Amanda Garcia) com Instagram |
| **Robôs de IA liberados** | robots.txt aberto |

### 5.2 O que eles fazem mal

1. **Sem H1** em 13 de 18 páginas de cupom; múltiplos H1 em outras.
2. **Conteúdo duplicado** dentro da página (JoomPro inteira duas vezes) e nas categorias (a categoria repete o post mais recente).
3. **Zero schema útil**: sem `FAQPage`, `Offer`, `Article`, `Person`, `VideoObject`. Só o grafo padrão do Yoast.
4. **Links de afiliado sem `rel="sponsored"`**, contra a diretriz do Google para links pagos ou de afiliado.
5. **Cupom sem validade, sem "conferido em", sem botão de copiar.** O usuário não sabe se o código funciona.
6. **Páginas velhas com mês velho no título** (Nuvemshop "Janeiro 2026", Remessa "2025") e erros de digitação ("Nobembro", "Oline", alt "ESCOLA10z").
7. **E-E-A-T fraco**: autora escondida (`rich-snippet-hidden`), data em formato ISO cru, página de autor com canonical para a home, nenhum sinal de "testei e funcionou". Não declaram que é link de afiliado.
8. **Pesado**: ≈1,4 MB e 29+ requisições, 830 KB de CSS e JS (Avada, Font Awesome inteiro, AdSense, pixels), nenhuma imagem em WebP ou AVIF, sem CDN, TTFB de 0,6 a 0,9 s sem cache.
9. **Arquitetura confusa**: dois hubs (`/cupons/` página e `/fornecedor/` arquivo); o hub `/cupons/` manda 26 links direto para o parceiro e só 13 internos; listagem sem meta description e com title "Arquivo Fornecedores"; categorias sem texto.
10. **Mistura de intenção**: cupom de software no mesmo tipo de post que fornecedor de pijama infantil, com URL `/fornecedor/` que não diz "cupom".

### 5.3 Onde a Marketfacil pode ganhar

| Frente | Ação |
|---|---|
| **Conteúdo útil** | Experiência real de uso (o Lucas usa JoomPulse e JoomPro, e o app da Marketfacil é do mesmo ecossistema), prints próprios, "para quem vale / para quem não vale", preço atual. A Escola é genérica e não diz o que testou |
| **Frescor** | Data de "Conferido em DD/MM/AAAA" visível e verdadeira, checagem mensal, histórico de códigos. Melhor que o "Atualizado em: Dezembro 2026" da Escola, que não tem dia |
| **Dados estruturados** | `Offer` com `validFrom`/`validThrough`, `FAQPage`, `Person` com `sameAs` (Instagram, YouTube), `about` = `Organization` do parceiro com `sameAs`. Ninguém além do Geff faz isso |
| **Autoria e E-E-A-T** | Bloco "Quem indica": Lucas, cofundador, vende no Mercado Livre e na Shopee, link para o canal. Mais a transparência "A Marketfacil recebe comissão; isso não muda o preço para você" |
| **Velocidade** | Template sem page builder, HTML < 40 KB, CSS crítico inline, uma imagem WebP/AVIF priorizada, nenhuma fonte de ícone, pixels adiados. Meta: < 300 KB, LCP < 2 s no 4G. O servidor da Marketfacil já é LiteSpeed (cache de página nativo) |
| **Links internos** | Cupom ↔ calculadoras ML/Shopee ↔ cursos ↔ posts. Hub `/cupons/` com links internos (não externos) e cupons da mesma categoria no fim de cada página |
| **Respostas diretas** | Primeiro parágrafo de 40 a 60 palavras que responde "Qual o cupom X hoje?" com código, benefício, quem pode usar e data. Tabela-resumo logo abaixo |
| **Campos vazios** | Letzee, Avctoris e Jodda não têm página de cupom no topo: publicar primeiro. JoomPro e JoomPulse: brigar pelo top 3 com página melhor |

---

## 6. Recomendação para a Marketfacil

### 6.1 URL: `/cupons/{parceiro}/`

Exemplos: `/cupons/joompro/`, `/cupons/joompulse/`, `/cupons/olist-erp/`, `/cupons/letzee/`, `/cupons/jodda/`, `/cupons/avctoris/`. Hub em `/cupons/`.

Por quê:
- **A intenção de busca é "cupom".** Todas as consultas-alvo têm "cupom" ou "cupom de desconto". A URL aparece no snippet e no caminho do resultado e é um sinal (pequeno, mas grátis) de relevância para buscador e para LLM. `/parceiros/` descreve a relação comercial da Marketfacil, não o que a pessoa procura.
- **Slug curto, só com a marca.** O termo longo ("cupom de desconto JoomPro") vai no title e no H1; a URL não precisa repetir. **Nunca colocar ano ou mês na URL**: a página tem que durar anos e acumular links.
- **`/cupons/` está livre** no site da Marketfacil (404 hoje), assim como `/parceiros/`.
- Parceiros sem cupom (oferta "30 dias grátis" da Olist, por exemplo) cabem em `/cupons/` como "oferta", igual a Escola faz. Serviços sem desconto (contador, advogado) **não** devem ganhar página de cupom. Se um dia precisarem de página, vale criar `/parceiros/` à parte.
- Contraponto honesto: o Onicanal ranqueia com `/parceiros/`, então a URL não decide sozinha. O que decide é o conteúdo. A escolha por `/cupons/` é um ganho pequeno, sem custo.

Implementação no WordPress (sem mexer agora): tipo de post `cupom` com `rewrite => ['slug' => 'cupons']` e `has_archive => true`; campos via ACF ou meta; schema em JSON-LD pelo template (Rank Math pode ficar com title, meta e sitemap). Categorias do parceiro como taxonomia `cupom_categoria`, **sem gerar páginas de arquivo indexáveis** até ter texto próprio (ou `noindex`).

### 6.2 Template da página (blocos na ordem)

> Os exemplos usam a JoomPro com o código `MARKETFACIL10`, que é **só ilustrativo**: hoje o `/links` da Marketfacil mostra a JoomPro sem código ("Importação facilitada", por link). Os códigos reais são JoomPulse `MARKETFACIL40`, Letzee `MARKETFACIL` e Jodda.ia `MARKETFACIL30`.

1. **Breadcrumb visível**: Início › Cupons › JoomPro.
2. **H1** (único): "Cupom JoomPro: 10% de desconto na primeira importação".
3. **Caixa do cupom (acima da dobra, sem imagem pesada)**:
   - código grande em texto (`MARKETFACIL10`), botão **Copiar** e botão **Ir para a JoomPro** (`rel="sponsored noopener"`, abre em nova aba);
   - benefício em uma linha, quem pode usar (novo cliente/recompra) e limite;
   - selo "✓ Conferido em 09/12/2026 por Lucas" e validade ("válido até 31/12/2026" ou "sem data de fim informada pela JoomPro");
   - se houver link sem código, explicar "o desconto entra pelo link".
4. **Resposta direta** (40 a 60 palavras, parágrafo comum): "O cupom JoomPro de dezembro de 2026 é MARKETFACIL10. Ele dá 10% de desconto na primeira compra de importação, para empresas com CNPJ, e é aplicado no checkout. Conferimos o código em 09/12/2026."
5. **Tabela-resumo**: Código · Desconto · Quem pode usar · Pedido mínimo/limite · Onde aplicar · Válido até · Última verificação.
6. **Como usar o cupom**: passo a passo numerado (`<ol>`), com 2 ou 3 prints próprios em WebP.
7. **Regras e restrições**: o que o cupom não cobre, se acumula com outras promoções, se vale para renovação.
8. **Por que a Marketfacil indica**: experiência real em 3 a 5 parágrafos ("usamos para…", "o que achamos"), prós e contras e **para quem não vale a pena**.
9. **O que é o {parceiro} e quanto custa**: resumo curto, planos e preços com data, link para o site oficial.
10. **Vídeo** (se houver no canal Marketfacil), com facade leve (thumbnail + clique para carregar).
11. **Perguntas frequentes**: 5 a 8 perguntas reais ("O cupom vale para quem já é cliente?", "Posso usar duas vezes?", "A {marca} é confiável?"), resposta na primeira frase. Usar `<details>` ou H3.
12. **Histórico do cupom**: tabela com código, período e status (ativo/expirado). Prova frescor e captura buscas por códigos antigos.
13. **Outros cupons da mesma categoria** (3 a 4 cards internos) + links para as calculadoras ML/Shopee e para o curso relacionado.
14. **Autoria e transparência**: foto, nome e função do Lucas, link para Instagram/YouTube; "Publicado em … · Atualizado em …"; aviso de afiliação.

Hub `/cupons/`: H1 "Cupons de desconto para quem vende no Mercado Livre e na Shopee", introdução curta, cards por categoria (Sistemas, Análise de mercado, Importação, Precificação/promo, Serviços) **com link interno para cada página**, mais a data de verificação de cada cupom e uma tabela "todos os cupons ativos" (marca · código · benefício · conferido em). Sem paginação enquanto houver menos de 50 itens.

Metas técnicas do template: HTML < 40 KB gzip, total < 300 KB, sem jQuery, sem fontes de ícone (SVG inline), CSS crítico inline, imagem principal com `fetchpriority="high"` e o resto `loading="lazy"`, pixels e analytics depois da interação ou com `defer`, cache LiteSpeed + CDN para imagens, `Cache-Control` longo nos estáticos.

### 6.3 Schema (JSON-LD no template)

```json
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://marketfacil.com.br/cupons/joompro/#webpage",
      "url": "https://marketfacil.com.br/cupons/joompro/",
      "name": "Cupom JoomPro: 10% de desconto na primeira importação",
      "description": "…",
      "inLanguage": "pt-BR",
      "datePublished": "2026-12-15",
      "dateModified": "2026-12-15",
      "author": { "@id": "https://marketfacil.com.br/#lucas" },
      "publisher": { "@id": "https://marketfacil.com.br/#organization" },
      "about": { "@id": "https://marketfacil.com.br/cupons/joompro/#parceiro" },
      "mainEntity": { "@id": "https://marketfacil.com.br/cupons/joompro/#oferta" },
      "breadcrumb": { "@id": "https://marketfacil.com.br/cupons/joompro/#breadcrumb" }
    },
    {
      "@type": "Organization",
      "@id": "https://marketfacil.com.br/cupons/joompro/#parceiro",
      "name": "JoomPro",
      "url": "https://joom.pro/pt-br",
      "sameAs": ["https://www.instagram.com/…", "https://www.reclameaqui.com.br/empresa/joompro-brazil-ltda/"]
    },
    {
      "@type": "Offer",
      "@id": "https://marketfacil.com.br/cupons/joompro/#oferta",
      "name": "Cupom JoomPro MARKETFACIL10",
      "description": "10% de desconto na primeira compra. Código: MARKETFACIL10",
      "category": "cupom de desconto",
      "url": "https://marketfacil.com.br/cupons/joompro/",
      "offeredBy": { "@id": "https://marketfacil.com.br/cupons/joompro/#parceiro" },
      "eligibleCustomerType": "https://schema.org/Business",
      "validFrom": "2026-12-01",
      "validThrough": "2026-12-31",
      "availability": "https://schema.org/InStock"
    },
    {
      "@type": "FAQPage",
      "@id": "https://marketfacil.com.br/cupons/joompro/#faq",
      "mainEntity": [
        { "@type": "Question", "name": "Qual é o cupom JoomPro hoje?",
          "acceptedAnswer": { "@type": "Answer", "text": "…" } }
      ]
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://marketfacil.com.br/cupons/joompro/#breadcrumb",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Início", "item": "https://marketfacil.com.br/" },
        { "@type": "ListItem", "position": 2, "name": "Cupons", "item": "https://marketfacil.com.br/cupons/" },
        { "@type": "ListItem", "position": 3, "name": "JoomPro" }
      ]
    },
    {
      "@type": "Person",
      "@id": "https://marketfacil.com.br/#lucas",
      "name": "Lucas Sertori",
      "jobTitle": "Cofundador da Marketfacil",
      "worksFor": { "@id": "https://marketfacil.com.br/#organization" },
      "sameAs": ["https://www.instagram.com/market.facil/", "https://www.youtube.com/channel/UCvhbqao94JvHYARl1ioQkyw/"]
    }
  ]
}
```

Notas:
- O Google não tem rich result de cupom, e desde 2023 o rich result de FAQ só aparece para sites de governo e saúde. **O ganho aqui é legibilidade para máquinas (IA e entendimento da página), não estrela no resultado.** O FAQ do schema tem que ser idêntico ao FAQ visível.
- `Offer` sem `price` não gera erro em rich result (não é um tipo suportado), mas pode aparecer como aviso no validador do schema.org. Se o parceiro tiver preço público, dá para ligar `itemOffered` a um `SoftwareApplication`/`Service` com `offers.price`.
- `validThrough` precisa ser atualizado junto com a caixa visível. Se o cupom não tem fim, omita o campo (não invente data).
- Na página de autor, não repetir o erro da Escola: `/autor/lucas/` (ou `/sobre/`) indexável, com bio e os mesmos `sameAs`.
- Hub `/cupons/`: `CollectionPage` + `ItemList` apontando para cada página de cupom.
- Revisar se o Rank Math não injeta um segundo `WebPage`/`Article` em conflito; o grafo deve ser um só.

### 6.4 Campos de cada parceiro

| Grupo | Campos |
|---|---|
| Identidade | nome, slug, logo (SVG/WebP), categoria, site oficial, `sameAs` do parceiro (Instagram, LinkedIn, Reclame Aqui), descrição de 1 frase |
| Cupom | tipo (cupom / link / oferta), código, link de afiliado, benefício curto (para title e caixa), benefício detalhado, público elegível (novo cliente, recompra, CNPJ), limite de uso, valor mínimo, acumula com promoção? (s/n), válido de, válido até (ou "sem fim informado"), status (ativo / expirado / em verificação), códigos sazonais extras (ex.: Black Friday) |
| Verificação | data da última verificação, verificado por, como foi verificado (checkout testado / confirmado com o parceiro), print da verificação (opcional, interno) |
| Conteúdo | resposta direta (até 60 palavras), passos de uso (repetidor), regras e restrições, por que indicamos (texto de experiência), prós, contras, para quem não vale, planos e preços + data, vídeo (URL YouTube), imagens (prints WebP com alt descritivo) |
| FAQ | repetidor pergunta/resposta (5 a 8) |
| Histórico | repetidor código · período · status |
| Navegação | parceiros relacionados (3 a 4), conteúdos relacionados (calculadora, curso, post) |
| SEO | title (padrão: "Cupom {Marca}: {benefício} ({mês}/{ano})"), meta description (com código + benefício + "conferido em"), datas de publicação e atualização |
| Interno (não público) | contato no parceiro, comissão, data de renovação do contrato, UTM |

### 6.5 O que atualizar e quando

| Frequência | O quê |
|---|---|
| **Mensal** (1º dia útil) | Testar cada código no checkout ou confirmar com o parceiro; atualizar "Conferido em", `validThrough` e status; trocar o mês no title **só depois de verificar**; atualizar `dateModified` só quando algo visível mudar |
| **Na hora** | Quando o parceiro mudar ou encerrar o código: atualizar a caixa, mover o código antigo para o histórico, marcar "expirado" e oferecer alternativa. **Nunca apagar a página nem dar 404** |
| **Sazonal** (antes da Black Friday, em 1º/11, e da virada do ano) | Negociar e publicar códigos de campanha. É exatamente quando a Escola atualiza em lote |
| **Trimestral** | Revisar preços e planos, FAQ (incluir dúvidas reais do WhatsApp, dos comentários e da comunidade), prints e o texto de experiência; checar posição nas buscas-alvo e quem a IA cita |
| **Ao lançar parceiro novo** | Publicar a página no mesmo dia do anúncio nas redes (Letzee, Jodda e Avctoris primeiro: campo vazio) e linkar a partir do hub, do `/links` e de posts relacionados |
| **Automático** | Sitemap com `lastmod` real (Rank Math), alerta interno quando `validThrough` vencer sem revisão |

### 6.6 Ordem sugerida de publicação

1. **JoomPulse** e **JoomPro**: maior volume, Escola na frente, mas batível (sem H1, sem schema, conteúdo duplicado). A Marketfacil tem experiência de uso real.
2. **Letzee**, **Jodda.ia** e **Avctoris**: ninguém ou só o Onicanal ranqueando; vitória rápida.
3. **Olist ERP**: concorre com a própria Olist e a Escola; posicionar como "oferta 30 dias + 3 meses 50%".
4. Hub `/cupons/` com todos e link no `/links` e no menu.

---

## Anexo: outros concorrentes vistos

| Site | URL-modelo | Pontos fortes | Pontos fracos |
|---|---|---|---|
| Onicanal (Bruno Gontijo) | `/parceiros/{marca}` | Title limpo, schema `WebPage` com `about` (Organization do parceiro), `author` (Person), `abstract`; breadcrumb "Cupons de desconto" | Wix: conteúdo dependente de JS (13 palavras no HTML sem JS), 590 KB só de HTML, sem H1/H2 no HTML servido |
| Geferson Alencar | `/AAAA/MM/DD/cupom-{marca}-desconto-2026/` | H1 correto, FAQ + `FAQPage`, `Offer` com `validThrough`, `Person` com `knowsAbout`, `VideoObject`, tabela comparativa, "Copiar cupom", WebP | Data e ano na URL (páginas novas a cada campanha dividem autoridade), muitos posts para o mesmo cupom (canibalização) |
| Agregadores (Coupert, Cupom Online, DealDrop, Picodi) | `/cupom/{loja}` | Autoridade de domínio | Não têm os códigos de parceiro B2B; ranqueiam com a marca errada (Joom, Joma) |
