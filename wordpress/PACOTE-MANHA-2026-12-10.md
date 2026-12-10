# Pacote da manhã, 10/12/2026

## Passo a passo do Lucas (do mais seguro ao mais arriscado)

1. **LiteSpeed, cache:** clique em *LiteSpeed Cache → Limpar tudo* na barra do topo. **Confira:** abra a /links e calcule um preço na calculadora do Mercado Livre. **Desfazer:** *LiteSpeed → Otimização de página → Minificar HTML → Desligado → Salvar → Limpar tudo*. Os itens 5, 6 e 9 já estão ligados; desligue do mesmo jeito.
2. **Plugin 1.4.6 (no lugar do 1.4.5):** *Plugins → Adicionar → Enviar plugin*, escolha `wordpress/aplicar-sem-link/zips/marketfacil-cupons-1.4.6.zip` e clique em *Substituir a versão atual*. **Confira:**
   - em *Plugins*, aparece 1.4.6 ativo;
   - na /cupons/jodda-ia/ aparecem o selo "Cupom conferido em …" e o bloco "Por que assinar", com a frase "… é um cupom exclusivo e permanente da Marketfacil";
   - os titles ficam sem mês e ano (ex.: "Cupom Jodda.ia: 30% por 3 meses | Marketfacil" e "Cupons para vendedores de marketplace | Marketfacil");
   - em *Cupons → Mapa dos parceiros* aparece uma linha por parceiro, com portal, endereços e se cada um está na /links;
   - na /cupons/bling/ aparece o bloco "Por que assinar", e na /cupons/olist-envios/ aparece o segundo botão ("Já uso o Olist Tiny: ativar o Envios"). Os dois vêm do seed, que preenche só campos vazios.

   **Desfazer:** envie `zips/marketfacil-cupons-1.4.1.zip` do mesmo jeito. A conferência semanal para junto.
2b. **Cron real da hospedagem (semanal):** no hPanel, abra *Avançado → Cron Jobs* e crie um cron semanal (por exemplo, segunda às 09:00) com o comando:
   `wget -q -O /dev/null "https://marketfacil.com.br/wp-cron.php?doing_wp_cron"`
   Ele garante que o WP-Cron rode mesmo sem visitas. A conferência dos cupons já está agendada pelo plugin como semanal; o cron da hospedagem só acorda o WordPress. **Confira:** no *Mapa dos parceiros*, a linha "Próxima" mostra a data agendada, e depois da primeira rodada aparecem "Última rodada" e o resultado de cada parceiro. Para não esperar, use o botão *Conferir todos agora*. **Desfazer:** apague o cron no hPanel.
3. **Script, só depois do passo 2:** no wp-admin, aperte F12 e abra a aba *Console*. Cole o conteúdo de `wordpress/aplicar-sem-link/dist/navegador.js` e depois `await MF.aplicar({plugin:false, www:false})`. As artes v4/v5 e os textos já estão no ar; o script só grava os 2 campos novos. **Confira:** rode no terminal `node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir`; tem que dar `"link": 0` nas 9 páginas. **Desfazer:** `await MF.restaurar()` no mesmo console.
4. **Regra do www, por último:** abra *Rank Math → Configurações gerais → Editar .htaccess*. Cole as 4 linhas de `wordpress/aplicar-sem-link/regra-www.txt` no topo e salve. Se o editor não aparecer, faça pelo hPanel. **Confira:** rode `... conferir`; cada variante do www tem que dar 1 salto 301, e o wp-admin tem que abrir. **Desfazer:** cole de volta `wordpress/backup/htaccess-2026-12-09-antes.txt` pelo hPanel.

A minificação de CSS e JS (item 8) fica fora deste lote, por causa das calculadoras.

## Plugin

- **Zip para enviar:** `wordpress/aplicar-sem-link/zips/marketfacil-cupons-1.4.6.zip`, sha256 `757a798a04b89a507de6ecc5368664645459b79aba56bd45efcf1cf569e63dbd`, LF. Tem `marketfacil-cupons.php` e `seed-parceiros.php`.
- **O 1.4.6 traz, sobre o 1.4.5:**
  - conferência semanal (WP-Cron) de todos os cupons e parceiros publicados, sem lista fixa: o destino tem de responder 200 depois dos redirecionamentos, o parâmetro de afiliado tem de continuar na URL final e o texto de prova (se houver) tem de aparecer;
  - passou: `mf_conferido_em` = hoje com `mf_conferido_fonte=checagem`; o dateModified e o lastmod do sitemap acompanham, e o IndexNow recebe só as páginas que mudaram (chave do Rank Math);
  - 2 falhas seguidas: "não confirmado", sem selo, código "a confirmar" e e-mail ao admin. Anti-bot não conta como falha: avisa por e-mail para marcar a conferência como manual;
  - modo manual com a data da conferência feita à mão; sem data nova, fica a última conferência real; nunca uma data inventada ou futura;
  - quadro "Conferência e parceria" no cadastro e *Mapa dos parceiros* com o botão *Conferir agora*, só para administrador (a comissão nunca aparece no site);
  - e-mail quando muda o texto em volta da prova na página do parceiro;
  - frase fixa de cupom exclusivo e permanente no bloco "Por que assinar"; titles sem mês e ano;
  - seed do cadastro (portal, prova, modo e os campos do 1.4.5 do Bling e do Olist Envios). Repositório público: o seed tem só portais e a regra pública de comissão do Bling. A comissão combinada de cada parceiro vai à mão no campo "Nossa comissão".
- **Zip anterior:** `zips/marketfacil-cupons-1.4.5.zip`, sha256 `b71a4f3ee3f661aee040e19fb65b46703ddeb106dc75dca8eb8491267ed2bb0a` (substituído pelo 1.4.6; não precisa enviar).
- **O que entrou:**
  - 1.4.3: textos sem "link".
  - 1.4.4: capa com srcset, miniaturas e descrições dos hubs com até 160 caracteres.
  - JoomPro: MARKETFACIL10 com 10%.
  - Selo pela origem da data (`mf_conferido_fonte`).
  - Bloco "Por que assinar" (`mf_vantagem`).
  - Segundo botão (`mf_link2`) para o Olist Envios.
  - Tabela de resumo sem "Link de parceria", que tinha sobrado no 1.4.3.
- **O que ficou fora:** o 1.5.0 (PR #2, página "A JoomPulse é confiável?").
  - Ele põe "link" em texto visível: "Link de parceria da Marketfacil" e "pelo nosso link".
  - Ele foi feito sobre o 1.4.2.
  - Ele tem lugares do depoimento do Lucas ainda vazios.
  - Vai depois, refeito sobre o 1.4.5.

## Conferência semanal

Desde o 1.4.6, quem confere é o próprio plugin, toda semana (passo 2b). A Saiber ID está em modo manual, porque o preço só aparece por JavaScript: confira à mão e ponha a data no quadro "Conferência e parceria".

Se precisar gravar à mão pela REST `/wp-json/wp/v2/cupons/{id}`:
- `mf_conferido_em` = `AAAA-MM-DD`;
- `mf_conferido_fonte` = `checagem`.

Data que só foi informada pelo parceiro vai com `parceiro`. Ela mostra "Informado pelo parceiro em" e não entra no schema.

## Pedido → feito → prova

| Pedido | Feito | Prova |
|---|---|---|
| Capa com cupom grande nas 9 páginas | As capas -v3 com o código já estavam no ar; o og:image de cada uma foi mantido | `node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir` → `og:image esperado` nas 9 (`conferencia-depois-2026-12-10.txt`) |
| Nada de "link" | Os campos e as artes das 9 páginas estão no ar sem "link". Ainda sobram 4 por página, todas do texto fixo do plugin 1.4.1: "Link de parceria", "alguns links desta página", "Links Rápidos" e o `title` "pelo link de parceria". Elas somem com o passo 2 | Zip 1.4.1 com 5 ocorrências e zip 1.4.5 com 0 (`unzip -p … \| grep -o …`). Render local do estado final: `varrer-local` → `=== 11 páginas sem "link"` |
| MARKETFACIL10 na JoomPro (10%, liberado pelo Lucas no item 12, entrada e269, 10/12 às 00:42) | Está no ar o título "Cupom JoomPro dezembro 2026: 10% na primeira compra", o H1 "Cupom MARKETFACIL10: 10% na primeira compra na JoomPro" e as 12 artes -v5 (mídias 2929 a 2940) | `curl /cupons/joompro/` → HTTP 200, título e H1 acima, 12 arquivos `-v5.webp` distintos, "10% de desconto" 14 vezes, destino com os UTMs igual nos 17 botões |
| Jodda MARKETFACIL30, 30% por 3 meses | Estão no ar o título, o H1, a descrição, o FAQ e o Offer, e as 12 artes -v5 (mídias 2917 a 2928). O preço do Starter, R$ 97,90, foi conferido em joddaia.com.br/planos. A conta é R$ 68,53 por mês e R$ 88,11 a menos no total (aparece com o plugin 1.4.5) | `curl /cupons/jodda-ia/` → 200, `<h1>Cupom MARKETFACIL30: 30% por 3 meses na Jodda.ia`, `?ref=marketfacil30` 17 vezes e igual ao da /links. Teste local confere R$ 97,90, R$ 68,53 e R$ 88,11 |
| Regra do www | Não aplicada. O script não achou o editor de .htaccess do Rank Math, e a regra ficou para o passo 4 | `conferir` → `http://www…` ainda dá 2 saltos (FALHA) |
| Artes v4 e trocas nas outras 7 páginas | Aplicadas uma página por vez, com backup antes. Mídias 2941 a 2954 | A segunda simulação dá `0 campos em 9 páginas; nenhum bloqueio`. O backup ficou em `wordpress/backup/2026-12-10/` e no localStorage `mf-sem-link-backup` |
| rest-ajustes | Aplicado sem a /links e sem as descrições da JoomPro e da Jodda: 10 mudanças, 0 pulados | A segunda simulação dá `mudancas: 0`. O backup ficou no localStorage `mf-rest-ajustes-backup-2026-12-10` e no arquivo baixado |
| LiteSpeed 5, 6, 9 e 7 | Os itens 6, 5 e 9 foram ligados e o cache foi limpo. O item 7 ficou ligado e salvo, mas a limpeza de cache depois dele foi barrada pela política: falta o passo 1 | Home com 2 imagens sem largura (antes eram 4). Calculadora com 3 (antes eram 5). Iframes do YouTube com `data-src`. /links e calculadora com 200 e sem erro no console |
| /cupons/bling/ (MARKETFACIL; "pode criar a página do bling também") | No ar desde 10/12 às 04:53 UTC: cupom 2973, capa v3 2959, card 2960, 12 artes. Sem número de benefício (não confirmado). O post 804 aponta para ela, com a arte 2948 no lugar da 2804 | `curl /cupons/bling/` → 200, og:image `cupom-bling-codigo-marketfacil.webp`, `#mf-codigo` MARKETFACIL, destino `https://www.bling.com.br/planos-e-precos/MARKETFACIL/` byte a byte com `rel="sponsored nofollow noopener"` (`backup/2026-12-10/aplicado-cupons-novos-2026-12-10.md`) |
| /cupons/olist-envios/ | No ar: cupom 2988, 12 artes. Ligada nos dois sentidos com /cupons/olist-tiny/ (pergunta nova no FAQ). O segundo botão aparece com o 1.4.6; até lá, o segundo destino fica no texto | `curl` → 200, og:image certo, MARKETFACIL, `olist.com/envios/?parceiro=MARKETFACIL` 18 vezes e `erp.tiny.com.br/olist_envios?cupom=MARKETFACIL` 3 vezes, todos com o rel certo |
| /links com Bling e Olist Envios (entrada e269) | Blocos link-22 e link-23 e o contador "7 parceiros". Backup antes, leitura de volta igual | 88 destinos e códigos antigos iguais byte a byte e na mesma ordem; só os blocos novos a mais (`rest-links-2466-depois-cupons-novos.json`). IndexNow: "7 URLs enviados" |
