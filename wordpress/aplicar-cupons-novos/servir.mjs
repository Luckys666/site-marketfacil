#!/usr/bin/env node
// Serve, só para o console do wp-admin de marketfacil.com.br (CORS restrito), os arquivos de
// /cupons/bling/ e /cupons/olist-envios/: navegador.js, paginas.json, manifesto das artes e os .webp.
//   node wordpress/aplicar-cupons-novos/servir.mjs
// No console do wp-admin:
//   eval(await (await fetch('http://127.0.0.1:8766/navegador.js')).text()); await MFN.simular()
import { createServer } from 'node:http';
import { readFileSync, existsSync } from 'node:fs';
import { join, dirname, basename } from 'node:path';
import { fileURLToPath } from 'node:url';

const AQUI = dirname(fileURLToPath(import.meta.url));
const CONTEUDO = join(AQUI, '..', 'conteudo');
const ORIGEM = 'https://marketfacil.com.br';
const PORTA = Number(process.env.PORTA || 8766);
const ARQUIVOS = {
	'/navegador.js': [join(AQUI, 'navegador.js'), 'text/javascript; charset=utf-8'],
	'/paginas.json': [join(CONTEUDO, 'cupons-novos', 'paginas.json'), 'application/json; charset=utf-8'],
	'/manifesto.json': [join(CONTEUDO, 'artes-bling-envios', 'manifesto.json'), 'application/json; charset=utf-8'],
	'/links-blocos.json': [join(AQUI, 'links-blocos.json'), 'application/json; charset=utf-8'],
};
const PASTAS_ARTE = [join(CONTEUDO, 'artes-v3'), join(CONTEUDO, 'artes-bling-envios', 'saida')];

createServer((req, res) => {
	res.setHeader('Access-Control-Allow-Origin', ORIGEM);
	res.setHeader('Access-Control-Allow-Private-Network', 'true');
	res.setHeader('Cache-Control', 'no-store');
	if (req.method === 'OPTIONS') { res.writeHead(204, { 'Access-Control-Allow-Methods': 'GET', 'Access-Control-Allow-Headers': '*' }); return res.end(); }
	const caminho = decodeURIComponent(new URL(req.url, 'http://x').pathname);
	let alvo = ARQUIVOS[caminho];
	if (!alvo && /^\/arte\/[a-z0-9-]+\.webp$/.test(caminho)) {
		const nome = basename(caminho);
		const achado = PASTAS_ARTE.map((p) => join(p, nome)).find(existsSync);
		if (achado) alvo = [achado, 'image/webp'];
	}
	if (req.method !== 'GET' || !alvo || !existsSync(alvo[0])) { res.writeHead(404); return res.end(); }
	res.writeHead(200, { 'Content-Type': alvo[1] });
	res.end(readFileSync(alvo[0]));
}).listen(PORTA, '127.0.0.1', () => console.log('servindo em http://127.0.0.1:' + PORTA + '/'));
