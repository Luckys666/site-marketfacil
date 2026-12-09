# Inventário de parceiros e cupons da Marketfacil (LUC-588)

Levantado em **09/12/2026**, só por leitura: a página https://marketfacil.com.br/links/ (WP página 2466), os links de cada parceiro (requisição GET, sem login) e as notas do workspace `squads-marketfacil-app` (ManyChat, YouTube, memórias e relatórios em `_work/`). Nada foi alterado em lugar nenhum.

## Resumo

- A /links tem **9 parceiros**: 5 em "Sistemas" e 4 em "Serviços".
- **4 têm cupom** na /links (JoomPulse, Letzee, Jodda.ia e, fora dela, JoomPro) e **1 tem oferta** (Olist). Os 4 serviços não têm cupom nem condição escrita.
- **Nenhum card tem logo.** Todos usam um ícone SVG genérico do sprite da página (`#mfl-i-globe`, `#mfl-i-chart`, `#mfl-i-grid`...). Para as páginas novas, vamos precisar dos logos de todos os 9.
- **Nenhum cupom tem validade escrita.** A /links só diz: "Cupons e condições da nossa seleção original. Confira a disponibilidade no site de cada parceiro."
- **Nenhum desconto em percentual aparece na /links**, só o código. O percentual que conhecemos vem das notas internas e precisa ser confirmado com o parceiro.
- Há **conflitos** na JoomPulse (3 cupons diferentes em circulação), na JoomPro (a /links não mostra cupom, o ManyChat usa MARKETFACIL10, e o YouTube ainda mostra MARKETFACIL5) e na descrição da Letzee e da Jodda.ia (as duas têm o mesmo texto).

## Tabela de parceiros

Legenda da coluna "Situação": ✅ consistente entre as fontes · ⚠️ conflito ou desatualizado · ❓ falta dado.

### Sistemas (5)

| # | Parceiro | O que vende | Link na /links (parceria) | Cupom e desconto | Validade | Imagem atual | Situação |
|---|---|---|---|---|---|---|---|
| 1 | **JoomPro** | Importação de produtos da China para quem vende no Brasil ("Importação facilitada") | `https://joom.pro/pt-br?utm_source=MarketFacil&utm_medium=socialmedia&utm_campaign=ambassador` (200) | **A /links não mostra cupom.** ManyChat (7 automações "IMPORTAÇÃO", LIVE desde 09/12): **MARKETFACIL10**, "primeira compra (cliente novo)". Percentual: não escrito; pelo nome, 10% (não confirmado) | Não aparece. A memória de 01/12 trata o MARKETFACIL10 como cupom fixo da parceria, mas confirmado só para o app | Ícone SVG genérico (globo). Sem logo | ⚠️ |
| 2 | **JoomPulse** | Análise de mercado do Mercado Livre e da Shopee (dados de vendas, categorias, vendedores), com teste grátis | `https://joompulse.com/?utm_source=ref&utm_medium=marketfacil` (200) | **MARKETFACIL40** (botão "Copiar cupom"). Percentual: não escrito; pelo nome, 40% (não confirmado) | Não aparece. Nota de 01/10 sobre a DM do ManyChat: o MARKETFACIL40 "nem sempre está ativo" | Ícone SVG genérico (gráfico). Sem logo | ⚠️ |
| 3 | **ERP Olist** (Olist Tiny) | ERP / sistema de gestão para quem vende em marketplace | `https://olist.com/lp/sistema-de-gestao/?parceiro=Marketfacil` (200) | Sem cupom. **Oferta: 30 dias grátis + 3 meses com 50% off** | Não aparece | Ícone SVG genérico (grade). Sem logo | ✅ na /links · ⚠️ no YouTube |
| 4 | **Letzee** | Descrição na /links: "Central Promo e margem por venda" (ferramenta de promoções e margem para Mercado Livre, pelo que o texto sugere) | `https://letzee.ai/?partner=MARKETFACIL` (200) | **MARKETFACIL**. Percentual: não informado em nenhuma fonte | Não aparece | Ícone SVG genérico. Sem logo | ❓ ⚠️ |
| 5 | **Jodda.ia** | Descrição na /links: "Central Promo e margem por venda" (o mesmo texto da Letzee) | `https://joddaia.com.br/?ref=marketfacil30` (200; a URL final mantém o `ref`) | **MARKETFACIL30**. Percentual: não escrito; pelo nome, 30% (não confirmado) | Não aparece | Ícone SVG genérico. Sem logo | ❓ ⚠️ |

### Serviços (4)

| # | Parceiro | O que vende | Link na /links | Cupom e desconto | Validade | Imagem atual | Situação |
|---|---|---|---|---|---|---|---|
| 6 | **Soraia Zogbi** (Contabilidade) | Contabilidade para vendedor de marketplace (é a contabilidade que a própria Marketfacil usa) | `https://wa.me/5511999069116?text=Olá, vim por indicação de um dos vídeos do Marketfacil` | Nenhum | — | Ícone SVG genérico. Sem foto/logo | ❓ |
| 7 | **Certificado Digital no Precinho** | Certificado digital (e-CNPJ/e-CPF) | `https://g7f.com.br/marketfacil` → redireciona para `https://saiberid.com.br/marketfacil` (200) | Nenhum escrito. Em 30/11 o Lucas pediu para citar o link "sem citar desconto (não informado)" | — | Ícone SVG genérico. Sem logo | ❓ (marca final é a Saiber ID) |
| 8 | **Avctoris** | Registro de direito autoral de imagens e vídeos (proteção de foto de anúncio) | `https://registro.avctoris.com/indication/snMwyGu1` → redireciona para `/register` (200) | Nenhum | — | Ícone SVG genérico. Sem logo | ❓ |
| 9 | **Dr. Carlos César** (Advogado) | Advocacia para vendedor (parceria jurídica "CCS", Carlos Cesar Soares Adv.) | `https://whatsform.com/sscivl` (200) | Nenhum | — | Ícone SVG genérico. Sem foto/logo | ❓ |

### Fora do escopo (não são parceiros)

A /links também tem os produtos próprios (Ads Fácil, IA Fácil, Aplicativo Marketfacil), as calculadoras, o canal do YouTube, o grupo de compra de marcas, 4 comunidades de WhatsApp e os contatos do Lucas e da Adriana. Não entram nas páginas de parceiro.

## Conflitos e itens desatualizados

| Parceiro | O que diverge | Fontes | Recomendação |
|---|---|---|---|
| **JoomPulse** | **3 cupons em circulação:** MARKETFACIL40 (/links e DM do ManyChat editada no início de outubro, "nem sempre está ativo"); MARKETFACIL33 (33%, na landing `joompulse.com/fast-track?...utm_medium=marketfacil&promocode=MARKETFACIL33`, usada pelo rodízio `/r/joompulse` dos parceiros desde 26/08); MARKETFACIL35 (comentário fixado do vídeo do YouTube `c5ZH_tUd5SM`, lido em 09/12) | /links; `squads-marketfacil-app/_work/luc201-suite-final/docs/time/CONVERSAS-PARCEIROS.md`; `_work/orquestracao/2026-12-09/varredura-black/redes/antes/yt-c5ZH_tUd5SM-comentario-fixado.txt`; memória `project_onde_paramos_20261001` | Confirmar com a Joom qual cupom vale hoje e qual o percentual. Na página nova, usar um só código. A landing `/fast-track` leva o cupom no próprio link (`promocode=`); se a Joom confirmar que ele é aplicado sozinho, é o melhor link para a página |
| **JoomPulse** (Black) | MARKETFACIL50 (Diamond) e MARKETFACIL60 (Ultra) valeram só até 30/11 23:59 | `_work/orquestracao/2026-11-29/mensagens-ultimo-dia-black/pedidos-lucas.md` | Vencidos. Não usar |
| **JoomPro** | A /links **não mostra cupom**, mas o ManyChat entrega **MARKETFACIL10** desde 09/12. O comentário fixado do YouTube `c5ZH_tUd5SM` ainda mostra **MARKETFACIL5** | /links; `_work/orquestracao/2026-12-09/varredura-black/funcionar-hoje/depois/manychat-releitura.txt`; memória `reference_joompro_cupom_marketfacil10_20261201` | Confirmar com o Lucas se o MARKETFACIL10 vale fora do app (a memória pede isso antes de usá-lo na /links ou em landing). O MARKETFACIL5 do YouTube parece antigo |
| **JoomPro** (Black) | MARKETFACIL12 (12% na primeira compra) e MARKETFACIL6 (recompra) valeram até 30/11. Saíram do ManyChat em 09/12 (LUC-585) | `_work/orquestracao/2026-12-09/varredura-black/relatorio-funcionar-hoje.md` | Vencidos. Não usar |
| **JoomPro** (link) | Dois links de embaixador diferentes: /links usa `utm_source=MarketFacil&utm_medium=socialmedia&utm_campaign=ambassador`; o ManyChat usa `joom.pro/?utm_source=marketfacil&utm_medium=ambassadors` (que redireciona para `/pt-br`) | /links; ManyChat | Confirmar com a Joom qual UTM credita a comissão e padronizar nas páginas |
| **Olist** | O comentário fixado do YouTube `c5ZH_tUd5SM` ainda diz "Olist Tiny Black Friday 3 meses grátis", com link para `olist.com.br`, e foi marcado como "linha a tirar" na varredura da Black. A /links diz "30 dias grátis + 3 meses com 50% off" | arquivo do YouTube acima; /links | A página nova deve seguir a /links. A linha do YouTube está pendente de remoção (fora desta tarefa) |
| **Letzee × Jodda.ia** | As duas têm a **mesma descrição** na /links: "Central Promo e margem por venda". Provável cópia: são produtos concorrentes ou complementares, mas o texto não diferencia | /links | Pedir ao Lucas (ou ler o site de cada uma) uma descrição própria antes de escrever as páginas |
| **Jodda.ia** | Até 07/12 o briefing do vídeo da MeliXP/Onicanal dizia "joddaia.com.br não está no catálogo". Foi corrigido em 09/12 (LUC-571) e o link com MARKETFACIL30 foi para o Kauê | `_work/orquestracao/2026-12-09/jodda-link-kaue/relatorio.md` | Resolvido. Também está pendente a pergunta "aviso de publi" |
| **Certificado digital** | O nome no card é "Certificado Digital no Precinho", mas o link cai na **Saiber ID** (`saiberid.com.br/marketfacil`) | redirecionamento do `g7f.com.br` | Na página, usar o nome real do emissor (Saiber ID) e confirmar se há desconto |

## Dados que faltam para escrever as páginas

1. **Logos** dos 9 parceiros (SVG ou PNG em alta, com autorização de uso). Hoje não há nenhum no WordPress.
2. **Percentual e regra de cada cupom:** JoomPulse (40, 33 ou 35%? em quais planos?), JoomPro (MARKETFACIL10 vale fora do app? só na primeira importação? há valor mínimo?), Letzee (MARKETFACIL dá quanto?), Jodda.ia (MARKETFACIL30 = 30%? no primeiro mês ou para sempre?).
3. **Validade** de todos os cupons e da oferta da Olist (a regra "nem sempre está ativo" da JoomPulse precisa virar uma data ou um "sem prazo").
4. **Descrição correta** da Letzee e da Jodda.ia (hoje o texto é igual).
5. **Condição dos serviços:** Soraia, Saiber ID, Avctoris e Dr. Carlos César dão algum desconto para quem vem da Marketfacil? Se não dão, vale ter página própria (SEO de "contador para vendedor do Mercado Livre", "registro de foto de anúncio"...) ou eles ficam só na /links?
6. **Qual UTM credita a comissão** na JoomPro (`socialmedia/ambassador` ou `ambassadors`).
7. **Aviso de publicidade/afiliado:** o texto padrão que vai em toda página de parceiro (a pergunta de "aviso de publi" segue aberta no LUC-571).
8. **Prova do cupom:** para o padrão "melhor que a Escola de Lojista", seria bom ter um print do carrinho com o cupom aplicado e a data do teste. Hoje não temos nenhum.

## Fontes lidas

- https://marketfacil.com.br/links/ (HTML, 09/12/2026 ~16h30 UTC) e o GET em cada link de parceiro.
- `C:\Users\Lucas Sertori\Documents\squads-marketfacil-app\_work\orquestracao\2026-12-09\varredura-black\` (`relatorio-funcionar-hoje.md`, `funcionar-hoje/antes/joompro-7.txt`, `funcionar-hoje/depois/manychat-releitura.txt`, `funcionar-hoje/comentario-luc560.md`, `redes/antes/yt-c5ZH_tUd5SM-comentario-fixado.txt`, `pedidos-lucas.md`).
- `...\_work\orquestracao\2026-12-09\jodda-link-kaue\relatorio.md`.
- `...\_work\orquestracao\2026-11-29\mensagens-ultimo-dia-black\pedidos-lucas.md`.
- `...\_work\luc201-suite-final\docs\time\CONVERSAS-PARCEIROS.md`.
- Memórias do projeto squads-marketfacil-app: `reference_joompro_cupom_marketfacil10_20261201`, `project_luc156_links_estado_20261013`, `project_onde_paramos_20261001`, `project_onde_paramos_20261209`.
