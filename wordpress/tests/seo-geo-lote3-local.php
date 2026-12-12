<?php
/**
 * Teste do lote 3 do mu-plugin Marketfacil SEO e GEO (8 guias novos em /guias/, hub por assunto e
 * blocos "Compare antes" com os guias novos), fora do WordPress, com stubs mínimos. Mesmo uso:
 *   node run.mjs <repo>/wordpress tests/seo-geo-lote3-local.php <pasta-do-plugin-marketfacil-cursos>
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

/* 1. Os 8 guias do lote 3: o que cada um precisa citar */
$esperado = array(
	'guias/joompulse-preco'                                     => array( '/cupons/joompulse/', '/analises/joompulse-e-confiavel/', 'MARKETFACIL40', 'joompulse.com/planos-e-precos', 'R$ 664', 'R$ 332' ),
	'guias/o-que-e-a-joompulse'                                 => array( '/cupons/joompulse/', '/analises/joompulse-e-confiavel/', 'MARKETFACIL40', 'joompulse.com/mcp-connector', 'joompulse.com/chrome-extension' ),
	'guias/produtos-mais-vendidos-no-mercado-livre'             => array( '/cupons/joompulse/', 'MARKETFACIL40', 'mercadolivre.com.br/mais-vendidos', 'Casa, Móveis e Decoração', 'estimativas da JoomPulse' ),
	'guias/como-ver-as-vendas-do-concorrente-no-mercado-livre' => array( '/cupons/joompulse/', 'MARKETFACIL40', '/guias/alternativas-ao-nubimetrics/', 'nubimetrics.com/br/' ),
	'guias/o-que-e-a-joompro'                                   => array( '/cupons/joompro/', '/analises/joompro-e-confiavel/', 'MARKETFACIL10', 'joom.pro/pt-br', 'Prazo-60' ),
	'guias/fornecedor-da-china-para-vender-no-mercado-livre'    => array( '/cupons/joompro/', 'MARKETFACIL10', 'alibaba.com', '1688.com', '/vendas/lista-de-fornecedores-gratuita/' ),
	'guias/olist-tiny-preco'                                    => array( '/cupons/olist-tiny/', '/analises/olist-e-confiavel/', 'MARKETFACIL', 'olist.com/planos/', '/guias/melhor-erp-para-mercado-livre/' ),
	'guias/melhor-curso-de-mercado-livre-ads'                   => array( 'academy.mercadoads.com', '/cursos/ads-facil/', '/cursos/ads-facil-e-bom/', 'da própria Marketfacil' ),
);
$checar( 8 === count( mfsg_guias_lote3() ), '8 guias no lote 3' );
$checar( 12 === count( mfsg_guias() ), 'mfsg_guias() junta os 4 do lote 2 e os 8 do lote 3' );
$checar( array() === array_diff_key( $esperado, mfsg_guias() ), 'todos os guias do lote 3 estão no roteador' );
$titulos = array();
foreach ( mfsg_guias() as $caminho => $fn ) {
	$titulos[] = call_user_func( $fn )['titulo'];
}
$checar( count( array_unique( $titulos ) ) === 12, 'os 12 titles são diferentes entre si' );

foreach ( $esperado as $caminho => $alvos ) {
	$g = call_user_func( mfsg_guias()[ $caminho ] );
	$n = basename( $caminho );
	$p = new WP_Post(); $p->ID = 9500; $p->post_name = $caminho; $p->post_title = $g['h1'];
	$html = mfsg_guia_html( $p, $g );
	$saidas[ $n . '.html' ] = $html;
	$vis  = $visivel( $html );

	$checar( 1 === substr_count( $html, '<h1' ), "$n: 1 H1" );
	$np = $palavras( $g['resposta'] );
	$checar( $np >= 40 && $np <= 60, "$n: resposta direta com $np palavras (40 a 60)" );
	$checar( false !== strpos( $html, '<p class="mf-tldr"><strong>Resposta rápida</strong>' ) && strpos( $html, 'mf-tldr' ) < strpos( $html, '<h2' ), "$n: resposta direta antes do 1º H2" );
	preg_match_all( '#<h2>(.*?)</h2>#', $html, $h2 );
	$perg = array_filter( $h2[1], function ( $t ) { return '?' === substr( $t, -1 ); } );
	$checar( count( $perg ) >= 3, "$n: " . count( $perg ) . ' H2 em forma de pergunta' );
	$checar( false !== strpos( $html, '<table>' ) && false !== strpos( $html, '<thead>' ), "$n: tabela em HTML" );
	$checar( (bool) preg_grep( '/^Para quem é /u', $h2[1] ), "$n: seção \"para quem é\"" );
	$checar( (bool) preg_match( '#<p class="mf-fonte">Fontes: .*?lidos em <time datetime="2026-12-11">#', $html ), "$n: tabela com fonte e data" );
	$checar( (bool) preg_match( '#Atualizado em <time datetime="2026-12-11">11/12/2026</time>#', $html ), "$n: data de atualização visível" );
	$checar( false !== strpos( $html, '/autor/lucas-sertori/' ) && false !== strpos( $vis, 'Por Lucas Sertori' ), "$n: autor Lucas Sertori visível" );
	$checar( false !== strpos( $html, 'class="mf-disc"' ) && false !== strpos( $html, 'mf-aviso' ), "$n: aviso no topo e no fim" );
	if ( 'melhor-curso-de-mercado-livre-ads' === $n ) {
		$checar( (bool) preg_match( '#<p class="mf-disc">[^<]*Ads Fácil[^<]*da própria Marketfacil#u', $html ), "$n: aviso do topo diz que o Ads Fácil é da Marketfacil" );
		$checar( false === strpos( $vis, 'é parceira' ), "$n: não fala em parceria (o curso é próprio)" );
		$checar( strpos( $html, 'Mercado Ads Academy' ) < strpos( $html, 'R$ 997' ), "$n: a opção grátis do Mercado Livre vem antes do curso pago" );
	} else {
		$checar( false !== strpos( $vis, 'pode receber comissão' ), "$n: aviso de afiliado com comissão" );
		$checar( false !== strpos( $html, 'class="mf-mini"' ), "$n: caixa do cupom" );
	}
	$checar( ! preg_match( '/link/i', $vis ), "$n: sem a palavra \"link\" no texto visível" );
	$checar( ! preg_match( '/link/i', $g['titulo'] . $g['desc'] . $g['h1'] ), "$n: sem \"link\" no title, description e H1" );
	$checar( mb_strlen( $g['desc'] ) <= 160, "$n: description com " . mb_strlen( $g['desc'] ) . ' caracteres (até 160)' );
	$checar( ! preg_match( '/20\d\d/', $g['titulo'] . $g['h1'] ), "$n: title e H1 sem ano" );
	foreach ( $alvos as $alvo ) {
		$checar( false !== strpos( $html, $alvo ), "$n: tem $alvo" );
	}
	$outros = array_filter( array_keys( mfsg_guias() ), function ( $c ) use ( $caminho ) { return $c !== $caminho; } );
	$liga   = array_filter( $outros, function ( $c ) use ( $html ) { return false !== strpos( $html, 'href="https://marketfacil.com.br/' . $c . '/"' ); } );
	$checar( count( $liga ) >= 2, "$n: liga para " . count( $liga ) . ' outros guias' );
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
	$checar( count( $faq ) >= 5 && count( $faq ) === count( $g['faq'] ) && substr_count( $html, '<details><summary>' ) >= count( $g['faq'] ), "$n: FAQPage igual à FAQ visível (" . count( $faq ) . ' perguntas)' );
	$trilha = $porTipo['BreadcrumbList'][0]['itemListElement'] ?? array();
	$checar( 3 === count( $trilha ) && 'https://marketfacil.com.br/guias/' === $trilha[1]['item'], "$n: trilha Início > Guias > página" );
}

/* Números que vêm das páginas oficiais (11/12/2026) e as contas com os cupons */
$pr = $saidas['joompulse-preco.html'];
foreach ( array( 'R$ 664/mês', 'R$ 3.984', 'R$ 2.164/mês', 'R$ 12.984', 'R$ 4.108', 'R$ 49.300', 'R$ 398,40', 'R$ 2.390,40', 'R$ 199,20', 'R$ 1.298,40', 'R$ 7.790,40' ) as $v ) {
	$checar( false !== strpos( $pr, $v ), "joompulse-preco: $v" );
}
$ol = $saidas['olist-tiny-preco.html'];
foreach ( array( 'R$ 66', 'R$ 141,60', 'R$ 273', 'R$ 568,90', 'R$ 88,50', 'R$ 87,79', 'R$ 169,26', 'R$ 352,72' ) as $v ) {
	$checar( false !== strpos( $ol, $v ), "olist-tiny-preco: $v" );
}
$checar( abs( 664 * 0.6 - 398.40 ) < 0.01 && abs( 3984 * 0.6 / 12 - 199.20 ) < 0.01 && abs( 141.60 * 0.62 - 87.79 ) < 0.01 && abs( 568.90 * 0.62 - 352.72 ) < 0.01, 'contas dos cupons conferem' );

/* Nenhum marcador "a confirmar" pode ir ao ar */
foreach ( $saidas as $n => $h ) {
	$checar( false === strpos( $h, 'mfsg-pend' ) && false === stripos( $h, 'a confirmar' ), "$n: sem marcador \"a confirmar\"" );
}

/* 2. Hub /guias/ com os 12 guias, por assunto */
$hub = new WP_Post(); $hub->ID = 9301; $hub->post_name = 'guias';
$h = mfsg_guias_hub_html( $hub );
$saidas['guias.html'] = $h;
$checar( 1 === substr_count( $h, '<h1' ) && 12 === substr_count( $h, '<li><a href="https://marketfacil.com.br/guias/' ), 'hub com 1 H1 e os 12 guias' );
foreach ( array_keys( mfsg_guias() ) as $c ) {
	$checar( 1 === substr_count( $h, 'href="https://marketfacil.com.br/' . $c . '/"' ), "hub lista /$c/ uma vez" );
}
$checar( false !== strpos( $h, '<h2>JoomPulse e pesquisa de mercado</h2>' ) && strpos( $h, '<h2>JoomPulse e pesquisa de mercado</h2>' ) < strpos( $h, '<h2>JoomPro e importação</h2>' ) && strpos( $h, '<h2>JoomPro e importação</h2>' ) < strpos( $h, '<h2>ERP: Olist Tiny e Bling</h2>' ) && strpos( $h, '<h2>ERP: Olist Tiny e Bling</h2>' ) < strpos( $h, '<h2>Mercado Livre Ads</h2>' ), 'hub por assunto, na ordem JoomPulse, JoomPro, Olist, Ads' );
$checar( false === strpos( $h, '<h2>Outros guias</h2>' ), 'hub sem guia fora dos grupos' );
preg_match( '#<script type="application/ld\+json">(.*?)</script>#s', $h, $m );
$ldh = json_decode( $m[1] ?? '', true );
$col = array_values( array_filter( $ldh['@graph'] ?? array(), function ( $e ) { return 'CollectionPage' === $e['@type']; } ) );
$checar( 12 === count( $col[0]['mainEntity']['itemListElement'] ?? array() ), 'hub com CollectionPage e ItemList dos 12 guias' );
$checar( mb_strlen( 'Preço e uso da JoomPulse e da JoomPro, produtos mais vendidos, vendas de concorrentes, fornecedor da China, ERP e cursos de Ads, com fonte e data.' ) <= 160 && false !== strpos( $h, 'Preço e uso da JoomPulse' ), 'hub com description nova até 160 caracteres' );
$checar( ! preg_match( '/link/i', $visivel( $h ) ), 'hub sem a palavra "link"' );

/* 3. Roteamento das páginas novas */
foreach ( array( 'guias/joompulse-preco', 'guias/melhor-curso-de-mercado-livre-ads' ) as $c ) {
	$checar( isset( mfsg_guias()[ $c ] ), "roteador conhece $c" );
}
$GLOBALS['CTX']['page'] = ( function () { $p = new WP_Post(); $p->ID = 9400; $p->post_name = 'joompulse-preco'; return $p; } )();
ob_start();
mfsg_renderizar_guias();
$checar( '' === ob_get_clean(), 'roteador ignora a página "joompulse-preco" fora de /guias/' );
$GLOBALS['CTX']['page'] = null;

/* 4. Blocos "Compare antes" com os guias novos (HTML real de 11/12/2026) */
$casos = array(
	'cupom/joompulse'             => array( 'cupom-joompulse', array( '/guias/joompulse-preco/', '/guias/o-que-e-a-joompulse/', '/guias/alternativas-ao-nubimetrics/' ) ),
	'cupom/joompro'               => array( 'cupom-joompro', array( '/guias/o-que-e-a-joompro/', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) ),
	'cupom/olist-tiny'            => array( 'cupom-olist-tiny', array( '/guias/olist-tiny-preco/', '/guias/melhor-erp-para-mercado-livre/' ) ),
	'cupom/bling'                 => array( 'cupom-bling', array( '/guias/melhor-erp-para-mercado-livre/' ) ),
	'analise/joompro-e-confiavel' => array( 'analise-joompro-e-confiavel', array( '/guias/o-que-e-a-joompro/', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/' ) ),
);
foreach ( $casos as $chave => $c ) {
	$antes  = file_get_contents( '/w/tests/fixtures/' . $c[0] . '-2026-12-11.html' );
	$depois = mfsg_aplicar_ponte( $antes, $chave );
	$fim    = strpos( $depois, mfsg_pontes()[ $chave ]['antes'] );
	foreach ( $c[1] as $alvo ) {
		$pos = strpos( $depois, 'href="https://marketfacil.com.br' . $alvo . '"' );
		$checar( false !== $pos && $pos < $fim, "$chave: aponta para $alvo antes de " . strip_tags( mfsg_pontes()[ $chave ]['antes'] ) );
	}
	$checar( $depois === mfsg_aplicar_ponte( $depois, $chave ), "$chave: aplicar duas vezes não duplica" );
	$checar( ! preg_match( '/link/i', $visivel( mfsg_ponte_html( mfsg_pontes()[ $chave ]['guias'] ) ) ), "$chave: bloco sem a palavra \"link\"" );
	$saidas[ 'ponte-' . $c[0] . '.html' ] = $depois;
}
$checar( false === strpos( mfsg_ponte_html( mfsg_pontes()['cupom/bling']['guias'] ), 'olist-tiny-preco' ), 'cupom do Bling não ganha o guia de preço do Olist Tiny' );

/* 5. Guias do lote 2 ganham ligações para os novos */
$lig = array(
	'mfsg_guia_pesquisa'    => '/guias/joompulse-preco/',
	'mfsg_guia_nubimetrics' => '/guias/joompulse-preco/',
	'mfsg_guia_importar'    => '/guias/o-que-e-a-joompro/',
	'mfsg_guia_erp'         => '/guias/olist-tiny-preco/',
);
foreach ( $lig as $fn => $alvo ) {
	$checar( in_array( $alvo, array_column( call_user_func( $fn )['relac'], 1 ), true ), "$fn: \"Leia também\" com $alvo" );
}

/* 6. llms.txt */
$llms = file_get_contents( mfsg_llms_arquivo() );
foreach ( array_keys( mfsg_guias() ) as $caminho ) {
	$checar( false !== strpos( $llms, 'https://marketfacil.com.br/' . $caminho . '/' ), "llms.txt tem /$caminho/" );
}
$checar( false !== strpos( $llms, 'curso da própria Marketfacil' ), 'llms.txt avisa que o Ads Fácil é da Marketfacil' );
$checar( ! preg_match( '/\blinks?\b/i', $llms ) && false === stripos( $llms, 'a confirmar' ), 'llms.txt sem "link" e sem "a confirmar"' );

foreach ( $saidas as $n => $h ) {
	echo "=====ARQUIVO $n=====\n" . $h . "\n";
}
echo $falhas ? "RESULTADO: $falhas falha(s)\n" : "RESULTADO: tudo ok\n";
