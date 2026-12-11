# Bling e Olist Envios: o que foi gravado no ar (10/12/2026, 04:50 a 04:56 UTC)

Caminho: Brave principal (sessão do wp-admin), REST com nonce, `wordpress/aplicar-cupons-novos/navegador.js`
injetado por arquivo. Plugin no ar: 1.4.1 (sem os campos do 1.4.5).

| Ordem | O quê | Resultado |
|---|---|---|
| 1 | backup | `backup-cupons-novos-2026-12-10T04-50-11-611Z.json` (sha256 89254f2b…442c): /links 98133 bytes, post 804, FAQ da olist-tiny |
| 2 | /cupons/bling/ | cupom 2973, capa 2959, card 2960 (`-600x600-1.webp`, mesmo caso do card da JoomPro), 12 artes |
| 3 | /cupons/olist-envios/ | cupom 2988, 12 artes |
| 4 | olist-tiny (2526) | pergunta "O Olist Tiny tem cupom para o frete?" no FAQ, com acesso para /cupons/olist-envios/ |
| 5 | post 804 | arte 2948 no lugar da 2804, legenda sem a palavra proibida, parágrafo para /cupons/bling/ |
| 6 | /links (2466) | 98133 → 99909 bytes; blocos link-22 e link-23; contador "7 parceiros"; 88 destinos e códigos antigos iguais byte a byte e na mesma ordem (`rest-links-2466-depois-cupons-novos.json`) |
| 7 | IndexNow (Rank Math) | 200, "7 URLs enviados." (payload `{urls: "a\nb"}` confirmado) |

Conferência por curl: as duas páginas dão 200, og:image na capa nova, `#mf-codigo` = MARKETFACIL, destinos byte a byte
com `rel="sponsored nofollow noopener"`. Hub /cupons/ e cupom-sitemap.xml já listam as duas.
Desfazer: `MFN.restaurar()` (volta /links, post 804 e FAQ; põe as novas em rascunho).
