"""Capas v3 (cupom grande) das 11 páginas (Bling e Olist Envios desde 10/12/2026). Aprovadas pelo Lucas em 09/12/2026 ("manda como está").

python wordpress/conteudo/artes-v3/renderizar.py [slug ...]   (sem slug: as 9)

Regra: só o código confirmado; nenhum percentual na arte.
O código ocupa ~85% da largura e passa de 100 px de altura de letra em 1200x630,
para ficar legível na miniatura de ~200 px do Google Imagens.
"""
import base64, html, io, re, sys
from pathlib import Path
from PIL import Image
from playwright.sync_api import sync_playwright

BASE = Path(__file__).resolve().parent
AT = BASE / 'ativos'
CHROME = 'D:/marketfacil-pesado/caches/ms-playwright/chromium_headless_shell-1228/chrome-headless-shell-win64/chrome-headless-shell.exe'

# rotulo: canto superior direito; lab/codigo: o ticket. Sem código confirmado, o ticket
# traz o nome do parceiro com "Indicação Marketfacil" (nada de código inventado).
PARCEIROS = [
    {'slug': 'olist-tiny', 'arquivo': 'cupom-olist-tiny-codigo-marketfacil', 'nome': 'Olist Tiny', 'logo': 'olist.svg',
     'codigo': 'Marketfacil', 'fundo': '#0A4EE4', 'fundo2': '#0638B0'},
    {'slug': 'joompulse', 'arquivo': 'cupom-joompulse-codigo-marketfacil40', 'nome': 'JoomPulse', 'logo': 'joompulse.svg',
     'codigo': 'MARKETFACIL40', 'fundo': '#000A1A', 'fundo2': '#0B2147'},
    {'slug': 'letzee', 'arquivo': 'cupom-letzee-codigo-marketfacil', 'nome': 'Letzee', 'logo': 'letzee.png',
     'codigo': 'MARKETFACIL', 'fundo': '#3434C8', 'fundo2': '#22228F'},
    {'slug': 'jodda-ia', 'arquivo': 'cupom-jodda-ia-codigo-marketfacil30', 'nome': 'Jodda.ia', 'logo': 'jodda-ia.svg',
     'codigo': 'MARKETFACIL30', 'fundo': '#100F3D', 'fundo2': '#302DB8'},
    # JoomPro: cupom MARKETFACIL10 na primeira compra (Lucas, 10/12/2026). A capa antiga
    # (cupom-joompro-indicacao-marketfacil, sem código) fica no git e na biblioteca de mídia.
    {'slug': 'joompro', 'arquivo': 'cupom-joompro-codigo-marketfacil10', 'nome': 'JoomPro', 'logo': 'joompro.svg',
     'codigo': 'MARKETFACIL10', 'fundo': '#0F172A', 'fundo2': '#26345A'},
    # Bling e Olist Envios (10/12/2026): código MARKETFACIL, sem benefício confirmado; a arte só mostra o código.
    {'slug': 'bling', 'arquivo': 'cupom-bling-codigo-marketfacil', 'nome': 'Bling', 'logo': 'bling.svg',
     'codigo': 'MARKETFACIL', 'fundo': '#002726', 'fundo2': '#0E5A55'},
    {'slug': 'olist-envios', 'arquivo': 'cupom-olist-envios-codigo-marketfacil', 'nome': 'Olist Envios', 'logo': 'olist.svg',
     'codigo': 'MARKETFACIL', 'rotulo': 'Cupom<br>de frete', 'fundo': '#062A8C', 'fundo2': '#1565F0'},
    {'slug': 'contabilidade-para-mercado-livre', 'arquivo': 'cupom-soraia-zogbi-contabilidade-para-mercado-livre',
     'nome': 'Soraia Zogbi', 'logo': 'soraia-zogbi-contabilidade.png', 'codigo': '',
     'rotulo': 'Contabilidade<br>para Mercado Livre', 'fundo': '#14120C', 'fundo2': '#3D3420'},
    {'slug': 'certificado-digital-para-mercado-livre', 'arquivo': 'cupom-saiber-id-certificado-digital-mercado-livre',
     'nome': 'Saiber ID', 'logo': 'saiber-id.png', 'codigo': '',
     'rotulo': 'Certificado digital<br>para Mercado Livre', 'fundo': '#0068B3', 'fundo2': '#004A80'},
    {'slug': 'registro-de-fotos-mercado-livre', 'arquivo': 'cupom-avctoris-registro-de-fotos-mercado-livre',
     'nome': 'Avctoris', 'logo': 'avctoris.webp', 'codigo': '',
     'rotulo': 'Registro de fotos<br>para Mercado Livre', 'fundo': '#4B2470', 'fundo2': '#2B1243'},
    {'slug': 'advogado-mercado-livre', 'arquivo': 'cupom-dr-carlos-cesar-advogado-mercado-livre',
     'nome': 'Dr. Carlos César', 'logo': None, 'texto_logo': 'CCS Advocacia Digital', 'codigo': '',
     'rotulo': 'Advogado<br>para Mercado Livre', 'fundo': '#1B2A41', 'fundo2': '#0E1726'},
]


def uri(n):
    p = AT / n
    mime = {'.png': 'image/png', '.webp': 'image/webp', '.svg': 'image/svg+xml', '.woff2': 'font/ttf'}[p.suffix]
    return f'data:{mime};base64,' + base64.b64encode(p.read_bytes()).decode()


def doc(p, w, h):
    sq = w == h
    css = (AT / 'fontes.css').read_text()
    css = re.sub(r'url\(([^)]+)\)', lambda m: 'url(' + uri(m[1]) + ')', css)
    cod = html.escape(p['codigo'] or p['nome'])
    lab = 'Use o cupom' if p['codigo'] else 'Indicação Marketfacil'
    rot = p.get('rotulo', 'Cupom<br>de desconto')
    logo = (f'<img src="{uri(p["logo"])}" alt="">' if p['logo']
            else f'<span class="tl">{html.escape(p.get("texto_logo", p["nome"]))}</span>')
    return f'''<!doctype html><html lang="pt-BR"><meta charset="utf-8"><style>
{css}
*{{box-sizing:border-box;margin:0}}
body{{width:{w}px;height:{h}px;overflow:hidden;font-family:'Urbanist',sans-serif;
 background:radial-gradient(120% 90% at 85% 0%,{p['fundo2']} 0%,{p['fundo']} 60%);color:#fff;position:relative}}
.topo{{position:absolute;left:{36 if sq else 48}px;right:{36 if sq else 48}px;top:{36 if sq else 40}px;display:flex;align-items:center;justify-content:space-between}}
.logo{{background:#fff;border-radius:22px;height:{120 if sq else 132}px;padding:0 {30 if sq else 36}px;display:flex;align-items:center}}
.logo img{{height:{78 if sq else 86}px;width:auto;max-width:{420 if sq else 520}px;object-fit:contain}}
.logo .tl{{font-weight:800;font-size:{36 if sq else 42}px;color:#1B2A41;white-space:nowrap}}
.rotulo{{font-weight:800;font-size:{52 if sq else 64}px;letter-spacing:-1px;line-height:1;text-align:right}}
.ticket{{position:absolute;left:{36 if sq else 48}px;right:{36 if sq else 48}px;top:{196 if sq else 206}px;bottom:{104 if sq else 92}px;
 background:#FFD23F;border-radius:26px;border:6px dashed #1b1b1b;outline:10px solid #FFD23F;outline-offset:-1px;
 display:flex;flex-direction:column;align-items:center;justify-content:center;color:#141414}}
.ticket .lab{{font-weight:800;font-size:{38 if sq else 40}px;letter-spacing:6px;text-transform:uppercase;line-height:1;margin-bottom:{14 if sq else 10}px}}
.ticket .cod{{font-weight:800;line-height:1;white-space:nowrap;letter-spacing:-2px}}
.rodape{{position:absolute;left:{36 if sq else 48}px;right:{36 if sq else 48}px;bottom:{30 if sq else 24}px;display:flex;align-items:center;justify-content:space-between;
 font-family:'Red Hat Display',sans-serif;font-weight:600;font-size:{26 if sq else 28}px;color:#ffffffd9}}
.rodape img{{height:{40 if sq else 44}px;border-radius:8px}}
</style>
<div class="topo"><div class="logo">{logo}</div><div class="rotulo">{rot}</div></div>
<div class="ticket"><div class="lab">{lab}</div><div class="cod" id="cod">{cod}</div></div>
<div class="rodape"><span>{'marketfacil.com.br' if sq else 'Indicação Marketfacil · '+html.escape(p['nome'])}</span><img src="{uri('marketfacil.webp')}" alt=""></div>
</html>'''


def main():
    out = []
    with sync_playwright() as pw:
        b = pw.chromium.launch(headless=True, executable_path=CHROME)
        try:
            page = b.new_page(device_scale_factor=1)
            so = set(sys.argv[1:])
            for p in [x for x in PARCEIROS if not so or x['slug'] in so]:
                for w, h in [(1200, 630), (600, 600)]:
                    page.set_viewport_size({'width': w, 'height': h})
                    page.set_content(doc(p, w, h))
                    page.evaluate('document.fonts.ready')
                    page.wait_for_function('Array.from(document.images).every(i=>i.complete && i.naturalWidth>0)')
                    page.evaluate('''(m)=>{const c=document.getElementById('cod'),t=c.parentElement;let s=m[0];c.style.fontSize=s+'px';
                       const maxW=t.clientWidth-m[1];while(c.getBoundingClientRect().width>maxW&&s>40){s-=2;c.style.fontSize=s+'px'}}''', [230 if w>h else 200, 70 if w>h else 50])
                    fs = page.evaluate("parseInt(document.getElementById('cod').style.fontSize)")
                    im = Image.open(io.BytesIO(page.screenshot())).convert('RGB')
                    nome = f"{p['arquivo']}{'' if w == 1200 else '-600x600'}.webp"
                    im.save(BASE / nome, 'WEBP', quality=92, method=6)
                    out.append((nome, fs, (BASE / nome).stat().st_size))
        finally:
            b.close()
    for n, fs, sz in out:
        print(n, 'fonte do código', fs, 'px', sz, 'bytes')


if __name__ == '__main__':
    main()
