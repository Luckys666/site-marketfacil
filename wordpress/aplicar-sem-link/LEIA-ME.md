# Aplicação "sem link" e regra do www (LUC-588)

Tudo pronto para uma aplicação só, feita por quem tiver permissão de publicar em produção. Regra: [docs/seo-parceiros/regras.md](../../docs/seo-parceiros/regras.md). Varredura: [docs/seo-parceiros/varredura-link-2026-12-09.md](../../docs/seo-parceiros/varredura-link-2026-12-09.md).

## O que a aplicação faz, na ordem

1. **Simulação completa.** Para se houver bloqueio. Exemplos: texto que ainda teria "link", arquivo com SHA-256 diferente ou arquivo faltando.
2. **Backup.** Guarda os campos `mf_*` das 9 páginas, a versão do plugin e o `.htaccess`. Vai para um arquivo JSON baixado, para o `localStorage` e para `window.MF_BACKUP`.
3. **Plugin 1.4.5.** Sobe por *Enviar plugin → Substituir*, confere a versão e confere que ficou ativo. Junta o 1.4.3 (textos sem "link"), o 1.4.4 (capa com `srcset`, miniaturas, descrições dos hubs) e o 1.4.5 (selo pela origem da data, bloco "Por que assinar", segundo botão, tabela sem "Link de parceria"). Depois do envio, o script relê as páginas, porque `mf_conferido_fonte`, `mf_vantagem` e `mf_link2` só existem na REST a partir do 1.4.5. O 1.4.2 e o 1.5.0 ficam de fora: os dois põem "link" em texto visível.
4. **28 artes.** Entram como mídias novas com nome `-v4`, com alt, legenda e título. Se o arquivo já existe, é reaproveitado, então pode rodar de novo.
5. **Campos.** Troca os textos dos campos (`trocas.json`) e as 28 entradas do `mf_imagens` (id, alt, legenda, arquivo, w, h).
6. **Cache.** Limpa o cache do LiteSpeed (*Purge All*).
7. **Conferência das 9 páginas.** Cada uma tem que dar HTTP 200, manter o `og:image`, ter 12 ou 8 imagens e nenhuma ocorrência de "link".
8. **Regra do www.**
   - Só entra se o `.htaccess` no ar bater com `wordpress/backup/htaccess-2026-12-09-antes.txt`.
   - As 4 linhas de `regra-www.txt` vão para o topo, pelo editor do Rank Math.
   - Logo depois, testa a home, `/cupons/olist-tiny/`, o `wp-admin` e o `https://www`.
   - Com erro 500 ou laço de redirecionamento, grava de volta o `.htaccess` anterior na hora e testa de novo.

As mídias antigas ficam na biblioteca, sem uso. Nada é apagado.

## JoomPro com o cupom MARKETFACIL10 (10/12/2026)

- A JoomPro não usa as trocas de texto: `substituir.json` traz os campos dela por inteiro e a capa nova, que vira a imagem destacada (`featured_media`). As 12 artes dela saem de `../conteudo/artes-joompro-codigo/` (com o código), não das -v4 "indicação".
- Foi aplicada sozinha em 10/12, com `await MF.aplicar({so:['joompro'], plugin:false, www:false})` (mídias 2904 a 2916). Depois o Lucas confirmou os 10%: os campos dela mudam de novo, entram as 12 artes -v5 (`../conteudo/artes-cupom-percentual/`) e, com o plugin 1.4.5, `mf_conferido_fonte = parceiro` (selo "Informado pelo parceiro em") e o bloco "Por que usar".
- Jodda.ia (10/12): MARKETFACIL30 = 30% por 3 meses, lido no painel de afiliado; Starter a R$ 97,90 conferido em joddaia.com.br/planos. Campos inteiros em `substituir.json` e 12 artes -v5.
- `rest-ajustes.js` (otimização de 09/12) está nesta pasta sem as descrições da JoomPro e da Jodda, que voltariam por cima das novas.
- `esperado.json` agora espera o `og:image` novo da JoomPro e confere o código visível nas 5 páginas com cupom.
- Arquivos sem colar no console: `node wordpress/aplicar-sem-link/servir-arquivos.mjs` serve `dist/` em `http://127.0.0.1:8765/` (CORS só para marketfacil.com.br). No console: `eval(await (await fetch('http://127.0.0.1:8765/navegador.js')).text()); window.MF_ARQUIVOS_BASE='http://127.0.0.1:8765/arquivos/'`.

## Comando exato

No terminal, na raiz do repositório:

```sh
node wordpress/aplicar-sem-link/aplicar-sem-link.mjs montar
```

No navegador com a sessão do wp-admin aberta, abra `https://marketfacil.com.br/wp-admin/` e cole no console (F12) o conteúdo de `wordpress/aplicar-sem-link/dist/navegador-completo.js`. Os 30 arquivos já vão embutidos. Depois rode:

```js
await MF.simular()   // só leitura; confira o fim: "nenhum bloqueio"
await MF.aplicar()   // grava tudo, inclusive a regra do www
```

De volta ao terminal:

```sh
node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir
```

A saída tem que terminar em `=== TUDO OK`:
- cada variante do www com no máximo 1 salto 301 e destino 200;
- o `wp-admin` abrindo;
- as 9 páginas com 200, o `og:image` intacto, 12 ou 8 imagens e `"link": 0`.

**Sem colar 2 MB no console:** use `dist/navegador.js` (cerca de 57 KB). Escolha os 30 arquivos de `dist/arquivos/` no seletor do painel que aparece no canto da tela.

**Sem a regra do www:** `await MF.aplicar({www:false})`.

## Restaurar

```js
await MF.restaurar()   // usa window.MF_BACKUP ou o localStorage
await MF.restaurar(JSON.parse(`<conteúdo do backup-sem-link-*.json baixado>`))
```

A restauração devolve:
- os campos `mf_*` das 9 páginas;
- o `.htaccess` do backup;
- o plugin 1.4.1 (`zips/marketfacil-cupons-1.4.1.zip`, idêntico ao que estava no ar).

Depois ela limpa o cache e confere as páginas. Se o site cair por causa do `.htaccess` e o wp-admin não abrir, restaure pelo hPanel (Gerenciador de Arquivos) com `wordpress/backup/htaccess-2026-12-09-antes.txt`.

## Arquivos

| Arquivo | O que é |
|---|---|
| `aplicar-sem-link.mjs` | `montar`, `simular-local` (simulação offline sobre `wordpress/conteudo/cupons.json`) e `conferir` (HTTP, sem login) |
| `navegador.template.js` | Script do console. O `montar` embute os dados e gera `dist/` |
| `trocas.json` | Trocas de texto dos campos |
| `regra-www.txt` | As 4 linhas da regra do www |
| `esperado.json` | URLs, `og:image` e número de imagens esperados das 9 páginas, e dados do plugin |
| `zips/` | Plugin 1.4.3 (novo) e 1.4.1 (restauração), montados do git, com quebra de linha LF |
| `../conteudo/artes-sem-link/` | `gerar.py`, as 28 artes, o ticket da Gaja refeito, `manifesto.json` e `previa-200px.jpg` |
| `simulacao-local.txt`, `simulacao-ao-vivo.txt`, `conferencia-antes.txt` | Saídas das simulações de 09/12/2026 |

## O que fica de fora

Fica de fora tudo que é endereço ou código:
- URL, `href`, o campo `mf_link`;
- slugs publicados e o caminho `/links`.

Os posts do blog que usam alguma das artes antigas aparecem na simulação ao vivo, mas não são alterados.
