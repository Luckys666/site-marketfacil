# Varredura da palavra "link" nas 9 páginas (09/12/2026)

Regra: [regras.md](regras.md). Leitura por curl do HTML no ar (texto, atributos, meta e JSON-LD), sem contar `href`, `src`, `<link>`, classes e o rodapé "LinkedIn" (nome de rede social). Nada foi alterado no ar: o envio do plugin foi barrado pela política de permissões do agente ("Production Deploy"), e as trocas nos campos, na mídia e nas artes também dependem de escrever em produção.

## A. Textos fixos do plugin (corrigidos no repositório, versão 1.4.3, ainda não publicada)

| Onde | Antes | Depois |
|---|---|---|
| Nota sob o botão (9 páginas) | Link de parceria. Veja o aviso no fim da página. | Indicação com parceria. Veja o aviso no fim da página. |
| Rótulo da caixa, ferramenta sem código (JoomPro) | Sem código no momento: entre pelo link de parceria | Sem código no momento: acesse pelo botão abaixo |
| Rótulo da caixa, oferta sem código com benefício (Saiber ID) | Sem código: a condição vale pelo link | Sem código: a condição vale pelo botão abaixo |
| `title` das imagens e texto dos CTAs sem código (JoomPro 12+3, Saiber ID 8+3, Avctoris 8+3) | Ir para a {Parceiro} pelo link de parceria | Ir para a {Parceiro} com a indicação da Marketfacil |
| Alt e legenda da capa, ferramenta sem código (JoomPro). **O 1.4.2 introduzia a palavra aqui.** | Cupom JoomPro: link de parceria da Marketfacil, sem código | Cupom JoomPro: indicação da Marketfacil, sem código |
| Chip do card no hub e em "outros cupons" (Letzee, Olist Tiny, advogado) | Oferta pelo link | Oferta da indicação |
| Aviso de parceria (9 páginas) | alguns links desta página são de parceria | alguns botões e imagens desta página levam a parceiros |
| Intro do hub /cupons/ | o código, o link do parceiro e a data | o código, o acesso ao parceiro e a data |
| Intro do hub /parceiros/ | a indicação é pelo link ou pelo contato | a indicação é pelo botão ou pelo contato |
| Título do rodapé (9 páginas) | Links Rápidos | Acesso rápido |

Obs.: o rodapé do tema Zento no resto do site provavelmente também diz "Links Rápidos". Fora das 9 páginas, não mexi.

## B. Campos dos posts (`mf_*`), a trocar no WordPress

| Página | Campo provável | Texto com "link" |
|---|---|---|
| joompulse, letzee, jodda-ia, olist-tiny, joompro, certificado | passo 1 (`mf_passos`) | "O link já leva a indicação da Marketfacil." → "O botão já leva a indicação da Marketfacil." |
| joompulse, letzee, jodda-ia, joompro | FAQ (`mf_faq`, também no JSON-LD FAQPage) | "Conferimos o link de parceria e a página…" / "conferiu o link de parceria e a página de destino" → "Conferimos a indicação e a página…" |
| joompulse, letzee, jodda-ia, olist-tiny, joompro, certificado, avctoris, contabilidade, advogado | tabela de conferência | "09/12/2026: link de parceria (de indicação, do WhatsApp, do formulário) e página de destino" → "09/12/2026: indicação e página de destino" (WhatsApp/formulário: "contato pelo WhatsApp", "formulário de contato") |
| 9 páginas | rótulo da tabela | "Link de parceria" → "Indicação" |
| joompulse, letzee, jodda-ia, olist-tiny, certificado, avctoris, contabilidade, advogado | histórico | "…o mesmo da página de links da Marketfacil" → "…o mesmo da página de indicações da Marketfacil" |
| joompro | `mf_descricao`/meta description e JSON-LD | "vale pelo link de parceria, sem código" → "vale pela indicação da Marketfacil, sem código" |
| joompro | lead, 2 FAQs, "Pelo link de parceria da Marketfacil", histórico | "pelo link de parceria" → "pela indicação da Marketfacil" |
| olist-tiny | meta description, lead, FAQ, tabela | "Pelo link, 30 dias grátis…" → "Pela indicação, 30 dias grátis…"; "o link de parceria já preenche o código" → "o botão da Marketfacil já preenche o código" |
| certificado (Saiber ID) | meta description, lead, 3 FAQs, preços, histórico | "pelo link da Marketfacil" → "pela indicação da Marketfacil"; "o preço vem pelo link" → "o preço vem na página do parceiro" |
| avctoris | resposta "Não há; é uma indicação pelo link" | → "Não há; é uma indicação da Marketfacil" |

## C. Imagens (prioridade da regra)

**Artes com a palavra desenhada (refazer no mesmo estilo):**
- As 12 da JoomPro (-v3, entre os IDs 2879 e 2902): o selo diz "Link de parceria Marketfacil". A "como aplicar" diz também "Use o link da Marketfacil" e "Abra o link de parceria". Trocar por "Indicação Marketfacil" e "Acesse pela Marketfacil".
- As 4 "como aplicar" com código: `cupom-joompulse-como-aplicar-marketfacil40-v3`, `cupom-letzee-como-aplicar-marketfacil`, `cupom-jodda-como-aplicar-marketfacil30` e `cupom-olist-tiny-como-aplicar-marketfacil`. O título diz "Use o link da Marketfacil". Trocar por "Acesse pela Marketfacil". A da Olist também tem "O link da Marketfacil já preenche o código" e "Abra o link de parceria".
- Conferido a olho: JoomPro (resumo) e Letzee (como aplicar). As outras foram inferidas do alt, que copia o texto da arte.
- As 9 capas v3 não têm a palavra (o JoomPro mostra "Indicação Marketfacil").

**Correção, depois de ler o gerador das artes: são 28 artes, não 16.** O alt não mostra o texto dos passos e das perguntas, e 12 artes têm "link" só aí:
- "Como usar o cupom" da JoomPulse, da Letzee, da Jodda.ia e da Olist Tiny ("abra … pelo link da Marketfacil").
- Mais 4 da Olist Tiny: "O link preenche o código?", "o link preenche", "O link da Marketfacil já preenche" e "Abra o link de parceria".
- 3 da Saiber ID: passos, perguntas e resumo.
- 1 da Avctoris: passos.

Além disso, o ticket que a Gaja segura em 3 cenas da JoomPro tinha "Link Marketfacil" pintado na própria imagem.

As 28 foram refeitas no mesmo estilo, com o gerador original e os textos trocados, em `wordpress/conteudo/artes-sem-link/` (`gerar.py`, `saida/`, `manifesto.json`, `previa-200px.jpg`):
- o ticket da Gaja diz "Indicação Marketfacil" (`ticket-joompro-indicacao.png`);
- os nomes da JoomPro trocam `link-de-parceria` por `indicacao`;
- no site, todas entram com o sufixo `-v4`.

A aplicação está em `wordpress/aplicar-sem-link/` (LEIA-ME).

**Nome do arquivo (12, todos da JoomPro):** `cupom-joompro-link-de-parceria-marketfacil-v3`, `como-usar-cupom-joompro-link-de-parceria-…`, `cupom-de-desconto-joompro-link-de-parceria-…`, `cupom-joom-pro-link-de-parceria-…`, `cupom-joompro-como-aplicar-link-de-parceria-…`, `cupom-joompro-primeira-compra-link-de-parceria-…`, `joompro-cupom-link-de-parceria-…`, `joompro-e-confiavel-link-de-parceria-…`, `joompro-importacao-link-de-parceria-…`, `joompro-vale-a-pena-link-de-parceria-…`, `o-que-joompro-faz-cupom-link-de-parceria-…`, `para-quem-serve-joompro-cupom-link-de-parceria-…`. Na arte refeita, usar `-indicacao-marketfacil-v4`. O URL antigo é endereço de arquivo e pode ficar na mídia, sem uso.

**Alt, legenda e nome no JSON-LD (`mf_imagens` e mídia):**
- JoomPro, 12 imagens: "{tema}: Link de parceria Marketfacil. {título}. JoomPro." → "{tema}: Indicação Marketfacil. {título}. JoomPro."
- JoomPro, 5 legendas: "Primeira compra: use o link", "Indicação pelo link", "Use o link da Marketfacil", "A Marketfacil indica pelo link de parceria", "Abra o link de parceria".
- JoomPulse, Letzee, Jodda.ia e Olist Tiny, "como aplicar": "Use o link da Marketfacil" → "Acesse pela Marketfacil".
- Olist Tiny, mais 2 legendas: "O link da Marketfacil já preenche o código" e "Abra o link de parceria".
- Capa da JoomPro: o alt no ar ainda é o da rodada 4, "JoomPro: link de parceria - Marketfacil" (`og:image:alt` e `ImageObject #capa`). Sai com o 1.4.3.
- Capa da JoomPro: a legenda e o caption do schema são "JoomPro: link de parceria da Marketfacil". Também saem com o 1.4.3.

## D. Fora do escopo (não mexer)

`href` dos parceiros, o campo `mf_link`, a classe `mf-links-hub`, o caminho `/links` do site e os slugs publicados. Nenhuma troca acima exige mudar slug de página.

## E. Simulação (dry-run) de 09/12/2026

Saídas completas em `wordpress/aplicar-sem-link/` (`simulacao-local.txt`, `simulacao-ao-vivo.txt` e `conferencia-antes.txt`). O resumo:

```
=== 50 trocas de texto, 28 imagens trocadas de 28 artes novas, 0 textos ainda com "link"

Simulação ao vivo, 09/12/2026 22:37 UTC (wp-admin, sessão logada, só leitura)

O script completo (MF.simular) não rodou: o classificador de permissões barrou carregar no wp-admin
um script que também sabe gravar ("Auto-Mode Bypass"), mesmo só para simular.
Em vez dele, uma leitura da REST (context=edit) comparou o que está no ar com wordpress/conteudo/cupons.json,
que é a base da simulação offline (simulacao-local.txt):

tipo       post  página                                   "link" no ar  "link" no cupons.json  mf_imagens (ids)
cupons     2522  joompulse                                 8             8                      2879-2890 = iguais
cupons     2523  joompro                                  56            56                      2891-2902 = iguais
cupons     2524  letzee                                    7             7                      2775-2786 = iguais
cupons     2525  jodda-ia                                  7             7                      2787-2798 = iguais
cupons     2526  olist-tiny                               15            15                      2799-2810 = iguais
parceiros  2527  contabilidade-para-mercado-livre          3             3                      2823-2830 = iguais
parceiros  2528  certificado-digital-para-mercado-livre   14            14                      2831-2838 = iguais
parceiros  2529  registro-de-fotos-mercado-livre           7             7                      2839-2846 = iguais
parceiros  2530  advogado-mercado-livre                    3             3                      2847-2854 = iguais

Conclusão: o cupons.json espelha os campos publicados, então a simulação offline vale para o que está no ar.
Não conferido ao vivo: o formulário do .htaccess no Rank Math, os posts do blog que usam artes antigas
e a existência de mídias -v4. O MF.simular() confere esses três antes de gravar.

--- conferência HTTP antes da aplicação (node aplicar-sem-link.mjs conferir) ---
FALHA http://www.marketfacil.com.br/ : 301 Location: https://www.marketfacil.com.br/ -> 301 Location: https://marketfacil.com.br/ -> 200
ok    https://www.marketfacil.com.br/ : 301 Location: https://marketfacil.com.br/ -> 200
ok    http://marketfacil.com.br/ : 301 Location: https://marketfacil.com.br/ -> 200
ok    https://marketfacil.com.br/ : 200
FALHA http://www.marketfacil.com.br/cupons/olist-tiny/ : 301 Location: https://www.marketfacil.com.br/cupons/olist-tiny/ -> 301 Location: https://marketfacil.com.br/cupons/olist-tiny/ -> 200
ok    https://marketfacil.com.br/cupons/olist-tiny/ : 200
ok    wp-admin (sem sessão vai ao login) : 302 Location: https://marketfacil.com.br/wp-login.php?redirect_to=https%3A%2F%2Fmarketfacil.com.br%2Fwp-admin%2F&reauth=1 -> 200
FALHA 200 joompulse | alt: Cupom JoomPulse MARKETFACIL40 - Marketfacil | og:image intacto | imagens 12/12 | "link": 14
FALHA 200 joompro | alt: JoomPro: link de parceria - Marketfacil | og:image intacto | imagens 12/12 | "link": 89
FALHA 200 letzee | alt: Cupom Letzee MARKETFACIL - Marketfacil | og:image intacto | imagens 12/12 | "link": 13
FALHA 200 jodda-ia | alt: Cupom Jodda.ia MARKETFACIL30 - Marketfacil | og:image intacto | imagens 12/12 | "link": 13
FALHA 200 olist-tiny | alt: Cupom Olist Tiny Marketfacil - Marketfacil | og:image intacto | imagens 12/12 | "link": 26
FALHA 200 contabilidade-para-mercado-livre | alt: Contabilidade para Mercado Livre: Soraia Zogbi Contabilidade - Marketfacil | og:image intacto | imagens 8/8 | "link": 5
FALHA 200 certificado-digital-para-mercado-livre | alt: Certificado digital para Mercado Livre: Saiber ID - Marketfacil | og:image intacto | imagens 8/8 | "link": 32
FALHA 200 registro-de-fotos-mercado-livre | alt: Registro de fotos para Mercado Livre: Avctoris - Marketfacil | og:image intacto | imagens 8/8 | "link": 19
FALHA 200 advogado-mercado-livre | alt: Advogado para Mercado Livre: Dr. Carlos César - Marketfacil | og:image intacto | imagens 8/8 | "link": 6
```
