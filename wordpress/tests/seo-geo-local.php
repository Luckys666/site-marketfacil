<?php
/**
 * Teste do mu-plugin Marketfacil SEO e GEO fora do WordPress, com stubs mínimos.
 *
 * Uso (php-wasm, PHP 8.3 como na Hostinger):
 *   node run.mjs <repo>/wordpress tests/seo-geo-local.php <pasta-do-plugin-marketfacil-cursos>
 * A pasta do Marketfacil Cursos (marketfacil-cursos.php) é montada em /c: ele traz a moldura
 * (mfcs_*) que a página do IA Fácil usa. O plugin está na branch Luckys666/i-ll-analyze-the.
 *
 * Saída: blocos "=====ARQUIVO nome=====" seguidos do conteúdo, e linhas "ok"/"FALHA".
 */
error_reporting( E_ALL );
set_error_handler( function ( $n, $m, $f, $l ) { echo "ERRO PHP: $m em $f:$l\n"; exit( 1 ); } );
define( 'ABSPATH', '/' );
define( 'HOUR_IN_SECONDS', 3600 );

class WP_Post { public $ID; public $post_status = 'publish'; public $post_title; public $post_excerpt = ''; public $post_author = 2; public $post_name; public $post_parent = 0; }
class WP_User { public $ID; public $user_nicename; }

$GLOBALS['H']   = array();
$GLOBALS['CTX'] = array( 'front' => false, 'loop' => false, 'page' => null );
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
function get_queried_object() { return $GLOBALS['CTX']['page']; }
function get_page_uri( $p ) { return $p->post_name; }
function get_query_var( $k ) { return 0; }
function status_header( $c ) {}
function get_nav_menu_locations() { return array(); }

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

/* 1. llms.txt */
$llms = file_get_contents( mfsg_llms_arquivo() );
$checar( false !== $llms && 0 === strpos( $llms, '# Marketfacil' ), 'llms.txt começa com "# Marketfacil"' );
$pj = strpos( $llms, '/cupons/joompulse/' );
$pp = strpos( $llms, '/cupons/joompro/' );
$po = strpos( $llms, '/cupons/olist-tiny/' );
$checar( $pj && $pp && $po && $pj < $pp && $pp < $po, 'llms.txt lista JoomPulse, depois JoomPro, depois Olist Tiny' );
foreach ( array( 'olist-envios', 'bling', 'letzee', 'jodda-ia' ) as $s ) {
	$checar( false !== strpos( $llms, '/cupons/' . $s . '/' ), "llms.txt tem /cupons/$s/" );
}
$checar( false !== stripos( $llms, 'afiliada' ), 'llms.txt diz que a Marketfacil é afiliada' );

/* 2. H1 da home */
$GLOBALS['CTX']['front'] = true;
$GLOBALS['CTX']['loop']  = false;
$checar( '' === mfsg_titulo_home( '', 15 ), 'título fora do loop continua vazio (menu, title)' );
$GLOBALS['CTX']['loop'] = true;
$checar( mfsg_h1_home() === mfsg_titulo_home( '', 15 ), 'título da página 15 no loop vira o H1' );
$checar( 'Outro' === mfsg_titulo_home( 'Outro', 15 ), 'título já preenchido não muda' );
$checar( '' === mfsg_titulo_home( '', 16 ), 'outra página não muda' );
$antes  = '<header></header><article><section class="post-content"><h1 class="title ularge textcenter bordered"></h1><div class="text"><h1 class="title ularge textcenter bordered"></h1></div>';
$depois = mfsg_h1_vazio( $antes );
$checar( 1 === substr_count( $depois, '>' . esc_html( mfsg_h1_home() ) . '</h1>' ), 'rede de segurança preenche só o primeiro H1 vazio' );
$checar( mfsg_h1_vazio( '<h1>Já tem</h1>' ) === '<h1>Já tem</h1>', 'rede de segurança não toca em H1 com texto' );
$GLOBALS['CTX']['loop'] = false;

/* 3. Schema da home */
$dados = json_decode( file_get_contents( '/w/tests/fixtures/home-rank-math-2026-12-11.json' ), true );
$novo  = mfsg_schema_home( $dados, null );
$tipos = array_map( function ( $e ) { return is_array( $e['@type'] ) ? implode( '+', $e['@type'] ) : $e['@type']; }, array_values( $novo ) );
$checar( ! in_array( 'Article', $tipos, true ), 'home sem Article (' . implode( ', ', $tipos ) . ')' );
$checar( in_array( 'CollectionPage', $tipos, true ) && ! in_array( 'WebPage', $tipos, true ), 'WebPage virou CollectionPage' );
$checar( in_array( 'Organization', $tipos, true ) && count( $novo['publisher']['sameAs'] ) >= 5, 'Organization com os perfis oficiais' );
$checar( in_array( 'VideoObject', $tipos, true ), 'VideoObject mantido' );
$checar( 7 === count( $novo['WebPage']['mainEntity']['itemListElement'] ), 'ItemList com as 7 seções' );
$GLOBALS['CTX']['front'] = false;
$checar( $dados === mfsg_schema_home( $dados, null ), 'fora da home o schema não muda' );
$saidas['home-schema.json'] = json_encode( array( '@context' => 'https://schema.org', '@graph' => array_values( $novo ) ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );

/* 4. Página do IA Fácil */
$checar( mfsg_tem_moldura(), 'moldura do Marketfacil Cursos disponível' );
$p = new WP_Post(); $p->ID = 9100; $p->post_name = 'cursos/ia-facil'; $p->post_title = 'IA Fácil';
$html = mfsg_ia_html( $p );
$saidas['ia-facil.html'] = $html;
$checar( 1 === substr_count( $html, '<h1' ), 'IA Fácil com 1 H1' );
preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $html, $m );
$ld = json_decode( $m[1] ?? '', true );
$checar( is_array( $ld ), 'JSON-LD do IA Fácil é JSON válido' );
$t = array_map( function ( $e ) { return $e['@type']; }, $ld['@graph'] ?? array() );
foreach ( array( 'Course', 'FAQPage', 'BreadcrumbList', 'Organization', 'WebPage' ) as $tipo ) {
	$checar( in_array( $tipo, $t, true ), "JSON-LD tem $tipo" );
}
$curso = null;
foreach ( $ld['@graph'] as $e ) {
	if ( 'Course' === $e['@type'] ) {
		$curso = $e;
	}
}
$checar( 11 === count( $curso['syllabusSections'] ) && '697.00' === $curso['offers'][0]['price'], 'Course com 11 módulos e offer de R$ 697' );
$visivel = strip_tags( preg_replace( '#<(style|script).*?</>#s', '', $html ) );
$checar( ! preg_match( '/links?/i', $visivel ), 'sem a palavra "link" no texto visível' );
$checar( false !== strpos( $html, 'https://lp.marketfacil.com.br/ia-facil' ), 'CTA para a página oficial' );
$breno = null;
foreach ( $ld['@graph'] as $e ) {
	if ( 'Person' === $e['@type'] && false !== strpos( $e['@id'], '#breno' ) ) {
		$breno = $e;
	}
}
$checar( $breno && 'Breno Cunha' === $breno['name'], 'Person do Breno com o nome Breno Cunha' );
$checar( ! preg_match( '/Breno(?! Cunha)/', $visivel ), 'todo "Breno" visível vem com o sobrenome' );
$checar( false !== strpos( $llms, 'Breno Cunha' ), 'llms.txt cita Breno Cunha' );

/* 5. Roteamento: só cursos/ia-facil */
$p2 = new WP_Post(); $p2->ID = 9200; $p2->post_name = 'cursos/ads-facil';
$GLOBALS['CTX']['page'] = $p2;
ob_start();
mfsg_renderizar_ia();
$checar( '' === ob_get_clean(), 'roteador ignora cursos/ads-facil' );

foreach ( $saidas as $n => $h ) {
	echo "=====ARQUIVO $n=====\n" . $h . "\n";
}
echo $falhas ? "RESULTADO: $falhas falha(s)\n" : "RESULTADO: tudo ok\n";
