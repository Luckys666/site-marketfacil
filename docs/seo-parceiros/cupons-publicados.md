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
- **Trocar cupom, link ou texto:** edite `wordpress/conteudo/cupons.json` e mande para `POST /wp-json/wp/v2/cupons/{id}` com `{"meta": {...}}` (os campos de lista vão como string JSON). Ou edite os campos personalizados na tela do cupom no wp-admin.
- **Rotina mensal (1º dia útil):** abrir cada link, conferir oferta e cupom, atualizar `mf_conferido_em` e uma linha em `mf_historico`. O mês e o ano do title saem de `mf_conferido_em`, então só mudam quando alguém confere de verdade.
- O LiteSpeed limpa o cache da página e do hub ao salvar o cupom.

## Rodada 2 (09/12/2026, tarde)

- **/links (página 2466):** o card da Olist passou a dizer "30 dias grátis + 6 meses com 50% off (planos mensais) ou 38% off no 1º ano (anuais)", e o selo passou a "+ 6 meses 50% off". Cada um dos 9 cards de parceiro ganhou um link discreto, "Ver cupom e detalhes", para a página `/cupons/{parceiro}/`. O link novo não tem `data-link-id`, então o script de UTM da /links não mexe nele. A edição foi pela REST, com o texto cru, e a revisão anterior é a 2501.
  - Os 24 hrefs externos da /links ficaram idênticos byte a byte, e os scripts inline também. Cliquei no "Ver cupom e detalhes" da Olist (foi para `/cupons/olist/`) e no card da Olist (foi para `https://olist.com/lp/sistema-de-gestao/?parceiro=Marketfacil`).
  - Lighthouse mobile da /links, 5 rodadas: antes 64, 55, 79, 80 e 80; depois 60, 80, 79, 79 e 80. A mediana ficou em 79 antes e 79 depois, o LCP em ~3,95 s e o CLS em ~0,001 nas duas. A oscilação vem do gtag, que carrega cedo na /links (diagnóstico técnico).
- **Artes:** as da JoomPulse (`MARKETFACIL40`) e da Olist (`Marketfacil`) foram geradas de novo com o código, pelo `renderizar.py` das fontes editáveis, numa cópia (a pasta do outro worker não foi alterada). Já são a capa, a og:image e o card do hub.
- **Google:** o `cupom-sitemap.xml` está no `sitemap_index.xml` e foi enviado no Search Console (propriedade de domínio). Status: processado, 10 páginas encontradas.
- **Sem gtag** nas páginas de cupom, como pedido.

## Pendências e avisos

- **Descrições repetidas:** Letzee e Jodda.ia ainda têm a mesma descrição na /links ("Central Promo e margem por venda"). Não fazia parte do pedido.
- **JoomPro:** sem código até alguém confirmar o MARKETFACIL10 fora do app. Para pôr o código, preencha `mf_codigo` no post 2523 e troque o `mf_h1`/`mf_titulo_seo`.
- **Analytics:** as páginas de cupom não carregam o gtag. Se quiser medir, dá para usar o filtro `mf_cupons_head_extra`.
