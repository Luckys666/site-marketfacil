/*
 * Ajustes de SEO por REST, para rodar no console de uma aba do wp-admin da
 * Marketfacil (logado). Feito em 09/12/2026 (otimização para o Google).
 *
 * Uso:
 *   1. Cole o arquivo inteiro no console. Ele só SIMULA (DRY = true) e devolve
 *      o que mudaria, com o valor atual de cada campo (o backup).
 *   2. Salve a saída em _work/otimizacao-2026-12-09/backup/rest-antes.json.
 *   3. Para aplicar: rode de novo com  window.MF_APLICAR = true  antes de colar.
 *   4. Para desfazer: window.MF_RESTAURAR = <json salvo no passo 2>  e cole de novo.
 *
 * Cada troca só acontece se o texto antigo aparecer exatamente uma vez
 * (ou o número esperado de vezes). Senão, o item é pulado e aparece em "pulados".
 * Posts e páginas guardam revisão sozinhos; os campos mf_* não, por isso o backup.
 */
(async () => {
  const DRY = !window.MF_APLICAR;
  const RESTAURAR = window.MF_RESTAURAR || null;
  const nonce = window.wpApiSettings && window.wpApiSettings.nonce;
  if (!nonce) throw new Error('Abra uma tela do wp-admin (sem nonce da REST).');
  const H = { 'X-WP-Nonce': nonce, 'Content-Type': 'application/json' };
  const get = async (u) => { const r = await fetch(u, { headers: H }); if (!r.ok) throw new Error(u + ' ' + r.status); return r.json(); };
  const post = async (u, body) => { const r = await fetch(u, { method: 'POST', headers: H, body: JSON.stringify(body) }); const j = await r.json(); if (!r.ok) throw new Error(u + ' ' + r.status + ' ' + JSON.stringify(j).slice(0, 200)); return j; };
  const B = 'https://marketfacil.com.br';
  const saida = { modo: RESTAURAR ? 'restaurar' : (DRY ? 'simulacao' : 'aplicado'), backup: {}, mudancas: [], pulados: [] };

  if (RESTAURAR) {
    for (const [chave, v] of Object.entries(RESTAURAR.backup)) {
      const [rota, id, campo] = chave.split('|');
      const body = campo === 'content' ? { content: v } : (campo === 'url' ? { url: v } : { meta: { [campo]: v } });
      await post(`/wp-json/wp/v2/${rota}/${id}`, body);
      saida.mudancas.push('restaurado ' + chave);
    }
    console.log(saida); return saida;
  }

  const idPorSlug = async (rota, slug) => {
    const l = await get(`/wp-json/wp/v2/${rota}?slug=${encodeURIComponent(slug)}&context=edit&status=publish&_fields=id,slug,content,meta`);
    if (l.length !== 1) throw new Error(`${rota}/${slug}: ${l.length} resultados`);
    return l[0];
  };
  const trocar = (texto, pares, rotulo) => {
    let t = texto;
    for (const [de, para, vezes = 1] of pares) {
      const n = t.split(de).length - 1;
      if (n !== vezes) { saida.pulados.push(`${rotulo}: "${de.slice(0, 70)}" aparece ${n}x (esperado ${vezes})`); return null; }
      t = t.split(de).join(para);
    }
    return t;
  };

  // 1. Campos mf_* das páginas de cupom e de parceiro.
  // 10/12/2026: JoomPro e Jodda.ia saíram daqui. As descrições delas vêm de substituir.json (10% e 30% por 3 meses);
  // as de 09/12 ("sem código", "como aplicar o código") voltariam por cima das novas.
  const META_DESC = {
    'cupons|olist-tiny': 'Cupom Olist Tiny (antigo Tiny ERP): Marketfacil. 30 dias grátis e 6 meses com 50% OFF nos planos mensais. Veja como aplicar e as condições dos anuais.',
    'parceiros|contabilidade-para-mercado-livre': 'Contabilidade para vender no Mercado Livre e na Shopee: a Marketfacil indica a Soraia Zogbi, a contabilidade que ela mesma usa. Veja como pedir proposta.',
    'parceiros|certificado-digital-para-mercado-livre': 'Certificado digital para vender no Mercado Livre: pela Marketfacil, a Saiber ID mostrava e-CNPJ A1 de 12 meses por R$ 75 no PIX. Veja qual você precisa.',
    'parceiros|registro-de-fotos-mercado-livre': 'Registro de fotos e vídeos de anúncios do Mercado Livre e da Shopee: a Marketfacil indica a Avctoris, a partir de R$ 24,97 em pagamento único.',
    'parceiros|advogado-mercado-livre': 'Advogado para vender no Mercado Livre ou na Shopee: a Marketfacil indica o Dr. Carlos César, da CCS Advocacia Digital. Veja como pedir atendimento.',
  };
  const FAQ = {
    'cupons|olist-tiny': [['href=\\"/cupons/saiber-id/\\"', 'href=\\"/parceiros/certificado-digital-para-mercado-livre/\\"'], ['href="/cupons/saiber-id/"', 'href="/parceiros/certificado-digital-para-mercado-livre/"']],
    'parceiros|advogado-mercado-livre': [['href=\\"/cupons/avctoris/\\"', 'href=\\"/parceiros/registro-de-fotos-mercado-livre/\\"'], ['href="/cupons/avctoris/"', 'href="/parceiros/registro-de-fotos-mercado-livre/"']],
  };
  for (const chave of new Set([...Object.keys(META_DESC), ...Object.keys(FAQ)])) {
    const [rota, slug] = chave.split('|');
    const p = await idPorSlug(rota, slug);
    const meta = {};
    if (META_DESC[chave] && p.meta.mf_meta_desc !== META_DESC[chave]) {
      saida.backup[`${rota}|${p.id}|mf_meta_desc`] = p.meta.mf_meta_desc;
      meta.mf_meta_desc = META_DESC[chave];
    }
    if (FAQ[chave]) {
      const atual = typeof p.meta.mf_faq === 'string' ? p.meta.mf_faq : JSON.stringify(p.meta.mf_faq);
      // O campo pode vir como string JSON (aspas escapadas) ou já decodificado: tenta as duas formas.
      const [esc, cru] = FAQ[chave];
      const forma = atual.includes(esc[0]) ? esc : cru;
      const novo = trocar(atual, [forma], `${chave} mf_faq`);
      if (novo !== null) { saida.backup[`${rota}|${p.id}|mf_faq`] = atual; meta.mf_faq = novo; }
    }
    if (Object.keys(meta).length) {
      saida.mudancas.push(`${rota}/${p.id} (${slug}): ${Object.keys(meta).join(', ')}`);
      if (!DRY) await post(`/wp-json/wp/v2/${rota}/${p.id}`, { meta });
    }
  }

  // 2. Links internos quebrados ou com 301 dentro de posts e da /links.
  const CONTEUDO = [
    ['posts', 'gerar-etiqueta-de-envios-marketplace-tiny-erp', [
      ['/parceiros/tiny-erp-cupom/', '/cupons/olist-tiny/'],
      ['/sem-categoria/juntar-dois-produtos-tiny/', '/sistema/juntar-dois-produtos-tiny/'],
    ]],
    ['posts', 'contabilidade-para-marketplace', [
      ['/web-stories/descubra-o-que-e-elisao-fiscal-e-como-pagar-menos-impostos/', '/contabilidade/elisao-fiscal-o-que-e-aprenda-a-pagar-menos-impostos/'],
    ]],
    ['posts', 'como-emitir-notas-fiscais-eletronicas-nf-e', [
      ['/parceiros/soraia-zogbi-contabilidade/', '/parceiros/contabilidade-para-mercado-livre/'],
    ]],
    ['posts', 'vender-no-mercado-livre', [
      ['/2020/03/fita-adesiva-transparente-48mm-300x300.jpg', '/2020/03/fita-adesiva-transparente-48mm.jpg'],
      ['/2020/03/envelope-AWB-300x300.jpg', '/2020/03/envelope-AWB.jpg'],
    ]],
    ['pages', 'links', [
      ['/calculadoras/calculadora-de-precos-mercado-livre"', '/calculadoras/calculadora-de-precos-mercado-livre/"'],
      ['/calculadoras/calculadora-de-precos-shopee"', '/calculadoras/calculadora-de-precos-shopee/"'],
    ]],
  ];
  for (const [rota, slug, pares] of CONTEUDO) {
    const p = await idPorSlug(rota, slug);
    const novo = trocar(p.content.raw, pares, `${rota}/${slug}`);
    if (novo === null) continue;
    saida.backup[`${rota}|${p.id}|content`] = p.content.raw;
    saida.mudancas.push(`${rota}/${p.id} (${slug}): ${pares.length} troca(s)`);
    if (!DRY) await post(`/wp-json/wp/v2/${rota}/${p.id}`, { content: novo });
  }

  // 3. Item "Destaques" do menu: /conteudo -> /conteudo/ (118 páginas com 1 salto a menos).
  const itens = await get('/wp-json/wp/v2/menu-items?per_page=100&context=edit&_fields=id,url,title,menus');
  for (const it of itens.filter((i) => i.url === B + '/conteudo')) {
    saida.backup[`menu-items|${it.id}|url`] = it.url;
    saida.mudancas.push(`menu-items/${it.id} (${it.title && it.title.raw}): ${it.url} -> ${B}/conteudo/`);
    if (!DRY) await post(`/wp-json/wp/v2/menu-items/${it.id}`, { url: B + '/conteudo/' });
  }

  console.log(saida);
  return saida;
})();
