# SEO e GEO, lote 3 (11/12/2026)

Tudo aqui está **só no repositório**. Nada foi aplicado no site: nenhum acesso ao wp-admin, nenhuma escrita na REST API, sem IndexNow e sem deploy. As leituras do site e das páginas oficiais foram GETs públicos (algumas páginas de preço carregam por JavaScript e foram abertas num Edge sem cabeça, com perfil temporário).

Este lote vem depois do lote 2 (já no ar, plugin 1.1.0) e usa o mesmo plugin `marketfacil-seo-geo`, agora na versão **1.2.0**.

## O que tem neste lote

8 guias novos em `/guias/`, no mesmo formato dos 4 do lote 2:

| Título no WordPress | Slug (filha de `Guias`) | H1 |
|---|---|---|
| Preço da JoomPulse | `joompulse-preco` | Quanto custa a JoomPulse? Planos, preço com cupom e se vale a pena |
| O que é a JoomPulse | `o-que-e-a-joompulse` | O que é a JoomPulse e como usar para vender no Mercado Livre e na Shopee |
| Produtos mais vendidos | `produtos-mais-vendidos-no-mercado-livre` | Quais são os produtos mais vendidos no Mercado Livre? |
| Vendas do concorrente | `como-ver-as-vendas-do-concorrente-no-mercado-livre` | Como ver as vendas do concorrente no Mercado Livre |
| O que é a JoomPro | `o-que-e-a-joompro` | O que é a JoomPro e como funciona a importação por ela |
| Fornecedor da China | `fornecedor-da-china-para-vender-no-mercado-livre` | Como achar fornecedor da China para vender no Mercado Livre |
| Preço do Olist Tiny | `olist-tiny-preco` | Quanto custa o Olist Tiny, o antigo Tiny ERP? |
| Curso de Mercado Livre Ads | `melhor-curso-de-mercado-livre-ads` | Qual o melhor curso de Mercado Livre Ads? |

E também:

- **Hub `/guias/` por assunto**: JoomPulse e pesquisa de mercado, JoomPro e importação, ERP (Olist Tiny e Bling) e Mercado Livre Ads, com os 12 guias. A description do hub foi atualizada.
- **Bloco "Compare antes"** (o mesmo do lote 2) com os guias novos:
  - `/cupons/joompulse/` e `/analises/joompulse-e-confiavel/` → preço da JoomPulse e o que é a JoomPulse;
  - `/cupons/joompro/` e `/analises/joompro-e-confiavel/` → o que é a JoomPro e fornecedor da China;
  - `/cupons/olist-tiny/` e `/analises/olist-e-confiavel/` → preço do Olist Tiny.
- **"Leia também" dos 4 guias do lote 2** com os guias novos do mesmo assunto.
- **`/llms.txt`** com os 8 guias na seção "Guias e comparativos".

Arquivos:

- `wordpress/mu-plugins/marketfacil-seo-geo/guias-lote3.php` (novo): os 8 guias, os grupos do hub e as fontes.
- `wordpress/mu-plugins/marketfacil-seo-geo/guias.php`: junta os guias, hub por assunto, aviso próprio na página do curso, "Compare antes" e "Leia também".
- `wordpress/mu-plugins/marketfacil-seo-geo.php`: versão 1.2.0.
- `wordpress/mu-plugins/marketfacil-seo-geo/llms.txt`.
- `wordpress/tests/seo-geo-lote3-local.php` (novo) e um ajuste no teste do lote 2 (ele contava exatamente 4 guias no hub).

### Formato de cada guia (igual ao lote 2)

- **Resposta rápida** de 40 a 60 palavras logo abaixo do H1.
- **H2 em forma de pergunta**, **tabela em HTML** com a linha de fonte e a data embaixo, seção **"Para quem é…"**, **perguntas frequentes** e **lista de fontes** com a data de cada leitura.
- **Autor**: Lucas Sertori, com a data de atualização visível.
- **Aviso de afiliado** no topo e no fim, e **caixa do cupom** apontando para a página do cupom no site (o botão do parceiro continua só lá).
- **Schema**: Article (com `citation`), WebPage, BreadcrumbList, FAQPage igual à FAQ visível, ItemList, Person e Organization. Sem Review nem nota.
- Sem a palavra "link" no texto, title e H1 sem ano, description com até 160 caracteres e nenhum marcador "a confirmar".

### Página do curso de Mercado Livre Ads

O Ads Fácil é da própria Marketfacil, e a página diz isso no aviso do topo, no texto e no aviso do fim (o aviso padrão "a Marketfacil é parceira de…" foi trocado por um próprio). A opção grátis e oficial do Mercado Livre (Mercado Ads Academy) aparece primeiro. A página não dá nota, não compara cursos de terceiros que não foram conferidos e diz para quem o Ads Fácil não serve.

### O que já existia e foi reforçado, e não duplicado

Antes de criar, os sitemaps do site (`page`, `post`, `cupom` e `analise`) foram conferidos em 11/12/2026:

- **JoomPulse**: a análise `/analises/joompulse-e-confiavel/` fala de confiança e Reclame Aqui; o guia de preço foca nos planos, nas contas com o cupom e no pagamento, e aponta para a análise. As duas páginas se ligam.
- **Olist Tiny**: os posts `/sistema/tiny-erp-e-bom-vale-a-pena/` (2022) e `/sistema/tiny-erp-e-bom/` (2023) falam se o sistema é bom. O post de 2022 cita o "plano Essencial", que não existe mais. Veja o passo 5 abaixo.
- **Fornecedores**: `/vendas/lista-de-fornecedores-gratuita/` e `/vendas/como-encontrar-fornecedores/` são sobre fornecedores em geral; o guia novo é sobre a China e aponta para os dois.
- **Ads Fácil**: `/cursos/ads-facil-e-bom/` fala só do nosso curso; o guia novo compara com a opção grátis do Mercado Livre e aponta para ela.

## Passo a passo para aplicar depois da aprovação

0. **Backup** WPvivid (arquivos + banco), como nos lotes anteriores.
1. **Subir o plugin 1.2.0.** No site ele roda como plugin comum. Montar o zip com a mesma estrutura do 1.1.0: `marketfacil-seo-geo/marketfacil-seo-geo.php` e a subpasta `marketfacil-seo-geo/` com `guias.php`, `guias-lote3.php` e `llms.txt`. Plugins > Adicionar novo > Enviar plugin > "Substituir o atual pelo enviado". Conferir que ficou ativo na versão 1.2.0.
2. **Criar as 8 páginas filhas** (Páginas > Adicionar nova), todas com página mãe `Guias` (ID 3091), conteúdo de uma linha e publicadas, com o título e o slug da tabela acima. O title, a description, o H1 e o schema vêm do plugin. O schema do Rank Math não precisa mudar: o plugin troca a saída inteira.
3. **Sitemap.** Conferir que as 8 páginas entraram em `/page-sitemap.xml`.
4. **Cache.** LiteSpeed > Caixa de ferramentas > "Limpar tudo - LSCache".
5. **Posts antigos do Tiny (opcional, recomendado).** No início de `/sistema/tiny-erp-e-bom-vale-a-pena/` um parágrafo: "Preços atualizados de cada plano, e quanto fica com o cupom: [Quanto custa o Olist Tiny](/guias/olist-tiny-preco/)". Fazer o mesmo em `/sistema/tiny-erp-e-bom/`. O resto do texto não muda.
6. **Conferir no ar**, por HTTP:
   - as 8 páginas com 200, 1 H1, a resposta rápida e 1 bloco JSON-LD com Article, WebPage, BreadcrumbList, FAQPage, ItemList, Person e Organization;
   - `/guias/` com os 12 guias em 4 grupos;
   - o "Compare antes" com os guias novos em `/cupons/joompulse/`, `/cupons/joompro/`, `/cupons/olist-tiny/` e nas análises da JoomPulse, da JoomPro e da Olist;
   - `curl -s https://marketfacil.com.br/llms.txt | grep -c guias/` → 13;
   - nenhuma das páginas com "a confirmar".
7. **Só então** enviar no IndexNow do Rank Math: `/guias/`, os 8 guias novos, os 3 cupons e as 3 análises acima, os 4 guias do lote 2 (ganharam "Leia também"), `/llms.txt` e os posts do passo 5, se editados.

**Desfazer:** reenviar o plugin 1.1.0 com "substituir", despublicar as 8 páginas e limpar o cache. Ou restaurar o backup do passo 0.

## Dados conferidos e de onde vêm

Lidos em 11/12/2026, menos onde indicado. Cada página mostra a fonte e a data.

| Dado | Fonte |
|---|---|
| JoomPulse: Diamond R$ 664/mês ou R$ 332/mês no anual (R$ 3.984/ano), 1 licença, marketplace à escolha (Mercado Livre ou Shopee), 600 solicitações/mês para MCP e JoomAI; Ultra R$ 2.164 ou R$ 1.082/mês (R$ 12.984/ano), 5 licenças, 3.000 solicitações; Enterprise a partir de R$ 4.108/mês (R$ 49.300/ano), 15 licenças, só anual | joompulse.com/planos-e-precos e /ultra-plan |
| JoomPulse: mensal só cartão; anual cartão ou Pix, em 12x no cartão, com as parcelas restantes devidas se cancelar antes; renovação automática; acesso até o fim do período pago; data de pagamento fixa | perguntas frequentes de joompulse.com/planos-e-precos |
| JoomPulse: recursos, extensão do Chrome, conector MCP (`https://joompulse.com/mcp-v2`), exemplos de pergunta, teste grátis sem cartão | joompulse.com, /chrome-extension, /mcp-connector |
| Categorias que mais faturaram em novembro de 2026 (faturamento, pedidos e valor médio por pedido estimados) | estimativas da JoomPulse, lidas em 11/12/2026; a página diz que não são números oficiais |
| Mais vendidos: ranking dos 20 por categoria final | developers.mercadolivre.com.br, "Mais vendidos no Mercado Livre" |
| JoomPro: passo a passo, 30% e 70%, Prazo-60, prazo estendido acima de R$ 1.155.000, Pix, transferência ou cartão, aéreo em até 30 dias, estoque no Brasil em até 15 dias, marítimo a partir de R$ 2.000 | joom.pro/pt-br |
| JoomPro: importação por encomenda, sem Radar para o comprador | joom.pro/pt-br/services/importacao-por-conta-ordem-encomenda |
| JoomPro: 18 milhões de produtos de 130 mil fornecedores na China (número da própria empresa, dito assim na página) | joom.pro/pt-br/services/fornecedores-para-mercado-livre-e-shopee |
| Olist Tiny: Avance R$ 66 ou R$ 55; Construa R$ 177 ou R$ 141,60; Impulsione R$ 390 ou R$ 273; Domine R$ 948 ou R$ 568,90; Protagonize sob consulta; anúncios, armazenamento, regime fiscal, usuários e pedidos ilimitados; OMS a partir do Construa; 30 dias grátis no Impulsione | olist.com/planos |
| Condição dos cupons (JoomPulse 40%; Olist mensais 6 meses com 50% OFF e anuais 38% no 1º ano, Avance sem desconto; JoomPro 10% na primeira compra) | páginas de cupom do site, conferidas em 10/12/2026 |
| Mercado Ads Academy: grátis, cursos e certificações oficiais | academy.mercadoads.com |
| Ads Fácil: R$ 997 ou 12x de R$ 103,11, 9 módulos e 46 aulas e materiais, 1 ano de acesso, 7 dias de garantia | lp.marketfacil.com.br/ads-facil |

As tabelas "com o cupom" são **contas da Marketfacil** (o percentual sobre o preço da página) e dizem isso na própria página, com o aviso para conferir o total na tela de pagamento.

### Afirmações retiradas por falta de fonte oficial

- Garantia de reembolso da JoomPulse: aparece só no código da página de pagamento, não num texto visível. Ficou de fora.
- Se o plano Ultra da JoomPulse inclui o Mercado Livre e a Shopee juntos: a página não deixa claro. Ficou de fora.
- Taxa de serviço da JoomPro: não é publicada. A página diz que a cotação soma produto, frete, impostos e serviço.
- Cursos pagos de Mercado Livre Ads de terceiros: não foram conferidos, então não estão na tabela. A página dá os critérios para avaliar qualquer curso.
- O que o perfil público do vendedor no Mercado Livre mostra além de reputação, medalha e tempo de venda.

### Para você decidir

- Os números de categoria são de novembro de 2026 (mês da Black Friday) e envelhecem. Vale trocar a tabela todo mês ou a cada trimestre, com a data nova.
- O tom "a Marketfacil indica a JoomPulse/JoomPro" segue o dos guias do lote 2.

## Testes

PHP 8.3 pelo php-wasm, com o plugin Marketfacil Cursos real (moldura `mfcs_*`), igual aos lotes anteriores:

```sh
npm i @php-wasm/node @php-wasm/universal   # numa pasta temporária, com wordpress/tests/run.mjs
node run.mjs <repo>/wordpress tests/seo-geo-lote3-local.php <worktree>/wordpress/plugins/marketfacil-cursos
```

- `seo-geo-lote3-local.php`: **390 verificações, todas ok**.
  - **Por guia:** formato completo (resposta de 40 a 60 palavras, H2 em pergunta, tabela com fonte e data, "para quem é", autor, data, avisos, cupom, sem "link", description, sem ano), ligações para cupons, análises, fontes oficiais e outros guias, e o JSON-LD completo.
  - **Números e contas:** os preços e as contas dos cupons.
  - **Página do curso:** o aviso de curso próprio e a opção grátis antes da paga.
  - **Hub:** 12 guias em 4 grupos.
  - **Ligações e llms.txt:** os "Compare antes" sobre o HTML real dos cupons e das análises, os "Leia também" do lote 2 e o `llms.txt`.
  - **"a confirmar":** o teste falha se aparecer em qualquer saída.
- `seo-geo-lote2-local.php`: **185 ok** (antes 177; agora confere os 4 guias do lote 2 pelo caminho e o hub com todos os guias).
- `seo-geo-local.php` (lote 1): **34 ok**.

O hub, o guia de preço da JoomPulse e o do curso foram abertos no Edge (sem cabeça) e conferidos no visual.
