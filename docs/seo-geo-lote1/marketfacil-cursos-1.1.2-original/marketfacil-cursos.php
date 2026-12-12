<?php
/**
 * Plugin Name: Marketfacil Cursos e Especialistas
 * Description: Página do curso Ads Fácil (/cursos/ads-facil/), página "O Ads Fácil é bom?", hub /cursos/, páginas de especialista do Lucas Sertori e da Adriana de Lima (/autor/...) com modelo leve próprio e JSON-LD (Course, ProfilePage, FAQPage), o bloco do curso nos posts de Mercado Livre Ads, a página /membros/ (escolha do curso para o aluno entrar), os botões Membros e App do menu e dois ajustes de SEO (canonical das páginas 2+ da categoria Mercado Livre e Open Graph sem duplicata). Separado do plugin Marketfacil Cupons.
 * Version: 1.1.2
 * Author: Marketfacil
 * Requires PHP: 7.4
 * License: Proprietário
 *
 * As páginas /cursos/, /cursos/ads-facil/ e /cursos/ads-facil-e-bom/ são páginas comuns do WordPress
 * (entram sozinhas no page-sitemap do Rank Math). Este plugin troca só a saída delas e a das duas
 * páginas de autor. Desativar o plugin devolve tudo ao tema, sem perder nada.
 *
 * 1.1.0 (10/12/2026, item 12 do Lucas: "o menu do site ficou feio depois dessas últimas coisas que
 * colocamos nele. arrume."): o cabeçalho destas páginas lê o menu "Menu Principal" do WordPress, igual
 * ao do tema; botões Membros e App redesenhados (também no tema); página /membros/ com noindex.
 * 1.1.1: ícone dos botões visível no tema (a regra .underline-effect a::before do Zento escondia).
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'MFCS_VERSION' ) ) {
	return;
}
define( 'MFCS_VERSION', '1.1.2' );
define( 'MFCS_CONFERIDO', '2026-12-10' );

/* ------------------------------------------------------------------ */
/* Moldura visual: cópia do Marketfacil Cupons 1.5.x (mesmo visual)    */
/* ------------------------------------------------------------------ */

function mfcs_fonte_url() {
	return apply_filters( 'mfcs_fonte_url', 'https://fonts.gstatic.com/s/urbanist/v18/L0x-DF02iFML4hGCyMqlbS0.woff2' );
}

function mfcs_logo_site() {
	return apply_filters( 'mfcs_logo_site', 'https://marketfacil.com.br/wp-content/uploads/2024/04/logo-marketfacil.webp' );
}

/** Ícones em SVG inline (sem requisição extra). */
function mfcs_svg( $nome ) {
	$traco = array(
		'seta'    => '<path d="M7 17 17 7M8.5 7H17v8.5"/>',
		'copiar'  => '<rect x="9" y="9" width="11" height="11" rx="2.5"/><path d="M5 15V6.5A2.5 2.5 0 0 1 7.5 4H15"/>',
		'check'   => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'busca'   => '<path d="m20 20-4.05-4.05m0 0a7 7 0 1 0-9.9-9.9 7 7 0 0 0 9.9 9.9z"/>',
		'escudo'  => '<path d="M12 3 5 6v5.5c0 4.3 3 8 7 9.5 4-1.5 7-5.2 7-9.5V6z"/><path d="m9 12 2 2 4-4"/>',
		'relogio' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
		'livro'   => '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 0 6.5 23H20v-5"/>',
	);
	$cheio = array(
		'menu'   => '<path d="M8.2 3.2a5.9 5.9 0 0 0-2.7 0 3.1 3.1 0 0 0-2.3 2.3 5.9 5.9 0 0 0 0 2.7 3.1 3.1 0 0 0 2.3 2.3 5.9 5.9 0 0 0 2.7 0 3.1 3.1 0 0 0 2.3-2.3 5.9 5.9 0 0 0 0-2.7 3.1 3.1 0 0 0-2.3-2.3Zm0 10.3a5.9 5.9 0 0 0-2.7 0 3.1 3.1 0 0 0-2.3 2.3 5.9 5.9 0 0 0 0 2.7 3.1 3.1 0 0 0 2.3 2.3 5.9 5.9 0 0 0 2.7 0 3.1 3.1 0 0 0 2.3-2.3 5.9 5.9 0 0 0 0-2.7 3.1 3.1 0 0 0-2.3-2.3Zm10.3-10.3a5.9 5.9 0 0 0-2.7 0 3.1 3.1 0 0 0-2.3 2.3 5.9 5.9 0 0 0 0 2.7 3.1 3.1 0 0 0 2.3 2.3 5.9 5.9 0 0 0 2.7 0 3.1 3.1 0 0 0 2.3-2.3 5.9 5.9 0 0 0 0-2.7 3.1 3.1 0 0 0-2.3-2.3Zm0 10.3a5.9 5.9 0 0 0-2.7 0 3.1 3.1 0 0 0-2.3 2.3 5.9 5.9 0 0 0 0 2.7 3.1 3.1 0 0 0 2.3 2.3 5.9 5.9 0 0 0 2.7 0 3.1 3.1 0 0 0 2.3-2.3 5.9 5.9 0 0 0 0-2.7 3.1 3.1 0 0 0-2.3-2.3Z"/>',
		'brilho' => '<path d="M10 2.5c.6 4.6 2.6 6.9 8.5 8.5-5.9 1.6-7.9 3.9-8.5 8.5-.6-4.6-2.6-6.9-8.5-8.5C7.4 9.4 9.4 7.1 10 2.5Zm9-1c.3 1.9 1.1 2.8 3.5 3.5-2.4.7-3.2 1.6-3.5 3.5-.3-1.9-1.1-2.8-3.5-3.5 2.4-.7 3.2-1.6 3.5-3.5Z"/>',
		'youtube'   => '<path d="M21.8 8s-.2-1.4-.8-2c-.8-.8-1.6-.8-2-.8C16.2 5 12 5 12 5s-4.2 0-7 .2c-.4 0-1.2 0-2 .8-.6.6-.8 2-.8 2S2 9.6 2 11.2v1.5c0 1.6.2 3.2.2 3.2s.2 1.4.8 2c.8.8 1.8.8 2.2.9 1.6.1 6.8.2 6.8.2s4.2 0 7-.2c.4 0 1.2-.1 2-.9.6-.6.8-2 .8-2s.2-1.6.2-3.2v-1.5C22 9.6 21.8 8 21.8 8ZM9.9 14.6V9l5.4 2.8-5.4 2.8Z"/>',
		'instagram' => '<path d="M12 4.6c2.4 0 2.7 0 3.6.1.9 0 1.4.2 1.7.3.4.2.7.4 1 .7.3.3.5.6.7 1 .1.3.3.8.3 1.7.1.9.1 1.2.1 3.6s0 2.7-.1 3.6c0 .9-.2 1.4-.3 1.7-.2.4-.4.7-.7 1-.3.3-.6.5-1 .7-.3.1-.8.3-1.7.3-.9.1-1.2.1-3.6.1s-2.7 0-3.6-.1c-.9 0-1.4-.2-1.7-.3-.4-.2-.7-.4-1-.7-.3-.3-.5-.6-.7-1-.1-.3-.3-.8-.3-1.7-.1-.9-.1-1.2-.1-3.6s0-2.7.1-3.6c0-.9.2-1.4.3-1.7.2-.4.4-.7.7-1 .3-.3.6-.5 1-.7.3-.1.8-.3 1.7-.3.9-.1 1.2-.1 3.6-.1M12 3c-2.4 0-2.8 0-3.7.1-1 0-1.6.2-2.2.4-.6.2-1.1.5-1.6 1s-.8 1-1 1.6c-.2.6-.4 1.2-.4 2.2C3 9.2 3 9.6 3 12s0 2.8.1 3.7c0 1 .2 1.6.4 2.2.2.6.5 1.1 1 1.6s1 .8 1.6 1c.6.2 1.2.4 2.2.4.9.1 1.3.1 3.7.1s2.8 0 3.7-.1c1 0 1.6-.2 2.2-.4.6-.2 1.1-.5 1.6-1s.8-1 1-1.6c.2-.6.4-1.2.4-2.2.1-.9.1-1.3.1-3.7s0-2.8-.1-3.7c0-1-.2-1.6-.4-2.2-.2-.6-.5-1.1-1-1.6s-1-.8-1.6-1c-.6-.2-1.2-.4-2.2-.4C14.8 3 14.4 3 12 3Zm0 4.4a4.6 4.6 0 1 0 0 9.2 4.6 4.6 0 0 0 0-9.2Zm0 7.6a3 3 0 1 1 0-6 3 3 0 0 1 0 6Zm4.8-8.9a1.1 1.1 0 1 0 0 2.2 1.1 1.1 0 0 0 0-2.2Z"/>',
		'facebook'  => '<path d="M12 2C6.5 2 2 6.5 2 12c0 5 3.7 9.1 8.4 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.3v7C18.3 21.1 22 17 22 12c0-5.5-4.5-10-10-10Z"/>',
		'linkedin'  => '<path d="M19.7 3H4.3C3.6 3 3 3.6 3 4.3v15.4c0 .7.6 1.3 1.3 1.3h15.4c.7 0 1.3-.6 1.3-1.3V4.3c0-.7-.6-1.3-1.3-1.3ZM8.3 18.3H5.7V9.7h2.6v8.6ZM7 8.6a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3Zm11.3 9.7h-2.6v-4.2c0-1 0-2.3-1.4-2.3s-1.6 1.1-1.6 2.2v4.3H10V9.7h2.5v1.2c.4-.7 1.2-1.4 2.5-1.4 2.7 0 3.2 1.8 3.2 4.1v4.7Z"/>',
	);
	if ( isset( $traco[ $nome ] ) ) {
		return '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $traco[ $nome ] . '</svg>';
	}
	if ( isset( $cheio[ $nome ] ) ) {
		return '<svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true" focusable="false">' . $cheio[ $nome ] . '</svg>';
	}
	return '';
}

function mfcs_css() {
	$estrela = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M10 2.5c.6 4.6 2.6 6.9 8.5 8.5-5.9 1.6-7.9 3.9-8.5 8.5-.6-4.6-2.6-6.9-8.5-8.5C7.4 9.4 9.4 7.1 10 2.5Zm9-1c.3 1.9 1.1 2.8 3.5 3.5-2.4.7-3.2 1.6-3.5 3.5-.3-1.9-1.1-2.8-3.5-3.5 2.4-.7 3.2-1.6 3.5-3.5Z'/%3E%3C/svg%3E\")";
	$check   = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230E8A50' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m5 12.5 4.5 4.5L19 7.5'/%3E%3C/svg%3E\")";
	$xis     = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23C21A80' stroke-width='3.2' stroke-linecap='round'%3E%3Cpath d='M7 7l10 10M17 7 7 17'/%3E%3C/svg%3E\")";
	$mais    = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236A4EE9' stroke-width='3' stroke-linecap='round'%3E%3Cpath d='M12 5v14M5 12h14'/%3E%3C/svg%3E\")";
	$css = array(
		'@font-face{font-family:Urbanist;font-style:normal;font-weight:500 800;font-display:swap;src:url(' . mfcs_fonte_url() . ') format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}',
		// Paleta do tema Zento do site (variáveis --epcl-*).
		':root{--bg:#FAF8FF;--tx:#282424;--mu:#4D6385;--bd:#E9E8FF;--bd2:#D6CFFF;--bx:#fff;--ac:#6A4EE9;--acd:#5136D6;--acl:#F2EFFF;--pk:#FF2AAC;--ok:#0A6B3E;--okb:#E5F6EC;--wa:#7A4F00;--wab:#FFF4D9;'
			. '--sh:0 2px 5px rgba(0,0,0,.03);--shm:0 8px 16px -4px rgba(0,0,0,.1);--shc:0 28px 56px -28px rgba(106,78,233,.42),0 2px 6px rgba(40,36,36,.04);'
			. '--ft:Urbanist,"Segoe UI",system-ui,sans-serif;--fb:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Arial,sans-serif}',
		'*{box-sizing:border-box}html{-webkit-text-size-adjust:100%}',
		'body{margin:0;background:var(--bg);color:var(--tx);font:16px/1.75 var(--fb)}',
		'img,svg{max-width:100%}a{color:var(--ac);text-underline-offset:3px}a:hover{color:var(--acd)}',
		'a:focus-visible,button:focus-visible,summary:focus-visible,input:focus-visible{outline:3px solid var(--bd2);outline-offset:2px}',
		'h1,h2,h3{font-family:var(--ft);color:var(--tx);line-height:1.2;letter-spacing:-.01em}',
		'.mf-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}',
		'.mf-w{max-width:780px;margin:0 auto;padding:0 16px}',
		// Header no formato do tema: barra branca arredondada, logo, menu e botões roxos.
		'.mf-hd{padding:12px 12px 0;position:relative;z-index:20}',
		'.mf-hd-in{max-width:1190px;margin:0 auto;position:relative;display:flex;align-items:center;gap:8px;min-height:66px;padding:8px 10px;background:var(--bx);border:1px solid var(--bd);border-radius:100px;box-shadow:var(--sh)}',
		'.mf-logo{display:block;line-height:0;margin:0 auto;transition:transform .3s}.mf-logo:hover{transform:translateY(-2px)}.mf-logo img{display:block;width:150px;height:30px}',
		'.mf-hd details>summary{list-style:none}.mf-hd details>summary::-webkit-details-marker{display:none}',
		'.mf-ic{display:grid;place-items:center;width:46px;height:46px;border-radius:50%;cursor:pointer;color:var(--tx);transition:background .2s,color .2s}.mf-ic:hover,details[open]>.mf-ic{background:var(--acl);color:var(--ac)}.mf-ic svg{width:26px;height:26px}',
		'.mf-busca .mf-ic{color:var(--ac)}',
		'.mf-pn{position:absolute;left:0;right:0;top:calc(100% + 8px);background:var(--bx);border:1px solid var(--bd);border-radius:22px;box-shadow:var(--shm);padding:10px 16px 16px}',
		'.mf-pn ul{list-style:none;margin:0;padding:0}.mf-pn li{margin:0}',
		'.mf-pn a{display:block;padding:11px 4px;color:var(--tx);text-decoration:none;font:600 17px/1.3 var(--ft);border-bottom:1px solid var(--bd)}.mf-pn a:hover{color:var(--ac)}',
		'.mf-pg{display:block;padding:14px 4px 2px;font:700 12px/1 var(--ft);letter-spacing:.09em;text-transform:uppercase;color:var(--mu)}',
		'.mf-pn .mf-bts{display:flex;flex-wrap:wrap;gap:10px;margin-top:16px}.mf-pn .mf-bts a{flex:1 1 130px}',
		'.mf-sf{display:flex;gap:8px;padding-top:6px}.mf-sf input{flex:1;min-width:0;font:16px var(--fb);padding:12px 18px;border:1px solid var(--bd);border-radius:100px;background:var(--bg);color:var(--tx)}',
		'.mf-sf button{border:0;border-radius:100px;padding:0 20px;background:var(--ac);color:#fff;font:700 16px var(--ft);cursor:pointer;transition:background .2s}.mf-sf button:hover{background:var(--acd)}',
		'.mf-nav{display:none}',
		'@media(min-width:1024px){.mf-hd{padding-top:30px}.mf-hd-in{min-height:100px;padding:12px 24px 12px 44px;gap:4px}.mf-logo{margin:0}.mf-logo img{width:160px;height:32px}'
			. '.mf-menu{display:none}.mf-busca{order:3}.mf-busca .mf-pn{left:auto;width:380px}.mf-busca .mf-ic svg{width:20px;height:20px}'
			. '.mf-nav{display:block;margin-left:auto;margin-right:8px}.mf-nav>ul{display:flex;align-items:center;gap:2px;list-style:none;margin:0;padding:0}.mf-nav li{position:relative;margin:0}'
			. '.mf-nav a,.mf-dd>span{display:block;padding:8px 10px;color:var(--tx);text-decoration:none;font:500 17px/1.2 var(--ft);cursor:pointer}.mf-nav a:hover,.mf-dd:hover>span{color:var(--ac)}'
			. '.mf-dd>span:after{content:"";display:inline-block;width:5px;height:5px;border:solid currentColor;border-width:0 1.6px 1.6px 0;transform:rotate(45deg);margin:0 0 4px 7px}'
			. '.mf-dd ul{display:none;position:absolute;top:100%;left:0;min-width:280px;list-style:none;margin:0;padding:8px;background:var(--bx);border:1px solid var(--bd);border-radius:16px;box-shadow:var(--shm)}.mf-dd:hover ul,.mf-dd:focus-within ul{display:block}.mf-dd ul a{padding:10px 12px;border-radius:10px}.mf-dd ul a:hover{background:var(--acl)}'
			. '.mf-nav .mf-roxo{margin-left:8px}}',
		// Conteúdo.
		'.mf-bc{font-size:14px;color:var(--mu);margin:30px 0 4px}.mf-bc a{color:var(--mu);text-decoration:none}.mf-bc a:hover{color:var(--ac)}',
		'h1{font-size:clamp(30px,7.4vw,44px);font-weight:800;margin:6px 0 22px;overflow-wrap:anywhere}',
		'h2{display:flex;align-items:center;gap:10px;font-size:clamp(23px,5.4vw,28px);font-weight:700;margin:48px 0 16px}',
		'h2:before{content:"";flex:none;width:20px;height:20px;background:var(--pk);-webkit-mask:' . $estrela . ' center/contain no-repeat;mask:' . $estrela . ' center/contain no-repeat}',
		'h3{font-size:19px;font-weight:700;margin:24px 0 8px}',
		'.mf-lead{font-size:18px;line-height:1.7;margin:28px 0 0}',
		'.mf-guia{display:flex;gap:12px;align-items:flex-start;margin:20px 0 0;padding:14px 18px;border-radius:18px;background:var(--acl);font-size:16px;line-height:1.5}.mf-guia svg{flex:none;width:22px;height:22px;margin-top:1px;color:var(--ac)}.mf-guia a{font-weight:700}',
		'.mf-links-hub{display:flex;flex-wrap:wrap;gap:8px 22px;margin:16px 0 0}.mf-links-hub a{font-weight:700}',
		'p code,li code{padding:2px 7px;border-radius:7px;background:var(--acl);color:var(--ac);font:800 .92em/1.3 var(--ft);letter-spacing:.03em}',
		// Caixa do cupom.
		'.mf-box{position:relative;background:var(--bx);border:1px solid var(--bd);border-radius:26px;box-shadow:var(--shc);overflow:hidden;margin:0}',
		'.mf-capa{display:block;width:100%;height:auto;aspect-ratio:1200/630;background:var(--acl)}.mf-fig{margin:0}.mf-fig figcaption{font-size:13px;line-height:1.4;color:var(--mu);text-align:center;padding:8px 14px 0}',
		'.mf-fx{margin:22px auto;max-width:560px}.mf-fx img,.mf-gal img{display:block;width:100%;height:auto;border-radius:16px;box-shadow:var(--shm);background:var(--acl)}.mf-fx figcaption,.mf-gal figcaption{font-size:13px;line-height:1.45;color:var(--mu);text-align:center;padding:8px 6px 0}',
		'.mf-cta{margin:6px auto 26px;max-width:560px}.mf-fx a,.mf-gal a{display:block;border-radius:16px}.mf-fx a:focus-visible,.mf-gal a:focus-visible{outline:3px solid var(--ac);outline-offset:3px}.mf-gal{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px 14px;list-style:none;margin:0;padding:0;align-items:start}.mf-gal li{margin:0}.mf-gal figure{margin:0}.mf-gal figcaption{font-size:12.5px}@media(min-width:900px){.mf-gal{grid-template-columns:repeat(3,minmax(0,1fr))}}',
		'.mf-box-in{padding:20px 18px 18px}@media(min-width:600px){.mf-box-in{padding:26px 28px 24px}}',
		'@media(min-width:900px){.mf-w{max-width:900px}.mf-box{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr);align-items:center}.mf-capa{margin:18px 0 0 18px;width:calc(100% - 18px);border-radius:18px;box-shadow:var(--shm)}.mf-fig figcaption{padding:10px 0 16px 18px}.mf-box-in{padding:24px 26px}.mf-cod code{font-size:26px}}',
		'.mf-box-hd{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px 14px;margin-bottom:18px}',
		'.mf-par{font:800 24px/1.15 var(--ft);margin:0}.mf-cat{margin:4px 0 0;color:var(--mu);font-size:14px;line-height:1.4}',
		'.mf-ir.mf-ir2{margin-top:8px;background:#fff;color:var(--acd);border:2px solid var(--ac);box-shadow:none}',
		'.mf-inf{display:inline-flex;align-items:center;background:var(--bg2,#f3f3f6);color:var(--tx2,#555);font:600 13px/1 var(--ft);padding:8px 12px;border-radius:100px;white-space:nowrap}',
		'.mf-vant{margin:20px 0 8px;padding:18px 18px 8px;border:2px solid var(--ok);border-radius:16px;background:var(--okb)}.mf-vant h2{margin:0 0 12px;font-size:20px}',
		'.mf-vant-fixo{display:flex;gap:8px;align-items:flex-start;margin:0 0 12px;font-weight:700}.mf-vant-fixo svg{flex:none;width:20px;height:20px;margin-top:2px}',
		'.mf-conta{display:grid;gap:6px;margin:0 0 8px}.mf-conta p{display:flex;justify-content:space-between;gap:12px;margin:0;padding:8px 12px;background:#fff;border-radius:10px;font-size:15px}.mf-conta .mf-eco{font-size:17px;color:var(--ok)}',
		'.mf-vant-l{list-style:none;margin:8px 0;padding:0}.mf-vant-l li{display:flex;gap:8px;align-items:flex-start;margin:0 0 8px;font-size:15px}.mf-vant-l svg{flex:none;width:18px;height:18px;margin-top:2px;color:var(--ok)}',
		'.mf-ok{display:inline-flex;align-items:center;gap:6px;background:var(--okb);color:var(--ok);font:700 13px/1 var(--ft);padding:8px 12px 8px 10px;border-radius:100px;white-space:nowrap}.mf-ok svg{width:16px;height:16px}',
		'.mf-rot{margin:0 0 8px;font:700 12px/1.2 var(--ft);letter-spacing:.09em;text-transform:uppercase;color:var(--mu)}',
		'.mf-cod{display:flex;align-items:stretch;gap:6px;padding:6px;border:2px dashed var(--ac);border-radius:18px;background:var(--acl)}',
		'.mf-cod{flex-wrap:wrap}.mf-cod code{flex:1 1 auto;min-width:0;display:flex;align-items:center;justify-content:center;padding:10px 10px 8px;font:800 clamp(24px,7vw,32px)/1.15 var(--ft);letter-spacing:.06em;color:var(--ac);user-select:all;overflow-wrap:anywhere;text-align:center}',
		'.mf-copiar{flex:1 1 140px;justify-content:center;display:inline-flex;align-items:center;gap:8px;min-height:52px;padding:0 18px;border:0;border-radius:13px;background:var(--tx);color:#fff;font:700 16px/1 var(--ft);cursor:pointer;transition:background .2s,transform .15s}.mf-copiar:hover{background:var(--ac)}.mf-copiar:active{transform:scale(.96)}.mf-copiar svg{width:18px;height:18px}',
		'.mf-ben{margin:0;padding:14px 16px;border-radius:16px;background:var(--acl);font:700 18px/1.4 var(--ft)}',
		'.mf-ir{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:16px;padding:17px 20px;border-radius:15px;background:linear-gradient(135deg,#8268F3,#6A4EE9 50%,#5136D6);color:#fff;text-decoration:none;font:800 18px/1.2 var(--ft);box-shadow:0 12px 26px -12px rgba(106,78,233,.75);transition:transform .2s,box-shadow .2s,filter .2s}',
		'.mf-ir:hover{color:#fff;transform:translateY(-2px);filter:brightness(1.06);box-shadow:0 18px 32px -14px rgba(106,78,233,.85)}.mf-ir svg{width:20px;height:20px;transition:transform .2s}.mf-ir:hover svg{transform:translate(2px,-2px)}',
		'.mf-nota{margin:10px 0 0;font-size:13px;line-height:1.5;color:var(--mu);text-align:center}',
		'.mf-alerta{margin:12px 0 0;padding:10px 14px;border-radius:12px;background:var(--wab);color:var(--wa);font-size:15px}',
		// Blocos.
		'.mf-card{background:var(--bx);border:1px solid var(--bd);border-radius:22px;box-shadow:var(--sh);padding:4px 20px}',
		'table{width:100%;border-collapse:collapse;font-size:15px;line-height:1.55}th,td{text-align:left;vertical-align:top;padding:14px 0;border-bottom:1px solid var(--bd)}tbody tr:last-child>*{border-bottom:0}',
		'th{width:38%;padding-right:16px;color:var(--mu);font:700 15px/1.4 var(--ft)}td code,.mf-chip{display:inline-block;padding:5px 9px;border:1.5px dashed var(--bd2);border-radius:9px;background:var(--acl);color:var(--ac);font:800 14px/1 var(--ft);letter-spacing:.05em}',
		'.mf-tab{overflow-x:auto}.mf-tab th{width:auto}.mf-tab thead th{font-size:13px;letter-spacing:.07em;text-transform:uppercase}',
		'.mf-passos{list-style:none;counter-reset:p;margin:0;padding:0}.mf-passos li{counter-increment:p;position:relative;margin:0;padding:4px 0 22px 56px}',
		'.mf-passos li:before{content:counter(p);position:absolute;left:0;top:0;width:38px;height:38px;border-radius:13px;background:var(--ac);color:#fff;font:800 17px/38px var(--ft);text-align:center;box-shadow:0 8px 16px -8px rgba(106,78,233,.8)}',
		'.mf-passos li:not(:last-child):after{content:"";position:absolute;left:18px;top:44px;bottom:2px;width:2px;border-radius:2px;background:var(--bd)}',
		'.mf-li{list-style:none;margin:0;padding:0}.mf-li li{position:relative;margin:12px 0;padding-left:36px}',
		'.mf-li li:before{content:"";position:absolute;left:0;top:3px;width:24px;height:24px;border-radius:50%;background:var(--okb) ' . $check . ' center/13px no-repeat}',
		'.mf-li.mf-nao li:before{background:#FFE9F5 ' . $xis . ' center/12px no-repeat}',
		'.mf-faq details{margin:10px 0;background:var(--bx);border:1px solid var(--bd);border-radius:18px;box-shadow:var(--sh);transition:border-color .2s,box-shadow .2s}.mf-faq details:hover{border-color:var(--bd2)}.mf-faq details[open]{border-color:var(--bd2);box-shadow:var(--shm)}',
		'.mf-faq summary{display:flex;align-items:center;justify-content:space-between;gap:14px;padding:16px 18px;list-style:none;cursor:pointer;font:700 17px/1.35 var(--ft)}.mf-faq summary::-webkit-details-marker{display:none}',
		'.mf-faq summary:after{content:"";flex:none;width:30px;height:30px;border-radius:50%;background:var(--acl) ' . $mais . ' center/14px no-repeat;transition:transform .25s}.mf-faq details[open] summary:after{transform:rotate(45deg)}',
		'.mf-faq details p{margin:0;padding:0 18px 18px;color:#3d3a46}',
		'.mf-autor{display:flex;gap:16px;align-items:flex-start;padding:20px}.mf-autor p{margin:0 0 8px}.mf-autor ul{margin:8px 0 0;padding-left:20px;font-size:15px}.mf-autor li{margin:4px 0}',
		'.mf-av{flex:none;display:grid;place-items:center;width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,var(--ac),var(--pk));color:#fff;font:800 18px/1 var(--ft)}',
		'.mf-meta{display:flex;flex-wrap:wrap;gap:6px 14px;font-size:14px;color:var(--mu)}.mf-meta span{display:inline-flex;align-items:center;gap:5px}.mf-meta svg{width:16px;height:16px}',
		'.mf-aviso{margin:36px 0 0;padding:14px 18px;border:1px dashed var(--bd2);border-radius:18px;background:var(--bx);font-size:14px;line-height:1.6;color:var(--mu)}',
		// Cards no desenho dos cards de parceiro.
		'.mf-grid{list-style:none;margin:0;padding:0;display:grid;gap:14px}@media(min-width:720px){.mf-grid{grid-template-columns:1fr 1fr}}.mf-grid li{margin:0}',
		'.mf-hc{display:flex;align-items:center;gap:16px;height:100%;padding:14px;background:var(--bx);border:1px solid var(--bd);border-radius:24px;box-shadow:var(--sh);color:var(--tx);text-decoration:none;transition:transform .2s,box-shadow .2s,border-color .2s}',
		'.mf-hc:hover{color:var(--tx);transform:translateY(-3px);border-color:var(--bd2);box-shadow:0 20px 36px -20px rgba(106,78,233,.5)}',
		'.mf-hc img{flex:none;width:92px;height:92px;border-radius:18px;background:var(--acl);object-fit:cover}',
		'.mf-hc-in{flex:1;min-width:0}.mf-hc-t{display:block;font:800 19px/1.2 var(--ft)}.mf-hc-c{display:block;margin:3px 0 10px;font-size:14px;line-height:1.35;color:var(--mu)}',
		'.mf-hc-f{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px}.mf-chip.mf-sem{border-style:solid;border-color:var(--bd);background:var(--bg);color:var(--mu);letter-spacing:0;font-weight:700}',
		'.mf-hc-b{display:inline-flex;align-items:center;gap:4px;padding:7px 12px;border-radius:100px;background:var(--ac);color:#fff;font:800 14px/1 var(--ft);transition:background .2s}.mf-hc-b svg{width:15px;height:15px}.mf-hc:hover .mf-hc-b{background:var(--acd)}',
		'.mf-pills{display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none}.mf-pills li{margin:0;padding:7px 14px;border:1px solid var(--bd2);border-radius:100px;background:var(--bx);font:700 14px/1.2 var(--ft)}',
		// Análises (/analises/).
		'.mf-disc{margin:0 0 18px;padding:12px 16px;border:1px solid #F5D98A;border-radius:16px;background:var(--wab);color:var(--wa);font-size:15px;line-height:1.55}',
		'.mf-tldr{margin:18px 0 0;padding:18px 20px;border-left:5px solid var(--ac);border-radius:6px 20px 20px 6px;background:var(--bx);box-shadow:var(--sh);font-size:17.5px;line-height:1.7}.mf-tldr strong:first-child{display:block;margin-bottom:4px;font:800 13px/1.2 var(--ft);letter-spacing:.09em;text-transform:uppercase;color:var(--ac)}',
		'.mf-art ul,.mf-art ol{padding-left:22px}.mf-art li{margin:8px 0}.mf-art blockquote{margin:18px 0;padding:4px 0 4px 18px;border-left:4px solid var(--bd2);color:#3d3a46}',
		'.mf-pc{display:grid;gap:14px}@media(min-width:720px){.mf-pc{grid-template-columns:1fr 1fr}}.mf-pc>div{padding:6px 20px 8px;background:var(--bx);border:1px solid var(--bd);border-radius:22px;box-shadow:var(--sh)}.mf-pc h3{margin-top:16px}',
		'.mf-fonte{font-size:14px;line-height:1.5;color:var(--mu)}',
		'.mf-dep{margin:22px 0;padding:18px 20px;border-radius:20px;background:var(--acl);border:1px solid var(--bd2)}.mf-dep p{margin:0;font-size:17px}.mf-dep footer{margin-top:10px;font:700 14px/1.3 var(--ft);color:var(--mu)}',
		'.mf-mini{margin:26px 0;padding:18px 20px;background:var(--bx);border:2px dashed var(--ac);border-radius:22px}.mf-mini p{margin:0 0 10px}.mf-mini .mf-ir{margin-top:12px}',
		'.mf-al{list-style:none;margin:0;padding:0;display:grid;gap:12px}.mf-al li{margin:0}.mf-al a{display:block;padding:16px 18px;background:var(--bx);border:1px solid var(--bd);border-radius:20px;box-shadow:var(--sh);color:var(--tx);text-decoration:none;transition:border-color .2s,transform .2s}.mf-al a:hover{border-color:var(--bd2);transform:translateY(-2px)}.mf-al strong{display:block;font:800 18px/1.3 var(--ft);color:var(--ac)}.mf-al span{display:block;margin-top:4px;font-size:15px;line-height:1.5;color:var(--mu)}',
		// Rodapé no formato do tema.
		'.mf-ft{margin-top:64px;padding:44px 16px 30px;border-top:1px solid var(--bd)}',
		'.mf-ft-in{max-width:1190px;margin:0 auto;display:grid;gap:30px}@media(min-width:720px){.mf-ft-in{grid-template-columns:1fr 1fr}}',
		'.mf-ft-t{display:flex;align-items:center;gap:8px;margin:0 0 12px;font:700 26px/1.2 var(--ft)}.mf-ft-t svg{width:22px;height:22px;color:var(--pk)}',
		'.mf-ft p{margin:0 0 12px}.mf-ft-l{list-style:none;margin:0;padding:0;max-width:320px}.mf-ft-l li{margin:0}.mf-ft-l a{display:block;padding:13px 0;border-bottom:1px solid var(--bd);color:var(--tx);text-decoration:none;font-size:17px}.mf-ft-l a:hover{color:var(--ac)}',
		'.mf-soc{display:flex;gap:10px;list-style:none;margin:0;padding:0}.mf-soc li{margin:0}.mf-soc a{display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:var(--bx);border:1px solid var(--bd);color:var(--tx);transition:background .2s,color .2s,transform .2s}.mf-soc a:hover{background:var(--ac);border-color:var(--ac);color:#fff;transform:translateY(-2px)}',
		'.mf-ft .mf-copy{max-width:1190px;margin:36px auto 0;padding-top:20px;border-top:1px solid var(--bd);text-align:center;font-size:16px}',
	);
	return implode( '', $css ) . mfcs_css_botoes();
}

/**
 * Menu principal do site, lido do mesmo menu do tema (local "epcl_header", menu "Menu Principal"),
 * para o cabeçalho destas páginas nunca ficar diferente do resto do site. Se o menu não puder ser
 * lido, usa a cópia abaixo, que segue a arrumação de 10/12/2026.
 * Cada item: array( 't' => rótulo, 'u' => URL, 'c' => classes, 'f' => filhos ).
 */
function mfcs_menu_reserva() {
	$u = function ( $caminho ) {
		return home_url( $caminho );
	};
	$i = function ( $t, $url, $f = array(), $c = '' ) {
		return array( 't' => $t, 'u' => $url, 'c' => $c, 'f' => $f );
	};
	return array(
		$i( 'Calculadoras', '#', array(
			$i( 'Calculadora de Preços Amazon', $u( '/calculadoras/calculadora-de-precos-amazon/' ) ),
			$i( 'Calculadora de Preços Mercado Livre', $u( '/calculadoras/calculadora-de-precos-mercado-livre/' ) ),
			$i( 'Calculadora de Preços Shopee', $u( '/calculadoras/calculadora-de-precos-shopee/' ) ),
		) ),
		$i( 'Marketplaces', '#', array(
			$i( 'Amazon', $u( '/martketplaces/amazon/' ) ),
			$i( 'Mercado Livre', $u( '/martketplaces/mercado-livre/' ) ),
			$i( 'Shopee', $u( '/martketplaces/shopee/' ) ),
		) ),
		$i( 'Destaques', $u( '/conteudo/' ) ),
		$i( 'Recursos', '#', array(
			$i( 'Cursos da Marketfacil', $u( '/cursos/' ) ),
			$i( 'Cupons de desconto', $u( '/cupons/' ) ),
			$i( 'Parceiros que indicamos', $u( '/parceiros/' ) ),
			$i( 'Análises de ferramentas', $u( '/analises/' ) ),
			$i( 'Lista de Fornecedores', $u( '/vendas/lista-de-fornecedores-gratuita/' ) ),
		) ),
		$i( 'Membros', $u( '/membros/' ), array(), 'botao-menu botao-membros' ),
		$i( 'App', 'https://app.marketfacil.com.br', array(), 'botao-menu botao-app' ),
	);
}

function mfcs_menu() {
	static $cache = null;
	if ( null !== $cache ) {
		return $cache;
	}
	$itens = array();
	if ( function_exists( 'wp_get_nav_menu_items' ) ) {
		$id    = 0;
		$locs  = function_exists( 'get_nav_menu_locations' ) ? get_nav_menu_locations() : array();
		if ( ! empty( $locs['epcl_header'] ) ) {
			$id = (int) $locs['epcl_header'];
		} elseif ( function_exists( 'wp_get_nav_menu_object' ) ) {
			$obj = wp_get_nav_menu_object( 'menu-principal' );
			$id  = $obj ? (int) $obj->term_id : 0;
		}
		$lista = $id ? wp_get_nav_menu_items( $id, array( 'update_post_term_cache' => false ) ) : array();
		if ( is_array( $lista ) ) {
			$nos = array();
			foreach ( $lista as $it ) {
				$nos[ (int) $it->ID ] = array(
					't' => html_entity_decode( wp_strip_all_tags( (string) $it->title ), ENT_QUOTES, 'UTF-8' ),
					'u' => (string) $it->url,
					'c' => trim( implode( ' ', array_filter( (array) $it->classes ) ) ),
					'f' => array(),
					'p' => (int) $it->menu_item_parent,
				);
			}
			foreach ( $nos as $k => $n ) {
				if ( $n['p'] && isset( $nos[ $n['p'] ] ) ) {
					$nos[ $n['p'] ]['f'][] = $n;
				}
			}
			foreach ( $nos as $n ) {
				if ( ! $n['p'] ) {
					$itens[] = $n;
				}
			}
		}
	}
	if ( count( $itens ) < 3 ) {
		$itens = mfcs_menu_reserva();
	}
	return ( $cache = $itens );
}

function mfcs_eh_botao( $item ) {
	return false !== strpos( ' ' . $item['c'] . ' ', ' botao-menu ' );
}

/** Classe do botão roxo pelo nome (Membros ou App), para o ícone. */
function mfcs_classe_botao( $item ) {
	if ( false !== strpos( $item['c'], 'botao-membros' ) || 'membros' === strtolower( $item['t'] ) ) {
		return 'mf-bt-membros';
	}
	return 'mf-bt-app';
}

function mfcs_cabecalho() {
	$m     = mfcs_menu();
	$lista = function ( $itens ) {
		$h = '';
		foreach ( $itens as $it ) {
			$h .= '<li><a href="' . esc_url( $it['u'] ) . '">' . esc_html( $it['t'] ) . '</a></li>';
		}
		return $h;
	};
	$busca = '<form class="mf-sf" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><label class="mf-sr" for="mf-s">Buscar no site</label><input id="mf-s" type="search" name="s" placeholder="Buscar no site"><button type="submit">Buscar</button></form>';

	$h  = '<header class="mf-hd"><div class="mf-hd-in">';
	$h .= '<details class="mf-busca"><summary class="mf-ic" aria-label="Buscar">' . mfcs_svg( 'busca' ) . '</summary><div class="mf-pn">' . $busca . '</div></details>';
	$h .= '<a class="mf-logo" href="' . esc_url( home_url( '/' ) ) . '"><img src="' . esc_url( mfcs_logo_site() ) . '" width="160" height="32" alt="Marketfacil"></a>';
	// Desktop: mesma ordem e mesmos submenus do tema.
	$h .= '<nav class="mf-nav" aria-label="Menu principal"><ul>';
	foreach ( $m as $it ) {
		if ( $it['f'] ) {
			$h .= '<li class="mf-dd"><span tabindex="0">' . esc_html( $it['t'] ) . '</span><ul>' . $lista( $it['f'] ) . '</ul></li>';
		} elseif ( mfcs_eh_botao( $it ) ) {
			$h .= '<li><a class="mf-roxo ' . mfcs_classe_botao( $it ) . '" href="' . esc_url( $it['u'] ) . '">' . esc_html( $it['t'] ) . '</a></li>';
		} else {
			$h .= '<li><a href="' . esc_url( $it['u'] ) . '">' . esc_html( $it['t'] ) . '</a></li>';
		}
	}
	$h .= '</ul></nav>';
	// Celular: menu sem JS. Itens soltos primeiro, depois um grupo por submenu e os botões no fim.
	$soltos = array();
	$grupos = '';
	$botoes = '';
	foreach ( $m as $it ) {
		if ( $it['f'] ) {
			$grupos .= '<span class="mf-pg">' . esc_html( $it['t'] ) . '</span><ul>' . $lista( $it['f'] ) . '</ul>';
		} elseif ( mfcs_eh_botao( $it ) ) {
			$botoes .= '<a class="' . mfcs_classe_botao( $it ) . '" href="' . esc_url( $it['u'] ) . '">' . esc_html( $it['t'] ) . '</a>';
		} else {
			$soltos[] = $it;
		}
	}
	$h .= '<details class="mf-menu"><summary class="mf-ic" aria-label="Menu">' . mfcs_svg( 'menu' ) . '</summary><nav class="mf-pn" aria-label="Menu principal">';
	$h .= ( $soltos ? '<ul class="mf-pn-soltos">' . $lista( $soltos ) . '</ul>' : '' ) . $grupos;
	$h .= $botoes ? '<div class="mf-bts">' . $botoes . '</div>' : '';
	$h .= '</nav></details>';
	$h .= '</div></header>';
	return $h;
}

/**
 * Botões roxos (Membros e App) com o mesmo desenho no cabeçalho destas páginas e no do tema.
 * Membros: pílula em gradiente roxo com ícone de capelo. App: pílula com contorno roxo e ícone de painel.
 */
function mfcs_css_botoes() {
	$cap = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M22 9 12 4 2 9l10 5 10-5Z'/%3E%3Cpath d='M6 11.2V16c0 1.2 2.7 3 6 3s6-1.8 6-3v-4.8'/%3E%3Cpath d='M22 9v5'/%3E%3C/svg%3E\")";
	$app = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23000' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='3' width='7.5' height='7.5' rx='2'/%3E%3Crect x='13.5' y='3' width='7.5' height='7.5' rx='2'/%3E%3Crect x='3' y='13.5' width='7.5' height='7.5' rx='2'/%3E%3Cpath d='M17.25 13.5v7.5M13.5 17.25H21'/%3E%3C/svg%3E\")";
	$b   = '#header .botao-menu>a,.side-nav .botao-menu>a,.mf-nav .mf-roxo,.mf-pn .mf-bts a';
	$mm  = '#header .botao-membros>a,.side-nav .botao-membros>a,.mf-bt-membros';
	$ma  = '#header .botao-app>a,.side-nav .botao-app>a,.mf-bt-app';
	$gr  = 'linear-gradient(135deg,#8268F3,#6A4EE9 50%,#5136D6)';
	return ":is($b){display:inline-flex!important;box-sizing:border-box!important;align-items:center;justify-content:center;gap:8px;min-height:46px;padding:12px 22px!important;border-radius:100px!important;font-family:Urbanist,'Segoe UI',system-ui,sans-serif!important;font-weight:700!important;font-size:16px!important;line-height:1!important;letter-spacing:.01em;text-decoration:none!important;transition:transform .2s,box-shadow .2s,background .2s,filter .2s,color .2s!important}"
		. ":is($b)::before{content:''!important;display:block!important;flex:none;width:18px;height:18px;background:currentColor;-webkit-mask:var(--mf-ico) center/contain no-repeat;mask:var(--mf-ico) center/contain no-repeat}"
		. ":is($b):focus-visible{outline:3px solid #D6CFFF!important;outline-offset:3px}:is($b):active{transform:scale(.97)}#header .botao-menu>a::after{display:none!important}"
		. ":is($mm){--mf-ico:$cap;border:0!important;background:$gr!important;color:#fff!important;box-shadow:0 10px 22px -10px rgba(106,78,233,.75)}"
		. ":is($mm):hover{transform:translateY(-2px);filter:brightness(1.07);box-shadow:0 16px 28px -12px rgba(106,78,233,.85);color:#fff!important;background:$gr!important}"
		. ":is($ma){--mf-ico:$app;border:2px solid #6A4EE9!important;background:#fff!important;color:#5136D6!important;padding:10px 20px!important;box-shadow:0 6px 16px -10px rgba(106,78,233,.5)}"
		. ":is($ma):hover{transform:translateY(-2px);background:#F2EFFF!important;color:#5136D6!important}";
}

function mfcs_rodape() {
	$redes = array(
		'youtube'   => array( 'Youtube', 'https://youtube.com/@market-facil?si=24MM_9oGI_dNo2ya' ),
		'instagram' => array( 'Instagram', 'https://www.instagram.com/market.facil/' ),
		'facebook'  => array( 'Facebook', 'https://www.facebook.com/market.facill' ),
		'linkedin'  => array( 'LinkedIn', 'https://www.linkedin.com/company/83479626/' ),
	);
	$links = array(
		'Contato'                 => home_url( '/contato/' ),
		'Política de Privacidade' => home_url( '/politica-de-privacidade/' ),
		'Quem Somos'              => home_url( '/quem-somos/' ),
		'Termos de Uso'           => home_url( '/termos-de-uso/' ),
		'Cursos da Marketfacil'   => home_url( '/cursos/' ),
		'Cupons de desconto'      => home_url( '/cupons/' ),
		'Parceiros que indicamos' => home_url( '/parceiros/' ),
		'Análises de ferramentas' => home_url( '/analises/' ),
	);
	$f  = '<footer class="mf-ft"><div class="mf-ft-in">';
	$f .= '<div><p class="mf-ft-t">' . mfcs_svg( 'brilho' ) . 'Acesso rápido</p><ul class="mf-ft-l">';
	foreach ( $links as $rotulo => $href ) {
		$f .= '<li><a href="' . esc_url( $href ) . '">' . esc_html( $rotulo ) . '</a></li>';
	}
	$f .= '</ul></div>';
	$f .= '<div><p>Nos Siga nas Redes Sociais</p><ul class="mf-soc">';
	foreach ( $redes as $icone => $rede ) {
		$f .= '<li><a href="' . esc_url( $rede[1] ) . '" aria-label="' . esc_attr( $rede[0] ) . '">' . mfcs_svg( $icone ) . '</a></li>';
	}
	$f .= '</ul></div>';
	$f .= '</div><p class="mf-copy">© 2024 Marketfacil</p></footer>';
	return $f;
}

/* ------------------------------------------------------------------ */
/* Dados: tudo tirado de uma fonte com data (veja docs/seo-cursos/)     */
/* ------------------------------------------------------------------ */

/** Página oficial de venda do Ads Fácil (GreatPages; o checkout é na Hotmart). */
function mfcs_lp_ads() {
	return 'https://lp.marketfacil.com.br/ads-facil';
}

function mfcs_lp_ia() {
	return 'https://lp.marketfacil.com.br/ia-facil';
}

/** Posts de Mercado Livre Ads e Shopee Ads que ganham o bloco do curso (IDs do WordPress). */
function mfcs_posts_ads() {
	return apply_filters( 'mfcs_posts_ads', array( 2308, 2312, 2330, 2328, 2314, 2326, 2324, 2318, 2322, 2316, 1323, 1313 ) );
}

/** Ordem de leitura sugerida no bloco "Mais sobre Mercado Livre Ads". */
function mfcs_trilha_ads() {
	return array( 2308, 2312, 2330, 2324, 2314, 2328, 2326, 2318, 2316, 2322, 1323, 1313 );
}

/** Preço da página oficial, conferido. A rotina semanal desliga o preço se ele sumir da página oficial. */
function mfcs_preco() {
	return array(
		'avista'    => 'R$ 997',
		'valor'     => '997.00',
		'parcelado' => '12x de R$ 103,11',
		'marcas'    => array( 'R$ 997', '103,11' ),
	);
}

function mfcs_preco_ok() {
	return '0' !== (string) get_option( 'mfcs_preco_ok', '1' );
}

function mfcs_preco_conferido() {
	$d = (string) get_option( 'mfcs_preco_conferido', '' );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? $d : MFCS_CONFERIDO;
}

/** Os 9 módulos do Ads Fácil, com os nomes das aulas como estão na página oficial em 10/12/2026. */
function mfcs_modulos() {
	return array(
		array( 'n' => '0', 't' => 'O ponto de partida', 'p' => 'Mercado Livre', 'q' => '3 aulas', 'a' => array(
			'Bem-vindo: a promessa e o potencial real do Mercado Livre Ads',
			'Ativando o controle: como sair do modo automático do Product Ads, passo a passo',
			'Programa de Parceiros: os níveis, os benefícios e como ativar no Mercado Livre Ads',
		) ),
		array( 'n' => '1', 't' => 'Construindo sua base', 'p' => 'Mercado Livre', 'q' => '5 aulas', 'a' => array(
			'O mapa da mina: onde seus anúncios aparecem nos Ads do Mercado Livre',
			'Anatomia do Product Ads: as posições dos anúncios na busca',
			'Como criar uma campanha do zero, passo a passo e sem erros',
			'O painel de controle: os comandos essenciais',
			'Organização é lucro: o método para organizar suas campanhas e não se perder',
		) ),
		array( 'n' => '2', 't' => 'Decifrando métricas e o algoritmo do Mercado Livre', 'p' => 'Mercado Livre', 'q' => '5 aulas', 'a' => array(
			'A mente do Mercado Livre: o algoritmo do Ads e os fatores de posicionamento que importam',
			'A dose certa: quantos anúncios criar para otimizar sua verba',
			'Garimpo de ouro: usando filtros para encontrar oportunidades escondidas',
			'As métricas que contam: ROAS e TACOS de uma vez por todas',
			'Calculadora de lucro: o cálculo de investimento para nunca pagar para vender',
		) ),
		array( 'n' => '3', 't' => 'Estratégias de Product Ads', 'p' => 'Mercado Livre, intermediário e avançado', 'q' => '16 aulas e materiais', 'a' => array(
			'Lucro máximo: o método do ACOS baixo para posicionar a conta',
			'Ajustes para casos especiais',
			'Filtrando produtos duvidosos',
			'Cuidados com exposição (texto)',
			'Estudo de caso: manter um ROAS alto vale a pena?',
			'O protocolo de reputação: a saúde dos seus anúncios',
			'Suporte do Display Ads do Mercado Livre (texto)',
			'Mais 9 aulas de estratégias avançadas, liberadas 7 dias depois da compra',
		) ),
		array( 'n' => '4', 't' => 'Brand Ads', 'p' => 'Mercado Livre', 'q' => '4 aulas', 'a' => array(
			'A armadilha do automático: por que a campanha padrão queima seu orçamento',
			'A ferramenta de teste: o uso estratégico (e cauteloso) da campanha híbrida',
			'O ouro da precisão: o método manual para lucrar mais e se proteger',
			'Atualizações do Brand Ads: cliques e palavras',
		) ),
		array( 'n' => '5', 't' => 'Decifrando métricas e o algoritmo da Shopee', 'p' => 'Shopee', 'q' => '2 aulas', 'a' => array(
			'A mente da Shopee: o algoritmo do Ads e os fatores de posicionamento que importam',
			'As métricas que contam: a diferença entre ROAS e ACOS',
		) ),
		array( 'n' => '6', 't' => 'Estratégias de GMV Max', 'p' => 'Shopee', 'q' => '8 aulas', 'a' => array(
			'Lucro máximo: o método do ROAS alto para posicionar a conta',
			'Estudo de caso: manter um ROAS alto vale a pena?',
			'Proteção de ROAS',
			'Impulsão rápida',
			'Incorporando as ferramentas de proteção e impulsão',
			'Campanha GMV com produtos selecionados automaticamente',
			'Cupons e recarga automática',
			'Quando o Ads trava o orgânico e os afiliados',
		) ),
		array( 'n' => '7', 't' => 'Shopee Ads: anúncios de loja', 'p' => 'Shopee', 'q' => '1 aula', 'a' => array(
			'A posição 0 da Shopee: dominando os anúncios de loja para multiplicar seu tráfego',
		) ),
		array( 'n' => '8', 't' => 'Módulo bônus', 'p' => 'Aulas complementares', 'q' => '1 aula', 'a' => array(
			'1 aula complementar, liberada 7 dias depois da compra',
		) ),
	);
}

/** Perguntas da página do curso. As respostas repetem o que está na página oficial. */
function mfcs_faq_curso() {
	$preco = mfcs_preco_ok()
		? 'Na página oficial, conferida em ' . mfcs_data_br( mfcs_preco_conferido() ) . ', o Ads Fácil custa ' . mfcs_preco()['avista'] . ' à vista ou ' . mfcs_preco()['parcelado'] . ', com acesso por 1 ano. A compra é pela Hotmart.'
		: 'O preço está na página oficial do Ads Fácil. A compra é pela Hotmart, com acesso por 1 ano.';
	return array(
		array( 'p' => 'O que é o Ads Fácil?', 'r' => 'É o curso de Mercado Livre Ads (Mercado Ads) da Marketfacil, dado pelo Lucas Sertori. São 9 módulos e 46 aulas e materiais sobre Product Ads e Brand Ads no Mercado Livre e sobre GMV Max e anúncios de loja na Shopee.' ),
		array( 'p' => 'Quanto custa o Ads Fácil?', 'r' => $preco ),
		array( 'p' => 'Nunca fiz anúncio no Mercado Livre. Vou entender?', 'r' => 'Os módulos 0 e 1 começam mostrando onde os anúncios aparecem, como sair do modo automático e como criar a primeira campanha, passo a passo, com a tela na sua frente.' ),
		array( 'p' => 'Já perdi dinheiro com Ads. Serve para mim?', 'r' => 'O módulo 2 ensina a calcular quanto você pode investir por venda antes de anunciar, para não pagar para vender. Depois disso vêm as estratégias.' ),
		array( 'p' => 'Serve para a Shopee também?', 'r' => 'Sim. Os módulos 5, 6 e 7 são da Shopee: métricas, GMV Max e anúncios de loja.' ),
		array( 'p' => 'Por que o acesso é de 1 ano?', 'r' => 'Porque o Mercado Ads muda com frequência. Durante 1 ano você tem as aulas, o que for atualizado nesse período e o grupo de dúvidas no WhatsApp.' ),
		array( 'p' => 'Recebo tudo na hora?', 'r' => 'O acesso à área de membros chega logo depois da compra, pela Hotmart. As aulas avançadas são liberadas 7 dias depois, para você começar pela base.' ),
		array( 'p' => 'Tem garantia?', 'r' => 'Sim, 7 dias de garantia pela Hotmart. Dentro desse prazo, você pede o reembolso pela própria Hotmart.' ),
		array( 'p' => 'O curso Ads Fácil é o mesmo Ads Fácil da Shopee?', 'r' => "Não. O Ads Fácil da Marketfacil é um curso, que ensina a usar o Mercado Livre Ads e o Shopee Ads. O Ads Fácil da Shopee é outra coisa: um recurso de anúncios da própria Shopee, sem relação com a Marketfacil. As reclamações sobre o \"Programa Ads Fácil\" no Reclame Aqui são sobre o recurso da Shopee, não sobre este curso." ),
		array( 'p' => 'O Ads Fácil é oficial do Mercado Livre?', 'r' => 'Não. É um curso independente da Marketfacil, sem vínculo com o Mercado Livre nem com a Shopee.' ),
		array( 'p' => 'O curso garante resultado?', 'r' => 'Não. O curso ensina o método. O resultado depende da sua conta, da sua margem e de como você aplica.' ),
		array( 'p' => 'O curso Ads Fácil é bom?', 'r' => 'Fizemos uma página só para essa pergunta, com os pontos fortes e os pontos de atenção do curso: <a href="' . esc_url( home_url( '/cursos/ads-facil-e-bom/' ) ) . '">O curso Ads Fácil é bom?</a>' ),
	);
}

function mfcs_faq_ebom() {
	return array(
		array( 'p' => 'O curso Ads Fácil é bom?', 'r' => 'É bom para quem já vende no Mercado Livre ou na Shopee e quer parar de deixar o Ads no automático: o curso vai da base (sair do automático, criar e organizar campanhas) ao cálculo de quanto cada venda aguenta pagar e às estratégias de Product Ads, Brand Ads e Shopee Ads. Não é para quem ainda não tem produto à venda nem para quem procura promessa de faturamento.' ),
		array( 'p' => 'O Ads Fácil vale a pena pelo preço?', 'r' => 'Depende de quanto você gasta em anúncio. ' . ( mfcs_preco_ok() ? 'O curso custa ' . mfcs_preco()['avista'] . ' à vista ou ' . mfcs_preco()['parcelado'] . ' (página oficial, ' . mfcs_data_br( mfcs_preco_conferido() ) . '). ' : '' ) . 'Antes de comprar, dá para testar o jeito de ensinar nos artigos gratuitos do blog e no canal do YouTube, e a garantia é de 7 dias.' ),
		array( 'p' => 'Quem dá o curso Ads Fácil?', 'r' => 'O Lucas Sertori, da Marketfacil. Antes do curso, ele cuidava do Ads de contas de vendedores e gravou o passo a passo que usava nessas contas.' ),
		array( 'p' => 'O curso Ads Fácil é o mesmo Ads Fácil da Shopee?', 'r' => "Não. O Ads Fácil da Marketfacil é um curso, que ensina a usar o Mercado Livre Ads e o Shopee Ads. O Ads Fácil da Shopee é outra coisa: um recurso de anúncios da própria Shopee, sem relação com a Marketfacil. As reclamações sobre o \"Programa Ads Fácil\" no Reclame Aqui são sobre o recurso da Shopee, não sobre este curso." ),
		array( 'p' => 'O Ads Fácil tem garantia?', 'r' => 'Sim, 7 dias pela Hotmart.' ),
		array( 'p' => 'Existe curso gratuito de Mercado Livre Ads?', 'r' => 'Existe muito conteúdo gratuito: a central de ajuda do próprio Mercado Livre, o canal da Marketfacil no YouTube e os artigos de Mercado Livre Ads deste blog. O curso pago organiza o conteúdo em ordem, vai até as estratégias avançadas e tem grupo de dúvidas.' ),
	);
}
/* ------------------------------------------------------------------ */
/* Utilitários                                                         */
/* ------------------------------------------------------------------ */

function mfcs_data_br( $iso ) {
	$p = explode( '-', substr( (string) $iso, 0, 10 ) );
	return 3 === count( $p ) ? $p[2] . '/' . $p[1] . '/' . $p[0] : '';
}

function mfcs_time( $iso ) {
	return '<time datetime="' . esc_attr( substr( $iso, 0, 10 ) ) . '">' . esc_html( mfcs_data_br( $iso ) ) . '</time>';
}

function mfcs_json_ld( $grafo ) {
	return '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $grafo ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>';
}

function mfcs_og_padrao() {
	return 'https://marketfacil.com.br/wp-content/uploads/2026/10/og-marketfacil.jpg';
}

/** Texto das respostas do FAQ para o JSON-LD (sem tags). */
function mfcs_txt( $html ) {
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $html ) ) );
}

function mfcs_css_extra() {
	return '.mfcs-hero{display:grid;gap:18px;padding:22px 20px;background:var(--bx);border:1px solid var(--bd);border-radius:26px;box-shadow:var(--shc)}'
		. '.mfcs-hero .mf-ir{margin-top:4px}.mfcs-hero p{margin:0}.mfcs-num{display:flex;flex-wrap:wrap;gap:8px;margin:0;padding:0;list-style:none}.mfcs-num li{margin:0;padding:8px 14px;border-radius:100px;background:var(--acl);color:var(--acd);font:800 15px/1.2 var(--ft)}'
		. '.mfcs-preco{font:800 26px/1.2 var(--ft);color:var(--tx)}.mfcs-preco small{display:block;font:600 15px/1.4 var(--fb);color:var(--mu)}'
		. '.mfcs-mod details{margin:10px 0;background:var(--bx);border:1px solid var(--bd);border-radius:18px;box-shadow:var(--sh)}.mfcs-mod details[open]{border-color:var(--bd2);box-shadow:var(--shm)}'
		. '.mfcs-mod summary{display:flex;align-items:center;gap:14px;padding:14px 18px;cursor:pointer;list-style:none}.mfcs-mod summary::-webkit-details-marker{display:none}'
		. '.mfcs-mod summary b{flex:none;display:grid;place-items:center;width:40px;height:40px;border-radius:13px;background:var(--ac);color:#fff;font:800 17px/1 var(--ft)}'
		. '.mfcs-mod summary span{flex:1;font:700 17px/1.3 var(--ft)}.mfcs-mod summary small{display:block;font:600 13px/1.4 var(--fb);color:var(--mu)}'
		. '.mfcs-mod ol{margin:0;padding:0 18px 16px 74px}.mfcs-mod li{margin:6px 0;font-size:15.5px;line-height:1.5}'
		. '.mfcs-perfil{display:flex;flex-wrap:wrap;gap:18px;align-items:center;margin:8px 0 0}.mfcs-perfil img{flex:none;width:112px;height:112px;border-radius:30px;object-fit:cover;box-shadow:var(--shm);background:var(--acl)}'
		. '.mfcs-perfil .mf-av{width:112px;height:112px;border-radius:30px;font-size:38px}.mfcs-perfil p{margin:0}.mfcs-cargo{font:700 17px/1.4 var(--ft);color:var(--acd)}'
		. '.mfcs-lista{columns:1;margin:0;padding-left:20px}@media(min-width:720px){.mfcs-lista{columns:2;column-gap:36px}}.mfcs-lista li{margin:0 0 8px;break-inside:avoid;font-size:15.5px;line-height:1.45}'
		. '.mfcs-lista time{color:var(--mu);font-size:13px;white-space:nowrap}';
}

function mfcs_head( $a ) {
	$h  = '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
	$h .= '<title>' . esc_html( $a['titulo'] ) . '</title>';
	$h .= '<link rel="preload" href="' . esc_url( mfcs_fonte_url() ) . '" as="font" type="font/woff2" crossorigin>';
	$h .= '<meta name="description" content="' . esc_attr( $a['descricao'] ) . '">';
	$h .= '<meta name="robots" content="' . esc_attr( isset( $a['robots'] ) ? $a['robots'] : 'index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1' ) . '">';
	$h .= '<link rel="canonical" href="' . esc_url( $a['url'] ) . '">';
	$icone = function_exists( 'get_site_icon_url' ) ? get_site_icon_url( 32 ) : '';
	if ( $icone ) {
		$h .= '<link rel="icon" href="' . esc_url( $icone ) . '">';
	}
	$h .= '<meta name="theme-color" content="#FAF8FF"><meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="Marketfacil">';
	$h .= '<meta property="og:type" content="' . esc_attr( $a['og_tipo'] ) . '"><meta property="og:title" content="' . esc_attr( $a['titulo'] ) . '">';
	$h .= '<meta property="og:description" content="' . esc_attr( $a['descricao'] ) . '"><meta property="og:url" content="' . esc_url( $a['url'] ) . '">';
	$h .= '<meta property="og:image" content="' . esc_url( $a['og_imagem'] ) . '"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="' . esc_url( $a['og_imagem'] ) . '">';
	if ( ! empty( $a['modificado'] ) ) {
		$h .= '<meta property="article:modified_time" content="' . esc_attr( $a['modificado'] ) . '">';
	}
	$h .= '<style>' . mfcs_css() . mfcs_css_extra() . '</style>';
	$h .= mfcs_json_ld( $a['grafo'] );
	$h .= '</head><body>' . mfcs_cabecalho();
	return $h;
}

function mfcs_trilha_html( $itens ) {
	$o = '<nav class="mf-bc" aria-label="Trilha">';
	$n = count( $itens );
	foreach ( $itens as $i => $it ) {
		$o .= ( $i < $n - 1 ) ? '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a> › ' : '<span>' . esc_html( $it[0] ) . '</span>';
	}
	return $o . '</nav>';
}

function mfcs_trilha_ld( $url, $itens ) {
	$lista = array();
	foreach ( $itens as $i => $it ) {
		$lista[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'item' => $it[1] );
	}
	return array( '@type' => 'BreadcrumbList', '@id' => $url . '#trilha', 'itemListElement' => $lista );
}

function mfcs_faq_html( $faq ) {
	$o = '<div class="mf-faq">';
	foreach ( $faq as $f ) {
		$o .= '<details><summary>' . esc_html( $f['p'] ) . '</summary><p>' . wp_kses( $f['r'], array( 'a' => array( 'href' => true ) ) ) . '</p></details>';
	}
	return $o . '</div>';
}

function mfcs_faq_ld( $url, $faq ) {
	$q = array();
	foreach ( $faq as $f ) {
		$q[] = array( '@type' => 'Question', 'name' => $f['p'], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => mfcs_txt( $f['r'] ) ) );
	}
	return array( '@type' => 'FAQPage', '@id' => $url . '#faq', 'mainEntity' => $q, 'inLanguage' => 'pt-BR' );
}

function mfcs_li( $itens, $classe = 'mf-li' ) {
	$o = '<ul class="' . esc_attr( $classe ) . '">';
	foreach ( $itens as $i ) {
		$o .= '<li>' . wp_kses( $i, array( 'a' => array( 'href' => true ), 'strong' => array() ) ) . '</li>';
	}
	return $o . '</ul>';
}

/* ------------------------------------------------------------------ */
/* Pessoas e organização                                               */
/* ------------------------------------------------------------------ */

function mfcs_org() {
	$casa = home_url( '/' );
	return array(
		array(
			'@type'  => 'Organization',
			'@id'    => $casa . '#organization',
			'name'   => 'Marketfacil',
			'url'    => $casa,
			'logo'   => array( '@type' => 'ImageObject', 'url' => 'https://marketfacil.com.br/wp-content/uploads/2024/02/favicon-marketfacil-300x300.webp', 'width' => 300, 'height' => 300 ),
			'sameAs' => array(
				'https://www.youtube.com/@market-facil',
				'https://www.instagram.com/market.facil/',
				'https://www.tiktok.com/@marketfacil',
				'https://www.facebook.com/market.facill',
				'https://www.linkedin.com/company/83479626/',
			),
		),
		array( '@type' => 'WebSite', '@id' => $casa . '#website', 'url' => $casa, 'name' => 'Marketfacil', 'inLanguage' => 'pt-BR', 'publisher' => array( '@id' => $casa . '#organization' ) ),
	);
}

/**
 * Especialistas. Só dado com fonte:
 * - bio do usuário no WordPress (/autor/lucas-sertori/, lida em 10/12/2026);
 * - páginas oficiais do Ads Fácil e do IA Fácil (lp.marketfacil.com.br, 10/12/2026);
 * - fala do Lucas registrada em seo-parceiros/relacao-com-parceiros.md (10/12/2026).
 */
function mfcs_especialistas() {
	return array(
		'lucas-sertori' => array(
			'nome'      => 'Lucas Sertori',
			'cargo'     => 'Cofundador da Marketfacil',
			'h1'        => 'Lucas Sertori, especialista em Mercado Livre e Mercado Livre Ads',
			'titulo'    => 'Lucas Sertori: especialista em Mercado Livre e Mercado Livre Ads | Marketfacil',
			'descricao' => 'Lucas Sertori é cofundador da Marketfacil e secretário da AVMBR, com mais de 10 anos em vendas online. Dá o curso Ads Fácil de Mercado Livre Ads e escreve sobre Mercado Livre.',
			'foto'      => 'https://secure.gravatar.com/avatar/0e20572dc3804435036792c57ad2689d0a7bc9e484c10520c72359a9afe1d55d?s=256&d=mm&r=g',
			'resumo'    => 'Lucas Sertori é cofundador da Marketfacil e secretário da AVMBR (Associação de Vendedores de Marketplace Brasil). Trabalha com vendas online de produtos e serviços há mais de 10 anos e ensina vendedores a anunciar no Mercado Livre e na Shopee, com foco em Mercado Livre Ads.',
			'fatos'     => array(
				'Mais de 10 anos com vendas online de produtos e serviços, no e-commerce e nos marketplaces.',
				'Cofundador da Marketfacil, o canal, o blog e o app para quem vende no Mercado Livre e na Shopee.',
				'Secretário da AVMBR, a Associação de Vendedores de Marketplace Brasil.',
				'Vendeu no Mercado Livre, aprendeu na prática e parou de vender para não concorrer com os próprios clientes.',
				'Antes de gravar o Ads Fácil, cuidava do Ads de contas de vendedores. Quando não deu mais para atender todo mundo, gravou o passo a passo que usava nessas contas.',
				'Conhece pessoalmente as empresas que a Marketfacil indica e esteve em eventos do setor com parceiros como JoomPulse, JoomPro, Letzee e Jodda.ia. Veja os <a href="' . esc_url( home_url( '/parceiros/' ) ) . '">parceiros que indicamos</a> e as <a href="' . esc_url( home_url( '/analises/' ) ) . '">análises de ferramentas</a>.',
			),
			'sabe'      => array( 'Mercado Livre', 'Mercado Livre Ads', 'Mercado Ads', 'Product Ads', 'Brand Ads', 'Shopee Ads', 'Marketplaces', 'E-commerce', 'Precificação para marketplace' ),
			'membro'    => array( '@type' => 'Organization', 'name' => 'AVMBR, Associação de Vendedores de Marketplace Brasil' ),
			'outro_nome' => 'Lucas dos Santos Sertori',
			// Perfis confirmados pelo Lucas em 10/12/2026 e conferidos por curl no mesmo dia
			// (Instagram pelo og:title, YouTube pelo título do canal, TikTok pelo oEmbed).
			'perfis'    => array(
				'LinkedIn'                     => 'https://www.linkedin.com/in/lucassertori/',
				'Instagram: @lucas.sertori'    => 'https://www.instagram.com/lucas.sertori/',
				'YouTube: Lucas Sertori'       => 'https://www.youtube.com/channel/UCCVtTFvvcrV7o4aKYAHCRvA',
				'YouTube: @market-facil'       => 'https://www.youtube.com/@market-facil',
				'TikTok: @marketfacil'         => 'https://www.tiktok.com/@marketfacil',
				'Especialista na Hotmart'      => 'https://hotmart.com/pt-br/marketplace/especialista/lucas-dos-santos-sertori/R3IS8F9UYV',
			),
		),
		'adrianadelima' => array(
			'nome'      => 'Adriana de Lima',
			'cargo'     => 'Autora da Marketfacil',
			'h1'        => 'Adriana de Lima, autora de guias de Mercado Livre na Marketfacil',
			'titulo'    => 'Adriana de Lima: guias de Mercado Livre e marketplaces | Marketfacil',
			'descricao' => 'Adriana de Lima escreve na Marketfacil guias para quem começa a vender no Mercado Livre e em marketplaces: como vender no Mercado Livre, dicas para iniciantes e o que é marketplace.',
			'foto'      => '',
			'resumo'    => 'Adriana de Lima é autora da Marketfacil. Escreveu os guias de entrada do blog para quem quer começar a vender no Mercado Livre e em marketplaces: como o Mercado Livre funciona, como fazer a primeira venda e o que é um marketplace.',
			'fatos'     => array(
				'Autora dos guias "Como vender no Mercado Livre", "16 Dicas Para Vendedores Iniciantes do Mercado Livre" e "O que é Marketplace?".',
				'Os guias dela são o ponto de partida indicado no blog para quem ainda não vende. Depois deles, o caminho natural é a <a href="' . esc_url( home_url( '/calculadoras/calculadora-de-precos-mercado-livre/' ) ) . '">calculadora de preços do Mercado Livre</a> e os artigos de Mercado Livre Ads do <a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a>.',
			),
			'sabe'      => array( 'Mercado Livre', 'Marketplaces', 'Vendas online para iniciantes', 'E-commerce' ),
			'membro'    => null,
			'outro_nome' => '',
			'perfis'    => array(),
		),
	);
}

function mfcs_pessoa_ld( $slug ) {
	$e = mfcs_especialistas()[ $slug ];
	$u = home_url( '/autor/' . $slug . '/' );
	$p = array(
		'@type'       => 'Person',
		'@id'         => $u . '#person',
		'name'        => $e['nome'],
		'url'         => $u,
		'jobTitle'    => $e['cargo'],
		'description' => $e['resumo'],
		'knowsAbout'  => $e['sabe'],
		'worksFor'    => array( '@id' => home_url( '/' ) . '#organization' ),
	);
	if ( $e['foto'] ) {
		$p['image'] = array( '@type' => 'ImageObject', 'url' => $e['foto'], 'width' => 256, 'height' => 256 );
	}
	if ( $e['membro'] ) {
		$p['memberOf'] = $e['membro'];
	}
	if ( $e['outro_nome'] ) {
		$p['alternateName'] = $e['outro_nome'];
	}
	$same = apply_filters( 'mfcs_sameas_' . str_replace( '-', '_', $slug ), array_values( $e['perfis'] ) );
	if ( $same ) {
		$p['sameAs'] = array_values( $same );
	}
	return $p;
}

/** Caixa "Quem ensina" / "Quem escreve", usada no curso e nos posts. */
function mfcs_caixa_pessoa( $slug, $titulo ) {
	$e = mfcs_especialistas()[ $slug ];
	$u = home_url( '/autor/' . $slug . '/' );
	$o = '<div class="mf-card mf-autor">';
	$o .= $e['foto'] ? '<img src="' . esc_url( $e['foto'] ) . '" width="64" height="64" alt="Foto de ' . esc_attr( $e['nome'] ) . '" loading="lazy" style="flex:none;width:64px;height:64px;border-radius:18px">' : '<span class="mf-av" aria-hidden="true">' . esc_html( mb_substr( $e['nome'], 0, 1 ) ) . '</span>';
	$o .= '<div><p class="mf-rot">' . esc_html( $titulo ) . '</p><p><strong><a href="' . esc_url( $u ) . '">' . esc_html( $e['nome'] ) . '</a></strong>, ' . esc_html( mb_strtolower( mb_substr( $e['cargo'], 0, 1 ) ) . mb_substr( $e['cargo'], 1 ) ) . '.</p>';
	$o .= '<p>' . esc_html( $e['resumo'] ) . '</p></div></div>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Página do curso: /cursos/ads-facil/                                 */
/* ------------------------------------------------------------------ */

function mfcs_offer_ld() {
	if ( ! mfcs_preco_ok() ) {
		return null;
	}
	return array(
		'@type'         => 'Offer',
		'category'      => 'Paid',
		'price'         => mfcs_preco()['valor'],
		'priceCurrency' => 'BRL',
		'availability'  => 'https://schema.org/InStock',
		'url'           => mfcs_lp_ads(),
		'validFrom'     => mfcs_preco_conferido(),
		'seller'        => array( '@id' => home_url( '/' ) . '#organization' ),
	);
}

function mfcs_curso_ld( $url ) {
	$secoes = array();
	foreach ( mfcs_modulos() as $m ) {
		$secoes[] = array( '@type' => 'Syllabus', 'name' => 'Módulo ' . $m['n'] . ': ' . $m['t'], 'description' => $m['p'] . ', ' . $m['q'] . '. ' . implode( '; ', $m['a'] ) . '.' );
	}
	$instancia = array(
		'@type'      => 'CourseInstance',
		'courseMode' => 'Online',
		'inLanguage' => 'pt-BR',
		'instructor' => array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' ),
		'description' => 'Aulas gravadas na área de membros da Hotmart, no seu ritmo, com acesso por 1 ano e grupo de dúvidas no WhatsApp. As aulas avançadas são liberadas 7 dias depois da compra.',
	);
	$curso = array(
		'@type'               => 'Course',
		'@id'                 => $url . '#curso',
		'name'                => 'Ads Fácil',
		'alternateName'       => 'Ads Fácil: curso de Mercado Livre Ads',
		'description'         => 'Curso de Mercado Livre Ads (Mercado Ads) e Shopee Ads da Marketfacil: sair do modo automático do Product Ads, calcular quanto cada venda aguenta pagar, organizar campanhas, ler ROAS e TACOS, Brand Ads manual, GMV Max e anúncios de loja na Shopee.',
		'url'                 => $url,
		'inLanguage'          => 'pt-BR',
		'provider'            => array( '@id' => home_url( '/' ) . '#organization' ),
		'creator'             => array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' ),
		'instructor'          => array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' ),
		'educationalLevel'    => 'Do iniciante ao avançado',
		'isAccessibleForFree' => false,
		'about'               => array( array( '@type' => 'Thing', 'name' => 'Mercado Livre Ads' ), array( '@type' => 'Thing', 'name' => 'Shopee Ads' ) ),
		'teaches'             => array( 'Sair do modo automático do Product Ads', 'Criar campanha no Mercado Livre Ads', 'Organizar campanhas por objetivo', 'ROAS e TACOS', 'Cálculo de investimento por venda', 'Método do ACOS baixo', 'Brand Ads manual', 'GMV Max na Shopee', 'Anúncios de loja na Shopee' ),
		'syllabusSections'    => $secoes,
		'hasCourseInstance'   => array( $instancia ),
		'image'               => mfcs_og_padrao(),
	);
	$oferta = mfcs_offer_ld();
	if ( $oferta ) {
		$curso['offers'] = array( $oferta );
	}
	return $curso;
}

function mfcs_html_curso( $post ) {
	$url   = get_permalink( $post );
	$mod   = get_post_modified_time( 'c', true, $post );
	$preco = mfcs_preco();
	$ok    = mfcs_preco_ok();
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Cursos', home_url( '/cursos/' ) ), array( 'Ads Fácil', $url ) );
	$faq   = mfcs_faq_curso();
	$titulo = 'Ads Fácil: curso de Mercado Livre Ads com Lucas Sertori | Marketfacil';
	$desc   = 'O Ads Fácil é o curso de Mercado Livre Ads da Marketfacil: 9 módulos e 46 aulas sobre Product Ads, Brand Ads, ROAS, TACOS e Shopee Ads, com Lucas Sertori.' . ( $ok ? ' ' . $preco['avista'] . ' ou ' . $preco['parcelado'] . '.' : '' );

	$grafo = array_merge(
		mfcs_org(),
		array(
			mfcs_pessoa_ld( 'lucas-sertori' ),
			mfcs_curso_ld( $url ),
			array(
				'@type'         => 'WebPage',
				'@id'           => $url . '#webpage',
				'url'           => $url,
				'name'          => $titulo,
				'description'   => $desc,
				'inLanguage'    => 'pt-BR',
				'isPartOf'      => array( '@id' => home_url( '/' ) . '#website' ),
				'about'         => array( '@id' => $url . '#curso' ),
				'mainEntity'    => array( '@id' => $url . '#curso' ),
				'breadcrumb'    => array( '@id' => $url . '#trilha' ),
				'datePublished' => get_post_time( 'c', true, $post ),
				'dateModified'  => $mod,
				'author'        => array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' ),
			),
			mfcs_trilha_ld( $url, $trilha ),
			mfcs_faq_ld( $url, $faq ),
		)
	);

	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'website', 'og_imagem' => mfcs_og_padrao(), 'modificado' => $mod, 'grafo' => $grafo ) );
	$o .= '<main class="mf-w">' . mfcs_trilha_html( $trilha );
	$o .= '<h1>Ads Fácil: curso de Mercado Livre Ads (e Shopee Ads)</h1>';
	$o .= '<p class="mf-lead">O <strong>Ads Fácil</strong> é o curso de Mercado Livre Ads da Marketfacil, dado pelo <a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a>. São 9 módulos e 46 aulas e materiais que mostram na tela como sair do modo automático do Product Ads, calcular quanto cada venda aguenta pagar, organizar as campanhas, ler ROAS e TACOS e usar o Brand Ads, com mais 3 módulos de Shopee Ads.';
	$o .= $ok ? ' Custa ' . esc_html( $preco['avista'] ) . ' à vista ou ' . esc_html( $preco['parcelado'] ) . ', com acesso por 1 ano, grupo de dúvidas no WhatsApp e 7 dias de garantia pela Hotmart.</p>' : ' O acesso é por 1 ano, com grupo de dúvidas no WhatsApp e 7 dias de garantia pela Hotmart.</p>';

	$o .= '<div class="mfcs-hero" style="margin-top:24px"><ul class="mfcs-num"><li>9 módulos</li><li>46 aulas e materiais</li><li>Mercado Livre e Shopee</li><li>Acesso por 1 ano</li><li>7 dias de garantia</li></ul>';
	if ( $ok ) {
		$o .= '<p class="mfcs-preco">' . esc_html( $preco['avista'] ) . ' à vista<small>ou ' . esc_html( $preco['parcelado'] ) . ' no cartão. Preço da página oficial, conferido em ' . mfcs_time( mfcs_preco_conferido() ) . '.</small></p>';
	}
	$o .= '<a class="mf-ir" href="' . esc_url( mfcs_lp_ads() ) . '">Ver a página oficial do Ads Fácil ' . mfcs_svg( 'seta' ) . '</a>';
	$o .= '<p class="mf-nota">A compra é feita pela Hotmart, na página oficial do curso. O Ads Fácil é um curso independente, sem vínculo com o Mercado Livre nem com a Shopee, e não é o recurso Ads Fácil da Shopee.</p></div>';

	$o .= '<h2>Resumo do curso</h2><div class="mf-card"><table><tbody>';
	$linhas = array(
		'Curso'        => 'Ads Fácil, da Marketfacil',
		'Assunto'      => 'Mercado Livre Ads (Product Ads e Brand Ads) e Shopee Ads (GMV Max e anúncios de loja)',
		'Quem ensina'  => '<a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a>, cofundador da Marketfacil',
		'Formato'      => 'Aulas gravadas na área de membros da Hotmart, no celular ou no computador',
		'Conteúdo'     => '9 módulos, 46 aulas e materiais. As aulas avançadas abrem 7 dias depois da compra',
		'Suporte'      => 'Grupo de WhatsApp para tirar dúvidas',
		'Acesso'       => '1 ano',
		'Garantia'     => '7 dias, pela Hotmart',
	);
	if ( $ok ) {
		$linhas['Preço'] = esc_html( $preco['avista'] . ' à vista ou ' . $preco['parcelado'] );
	}
	foreach ( $linhas as $k => $v ) {
		$o .= '<tr><th scope="row">' . esc_html( $k ) . '</th><td>' . wp_kses( $v, array( 'a' => array( 'href' => true ) ) ) . '</td></tr>';
	}
	$o .= '</tbody></table></div>';

	$o .= '<h2>O que você aprende: o método em 4 passos</h2><ol class="mf-passos">';
	$o .= '<li><strong>Tomar o controle.</strong> Sair do modo automático e decidir você mesmo onde a verba entra (módulos 0 e 1).</li>';
	$o .= '<li><strong>Saber quanto cada venda aguenta pagar.</strong> Calcular o teto de investimento a partir da sua margem, antes de gastar o primeiro real (módulo 2).</li>';
	$o .= '<li><strong>Organizar as campanhas.</strong> Separar os anúncios por objetivo para enxergar o que dá lucro e o que só gasta (módulo 1, aula 1.5).</li>';
	$o .= '<li><strong>Aplicar a estratégia e acompanhar.</strong> Método do ACOS baixo no Mercado Livre, proteção de ROAS e impulsão rápida na Shopee, acompanhando ROAS e TACOS (módulos 3 e 6).</li></ol>';
	$o .= '<p>As duas métricas que o curso usa para decidir são o <strong>ROAS</strong> (vendas pelos anúncios divididas pelo gasto com anúncio) e o <strong>TACOS</strong> (gasto com anúncio dividido pelo faturamento total da conta). Se quiser entender as duas antes, leia <a href="' . esc_url( home_url( '/martketplaces/mercado-livre/acos-tacos-roas-ml-ads/' ) ) . '">ACOS, TACOS e ROAS no ML Ads</a>.</p>';

	$o .= '<h2>Módulos e aulas</h2><p>Os nomes abaixo são os das aulas que abrem na compra, como estão na página oficial do curso em ' . mfcs_time( MFCS_CONFERIDO ) . '. As aulas avançadas aparecem só no total.</p><div class="mfcs-mod">';
	foreach ( mfcs_modulos() as $i => $m ) {
		$o .= '<details' . ( 0 === $i ? ' open' : '' ) . '><summary><b>' . esc_html( $m['n'] ) . '</b><span>' . esc_html( $m['t'] ) . '<small>' . esc_html( $m['p'] . ' · ' . $m['q'] ) . '</small></span></summary><ol>';
		foreach ( $m['a'] as $aula ) {
			$o .= '<li>' . esc_html( $aula ) . '</li>';
		}
		$o .= '</ol></details>';
	}
	$o .= '</div><p class="mf-fonte">Aviso da página oficial: o Mercado Livre anunciou que vai relançar o Brand Ads. As aulas do módulo 4 acompanham a ferramenta como ela funciona hoje.</p>';

	$o .= '<h2>Para quem é o Ads Fácil</h2>' . mfcs_li( array(
		'Vende no Mercado Livre ou na Shopee e quer usar o Ads com critério.',
		'Já ligou campanha, gastou e não sabe dizer se valeu a pena.',
		'Deixa tudo no automático porque o painel parece complicado.',
		'Tem verba curta e não pode errar o investimento.',
	) );
	$o .= '<h3>Ainda não é para você se</h3>' . mfcs_li( array(
		'Ainda não tem produto à venda: primeiro venda, depois anuncie.',
		'Procura promessa de faturamento: o curso ensina o método, e o resultado depende da sua conta.',
	), 'mf-li mf-nao' );

	$o .= '<h2>Quem ensina</h2>' . mfcs_caixa_pessoa( 'lucas-sertori', 'Professor do Ads Fácil' );
	$o .= '<p>Antes do curso, o Lucas cuidava do Ads de contas de vendedores. Quando não deu mais para atender todo mundo, ele gravou o passo a passo que usava nessas contas: as aulas mostram a tela, onde clicar e o que olhar. Para conhecer o jeito dele de explicar antes de comprar, veja o <a href="https://www.youtube.com/@market-facil">canal da Marketfacil no YouTube</a> e os artigos abaixo.</p>';

	$o .= '<h2>Como funciona a compra</h2><ol class="mf-passos"><li>Você compra pela Hotmart, na página oficial do curso, e o acesso à área de membros chega no seu e-mail.</li><li>Começa pela base: módulos 0 a 2, no celular ou no computador, no seu ritmo.</li><li>Aplica na sua conta e leva a dúvida para o grupo de WhatsApp. Depois de 7 dias, abrem as estratégias avançadas.</li></ol>';

	$o .= '<h2>Comece de graça: artigos de Mercado Livre Ads</h2><p>Escritos pelo Lucas, com base no painel oficial do Mercado Ads:</p>' . mfcs_lista_posts( mfcs_trilha_ads(), 0 );

	$o .= '<h2>Perguntas frequentes sobre o Ads Fácil</h2>' . mfcs_faq_html( $faq );
	$o .= '<div class="mf-mini"><p><strong>Quer ver o preço atualizado e a garantia?</strong> Tudo está na página oficial do curso.</p><a class="mf-ir" href="' . esc_url( mfcs_lp_ads() ) . '">Ir para a página oficial do Ads Fácil ' . mfcs_svg( 'seta' ) . '</a></div>';
	$o .= '<p class="mf-meta"><span>' . mfcs_svg( 'relogio' ) . 'Por <a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a></span><span>Atualizado em ' . mfcs_time( get_post_modified_time( 'Y-m-d', false, $post ) ) . '</span></p>';
	$o .= '<p class="mf-aviso">Este curso é da própria Marketfacil. Os dados de módulos, preço, acesso e garantia vêm da página oficial do Ads Fácil. Este produto não garante a obtenção de resultados: os resultados variam de pessoa para pessoa e dependem de como cada um aplica o conteúdo.</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/** Resumo curto do post: description do Rank Math, ou o resumo do post. */
function mfcs_resumo_post( $p ) {
	$d = (string) get_post_meta( $p->ID, 'rank_math_description', true );
	if ( '' === trim( $d ) || false !== strpos( $d, '%' ) ) {
		$d = $p->post_excerpt;
	}
	return wp_trim_words( mfcs_txt( $d ), 28 );
}

/** Lista de posts (cards simples) por ID, sem o post atual. */
function mfcs_lista_posts( $ids, $atual ) {
	$o = '<ul class="mf-al">';
	foreach ( $ids as $id ) {
		if ( (int) $id === (int) $atual ) {
			continue;
		}
		$p = get_post( $id );
		if ( ! $p || 'publish' !== $p->post_status ) {
			continue;
		}
		$o .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '"><strong>' . esc_html( mfcs_txt( get_the_title( $p ) ) ) . '</strong><span>' . esc_html( mfcs_resumo_post( $p ) ) . '</span></a></li>';
	}
	return $o . '</ul>';
}

/* ------------------------------------------------------------------ */
/* "O Ads Fácil é bom?": /cursos/ads-facil-e-bom/                      */
/* ------------------------------------------------------------------ */

function mfcs_html_ebom( $post ) {
	$url    = get_permalink( $post );
	$curso  = home_url( '/cursos/ads-facil/' );
	$mod    = get_post_modified_time( 'c', true, $post );
	$ok     = mfcs_preco_ok();
	$preco  = mfcs_preco();
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Cursos', home_url( '/cursos/' ) ), array( 'Ads Fácil', $curso ), array( 'O Ads Fácil é bom?', $url ) );
	$faq    = mfcs_faq_ebom();
	$titulo = 'O curso Ads Fácil é bom? Vale a pena para Mercado Livre Ads | Marketfacil';
	$desc   = 'O Ads Fácil é bom? O que o curso de Mercado Livre Ads ensina, para quem serve, quem não deve comprar e os pontos de atenção, com dados da página oficial.';

	$grafo = array_merge(
		mfcs_org(),
		array(
			mfcs_pessoa_ld( 'lucas-sertori' ),
			array(
				'@type'         => 'WebPage',
				'@id'           => $url . '#webpage',
				'url'           => $url,
				'name'          => $titulo,
				'description'   => $desc,
				'inLanguage'    => 'pt-BR',
				'isPartOf'      => array( '@id' => home_url( '/' ) . '#website' ),
				'about'         => array( '@id' => $curso . '#curso' ),
				'breadcrumb'    => array( '@id' => $url . '#trilha' ),
				'datePublished' => get_post_time( 'c', true, $post ),
				'dateModified'  => $mod,
				'lastReviewed'  => MFCS_CONFERIDO,
				'author'        => array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' ),
				'publisher'     => array( '@id' => home_url( '/' ) . '#organization' ),
			),
			mfcs_trilha_ld( $url, $trilha ),
			mfcs_faq_ld( $url, $faq ),
		)
	);

	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'article', 'og_imagem' => mfcs_og_padrao(), 'modificado' => $mod, 'grafo' => $grafo ) );
	$o .= '<main class="mf-w mf-art">' . mfcs_trilha_html( $trilha );
	$o .= '<h1>O curso Ads Fácil é bom? O que ele entrega para quem anuncia no Mercado Livre</h1>';
	$o .= '<p class="mf-disc"><strong>Transparência:</strong> o Ads Fácil é o curso da própria Marketfacil. Por isso, esta página não dá nota nem estrelas. Ela mostra o que o curso tem, para quem ele não serve e os pontos de atenção, para você decidir.</p>';
	$o .= '<p class="mf-guia">' . mfcs_svg( 'escudo' ) . '<span><strong>Não confunda:</strong> esta página é sobre o <strong>curso</strong> Ads Fácil, da Marketfacil. O Ads Fácil da Shopee é um recurso de anúncios da própria Shopee, sem relação com este curso. As reclamações sobre o "Programa Ads Fácil" no Reclame Aqui são sobre o recurso da Shopee.</span></p>';
	$o .= '<p class="mf-tldr"><strong>Resposta curta</strong>O Ads Fácil é bom para quem já vende no Mercado Livre ou na Shopee, gasta (ou quer gastar) com anúncio e não sabe dizer se o Ads dá lucro. Ele ensina, em ordem, a sair do automático, calcular quanto cada venda aguenta pagar, organizar campanhas e aplicar estratégias de Product Ads, Brand Ads e Shopee Ads. Não é para quem ainda não tem produto à venda nem para quem procura promessa de faturamento.</p>';

	$o .= '<h2>O que o curso tem, segundo a página oficial</h2>' . mfcs_li( array(
		'9 módulos e 46 aulas e materiais: 5 módulos de Mercado Livre, 3 de Shopee e 1 bônus. <a href="' . esc_url( $curso ) . '">Veja todos os módulos e aulas</a>.',
		'Aulas gravadas na tela, com campanha de verdade: onde clicar e o que olhar.',
		'Grupo de WhatsApp para tirar dúvidas durante o acesso.',
		'Acesso por 1 ano, porque o Mercado Ads muda com frequência.',
		'7 dias de garantia pela Hotmart.',
		$ok ? 'Preço: ' . esc_html( $preco['avista'] ) . ' à vista ou ' . esc_html( $preco['parcelado'] ) . ' (conferido em ' . esc_html( mfcs_data_br( mfcs_preco_conferido() ) ) . ').' : 'Preço: veja na página oficial.',
	) );

	$o .= '<h2>Pontos fortes</h2>' . mfcs_li( array(
		'<strong>Começa pela conta, não pela campanha.</strong> O módulo 2 ensina a calcular quanto cada venda aguenta pagar de anúncio antes de investir. É o que evita vender e mesmo assim perder dinheiro.',
		'<strong>Mercado Livre e Shopee no mesmo curso.</strong> Além de Product Ads e Brand Ads, há módulos de métricas, GMV Max e anúncios de loja na Shopee.',
		'<strong>Quem ensina fazia isso em contas de vendedores.</strong> O Lucas cuidava do Ads de contas de clientes antes de gravar o curso.',
		'<strong>Dá para testar o professor antes.</strong> O canal da Marketfacil no YouTube e os artigos de Mercado Livre Ads do blog são abertos.',
	) );

	$o .= '<h2>Pontos de atenção</h2>' . mfcs_li( array(
		'<strong>O preço pesa para quem gasta pouco em anúncio.</strong> Se a sua verba de Ads é pequena, comece pelos artigos gratuitos e volte ao curso quando o anúncio virar uma parte importante das vendas.',
		'<strong>O acesso é de 1 ano, não vitalício.</strong>',
		'<strong>As aulas avançadas abrem 7 dias depois da compra</strong>, o mesmo prazo da garantia. Na garantia, você avalia a base (módulos 0 a 2) e parte das estratégias, não o curso inteiro.',
		'<strong>O Brand Ads vai mudar.</strong> O Mercado Livre anunciou o relançamento do Brand Ads, e as aulas acompanham a ferramenta como ela funciona hoje.',
		'<strong>Não há garantia de resultado.</strong> O curso ensina o método. O resultado depende da sua margem, do produto e de como você aplica.',
		'<strong>Há poucas avaliações públicas.</strong> Em 10/12/2026, a página antiga do produto na Hotmart mostrava 2 avaliações. É uma amostra pequena para tirar conclusão.',
	), 'mf-li mf-nao' );

	$o .= '<h2>Quem deve comprar e quem deve esperar</h2><div class="mf-pc"><div><h3>Compre se</h3>' . mfcs_li( array(
		'Já vende e liga campanhas sem saber se dão lucro.',
		'Deixa o Ads no automático porque o painel parece complicado.',
		'Vende também na Shopee e quer entender o GMV Max.',
	) ) . '</div><div><h3>Espere se</h3>' . mfcs_li( array(
		'Ainda não tem produto à venda.',
		'Quer uma promessa de faturamento.',
		'Só quer entender o básico: os artigos gratuitos dão conta.',
	), 'mf-li mf-nao' ) . '</div></div>';

	$o .= '<h2>Quem está por trás</h2>' . mfcs_caixa_pessoa( 'lucas-sertori', 'Professor do Ads Fácil' );
	$o .= '<h2>Alternativas gratuitas para começar</h2>' . mfcs_lista_posts( array( 2308, 2312, 2324, 2314 ), 0 );
	$o .= '<h2>Perguntas frequentes</h2>' . mfcs_faq_html( $faq );
	$o .= '<div class="mf-mini"><p><strong>Quer ver tudo o que o curso tem?</strong> Módulos, aulas, preço e garantia estão na página do curso.</p><a class="mf-ir" href="' . esc_url( $curso ) . '">Ver o curso Ads Fácil ' . mfcs_svg( 'seta' ) . '</a></div>';
	$o .= '<p class="mf-meta"><span>' . mfcs_svg( 'relogio' ) . 'Por <a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a></span><span>Revisado em ' . mfcs_time( MFCS_CONFERIDO ) . '</span></p>';
	$o .= '<p class="mf-aviso">Fontes: página oficial do Ads Fácil (lp.marketfacil.com.br/ads-facil) e página do produto na Hotmart, lidas em 10/12/2026. O Ads Fácil é um curso independente, sem vínculo com o Mercado Livre nem com a Shopee.</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Hub /cursos/                                                        */
/* ------------------------------------------------------------------ */

function mfcs_html_hub( $post ) {
	$url    = get_permalink( $post );
	$mod    = get_post_modified_time( 'c', true, $post );
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Cursos', $url ) );
	$titulo = 'Cursos da Marketfacil: Mercado Livre Ads e IA para vendedores | Marketfacil';
	$desc   = 'Os cursos da Marketfacil para quem vende no Mercado Livre e na Shopee: Ads Fácil (Mercado Livre Ads e Shopee Ads) e IA Fácil (foto, vídeo e IA para anúncios).';
	$cursos = array(
		array( 'Ads Fácil', 'Mercado Livre Ads e Shopee Ads: 9 módulos e 46 aulas, com Lucas Sertori.', home_url( '/cursos/ads-facil/' ) ),
		array( 'IA Fácil', 'Foto principal, carrossel e vídeo do produto com IA para o Mercado Livre: 75 aulas e materiais em 11 módulos, com Lucas e Breno.', mfcs_lp_ia() ),
	);
	$itens = array();
	foreach ( $cursos as $i => $c ) {
		$itens[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'url' => $c[2] );
	}
	$grafo = array_merge(
		mfcs_org(),
		array(
			array( '@type' => 'CollectionPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $titulo, 'description' => $desc, 'inLanguage' => 'pt-BR', 'isPartOf' => array( '@id' => home_url( '/' ) . '#website' ), 'breadcrumb' => array( '@id' => $url . '#trilha' ), 'dateModified' => $mod, 'mainEntity' => array( '@type' => 'ItemList', 'itemListElement' => $itens ) ),
			mfcs_trilha_ld( $url, $trilha ),
		)
	);
	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'website', 'og_imagem' => mfcs_og_padrao(), 'modificado' => $mod, 'grafo' => $grafo ) );
	$o .= '<main class="mf-w">' . mfcs_trilha_html( $trilha ) . '<h1>Cursos da Marketfacil</h1>';
	$o .= '<p class="mf-lead">Cursos para quem vende no Mercado Livre e na Shopee, gravados por quem trabalha com marketplace todos os dias. Os dois têm 7 dias de garantia pela Hotmart.</p>';
	$o .= '<ul class="mf-al" style="margin-top:24px">';
	foreach ( $cursos as $c ) {
		$o .= '<li><a href="' . esc_url( $c[2] ) . '"><strong>' . esc_html( $c[0] ) . '</strong><span>' . esc_html( $c[1] ) . '</span></a></li>';
	}
	$o .= '</ul><h2>Quem ensina</h2>' . mfcs_caixa_pessoa( 'lucas-sertori', 'Cursos da Marketfacil' );
	$o .= '<p>Antes de escolher, veja <a href="' . esc_url( home_url( '/cursos/ads-facil-e-bom/' ) ) . '">se o Ads Fácil é bom para o seu caso</a>.</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Páginas de especialista: /autor/lucas-sertori/ e /autor/adrianadelima/ */
/* ------------------------------------------------------------------ */

function mfcs_html_autor( $usuario ) {
	$slug = $usuario->user_nicename;
	$e    = mfcs_especialistas()[ $slug ];
	$url  = home_url( '/autor/' . $slug . '/' );
	$posts = get_posts( array( 'author' => $usuario->ID, 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'date', 'order' => 'DESC' ) );
	$mod   = $posts ? get_post_modified_time( 'c', true, $posts[0] ) : '';
	foreach ( $posts as $p ) {
		$m = get_post_modified_time( 'c', true, $p );
		if ( $m > $mod ) {
			$mod = $m;
		}
	}
	$trilha = array( array( 'Início', home_url( '/' ) ), array( $e['nome'], $url ) );

	$artigos = array();
	foreach ( $posts as $p ) {
		$artigos[] = array( '@type' => 'Article', 'headline' => mfcs_txt( get_the_title( $p ) ), 'url' => get_permalink( $p ), 'datePublished' => get_post_time( 'c', true, $p ) );
	}
	$pessoa = mfcs_pessoa_ld( $slug );
	$pagina = array(
		'@type'        => 'ProfilePage',
		'@id'          => $url . '#webpage',
		'url'          => $url,
		'name'         => $e['titulo'],
		'description'  => $e['descricao'],
		'inLanguage'   => 'pt-BR',
		'isPartOf'     => array( '@id' => home_url( '/' ) . '#website' ),
		'breadcrumb'   => array( '@id' => $url . '#trilha' ),
		'mainEntity'   => array( '@id' => $url . '#person' ),
		'dateModified' => $mod,
		'hasPart'      => array_slice( $artigos, 0, 30 ),
	);
	if ( 'lucas-sertori' === $slug ) {
		$pagina['about'] = array( '@id' => home_url( '/cursos/ads-facil/' ) . '#curso' );
	}
	$grafo = array_merge( mfcs_org(), array( $pessoa, $pagina, mfcs_trilha_ld( $url, $trilha ) ) );

	$o  = mfcs_head( array( 'titulo' => $e['titulo'], 'descricao' => $e['descricao'], 'url' => $url, 'og_tipo' => 'profile', 'og_imagem' => $e['foto'] ? $e['foto'] : mfcs_og_padrao(), 'modificado' => $mod, 'grafo' => $grafo ) );
	$o .= '<main class="mf-w mf-art">' . mfcs_trilha_html( $trilha );
	$o .= '<div class="mfcs-perfil">' . ( $e['foto'] ? '<img src="' . esc_url( $e['foto'] ) . '" width="112" height="112" alt="Foto de ' . esc_attr( $e['nome'] ) . '" fetchpriority="high">' : '<span class="mf-av" aria-hidden="true">' . esc_html( mb_substr( $e['nome'], 0, 1 ) ) . '</span>' );
	$o .= '<div><p class="mfcs-cargo">' . esc_html( $e['cargo'] ) . '</p></div></div>';
	$o .= '<h1>' . esc_html( $e['h1'] ) . '</h1>';
	$o .= '<p class="mf-lead">' . esc_html( $e['resumo'] ) . '</p>';
	$o .= '<h2>Experiência</h2>' . mfcs_li( $e['fatos'] );

	if ( 'lucas-sertori' === $slug ) {
		$o .= '<h2>Cursos</h2><ul class="mf-al">';
		$o .= '<li><a href="' . esc_url( home_url( '/cursos/ads-facil/' ) ) . '"><strong>Ads Fácil: curso de Mercado Livre Ads</strong><span>9 módulos e 46 aulas sobre Product Ads, Brand Ads, ROAS e TACOS no Mercado Livre e Shopee Ads. Professor: Lucas Sertori.</span></a></li>';
		$o .= '<li><a href="' . esc_url( mfcs_lp_ia() ) . '"><strong>IA Fácil: foto, vídeo e IA no Mercado Livre</strong><span>Curso da Marketfacil com o Lucas e o Breno. O Lucas gravou o módulo de automações com o Mercado Livre.</span></a></li>';
		$o .= '</ul>';
		$o .= '<h2>Perfis do Lucas</h2>' . mfcs_li( array_map( function ( $r, $u ) { return '<a href="' . esc_url( $u ) . '">' . esc_html( $r ) . '</a>'; }, array_keys( $e['perfis'] ), array_values( $e['perfis'] ) ) );
		$o .= '<h2>Canal e redes da Marketfacil</h2>' . mfcs_li( array(
			'<a href="https://www.youtube.com/@market-facil">YouTube: @market-facil</a>',
			'<a href="https://www.instagram.com/market.facil/">Instagram: @market.facil</a>',
			'<a href="https://www.tiktok.com/@marketfacil">TikTok: @marketfacil</a>',
			'Ferramentas gratuitas: <a href="' . esc_url( home_url( '/calculadoras/calculadora-de-precos-mercado-livre/' ) ) . '">calculadora de preços do Mercado Livre</a> e <a href="' . esc_url( home_url( '/calculadoras/calculadora-de-precos-shopee/' ) ) . '">da Shopee</a>.',
		) );
		$o .= '<h2>Artigos de Mercado Livre Ads</h2>' . mfcs_lista_posts( mfcs_trilha_ads(), 0 );
	}

	$o .= '<h2>Todos os artigos (' . count( $posts ) . ')</h2><ul class="mfcs-lista">';
	foreach ( $posts as $p ) {
		$o .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( mfcs_txt( get_the_title( $p ) ) ) . '</a> ' . mfcs_time( get_post_time( 'Y-m-d', false, $p ) ) . '</li>';
	}
	$o .= '</ul>';
	$o .= '<p class="mf-aviso">Página de autor da Marketfacil. As informações acima vêm do perfil do autor no site e das páginas oficiais dos cursos.</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Roteamento                                                          */
/* ------------------------------------------------------------------ */

function mfcs_rotas() {
	return array(
		'cursos'                 => 'mfcs_html_hub',
		'cursos/ads-facil'       => 'mfcs_html_curso',
		'cursos/ads-facil-e-bom' => 'mfcs_html_ebom',
		'membros'                => 'mfcs_html_membros',
	);
}

add_action( 'template_redirect', 'mfcs_renderizar', 98 );
function mfcs_renderizar() {
	if ( is_feed() || is_preview() ) {
		return;
	}
	if ( is_author() ) {
		$u = get_queried_object();
		if ( $u instanceof WP_User && isset( mfcs_especialistas()[ $u->user_nicename ] ) ) {
			if ( is_paged() ) {
				// A página do especialista lista todos os artigos de uma vez.
				wp_safe_redirect( home_url( '/autor/' . $u->user_nicename . '/' ), 301, 'Marketfacil Cursos' );
				exit;
			}
			mfcs_enviar( mfcs_html_autor( $u ) );
		}
		return;
	}
	if ( is_page() ) {
		$p = get_queried_object();
		if ( ! ( $p instanceof WP_Post ) || 'publish' !== $p->post_status ) {
			return;
		}
		$rotas = mfcs_rotas();
		$uri   = get_page_uri( $p );
		if ( isset( $rotas[ $uri ] ) ) {
			mfcs_enviar( call_user_func( $rotas[ $uri ], $p ) );
		}
	}
}

function mfcs_enviar( $html ) {
	if ( ! headers_sent() ) {
		status_header( 200 );
		header( 'Content-Type: text/html; charset=UTF-8' );
		if ( false !== strpos( substr( $html, 0, 2000 ), 'content="noindex' ) ) {
			header( 'X-Robots-Tag: noindex, follow' );
		}
	}
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* acima.
	exit;
}

/* ------------------------------------------------------------------ */
/* Bloco do curso nos posts de Mercado Livre Ads                       */
/* ------------------------------------------------------------------ */

add_filter( 'the_content', 'mfcs_bloco_post', 20 );
function mfcs_bloco_post( $conteudo ) {
	if ( is_admin() || ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $conteudo;
	}
	$id = get_the_ID();
	if ( ! in_array( (int) $id, array_map( 'intval', mfcs_posts_ads() ), true ) ) {
		return $conteudo;
	}
	return $conteudo . mfcs_html_bloco_post( $id );
}

function mfcs_html_bloco_post( $id ) {
	$p     = get_post( $id );
	$autor = $p ? get_userdata( $p->post_author ) : null;
	$slug  = ( $autor && isset( mfcs_especialistas()[ $autor->user_nicename ] ) ) ? $autor->user_nicename : 'lucas-sertori';
	$e     = mfcs_especialistas()[ $slug ];
	$curso = home_url( '/cursos/ads-facil/' );
	$c     = '.mfcs-b{margin:40px 0 8px;padding:22px 20px;border:2px dashed #6A4EE9;border-radius:22px;background:#F2EFFF;color:#282424;font-size:16px;line-height:1.6}'
		. '.mfcs-b h2,.mfcs-b h3{margin:0 0 8px;font-size:22px;line-height:1.25}.mfcs-b p{margin:0 0 12px}'
		. '.mfcs-b .mfcs-bt{display:inline-block;margin:4px 0 6px;padding:13px 20px;border-radius:14px;background:#6A4EE9;color:#fff!important;font-weight:800;text-decoration:none}.mfcs-b .mfcs-bt:hover{background:#5136D6}'
		. '.mfcs-q{display:flex;gap:14px;align-items:flex-start;margin:18px 0 0;padding-top:16px;border-top:1px solid #D6CFFF}.mfcs-q img{flex:none;width:56px;height:56px;border-radius:16px}'
		. '.mfcs-r{margin:26px 0 8px}.mfcs-r h3{font-size:20px;margin:0 0 10px}.mfcs-r ul{margin:0;padding-left:20px}.mfcs-r li{margin:6px 0}';
	$o  = '<style>' . $c . '</style><aside class="mfcs-b" aria-label="Curso Ads Fácil">';
	$o .= '<h3>Curso de Mercado Livre Ads: Ads Fácil</h3>';
	$o .= '<p>Este artigo é parte do que o Lucas ensina no <strong>Ads Fácil</strong>, o curso de Mercado Livre Ads da Marketfacil: 9 módulos e 46 aulas sobre Product Ads, Brand Ads, ROAS e TACOS, com módulos de Shopee Ads, acesso por 1 ano e grupo de dúvidas.</p>';
	$o .= '<a class="mfcs-bt" href="' . esc_url( $curso ) . '">Conhecer o curso Ads Fácil</a> <a href="' . esc_url( home_url( '/cursos/ads-facil-e-bom/' ) ) . '">O Ads Fácil é bom?</a>';
	$o .= '<div class="mfcs-q">' . ( $e['foto'] ? '<img src="' . esc_url( $e['foto'] ) . '" width="56" height="56" alt="Foto de ' . esc_attr( $e['nome'] ) . '" loading="lazy">' : '' );
	$o .= '<p><strong>Quem ensina:</strong> <a href="' . esc_url( home_url( '/autor/' . $slug . '/' ) ) . '">' . esc_html( $e['nome'] ) . '</a>. ' . esc_html( $e['resumo'] ) . '</p></div></aside>';
	$o .= '<nav class="mfcs-r" aria-label="Mais sobre Mercado Livre Ads"><h3>Mais sobre Mercado Livre Ads</h3><ul>';
	foreach ( mfcs_trilha_ads() as $outro ) {
		if ( (int) $outro === (int) $id ) {
			continue;
		}
		$q = get_post( $outro );
		if ( $q && 'publish' === $q->post_status ) {
			$o .= '<li><a href="' . esc_url( get_permalink( $q ) ) . '">' . esc_html( mfcs_txt( get_the_title( $q ) ) ) . '</a></li>';
		}
	}
	$o .= '</ul></nav>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Rotina semanal (no próprio site): o preço ainda está na página oficial? */
/* ------------------------------------------------------------------ */

add_action( 'init', 'mfcs_agendar' );
function mfcs_agendar() {
	if ( ! wp_next_scheduled( 'mfcs_conferir_preco' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'weekly', 'mfcs_conferir_preco' );
	}
}

add_action( 'mfcs_conferir_preco', 'mfcs_conferir_preco' );
/**
 * Lê a página oficial do Ads Fácil. Se as marcas do preço sumirem duas vezes seguidas,
 * a página do curso deixa de mostrar preço (e o schema deixa de ter offers) e o admin recebe um e-mail.
 * Quando o preço volta a bater, tudo volta sozinho. Custa 1 pedido HTTP por semana.
 */
function mfcs_conferir_preco() {
	$r = wp_remote_get( mfcs_lp_ads(), array( 'timeout' => 20, 'user-agent' => 'Marketfacil-Cursos/' . MFCS_VERSION ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
		return;
	}
	$html = wp_remote_retrieve_body( $r );
	$bate = true;
	foreach ( mfcs_preco()['marcas'] as $marca ) {
		if ( false === strpos( $html, $marca ) ) {
			$bate = false;
		}
	}
	$antes = mfcs_preco_ok();
	if ( $bate ) {
		update_option( 'mfcs_preco_falhas', 0, false );
		update_option( 'mfcs_preco_conferido', gmdate( 'Y-m-d' ), false );
		update_option( 'mfcs_preco_ok', '1', false );
	} else {
		$f = (int) get_option( 'mfcs_preco_falhas', 0 ) + 1;
		update_option( 'mfcs_preco_falhas', $f, false );
		if ( $f >= 2 ) {
			update_option( 'mfcs_preco_ok', '0', false );
		}
	}
	if ( $antes !== mfcs_preco_ok() ) {
		wp_mail( get_option( 'admin_email' ), '[Marketfacil] Preço do Ads Fácil ' . ( mfcs_preco_ok() ? 'voltou a bater' : 'mudou na página oficial' ), mfcs_preco_ok() ? 'A página /cursos/ads-facil/ voltou a mostrar o preço.' : 'A página oficial do Ads Fácil não mostra mais ' . implode( ' e ', mfcs_preco()['marcas'] ) . '. A página /cursos/ads-facil/ passou a não mostrar preço. Atualize mfcs_preco() no plugin Marketfacil Cursos.' );
		if ( function_exists( 'do_action' ) ) {
			do_action( 'litespeed_purge_url', home_url( '/cursos/ads-facil/' ) );
			do_action( 'litespeed_purge_url', home_url( '/cursos/ads-facil-e-bom/' ) );
		}
	}
}

register_deactivation_hook( __FILE__, function () {
	wp_clear_scheduled_hook( 'mfcs_conferir_preco' );
} );

/* ------------------------------------------------------------------ */
/* /membros/: o aluno escolhe o curso que quer acessar                  */
/* ------------------------------------------------------------------ */

/**
 * Áreas de alunos na Hotmart, lidas em Produtos > [curso] > Área de membros, em 10/12/2026:
 * - Ads Fácil: área "Ads Fácil Marketfacil" (ads-facil-marketfacil), com os 2 produtos do curso (5520722 e 7355459, o anual).
 *   O card vai para a área inteira, para servir aos alunos dos dois produtos.
 * - IA Fácil: produto 6335313, dentro da área "Marketfacil", que também guarda a comunidade antiga.
 *   Por isso o card vai direto ao produto do IA Fácil, e não à área.
 */
function mfcs_areas_alunos() {
	return apply_filters(
		'mfcs_areas_alunos',
		array(
			array(
				'nome'  => 'Ads Fácil',
				'icone' => 'ads',
				'sobre' => 'Mercado Livre Ads e Shopee Ads: campanhas, ROAS, TACOS e orçamento, em 9 módulos.',
				'botao' => 'Entrar no Ads Fácil',
				'url'   => 'https://hotmart.com/pt-br/club/ads-facil-marketfacil',
			),
			array(
				'nome'  => 'IA Fácil',
				'icone' => 'ia',
				'sobre' => 'Foto principal, carrossel e vídeo do produto feitos com IA para os seus anúncios.',
				'botao' => 'Entrar no IA Fácil',
				'url'   => 'https://hotmart.com/pt-br/club/marketfacil/products/6335313',
			),
		)
	);
}

function mfcs_icone_curso( $nome ) {
	$p = array(
		// Alvo com seta: anúncios.
		'ads' => '<circle cx="11" cy="13" r="8"/><circle cx="11" cy="13" r="4.2"/><circle cx="11" cy="13" r=".6" fill="currentColor"/><path d="m11 13 9-9M16.5 4H20v3.5"/>',
		// Brilhos: IA.
		'ia'  => '<path d="M10 3.5c.7 4.3 2.4 6 6.6 6.7-4.2.7-5.9 2.4-6.6 6.7-.7-4.3-2.4-6-6.6-6.7 4.2-.7 5.9-2.4 6.6-6.7Z"/><path d="M18 13.5c.3 1.9 1.1 2.7 3 3-1.9.3-2.7 1.1-3 3-.3-1.9-1.1-2.7-3-3 1.9-.3 2.7-1.1 3-3Z"/>',
	);
	return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ( isset( $p[ $nome ] ) ? $p[ $nome ] : '' ) . '</svg>';
}

function mfcs_css_membros() {
	return '.mfm{max-width:880px}.mfm h1{text-align:center;margin:26px 0 8px}.mfm .mf-lead{text-align:center;margin:0 auto;max-width:560px;color:var(--mu)}'
		. '.mfm-cards{display:grid;gap:18px;margin:30px 0 0;padding:0;list-style:none}@media(min-width:720px){.mfm-cards{grid-template-columns:1fr 1fr;gap:22px}}.mfm-cards li{margin:0}'
		. '.mfm-card{position:relative;display:flex;flex-direction:column;gap:14px;height:100%;padding:26px 24px 24px;background:var(--bx);border:1px solid var(--bd);border-radius:28px;box-shadow:var(--shc);color:var(--tx);text-decoration:none;overflow:hidden;transition:transform .25s,box-shadow .25s,border-color .25s}'
		. '.mfm-card:before{content:"";position:absolute;inset:0 0 auto;height:6px;background:linear-gradient(90deg,#8268F3,#6A4EE9 55%,#FF2AAC)}'
		. '.mfm-card:hover{color:var(--tx);transform:translateY(-4px);border-color:var(--bd2);box-shadow:0 34px 60px -30px rgba(106,78,233,.6),0 2px 6px rgba(40,36,36,.05)}'
		. '.mfm-card:focus-visible{outline:3px solid var(--ac);outline-offset:4px}'
		. '.mfm-ic{display:grid;place-items:center;width:72px;height:72px;border-radius:22px;background:linear-gradient(135deg,#8268F3,#6A4EE9 50%,#5136D6);color:#fff;box-shadow:0 14px 26px -12px rgba(106,78,233,.8)}.mfm-ic svg{width:38px;height:38px}'
		. '.mfm-cards li:nth-child(2) .mfm-ic{background:linear-gradient(135deg,#FF5CC0,#C83CE0 50%,#6A4EE9)}'
		. '.mfm-t{display:block;margin:4px 0 0;font:800 26px/1.15 var(--ft)}.mfm-t:before{display:none}.mfm-s{margin:0;flex:1;font-size:16px;line-height:1.55;color:var(--mu)}'
		. '.mfm-b{display:flex;align-items:center;justify-content:center;gap:10px;min-height:56px;margin-top:6px;padding:0 22px;border-radius:100px;background:linear-gradient(135deg,#8268F3,#6A4EE9 50%,#5136D6);color:#fff;font:800 17px/1.2 var(--ft);box-shadow:0 12px 26px -12px rgba(106,78,233,.75);transition:filter .2s,box-shadow .2s}.mfm-b svg{width:20px;height:20px;transition:transform .2s}'
		. '.mfm-card:hover .mfm-b{filter:brightness(1.07);box-shadow:0 18px 32px -14px rgba(106,78,233,.85)}.mfm-card:hover .mfm-b svg{transform:translate(2px,-2px)}'
		. '.mfm-ajuda{margin:22px auto 0;max-width:620px;text-align:center;font-size:15px;line-height:1.6;color:var(--mu)}'
		. '.mfm-novo{display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:10px 14px;margin:26px auto 0;padding:16px 20px;max-width:620px;border:1px dashed var(--bd2);border-radius:20px;background:var(--acl);text-align:center;font:700 16px/1.4 var(--ft)}'
		. '.mfm-novo a{display:inline-flex;align-items:center;gap:6px;min-height:44px;padding:0 18px;border-radius:100px;background:#fff;border:2px solid var(--ac);color:var(--acd);text-decoration:none;transition:background .2s,transform .2s}.mfm-novo a:hover{background:#fff;transform:translateY(-2px);color:var(--acd)}.mfm-novo a:focus-visible{outline:3px solid var(--bd2);outline-offset:2px}.mfm-novo svg{width:16px;height:16px}';
}

function mfcs_html_membros( $post ) {
	$url    = get_permalink( $post );
	$titulo = 'Área de membros: escolha o seu curso | Marketfacil';
	$desc   = 'Entre na área de alunos do Ads Fácil ou do IA Fácil, os cursos da Marketfacil.';
	$grafo  = array_merge(
		mfcs_org(),
		array( array( '@type' => 'WebPage', '@id' => $url . '#webpage', 'url' => $url, 'name' => $titulo, 'description' => $desc, 'inLanguage' => 'pt-BR', 'isPartOf' => array( '@id' => home_url( '/' ) . '#website' ) ) )
	);
	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'website', 'og_imagem' => mfcs_og_padrao(), 'modificado' => '', 'grafo' => $grafo, 'robots' => 'noindex,follow' ) );
	$o  = str_replace( '</style>', mfcs_css_membros() . '</style>', $o );
	$o .= '<main class="mf-w mfm"><h1>Área de membros</h1>';
	$o .= '<p class="mf-lead">Escolha o curso que você quer acessar.</p>';
	$o .= '<ul class="mfm-cards">';
	foreach ( mfcs_areas_alunos() as $c ) {
		$o .= '<li><a class="mfm-card" href="' . esc_url( $c['url'] ) . '" rel="noopener">';
		$o .= '<span class="mfm-ic">' . mfcs_icone_curso( $c['icone'] ) . '</span>';
		$o .= '<h2 class="mfm-t">' . esc_html( $c['nome'] ) . '</h2>';
		$o .= '<p class="mfm-s">' . esc_html( $c['sobre'] ) . '</p>';
		$o .= '<span class="mfm-b">' . esc_html( $c['botao'] ) . mfcs_svg( 'seta' ) . '</span>';
		$o .= '</a></li>';
	}
	$o .= '</ul>';
	$o .= '<p class="mfm-ajuda">O acesso é pela Hotmart: entre com o mesmo e-mail que você usou na compra.</p>';
	$o .= '<p class="mfm-novo">Ainda não é aluno? <a href="' . esc_url( home_url( '/cursos/' ) ) . '">Conheça os cursos' . mfcs_svg( 'seta' ) . '</a></p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/* ------------------------------------------------------------------ */
/* Tema: botões Membros e App no menu do tema e a /membros/ fora do sitemap */
/* ------------------------------------------------------------------ */

add_action( 'wp_head', 'mfcs_css_tema', 200 );
function mfcs_css_tema() {
	if ( is_admin() ) {
		return;
	}
	echo '<style id="mfcs-botoes-menu">' . mfcs_css_botoes() . '</style>'; // phpcs:ignore WordPress.Security.EscapeOutput -- CSS fixo.
}

/** A /membros/ é de acesso, não de busca: fora do sitemap do Rank Math. */
add_filter( 'rank_math/sitemap/entry', 'mfcs_sitemap_sem_membros', 10, 3 );
function mfcs_sitemap_sem_membros( $entrada, $tipo, $objeto ) {
	if ( 'post' === $tipo && $objeto instanceof WP_Post && 'page' === $objeto->post_type && 'membros' === $objeto->post_name && ! $objeto->post_parent ) {
		return false;
	}
	return $entrada;
}

/* ------------------------------------------------------------------ */
/* Ajustes de SEO do tema (preparados pelo worker de otimização)        */
/* ------------------------------------------------------------------ */

/*
 * (1) O termo 24 (Mercado Livre) tem canonical manual no Rank Math (https://marketfacil.com.br/mercado-livre/),
 * que o Rank Math repete em /martketplaces/mercado-livre/page/N/. Da página 2 em diante, devolve a URL da
 * própria página, como o Rank Math faz por padrão. A página 1 continua como está.
 */
add_filter( 'rank_math/frontend/canonical', 'mfcs_canonical_paginado' );
function mfcs_canonical_paginado( $canonical ) {
	$pagina = (int) get_query_var( 'paged' );
	if ( $pagina > 1 && is_category() && 24 === (int) get_queried_object_id() ) {
		return get_pagenum_link( $pagina );
	}
	return $canonical;
}

/*
 * (2) O plugin zento-functions do tema registra, numa instância anônima de epcl_zento_theme_functions,
 * insert_fb_in_head (wp_head) e add_opengraph_doctype (language_attributes), que repetem og:title e
 * og:description que o Rank Math já imprime. Tira os dois callbacks pelo nome da classe, sem mudar
 * a opção do tema nem arquivo do tema.
 */
function mfcs_tirar_callback( $gancho, $classe, $metodo ) {
	global $wp_filter;
	if ( empty( $wp_filter[ $gancho ] ) || ! is_object( $wp_filter[ $gancho ] ) ) {
		return;
	}
	foreach ( $wp_filter[ $gancho ]->callbacks as $prioridade => $lista ) {
		foreach ( $lista as $cb ) {
			$f = $cb['function'];
			if ( is_array( $f ) && is_object( $f[0] ) && is_a( $f[0], $classe ) && $f[1] === $metodo ) {
				remove_action( $gancho, $f, $prioridade );
			}
		}
	}
}

add_action( 'wp', 'mfcs_sem_og_duplicado' );
function mfcs_sem_og_duplicado() {
	if ( is_admin() || ! class_exists( 'epcl_zento_theme_functions' ) ) {
		return;
	}
	mfcs_tirar_callback( 'wp_head', 'epcl_zento_theme_functions', 'insert_fb_in_head' );
	mfcs_tirar_callback( 'language_attributes', 'epcl_zento_theme_functions', 'add_opengraph_doctype' );
}
