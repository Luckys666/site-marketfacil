# Palavras-chave e URLs das páginas de parceiros

> Linear LUC-588 · pesquisa feita em 09/12/2026 · só HTTP (autocomplete, Google Trends, páginas de resultado). Nada foi alterado no site.
> Continuação de `analise-escola-de-lojista.md`.

## Decisão em uma frase

**Os 5 parceiros com cupom ficam em `/cupons/{marca}/`.** Só a Olist muda: `/cupons/olist/` → `/cupons/olist-tiny/`, a grafia que as pessoas buscam. A otimização desses cinco vai no title, no H1 e no texto. **Os 4 serviços sem cupom saem de `/cupons/` e vão para `/parceiros/{categoria}/`**, com a palavra que as pessoas buscam (contabilidade, advogado, certificado digital, registro de fotos). Eles continuam ligados ao hub `/cupons/` por um bloco "Serviços que indicamos" e ganham o hub `/parceiros/`.

---

## 1. Método e de onde vem a prioridade

| Fonte | Como | O que serve |
|---|---|---|
| Autocomplete do Google | `suggestqueries.google.com/complete/search?client=firefox&hl=pt-BR&gl=br` | Quais formas de busca existem e em que ordem o Google sugere |
| Autocomplete do Bing | `bing.com/qsonhs.aspx?mkt=pt-BR` (o `api.bing.com/osjson` devolveu 204 vazio) | Segunda opinião |
| Autocomplete do DuckDuckGo | `duckduckgo.com/ac/?kl=br-pt` | **Devolveu exatamente as mesmas listas do Bing**: o DDG usa o Bing. Não conta como fonte independente |
| **Google Trends** (12 meses, Brasil) | API `trends.google.com/trends/api/explore` + `widgetdata/multiline`, por HTTP | **Único dado de volume grátis que funcionou.** É interesse relativo (0 a 100) **dentro de cada grupo de até 5 termos**, não número de buscas. Para comparar grupos, usei um termo âncora repetido (JoomPulse) |
| Quem ranqueia | Página de resultados do DuckDuckGo BR (índice do Bing) | A página de resultados do Google não abre sem JS, então **não há top 10 do Google** aqui. O Bing direto devolve página genérica para tráfego automatizado |

Regra de prioridade usada: **Trends quando o termo tem volume suficiente para aparecer; nos outros casos, presença e posição no autocomplete do Google, depois no do Bing.** Termos de marca pequena (Letzee, Jodda, Saiber ID) quase não registram no Trends; para eles, a prioridade vem só das sugestões.

### 1.1 O dado que decide o formato: "cupom X" ganha de "cupom de desconto X"

| Grupo Trends (12 meses, BR) | Interesse médio | Semanas com busca |
|---|---|---|
| cupom bling | 22,2 | 24/53 |
| bling cupom | 26,0 | 26/53 |
| **cupom de desconto bling** | **1,4** | 4/53 |
| cupom nuvemshop | 12,7 | 15/53 |
| **cupom de desconto nuvemshop** | **0,0** | 0/53 |

Em marcas com volume medível, **"cupom {marca}" e "{marca} cupom" têm de 15 a 20 vezes o volume de "cupom de desconto {marca}"**. Com nossos parceiros, o volume de "cupom …" é pequeno demais para o Trends (JoomPulse: 1,6 a 1,9 em uma semana só, igual para todas as variações). O Google sugere as formas curtas primeiro: "cupom joompro", "cupom joompro primeira compra", "cupom olist tiny", "cupom jodda". **Por isso a palavra principal de cada página é "cupom {marca}", e "cupom de desconto {marca}" vira secundária.**

### 1.2 Volume relativo das marcas (Trends, mesmo grupo ou ligado pela âncora JoomPulse)

| Termo | Interesse | Leitura |
|---|---|---|
| olist tiny | 66,9 (≈ 2,4× JoomPulse) | Maior marca da lista |
| tiny erp | 44,0 | Grafia antiga ainda forte |
| erp olist / olist erp | 33,8 / 33,4 | — |
| joompro | 36,3 (≈ 2× JoomPulse) | — |
| joompulse | 17,0 | Âncora |
| joom pulse | 4,2 | Grafia separada: ¼ de "joompulse" |
| joom pro | 2,7 | Grafia separada: 1/13 de "joompro" |
| jodda | 0,8 | Quase nada no Trends |
| saiber id | 0,3 | Quase nada |
| letzee | 0,1 | Quase nada |

Categorias dos serviços (cada linha é um grupo próprio):

| Grupo | Resultado |
|---|---|
| Certificado digital | **certificado digital a1 = 75,7** · e-cnpj 4,8 · **para/no mercado livre 3,7 (29/53 semanas)** · "barato" 0,1 · "mais barato" 0,1 |
| Contabilidade | **contador mercado livre 6,3** · **contabilidade para mercado livre 4,2** · contador para mercado livre 0,5 · contabilidade para e-commerce 0,3 · contabilidade para marketplace 0,0 |
| Advocacia | **advogado mercado livre 26,1** (intenção misturada, ver item 3.3) · advogado direito digital 7,4 · advogado para mercado livre 2,1 · especialista em ML 0,1 · e-commerce 0,0 |
| Registro de fotos | registro de direito autoral 3,2 · avctoris 2,8 · "registro de fotos/imagem mercado livre" 0,0 no Trends, **mas sugeridos pelo Google e pelo Bing** |

---

## 2. Padrão de URL

### 2.1 Páginas com cupom: manter `/cupons/{marca}/`

| Opção | Veredito | Por quê |
|---|---|---|
| `/cupons/cupom-de-desconto-joompulse/` | Não | Repete "cupom" duas vezes e põe no slug a variação **mais fraca** (1.1). Fica com 5 palavras |
| `/cupom-de-desconto-joompulse/` (na raiz) | Não | Mesma variação fraca. Tirar a base do tipo de post no WordPress é gambiarra de rewrite e pode colidir com páginas da raiz. Perde a hierarquia Início › Cupons › Marca que o breadcrumb e o schema já usam |
| `/cupons/cupom-joompulse/` | Não | Ganho mínimo com repetição visível ("cupons/cupom") |
| **`/cupons/joompulse/`** | **Sim** | Já tem os dois tokens ("cupons" e a marca), é curto, legível no resultado e fácil de falar no Instagram. A URL é um sinal fraco: o Onicanal ranqueia com `/parceiros/joompro` (sem "cupom") e a Escola com slugs longos. Quem decide é o title, o H1 e o conteúdo, que vão para "cupom {marca}" |

**Única troca: `/cupons/olist/` → `/cupons/olist-tiny/` (301).** "Olist" sozinho também é marketplace, loja, Olist Store e Envios. As sugestões dizem "cupom olist **tiny**", "cupom de desconto tiny olist", e "olist tiny" é o termo de maior volume da lista inteira. O slug com "tiny" também casa com "tiny erp".

`/cupons/jodda-ia/` fica: "jodda ia" é a forma que Google e Bing sugerem, e o slug já contém "jodda".

### 2.2 Serviços sem cupom: sair de `/cupons/` para `/parceiros/{categoria}/`

Motivos:
1. **A intenção é a categoria, não o cupom.** Ninguém busca "cupom soraia zogbi" ou "avctoris cupom" (zero sugestões, zero no Trends). Buscam "contabilidade para mercado livre", "advogado conta suspensa mercado livre", "certificado digital para mercado livre", "registro de fotos mercado livre".
2. **Quem ranqueia nessas buscas são páginas de serviço com a categoria no slug.** Exemplos: `/contabilidade-para-mercado-livre/` (Pactual, Ativum), `/advogado-mercado-livre/` (Koyama, Cyberadvogado, Pontes Marinho), `/certificados/mercado-livre` (NacionalCert).
3. `/cupons/` num serviço sem cupom confunde quem clica e enfraquece o hub de cupons.

Padrão: **`/parceiros/{categoria-buscada}/`**, sem o nome do profissional no slug. O nome vai no title e no H1. Se a parceria trocar, a URL continua servindo.

Ligação com os hubs:
- **Hub novo `/parceiros/`**: "Profissionais e serviços que a Marketfacil indica para quem vende em marketplace", com os 4 serviços. Breadcrumb dos serviços: Início › Parceiros › {Categoria}.
- **Hub `/cupons/`** mantém um bloco "Serviços que indicamos (sem cupom)" com links para os 4. O `/links` aponta para as URLs novas.
- O bloco "Outros cupons e parceiros" no fim de cada página continua misturando os dois tipos.
- No WordPress: um segundo tipo de post `parceiro` (rewrite `parceiros`, `has_archive`) com o mesmo template, ou o mesmo tipo com permalink por taxonomia. Quem aplica escolhe; o que importa é a URL final.

### 2.3 Cuidado com canibalização: posts antigos da Marketfacil nos mesmos termos

| Post existente (2024) | Concorre com | Recomendação |
|---|---|---|
| `/contabilidade/contabilidade-para-marketplace/` (já aparece em 7º para "contador para vendedor de marketplace" no DDG; cita a Soraia) | Soraia | O post fica com o termo guia "contabilidade para marketplace" e linka para `/parceiros/contabilidade-para-mercado-livre/` com âncora "contabilidade para Mercado Livre". A página da Soraia não usa "marketplace" no H1 |
| `/contabilidade/certificado-digital-a1-barato-para-emissao-de-nf-e/` (não cita a Saiber) | Saiber ID | O post fica com "certificado digital A1 barato" e ganha um link e a oferta da Saiber. A página do parceiro mira "certificado digital para Mercado Livre". Se o post não tiver tráfego no Search Console, avaliar 301 dele para a página do parceiro |
| `/juridico/como-registrar-direitos-autorais-online-fotos-ebooks-musicas-e-mais/` (cita a Avctoris) | Avctoris | O post fica com "como registrar direitos autorais online"; a página do parceiro mira "registro de fotos Mercado Livre". Links nos dois sentidos, mais o post do BPP (`/juridico/o-que-e-o-bpp-do-mercado-livre/`) |
| `/juridico/direito-como-aliado-do-seu-e-commerce/` | Dr. Carlos | Linkar para a página do advogado |
| `/sistema/tiny-erp-e-bom/` **e** `/sistema/tiny-erp-e-bom-vale-a-pena/` (dois posts quase iguais) | Olist Tiny | Fora do escopo, mas é canibalização interna: vale fundir os dois com 301. Os dois devem linkar para `/cupons/olist-tiny/` |

Conferir no Search Console, antes de mexer, quais desses posts já recebem impressões para os termos da tabela abaixo.

---

## 3. Página por página

Formato dos titles: termo principal no começo, mês só nas páginas com código (o mês muda todo mês na conferência), e " | Marketfacil" no fim, como hoje. **Nenhum title promete % de desconto que a página não confirma.** A JoomPulse e a Jodda.ia dizem "desconto definido pelo parceiro", então o title não deve dizer "40% OFF" só porque o código termina em 40.

### 3.1 JoomPulse

- **Sugestões:** Google: "joompulse cupom", "joom pulse cupom de desconto", "cupom joom pulse", "cupom desconto joompulse", "joompulse desconto", "joompulse gratis", "joompulse teste gratis", "joompulse planos", "joompulse preço", "joompulse é confiavel", "joompulse reclame aqui", "joompulse vale a pena", "joompulse extensão". Bing: só "cupom de desconto joom pulse".
- **Quem ranqueia** ("cupom joompulse", DDG): Geferson Alencar (2 posts + vídeo), Escola de Lojista, Onicanal `/parceiros/joompulse`, `joompulse.com/fast-track?promocode=…`, aurenconsultoria.
- **Principal:** cupom joompulse
- **Secundárias:** cupom de desconto joompulse · joom pulse cupom · joompulse desconto · joompulse teste grátis · joompulse planos
- **Slug:** `/cupons/joompulse/` (mantém)
- **Title:** Cupom JoomPulse dezembro 2026: MARKETFACIL40 | Marketfacil
- **Meta description:** Cupom JoomPulse: MARKETFACIL40. Veja como aplicar o código na assinatura, o teste grátis sem cartão e quando conferimos o cupom pela última vez.
- **H1:** Cupom JoomPulse: MARKETFACIL40
- **FAQ novas:**
  1. A JoomPulse é confiável? *(joompulse é confiável, joompulse reclame aqui)*
  2. A JoomPulse vale a pena para quem está começando? *(joompulse vale a pena, joompulse é bom)*
  3. Quais são os planos e preços da JoomPulse? *(joompulse planos, joompulse preço)*

### 3.2 JoomPro

- **Sugestões:** Google: "cupom joompro", "**cupom joompro primeira compra**", "cupom desconto joompro", "joompro cupom", "cupom joom pro", "joompro preço", "joompro vale a pena", "vale a pena importar pela joompro", "joompro como funciona", e muitas de confiança: "joompro brasil é confiável", "joom pro é confiável", "joom pro é seguro", "joompro reclame aqui". Bing: "cupom joompro".
- **Quem ranqueia** ("cupom joompro", DDG): Coupert (Joom, marca errada), Escola de Lojista, joom.pro, Onicanal `/parceiros/joompro`, agregadores de Joom.
- **Principal:** cupom joompro
- **Secundárias:** cupom joompro primeira compra · cupom de desconto joompro · joompro é confiável · joompro vale a pena · joom pro
- **Slug:** `/cupons/joompro/` (mantém)
- **Title:** Cupom JoomPro dezembro 2026: tem código para a primeira compra? | Marketfacil
- **Meta description:** Cupom JoomPro: hoje a indicação da Marketfacil vale pelo link de parceria, sem código. Veja como pedir a cotação, se a JoomPro é confiável e se vale a pena importar.
- **H1:** Cupom JoomPro: tem código para a primeira compra?
- **FAQ novas:**
  1. A JoomPro é confiável? *(9 variações de "é confiável/é seguro/reclame aqui" nas sugestões)*
  2. Vale a pena importar pela JoomPro? *(joompro vale a pena, vale a pena importar pela joompro)*
  3. Tem cupom JoomPro para a primeira compra? *(cupom joompro primeira compra)*. Responder com honestidade: hoje não há código pela Marketfacil, e outros sites divulgam códigos próprios.

### 3.3 Letzee

- **Sugestões:** Google: só "letzee", "app letzee", "letzee preço", "letzee ai", "letzee mercado livre", "letzee shopee". Bing: "letzee login", "letzee extensão". **Nenhuma sugestão com "cupom"** (marca pequena; Trends 0,1).
- **Quem ranqueia** ("cupom letzee", DDG): letzee.ai, Revista Fórum (teste grátis), **Onicanal `/parceiros/letzee`**, links de cadastro com cupom de outros (`?cupom=OFILHODOREI`, `VIP50`).
- **Principal:** cupom letzee
- **Secundárias:** letzee preço · letzee teste grátis · letzee mercado livre · letzee shopee · app letzee
- **Slug:** `/cupons/letzee/` (mantém)
- **Title:** Cupom Letzee dezembro 2026: MARKETFACIL + 15 dias grátis | Marketfacil
- **Meta description:** Cupom Letzee: MARKETFACIL. Teste grátis de 15 dias sem cartão, preço dos planos e como a Letzee mostra a margem de cada venda no Mercado Livre e na Shopee.
- **H1:** Cupom Letzee: MARKETFACIL
- **FAQ novas:**
  1. Quanto custa a Letzee? *(letzee preço)*
  2. A Letzee funciona no Mercado Livre e na Shopee? *(letzee mercado livre, letzee shopee)*
  3. A Letzee tem aplicativo ou extensão para o Chrome? *(app letzee, letzee extensão)*

### 3.4 Jodda.ia

- **Sugestões:** Google: "**cupom jodda**" (vem tanto de "jodda cupom" quanto de "cupom jodda"), "jodda ia login", "jodda.ia dashboard de vendas", "jodda planos", "jodda extensao", "joddaia com br". Bing: "jodda ia", "jodda.ia dashboard de vendas". "cupom jodda ia" não gera sugestão.
- **Quem ranqueia** ("cupom jodda", DDG): **Onicanal `/parceiros/jodda` (1º orgânico)**, joddaia.com.br, Revista Fórum (cupom de 2025, desatualizado).
- **Principal:** cupom jodda
- **Secundárias:** cupom jodda.ia · cupom de desconto jodda ia · jodda planos · jodda.ia dashboard de vendas · jodda extensão
- **Slug:** `/cupons/jodda-ia/` (mantém)
- **Title:** Cupom Jodda.ia dezembro 2026: MARKETFACIL30 | Marketfacil
- **Meta description:** Cupom Jodda (Jodda.ia): MARKETFACIL30. Veja como aplicar o código, quanto custam os planos e como a Jodda.ia mostra o lucro de cada pedido no Mercado Livre e na Shopee.
- **H1:** Cupom Jodda.ia: MARKETFACIL30
- O primeiro parágrafo deve escrever "Jodda" e "Jodda.ia" uma vez cada, para cobrir as duas grafias sem forçar.
- **FAQ novas:**
  1. Quanto custam os planos da Jodda.ia? *(jodda planos)*
  2. A Jodda.ia tem extensão para o Chrome? *(jodda extensao)*
  3. O que mostra o dashboard de vendas da Jodda.ia? *(jodda.ia dashboard de vendas)*

### 3.5 Olist Tiny (ERP)

- **Sugestões:** Google: "cupom olist" → "**cupom olist tiny**", "cupom olist erp", "cupom olist 3 meses", "cupom olist mercado livre"; "cupom tiny erp", "cupom desconto tiny erp", "cupom de desconto tiny olist", "cupom de desconto tiny 2026"; "olist tiny planos", "olist tiny erp planos", "tiny erp preços", "olist erp preços", "tiny erp gratuito", "erp olist é bom". Bing: "cupom olist tiny", "cupom de desconto tiny erp", "olist erp planos e preços".
- **Quem ranqueia** ("cupom olist tiny", DDG): Escola de Lojista (1º), Geferson Alencar, **olist.com/lp/cupom-olist-erp (página oficial)**, Coupert, Patrick Cardoso (planos e valores), ocupom. Em "cupom tiny erp" dominam agregadores (Coupert, brbrcupom, cupom-br, cupomcerto).
- **Principal:** cupom olist tiny
- **Secundárias:** cupom tiny erp · cupom olist erp · cupom de desconto tiny · olist tiny planos e preços · tiny erp gratuito
- **Slug:** **`/cupons/olist-tiny/`** (301 de `/cupons/olist/`)
- **Title:** Cupom Olist Tiny dezembro 2026: 30 dias grátis + 50% OFF | Marketfacil
- **Meta description:** Cupom Olist Tiny (antigo Tiny ERP): Marketfacil. Pelo link, 30 dias grátis e 6 meses com 50% OFF nos planos mensais. Veja como aplicar, os planos e os preços.
- **H1:** Cupom Olist Tiny (Tiny ERP): 30 dias grátis + 6 meses com 50% OFF
- **FAQ novas:**
  1. Quanto custam os planos do Olist Tiny? *(olist tiny planos, tiny erp preços, olist erp preços)*
  2. O Tiny ERP tem plano grátis? *(tiny erp gratuito)*
  3. O Olist Tiny é bom para quem vende em marketplace? *(erp olist é bom)*. Linkar o post `/sistema/tiny-erp-e-bom-vale-a-pena/`.

### 3.6 Saiber ID (certificado digital)

- **Sugestões:** Google: "certificado digital mercado livre", "**certificado digital para vender no mercado livre**", "**precisa de certificado digital para vender no mercado livre**", "mei precisa de certificado digital para vender no mercado livre", "certificado digital mercado livre como colocar", "certificado digital mercado livre a1", "certificado digital e-cnpj a1 preço", "certificado digital a1 mais barato", "certificado digital barato cnpj". Marca: "saiber id é confiável", "saber id certificado digital é confiável", "saiber id reclame aqui" (o Google corrige para "saber id"). Bing: "certificado digital mercado livre soluti", "instalar certificado digital mercado livre".
- **Trends:** "certificado digital a1" (75,7) é o maior, mas é genérico e brigado por certificadoras grandes. "Certificado digital mercado livre" (3,7, presente em 29 de 53 semanas) casa com o público e com a oferta.
- **Quem ranqueia** ("certificado digital para mercado livre", DDG): Mercado Livre (nota de vendedores com preço promocional, ajuda, listagens), NacionalCert `/certificados/mercado-livre`, Central de Parceiros do ML (Soluti). Poucas páginas editoriais: há espaço.
- **Principal:** certificado digital para Mercado Livre
- **Secundárias:** certificado digital e-CNPJ A1 preço · certificado digital A1 mais barato · precisa de certificado digital para vender no Mercado Livre · saiber id é confiável · certificado digital para MEI
- **Slug:** **`/parceiros/certificado-digital-para-mercado-livre/`** (301 de `/cupons/saiber-id/`)
- **Title:** Certificado digital para Mercado Livre: e-CNPJ A1 por R$ 75 | Marketfacil
- **Meta description:** Certificado digital para vender no Mercado Livre: pelo link da Marketfacil, a Saiber ID mostrava e-CNPJ A1 de 12 meses por R$ 75 no PIX, com emissão online. Veja se você precisa e como instalar.
- **H1:** Certificado digital para vender no Mercado Livre: e-CNPJ A1 pela Saiber ID
- **FAQ novas:**
  1. Precisa de certificado digital para vender no Mercado Livre? E o MEI? *(precisa…, mei precisa…)*
  2. Como colocar o certificado digital no Mercado Livre? *(certificado digital mercado livre como colocar, instalar certificado digital mercado livre)*
  3. A Saiber ID é confiável? *(saiber id é confiável, reclame aqui)*

### 3.7 Soraia Zogbi Contabilidade

- **Sugestões:** Google: "contador para mercado livre", "contador mercado livre", "contador parceiro mercado livre", "contabilidade para mercado livre", "**contabilidade parceira mercado livre**", "contabilidade para ecommerce mercado livre", "contador para shopee", "contador para afiliado shopee", "contabilidade para marketplace", "contabilidade online para marketplace", "contador especialista e-commerce". Bing: "contabilidade para ecommerce e marketplace". Marca: só "soraia zogbi contabilidade". As formas longas ("contador para vendedor de marketplace", "contador para quem vende no mercado livre") **não geram sugestão**.
- **Trends:** "contador mercado livre" 6,3 (mistura com produto: "contador geiger mercado livre") · "contabilidade para mercado livre" 4,2 · "contador para mercado livre" 0,5 · "contabilidade para marketplace" 0,0.
- **Quem ranqueia** ("contabilidade para mercado livre", DDG): nota do Mercado Livre sobre contabilidades parceiras, Pactual, Artdata, Central de Parceiros do ML, Ativum, Contabilissimo, You Contabilidade. Todas páginas de serviço com a categoria no slug.
- **Principal:** contabilidade para Mercado Livre
- **Secundárias:** contador para Mercado Livre · contador para Shopee · contabilidade para e-commerce · contabilidade para marketplace (só como apoio; o post antigo cuida desse termo)
- **Slug:** **`/parceiros/contabilidade-para-mercado-livre/`** (301 de `/cupons/soraia-zogbi-contabilidade/`)
- **Title:** Contabilidade para Mercado Livre e Shopee: Soraia Zogbi | Marketfacil
- **Meta description:** Procura contabilidade para vender no Mercado Livre ou na Shopee? A Marketfacil indica a Soraia Zogbi, a contabilidade que a própria Marketfacil usa. Veja para quem serve e como pedir proposta.
- **H1:** Contabilidade para quem vende no Mercado Livre e na Shopee: Soraia Zogbi
- **FAQ novas:**
  1. O Mercado Livre tem contabilidade parceira? *(contabilidade parceira / contador parceiro mercado livre)*
  2. Preciso de contador para vender na Shopee? E como afiliado? *(contador para shopee, contador para afiliado shopee)*
  3. Contabilidade para e-commerce é diferente da contabilidade comum? *(contabilidade para ecommerce mercado livre, contador especialista e-commerce)*

### 3.8 Dr. Carlos César (CCS Advocacia Digital)

- **Sugestões:** Google: "advogado mercado livre", "advogado para mercado livre", "**advogado conta suspensa mercado livre**", "advogado especialista mercado livre", "advogado para processar mercado livre", "advogado contra mercado livre", "advogado shopee", "advogado especialista shopee", "advogado e commerce", "advogado direito digital". Bing: "advogado especialista em mercado livre", "conta suspensa mercado livre como resolver". Ruído: "vaga advogado mercado livre", "beca para advogado mercado livre" (produto), "advogado trabalhista mercado livre". Marca: "dr carlos césar" é dominado por médicos homônimos; "ccs advocacia digital" existe, mas com volume mínimo.
- **Trends:** "advogado mercado livre" 26,1, mas parte é vaga de emprego, produto e consumidor processando o ML. "advogado para mercado livre" 2,1.
- **Quem ranqueia** ("advogado para vendedor mercado livre", DDG): Koyama `/advogado-mercado-livre/`, Advogado do E-commerce, Mercado Advogados, Cyberadvogado, Advocacia Galvão, Pontes Marinho. Em "advogado conta suspensa mercado livre", 10 escritórios com página dedicada.
- **Principal:** advogado para vendedor do Mercado Livre
- **Secundárias:** advogado conta suspensa Mercado Livre · advogado especialista em Mercado Livre · advogado Shopee · advogado e-commerce · advogado direito digital
- **Slug:** **`/parceiros/advogado-mercado-livre/`** (301 de `/cupons/dr-carlos-cesar/`). Curto, igual ao padrão dos que ranqueiam; o "para vendedor" fica no title e no H1, filtrando a intenção de consumidor.
- **Title:** Advogado para vendedor do Mercado Livre: Dr. Carlos César | Marketfacil
- **Meta description:** Conta suspensa, notificação por marca ou foto, problema com o Mercado Livre ou a Shopee? A Marketfacil indica o Dr. Carlos César, da CCS Advocacia Digital, para vendedores de marketplace.
- **H1:** Advogado para vendedor do Mercado Livre e de marketplace: Dr. Carlos César
- **FAQ novas:**
  1. Minha conta do Mercado Livre foi suspensa: um advogado resolve? *(advogado conta suspensa mercado livre, conta suspensa mercado livre como resolver)*
  2. O vendedor pode processar o Mercado Livre ou a Shopee? *(advogado para processar mercado livre, advogado contra shopee)*
  3. O atendimento é online? Atende vendedor de qualquer estado? *(advogado direito digital, "perto de mim")*. Confirmar a resposta com o escritório antes de publicar.

### 3.9 Avctoris (registro de fotos)

- **Sugestões:** Google: "registro de imagem mercado livre", "registro de fotos mercado livre", "**como registrar fotos no mercado livre**", "como registrar fotos na shopee", "registro de imagem shopee", "registro de imagem avctoris", "como registrar direito autoral de fotos", "direito autoral de fotos". Marca: "avctoris mercado livre", "avctoris registro de fotos", "**avctoris ou biblioteca nacional**", "avctoris é válido", "avctoris é seguro", "avctoris é confiavel", "avctoris preço". Bing: "registro imagem mercado livre", "registrar foto mercado livre", "como proteger minhas fotos no mercado livre".
- **Trends:** "registro de direito autoral" 3,2 ≈ "avctoris" 2,8; as formas com "mercado livre" ficam abaixo do mínimo do Trends, mas aparecem nas sugestões dos dois buscadores, o que indica demanda constante.
- **Quem ranqueia** ("registro de fotos mercado livre", DDG): Mercado Livre Brand Protection (3 URLs), listagens de "foto registro" (álbum, produto, ruído), **Guia dos Marketplaces `/registrar-foto-mercado-livre`**, vídeo no YouTube, CertifQImage. Poucas páginas editoriais: há espaço.
- **Principal:** registro de fotos Mercado Livre
- **Secundárias:** registro de imagem Mercado Livre · como registrar fotos no Mercado Livre · avctoris · avctoris é confiável · registro de direito autoral de fotos
- **Slug:** **`/parceiros/registro-de-fotos-mercado-livre/`** (301 de `/cupons/avctoris/`)
- **Title:** Registro de fotos para o Mercado Livre: Avctoris por R$ 24,97 | Marketfacil
- **Meta description:** Como registrar as fotos e os vídeos dos seus anúncios do Mercado Livre e da Shopee: a Marketfacil indica a Avctoris, registro de direito autoral online a partir de R$ 24,97, pagamento único.
- **H1:** Registro de fotos e vídeos de anúncio do Mercado Livre: Avctoris
- **FAQ novas:**
  1. Como registrar fotos no Mercado Livre e na Shopee? *(como registrar fotos no mercado livre/shopee)*. Explicar a relação com o Brand Protection e linkar o post do BPP.
  2. Avctoris ou Biblioteca Nacional: qual usar? *(avctoris ou biblioteca nacional)*
  3. O registro da Avctoris é válido? *(avctoris é válido, é seguro, é confiável)*

---

## 4. Tabela final

| Parceiro | URL atual | URL nova | Palavra principal | Title | H1 |
|---|---|---|---|---|---|
| JoomPulse | `/cupons/joompulse/` | `/cupons/joompulse/` (mantém) | cupom joompulse | Cupom JoomPulse dezembro 2026: MARKETFACIL40 \| Marketfacil | Cupom JoomPulse: MARKETFACIL40 |
| JoomPro | `/cupons/joompro/` | `/cupons/joompro/` (mantém) | cupom joompro | Cupom JoomPro dezembro 2026: tem código para a primeira compra? \| Marketfacil | Cupom JoomPro: tem código para a primeira compra? |
| Letzee | `/cupons/letzee/` | `/cupons/letzee/` (mantém) | cupom letzee | Cupom Letzee dezembro 2026: MARKETFACIL + 15 dias grátis \| Marketfacil | Cupom Letzee: MARKETFACIL |
| Jodda.ia | `/cupons/jodda-ia/` | `/cupons/jodda-ia/` (mantém) | cupom jodda | Cupom Jodda.ia dezembro 2026: MARKETFACIL30 \| Marketfacil | Cupom Jodda.ia: MARKETFACIL30 |
| Olist Tiny | `/cupons/olist/` | **`/cupons/olist-tiny/`** | cupom olist tiny | Cupom Olist Tiny dezembro 2026: 30 dias grátis + 50% OFF \| Marketfacil | Cupom Olist Tiny (Tiny ERP): 30 dias grátis + 6 meses com 50% OFF |
| Saiber ID | `/cupons/saiber-id/` | **`/parceiros/certificado-digital-para-mercado-livre/`** | certificado digital para Mercado Livre | Certificado digital para Mercado Livre: e-CNPJ A1 por R$ 75 \| Marketfacil | Certificado digital para vender no Mercado Livre: e-CNPJ A1 pela Saiber ID |
| Soraia Zogbi | `/cupons/soraia-zogbi-contabilidade/` | **`/parceiros/contabilidade-para-mercado-livre/`** | contabilidade para Mercado Livre | Contabilidade para Mercado Livre e Shopee: Soraia Zogbi \| Marketfacil | Contabilidade para quem vende no Mercado Livre e na Shopee: Soraia Zogbi |
| Dr. Carlos César | `/cupons/dr-carlos-cesar/` | **`/parceiros/advogado-mercado-livre/`** | advogado para vendedor do Mercado Livre | Advogado para vendedor do Mercado Livre: Dr. Carlos César \| Marketfacil | Advogado para vendedor do Mercado Livre e de marketplace: Dr. Carlos César |
| Avctoris | `/cupons/avctoris/` | **`/parceiros/registro-de-fotos-mercado-livre/`** | registro de fotos Mercado Livre | Registro de fotos para o Mercado Livre: Avctoris por R$ 24,97 \| Marketfacil | Registro de fotos e vídeos de anúncio do Mercado Livre: Avctoris |
| Hub serviços | — | **`/parceiros/`** (novo) | parceiros Marketfacil / serviços para vendedor de marketplace | Parceiros: serviços para quem vende em marketplace \| Marketfacil | Serviços e profissionais que a Marketfacil indica |

### 4.1 Checklist para quem aplicar (301)

1. Criar as 5 URLs novas e os 301 (Rank Math › Redirecionamentos ou `wp_safe_redirect` no tema) de cada URL antiga para a nova, sem cadeia de redirecionamento.
2. Atualizar todos os links internos para a URL final: hub `/cupons/`, `/links`, blocos "Outros cupons e parceiros", posts antigos da seção 2.3. Não deixar link interno passando por 301.
3. Atualizar o JSON-LD: `@id`, `url`, `BreadcrumbList` (Início › Parceiros › {Categoria} nos serviços) e o hub `/parceiros/` com `CollectionPage` + `ItemList`.
4. Conferir o sitemap: `cupom-sitemap.xml` só com os 5 cupons; os serviços no sitemap do novo tipo; as URLs antigas fora.
5. Pedir a indexação das URLs novas no Search Console e acompanhar a cobertura dos 301 por 2 a 4 semanas.
6. Na revisão mensal, trocar o mês nos titles dos 5 cupons depois de conferir o código. Os 4 serviços ficam sem mês no title; o preço deles é conferido na página ("Conferido em").

### 4.2 Limitações

- Sem volume absoluto: o Trends dá interesse relativo, e as marcas pequenas (Letzee, Jodda, Saiber ID) ficam perto de zero. A ordem entre as secundárias dessas marcas vem só do autocomplete.
- Sem top 10 do Google: a posição atual veio do DuckDuckGo (índice do Bing). Vale conferir manualmente no Google 3 termos principais (cupom joompulse, contabilidade para mercado livre, advogado conta suspensa mercado livre) e olhar o Search Console das URLs atuais antes do 301.
- O autocomplete do DuckDuckGo é o do Bing, então não conta como terceira fonte.
