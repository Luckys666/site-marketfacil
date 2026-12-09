from PIL import Image, ImageDraw, ImageFont
R='referencias/'; A='wordpress/conteudo/artes/'; N='wordpress/conteudo/artes-v3/'
F=lambda s,b=False: ImageFont.truetype('C:/Windows/Fonts/'+('segoeuib.ttf' if b else 'segoeui.ttf'),s)
def img_only(path,cap=45): 
  im=Image.open(path).convert('RGB'); return im if im.width>400 else im.crop((0,0,im.width,im.height-cap))
blocos=[
 ('Olist Tiny', [('Capa atual (no ar)',Image.open(A+'olist-1200x630.webp')),('Nova: cupom grande',Image.open(N+'cupom-olist-tiny-marketfacil.webp')),
   ('Ref.: Escola de Lojista',img_only(R+'ref01-olist-escoladelojista.jpg')),('Ref.: Instagram Fórum E-commerce',img_only(R+'ref02-olist-instagram-forum-ecommerce-zachary.jpg'))]),
 ('JoomPulse', [('Capa atual (no ar)',Image.open(A+'joompulse-1200x630.webp')),('Nova: cupom grande',Image.open(N+'cupom-joompulse-marketfacil40.webp')),
   ('Ref.: Escola de Lojista',img_only(R+'ref06-joompulse-escoladelojista.jpg')),('Ref.: YouTube Shorts GEFF30',img_only(R+'ref07-joompulse-youtube-shorts-geff30.jpg'))]),
]
W=1760; col=420; gap=20; pad=40
def fit(im,w,maxh):
  r=min(w/im.width, maxh/im.height); return im.resize((round(im.width*r),round(im.height*r)),Image.Resampling.LANCZOS)
H=4000
sheet=Image.new('RGB',(W,H),'#f4f2fb'); d=ImageDraw.Draw(sheet)
d.text((pad,30),'Capas de cupom: atual × nova (cupom grande) × referências do Google Imagens',font=F(34,True),fill='#1d1b26')
d.text((pad,76),'Linha de cima: até 420 px de largura. Linha de baixo: miniatura de ~200 px, como no Google Imagens.',font=F(22),fill='#4d4a5c')
y=130
for nome,itens in blocos:
  d.text((pad,y),nome,font=F(30,True),fill='#6A4EE9'); y+=50
  for i,(lab,im) in enumerate(itens):
    x=pad+i*(col+gap)
    d.text((x,y),lab,font=F(21,True if i==1 else False),fill='#1d1b26')
    a=fit(im,col,290); sheet.paste(a,(x,y+32))
    if i==1: d.rectangle((x-4,y+28,x+a.width+3,y+32+a.height+3),outline='#FF2AAC',width=4)
    t=fit(im,200,150); sheet.paste(t,(x,y+32+300+30))
    d.text((x+210,y+32+300+30),f'{t.width}×{t.height}',font=F(18),fill='#6b6780')
  y+=32+300+30+150+60
sheet=sheet.crop((0,0,W,y))
sheet.save('referencias/previa-capas-cupom-v3.png',optimize=True); print(sheet.size)
