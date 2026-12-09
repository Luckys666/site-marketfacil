from PIL import Image
R='referencias/'
bo=Image.open(R+'busca-google-imagens-olist.jpg'); bj=Image.open(R+'busca-google-imagens-joompulse.jpg')
po=Image.open(R+'previa-google-olist-escoladelojista.jpg'); pj=Image.open(R+'previa-google-joompulse-escoladelojista.jpg')
# (arquivo, imagem-fonte, caixa da miniatura incluindo legenda)
cortes=[
 ('ref01-olist-escoladelojista.jpg', po,(947,284,1490,507)),
 ('ref02-olist-instagram-forum-ecommerce-zachary.jpg', bo,(25,234,262,517)),
 ('ref03-olist-facebook-cupom-geff.jpg', bo,(520,388,757,671)),
 ('ref04-olist-elitecommerce.jpg', bo,(272,527,509,730)),
 ('ref05-olist-youtube-90-dias.jpg', bo,(1262,234,1499,457)),
 ('ref06-joompulse-escoladelojista.jpg', pj,(947,284,1490,507)),
 ('ref07-joompulse-youtube-shorts-geff30.jpg', bj,(25,388,262,756)),
 ('ref08-joompulse-instagram-vem25.jpg', bj,(272,234,509,517)),
 ('ref09-joompulse-instagram-ultra60.jpg', bj,(1014,234,1251,581)),
]
for n,im,b in cortes:
  im.crop(b).save(R+n,quality=95); print(n, b[2]-b[0], b[3]-b[1])
