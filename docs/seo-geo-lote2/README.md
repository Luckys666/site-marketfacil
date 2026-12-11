# SEO e GEO, lote 2 (11/12/2026)

Tudo aqui está **só no repositório**. Nada foi aplicado no site: nenhum acesso ao wp-admin, nenhuma escrita na REST API, sem IndexNow e sem deploy. As leituras do site e das páginas oficiais foram GETs públicos.

Este lote vem depois do lote 1 (PR #3, já na `main`) e usa o mesmo mu-plugin `marketfacil-seo-geo`, agora na versão 1.1.0.

## O que tem neste lote

| Item | Arquivo | Como entra no ar |
|---|---|---|
| 1. Hub `/guias/` | `wordpress/mu-plugins/marketfacil-seo-geo/guias.php` | Mu-plugin + criar a página `guias` |
| 2. `/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/` | idem | Mu-plugin + criar a página filha |
| 3. `/guias/alternativas-ao-nubimetrics/` (JoomPulse vs Nubimetrics) | idem | Mu-plugin + criar a página filha |
| 4. `/guias/como-importar-da-china-para-vender-no-mercado-livre/` (com JoomPro ou Alibaba) | idem | Mu-plugin + criar a página filha |
| 5. `/guias/melhor-erp-para-mercado-livre/` (Olist Tiny ou Bling) | idem | Mu-plugin + criar a página filha |
| 6. Seção "JoomPro ou Alibaba: qual é mais seguro para importar?" em `/analises/joompro-e-confiavel/` | idem (`mfsg_secao_joompro_alibaba`) | Só o mu-plugin |
| 7. Bloco "Compare antes" em 4 cupons e 4 análises, apontando para os guias | idem (`mfsg_pontes`) | Só o mu-plugin |
| 8. `/llms.txt` com a seção "Guias e comparativos" | `wordpress/mu-plugins/marketfacil-seo-geo/llms.txt` | Só o mu-plugin |

### Formato de cada guia

- **Resposta rápida** de 40 a 60 palavras logo abaixo do H1 (o teste confere a contagem).
- **H2 em forma de pergunta**, **tabela de comparação em HTML** com fonte e data de cada preço, seção **"Para quem é cada opção?"** e **perguntas frequentes**.
- **Autor real**: "Por Lucas Sertori, cofundador da Marketfacil", com a página `/autor/lucas-sertori/`, e **data de atualização visível**.
- **Aviso de afiliado** no topo (`mf-disc`) e aviso de parceria no fim. A "melhor opção" sempre vem ligada a um perfil de vendedor, com o motivo.
- **Cupom** em caixa própria, apontando para a página do cupom no site (`/cupons/joompulse/`, `/cupons/joompro/`, `/cupons/olist-tiny/`, `/cupons/bling/`). Os guias não têm destino de parceria direto: o botão com `rel="sponsored"` continua só na página do cupom.
- **Nenhum marcador "a confirmar"**: o que não teve fonte oficial saiu do texto.
- **Lista de fontes** no fim, cada uma com a data da leitura. Fontes externas com `rel="nofollow noopener"`.
- **Schema**: Organization, WebSite, Person (Lucas, com `sameAs` dos perfis confirmados), Article (autor, datas e `citation` das fontes), ItemList, WebPage, BreadcrumbList (Início › Guias › página) e FAQPage igual à FAQ visível. Sem Review, AggregateRating nem estrelas.
- Sem a palavra "link" no texto visível, no title, na description e no `llms.txt` (regra de 09/12/2026). Title e H1 sem ano.

### Links internos

- Dos guias: para `/cupons/<produto>/`, para `/analises/<produto>-e-confiavel/`, entre os guias e para as calculadoras e o certificado digital.
- De volta para os guias (bloco "Compare antes", no estilo do "Antes de assinar" que já existe):
  - `/cupons/joompulse/` e `/analises/joompulse-e-confiavel/` → pesquisa de mercado e alternativas ao Nubimetrics;
  - `/cupons/joompro/` e `/analises/joompro-e-confiavel/` → importar da China;
  - `/cupons/olist-tiny/`, `/cupons/bling/`, `/analises/olist-e-confiavel/` e `/analises/bling-e-confiavel/` → Olist Tiny ou Bling.

  O bloco entra antes de `<h2>Resumo</h2>` (cupons) ou de `<h2>Prós e contras</h2>` (análises), por um buffer de saída aberto só nessas 8 páginas. **Não mexe no plugin Marketfacil Cupons**, então não conflita com o PR #2. Se o trecho não existir, a página sai como está; aplicar duas vezes não duplica.

### A análise "A JoomPro é confiável?" foi reforçada, não duplicada

A página `/analises/joompro-e-confiavel/` já existe. Em vez de criar outra, o mu-plugin acrescenta nela, antes de "Prós e contras", a seção **"JoomPro ou Alibaba: qual é mais seguro para importar?"**: resposta curta, a mesma tabela de etapas do guia de importação (quem importa, negociação, pagamento, qualidade, frete, pedido mínimo, prazo e cupom), as fontes e o caminho para o guia completo.

Opcional, no WordPress (melhora o FAQPage da análise, que é gerado pelo plugin Marketfacil Cupons): no quadro da análise da JoomPro, acrescentar à FAQ:

| Pergunta | Resposta |
|---|---|
| JoomPro ou Alibaba: qual é melhor? | Para a primeira importação, sem Radar nem despachante, a JoomPro cuida do processo inteiro e mostra o custo em reais. Para quem já importa e tem toda a estrutura, comprar direto no Alibaba.com pode sair mais barato por unidade. |
| Como a JoomPro cobra? | Segundo o site da JoomPro (11/12/2026), você paga 30% para iniciar a produção e 70% quando a carga chega ao Brasil. Há opção de pagar o saldo 60 dias depois da entrega, sujeita a análise de crédito. |

## Passo a passo para aplicar depois da aprovação

0. **Aplicar o lote 1 primeiro** (PR #3, `docs/seo-geo-lote1/README.md`). Este lote substitui o mesmo mu-plugin.
1. **Subir o mu-plugin.** Copiar `wordpress/mu-plugins/marketfacil-seo-geo.php` e a pasta `wordpress/mu-plugins/marketfacil-seo-geo/` inteira (agora com `guias.php` e o `llms.txt` novo) para `wp-content/mu-plugins/`, por cima dos arquivos do lote 1. Não precisa ativar.
2. **Criar a página mãe.** Páginas > Adicionar nova: título `Guias`, slug `guias`, sem página mãe, conteúdo de uma linha (o plugin troca a saída inteira, como em /cursos/), publicar. No Rank Math da página, schema em "Nenhum".
3. **Criar as 4 filhas**, todas com página mãe `Guias`, conteúdo de uma linha e schema do Rank Math em "Nenhum":

   | Título no WordPress | Slug |
   |---|---|
   | Ferramentas de pesquisa de mercado | `melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre` |
   | Alternativas ao Nubimetrics | `alternativas-ao-nubimetrics` |
   | Importar da China | `como-importar-da-china-para-vender-no-mercado-livre` |
   | Olist Tiny ou Bling | `melhor-erp-para-mercado-livre` |

   O title, a description, o H1 e o schema vêm do plugin; o título do WordPress só aparece no admin e nos menus.
4. **Sitemap.** Conferir se as 5 páginas entraram no sitemap de páginas do Rank Math (`/page-sitemap.xml`).
5. **Post antigo "Qual o melhor: Tiny ou Bling?"** (`/martketplaces/qual-o-melhor-tiny-ou-bling/`, de 2022). Ele fala do mesmo assunto que o guia novo do ERP. O guia novo cita o post como a experiência da Marketfacil com os dois sistemas. Sugestão para não ficarem duas páginas disputando a mesma pergunta: no início do post, um parágrafo com "Comparativo atualizado, com preços e limites de cada plano: [Olist Tiny ou Bling: qual o melhor ERP para vender no Mercado Livre](/guias/melhor-erp-para-mercado-livre/)". O post continua no ar. Fica a seu critério, mais tarde, fazer 301 do post para o guia.
6. **Cache e conferência.** Limpar o cache do LiteSpeed e conferir:
   - as 5 páginas com 200 e o JSON-LD no Teste de Pesquisa Aprimorada do Google (Article, FAQPage, BreadcrumbList, ItemList);
   - o bloco "Compare antes" em `/cupons/joompulse/`, `/cupons/joompro/`, `/cupons/olist-tiny/`, `/cupons/bling/` e nas 4 análises;
   - a seção "JoomPro ou Alibaba" em `/analises/joompro-e-confiavel/`;
   - `curl -s https://marketfacil.com.br/llms.txt | grep guias` com as 5 URLs.
7. **Só então** enviar no IndexNow do Rank Math: `/guias/`, os 4 guias, os 4 cupons e as 4 análises acima, e `/llms.txt`.

**Desfazer:** voltar os arquivos do lote 1 (ou apagar `guias.php` e a linha `require_once` do fim do `marketfacil-seo-geo.php`), despublicar as 5 páginas e limpar o cache.

## Dados conferidos em 11/12/2026 e afirmações retiradas

Nenhum marcador "a confirmar" vai ao ar: o teste do lote 2 falha se houver um. O que estava pendente foi resolvido assim:

| Ponto | O que a página diz agora | Fonte |
|---|---|---|
| Reclame Aqui da Nubimetrics | "Sem reputação definida": 3 reclamações de 01/06 a 30/11/2026, abaixo do mínimo de 10 avaliadas para o Reclame Aqui calcular a nota; empresa não verificada | reclameaqui.com.br/empresa/nubimetrics, lido em 11/12/2026 |
| Teste grátis da Nubimetrics | Só o que o site mostra: o botão "Experimente grátis". A duração e se pede cartão **foram retiradas** (não aparecem em nenhuma página oficial; a página de cadastro carrega por JavaScript sem esses dados) | nubimetrics.com/br |
| Conector de IA (MCP) da Nubimetrics | **Linha retirada** da tabela JoomPulse vs Nubimetrics. Só achei a menção em um agregador de MCP, sem documentação oficial | (sem fonte oficial) |
| Teste grátis da Avantpro | "Não informado na página de planos". O prazo de 7 dias só aparece em blogs de um concorrente, então não entrou | avantpro.com.br |
| Trade Assurance do Alibaba.com | Só o que a página oficial diz: cobre pedidos pagos pela plataforma a fornecedores participantes; prazos e cobertura ficam na página oficial, em inglês. A frase sobre a política em português foi retirada | activities.alibaba.com (Trade Assurance) |

Outros pontos para você decidir:

- **Preço da Nubimetrics:** a página diz que não é publicado (verdade em 11/12/2026). Se você tiver uma proposta com data, dá para pôr o valor com a fonte.
- **Planos da JoomPulse** vêm da análise de 09/12/2026 (Diamond R$ 664/mês no mensal ou R$ 332/mês no anual). A página inicial da JoomPulse não mostra preço sem login.
- **Real Trends**: preços sem impostos, como a própria página avisa; está escrito na tabela.
- **Impostos de importação**: o guia lista os tributos (II, IPI, PIS e Cofins-Importação, ICMS) mas não dá alíquota, porque dependem da NCM e as fontes sobre remessas de 2026 divergem. Recomenda o contador ou o despachante.
- **Certificações**: a fonte do Mercado Livre é a Central de Ajuda do Global Selling (em inglês). Se houver a página equivalente do Mercado Livre Brasil, vale trocar.
- **"Na experiência da Marketfacil"** (Olist Tiny melhor para kits e variações; Bling mais simples) vem do post "Qual o melhor: Tiny ou Bling?". Confirme se continua sendo a sua opinião.

## Fontes e datas

Todas lidas em 11/12/2026, menos onde indicado:

- JoomPulse: joompulse.com (recursos, teste grátis sem cartão, conector MCP); planos e Reclame Aqui da análise da Marketfacil (09/12/2026).
- Nubimetrics: nubimetrics.com/br (módulos, só Mercado Livre, sem preço publicado).
- Jaguar Sheet: jaguarsheet.com/pt/precos (R$ 109 ou R$ 91 no anual; R$ 219 ou R$ 183; 14 dias grátis).
- Avantpro: avantpro.com.br (R$ 59,90/mês ou R$ 599/ano por marketplace; combo R$ 99,90 ou R$ 999/ano).
- Real Trends: real-trends.com/br/precos (R$ 115 a R$ 445/mês; anual R$ 69 a R$ 267/mês; 30 dias grátis).
- Mercado Livre: tendencias.mercadolivre.com.br e /mais-vendidos; Central de Ajuda do Global Selling (homologação).
- JoomPro: joom.pro/pt-br (30% + 70%, Prazo-60, inspeção, Siscomex, aéreo em até 30 dias, marítimo a partir de R$ 2.000); CNPJ e Reclame Aqui da análise da Marketfacil (10/12/2026).
- Alibaba.com: página do Trade Assurance.
- Receita Federal: habilitação de pessoa jurídica no Siscomex (Radar). Inmetro: avaliação da conformidade.
- Olist: olist.com/planos (Avance R$ 66 ou R$ 55; Construa R$ 177 ou R$ 141,60; Impulsione R$ 390 ou R$ 273; Domine R$ 948 ou R$ 568,90; usuários ilimitados; sem limite de pedidos; 30 dias grátis no Impulsione). Condição do cupom da página do cupom (10/12/2026).
- Bling: bling.com.br/planos-e-precos (Cobalto R$ 60, até 200 pedidos, 5 usuários; Titânio a partir de R$ 120, de 500 a 5.000 pedidos, 50 usuários; Diamante R$ 650, até 10.000 pedidos, 100 usuários; Elite a partir de R$ 1.250). Reclame Aqui das análises (10/12/2026).

## Testes

`wordpress/tests/seo-geo-lote2-local.php`, com PHP 8.3 pelo php-wasm e o plugin Marketfacil Cursos real (moldura `mfcs_*`): **177 verificações, todas ok**. Por guia: 1 H1, resposta de 40 a 60 palavras antes do 1º H2, 3 ou mais H2 em pergunta, tabela com `thead`, seção "para quem", data e autor visíveis, avisos de afiliado, sem "link", description até 160 caracteres, sem ano no title e no H1, cupom e páginas de cupom e análise, fontes com nofollow, nenhum destino de parceria direto, JSON-LD válido com Article, WebPage, BreadcrumbList, FAQPage, ItemList, Person (com sameAs) e Organization, sem Review, e FAQPage igual à FAQ visível. Também o hub, o roteamento, os blocos "Compare antes" sobre o HTML real de 11/12/2026 (`wordpress/tests/fixtures/*-2026-12-11.html`), o `llms.txt` e a ausência de marcador "a confirmar" em todas as saídas. O teste do lote 1 continua com 34 de 34.

```sh
npm i @php-wasm/node   # numa pasta temporária, com wordpress/tests/run.mjs
node run.mjs <repo>/wordpress tests/seo-geo-lote2-local.php <worktree-grampus>/wordpress/plugins/marketfacil-cursos
```

O guia do ERP e a análise da JoomPro com a seção nova foram abertos no Edge (sem cabeça) e conferidos no visual.
