#!/usr/bin/env node
// Serve dist/ em http://127.0.0.1:8765/ só para o console do wp-admin de marketfacil.com.br (CORS restrito).
//   node wordpress/aplicar-sem-link/servir-arquivos.mjs
// No console do wp-admin:
//   eval(await (await fetch('http://127.0.0.1:8765/navegador.js')).text());
//   window.MF_ARQUIVOS_BASE = 'http://127.0.0.1:8765/arquivos/';
//   await MF.simular({so:['joompro'], plugin:false})
import { createServer } from 'node:http';
import { readFileSync, existsSync } from 'node:fs';
import { join, dirname, normalize, sep } from 'node:path';
import { fileURLToPath } from 'node:url';

const DIST = join(dirname(fileURLToPath(import.meta.url)), 'dist');
const ORIGEM = 'https://marketfacil.com.br';
const PORTA = Number(process.env.PORTA || 8765);
const TIPOS = { '.js': 'text/javascript; charset=utf-8', '.webp': 'image/webp', '.zip': 'application/zip' };

createServer((req, res) => {
	res.setHeader('Access-Control-Allow-Origin', ORIGEM);
	res.setHeader('Access-Control-Allow-Private-Network', 'true');
	res.setHeader('Cache-Control', 'no-store');
	if (req.method === 'OPTIONS') { res.writeHead(204, { 'Access-Control-Allow-Methods': 'GET', 'Access-Control-Allow-Headers': '*' }); return res.end(); }
	const caminho = normalize(join(DIST, decodeURIComponent(new URL(req.url, 'http://x').pathname)));
	const ext = caminho.slice(caminho.lastIndexOf('.'));
	if (req.method !== 'GET' || !caminho.startsWith(DIST + sep) || !TIPOS[ext] || !existsSync(caminho)) { res.writeHead(404); return res.end(); }
	res.writeHead(200, { 'Content-Type': TIPOS[ext] });
	res.end(readFileSync(caminho));
}).listen(PORTA, '127.0.0.1', () => console.log('servindo ' + DIST + ' em http://127.0.0.1:' + PORTA + '/'));
