/*
 * Marketfacil, aplicação "sem link" (LUC-588, 09/12/2026). NÃO edite dist/navegador*.js: edite este
 * modelo e rode `node wordpress/aplicar-sem-link/aplicar-sem-link.mjs montar`.
 *
 * Roda no console de uma página do wp-admin de marketfacil.com.br, com a sessão logada.
 *   await MF.simular()             só leitura: mostra tudo o que mudaria e confere os pré-requisitos
 *   await MF.aplicar()             backup, plugin novo (esperado.json), artes, mf_imagens, campos, cache, conferência e regra do www
 *   await MF.aplicar({www:false})  o mesmo, sem a regra do www
 *   await MF.restaurar()           volta campos, mf_imagens, imagem destacada, .htaccess e plugin 1.4.1 a partir do backup
 *   await MF.aplicar({so:['joompro'], plugin:false, www:false})
 *                                  só a JoomPro com o cupom MARKETFACIL10 (capa, 12 artes e campos), sem plugin nem www
 * A JoomPro (substituir.json) tem os campos trocados por inteiro e a capa nova como imagem destacada.
 * Os arquivos (28 artes e os 2 zips) vêm embutidos em navegador-completo.js. Com navegador.js, escolha os
 * arquivos de wordpress/aplicar-sem-link/dist/arquivos/ no seletor que aparece no canto da tela.
 */
(() => {
	'use strict';
	const D = /*__DADOS__*/ null;
	const EMBUTIDOS = /*__ARQUIVOS__*/ null;
	const CHAVE_BACKUP = 'mf-sem-link-backup';
	const saida = [];

	const log = (...a) => {
		const s = a.map((x) => (typeof x === 'string' ? x : JSON.stringify(x))).join(' ');
		saida.push(s);
		console.log('[MF] ' + s);
		const pre = document.getElementById('mf-sem-link-log');
		if (pre) pre.textContent = saida.slice(-400).join('\n');
	};
	const falha = (msg) => {
		log('ERRO: ' + msg);
		throw new Error(msg);
	};

	// ---------- utilidades HTTP ----------
	let NONCE = null;
	async function nonce() {
		if (NONCE) return NONCE;
		const r = await fetch('/wp-admin/admin-ajax.php?action=rest-nonce', { credentials: 'same-origin' });
		const t = (await r.text()).trim();
		if (!/^[0-9a-f]{10}$/.test(t)) falha('sem nonce da REST (sessão do wp-admin aberta?): ' + t.slice(0, 80));
		return (NONCE = t);
	}
	async function api(caminho, { method = 'GET', json, corpo, cabecalhos = {} } = {}) {
		const h = { 'X-WP-Nonce': await nonce(), ...cabecalhos };
		let body = corpo;
		if (json !== undefined) {
			h['Content-Type'] = 'application/json';
			body = JSON.stringify(json);
		}
		const r = await fetch('/wp-json' + caminho, { method, headers: h, body, credentials: 'same-origin' });
		const t = await r.text();
		let j = null;
		try { j = JSON.parse(t); } catch (e) { /* resposta não JSON */ }
		if (!r.ok) falha(method + ' ' + caminho + ' -> ' + r.status + ' ' + t.slice(0, 300));
		return { j, r };
	}
	async function html(url, opcoes = {}) {
		const r = await fetch(url, { credentials: 'same-origin', ...opcoes });
		const t = await r.text();
		return { r, t, doc: new DOMParser().parseFromString(t, 'text/html') };
	}
	const semCache = (u) => u + (u.includes('?') ? '&' : '?') + 'mfnc=' + Date.now() + Math.random().toString(16).slice(2, 6);
	const normalizarHtaccess = (s) => s.replace(/\r\n?/g, '\n').split('\n').map((l) => l.replace(/\s+$/, '')).join('\n').trim();

	// ---------- trocas ----------
	const trocar = (s) => D.trocas.reduce((acc, [a, b]) => acc.split(a).join(b), s);
	const temLink = (s) => /link/i.test(s);
	const ehUrl = (s) => /^https?:\/\//i.test(s.trim());
	const SUB = D.substituir || {};
	let SO = null; // slugs da rodada (opção so); null = as 9
	const paginasDaRodada = () => (SO ? D.paginas.filter((s) => SO.includes(s)) : D.paginas);
	const artesDaRodada = () => D.artes.filter((a) => !SO || SO.includes(a.pagina));
	const capasDaRodada = () => Object.entries(SUB).filter(([s, x]) => x.capa && (!SO || SO.includes(s))).map(([s, x]) => ({ pagina: s, arquivo_site: x.capa.arquivo, alt: x.capa.alt, legenda: x.capa.legenda, titulo: x.capa.titulo }));
	const semHref = (s) => String(s).replace(/href="[^"]*"/g, '');

	function trocarValor(v, onde, mudancas, restos) {
		if (typeof v === 'string') {
			if (ehUrl(v)) return v;
			const n = trocar(v);
			if (n !== v) mudancas.push({ onde, antes: v, depois: n });
			if (temLink(n)) restos.push({ onde, texto: n });
			return n;
		}
		if (Array.isArray(v)) return v.map((x, i) => trocarValor(x, onde + '[' + i + ']', mudancas, restos));
		if (v && typeof v === 'object') {
			const o = {};
			for (const [k, x] of Object.entries(v)) o[k] = trocarValor(x, onde + '.' + k, mudancas, restos);
			return o;
		}
		return v;
	}

	const baseArquivo = (a) => String(a || '').replace(/\.webp$/i, '').replace(/-v\d+$/i, '').replace(/-resumo$/i, '');

	// ---------- leitura do estado atual ----------
	async function lerPaginas() {
		const paginas = [];
		for (const tipo of ['cupons', 'parceiros']) {
			const { j } = await api('/wp/v2/' + tipo + '?per_page=50&context=edit&status=publish');
			for (const p of j) if (paginasDaRodada().includes(p.slug)) paginas.push({ tipo, id: p.id, slug: p.slug, link: p.link, meta: p.meta, featured_media: p.featured_media });
		}
		const faltando = paginasDaRodada().filter((s) => !paginas.find((p) => p.slug === s));
		if (faltando.length) falha('páginas não encontradas na REST: ' + faltando.join(', '));
		return paginas;
	}

	function lerJsonCampo(v) {
		if (typeof v !== 'string') return { valor: v, json: false };
		const t = v.trim();
		if (t.startsWith('[') || t.startsWith('{')) {
			try { return { valor: JSON.parse(t), json: true }; } catch (e) { /* texto comum */ }
		}
		return { valor: v, json: false };
	}

	function planejarPagina(p, novasMidias) {
		const mudancas = [], restos = [], trocasImagem = [], semCampo = [];
		const novaMeta = {};
		const sub = SUB[p.slug];
		let capa = null;
		if (sub && sub.capa) {
			const m = novasMidias[sub.capa.arquivo];
			const id = m ? m.id : -1;
			if (id !== p.featured_media) capa = { de: p.featured_media, para: id, arquivo: sub.capa.arquivo };
		}
		if (sub) {
			// Campos substituídos por inteiro (substituir.json); as trocas de texto não valem para eles.
			for (const [k, v] of Object.entries(sub.meta)) {
				// Campo que o plugin no ar ainda não registra (ex.: mf_vantagem antes do 1.4.5): fica para depois do envio do plugin.
				if (!(k in (p.meta || {}))) { semCampo.push(k); continue; }
				const serial = typeof v === 'string' ? v : JSON.stringify(v);
				const { valor } = lerJsonCampo((p.meta || {})[k]);
				if (JSON.stringify(valor) !== JSON.stringify(v)) {
					novaMeta[k] = serial;
					const antes = (p.meta || {})[k];
					mudancas.push({ onde: k, antes: typeof antes === 'string' ? antes : JSON.stringify(antes === undefined ? '' : antes), depois: serial });
				}
				if (temLink(semHref(serial))) restos.push({ onde: k, texto: serial });
			}
		}
		for (const [k, bruto] of Object.entries(p.meta || {})) {
			if (!k.startsWith('mf_') || D.pular_campos.includes(k)) continue;
			if (sub && k in sub.meta) continue;
			const { valor, json } = lerJsonCampo(bruto);
			let novo;
			if (k === 'mf_imagens' && Array.isArray(valor)) {
				novo = valor.map((e, i) => {
					const arte = D.artes.find((a) => a.pagina === p.slug && baseArquivo(a.arquivo_antes) === baseArquivo(e.arquivo));
					if (arte) {
						const m = novasMidias[arte.arquivo_site];
						trocasImagem.push({ de: e.id + ' ' + e.arquivo, para: (m ? m.id : '(nova)') + ' ' + arte.arquivo_site });
						return { ...e, id: m ? m.id : -1, alt: arte.alt, legenda: arte.legenda, arquivo: arte.arquivo_site, w: arte.largura, h: arte.altura };
					}
					return { ...e, alt: trocarValor(e.alt || '', k + '[' + i + '].alt', mudancas, restos), legenda: trocarValor(e.legenda || '', k + '[' + i + '].legenda', mudancas, restos) };
				});
				novo.forEach((e, i) => { if (temLink(e.arquivo || '')) restos.push({ onde: k + '[' + i + '].arquivo', texto: e.arquivo }); });
			} else {
				novo = trocarValor(valor, k, mudancas, restos);
			}
			const serial = json ? JSON.stringify(novo) : novo;
			if (JSON.stringify(serial) !== JSON.stringify(bruto)) novaMeta[k] = serial;
		}
		return { mudancas, restos, trocasImagem, novaMeta, capa, semCampo };
	}

	async function midiasExistentes() {
		const achadas = {};
		for (const a of [...artesDaRodada(), ...capasDaRodada()]) {
			const nome = a.arquivo_site.replace(/\.webp$/, '');
			const { j } = await api('/wp/v2/media?per_page=20&context=edit&search=' + encodeURIComponent(nome));
			const m = j.find((x) => (x.source_url || '').split('/').pop() === a.arquivo_site);
			if (m) achadas[a.arquivo_site] = { id: m.id, url: m.source_url };
		}
		return achadas;
	}

	async function versaoPlugin() {
		const { doc } = await html('/wp-admin/plugins.php?plugin_status=all');
		const linha = doc.querySelector('tr[data-plugin="' + D.plugin.arquivo + '"]');
		if (!linha) return { versao: null, ativo: false };
		const m = (linha.querySelector('.plugin-version-author-uri') || linha).textContent.match(/(\d+\.\d+\.\d+)/);
		return { versao: m ? m[1] : null, ativo: linha.classList.contains('active') };
	}

	// ---------- .htaccess (editor do Rank Math) ----------
	async function lerHtaccess() {
		const { doc } = await html('/wp-admin/admin.php?page=rank-math-options-general');
		const area = doc.querySelector('textarea[name*="htaccess_content"], textarea#htaccess_content');
		if (!area) return { ok: false, motivo: 'o editor de .htaccess do Rank Math não apareceu (Rank Math → Configurações gerais → Editar .htaccess)' };
		const form = area.closest('form');
		if (!form) return { ok: false, motivo: 'o campo do .htaccess não está dentro de um formulário' };
		return { ok: true, conteudo: area.value || area.textContent, form, area };
	}
	async function gravarHtaccess(novo) {
		const h = await lerHtaccess();
		if (!h.ok) falha(h.motivo);
		const fd = new FormData();
		for (const el of h.form.querySelectorAll('input, select, textarea')) {
			if (!el.name || el.disabled) continue;
			if ((el.type === 'checkbox' || el.type === 'radio') && !el.checked && !/htaccess_accept_changes/.test(el.name)) continue;
			if (el.type === 'file' || el.type === 'submit' || el.type === 'button') continue;
			if (el === h.area) fd.append(el.name, novo);
			else if (/htaccess_accept_changes/.test(el.name)) fd.append(el.name, el.value && el.value !== 'off' ? el.value : 'on');
			else if (el.tagName === 'SELECT' && el.multiple) for (const o of el.selectedOptions) fd.append(el.name, o.value);
			else fd.append(el.name, el.value);
		}
		const envio = h.form.querySelector('[type=submit][name]');
		if (envio) fd.append(envio.name, envio.value || '1');
		const destino = new URL(h.form.getAttribute('action') || location.href, location.origin + '/wp-admin/').href;
		const r = await fetch(destino, { method: 'POST', body: fd, credentials: 'same-origin' });
		if (!r.ok) falha('gravar .htaccess -> HTTP ' + r.status);
		const depois = await lerHtaccess();
		if (!depois.ok || normalizarHtaccess(depois.conteudo) !== normalizarHtaccess(novo)) falha('o .htaccess lido depois de gravar não é o enviado');
	}
	async function testesWww() {
		const erros = [];
		const testar = async (rotulo, url, esperado200) => {
			try {
				const r = await fetch(semCache(url), { credentials: 'same-origin', cache: 'no-store' });
				log('  ' + rotulo + ': ' + r.status + (r.redirected ? ' (seguiu redirecionamento até ' + r.url + ')' : ''));
				if (esperado200 && r.status !== 200) erros.push(rotulo + ' deu ' + r.status);
				if (r.status >= 500) erros.push(rotulo + ' deu ' + r.status);
			} catch (e) {
				erros.push(rotulo + ': ' + e.message + ' (laço de redirecionamento ou queda)');
			}
		};
		await testar('home https://', 'https://marketfacil.com.br/', true);
		await testar('cupom /cupons/olist-tiny/', 'https://marketfacil.com.br/cupons/olist-tiny/', true);
		await testar('wp-admin', 'https://marketfacil.com.br/wp-admin/', true);
		try {
			await fetch(semCache('https://www.marketfacil.com.br/'), { mode: 'no-cors', cache: 'no-store' });
			log('  https://www: respondeu sem laço (o número de saltos é conferido pelo node ... conferir)');
		} catch (e) {
			erros.push('https://www: ' + e.message + ' (laço de redirecionamento?)');
		}
		return erros;
	}

	// ---------- arquivos (artes e zips) ----------
	function painel() {
		if (document.getElementById('mf-sem-link')) return;
		const box = document.createElement('div');
		box.id = 'mf-sem-link';
		box.style.cssText = 'position:fixed;right:12px;bottom:12px;z-index:999999;width:520px;max-height:60vh;background:#fff;border:2px solid #2271b1;border-radius:8px;padding:10px;font:12px/1.4 monospace;box-shadow:0 4px 20px #0003;display:flex;flex-direction:column;gap:6px';
		box.innerHTML = '<strong>Marketfacil · sem link</strong><label>Arquivos (28 .webp + 2 .zip de dist/arquivos): <input id="mf-sem-link-arquivos" type="file" multiple accept=".webp,.zip"></label><pre id="mf-sem-link-log" style="overflow:auto;margin:0;white-space:pre-wrap;flex:1"></pre>';
		document.body.appendChild(box);
	}
	async function arquivo(nome) {
		if (EMBUTIDOS && EMBUTIDOS[nome]) {
			const bin = atob(EMBUTIDOS[nome]);
			const u = new Uint8Array(bin.length);
			for (let i = 0; i < bin.length; i++) u[i] = bin.charCodeAt(i);
			return new File([u], nome, { type: nome.endsWith('.zip') ? 'application/zip' : 'image/webp' });
		}
		if (window.MF_ARQUIVOS_BASE) {
			// Servidor local com dist/arquivos (ex.: node wordpress/aplicar-sem-link/servir-arquivos.mjs).
			const r = await fetch(window.MF_ARQUIVOS_BASE.replace(/\/?$/, '/') + encodeURIComponent(nome), { cache: 'no-store' });
			if (!r.ok) falha('arquivo ' + nome + ' -> HTTP ' + r.status + ' em ' + window.MF_ARQUIVOS_BASE);
			return new File([await r.blob()], nome, { type: nome.endsWith('.zip') ? 'application/zip' : 'image/webp' });
		}
		const input = document.getElementById('mf-sem-link-arquivos');
		const f = input && [...input.files].find((x) => x.name === nome);
		if (!f) falha('arquivo ' + nome + ' não foi escolhido no seletor do painel nem está embutido');
		return f;
	}
	async function sha256(file) {
		const h = await crypto.subtle.digest('SHA-256', await file.arrayBuffer());
		return [...new Uint8Array(h)].map((b) => b.toString(16).padStart(2, '0')).join('');
	}
	async function conferirArquivos(plugin = true) {
		const nomes = [...artesDaRodada().map((a) => a.arquivo_site), ...capasDaRodada().map((a) => a.arquivo_site), ...(plugin ? [D.plugin.zip_novo, D.plugin.zip_backup] : [])];
		const faltam = [], errados = [];
		for (const n of nomes) {
			let f;
			try { f = await arquivo(n); } catch (e) { faltam.push(n); continue; }
			if ((await sha256(f)) !== D.hashes[n]) errados.push(n);
		}
		return { faltam, errados };
	}

	// ---------- plugin ----------
	async function enviarPlugin(nomeZip, versaoEsperada) {
		const zip = await arquivo(nomeZip);
		const { doc } = await html('/wp-admin/plugin-install.php?tab=upload');
		const form = doc.querySelector('form.wp-upload-form');
		if (!form) falha('formulário de envio de plugin não encontrado (DISALLOW_FILE_MODS?)');
		const fd = new FormData();
		for (const el of form.querySelectorAll('input[type=hidden]')) fd.append(el.name, el.value);
		fd.append('pluginzip', zip, nomeZip);
		fd.append('install-plugin-submit', 'Instalar agora');
		const passo1 = await html(new URL(form.getAttribute('action'), location.origin + '/wp-admin/').href, { method: 'POST', body: fd });
		const substituir = passo1.doc.querySelector('a.update-from-upload-overwrite');
		if (!substituir) falha('o WordPress não ofereceu "Substituir a versão atual pela enviada": ' + passo1.doc.body.innerText.replace(/\s+/g, ' ').slice(0, 300));
		const passo2 = await html(new URL(substituir.getAttribute('href'), location.origin + '/wp-admin/').href);
		const texto = passo2.doc.body.innerText.replace(/\s+/g, ' ');
		log('  resposta do WordPress: ' + texto.slice(texto.indexOf('Substituindo') >= 0 ? texto.indexOf('Substituindo') : 0).slice(0, 220));
		let v = await versaoPlugin();
		if (!v.ativo) {
			const { doc: lista } = await html('/wp-admin/plugins.php?plugin_status=all');
			const a = lista.querySelector('tr[data-plugin="' + D.plugin.arquivo + '"] .activate a');
			if (a) await html(new URL(a.getAttribute('href'), location.origin + '/wp-admin/').href);
			v = await versaoPlugin();
		}
		if (v.versao !== versaoEsperada || !v.ativo) falha('plugin depois do envio: versão ' + v.versao + ', ativo=' + v.ativo + ' (esperado ' + versaoEsperada + ' ativo)');
		log('  plugin ' + v.versao + ' ativo');
	}

	// ---------- mídia ----------
	async function subirArte(a, existentes) {
		if (existentes[a.arquivo_site]) {
			log('  já existe ' + a.arquivo_site + ' (mídia ' + existentes[a.arquivo_site].id + '), reaproveitada');
			return existentes[a.arquivo_site];
		}
		const f = await arquivo(a.arquivo_site);
		const { j } = await api('/wp/v2/media', {
			method: 'POST',
			corpo: f,
			cabecalhos: { 'Content-Type': 'image/webp', 'Content-Disposition': 'attachment; filename="' + a.arquivo_site + '"' },
		});
		if ((j.source_url || '').split('/').pop() !== a.arquivo_site) falha('o WordPress renomeou ' + a.arquivo_site + ' para ' + j.source_url);
		await api('/wp/v2/media/' + j.id, { method: 'POST', json: { alt_text: a.alt, caption: a.legenda, title: a.titulo || a.alt.split(':')[0] } });
		log('  subiu ' + a.arquivo_site + ' -> mídia ' + j.id);
		return { id: j.id, url: j.source_url };
	}

	// ---------- conferência das 9 páginas ----------
	function varrerLink(doc) {
		const achados = [];
		const urlAttr = new Set(['href', 'src', 'srcset', 'action', 'class', 'id', 'rel', 'style', 'data-copiar']);
		for (const el of doc.querySelectorAll('body *, head meta')) {
			if (el.tagName === 'LINK' || el.tagName === 'STYLE') continue;
			for (const at of el.attributes) {
				if (urlAttr.has(at.name) || ehUrl(at.value)) continue;
				if (temLink(at.value) && !/linkedin/i.test(at.value)) achados.push('<' + el.tagName.toLowerCase() + ' ' + at.name + '>: ' + at.value.slice(0, 120));
			}
		}
		for (const s of doc.querySelectorAll('script[type="application/ld+json"]')) {
			const ver = (o) => {
				if (typeof o === 'string') { if (temLink(o) && !ehUrl(o) && !o.startsWith('#')) achados.push('JSON-LD: ' + o.slice(0, 120)); }
				else if (o && typeof o === 'object') Object.values(o).forEach(ver);
			};
			try { ver(JSON.parse(s.textContent)); } catch (e) { achados.push('JSON-LD inválido'); }
		}
		if (temLink(doc.title)) achados.push('title: ' + doc.title);
		const corpo = doc.body.cloneNode(true);
		corpo.querySelectorAll('script,style').forEach((x) => x.remove());
		for (const m of corpo.textContent.matchAll(/[^.\n]{0,60}link[^.\n]{0,60}/gi)) if (!/linkedin/i.test(m[0])) achados.push('texto: ' + m[0].trim());
		return achados;
	}
	async function conferirPaginas({ ignorarLink = false } = {}) {
		const linhas = [];
		let erros = 0;
		for (const slug of paginasDaRodada()) {
			const url = D.urls[slug];
			const { r, doc } = await html(semCache(url), { cache: 'no-store' });
			const capa = doc.querySelector('img.mf-capa');
			const og = doc.querySelector('meta[property="og:image"]');
			const galeria = doc.querySelectorAll('figure.mf-fx, figure.mf-gfig').length;
			const links = varrerLink(doc);
			const ogOk = og && og.content === D.og[slug];
			const cod = doc.querySelector('#mf-codigo');
			const codOk = !D.codigos[slug] || (cod && cod.textContent.trim() === D.codigos[slug]);
			const ok = r.status === 200 && ogOk && codOk && (ignorarLink || links.length === 0) && galeria === D.imagens[slug];
			if (!ok) erros++;
			linhas.push({ pagina: slug, http: r.status, alt_capa: capa ? capa.alt : '(sem capa)', og_image_intacto: !!ogOk, codigo: cod ? cod.textContent.trim() : '-', galeria: galeria + '/' + D.imagens[slug], link: links.length });
			for (const l of links.slice(0, 8)) log('    ' + slug + ' ainda tem: ' + l);
		}
		console.table(linhas);
		linhas.forEach((l) => log('  ' + l.http + ' ' + l.pagina + ' | alt: ' + l.alt_capa + ' | og:image esperado: ' + l.og_image_intacto + ' | código: ' + l.codigo + ' | galeria: ' + l.galeria + ' | "link": ' + l.link));
		return erros;
	}

	async function limparCache() {
		const { doc } = await html('/wp-admin/');
		const a = doc.querySelector('#wp-admin-bar-litespeed-purge-all a');
		if (!a) { log('  aviso: botão "Purge All" do LiteSpeed não encontrado; limpe o cache à mão'); return; }
		await html(new URL(a.getAttribute('href'), location.origin + '/wp-admin/').href);
		log('  cache do LiteSpeed limpo (Purge All)');
	}

	async function postsComArtesAntigas(paginas) {
		const ids = new Set();
		for (const p of paginas) {
			const { valor } = lerJsonCampo(p.meta.mf_imagens);
			for (const e of valor || []) if (D.artes.find((a) => a.pagina === p.slug && baseArquivo(a.arquivo_antes) === baseArquivo(e.arquivo))) ids.add(e.id);
		}
		const achados = [];
		for (let pag = 1; pag < 20; pag++) {
			const r = await fetch('/wp-json/wp/v2/posts?per_page=100&context=edit&status=publish&page=' + pag, { headers: { 'X-WP-Nonce': await nonce() }, credentials: 'same-origin' });
			if (!r.ok) break;
			const lista = await r.json();
			for (const p of lista) {
				const c = p.content.raw || '';
				const usa = [...ids].filter((id) => c.includes('wp-image-' + id + '"') || c.includes('"id":' + id + ','));
				if (usa.length) achados.push(p.slug + ' (mídias ' + usa.join(', ') + ')');
			}
			if (lista.length < 100) break;
		}
		return achados;
	}

	// ---------- modos ----------
	async function simular({ so = null, plugin = true } = {}) {
		painel();
		SO = so ? [].concat(so) : null;
		log('=== SIMULAÇÃO (nada é gravado) ' + new Date().toISOString() + (SO ? ' só ' + SO.join(', ') : ''));
		const v = await versaoPlugin();
		log('Plugin no ar: ' + v.versao + (v.ativo ? ' (ativo)' : ' (INATIVO)') + ' -> vai para ' + D.plugin.versao_nova);
		const paginas = await lerPaginas();
		const existentes = await midiasExistentes();
		log('Artes: ' + artesDaRodada().length + ' + ' + capasDaRodada().length + ' capa(s) a subir como mídia nova (' + Object.keys(existentes).length + ' já existem e serão reaproveitadas)');
		let restosTotal = 0, campos = 0;
		const planos = {};
		for (const p of paginas) {
			const plano = planejarPagina(p, existentes);
			planos[p.slug] = plano;
			campos += Object.keys(plano.novaMeta).length;
			restosTotal += plano.restos.length;
			log('-- ' + p.tipo + '/' + p.slug + ' (post ' + p.id + '): ' + plano.mudancas.length + ' trocas de texto, ' + plano.trocasImagem.length + ' imagens trocadas, campos alterados: ' + (Object.keys(plano.novaMeta).join(', ') || 'nenhum'));
			for (const m of plano.mudancas) log('   ' + m.onde + ': "' + m.antes.slice(0, 140) + '" -> "' + m.depois.slice(0, 140) + '"');
			for (const t of plano.trocasImagem) log('   imagem ' + t.de + ' -> ' + t.para);
			if (plano.capa) log('   imagem destacada ' + plano.capa.de + ' -> ' + (plano.capa.para > 0 ? plano.capa.para : '(nova)') + ' ' + plano.capa.arquivo);
			for (const x of plano.restos) log('   AINDA COM "link": ' + x.onde + ': ' + x.texto.slice(0, 140));
			if (plano.semCampo.length) log('   campos que o plugin ' + v.versao + ' ainda não registra (' + (plugin ? 'entram depois do envio do plugin ' + D.plugin.versao_nova : 'ficam para quando o plugin ' + D.plugin.versao_nova + ' subir') + '): ' + plano.semCampo.join(', '));
		}
		const arquivos = await conferirArquivos(plugin);
		log('Arquivos: ' + (arquivos.faltam.length ? 'FALTAM ' + arquivos.faltam.length + ' (' + arquivos.faltam.slice(0, 3).join(', ') + '...)' : 'todos presentes') + (arquivos.errados.length ? '; SHA-256 diferente em ' + arquivos.errados.join(', ') : ''));
		const h = await lerHtaccess();
		let htOk = false;
		if (!h.ok) log('.htaccess: ' + h.motivo);
		else {
			const atual = normalizarHtaccess(h.conteudo);
			htOk = atual === normalizarHtaccess(D.htaccess_backup);
			const jaTem = atual.includes(normalizarHtaccess(D.regra_www));
			log('.htaccess: ' + (jaTem ? 'a regra do www JÁ ESTÁ no arquivo' : htOk ? 'idêntico ao backup do repositório; a regra entra no topo (' + D.regra_www.trim().split('\n').length + ' linhas)' : 'DIFERENTE do backup do repositório: a regra do www não será aplicada'));
		}
		const posts = await postsComArtesAntigas(paginas);
		log('Posts do blog que usam artes antigas com "link" (não são alterados por este script): ' + (posts.length ? posts.join('; ') : 'nenhum'));
		log('Conferência atual das páginas:');
		await conferirPaginas({ ignorarLink: !plugin });
		const bloqueios = [];
		if (!v.versao) bloqueios.push('plugin não encontrado');
		if (!plugin && v.versao !== D.plugin.versao_nova) log('Aviso: sem o plugin ' + D.plugin.versao_nova + ', os textos fixos do plugin ' + v.versao + ' ainda têm "link"; esta rodada não conta "link" na conferência.');
		if (restosTotal) bloqueios.push(restosTotal + ' textos ainda com "link" depois das trocas');
		if (arquivos.errados.length) bloqueios.push('arquivos com SHA-256 diferente');
		log('=== FIM DA SIMULAÇÃO: ' + campos + ' campos em ' + paginas.length + ' páginas; ' + (bloqueios.length ? 'BLOQUEIOS: ' + bloqueios.join('; ') : 'nenhum bloqueio') + (arquivos.faltam.length ? ' (escolha os arquivos antes de aplicar)' : ''));
		return { paginas, planos, existentes, htOk, bloqueios, arquivos, saida };
	}

	async function aplicar({ www = true, so = null, plugin = true } = {}) {
		const s = await simular({ so, plugin });
		if (s.bloqueios.length || s.arquivos.faltam.length) falha('simulação com bloqueios ou arquivos faltando; nada foi gravado');
		log('=== APLICAÇÃO ' + new Date().toISOString());
		const h = await lerHtaccess();
		const backup = {
			quando: new Date().toISOString(),
			plugin: await versaoPlugin(),
			htaccess: h.ok ? h.conteudo : null,
			paginas: s.paginas.map((p) => ({ tipo: p.tipo, id: p.id, slug: p.slug, meta: p.meta, featured_media: p.featured_media })),
		};
		try { localStorage.setItem(CHAVE_BACKUP, JSON.stringify(backup)); } catch (e) { log('aviso: localStorage indisponível'); }
		const a = document.createElement('a');
		a.href = URL.createObjectURL(new Blob([JSON.stringify(backup, null, 1)], { type: 'application/json' }));
		a.download = 'backup-sem-link-' + backup.quando.replace(/[:.]/g, '-') + '.json';
		document.body.appendChild(a); a.click(); a.remove();
		window.MF_BACKUP = backup;
		log('1. backup salvo (arquivo baixado, localStorage "' + CHAVE_BACKUP + '" e window.MF_BACKUP)');

		if (plugin) {
			log('2. plugin ' + D.plugin.versao_nova);
			await enviarPlugin(D.plugin.zip_novo, D.plugin.versao_nova);
		} else log('2. plugin: pulado (plugin:false)');

		// Depois do plugin novo, os campos que ele registra passam a existir na REST: relê as páginas.
		if (plugin) s.paginas = await lerPaginas();

		log('3. artes e capas');
		const midias = { ...s.existentes };
		for (const arte of [...artesDaRodada(), ...capasDaRodada()]) midias[arte.arquivo_site] = await subirArte(arte, s.existentes);

		log('4. campos, mf_imagens e imagem destacada');
		for (const p of s.paginas) {
			const plano = planejarPagina(p, midias);
			if (!Object.keys(plano.novaMeta).length && !plano.capa) continue;
			if (plano.restos.length) falha(p.slug + ' ainda teria "link" ou campo faltando: ' + JSON.stringify(plano.restos).slice(0, 200));
			const corpo = { meta: plano.novaMeta };
			if (plano.capa) {
				if (!(plano.capa.para > 0)) falha('capa de ' + p.slug + ' sem mídia');
				corpo.featured_media = plano.capa.para;
			}
			await api('/wp/v2/' + p.tipo + '/' + p.id, { method: 'POST', json: corpo });
			log('  ' + p.slug + ': ' + Object.keys(plano.novaMeta).join(', ') + (plano.capa ? ' + imagem destacada ' + plano.capa.para : ''));
		}

		log('5. cache');
		await limparCache();

		log('6. conferência das páginas');
		const erros = await conferirPaginas({ ignorarLink: !plugin });
		if (erros) log('  ATENÇÃO: ' + erros + ' página(s) com problema; veja acima. Para voltar: await MF.restaurar()');

		if (www) await aplicarWww(s.htOk);
		log('=== FIM. Agora rode no terminal: node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir');
		return saida;
	}

	async function aplicarWww(htOk) {
		log('7. regra do www no .htaccess');
		const h = await lerHtaccess();
		if (!h.ok) { log('  pulado: ' + h.motivo); return; }
		if (normalizarHtaccess(h.conteudo).includes(normalizarHtaccess(D.regra_www))) { log('  pulado: a regra já está no arquivo'); return; }
		if (!htOk || normalizarHtaccess(h.conteudo) !== normalizarHtaccess(D.htaccess_backup)) { log('  pulado: o .htaccess no ar não bate com o backup do repositório'); return; }
		const antes = h.conteudo;
		await gravarHtaccess(D.regra_www.replace(/\s+$/, '') + '\n\n' + antes);
		log('  regra gravada; testando');
		const erros = await testesWww();
		if (erros.length) {
			log('  FALHOU: ' + erros.join('; ') + '. Restaurando o .htaccess anterior agora.');
			await gravarHtaccess(antes);
			const depois = await testesWww();
			log(depois.length ? '  RESTAURADO, MAS AINDA COM ERRO: ' + depois.join('; ') + '. Restaure pelo hPanel com wordpress/backup/htaccess-2026-12-09-antes.txt' : '  restaurado e testado: o site voltou ao normal');
			return;
		}
		log('  ok: sem 500 e sem laço. Saltos 301 conferidos pelo node ... conferir');
	}

	async function restaurar(backup) {
		painel();
		SO = null;
		let b = backup || window.MF_BACKUP;
		if (!b) { try { b = JSON.parse(localStorage.getItem(CHAVE_BACKUP) || 'null'); } catch (e) { /* sem localStorage */ } }
		if (!b) falha('sem backup: passe o JSON baixado, ex. await MF.restaurar(JSON.parse(texto))');
		log('=== RESTAURAÇÃO do backup de ' + b.quando);
		for (const p of b.paginas) {
			const meta = {};
			for (const [k, v] of Object.entries(p.meta)) if (k.startsWith('mf_')) meta[k] = v;
			const corpo = { meta };
			if (p.featured_media) corpo.featured_media = p.featured_media;
			await api('/wp/v2/' + p.tipo + '/' + p.id, { method: 'POST', json: corpo });
			log('  campos de ' + p.slug + ' restaurados' + (p.featured_media ? ' (imagem destacada ' + p.featured_media + ')' : ''));
		}
		if (b.htaccess) {
			const h = await lerHtaccess();
			if (h.ok && normalizarHtaccess(h.conteudo) !== normalizarHtaccess(b.htaccess)) { await gravarHtaccess(b.htaccess); log('  .htaccess restaurado'); }
		}
		const v = await versaoPlugin();
		SO = b.paginas.map((p) => p.slug);
		if (b.plugin && b.plugin.versao && v.versao !== b.plugin.versao && b.plugin.versao !== null) {
			if (b.plugin.versao === D.plugin.versao_backup) await enviarPlugin(D.plugin.zip_backup, D.plugin.versao_backup);
			else log('  plugin: o backup era ' + b.plugin.versao + '; reenvie esse zip à mão');
		}
		await limparCache();
		await conferirPaginas({ ignorarLink: true });
		log('=== RESTAURAÇÃO concluída. As mídias novas ficaram na biblioteca, sem uso.');
		return saida;
	}

	window.MF = { simular, aplicar, restaurar, conferirPaginas, saida, dados: D };
	painel();
	log('MF carregado: await MF.simular() | await MF.aplicar() | await MF.restaurar()');
})();
