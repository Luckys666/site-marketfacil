# Pacote da manhã, 10/12/2026

## Passo a passo do Lucas (do mais seguro ao mais arriscado)

1. **LiteSpeed, cache:** clique em *LiteSpeed Cache → Limpar tudo* na barra do topo. **Confira:** abra a /links e calcule um preço na calculadora do Mercado Livre. **Desfazer:** *LiteSpeed → Otimização de página → Minificar HTML → Desligado → Salvar → Limpar tudo*. Os itens 5, 6 e 9 já estão ligados; desligue do mesmo jeito.
2. **Plugin:** *Plugins → Adicionar → Enviar plugin*, escolha `wordpress/aplicar-sem-link/zips/marketfacil-cupons-1.4.5.zip` e clique em *Substituir a versão atual*. **Confira:** em *Plugins*, aparece 1.4.5 ativo, e na /cupons/jodda-ia/ aparecem o selo "Cupom conferido em 10/12/2026" e o bloco "Por que assinar". **Desfazer:** envie `zips/marketfacil-cupons-1.4.1.zip` do mesmo jeito.
3. **Script, só depois do passo 2:** no wp-admin, aperte F12 e abra a aba *Console*. Cole o conteúdo de `wordpress/aplicar-sem-link/dist/navegador.js` e depois `await MF.aplicar({plugin:false, www:false})`. As artes v4/v5 e os textos já estão no ar; o script só grava os 2 campos novos. **Confira:** rode no terminal `node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir`; tem que dar `"link": 0` nas 9 páginas. **Desfazer:** `await MF.restaurar()` no mesmo console.
4. **Regra do www, por último:** abra *Rank Math → Configurações gerais → Editar .htaccess*. Cole as 4 linhas de `wordpress/aplicar-sem-link/regra-www.txt` no topo e salve. Se o editor não aparecer, faça pelo hPanel. **Confira:** rode `... conferir`; cada variante do www tem que dar 1 salto 301, e o wp-admin tem que abrir. **Desfazer:** cole de volta `wordpress/backup/htaccess-2026-12-09-antes.txt` pelo hPanel.

A minificação de CSS e JS (item 8) fica fora deste lote, por causa das calculadoras.

## Plugin

- **Zip:** `wordpress/aplicar-sem-link/zips/marketfacil-cupons-1.4.5.zip`, sha256 `b71a4f3ee3f661aee040e19fb65b46703ddeb106dc75dca8eb8491267ed2bb0a`. Foi montado do commit a0843e5, com quebra de linha LF.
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

## Rotina de segunda

A rotina grava, em cada página conferida, pela REST `/wp-json/wp/v2/cupons/{id}`:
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
