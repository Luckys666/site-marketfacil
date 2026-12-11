/*
 * Marketfacil: /cupons/bling/ e /cupons/olist-envios/ (LUC-588, item 12, 10/12/2026).
 * Roda no console de uma página do wp-admin de marketfacil.com.br, com a sessão logada, e lê os arquivos
 * de `node wordpress/aplicar-cupons-novos/servir.mjs` (http://127.0.0.1:8766/).
 *
 *   await MFN.simular()            só leitura: o que já existe, o que vai mudar e os bloqueios
 *   await MFN.backup()             grava /links, post 804 e campos da olist-tiny no localStorage e num arquivo baixado
 *   await MFN.pagina('bling')      mídias (capa, card e 12 artes), cupom publicado, cache e conferência
 *   await MFN.pagina('olist-envios')
 *   await MFN.olistTiny()          pergunta nova no FAQ da /cupons/olist-tiny/ apontando para o Olist Envios
 *   await MFN.post804()            post "Tiny ou Bling": arte 2804 -> 2948 (-v4, sem "link") e parágrafo para /cupons/bling/
 *   await MFN.links()              /links: só os 2 blocos novos e o contador, com comparação byte a byte antes e depois
 *   await MFN.campos145()          depois do plugin 1.4.5 ou 1.4.6: grava mf_vantagem, mf_link2 e mf_conferido_fonte
 *   await MFN.indexnow()           envia as URLs pelo Instant Indexing do Rank Math
 *   await MFN.restaurar()          devolve /links, post 804 e olist-tiny do backup e põe as 2 páginas novas em rascunho
 */
(() => {
	'use strict';
	const BASE = window.MFN_BASE || 'http://127.0.0.1:8766/';
	const CHAVE = 'mf-cupons-novos-backup-2026-12-10';
	const SITE = 'https://marketfacil.com.br';
	const FIXOS_141 = ['Link de parceria', 'alguns links desta página', 'Links Rápidos', 'pelo link de parceria', 'Oferta pelo link'];
	const saida = [];
	const log = (...a) => { const s = a.map((x) => (typeof x === 'string' ? x : JSON.stringify(x))).join(' '); saida.push(s); console.log('[MFN] ' + s); };
	const falha = (m) => { log('ERRO: ' + m); throw new Error(m); };

	let NONCE = null;
	async function nonce() {
		if (NONCE) return NONCE;
		const t = (await (await fetch('/wp-admin/admin-ajax.php?action=rest-nonce', { credentials: 'same-origin' })).text()).trim();
		if (!/^[0-9a-f]{10}$/.test(t)) falha('sem nonce da REST: ' + t.slice(0, 80));
		return (NONCE = t);
	}
	async function api(caminho, { method = 'GET', json, corpo, cabecalhos = {}, tolerar = false } = {}) {
		const h = { 'X-WP-Nonce': await nonce(), ...cabecalhos };
		let body = corpo;
		if (json !== undefined) { h['Content-Type'] = 'application/json'; body = JSON.stringify(json); }
		const r = await fetch('/wp-json' + caminho, { method, headers: h, body, credentials: 'same-origin' });
		const t = await r.text();
		let j = null; try { j = JSON.parse(t); } catch (e) { /* não JSON */ }
		if (!r.ok && !tolerar) falha(method + ' ' + caminho + ' -> ' + r.status + ' ' + t.slice(0, 300));
		return { j, r, t };
	}
	// Sem servidor local (o Brave barra site público chamando localhost): window.MFN_DADOS e window.MFN_ARQUIVOS.
	const local = async (n) => { const r = await fetch(BASE + n, { cache: 'no-store' }); if (!r.ok) falha('servidor local sem ' + n + ' (rodou servir.mjs?)'); return r; };
	const semCache = (u) => u + (u.includes('?') ? '&' : '?') + 'mfnc=' + Date.now();
	const DADOS = {};
	async function dados() {
		if (DADOS.paginas) return DADOS;
		if (window.MFN_DADOS) return Object.assign(DADOS, window.MFN_DADOS);
		DADOS.paginas = (await (await local('paginas.json')).json());
		DADOS.artes = await (await local('manifesto.json')).json();
		DADOS.links = await (await local('links-blocos.json')).json();
		return DADOS;
	}
	const pag = (slug) => DADOS.paginas.paginas.find((p) => p.slug === slug) || falha('página desconhecida ' + slug);
	const metaStr = (m) => Object.fromEntries(Object.entries(m).map(([k, v]) => [k, typeof v === 'string' ? v : JSON.stringify(v)]));

	async function campos145() { // o plugin no ar registra os campos do 1.4.5?
		const { j } = await api('/wp/v2/cupons/2525?context=edit&_fields=meta');
		return 'mf_vantagem' in (j.meta || {});
	}
	async function cupomPorSlug(slug) {
		const { j } = await api('/wp/v2/cupons?context=edit&status=any&slug=' + slug);
		return j[0] || null;
	}

	// ---------- mídia ----------
	async function midiaPorNome(nome) {
		const { j } = await api('/wp/v2/media?per_page=20&context=edit&search=' + encodeURIComponent(nome.replace(/\.webp$/, '')));
		return j.find((m) => aceito(nome, (m.source_url || '').split('/').pop())) || null;
	}
	// O card 600x600 colide com o recorte 600x600 que o WordPress gera da capa e ganha "-1"
	// (é assim também na JoomPro: joompro-v2-600x600-1.webp). Só esse sufixo é aceito.
	const aceito = (nome, final) => final === nome || (/-600x600\.webp$/.test(nome) && final === nome.replace(/\.webp$/, '-1.webp'));
	async function subir(nome, alt, legenda, titulo) {
		const ja = await midiaPorNome(nome);
		if (ja) { log('  já existe ' + nome + ' (mídia ' + ja.id + ')'); return ja; }
		const blob = (window.MFN_ARQUIVOS && window.MFN_ARQUIVOS[nome]) || await (await local('arte/' + nome)).blob();
		const { j } = await api('/wp/v2/media', { method: 'POST', corpo: blob, cabecalhos: { 'Content-Type': 'image/webp', 'Content-Disposition': 'attachment; filename="' + nome + '"' } });
		if (!aceito(nome, (j.source_url || '').split('/').pop())) falha('o WordPress renomeou ' + nome + ' para ' + j.source_url);
		const { j: j2 } = await api('/wp/v2/media/' + j.id, { method: 'POST', json: { alt_text: alt, caption: legenda, title: titulo } });
		log('  subiu ' + nome + ' -> mídia ' + j.id);
		return j2;
	}

	// ---------- varredura do HTML publicado ----------
	function varrer(doc) {
		const achados = [];
		const pular = new Set(['href', 'src', 'srcset', 'class', 'id', 'rel', 'style', 'data-copiar']);
		for (const el of doc.querySelectorAll('body *, head meta')) {
			for (const at of el.attributes) {
				if (pular.has(at.name) || /^https?:\/\//.test(at.value)) continue;
				if (/link/i.test(at.value) && !/linkedin/i.test(at.value)) achados.push('<' + el.tagName.toLowerCase() + ' ' + at.name + '>: ' + at.value.slice(0, 100));
			}
		}
		for (const s of doc.querySelectorAll('script[type="application/ld+json"]')) {
			const ver = (o) => { if (typeof o === 'string') { if (/link/i.test(o) && !/^https?:|^#/.test(o)) achados.push('JSON-LD: ' + o.slice(0, 100)); } else if (o && typeof o === 'object') Object.values(o).forEach(ver); };
			try { ver(JSON.parse(s.textContent)); } catch (e) { achados.push('JSON-LD inválido'); }
		}
		if (/link/i.test(doc.title)) achados.push('title: ' + doc.title);
		const corpo = doc.body.cloneNode(true);
		corpo.querySelectorAll('script,style').forEach((x) => x.remove());
		for (const m of corpo.textContent.matchAll(/[^.\n]{0,50}link[^.\n]{0,50}/gi)) if (!/linkedin/i.test(m[0])) achados.push('texto: ' + m[0].trim());
		const fixos = achados.filter((a) => FIXOS_141.some((f) => a.toLowerCase().includes(f.toLowerCase())));
		return { fixos, outros: achados.filter((a) => !fixos.includes(a)) };
	}
	async function conferir(slug) {
		await dados();
		const p = pag(slug);
		const url = SITE + '/cupons/' + slug + '/';
		const r = await fetch(semCache(url), { cache: 'no-store', credentials: 'omit' });
		const t = await r.text();
		const doc = new DOMParser().parseFromString(t, 'text/html');
		const og = doc.querySelector('meta[property="og:image"]');
		const cod = doc.querySelector('#mf-codigo');
		const botoes = [...doc.querySelectorAll('a.mf-ir')].map((a) => [a.getAttribute('href'), a.getAttribute('rel')]);
		const destinos = [p.meta.mf_link, p.so_145.mf_link2].filter(Boolean);
		const botoesOk = botoes.length > 0 && botoes.every(([h, rel]) => destinos.includes(h) && rel === 'sponsored nofollow noopener');
		const v = varrer(doc);
		const res = { url, http: r.status, og_image: og ? og.content : '', og_ok: !!og && og.content.endsWith('/' + p.capa.arquivo), codigo: cod ? cod.textContent.trim() : '', botoes, botoes_ok: botoesOk,
			imagens: doc.querySelectorAll('figure.mf-fx, figure.mf-gfig').length, link_fixo_141: v.fixos.length, link_outros: v.outros, vantagem: !!doc.querySelector('.mf-vant'), segundo_botao: !!doc.querySelector('a.mf-ir2'),
			review: /"@type":"Review"|AggregateRating|ratingValue/.test(t) };
		res.ok = res.http === 200 && res.og_ok && res.codigo === 'MARKETFACIL' && res.botoes_ok && res.link_outros.length === 0 && !res.review && res.imagens === 12;
		log('  conferência ' + slug + ': ' + JSON.stringify(res));
		return res;
	}

	async function limparCache() {
		const t = await (await fetch('/wp-admin/', { credentials: 'same-origin' })).text();
		const a = new DOMParser().parseFromString(t, 'text/html').querySelector('#wp-admin-bar-litespeed-purge-all a');
		if (!a) { log('  aviso: sem o botão Purge All do LiteSpeed; limpe o cache à mão'); return false; }
		await fetch(new URL(a.getAttribute('href'), location.origin + '/wp-admin/').href, { credentials: 'same-origin' });
		log('  cache do LiteSpeed limpo');
		return true;
	}

	// ---------- simulação ----------
	async function simular() {
		await dados();
		const bloqueios = [];
		log('plugin com os campos do 1.4.5: ' + (await campos145()));
		for (const p of DADOS.paginas.paginas) {
			const ja = await cupomPorSlug(p.slug);
			log(p.slug + ': ' + (ja ? 'já existe (post ' + ja.id + ', ' + ja.status + ')' : 'não existe; será criada'));
			for (const nome of [p.capa.arquivo, p.card.arquivo, ...DADOS.artes.filter((a) => a.pagina === p.slug).map((a) => a.arquivo_site)]) {
				const ok = window.MFN_ARQUIVOS ? !!window.MFN_ARQUIVOS[nome] : (await fetch(BASE + 'arte/' + nome, { cache: 'no-store' })).ok;
				if (!ok) bloqueios.push('arquivo ausente: ' + nome);
			}
		}
		const { j: links } = await api('/wp/v2/pages/2466?context=edit&_fields=content,modified');
		const raw = links.content.raw;
		const L = DADOS.links;
		const nAncora = raw.split(L.ancora).length - 1, nCont = raw.split(L.contador_antes).length - 1;
		log('/links: âncora ' + nAncora + 'x, contador ' + nCont + 'x, blocos novos já presentes: ' + L.blocos.filter((b) => raw.includes(b.html)).length);
		if (nAncora !== 1 || nCont !== 1) bloqueios.push('/links: âncora ou contador não aparece exatamente 1 vez');
		const { j: post } = await api('/wp/v2/posts/804?context=edit&_fields=content');
		const pr = post.content.raw;
		log('post 804: wp-image-2804 ' + (pr.split('wp-image-2804').length - 1) + 'x, "O link da Marketfacil" ' + (pr.split('O link da Marketfacil').length - 1) + 'x, /cupons/bling/ ' + (pr.split('/cupons/bling/').length - 1) + 'x');
		log(bloqueios.length ? 'BLOQUEIOS: ' + bloqueios.join(' | ') : 'nenhum bloqueio');
		return bloqueios;
	}

	// ---------- backup ----------
	async function backup() {
		const b = { feito_em: new Date().toISOString() };
		b.links = (await api('/wp/v2/pages/2466?context=edit&_fields=id,content,modified')).j;
		b.post804 = (await api('/wp/v2/posts/804?context=edit&_fields=id,content,modified')).j;
		b.olistTiny = (await api('/wp/v2/cupons/2526?context=edit&_fields=id,meta,modified')).j;
		b.novos = {};
		for (const s of ['bling', 'olist-envios']) b.novos[s] = await cupomPorSlug(s);
		const texto = JSON.stringify(b);
		try { localStorage.setItem(CHAVE, texto); } catch (e) { log('  aviso: localStorage cheio: ' + e.message); }
		window.MFN_BACKUP = b;
		const a = document.createElement('a');
		a.href = URL.createObjectURL(new Blob([texto], { type: 'application/json' }));
		a.download = 'backup-cupons-novos-' + b.feito_em.replace(/[:.]/g, '-') + '.json';
		document.body.appendChild(a); a.click(); a.remove();
		log('backup: /links ' + b.links.content.raw.length + ' bytes (modificada em ' + b.links.modified + '), post 804 ' + b.post804.content.raw.length + ' bytes, olist-tiny FAQ ' + b.olistTiny.meta.mf_faq.length + ' bytes');
		return b;
	}
	const ultimoBackup = () => window.MFN_BACKUP || JSON.parse(localStorage.getItem(CHAVE) || 'null') || falha('sem backup: rode MFN.backup() antes');

	// ---------- página nova ----------
	async function pagina(slug) {
		await dados();
		ultimoBackup();
		const p = pag(slug);
		log('== ' + slug);
		const capa = await subir(p.capa.arquivo, p.capa.alt, p.capa.legenda, p.capa.titulo);
		const card = await subir(p.card.arquivo, p.card.alt, p.card.legenda, p.card.titulo);
		const imagens = [];
		for (const a of DADOS.artes.filter((x) => x.pagina === slug)) {
			const m = await subir(a.arquivo_site, a.alt, a.legenda, a.alt.split(':')[0]);
			imagens.push({ id: m.id, secao: a.secao, alt: a.alt, legenda: a.legenda, arquivo: a.arquivo_site, mensal: false, w: a.largura, h: a.altura });
		}
		const meta = { ...p.meta, mf_imagens: imagens, mf_card_id: String(card.id) };
		if (await campos145()) Object.assign(meta, p.so_145);
		const corpo = { title: p.title, slug, status: 'publish', menu_order: p.menu_order, featured_media: capa.id, meta: metaStr(meta) };
		const ja = await cupomPorSlug(slug);
		const { j } = await api('/wp/v2/cupons' + (ja ? '/' + ja.id : ''), { method: 'POST', json: corpo });
		log('  cupom ' + (ja ? 'atualizado' : 'criado') + ': post ' + j.id + ', ' + j.status + ', ' + j.link);
		const lido = (await api('/wp/v2/cupons/' + j.id + '?context=edit&_fields=meta,featured_media')).j;
		if (lido.meta.mf_link !== p.meta.mf_link) falha('mf_link gravado diferente: ' + lido.meta.mf_link);
		if (p.so_145.mf_link2 && 'mf_link2' in lido.meta && meta.mf_link2 && lido.meta.mf_link2 !== p.so_145.mf_link2) falha('mf_link2 gravado diferente');
		log('  mf_link lido de volta, byte a byte igual: ' + lido.meta.mf_link);
		await limparCache();
		return conferir(slug);
	}

	// ---------- olist-tiny ----------
	async function olistTiny() {
		await dados();
		ultimoBackup();
		const nova = DADOS.paginas.olist_tiny_faq_nova;
		const { j } = await api('/wp/v2/cupons/2526?context=edit&_fields=meta');
		const faq = JSON.parse(j.meta.mf_faq || '[]');
		if (faq.some((f) => f.p === nova.p)) { log('olist-tiny: a pergunta já existe'); return; }
		faq.splice(3, 0, nova);
		await api('/wp/v2/cupons/2526', { method: 'POST', json: { meta: { mf_faq: JSON.stringify(faq) } } });
		const lido = JSON.parse((await api('/wp/v2/cupons/2526?context=edit&_fields=meta')).j.meta.mf_faq);
		if (lido.length !== faq.length || !lido.some((f) => f.p === nova.p)) falha('olist-tiny: FAQ não gravou');
		if (j.meta.mf_link !== (await api('/wp/v2/cupons/2526?context=edit&_fields=meta')).j.meta.mf_link) falha('olist-tiny: mf_link mudou');
		log('olist-tiny: pergunta nova no FAQ (' + lido.length + ' perguntas), mf_link igual');
		await limparCache();
	}

	// ---------- post 804 ----------
	async function post804() {
		const b = ultimoBackup();
		let c = b.post804.content.raw;
		const troca = (a, d, n) => { const k = c.split(a).length - 1; if (k !== n) falha('post 804: "' + a.slice(0, 60) + '" aparece ' + k + 'x (esperado ' + n + ')'); c = c.split(a).join(d); };
		const atual = (await api('/wp/v2/posts/804?context=edit&_fields=content')).j.content.raw;
		if (atual !== c) falha('post 804 mudou depois do backup; rode MFN.backup() de novo');
		if (c.includes('/cupons/bling/')) { log('post 804 já aponta para /cupons/bling/'); return; }
		const n2804 = c.split('wp-image-2804').length - 1;
		if (n2804 !== 1) falha('post 804: wp-image-2804 aparece ' + n2804 + 'x');
		troca('wp-image-2804', 'wp-image-2948', 1);
		troca('"id":2804', '"id":2948', 1);
		troca('olist-tiny-cupom-marketfacil-v2.webp', 'olist-tiny-cupom-marketfacil-v4.webp', c.split('olist-tiny-cupom-marketfacil-v2.webp').length - 1 || falha('post 804 sem o arquivo -v2'));
		troca('O link da Marketfacil já preenche o código.', 'O acesso pela Marketfacil já preenche o código.', 1);
		const marca = 'conferido pela Marketfacil.</p>';
		const i = c.indexOf(marca);
		if (i < 0 || c.indexOf(marca, i + 1) >= 0) falha('post 804: parágrafo do cupom do Olist Tiny não achado 1 vez');
		const fim = c.indexOf('<!-- /wp:paragraph -->', i);
		if (fim < 0) falha('post 804: fim do parágrafo não achado');
		const corte = fim + '<!-- /wp:paragraph -->'.length;
		const novo = '\n\n<!-- wp:paragraph -->\n<p>Se preferir o Bling, veja o <a href="https://marketfacil.com.br/cupons/bling/">cupom de desconto do Bling</a>, com o código MARKETFACIL.</p>\n<!-- /wp:paragraph -->';
		c = c.slice(0, corte) + novo + c.slice(corte);
		if (/link/i.test(c.replace(/href="[^"]*"/g, '').replace(/<!--[\s\S]*?-->/g, '').replace(/linkedin/gi, '').match(/>[^<]*</g)?.join('') || '')) log('  aviso: o post ainda tem "link" em algum texto (fora desta troca)');
		await api('/wp/v2/posts/804', { method: 'POST', json: { content: c } });
		const lido = (await api('/wp/v2/posts/804?context=edit&_fields=content')).j.content.raw;
		if (lido !== c) falha('post 804: leitura de volta diferente do que foi gravado');
		log('post 804: arte 2948 no lugar da 2804, legenda sem "link" e parágrafo para /cupons/bling/ (leitura de volta igual)');
		await limparCache();
	}

	// ---------- /links ----------
	const destinosEcodigos = (s) => [...s.matchAll(/(?:href|data-code)="([^"]*)"/g)].map((m) => m[1]);
	async function links() {
		await dados();
		const b = ultimoBackup();
		const L = DADOS.links;
		for (const bl of L.blocos) {
			const r = await fetch(semCache(SITE + '/cupons/' + bl.slug + '/'), { cache: 'no-store', credentials: 'omit' });
			if (r.status !== 200) falha('/cupons/' + bl.slug + '/ ainda não responde 200 (' + r.status + '); a /links não foi alterada');
		}
		const antes = (await api('/wp/v2/pages/2466?context=edit&_fields=content,modified')).j;
		if (antes.content.raw !== b.links.content.raw) falha('/links mudou depois do backup; rode MFN.backup() de novo');
		const raw = antes.content.raw;
		if (L.blocos.some((bl) => raw.includes(bl.html))) { log('/links já tem os blocos novos'); return; }
		if (raw.split(L.ancora).length !== 2 || raw.split(L.contador_antes).length !== 2) falha('/links: âncora ou contador não aparece 1 vez');
		const novos = L.blocos.map((bl) => bl.html).join('');
		const novo = raw.replace(L.ancora, L.ancora + novos).replace(L.contador_antes, L.contador_depois);
		// Prova: tirando os blocos novos e voltando o contador, o texto é o mesmo de antes, byte a byte.
		if (novo.replace(novos, '').replace(L.contador_depois, L.contador_antes) !== raw) falha('/links: a montagem mexeria em outra coisa');
		const publicoAntes = await (await fetch(semCache(SITE + '/links/'), { cache: 'no-store', credentials: 'omit' })).text();
		await api('/wp/v2/pages/2466', { method: 'POST', json: { content: novo } });
		const lido = (await api('/wp/v2/pages/2466?context=edit&_fields=content,modified')).j;
		if (lido.content.raw !== novo) falha('/links: leitura de volta diferente do gravado; restaure com MFN.restaurar()');
		await limparCache();
		const publicoDepois = await (await fetch(semCache(SITE + '/links/'), { cache: 'no-store', credentials: 'omit' })).text();
		const a1 = destinosEcodigos(publicoAntes), a2 = destinosEcodigos(publicoDepois);
		const extras = L.blocos.flatMap((bl) => destinosEcodigos(bl.html));
		let k = -1;
		for (let i = 0; i + extras.length <= a2.length; i++) if (JSON.stringify(a2.slice(i, i + extras.length)) === JSON.stringify(extras)) { k = i; break; }
		const sobra = k < 0 ? a2 : a2.slice(0, k).concat(a2.slice(k + extras.length));
		const iguais = k >= 0 && JSON.stringify(sobra) === JSON.stringify(a1);
		log('/links gravada: raw ' + raw.length + ' -> ' + novo.length + ' bytes; leitura de volta igual; ' + a1.length + ' destinos e códigos antes, ' + a2.length + ' depois; antigos byte a byte iguais: ' + iguais);
		if (!iguais) falha('/links: destinos antigos mudaram no HTML público; confira e restaure se preciso');
		return { antes: a1, depois: a2 };
	}

	// ---------- depois do plugin 1.4.5/1.4.6 ----------
	async function gravar145() {
		await dados();
		if (!(await campos145())) falha('o plugin no ar ainda não registra os campos do 1.4.5');
		for (const p of DADOS.paginas.paginas) {
			const ja = await cupomPorSlug(p.slug) || falha('sem a página ' + p.slug);
			await api('/wp/v2/cupons/' + ja.id, { method: 'POST', json: { meta: metaStr(p.so_145) } });
			log(p.slug + ': campos do 1.4.5 gravados');
		}
		await limparCache();
		for (const p of DADOS.paginas.paginas) await conferir(p.slug);
	}

	async function indexnow(urls) {
		urls = urls || [SITE + '/cupons/bling/', SITE + '/cupons/olist-envios/', SITE + '/cupons/', SITE + '/cupons/olist-tiny/', SITE + '/links/', SITE + '/martketplaces/qual-o-melhor-tiny-ou-bling/', SITE + '/cupom-sitemap.xml'];
		const { r, t } = await api('/rankmath/v1/in/submitUrls', { method: 'POST', json: { urls: urls.join('\n') }, tolerar: true });
		log('IndexNow (Rank Math): ' + r.status + ' ' + t.slice(0, 200));
		return r.status;
	}

	async function restaurar() {
		const b = ultimoBackup();
		await api('/wp/v2/pages/2466', { method: 'POST', json: { content: b.links.content.raw } });
		await api('/wp/v2/posts/804', { method: 'POST', json: { content: b.post804.content.raw } });
		await api('/wp/v2/cupons/2526', { method: 'POST', json: { meta: { mf_faq: b.olistTiny.meta.mf_faq } } });
		for (const s of ['bling', 'olist-envios']) {
			const ja = await cupomPorSlug(s);
			if (ja && !b.novos[s]) await api('/wp/v2/cupons/' + ja.id, { method: 'POST', json: { status: 'draft' } });
		}
		await limparCache();
		log('restaurado: /links, post 804, FAQ da olist-tiny; páginas novas em rascunho');
	}

	window.MFN = { simular, backup, pagina, conferir, olistTiny, post804, links, campos145: gravar145, indexnow, restaurar, limparCache, log: saida };
	log('MFN pronto. Comece por await MFN.simular()');
})();
