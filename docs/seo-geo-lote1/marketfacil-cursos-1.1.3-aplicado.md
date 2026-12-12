# marketfacil-cursos 1.1.3 no ar (12/12/2026)

O card do IA Fácil em /cursos/ e o item do IA Fácil na página do Lucas (/autor/lucas-sertori/) agora levam para
https://marketfacil.com.br/cursos/ia-facil/, e não mais para a LP.

## Como foi aplicado

- O envio do zip pelo painel tinha sido bloqueado, então a correção foi feita direto no arquivo, sem zip.
- Caminho: hPanel > Arquivos > Gerenciador de arquivos, `public_html/wp-content/plugins/marketfacil-cursos/`.
  A pasta tem um único arquivo, `marketfacil-cursos.php`.
- **Original guardado antes de editar** em
  [`marketfacil-cursos-1.1.2-original/marketfacil-cursos.php`](marketfacil-cursos-1.1.2-original/marketfacil-cursos.php).
  É o conteúdo copiado do editor da Hostinger: 104.734 bytes, versão 1.1.2.
- O resultado é o [`marketfacil-cursos-1.1.3.patch`](marketfacil-cursos-1.1.3.patch) aplicado sobre esse original.
  São 4 linhas trocadas e 1 incluída: versão 1.1.3, nota no cabeçalho, os dois links e "Breno Cunha" nos textos.
- Antes de implantar, o texto do editor foi copiado de volta e comparado com o arquivo esperado: idênticos.
- O gerenciador da Hostinger guarda a edição como pendente. Ela só vai para o site depois do botão **Implantar**,
  que respondeu "1 alteração em produção".
- Cache: wp-admin > LiteSpeed Cache > Caixa de ferramentas > **Limpar tudo - LSCache**.

## Conferência depois da limpeza do cache

Todas sem parâmetro de cache, com `X-Litespeed-Cache: miss` e sem "Fatal error" no HTML.

| URL | Status | Link do IA Fácil |
|---|---|---|
| / | 200 | sem link para o IA Fácil (esperado) |
| /cursos/ | 200 | `https://marketfacil.com.br/cursos/ia-facil/` |
| /cursos/ia-facil/ | 200 | a página do curso; os 2 botões de compra seguem para a LP, como antes |
| /autor/lucas-sertori/ | 200 | `https://marketfacil.com.br/cursos/ia-facil/` |

## Como reverter

1. Abra `public_html/wp-content/plugins/marketfacil-cursos/marketfacil-cursos.php` no gerenciador de arquivos.
2. Troque todo o conteúdo pelo arquivo `marketfacil-cursos-1.1.2-original/marketfacil-cursos.php` deste repositório.
3. Clique em **Implantar** e limpe o cache do LiteSpeed.

## Backups da Hostinger (só consulta, nada foi mudado)

- **Backups automáticos: ativos, diários.** O próximo estava marcado para 12/12/2026.
- **Último backup do site: 11/12/2026 às 09:34.** Ele inclui arquivos e banco de dados.
- O painel avisa que desde 25/06/2026 os backups da Hostinger deixam de fora três coisas: arquivos de plugins de backup,
  de cache e as exportações de banco.
- Esse backup é anterior à edição de hoje. Para voltar ao plugin 1.1.2 basta o original guardado aqui.
