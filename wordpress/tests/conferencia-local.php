<?php
/**
 * Testa a conferência semanal do plugin 1.4.6 fora do WordPress, com stubs e destinos simulados
 * (nenhuma requisição de rede é feita).
 *
 * Uso: php wordpress/tests/conferencia-local.php
 * Sai com código 0 se todos os casos passarem.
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
define( 'HOUR_IN_SECONDS', 3600 );
define( 'MINUTE_IN_SECONDS', 60 );
$RAIZ = dirname( __DIR__ );

class WP_Post {
	public $ID; public $post_type = 'cupom'; public $post_status = 'publish'; public $post_name; public $post_title; public $menu_order = 0; public $post_content = '';
}
class WP_Error {
	private $m; public function __construct( $c = '', $m = '' ) { $this->m = $m; } public function get_error_message() { return $this->m; }
}
class Resp_Falsa { public $url; public function __construct( $u ) { $this->url = $u; } }
class Http_Falso { private $u; public function __construct( $u ) { $this->u = $u; } public function get_response_object() { return new Resp_Falsa( $this->u ); } }

$GLOBALS['posts'] = array();
$GLOBALS['meta']  = array();
$GLOBALS['opt']   = array();
$GLOBALS['hooks'] = array();
$GLOBALS['mails'] = array();
$GLOBALS['posts_http'] = array();
$GLOBALS['agenda'] = array();
$GLOBALS['destinos'] = array(); // url => array( codigo, corpo, url_final ) ou WP_Error

function add_action( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['hooks'][ $h ][] = $cb; }
function add_filter( $h, $cb, $p = 10, $a = 1 ) { $GLOBALS['hooks'][ $h ][] = $cb; }
function apply_filters( $h, $v ) { $args = func_get_args(); array_shift( $args ); foreach ( $GLOBALS['hooks'][ $h ] ?? array() as $cb ) { $args[0] = call_user_func_array( $cb, $args ); } return $args[0]; }
function register_post_type( $t, $a ) {}
function register_post_meta( $t, $k, $a ) { $GLOBALS['san'][ $k ] = $a['sanitize_callback']; }
function get_option( $k, $d = false ) { return $GLOBALS['opt'][ $k ] ?? $d; }
function update_option( $k, $v, $a = null ) { $GLOBALS['opt'][ $k ] = $v; return true; }
function flush_rewrite_rules( $h = true ) {}
function wp_unslash( $v ) { return $v; }
function sanitize_text_field( $v ) { return trim( preg_replace( '/[\r\n\t ]+/', ' ', strip_tags( (string) $v ) ) ); }
function sanitize_textarea_field( $v ) { return trim( strip_tags( (string) $v ) ); }
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function absint( $v ) { return abs( (int) $v ); }
function esc_html( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $v ) { return htmlspecialchars( (string) $v, ENT_QUOTES, 'UTF-8' ); }
function wp_strip_all_tags( $v ) { return trim( strip_tags( (string) $v ) ); }
function wp_kses( $v, $tags ) { return strip_tags( (string) $v, '<' . implode( '><', array_keys( $tags ) ) . '>' ); }
function wp_parse_url( $u, $c = -1 ) { return parse_url( $u, $c ); }
function home_url( $p = '' ) { return 'https://exemplo.test' . $p; }
function admin_url( $p = '' ) { return 'https://exemplo.test/wp-admin/' . $p; }
function get_permalink( $p ) { $p = is_object( $p ) ? $p : $GLOBALS['posts'][ $p ]; return home_url( ( 'parceiro' === $p->post_type ? '/parceiros/' : '/cupons/' ) . $p->post_name . '/' ); }
function get_post_type( $p ) { $p = is_object( $p ) ? $p : ( $GLOBALS['posts'][ $p ] ?? null ); return $p ? $p->post_type : false; }
function get_the_title( $p ) { $p = is_object( $p ) ? $p : $GLOBALS['posts'][ $p ]; return $p->post_title; }
function get_post_meta( $id, $k, $s = true ) { return $GLOBALS['meta'][ $id ][ $k ] ?? ''; }
function update_post_meta( $id, $k, $v ) { $GLOBALS['meta'][ $id ][ $k ] = $v; return true; }
function delete_post_meta( $id, $k ) { unset( $GLOBALS['meta'][ $id ][ $k ] ); return true; }
function get_posts( $a ) {
	$tipos = (array) ( $a['post_type'] ?? 'cupom' );
	$r = array_values( array_filter( $GLOBALS['posts'], function ( $p ) use ( $a, $tipos ) { return in_array( $p->post_type, $tipos, true ) && ( empty( $a['name'] ) || $p->post_name === $a['name'] ) && 'publish' === $p->post_status; } ) );
	return array_slice( $r, 0, ( $a['posts_per_page'] ?? -1 ) < 0 ? 999 : $a['posts_per_page'] );
}
function get_page_by_path( $p ) { $x = new WP_Post(); $x->post_content = $GLOBALS['links_conteudo'] ?? ''; return $x; }
function wp_next_scheduled( $h ) { return $GLOBALS['agenda'][ $h ] ?? false; }
function wp_schedule_event( $t, $r, $h ) { $GLOBALS['agenda'][ $h ] = array( $t, $r ); return true; }
function wp_schedule_single_event( $t, $h, $a ) { $GLOBALS['agenda_unica'][] = array( $h, $a ); return true; }
function wp_clear_scheduled_hook( $h ) { unset( $GLOBALS['agenda'][ $h ] ); }
function wp_date( $f ) { return '2026-12-17'; }
function wp_mail( $para, $assunto, $texto ) { $GLOBALS['mails'][] = array( $para, $assunto, $texto ); return true; }
function get_transient( $k ) { return $GLOBALS['trans'][ $k ] ?? false; }
function set_transient( $k, $v, $t ) { $GLOBALS['trans'][ $k ] = $v; return true; }
function delete_transient( $k ) { unset( $GLOBALS['trans'][ $k ] ); return true; }
function current_user_can( $c ) { return $GLOBALS['pode'] ?? true; }
function is_wp_error( $x ) { return $x instanceof WP_Error; }
function wp_remote_get( $url, $args ) {
	$GLOBALS['chamados'][] = $url;
	$d = $GLOBALS['destinos'][ $url ] ?? new WP_Error( 'x', 'destino não simulado: ' . $url );
	if ( $d instanceof WP_Error ) { return $d; }
	return array( 'response' => array( 'code' => $d[0] ), 'body' => $d[1], 'http_response' => new Http_Falso( $d[2] ?? $url ) );
}
function wp_remote_post( $url, $args ) { $GLOBALS['posts_http'][] = array( $url, json_decode( $args['body'], true ) ); return array( 'response' => array( 'code' => 200 ), 'body' => '' ); }
function wp_remote_retrieve_response_code( $r ) { return $r['response']['code']; }
function wp_remote_retrieve_body( $r ) { return $r['body']; }

require getenv( 'MF_PLUGIN' ) ?: $RAIZ . '/mu-plugins/marketfacil-cupons.php';
mf_cupons_registrar();

$falhas = 0;
function confere( $nome, $cond, $detalhe = '' ) {
	global $falhas;
	echo ( $cond ? 'ok    ' : 'FALHA ' ) . $nome . ( $cond || '' === $detalhe ? '' : ' -> ' . $detalhe ) . "\n";
	if ( ! $cond ) { $falhas++; }
}
function novo( $id, $slug, $meta, $tipo = 'cupom' ) {
	$p = new WP_Post(); $p->ID = $id; $p->post_name = $slug; $p->post_title = 'Cupom ' . $slug; $p->post_type = $tipo;
	$GLOBALS['posts'][ $id ] = $p;
	$GLOBALS['meta'][ $id ] = $meta;
	return $p;
}
function m( $id, $k ) { return $GLOBALS['meta'][ $id ][ $k ] ?? ''; }

$GLOBALS['opt']['admin_email'] = 'admin@exemplo.test';
$GLOBALS['opt']['rank-math-options-instant-indexing'] = array( 'indexnow_api_key' => 'abcdef0123456789' );

// ---------- cadastro ----------
$base = array( 'mf_codigo_status' => 'confirmado', 'mf_conferido_em' => '2026-12-09', 'mf_conferido_fonte' => 'checagem' );
novo( 1, 'bom', $base + array( 'mf_codigo' => 'MARKETFACIL', 'mf_link' => 'https://parceiro.test/planos/MARKETFACIL/', '_mf_prova_texto' => 'MARKETFACIL' ) );
novo( 2, 'cai', $base + array( 'mf_codigo' => 'MF10', 'mf_link' => 'https://cai.test/?ref=MF10' ) );
novo( 3, 'antibot', $base + array( 'mf_codigo' => 'MF20', 'mf_link' => 'https://antibot.test/?ref=MF20' ) );
novo( 4, 'tira-param', $base + array( 'mf_codigo' => 'MF30', 'mf_link' => 'https://tira.test/?parceiro=MF30' ) );
novo( 5, 'prova-muda', $base + array( 'mf_codigo' => 'MF40', 'mf_link' => 'https://muda.test/?p=MF40', '_mf_prova_texto' => '15 dias' ) );
novo( 6, 'manual-com-data', $base + array( 'mf_codigo' => 'MF50', 'mf_link' => 'https://manual.test/', '_mf_conf_modo' => 'manual', '_mf_conf_manual_em' => '2026-12-15' ) );
novo( 7, 'manual-sem-data', $base + array( 'mf_codigo' => 'MF60', 'mf_link' => 'https://manual2.test/', '_mf_conf_modo' => 'manual' ) );
novo( 8, 'manual-sem-nada', array( 'mf_codigo' => 'MF70', 'mf_link' => 'https://manual3.test/', '_mf_conf_modo' => 'manual' ) );
novo( 9, 'servico', array( 'mf_link' => 'https://servico.test/x', 'mf_conferido_em' => '2026-12-09', 'mf_conferido_fonte' => 'checagem' ), 'parceiro' );

$D = &$GLOBALS['destinos'];
$D['https://parceiro.test/planos/MARKETFACIL/'] = array( 200, '<input value="MARKETFACIL">', 'https://parceiro.test/planos/MARKETFACIL' );
$D['https://cai.test/?ref=MF10'] = array( 200, 'ok', 'https://cai.test/?ref=MF10' );
$D['https://antibot.test/?ref=MF20'] = array( 200, 'ok' );
$D['https://tira.test/?parceiro=MF30'] = array( 200, 'ok', 'https://tira.test/home/?parceiro=MF30' );
$D['https://muda.test/?p=MF40'] = array( 200, '<p>Teste grátis por 15 dias, sem cartão.</p>' );
$D['https://servico.test/x'] = array( 200, 'ok' );

novo( 12, 'manual-data-futura', $base + array( 'mf_codigo' => 'MF80', 'mf_link' => 'https://manual4.test/', '_mf_conf_modo' => 'manual', '_mf_conf_manual_em' => '2027-01-01' ) );

// ---------- rodada 1: tudo bom ----------
$mudaram = mf_cupons_conferir_todos();
confere( 'agenda semanal criada no init', function_exists( 'mf_cupons_agendar' ) && ( mf_cupons_agendar() || true ) && 'weekly' === ( $GLOBALS['agenda']['mf_cupons_conferir_todos'][1] ?? '' ) );
confere( 'sucesso grava a data de hoje com fonte checagem', '2026-12-17' === m( 1, 'mf_conferido_em' ) && 'checagem' === m( 1, 'mf_conferido_fonte' ) && 'ok' === m( 1, '_mf_conf_status' ) );
confere( 'URL final sem a barra continua com o código no caminho', 'ok' === m( 1, '_mf_conf_status' ), m( 1, '_mf_conf_motivo' ) );
confere( 'parceiro (serviço) também é conferido, sem lista fixa', '2026-12-17' === m( 9, 'mf_conferido_em' ) );
confere( 'manual com data usa a data manual', '2026-12-15' === m( 6, 'mf_conferido_em' ) && 'checagem' === m( 6, 'mf_conferido_fonte' ) );
confere( 'manual sem data nova mantém a última conferência real', '2026-12-09' === m( 7, 'mf_conferido_em' ) && 'checagem' === m( 7, 'mf_conferido_fonte' ), m( 7, 'mf_conferido_fonte' ) );
confere( 'manual sem nenhuma data fica sem selo', 'nao_confirmado' === m( 8, 'mf_conferido_fonte' ) && '' === mf_cupons_conferido_real( 8 ) );
confere( 'data manual futura é ignorada (mantém a última real)', '2026-12-09' === m( 12, 'mf_conferido_em' ) && 'checagem' === m( 12, 'mf_conferido_fonte' ) );
confere( 'manual não chama o destino', ! in_array( 'https://manual.test/', $GLOBALS['chamados'], true ) && 'manual' === m( 6, '_mf_conf_status' ) );
$ix = end( $GLOBALS['posts_http'] );
confere( 'IndexNow com a chave do Rank Math e só as páginas que mudaram + hubs', $ix && 'abcdef0123456789' === $ix[1]['key'] && ! in_array( 'https://exemplo.test/cupons/manual-sem-data/', $ix[1]['urlList'], true ) && in_array( 'https://exemplo.test/cupons/bom/', $ix[1]['urlList'], true ) && in_array( 'https://exemplo.test/cupons/', $ix[1]['urlList'], true ), json_encode( $ix[1]['urlList'] ?? null ) );
confere( 'tokens de afiliado guardados na 1ª conferência boa', '["p=MF40"]' === m( 5, '_mf_conf_tokens' ) && '["\/MARKETFACIL"]' === m( 1, '_mf_conf_tokens' ), m( 1, '_mf_conf_tokens' ) );
confere( 'nenhum e-mail na rodada boa', 0 === count( $GLOBALS['mails'] ), json_encode( $GLOBALS['mails'] ) );
$lastmod = apply_filters( 'rank_math/sitemap/entry', array( 'mod' => '2026-01-01' ), 'post', $GLOBALS['posts'][1] );
confere( 'lastmod do sitemap acompanha a conferência', '2026-12-17T12:00:00+00:00' === $lastmod['mod'] );

// ---------- rodada 2: falhas ----------
$GLOBALS['posts_http'] = array();
$D['https://cai.test/?ref=MF10'] = array( 404, 'não encontrado' );
$D['https://antibot.test/?ref=MF20'] = array( 403, '<title>Just a moment...</title><script src="/cdn-cgi/challenge-platform/x"></script>' );
$D['https://tira.test/?parceiro=MF30'] = array( 200, 'ok', 'https://tira.test/home/' );
$D['https://muda.test/?p=MF40'] = array( 200, '<p>Teste grátis por 15 dias, sem cartão e com 20% de desconto.</p>' );
mf_cupons_conferir_todos();
confere( '1ª falha não tira o selo', 'checagem' === m( 2, 'mf_conferido_fonte' ) && 1 === (int) m( 2, '_mf_conf_falhas' ) && 'confirmado' === m( 2, 'mf_codigo_status' ) );
confere( 'anti-bot não conta falha nem tira o selo, e pede modo manual', 'bloqueado' === m( 3, '_mf_conf_status' ) && 0 === (int) m( 3, '_mf_conf_falhas' ) && 'checagem' === m( 3, 'mf_conferido_fonte' ) && false !== strpos( m( 3, '_mf_conf_motivo' ), 'manual' ), m( 3, '_mf_conf_motivo' ) );
confere( 'anti-bot avisa por e-mail uma vez', 1 === count( array_filter( $GLOBALS['mails'], function ( $x ) { return false !== strpos( $x[1], 'anti-bot' ); } ) ) );
confere( 'parâmetro de afiliado removido é falha', false !== strpos( m( 4, '_mf_conf_motivo' ), 'parceiro=MF30' ), m( 4, '_mf_conf_motivo' ) );
$mail_muda = array_filter( $GLOBALS['mails'], function ( $x ) { return false !== strpos( $x[1], 'Condição mudou' ); } );
confere( 'texto em volta da prova mudou: e-mail ao admin', 1 === count( $mail_muda ) );
confere( 'sem mudança de data, nada vai ao IndexNow', 0 === count( $GLOBALS['posts_http'] ), json_encode( $GLOBALS['posts_http'] ) );

// ---------- rodada 3: 2ª falha seguida ----------
$GLOBALS['mails'] = array();
mf_cupons_conferir_todos();
confere( '2ª falha: não confirmado, sem selo, código a confirmar', 'nao_confirmado' === m( 2, 'mf_conferido_fonte' ) && '' === mf_cupons_conferido_real( 2 ) && 'a_confirmar' === m( 2, 'mf_codigo_status' ) );
confere( 'anti-bot na 2ª rodada não repete o e-mail', 0 === count( array_filter( $GLOBALS['mails'], function ( $x ) { return false !== strpos( $x[1], 'anti-bot' ); } ) ) );
confere( '2ª falha: um e-mail por cupom caído', 2 === count( array_filter( $GLOBALS['mails'], function ( $x ) { return false !== strpos( $x[1], 'não confirmado' ); } ) ), json_encode( array_column( $GLOBALS['mails'], 1 ) ) );
$ix = end( $GLOBALS['posts_http'] );
confere( 'IndexNow avisa as páginas que perderam o selo', $ix && in_array( 'https://exemplo.test/cupons/cai/', $ix[1]['urlList'], true ) && ! in_array( 'https://exemplo.test/cupons/bom/', $ix[1]['urlList'], true ) );
$GLOBALS['mails'] = array();
mf_cupons_conferir_todos();
confere( '3ª falha não repete o e-mail', 0 === count( $GLOBALS['mails'] ) );

// ---------- volta ----------
$D['https://cai.test/?ref=MF10'] = array( 200, 'ok' );
mf_cupons_conferir_todos();
confere( 'voltou: selo de volta com a data de hoje e status original', 'checagem' === m( 2, 'mf_conferido_fonte' ) && 'confirmado' === m( 2, 'mf_codigo_status' ) && '' === m( 2, '_mf_conf_rebaixado' ) && 0 === (int) m( 2, '_mf_conf_falhas' ) );

// ---------- troca do destino recalcula os tokens ----------
$GLOBALS['meta'][5]['mf_link'] = 'https://muda.test/?p=OUTRO';
$D['https://muda.test/?p=OUTRO'] = array( 200, '<p>Teste grátis por 15 dias, sem cartão e com 20% de desconto.</p>' );
mf_cupons_conferir_todos();
confere( 'destino trocado: tokens recalculados, sem falha falsa', 'ok' === m( 5, '_mf_conf_status' ) && '["p=OUTRO"]' === m( 5, '_mf_conf_tokens' ), m( 5, '_mf_conf_motivo' ) );

// ---------- rodada em andamento ----------
set_transient( 'mf_cupons_conferindo', 1, 60 );
$GLOBALS['chamados'] = array();
mf_cupons_conferir_todos();
confere( 'rodada simultânea não roda', array() === $GLOBALS['chamados'] );
delete_transient( 'mf_cupons_conferindo' );

// ---------- capacidade ----------
$GLOBALS['pode'] = false;
ob_start(); mf_cupons_mapa_html(); $saida_mapa = ob_get_clean();
confere( 'mapa (com comissão) não abre sem manage_options', '' === $saida_mapa );
$GLOBALS['pode'] = true;

// ---------- cupom novo, sem lista ----------
$GLOBALS['agenda_unica'] = array();
$p = novo( 10, 'novo', array( 'mf_codigo' => 'NOVO', 'mf_link' => 'https://novo.test/?c=NOVO' ) );
mf_cupons_ao_publicar( 'publish', 'draft', $p );
confere( 'cupom novo publicado agenda IndexNow da página e do hub', array( 'https://exemplo.test/cupons/novo/', 'https://exemplo.test/cupons/' ) === ( $GLOBALS['agenda_unica'][0][1][0] ?? null ) );
$D['https://novo.test/?c=NOVO'] = array( 200, 'ok' );
mf_cupons_conferir_todos();
confere( 'cupom novo entra na conferência sozinho', '2026-12-17' === m( 10, 'mf_conferido_em' ) );

// ---------- seed ----------
$seed = sys_get_temp_dir() . '/mf-seed-teste-' . getmypid() . '.php';
file_put_contents( $seed, '<?php return ' . var_export( array( 'versao' => 't1', 'parceiros' => array( 'bom' => array( '_mf_portal' => 'https://portal.test', '_mf_prova_texto' => 'OUTRA', 'campos' => array( 'mf_link2' => 'https://parceiro.test/2?c=MARKETFACIL', 'mf_vantagem' => array( 'titulo' => 'Por que', 'itens' => array( 'a' ) ) ) ), 'inexistente' => array( '_mf_portal' => 'x' ) ) ), true ) . ';' );
$n = mf_cupons_aplicar_seed( $seed );
confere( 'seed preenche só campos vazios', 'https://portal.test' === m( 1, '_mf_portal' ) && 'MARKETFACIL' === m( 1, '_mf_prova_texto' ) && 'https://parceiro.test/2?c=MARKETFACIL' === m( 1, 'mf_link2' ) && 3 === $n, "n=$n" );
confere( 'seed não marca a versão como feita enquanto falta página', false === get_option( 'mf_cupons_seed_versao' ) && 0 === mf_cupons_aplicar_seed( $seed ) );
novo( 11, 'inexistente', array() );
confere( 'página criada depois recebe o seed', 1 === mf_cupons_aplicar_seed( $seed ) && 'x' === m( 11, '_mf_portal' ) && 't1' === get_option( 'mf_cupons_seed_versao' ) );
unlink( $seed );
$real = include $RAIZ . '/mu-plugins/seed-parceiros.php';
$txt  = (string) file_get_contents( $RAIZ . '/mu-plugins/seed-parceiros.php' );
confere( 'seed real é PHP que devolve array com versão e sai se aberto direto', is_array( $real ) && ! empty( $real['versao'] ) && false !== strpos( $txt, "defined( 'ABSPATH' )" ) );
confere( 'seed real sem saldo nem valor de contrato', ! preg_match( '/R\$\s*\d|saldo|contrato|4\.000/i', $txt ) );

// ---------- mapa ----------
$GLOBALS['links_conteudo'] = '<a href="https://parceiro.test/planos/MARKETFACIL/">x</a>';
$linhas = mf_cupons_mapa_linhas();
$l1 = array_values( array_filter( $linhas, function ( $l ) { return 1 === $l['id']; } ) )[0];
confere( 'mapa: um parceiro por linha, com a coluna na /links', count( $linhas ) === count( $GLOBALS['posts'] ) && true === $l1['enderecos']['https://parceiro.test/planos/MARKETFACIL/'] && false === $l1['enderecos']['https://parceiro.test/2?c=MARKETFACIL'] );

echo $falhas ? "\n$falhas caso(s) falharam\n" : "\ntodos os casos passaram\n";
exit( $falhas ? 1 : 0 );
