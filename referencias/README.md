# Referências: imagem de cupom da Olist (Tiny) e do JoomPulse

Coleta em 09/12/2026, só leitura, no Google Imagens (pt-BR, Brasil), buscas "cupom olist tiny" e "cupom joompulse". Os prints das buscas inteiras são `busca-google-imagens-*.jpg`; as prévias abertas no painel do Google são `previa-google-*.jpg`. Cada `refNN-*.jpg` é a miniatura recortada do print, do tamanho em que o Google mostra (~237 px de largura).

| # | Arquivo | Origem (link) | O que a arte mostra |
|---|---|---|---|
| 1 | ref01-olist-escoladelojista.jpg | https://escoladelojista.com.br/fornecedor/erp-olist-tiny-cupom-de-desconto/ | Fundo azul Olist, logo branco grande, caixa tracejada branca com "CUPOM: escoladelojista". Há também uma versão só com o logo e o cupom (fundo marinho) e uma faixa "CUPOM: ESCOLADELOJISTA" que ocupa toda a largura. |
| 2 | ref02-olist-instagram-forum-ecommerce-zachary.jpg | https://www.instagram.com/p/DMtX0ooOjuY/ | Fundo preto, logos Olist + Zachary, benefício em letra enorme. |
| 3 | ref03-olist-facebook-cupom-geff.jpg | https://www.facebook.com/groups/grupofocoemvendas/posts/1946734342657775/ | Selo "CUPOM: GEFF" + "90 DIAS GRÁTIS" no topo, em pílula. |
| 4 | ref04-olist-elitecommerce.jpg | https://www.elitecommerce.com.br/blog/comece-com-o-pe-direito-teste-gratis-e-cupom-de-desconto-exclusivo-para-o-olist-erp-tiny-erp/ | Fundo azul Olist chapado, logo grande, "use o cupom ELITE". |
| 5 | ref05-olist-youtube-90-dias.jpg | https://www.youtube.com/watch?v=EJB2CgQzU3s | Faixa laranja "CUPOM DE DESCONTO", logo Olist, ticket branco tracejado com o benefício. |
| 6 | ref06-joompulse-escoladelojista.jpg | https://escoladelojista.com.br/fornecedor/joom-pulse-cupom-de-desconto/ | Fundo branco, logo JoomPulse grande à esquerda, ticket laranja tracejado com o código e botão "Usar cupom". |
| 7 | ref07-joompulse-youtube-shorts-geff30.jpg | https://www.youtube.com/shorts/0Tz2Qmnk-pg | Fundo marinho, "CUPOM JOOMPULSE GEFF30" e o código numa caixa escura. |
| 8 | ref08-joompulse-instagram-vem25.jpg | https://www.instagram.com/p/DD5KT7dJ01w/ | Post da própria JoomPulse: fundo verde, código "VEM25" em caixa tracejada vermelha. |
| 9 | ref09-joompulse-instagram-ultra60.jpg | https://www.instagram.com/p/DfKdbUdG8nB/ | Post da JoomPulse: fundo azul, o código "ULTRA60" num cartão lateral. |

## O que elas têm em comum

- **Cor de fundo da marca, chapada** (azul Olist; marinho, verde ou azul no JoomPulse). A nossa capa atual é branca e lavanda e some entre as outras.
- **Código dentro de um "ticket"**: caixa tracejada, às vezes com tesoura, em cor que contrasta com o fundo (branco, laranja, amarelo). Na Escola de Lojista o código ocupa de 35% a 45% da largura; nas faixas "CUPOM: ESCOLADELOJISTA" passa de 80%. Na nossa capa atual, o selo do código ocupa ~28% da largura e a letra tem 54 px em 1200x630, ou seja ~9 px na miniatura de 200 px: não dá para ler.
- **Proporção:** as de site são horizontais (~1,9:1 a 2,4:1, perto do nosso 1200x630). As de rede social são quadradas ou verticais (Instagram 4:5, Shorts 9:16) e no Google aparecem maiores na grade.
- **Na miniatura (~200 px)** só sobrevivem três coisas: o logo do parceiro, a palavra CUPOM e o código (ou o benefício em letra grande). Texto corrido, prints de tela e rodapé viram ruído.
- O benefício em % aparece em quase todas as artes dos outros. Nas nossas não entra, pela regra das páginas: só o código.

## Nova capa (v3, prévia)

`wordpress/conteudo/artes-v3/` (renderizador e WebP 1200x630 e 600x600 da Olist e da JoomPulse). Fundo na cor da marca, logo do parceiro numa placa branca, "Cupom de desconto" em 64 px e o código num ticket amarelo tracejado que ocupa ~85% da largura: 198 px de letra ("Marketfacil") e 134 px ("MARKETFACIL40"), ou seja 33 e 22 px na miniatura de 200 px. Não troca nada no site: a troca espera o OK do Lucas.

Comparação lado a lado: `previa-capas-cupom-v3.png`. Os scripts `refs.py` (recortes) e `sheet.py` (prévia) rodam da raiz do repositório.
