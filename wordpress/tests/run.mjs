// Uso: node run.mjs <pasta wordpress do repo> <script relativo a /w> [pasta do Marketfacil Cursos]
import { PHP } from '@php-wasm/universal';
import { loadNodeRuntime, createNodeFsMountHandler } from '@php-wasm/node';
const [w, script, c] = process.argv.slice(2);
const php = new PHP(await loadNodeRuntime('8.3', { emscriptenOptions: { processId: 1 } }));
php.mkdir('/w'); await php.mount('/w', createNodeFsMountHandler(w));
if (c) { php.mkdir('/c'); await php.mount('/c', createNodeFsMountHandler(c)); }
const r = await php.runStream({ scriptPath: '/w/' + script });
process.stdout.write(await r.stdoutText); process.stderr.write(await r.stderrText);
process.exit((await r.exitCode) || 0);
