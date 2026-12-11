#!/usr/bin/env node
// Aplicação "sem link" + regra do www (LUC-588), com a JoomPro com cupom MARKETFACIL10. Leia LEIA-ME.md nesta pasta.
//   node wordpress/aplicar-sem-link/aplicar-sem-link.mjs montar          gera dist/ (script do navegador + 30 arquivos)
//   node wordpress/aplicar-sem-link/aplicar-sem-link.mjs simular-local   simulação offline sobre wordpress/conteudo/cupons.json
//   node wordpress/aplicar-sem-link/aplicar-sem-link.mjs conferir        confere no ar: saltos do www, 9 páginas, wp-admin
//   node wordpress/aplicar-sem-link/aplicar-sem-link.mjs espelho <json>  cupons.json como fica depois da aplicação (para o teste local)
//   node wordpress/aplicar-sem-link/aplicar-sem-link.mjs varrer-local <pasta>  procura "link" no HTML renderizado pelo teste local
import { createHash } from 'node:crypto';
import { copyFileSync, existsSync, mkdirSync, readFileSync, readdirSync, writeFileSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const AQUI = dirname(fileURLToPath(import.meta.url));
const RAIZ = join(AQUI, '..', '..');
const ARTES = join(RAIZ, 'wordpress', 'conteudo', 'artes-sem-link');
const ARTES_PCT = join(RAIZ, 'wordpress', 'conteudo', 'artes-cupom-percentual');
const DIST = join(AQUI, 'dist');
const ler = (p) => readFileSync(p, 'utf8');
const lerJson = (p) => JSON.parse(ler(p));
const sha = (buf) => createHash('sha256').update(buf).digest('hex');

const ESPERADO = lerJson(join(AQUI, 'esperado.json'));
const TROCAS = lerJson(join(AQUI, 'trocas.json'));
// JoomPro (10%) e Jodda.ia (30% por 3 meses), 10/12/2026: as 12 artes de cada uma saem de artes-cupom-percentual (-v5),
// e os campos (e a capa da JoomPro) de substituir.json. As outras páginas usam as -v4 de artes-sem-link.
const SUBST = lerJson(join(AQUI, 'substituir.json'));
const PCT = lerJson(join(ARTES_PCT, 'manifesto.json'));
const PAGINAS_PCT = new Set(PCT.map((a) => a.pagina));
const MANIFESTO = [
	...lerJson(join(ARTES, 'manifesto.json')).filter((a) => !PAGINAS_PCT.has(a.pagina)).map((a) => ({ ...a, pasta: join(ARTES, 'saida') })),
	...PCT.map((a) => ({ ...a, pasta: join(ARTES_PCT, 'saida') })),
];
const SUBSTITUIR = Object.fromEntries(Object.entries(SUBST).filter(([k]) => !k.startsWith('_')));
const CODIGOS = Object.fromEntries(ESPERADO.paginas.filter((p) => p.codigo).map((p) => [p.slug, p.codigo]));

function dados() {
	return {
		paginas: ESPERADO.paginas.map((p) => p.slug),
		urls: Object.fromEntries(ESPERADO.paginas.map((p) => [p.slug, p.url])),
		og: Object.fromEntries(ESPERADO.paginas.map((p) => [p.slug, p.og_image])),
		imagens: Object.fromEntries(ESPERADO.paginas.map((p) => [p.slug, p.imagens])),
		plugin: ESPERADO.plugin,
		trocas: TROCAS.trocas,
		pular_campos: TROCAS.pular_campos,
		artes: MANIFESTO.map(({ pasta, ...a }) => a),
		substituir: Object.fromEntries(Object.entries(SUBSTITUIR).map(([s, x]) => [s, { meta: x.meta, capa: x.capa && { arquivo: x.capa.arquivo, alt: x.capa.alt, legenda: x.capa.legenda, titulo: x.capa.titulo } }])),
		codigos: CODIGOS,
		htaccess_backup: ler(join(RAIZ, 'wordpress', 'backup', 'htaccess-2026-12-09-antes.txt')),
		regra_www: ler(join(AQUI, 'regra-www.txt')),
		hashes: {},
	};
}

function arquivosFonte() {
	const lista = MANIFESTO.map((a) => ({ nome: a.arquivo_site, de: join(a.pasta, a.arquivo) }));
	for (const x of Object.values(SUBSTITUIR)) if (x.capa) lista.push({ nome: x.capa.arquivo, de: join(RAIZ, x.capa.de) });
	lista.push({ nome: ESPERADO.plugin.zip_novo, de: join(AQUI, 'zips', ESPERADO.plugin.zip_novo) });
	lista.push({ nome: ESPERADO.plugin.zip_backup, de: join(AQUI, 'zips', ESPERADO.plugin.zip_backup) });
	return lista;
}

function montar() {
	const D = dados();
	mkdirSync(join(DIST, 'arquivos'), { recursive: true });
	const embutidos = {};
	for (const f of arquivosFonte()) {
		if (!existsSync(f.de)) throw new Error('falta ' + f.de + ' (rode wordpress/conteudo/artes-sem-link/gerar.py)');
		const buf = readFileSync(f.de);
		D.hashes[f.nome] = sha(buf);
		copyFileSync(f.de, join(DIST, 'arquivos', f.nome));
		embutidos[f.nome] = buf.toString('base64');
	}
	const modelo = ler(join(AQUI, 'navegador.template.js'));
	const comDados = modelo.replace('/*__DADOS__*/ null', () => JSON.stringify(D));
	writeFileSync(join(DIST, 'navegador.js'), comDados);
	writeFileSync(join(DIST, 'navegador-completo.js'), comDados.replace('/*__ARQUIVOS__*/ null', () => JSON.stringify(embutidos)));
	console.log('dist/navegador.js (' + Math.round(comDados.length / 1024) + ' KB, arquivos pelo seletor)');
	console.log('dist/navegador-completo.js (com os ' + Object.keys(embutidos).length + ' arquivos embutidos)');
	console.log('dist/arquivos/: ' + readdirSync(join(DIST, 'arquivos')).length + ' arquivos');
}

// ---------- simulação offline ----------
const trocar = (s) => TROCAS.trocas.reduce((acc, [a, b]) => acc.split(a).join(b), s);
const baseArquivo = (a) => String(a || '').replace(/\.webp$/i, '').replace(/-v\d+$/i, '').replace(/-resumo$/i, '');

function simularLocal() {
	const cupons = lerJson(join(RAIZ, 'wordpress', 'conteudo', 'cupons.json'));
	let mud = 0, imgs = 0, restos = 0;
	console.log('=== SIMULAÇÃO OFFLINE sobre wordpress/conteudo/cupons.json (espelho dos campos publicados) ===');
	for (const c of cupons) {
		const linhas = [];
		const walk = (v, onde) => {
			if (typeof v === 'string') {
				if (/^https?:\/\//.test(v)) return v;
				const n = trocar(v);
				if (n !== v) { mud++; linhas.push('   ' + onde + ': "' + v.slice(0, 130) + '" -> "' + n.slice(0, 130) + '"'); }
				if (/link/i.test(n)) { restos++; linhas.push('   AINDA COM "link": ' + onde + ': ' + n.slice(0, 130)); }
				return n;
			}
			if (Array.isArray(v)) return v.map((x, i) => walk(x, onde + '[' + i + ']'));
			if (v && typeof v === 'object') return Object.fromEntries(Object.entries(v).map(([k, x]) => [k, walk(x, onde + '.' + k)]));
			return v;
		};
		const sub = SUBSTITUIR[c.slug];
		if (sub) {
			for (const [k, v] of Object.entries(sub.meta)) {
				const antes = JSON.stringify(c.meta[k] === undefined ? '' : c.meta[k]);
				const depois = JSON.stringify(v);
				if (antes !== depois) { mud++; linhas.push('   ' + k + ' (substituído): ' + antes.slice(0, 90) + ' -> ' + depois.slice(0, 130)); }
				if (/link/i.test(depois.replace(/href=\\"[^"\\]*\\"/g, ''))) { restos++; linhas.push('   AINDA COM "link": ' + k); }
			}
			if (sub.capa) linhas.push('   imagem destacada -> (nova) ' + sub.capa.arquivo + ' | alt: ' + sub.capa.alt);
		}
		for (const [k, v] of Object.entries(c.meta)) {
			if (TROCAS.pular_campos.includes(k)) continue;
			if (sub && k in sub.meta) continue;
			if (k === 'mf_imagens') {
				v.forEach((e, i) => {
					const arte = MANIFESTO.find((a) => a.pagina === c.slug && baseArquivo(a.arquivo_antes) === baseArquivo(e.arquivo));
					if (arte) { imgs++; linhas.push('   imagem ' + e.id + ' ' + e.arquivo + ' -> (nova) ' + arte.arquivo_site + ' | alt: ' + arte.alt); }
					else { walk(e.alt, k + '[' + i + '].alt'); walk(e.legenda, k + '[' + i + '].legenda'); }
				});
			} else walk(v, k);
		}
		console.log('-- ' + c.slug + ': ' + linhas.filter((l) => l.includes('->')).length + ' mudanças');
		linhas.forEach((l) => console.log(l));
	}
	const semUso = MANIFESTO.filter((a) => !cupons.find((c) => c.slug === a.pagina && c.meta.mf_imagens.find((e) => baseArquivo(e.arquivo) === baseArquivo(a.arquivo_antes))));
	console.log('=== ' + mud + ' trocas de texto, ' + imgs + ' imagens trocadas de ' + MANIFESTO.length + ' artes novas, ' + restos + ' textos ainda com "link"' + (semUso.length ? ', artes sem lugar no mf_imagens: ' + semUso.map((a) => a.arquivo).join(', ') : ''));
	return restos === 0 && semUso.length === 0 && imgs === MANIFESTO.length;
}

// ---------- espelho local (estado esperado depois da aplicação) e varredura do HTML renderizado ----------
function espelho(destino) {
	const cupons = lerJson(join(RAIZ, 'wordpress', 'conteudo', 'cupons.json'));
	const walk = (v) => {
		if (typeof v === 'string') return /^https?:\/\//.test(v) ? v : trocar(v);
		if (Array.isArray(v)) return v.map(walk);
		if (v && typeof v === 'object') return Object.fromEntries(Object.entries(v).map(([k, x]) => [k, walk(x)]));
		return v;
	};
	for (const c of cupons) {
		const sub = SUBSTITUIR[c.slug];
		for (const [k, v] of Object.entries(c.meta)) {
			if (TROCAS.pular_campos.includes(k) || (sub && k in sub.meta)) continue;
			if (k === 'mf_imagens') {
				c.meta[k] = v.map((e) => {
					const arte = MANIFESTO.find((a) => a.pagina === c.slug && baseArquivo(a.arquivo_antes) === baseArquivo(e.arquivo));
					return arte ? { ...e, alt: arte.alt, legenda: arte.legenda, arquivo: arte.arquivo_site, w: arte.largura, h: arte.altura } : { ...e, alt: walk(e.alt || ''), legenda: walk(e.legenda || '') };
				});
			} else c.meta[k] = walk(v);
		}
		if (sub) Object.assign(c.meta, sub.meta);
	}
	writeFileSync(destino, JSON.stringify(cupons, null, 2));
	console.log('espelho gravado em ' + destino + ' (' + cupons.length + ' páginas)');
}

function varrerLocal(pasta) {
	let falhas = 0;
	const arquivos = [];
	const andar = (d) => readdirSync(d, { withFileTypes: true }).forEach((e) => (e.isDirectory() ? andar(join(d, e.name)) : e.name === 'index.html' && arquivos.push(join(d, e.name))));
	andar(pasta);
	for (const f of arquivos) {
		const achados = varrerLink(ler(f));
		if (achados.length) falhas++;
		console.log((achados.length ? 'FALHA' : 'ok   ') + ' ' + f.slice(pasta.length) + ' "link": ' + achados.length);
		achados.slice(0, 8).forEach((l) => console.log('        ' + l));
	}
	console.log(falhas ? '=== ' + falhas + ' página(s) com "link"' : '=== ' + arquivos.length + ' páginas sem "link"');
	return falhas === 0;
}

// ---------- conferência por HTTP ----------
async function saltos(url) {
	const cadeia = [];
	let atual = url;
	for (let i = 0; i < 6; i++) {
		const r = await fetch(atual, { redirect: 'manual', headers: { 'user-agent': 'Mozilla/5.0 (conferencia marketfacil)', 'cache-control': 'no-cache' } });
		const loc = r.headers.get('location');
		cadeia.push({ status: r.status, url: atual, location: loc });
		if (r.status >= 300 && r.status < 400 && loc) atual = new URL(loc, atual).href;
		else break;
	}
	return cadeia;
}

function varrerLink(h) {
	const achados = [];
	const semScripts = h.replace(/<script(?![^>]*ld\+json)[\s\S]*?<\/script>/gi, '').replace(/<style[\s\S]*?<\/style>/gi, '');
	for (const m of semScripts.matchAll(/\s(alt|title|content|aria-label|placeholder)="([^"]*)"/gi)) {
		if (/link/i.test(m[2]) && !/^https?:/i.test(m[2]) && !/linkedin/i.test(m[2])) achados.push(m[1] + ': ' + m[2].slice(0, 100));
	}
	for (const m of semScripts.matchAll(/<script[^>]*ld\+json[^>]*>([\s\S]*?)<\/script>/gi)) {
		const ver = (o) => {
			if (typeof o === 'string') { if (/link/i.test(o) && !/^https?:|^#/.test(o)) achados.push('JSON-LD: ' + o.slice(0, 100)); }
			else if (o && typeof o === 'object') Object.values(o).forEach(ver);
		};
		try { ver(JSON.parse(m[1])); } catch { achados.push('JSON-LD inválido'); }
	}
	const texto = semScripts.replace(/<script[\s\S]*?<\/script>/gi, '').replace(/<[^>]+>/g, ' ').replace(/&[a-z#0-9]+;/gi, ' ');
	for (const m of texto.matchAll(/[^.\n]{0,50}link[^.\n]{0,50}/gi)) if (!/linkedin/i.test(m[0])) achados.push('texto: ' + m[0].replace(/\s+/g, ' ').trim());
	return achados;
}

async function conferir() {
	let falhas = 0;
	console.log('=== CONFERÊNCIA NO AR ' + new Date().toISOString() + ' ===');
	console.log('-- regra do www (máximo 1 salto 301, destino final 200)');
	const variantes = ['http://www.marketfacil.com.br/', 'https://www.marketfacil.com.br/', 'http://marketfacil.com.br/', 'https://marketfacil.com.br/', 'http://www.marketfacil.com.br/cupons/olist-tiny/', 'https://marketfacil.com.br/cupons/olist-tiny/'];
	for (const v of variantes) {
		const c = await saltos(v);
		const redirs = c.filter((x) => x.status >= 300 && x.status < 400);
		const final = c[c.length - 1];
		const ok = redirs.length <= 1 && redirs.every((x) => x.status === 301) && final.status === 200;
		if (!ok) falhas++;
		console.log((ok ? 'ok   ' : 'FALHA') + ' ' + v + ' : ' + c.map((x) => x.status + (x.location ? ' Location: ' + x.location : '')).join(' -> '));
	}
	const adm = await saltos('https://marketfacil.com.br/wp-admin/');
	const admOk = adm[adm.length - 1].status === 200 && adm.length <= 3;
	if (!admOk) falhas++;
	console.log((admOk ? 'ok   ' : 'FALHA') + ' wp-admin (sem sessão vai ao login) : ' + adm.map((x) => x.status + (x.location ? ' Location: ' + x.location : '')).join(' -> '));
	console.log('-- 9 páginas');
	for (const p of ESPERADO.paginas) {
		const r = await fetch(p.url + '?mfnc=' + Date.now(), { headers: { 'user-agent': 'Mozilla/5.0 (conferencia marketfacil)' } });
		const h = await r.text();
		const alt = (h.match(/<img[^>]*class="mf-capa"[^>]*>/) || [''])[0].match(/alt="([^"]*)"/);
		const og = (h.match(/<meta property="og:image" content="([^"]*)"/) || [])[1];
		const imagens = (h.match(/<figure class="mf-(fx|gfig)"/g) || []).length;
		const links = varrerLink(h);
		const cod = (h.match(/<code id="mf-codigo">([^<]*)<\/code>/) || [])[1];
		const codOk = !p.codigo || cod === p.codigo;
		const ok = r.status === 200 && og === p.og_image && imagens === p.imagens && links.length === 0 && codOk;
		if (!ok) falhas++;
		console.log((ok ? 'ok   ' : 'FALHA') + ' ' + r.status + ' ' + p.slug + ' | alt: ' + (alt ? alt[1] : '(sem capa)') + ' | og:image ' + (og === p.og_image ? 'esperado' : 'DIFERENTE: ' + og) + (p.codigo ? ' | código ' + (codOk ? p.codigo : 'FALTANDO (' + cod + ')') : '') + ' | imagens ' + imagens + '/' + p.imagens + ' | "link": ' + links.length);
		links.slice(0, 5).forEach((l) => console.log('        ' + l));
	}
	console.log(falhas ? '=== ' + falhas + ' FALHA(S). Se for o www: no console do wp-admin, await MF.restaurar() volta o .htaccess (ou restaure pelo hPanel com wordpress/backup/htaccess-2026-12-09-antes.txt).' : '=== TUDO OK');
	process.exitCode = falhas ? 1 : 0;
}

const cmd = process.argv[2];
if (cmd === 'montar') montar();
else if (cmd === 'simular-local') process.exitCode = simularLocal() ? 0 : 1;
else if (cmd === 'conferir') await conferir();
else if (cmd === 'espelho') espelho(process.argv[3]);
else if (cmd === 'varrer-local') process.exitCode = varrerLocal(process.argv[3]) ? 0 : 1;
else console.log('uso: node wordpress/aplicar-sem-link/aplicar-sem-link.mjs montar | simular-local | conferir | espelho <arquivo.json> | varrer-local <pasta>');
