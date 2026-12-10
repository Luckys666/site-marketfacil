<?php
/**
 * Renderiza as páginas de cupom fora do WordPress, com stubs mínimos, para
 * pegar erro de PHP e medir no Lighthouse antes de subir.
 *
 * Uso: php wordpress/tests/renderizar-local.php <pasta-de-saida> [url-base]
 * Saída: <pasta>/cupons/index.html e <pasta>/cupons/{slug}/index.html,
 * com as artes copiadas de wordpress/conteudo/artes/ (se existirem).
 */

error_reporting( E_ALL );
ini_set( 'display_errors', '1' );
set_error_handler(
	function ( $n, $msg, $file, $line ) {
		fwrite( STDERR, "ERRO PHP: $msg em $file:$line\n" );
		exit( 1 );
	}
);

define( 'ABSPATH', __DIR__ );
$saida = rtrim( $argv[1] ?? __DIR__ . '/../../test-env/cupons-render', '/\\' );
$BASE  = rtrim( $argv[2] ?? 'http://localhost:8765', '/' );
$RAIZ  = dirname( __DIR__ );

class WP_Post {
	public $post_content = '';
	public $ID; public $post_type = 'cupom'; public $post_status = 'publish'; public $post_name; public $post_title; public $menu_order = 0;
	public $post_date_gmt = '2026-12-09 12:00:00'; public $post_modified_gmt = '2026-12-09 12:00:00';
}

$GLOBALS['mf_posts'] = array();
$GLOBALS['mf_meta']  = array();
$GLOBALS['mf_anexos'] = array();
$GLOBALS['mf_hooks'] = array();

function add_action( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['mf_hooks'][ $h ][] = $cb; }
function add_filter( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['mf_hooks'][ $h ][] = $cb; }
function apply_filters( $h, $v ) { $args = func_get_args(); array_shift( $args ); foreach ( $GLOBALS['mf_hooks'][ $h ] ?? array() as $cb ) { $args[0] = call_user_func_array( $cb, $args ); } return $args[0]; }
function register_post_type( $t, $a ) {}
function register_post_meta( $t, $k, $a ) { $GLOBALS['mf_san'][ $k ] = $a['sanitize_callback']; }
function get_option( $k ) { return 'mf_cupons_servicos_migrados' === $k ? '1' : MF_CUPONS_VERSION; }
function update_option( $k, $v, $a = null ) {}
function flush_rewrite_rules( $h = true ) {}
function wp_unslash( $v ) { return is_string( $v ) ? stripslashes( $v ) : $v; }
function sanitize_text_field( $v ) { return trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( $v ) ) ); }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function absint( $v ) { return abs( (int) $v ); }
function esc_html( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function wp_strip_all_tags( $v ) { return trim( strip_tags( (string) $v ) ); }
function wp_kses( $v, $tags ) { return strip_tags( (string) $v, '<' . implode( '><', array_keys( $tags ) ) . '>' ); }
function wp_trim_words( $t, $n = 55, $m = '…' ) { $w = preg_split( '/\s+/', trim( $t ) ); return count( $w ) > $n ? implode( ' ', array_slice( $w, 0, $n ) ) . $m : $t; }
function current_user_can( $c ) { return true; }
function is_admin() { return false; }
function status_header( $c ) {}
function home_url( $p = '' ) { global $BASE; return $BASE . $p; }
function get_permalink( $p ) { $base = array( 'parceiro' => '/parceiros/', 'analise' => '/analises/' ); return home_url( ( $base[ $p->post_type ] ?? '/cupons/' ) . $p->post_name . '/' ); }
function get_post( $id ) { foreach ( $GLOBALS['mf_posts'] as $p ) { if ( $p->ID === (int) $id ) { return $p; } } return null; }
function wp_kses_post( $v ) { return strip_tags( (string) $v, '<h2><h3><p><ul><ol><li><a><strong><em><code><br><div><table><thead><tbody><tr><th><td><blockquote><figure><figcaption><img><span>' ); }
function get_post_type( $p ) { $p = is_object( $p ) ? $p : get_post( $p ); return $p ? $p->post_type : false; }
function set_post_type( $id, $t ) {}
function get_post_type_archive_link( $t ) { return home_url( 'parceiro' === $t ? '/parceiros/' : '/cupons/' ); }
function is_feed() { return false; }
function get_the_title( $p ) { return $p->post_title; }
function get_post_time( $f, $gmt, $p ) { return gmdate( $f, strtotime( $p->post_date_gmt ) ); }
function get_post_modified_time( $f, $gmt, $p ) { return gmdate( $f, strtotime( $p->post_modified_gmt ) ); }
function get_post_meta( $id, $k, $s ) { return $GLOBALS['mf_meta'][ $id ][ $k ] ?? ''; }
function get_post_thumbnail_id( $id ) { return $GLOBALS['mf_meta'][ $id ]['_thumbnail_id'] ?? 0; }
function wp_get_attachment_image_src( $id, $s ) { return $GLOBALS['mf_anexos'][ $id ] ?? false; }
function wp_get_attachment_image_srcset( $id, $s ) { $a = $GLOBALS['mf_anexos'][ $id ] ?? false; return $a ? $a[0] . ' ' . $a[1] . 'w' : false; }
function get_site_icon_url( $s ) { return ''; }
function get_posts( $a ) {
	$tipos = (array) ( $a['post_type'] ?? 'cupom' );
	$r = array_values( array_filter( $GLOBALS['mf_posts'], function ( $p ) use ( $a, $tipos ) { return in_array( $p->post_type, $tipos, true ) && ( empty( $a['name'] ) || $p->post_name === $a['name'] ) && ! in_array( $p->ID, $a['post__not_in'] ?? array(), true ) && ( empty( $a['meta_value'] ) || ( $GLOBALS['mf_meta'][ $p->ID ][ $a['meta_key'] ] ?? '' ) === $a['meta_value'] ); } ) );
	usort( $r, function ( $x, $y ) { return $x->menu_order <=> $y->menu_order; } );
	return array_slice( $r, 0, $a['posts_per_page'] );
}

// MF_PLUGIN: outro arquivo do plugin (ex.: wordpress/backup/marketfacil-cupons-1.4.1-no-ar-2026-12-09.php, o que está no ar).
require getenv( 'MF_PLUGIN' ) ?: $RAIZ . '/mu-plugins/marketfacil-cupons.php';
mf_cupons_registrar();

$artes  = getenv( 'MF_ARTES' ) ?: $RAIZ . '/conteudo/artes';
// MF_CUPONS_JSON: outro cupons.json (ex.: o espelho do estado depois da aplicação, gerado por aplicar-sem-link.mjs espelho).
$dados  = json_decode( file_get_contents( getenv( 'MF_CUPONS_JSON' ) ?: $RAIZ . '/conteudo/cupons.json' ), true );
is_dir( $saida . '/cupons/img' ) || mkdir( $saida . '/cupons/img', 0777, true );
$id = 100;
foreach ( $dados as $c ) {
	$p = new WP_Post();
	$p->ID = ++$id; $p->post_type = $c['post_type'] ?? 'cupom'; $p->post_name = $c['slug']; $p->post_title = $c['title']; $p->menu_order = $c['menu_order'];
	$GLOBALS['mf_posts'][] = $p;
	foreach ( $c['meta'] as $k => $v ) {
		$v = is_array( $v ) ? json_encode( $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : $v;
		$GLOBALS['mf_meta'][ $p->ID ][ $k ] = call_user_func( $GLOBALS['mf_san'][ $k ], $v );
	}
	foreach ( array( 'capa' => array( 1200, 630, '_thumbnail_id' ), 'card' => array( 600, 600, 'mf_card_id' ) ) as $campo => $info ) {
		if ( ! empty( $c[ $campo ] ) && is_file( "$artes/{$c[$campo]}" ) ) {
			copy( "$artes/{$c[$campo]}", "$saida/cupons/img/{$c[$campo]}" );
			$aid = $p->ID * 10 + ( 'capa' === $campo ? 1 : 2 );
			$GLOBALS['mf_anexos'][ $aid ] = array( home_url( "/cupons/img/{$c[$campo]}" ), $info[0], $info[1] );
			$GLOBALS['mf_meta'][ $p->ID ][ $info[2] ] = $aid;
		}
	}
	// Imagens explicativas: anexo falso com o tamanho do cupons.json (a imagem em si não é copiada).
	foreach ( $c['meta']['mf_imagens'] ?? array() as $img ) {
		$GLOBALS['mf_anexos'][ $img['id'] ] = array( 'https://marketfacil.com.br/wp-content/uploads/2026/12/' . $img['arquivo'], $img['w'], $img['h'] );
	}
	if ( $c['meta']['mf_link'] !== $GLOBALS['mf_meta'][ $p->ID ]['mf_link'] ) {
		fwrite( STDERR, "FALHA: o link de {$c['slug']} mudou na gravação\n" );
		exit( 1 );
	}
}

foreach ( $GLOBALS['mf_posts'] as $p ) {
	$html = mf_cupons_html_cupom( $p );
	$link = $GLOBALS['mf_meta'][ $p->ID ]['mf_link'];
	if ( substr_count( $html, 'href="' . esc_attr( $link ) . '"' ) < 2 ) {
		fwrite( STDERR, "FALHA: {$p->post_name} não tem o link de parceria no botão e no texto\n" );
		exit( 1 );
	}
	foreach ( array( 'mf_faq' => '"FAQPage"', 'mf_passos' => '<ol class="mf-passos">', 'mf_resumo' => '<table>' ) as $campo => $marca ) {
		if ( '' === $GLOBALS['mf_meta'][ $p->ID ][ $campo ] || false === strpos( $html, $marca ) ) {
			fwrite( STDERR, "FALHA: {$p->post_name} perdeu o campo $campo na gravação ou na renderização
" );
			exit( 1 );
		}
	}
	$link2 = $GLOBALS['mf_meta'][ $p->ID ]['mf_link2'] ?? '';
	if ( $link2 && substr_count( $html, 'href="' . esc_attr( $link2 ) . '" rel="sponsored nofollow noopener"' ) < 2 ) {
		fwrite( STDERR, "FALHA: {$p->post_name} não tem o segundo destino no botão e no resumo
" );
		exit( 1 );
	}
	$vant = $GLOBALS['mf_meta'][ $p->ID ]['mf_vantagem'] ?? '';
	if ( $vant && '' !== $GLOBALS['mf_meta'][ $p->ID ]['mf_codigo'] && false === strpos( $html, '<section class="mf-vant"' ) ) {
		fwrite( STDERR, "FALHA: {$p->post_name} tem mf_vantagem e não mostrou o bloco
" );
		exit( 1 );
	}
	foreach ( array( '"Review"', 'AggregateRating', 'ratingValue' ) as $proibido ) {
		if ( false !== strpos( $html, $proibido ) ) {
			fwrite( STDERR, "FALHA: {$p->post_name} tem $proibido no schema
" );
			exit( 1 );
		}
	}
	$fonte = $GLOBALS['mf_meta'][ $p->ID ]['mf_conferido_fonte'] ?? '';
	if ( 'parceiro' === $fonte && ( false === strpos( $html, 'Informado pelo parceiro em' ) || false !== strpos( $html, 'lastReviewed' ) || false !== strpos( $html, 'validFrom' ) || false !== strpos( $html, 'Cupom conferido em' ) ) ) {
		fwrite( STDERR, "FALHA: {$p->post_name} com data do parceiro tem selo de conferido, lastReviewed ou validFrom
" );
		exit( 1 );
	}
	// MF_141=1: o 1.4.1 (no ar) usa a data do post no dateModified; esta checagem é do 1.4.5 em diante.
	if ( ! getenv( 'MF_141' ) && 'parceiro' !== $fonte && '' !== ( $GLOBALS['mf_meta'][ $p->ID ]['mf_conferido_em'] ?? '' ) && false === strpos( $html, '"dateModified":"' . $GLOBALS['mf_meta'][ $p->ID ]['mf_conferido_em'] . '"' ) ) {
		fwrite( STDERR, "FALHA: {$p->post_name} com checagem real não usa a data no dateModified
" );
		exit( 1 );
	}
	// Conta da Jodda.ia: Starter R$ 97,90, 30% por 3 meses.
	if ( 'jodda-ia' === $p->post_name && $vant ) {
		foreach ( array( 'R$ 97,90 por mês', 'R$ 68,53 por mês', 'R$ 88,11 no total', 'R$ 29,37 a menos por mês durante 3 meses' ) as $valor ) {
			if ( false === strpos( $html, $valor ) ) {
				fwrite( STDERR, "FALHA: jodda-ia sem \"$valor\" no bloco Por que assinar
" );
				exit( 1 );
			}
		}
	}
	if ( false !== stripos( $html, 'noreferrer' ) ) {
		fwrite( STDERR, "FALHA: {$p->post_name} tem noreferrer\n" );
		exit( 1 );
	}
	$pasta = ( 'parceiro' === $p->post_type ? 'parceiros' : 'cupons' ) . '/' . $p->post_name;
	is_dir( "$saida/$pasta" ) || mkdir( "$saida/$pasta", 0777, true );
	file_put_contents( "$saida/$pasta/index.html", $html );
	echo "ok {$p->post_name} " . strlen( $html ) . " bytes\n";
}
file_put_contents( "$saida/cupons/index.html", mf_cupons_html_hub() );
is_dir( "$saida/parceiros" ) || mkdir( "$saida/parceiros", 0777, true );
file_put_contents( "$saida/parceiros/index.html", mf_cupons_html_hub_parceiros() );
echo "ok hub\n";

// Análises (/analises/). Cupons do 1.4.5 (Bling, Olist Envios) entram como posts para as análises que os citam.
foreach ( json_decode( file_get_contents( $RAIZ . '/conteudo/cupons-novos/paginas.json' ), true )['paginas'] as $c ) {
	$p = new WP_Post();
	$p->ID = ++$id; $p->post_type = 'cupom'; $p->post_name = $c['slug']; $p->post_title = $c['title']; $p->menu_order = $c['menu_order'];
	$GLOBALS['mf_posts'][] = $p;
	foreach ( $c['meta'] as $k => $v ) {
		$v = is_array( $v ) ? json_encode( $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : $v;
		$GLOBALS['mf_meta'][ $p->ID ][ $k ] = call_user_func( $GLOBALS['mf_san'][ $k ], $v );
	}
}
$analises = json_decode( file_get_contents( $RAIZ . '/conteudo/analises.json' ), true );
foreach ( $analises as $c ) {
	$p = new WP_Post();
	$p->ID = ++$id; $p->post_type = 'analise'; $p->post_name = $c['slug']; $p->post_title = $c['title']; $p->menu_order = $c['menu_order'];
	$p->post_content = file_get_contents( $RAIZ . '/conteudo/' . $c['conteudo'] );
	$GLOBALS['mf_posts'][] = $p;
	foreach ( $c['meta'] as $k => $v ) {
		$v = is_array( $v ) ? json_encode( $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : $v;
		$GLOBALS['mf_meta'][ $p->ID ][ $k ] = call_user_func( $GLOBALS['mf_san'][ $k ], $v );
	}
	if ( $c['meta']['mf_link'] !== $GLOBALS['mf_meta'][ $p->ID ]['mf_link'] ) {
		fwrite( STDERR, "FALHA: o link da análise {$c['slug']} mudou na gravação\n" );
		exit( 1 );
	}
	foreach ( $c['meta']['mf_imagens'] ?? array() as $img ) {
		$GLOBALS['mf_anexos'][ $img['id'] ] = array( 'https://marketfacil.com.br/wp-content/uploads/2026/12/' . $img['arquivo'], $img['w'], $img['h'] );
	}
	foreach ( $GLOBALS['mf_posts'] as $q ) {
		if ( $q->post_name === $c['cupom_slug'] && in_array( $q->post_type, array( 'cupom', 'parceiro' ), true ) ) {
			$GLOBALS['cupom_da_analise'] = $q;
			$GLOBALS['mf_meta'][ $p->ID ]['mf_cupom_id']   = (string) $q->ID;
			$GLOBALS['mf_meta'][ $p->ID ]['_thumbnail_id'] = $GLOBALS['mf_meta'][ $q->ID ]['_thumbnail_id'] ?? 0;
			$cupom_html = mf_cupons_html_cupom( $q );
			if ( false === strpos( $cupom_html, 'href="' . get_permalink( $p ) . '"' ) ) {
				fwrite( STDERR, "FALHA: a página do cupom {$q->post_name} não linka a análise\n" );
				exit( 1 );
			}
			$pasta = ( 'parceiro' === $q->post_type ? 'parceiros' : 'cupons' ) . '/' . $q->post_name;
			is_dir( "$saida/$pasta" ) || mkdir( "$saida/$pasta", 0777, true );
			file_put_contents( "$saida/$pasta/index.html", $cupom_html );
		}
	}
	$html   = mf_cupons_html_analise( $p );
	$link   = $c['meta']['mf_link'];
	$de     = $c['meta']['mf_parceiro_de'] ?? 'da';
	// Texto visível (sem tags, comentários, JSON-LD e script) para as regras de redação.
	$vis    = html_entity_decode( strip_tags( preg_replace( '/<!--.*?-->|<script.*?<\/script>|<style.*?<\/style>|<head>.*?<\/head>/s', ' ', $html ) ), ENT_QUOTES, 'UTF-8' );
	$extra  = array();
	foreach ( $c['links_extras'] ?? array() as $outro ) {
		$extra[ 'destino extra ' . $outro ] = false !== strpos( $html, 'href="' . esc_attr( $outro ) . '" rel="sponsored nofollow noopener"' );
	}
	$checks = array(
		'link de parceria (2 ou mais, com rel)' => substr_count( $html, 'href="' . esc_attr( $link ) . '" rel="sponsored nofollow noopener"' ) >= 2,
		'sem noreferrer'                        => false === stripos( $html, 'noreferrer' ),
		'aviso de comissão visível'             => false !== strpos( $html, 'é parceira ' . $de . ' ' . esc_html( $c['meta']['mf_parceiro'] ) . ' e pode receber comissão' ),
		'link para o cupom'                     => false !== strpos( $html, 'href="' . get_permalink( $GLOBALS['cupom_da_analise'] ) . '"' ),
		'sem a palavra "link" no texto visível'  => ! preg_match( '/links?/iu', $vis ),
		'sem marcador [Lucas visível'           => false === strpos( $vis, '[Lucas' ),
		'title e H1 sem ano'                    => ! preg_match( '/20\d\d/', $c['meta']['mf_titulo_seo'] . $c['meta']['mf_h1'] ),
		'fala do Lucas (visita) publicada'      => false !== strpos( $html, 'data-depoimento="visita"' ),
		'sem Review/Rating/Product'             => ! preg_match( '/"@type":"(Review|AggregateRating|Product|Rating)"/', $html ),
		'Article e FAQPage'                     => false !== strpos( $html, '"@type":"Article"' ) && false !== strpos( $html, '"@type":"FAQPage"' ),
		'sem marca [mf- sobrando'               => false === strpos( $html, '[mf-' ),
		'depoimentos marcados'                  => count( $c['meta']['mf_depoimentos'] ) === substr_count( $html, '<!-- mf-depoimento:' ) + substr_count( $html, 'class="mf-dep"' ),
	);
	foreach ( $checks + $extra as $nome => $ok ) {
		if ( ! $ok ) {
			fwrite( STDERR, "FALHA: análise {$c['slug']}: $nome\n" );
			exit( 1 );
		}
	}
	is_dir( "$saida/analises/{$c['slug']}" ) || mkdir( "$saida/analises/{$c['slug']}", 0777, true );
	file_put_contents( "$saida/analises/{$c['slug']}/index.html", $html );
	echo "ok análise {$c['slug']} " . strlen( $html ) . " bytes\n";
}
file_put_contents( "$saida/analises/index.html", mf_cupons_html_hub_analises() );
file_put_contents( "$saida/cupons/index.html", mf_cupons_html_hub() );
echo "ok hub análises\n";
