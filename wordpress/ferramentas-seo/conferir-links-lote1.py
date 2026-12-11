"""Confere, só lendo o site público, os 20 links internos do lote 1.

Para cada item de wordpress/conteudo/links-internos-lote1.json, baixa o post
(GET público, sem login) e diz:
  pendente  - o parágrafo ainda termina como no levantamento e o link não está lá;
  aplicado  - o post já tem a âncora apontando para o destino;
  mudou     - o fim do parágrafo não foi achado (o post foi editado: revisar à mão).

Uso: python conferir-links-lote1.py [caminho-do-json]
Não escreve nada no WordPress.
"""
import html
import json
import os
import re
import sys
import urllib.request

RAIZ = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
JSON = sys.argv[1] if len(sys.argv) > 1 else os.path.join(RAIZ, 'conteudo', 'links-internos-lote1.json')
UA = 'Mozilla/5.0 (compatible; marketfacil-conferencia/1.0)'


def texto(h):
    h = re.sub(r'<(script|style)\b.*?</\1>', ' ', h, flags=re.S)
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', '', h)))


def main():
    itens = json.load(open(JSON, encoding='utf-8'))
    contagem = {}
    for it in itens:
        req = urllib.request.Request(it['post_url'], headers={'User-Agent': UA})
        with urllib.request.urlopen(req, timeout=30) as r:
            h = r.read().decode('utf-8', 'replace')
        ancora = re.escape(html.escape(it['ancora'], quote=False))
        if re.search(r'<a [^>]*href="' + re.escape(it['destino']) + r'"[^>]*>\s*' + ancora, h):
            estado = 'aplicado'
        elif it['paragrafo_termina_com'] in texto(h):
            estado = 'pendente'
        else:
            estado = 'mudou'
        contagem[estado] = contagem.get(estado, 0) + 1
        print('%-9s %5d  %s' % (estado, it['post_id'], it['post_url']))
    print(' '.join('%s=%d' % kv for kv in sorted(contagem.items())))


if __name__ == '__main__':
    main()
