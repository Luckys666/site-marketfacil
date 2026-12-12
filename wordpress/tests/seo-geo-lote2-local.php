<?php
/**
 * Teste do lote 2 do mu-plugin Marketfacil SEO e GEO (guias em /guias/ e blocos nos cupons e nas análises),
 * fora do WordPress, com stubs mínimos. Mesmo uso do seo-geo-local.php:
 *   node run.mjs <repo>/wordpress tests/seo-geo-lote2-local.php <pasta-do-plugin-marketfacil-cursos>
 * O HTML das páginas de cupom e de análise usado no teste das ligações é o que estava no ar em
 * 11/12/2026 (tests/fixtures/*-2026-12-11.html, do H1 até a seção seguinte ao ponto de inserção).
 *
 * Saída: linhas "ok"/"FALHA" e, no fim, blocos "=====ARQUIVO nome=====" com o HTML gerado.
 */
error_reporting( E_ALL );
set_error_handler( function ( $n, $m, $f, $l ) { echo "ERRO PHP: $m em $f:$l\n"; exit( 1 ); } );
define( 'ABSPATH', '/' );
define( 'HOUR_IN_SECONDS', 3600 );

class WP_Post { public $ID; public $post_status = 'publish'; public $post_title; public $post_excerpt = ''; public $post_author = 2; public $post_name; public $post_parent = 0; public $post_type = 'page'; }
class WP_User { public $ID; public $user_nicename; }

$GLOBALS['H']   = array();
$GLOBALS['CTX'] = array( 'front' => false, 'loop' => false, 'page' => null, 'single' => null );
function add_action( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['H'][ $h ][] = $cb; }
function add_filter( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['H'][ $h ][] = $cb; }
function apply_filters( $h, $v ) { return $v; }
function do_action( $h ) {}
function register_deactivation_hook( $f, $cb ) {}
function home_url( $p = '' ) { return 'https://marketfacil.com.br' . $p; }
function trailingslashit( $s ) { return rtrim( $s, '/' ) . '/'; }
function esc_html( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function wp_strip_all_tags( $v ) { return trim( strip_tags( (string) $v ) ); }
function wp_kses( $v, $t ) { return strip_tags( (string) $v, '<' . implode( '><', array_keys( $t ) ) . '>' ); }
function wp_trim_words( $t, $n = 55, $m = '…' ) { $w = preg_split( '/\s+/', trim( $t ) ); return count( $w ) > $n ? implode( ' ', array_slice( $w, 0, $n ) ) . $m : $t; }
function wp_unslash( $v ) { return $v; }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function get_option( $k, $d = false ) {
	$o = array( 'show_on_front' => 'page', 'page_on_front' => 15 );
	return $o[ $k ] ?? $d;
}
function get_site_icon_url( $s ) { return 'https://marketfacil.com.br/wp-content/uploads/icone.png'; }
function get_post_meta( $id, $k, $s ) { return 15 === $id && 'rank_math_description' === $k ? 'App, cursos, cupons de parceiros e conteúdo para vender no Mercado Livre e na Shopee: calculadoras de preço, Mercado Livre Ads e lista de fornecedores.' : ''; }
function get_post_modified_time( $f, $g, $p ) { return 'c' === $f ? '2026-12-11T08:00:00+00:00' : '2026-12-11'; }
function get_post_time( $f, $g, $p ) { return 'c' === $f ? '2026-12-11T08:00:00+00:00' : '2026-12-11'; }
function get_the_title( $p ) { return $p->post_title; }
function get_permalink( $p ) { return 'https://marketfacil.com.br/' . $p->post_name . '/'; }
function get_post( $id ) { return null; }
function get_posts( $a ) { return array(); }
function get_userdata( $id ) { $u = new WP_User(); $u->ID = $id; $u->user_nicename = 'lucas-sertori'; return $u; }
function wp_next_scheduled( $h ) { return true; }
function is_admin() { return false; }
function is_category() { return false; }
function is_feed() { return false; }
function is_preview() { return false; }
function is_front_page() { return $GLOBALS['CTX']['front']; }
function in_the_loop() { return $GLOBALS['CTX']['loop']; }
function is_main_query() { return true; }
function is_page() { return null !== $GLOBALS['CTX']['page']; }
function get_queried_object() { return $GLOBALS['CTX']['page'] ?? $GLOBALS['CTX']['single']; }
function get_page_uri( $p ) { return $p->post_name; }
function get_query_var( $k ) { return 0; }
function status_header( $c ) {}
function get_nav_menu_locations() { return array(); }
function is_singular( $t = '' ) { $p = $GLOBALS['CTX']['single']; return $p && in_array( $p->post_type, (array) $t, true ); }

require '/c/marketfacil-cursos.php';
require '/w/mu-plugins/marketfacil-seo-geo.php';

$falhas = 0;
$checar = function ( $ok, $msg ) use ( &$falhas ) {
	echo ( $ok ? 'ok ' : 'FALHA ' ) . $msg . "\n";
	if ( ! $ok ) {
		$falhas++;
	}
};
$saidas = array();

/** Texto visível: sem style, script e tags. */
$visivel = function ( $html ) {
	$html = preg_replace( '#<(style|script)\b[^>]*>.*?</\1>#s', ' ', $html );
	return html_entity_decode( preg_replace( '/\s+/u', ' ', strip_tags( $html ) ), ENT_QUOTES, 'UTF-8' );
};
$palavras = function ( $t ) {
	return count( preg_split( '/\s+/u', trim( $t ) ) );
};

$checar( mfsg_tem_moldura(), 'moldura do Marketfacil Cursos disponível' );

/* 1. Os 4 guias */
$esperado = array(
	'guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre' => array( '/cupons/joompulse/', '/analises/joompulse-e-confiavel/', 'MARKETFACIL40' ),
	'guias/alternativas-ao-nubimetrics'                           => array( '/cupons/joompulse/', '/analises/joompulse-e-confiavel/', 'MARKETFACIL40' ),
	'guias/como-importar-da-china-para-vender-no-mercado-livre'   => array( '/cupons/joompro/', '/analises/joompro-e-confiavel/', 'MARKETFACIL10' ),
	'guias/melhor-erp-para-mercado-livre'                         => array( '/cupons/olist-tiny/', '/cupons/bling/', '/analises/olist-e-confiavel/', '/analises/bling-e-confiavel/', 'MARKETFACIL' ),
);
$checar( 4 === count( array_intersect_key( mfsg_guias(), $esperado ) ), 'os 4 guias do lote 2' );
$titulos = array();
foreach ( array_intersect_key( mfsg_guias(), $esperado ) as $caminho => $fn ) {
	$g = call_user_func( $fn );
	$n = basename( $caminho );
	$p = new WP_Post(); $p->ID = 9300; $p->post_name = $caminho; $p->post_title = $g['h1'];
	$html = mfsg_guia_html( $p, $g );
	$saidas[ $n . '.html' ] = $html;
	$vis  = $visivel( $html );
	$titulos[] = $g['titulo'];

	$checar( 1 === substr_count( $html, '<h1' ), "$n: 1 H1" );
	$np = $palavras( $g['resposta'] );
	$checar( $np >= 40 && $np <= 60, "$n: resposta direta com $np palavras (40 a 60)" );
	$checar( false !== strpos( $html, '<p class="mf-tldr"><strong>Resposta rápida</strong>' ) && strpos( $html, 'mf-tldr' ) < strpos( $html, '<h2' ), "$n: resposta direta antes do 1º H2" );
	preg_match_all( '#<h2>(.*?)</h2>#', $html, $h2 );
	$perg = array_filter( $h2[1], function ( $t ) { return '?' === substr( $t, -1 ); } );
	$checar( count( $perg ) >= 3, "$n: " . count( $perg ) . ' H2 em forma de pergunta' );
	$checar( false !== strpos( $html, '<table>' ) && false !== strpos( $html, '<thead>' ), "$n: tabela de comparação em HTML" );
	$checar( in_array( 'Para quem é cada opção?', $h2[1], true ) || in_array( 'Para quem é cada caminho?', $h2[1], true ), "$n: seção para quem é cada opção" );
	$checar( (bool) preg_match( '#Atualizado em <time datetime="2026-12-11">11/12/2026</time>#', $html ), "$n: data de atualização visível" );
	$checar( false !== strpos( $html, '/autor/lucas-sertori/' ) && false !== strpos( $vis, 'Por Lucas Sertori' ), "$n: autor Lucas Sertori visível" );
	$checar( false !== strpos( $html, 'class="mf-disc"' ) && false !== strpos( $vis, 'pode receber comissão' ), "$n: aviso de afiliado no topo" );
	$checar( false !== strpos( $html, 'mf-aviso' ), "$n: aviso de parceria no fim" );
	$checar( ! preg_match( '/link/i', $vis ), "$n: sem a palavra \"link\" no texto visível" );
	$checar( ! preg_match( '/link/i', $g['titulo'] . $g['desc'] . $g['h1'] ), "$n: sem \"link\" no title, description e H1" );
	$checar( mb_strlen( $g['desc'] ) <= 160, "$n: description com " . mb_strlen( $g['desc'] ) . ' caracteres (até 160)' );
	$checar( ! preg_match( '/20\d\d/', $g['titulo'] . $g['h1'] ), "$n: title e H1 sem ano" );
	foreach ( $esperado[ $caminho ] as $alvo ) {
		$checar( false !== strpos( $html, $alvo ), "$n: tem $alvo" );
	}
	$checar( false !== strpos( $html, '<h2>Fontes</h2>' ) && substr_count( $html, 'rel="nofollow noopener" target="_blank"' ) >= 3, "$n: fontes externas com rel nofollow" );
	$checar( false === strpos( $html, 'rel="sponsored' ) && false === strpos( $html, 'utm_' ), "$n: nenhum destino de parceria direto (o botão fica na página do cupom)" );

	preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $html, $m );
	$ld = json_decode( $m[1] ?? '', true );
	$checar( is_array( $ld ), "$n: JSON-LD válido" );
	$porTipo = array();
	foreach ( $ld['@graph'] ?? array() as $e ) {
		$porTipo[ $e['@type'] ][] = $e;
	}
	foreach ( array( 'Article', 'WebPage', 'BreadcrumbList', 'FAQPage', 'ItemList', 'Person', 'Organization' ) as $t ) {
		$checar( isset( $porTipo[ $t ] ), "$n: JSON-LD tem $t" );
	}
	$checar( ! isset( $porTipo['Review'] ) && ! isset( $porTipo['AggregateRating'] ) && false === strpos( $m[1], 'ratingValue' ), "$n: sem Review nem nota" );
	$pessoa = $porTipo['Person'][0] ?? array();
	$checar( 'Lucas Sertori' === ( $pessoa['name'] ?? '' ) && count( $pessoa['sameAs'] ?? array() ) >= 3, "$n: Person Lucas Sertori com sameAs" );
	$art = $porTipo['Article'][0] ?? array();
	$checar( ( $art['author']['@id'] ?? '' ) === ( $pessoa['@id'] ?? '-' ) && '2026-12-11' === ( $art['dateModified'] ?? '' ) && count( $art['citation'] ?? array() ) >= 3, "$n: Article com autor, data e fontes" );
	$faq = $porTipo['FAQPage'][0]['mainEntity'] ?? array();
	$checar( count( $faq ) === count( $g['faq'] ) && substr_count( $html, '<details><summary>' ) >= count( $g['faq'] ), "$n: FAQPage igual à FAQ visível (" . count( $faq ) . ' perguntas)' );
	$trilha = $porTipo['BreadcrumbList'][0]['itemListElement'] ?? array();
	$checar( 3 === count( $trilha ) && 'https://marketfacil.com.br/guias/' === $trilha[1]['item'], "$n: trilha Início > Guias > página" );
}
$checar( count( array_unique( $titulos ) ) === 4, 'titles diferentes entre si' );

/* Nenhum marcador "a confirmar" pode ir ao ar */
foreach ( $saidas as $n => $h ) {
	$checar( false === strpos( $h, 'mfsg-pend' ) && false === stripos( $h, 'a confirmar' ), "$n: sem marcador \"a confirmar\"" );
}
$checar( false !== strpos( $saidas['alternativas-ao-nubimetrics.html'], 'reclameaqui.com.br/empresa/nubimetrics/' ), 'nubimetrics: Reclame Aqui com fonte' );

/* 2. Hub /guias/ */
$hub = new WP_Post(); $hub->ID = 9301; $hub->post_name = 'guias';
$h = mfsg_guias_hub_html( $hub );
$saidas['guias.html'] = $h;
$checar( 1 === substr_count( $h, '<h1' ) && count( mfsg_guias() ) === substr_count( $h, '<li><a href="https://marketfacil.com.br/guias/' ), 'hub com 1 H1 e todos os guias' );
preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $h, $m );
$checar( false !== strpos( $m[1], '"CollectionPage"' ) && false !== strpos( $m[1], '"ItemList"' ), 'hub com CollectionPage e ItemList' );
$checar( ! preg_match( '/link/i', $visivel( $h ) ), 'hub sem a palavra "link"' );

/* 3. Roteamento */
$rota = function ( $nome, $tipo = 'page' ) {
	$p = new WP_Post(); $p->ID = 9400; $p->post_name = $nome; $p->post_type = $tipo;
	return $p;
};
$GLOBALS['CTX']['page'] = $rota( 'cursos/ads-facil' );
ob_start();
mfsg_renderizar_guias();
$checar( '' === ob_get_clean(), 'roteador dos guias ignora cursos/ads-facil' );
$GLOBALS['CTX']['page'] = $rota( 'guias-antigos' );
ob_start();
mfsg_renderizar_guias();
$checar( '' === ob_get_clean(), 'roteador dos guias ignora outra página' );
$GLOBALS['CTX']['page'] = null;

/* 4. Ligações de volta nos cupons e nas análises (HTML real de 11/12/2026) */
$casos = array(
	'cupom/joompulse'             => array( 'cupom-joompulse', '/guias/alternativas-ao-nubimetrics/' ),
	'cupom/joompro'               => array( 'cupom-joompro', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
	'cupom/olist-tiny'            => array( 'cupom-olist-tiny', '/guias/melhor-erp-para-mercado-livre/' ),
	'cupom/bling'                 => array( 'cupom-bling', '/guias/melhor-erp-para-mercado-livre/' ),
	'analise/joompro-e-confiavel' => array( 'analise-joompro-e-confiavel', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
);
foreach ( $casos as $chave => $c ) {
	$antes  = file_get_contents( '/w/tests/fixtures/' . $c[0] . '-2026-12-11.html' );
	$depois = mfsg_aplicar_ponte( $antes, $chave );
	$cfg    = mfsg_pontes()[ $chave ];
	$ini    = strpos( $depois, 'mfsg' );
	$fim    = strpos( $depois, $cfg['antes'] );
	$checar( false !== strpos( $depois, 'href="https://marketfacil.com.br' . $c[1] . '"' ), "$chave: aponta para " . $c[1] );
	$checar( false !== $ini && false !== $fim && strpos( $depois, 'mfsg-ponte' ) < $fim, "$chave: bloco entra antes de " . strip_tags( $cfg['antes'] ) );
	$checar( $depois === mfsg_aplicar_ponte( $depois, $chave ), "$chave: aplicar duas vezes não duplica" );
	$checar( ! preg_match( '/link/i', $visivel( substr( $depois, $ini - 200, $fim - $ini + 200 ) ) ), "$chave: bloco sem a palavra \"link\"" );
	$saidas[ 'ponte-' . $c[0] . '.html' ] = $depois;
}
$jp = $saidas['ponte-analise-joompro-e-confiavel.html'];
$checar( false === strpos( $jp, 'mfsg-pend' ) && false === stripos( $jp, 'a confirmar' ), 'análise da JoomPro sem marcador "a confirmar"' );
$checar( 1 === substr_count( $jp, '<h2>JoomPro ou Alibaba: qual é mais seguro para importar?</h2>' ), 'análise da JoomPro ganha a seção "JoomPro ou Alibaba?" uma vez' );
$checar( 1 === substr_count( $jp, '<h1' ), 'análise da JoomPro continua com 1 H1' );
$checar( 'sem marcador' === mfsg_aplicar_ponte( 'sem marcador', 'cupom/joompulse' ), 'sem o trecho marcado, a página sai igual' );
$checar( 'x<h2>Resumo</h2>' === mfsg_aplicar_ponte( 'x<h2>Resumo</h2>', 'cupom/letzee' ), 'cupom fora da lista não muda' );

/* Só abre o buffer nas páginas da lista */
$GLOBALS['CTX']['single'] = $rota( 'letzee', 'cupom' );
$checar( '' === mfsg_ponte_chave(), 'cupom da Letzee fica de fora' );
$GLOBALS['CTX']['single'] = $rota( 'joompulse', 'cupom' );
$checar( 'cupom/joompulse' === mfsg_ponte_chave(), 'cupom da JoomPulse entra' );
$GLOBALS['CTX']['single'] = $rota( 'joompulse', 'post' );
$checar( '' === mfsg_ponte_chave(), 'post com o mesmo slug fica de fora' );
$GLOBALS['CTX']['single'] = null;

/* 5. llms.txt */
$llms = file_get_contents( mfsg_llms_arquivo() );
foreach ( array_keys( mfsg_guias() ) as $caminho ) {
	$checar( false !== strpos( $llms, 'https://marketfacil.com.br/' . $caminho . '/' ), "llms.txt tem /$caminho/" );
}
$checar( false !== strpos( $llms, 'https://marketfacil.com.br/guias/)' ), 'llms.txt tem o hub /guias/' );
$checar( ! preg_match( '/\blinks?\b/i', $llms ), 'llms.txt sem a palavra "link"' );

foreach ( $saidas as $n => $h ) {
	echo "=====ARQUIVO $n=====\n" . $h . "\n";
}
echo $falhas ? "RESULTADO: $falhas falha(s)\n" : "RESULTADO: tudo ok\n";
