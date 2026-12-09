<?php
/**
 * Plugin Name: Marketfacil Cupons
 * Description: Tipo de conteúdo "cupom" em /cupons/{parceiro}/ e hub /cupons/, com modelo leve próprio (sem tema, sem page builder), JSON-LD e sitemap do Rank Math. LUC-588.
 * Version: 1.0.1
 * Author: Marketfacil
 * Requires PHP: 7.4
 * License: Proprietário
 *
 * Funciona como mu-plugin (wp-content/mu-plugins/) ou como plugin comum
 * (wp-content/plugins/marketfacil-cupons/). Se existir nos dois lugares,
 * só a primeira cópia carregada vale.
 *
 * Conteúdo: cada parceiro é um post do tipo "cupom". O texto da página sai
 * dos campos mf_* (REST: /wp-json/wp/v2/cupons, campo "meta").
 * Imagens: a imagem destacada é a capa 1200x630 (WebP), usada no topo da
 * caixa do cupom e como og:image. O campo mf_card_id guarda o ID da imagem
 * quadrada 600x600 do card no hub /cupons/. Para trocar a arte, troque a
 * imagem destacada ou o mf_card_id, sem mexer em código.
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'MF_CUPONS_VERSION' ) ) {
	return;
}
define( 'MF_CUPONS_VERSION', '1.0.1' );

/**
 * Campos do cupom. Tipo "json" = string com JSON, validada na gravação.
 *
 * mf_parceiro       Nome do parceiro como aparece no texto ("JoomPulse").
 * mf_codigo         Código do cupom. Vazio = parceiro sem cupom (serviço ou oferta por link).
 * mf_codigo_status  "confirmado" ou "a_confirmar". "a_confirmar" mostra um aviso na página.
 * mf_conferido_em   Data da última conferência (AAAA-MM-DD). Alimenta o "Conferido em" e o mês do title.
 * mf_link           Link de parceria (vai com rel="sponsored nofollow").
 * mf_link_rotulo    Texto do botão ("Ir para a JoomPulse").
 * mf_site           Site oficial do parceiro (Organization.url no JSON-LD).
 * mf_tipo           "sistema" ou "servico" (agrupa o hub).
 * mf_categoria      Rótulo curto da área ("Análise de mercado").
 * mf_h1             H1 próprio (para serviço sem cupom). Vazio = "Cupom de desconto {Parceiro}: {código}".
 * mf_titulo_seo     Title próprio. Aceita {mes} e {ano}. Vazio = padrão com o código.
 * mf_meta_desc      Meta description.
 * mf_beneficio      Benefício confirmado, em texto curto. Vazio = a página não fala em benefício.
 * mf_resposta       Resposta direta (2 ou 3 frases).
 * mf_resumo         JSON: [["Rótulo","Valor"], ...] para a tabela-resumo.
 * mf_passos         JSON: ["Passo 1", ...].
 * mf_para_quem      JSON: ["Item", ...].
 * mf_nao_serve      JSON: ["Item", ...] (opcional).
 * mf_faq            JSON: [{"p":"Pergunta","r":"Resposta"}, ...].
 * mf_historico      JSON: [{"data":"AAAA-MM-DD","texto":"..."}, ...].
 * mf_sameas         JSON: ["https://instagram.com/...", ...] (perfis oficiais do parceiro).
 * mf_card_id        ID do anexo da imagem quadrada do hub (inteiro, salvo como texto).
 */
function mf_cupons_campos() {
	return array(
		'mf_parceiro'      => 'texto',
		'mf_codigo'        => 'texto',
		'mf_codigo_status' => 'texto',
		'mf_conferido_em'  => 'texto',
		'mf_link'          => 'url',
		'mf_link_rotulo'   => 'texto',
		'mf_site'          => 'url',
		'mf_tipo'          => 'texto',
		'mf_categoria'     => 'texto',
		'mf_h1'            => 'texto',
		'mf_titulo_seo'    => 'texto',
		'mf_meta_desc'     => 'texto',
		'mf_beneficio'     => 'texto',
		'mf_resposta'      => 'html',
		'mf_resumo'        => 'json',
		'mf_passos'        => 'json',
		'mf_para_quem'     => 'json',
		'mf_nao_serve'     => 'json',
		'mf_faq'           => 'json',
		'mf_historico'     => 'json',
		'mf_sameas'        => 'json',
		'mf_card_id'       => 'inteiro',
	);
}

/* ------------------------------------------------------------------ */
/* Registro do tipo de conteúdo e dos campos                           */
/* ------------------------------------------------------------------ */

add_action( 'init', 'mf_cupons_registrar' );
function mf_cupons_registrar() {
	register_post_type(
		'cupom',
		array(
			'labels'              => array(
				'name'               => 'Cupons',
				'singular_name'      => 'Cupom',
				'add_new'            => 'Adicionar cupom',
				'add_new_item'       => 'Adicionar cupom',
				'edit_item'          => 'Editar cupom',
				'new_item'           => 'Novo cupom',
				'view_item'          => 'Ver cupom',
				'search_items'       => 'Buscar cupons',
				'not_found'          => 'Nenhum cupom encontrado',
				'not_found_in_trash' => 'Nenhum cupom na lixeira',
				'all_items'          => 'Todos os cupons',
				'menu_name'          => 'Cupons',
			),
			'description'         => 'Cupons e indicações de parceiros da Marketfacil.',
			'public'              => true,
			'has_archive'         => 'cupons',
			'rewrite'             => array(
				'slug'       => 'cupons',
				'with_front' => false,
			),
			'show_in_rest'        => true,
			'rest_base'           => 'cupons',
			'menu_icon'           => 'dashicons-tickets-alt',
			'menu_position'       => 21,
			'supports'            => array( 'title', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
			'exclude_from_search' => false,
		)
	);

	foreach ( mf_cupons_campos() as $chave => $tipo ) {
		register_post_meta(
			'cupom',
			$chave,
			array(
				'type'              => 'string',
				'single'            => true,
				'default'           => '',
				'show_in_rest'      => true,
				'sanitize_callback' => function ( $valor ) use ( $tipo ) {
					return mf_cupons_sanitizar( $valor, $tipo );
				},
				'auth_callback'     => function () {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}

	// Regras de URL novas: limpa uma vez por versão (mu-plugin não tem gancho de ativação).
	if ( get_option( 'mf_cupons_rewrite' ) !== MF_CUPONS_VERSION ) {
		flush_rewrite_rules( false );
		update_option( 'mf_cupons_rewrite', MF_CUPONS_VERSION, true );
	}
}

function mf_cupons_sanitizar( $valor, $tipo ) {
	$valor = is_string( $valor ) ? $valor : '';
	switch ( $tipo ) {
		case 'url':
			// Link de afiliado: guardado byte a byte, sem limpar nem reordenar parâmetros.
			// update_metadata() já tira as barras antes de chamar este filtro: não use wp_unslash aqui.
			$valor = trim( $valor );
			return mf_cupons_link_ok( $valor ) ? $valor : '';
		case 'inteiro':
			return (string) absint( $valor );
		case 'html':
			return wp_kses( $valor, mf_cupons_tags_permitidas() );
		case 'json':
			// Sem wp_unslash: ele apagaria as barras de \" dentro do JSON.
			$valor = trim( $valor );
			if ( '' === $valor ) {
				return '';
			}
			$dados = json_decode( $valor, true );
			return is_array( $dados ) ? wp_json_encode( $dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : '';
		default:
			return sanitize_text_field( $valor );
	}
}

/**
 * Aceita só http(s) e recusa caracteres que quebrariam o atributo HTML.
 * Não altera a URL: os parâmetros de rastreio (utm_*, ref, partner...) chegam ao parceiro como estão.
 */
function mf_cupons_link_ok( $url ) {
	return is_string( $url ) && (bool) preg_match( '#^https?://[^\s"\'<>`]+$#i', $url );
}

function mf_cupons_tags_permitidas() {
	return array(
		'a'      => array(
			'href'   => true,
			'rel'    => true,
			'target' => true,
		),
		'strong' => array(),
		'em'     => array(),
		'code'   => array(),
		'br'     => array(),
	);
}

/** Lê um campo. Os campos "json" voltam como array. */
function mf_cupons_campo( $post_id, $chave ) {
	$valor = (string) get_post_meta( $post_id, $chave, true );
	$campos = mf_cupons_campos();
	if ( isset( $campos[ $chave ] ) && 'json' === $campos[ $chave ] ) {
		$dados = json_decode( $valor, true );
		return is_array( $dados ) ? $dados : array();
	}
	return $valor;
}

/* ------------------------------------------------------------------ */
/* Sitemap (Rank Math), listagem e ordem                               */
/* ------------------------------------------------------------------ */

// Garante o CPT no sitemap do Rank Math, mesmo que a opção do painel esteja desligada.
add_filter(
	'rank_math/sitemap/exclude_post_type',
	function ( $excluir, $tipo ) {
		return 'cupom' === $tipo ? false : $excluir;
	},
	10,
	2
);

// Hub /cupons/: todos os cupons publicados numa página só, na ordem do campo "Ordem".
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'cupom' ) ) {
			$query->set( 'posts_per_page', 100 );
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/* ------------------------------------------------------------------ */
/* Renderização própria: sai do tema antes de qualquer template        */
/* ------------------------------------------------------------------ */

add_action( 'template_redirect', 'mf_cupons_renderizar', 99 );
function mf_cupons_renderizar() {
	if ( is_singular( 'cupom' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			mf_cupons_enviar_cabecalhos();
			echo mf_cupons_html_cupom( $post ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* abaixo.
			exit;
		}
	}
	if ( is_post_type_archive( 'cupom' ) ) {
		mf_cupons_enviar_cabecalhos();
		echo mf_cupons_html_hub(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
}

function mf_cupons_enviar_cabecalhos() {
	if ( ! headers_sent() ) {
		status_header( 200 );
		header( 'Content-Type: text/html; charset=UTF-8' );
	}
}

/* ------------------------------------------------------------------ */
/* Utilitários                                                         */
/* ------------------------------------------------------------------ */

function mf_cupons_meses() {
	return array( 1 => 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro' );
}

/** "2026-12-09" -> "09/12/2026". */
function mf_cupons_data_br( $iso ) {
	$t = strtotime( (string) $iso );
	return $t ? gmdate( 'd/m/Y', $t ) : '';
}

/** Mês e ano por extenso da data de conferência ("dezembro de 2026"). */
function mf_cupons_mes_ano( $iso ) {
	$t = strtotime( (string) $iso );
	if ( ! $t ) {
		$t = time();
	}
	$meses = mf_cupons_meses();
	return array( $meses[ (int) gmdate( 'n', $t ) ], gmdate( 'Y', $t ) );
}

function mf_cupons_titulo( $post_id ) {
	$parceiro = mf_cupons_campo( $post_id, 'mf_parceiro' );
	$codigo   = mf_cupons_campo( $post_id, 'mf_codigo' );
	list( $mes, $ano ) = mf_cupons_mes_ano( mf_cupons_campo( $post_id, 'mf_conferido_em' ) );
	$modelo = mf_cupons_campo( $post_id, 'mf_titulo_seo' );
	if ( '' === $modelo ) {
		$modelo = $codigo
			? 'Cupom de desconto ' . $parceiro . ' {mes} {ano}: ' . $codigo
			: 'Cupom de desconto ' . $parceiro . ' {mes} {ano}';
	}
	$titulo = str_replace( array( '{mes}', '{ano}' ), array( $mes, $ano ), $modelo );
	return $titulo . ' | Marketfacil';
}

function mf_cupons_h1( $post_id ) {
	$h1 = mf_cupons_campo( $post_id, 'mf_h1' );
	if ( '' !== $h1 ) {
		return $h1;
	}
	$parceiro = mf_cupons_campo( $post_id, 'mf_parceiro' );
	$codigo   = mf_cupons_campo( $post_id, 'mf_codigo' );
	return $codigo ? 'Cupom de desconto ' . $parceiro . ': ' . $codigo : 'Cupom de desconto ' . $parceiro;
}

function mf_cupons_texto( $html ) {
	return wp_kses( (string) $html, mf_cupons_tags_permitidas() );
}

function mf_cupons_json_ld( $dados ) {
	return '<script type="application/ld+json">' . wp_json_encode( $dados, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
}

/** Imagem de um anexo. Retorna [url, largura, altura] ou null. */
function mf_cupons_imagem( $anexo_id ) {
	$anexo_id = absint( $anexo_id );
	if ( ! $anexo_id ) {
		return null;
	}
	$img = wp_get_attachment_image_src( $anexo_id, 'full' );
	return $img ? array( $img[0], (int) $img[1], (int) $img[2] ) : null;
}

/** Capa 1200x630 (imagem destacada). */
function mf_cupons_logo( $post_id ) {
	return mf_cupons_imagem( get_post_thumbnail_id( $post_id ) );
}

/** Card quadrado do hub; sem ele, usa a capa. */
function mf_cupons_card( $post_id ) {
	$card = mf_cupons_imagem( mf_cupons_campo( $post_id, 'mf_card_id' ) );
	return $card ? $card : mf_cupons_logo( $post_id );
}

function mf_cupons_og_padrao() {
	return apply_filters( 'mf_cupons_og_imagem', 'https://marketfacil.com.br/wp-content/uploads/2026/10/og-marketfacil.jpg' );
}

/* ------------------------------------------------------------------ */
/* <head> e moldura comuns                                             */
/* ------------------------------------------------------------------ */

function mf_cupons_css() {
	return ':root{--tx:#1a1d24;--mu:#5b6270;--bg:#fff;--sf:#f5f7fa;--bd:#e3e7ee;--ac:#0b5cff;--ok:#0a7a3d;--wa:#8a5a00;--wab:#fff6e0}'
		. '@media(prefers-color-scheme:dark){:root{--tx:#e9ecf2;--mu:#a3aab8;--bg:#12151b;--sf:#1b2029;--bd:#2c3340;--ac:#7aa7ff;--ok:#5fd394;--wa:#ffd27a;--wab:#2b2414}}'
		. '*{box-sizing:border-box}html{-webkit-text-size-adjust:100%}'
		. 'body{margin:0;font:16px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;color:var(--tx);background:var(--bg)}'
		. 'a{color:var(--ac)}.mf-w{max-width:760px;margin:0 auto;padding:0 16px}'
		. '.mf-top{border-bottom:1px solid var(--bd)}.mf-top .mf-w{display:flex;align-items:center;justify-content:space-between;gap:12px;min-height:56px}'
		. '.mf-marca{font-weight:800;font-size:19px;color:var(--tx);text-decoration:none}.mf-nav a{margin-left:14px;font-size:15px}'
		. '.mf-bc{font-size:14px;color:var(--mu);margin:16px 0 4px}.mf-bc a{color:var(--mu)}'
		. 'h1{font-size:clamp(26px,6vw,36px);line-height:1.2;margin:8px 0 16px;overflow-wrap:anywhere}'
		. 'h2{font-size:22px;line-height:1.3;margin:36px 0 12px}'
		. '.mf-box{border:2px dashed var(--ac);border-radius:14px;padding:18px;background:var(--sf);margin:0 0 20px}'
		. '.mf-capa{display:block;width:100%;height:auto;border-radius:10px;margin:0 0 14px;background:#101f2b}.mf-box-top{margin-bottom:10px}'
		. '.mf-rot{font-size:14px;color:var(--mu);margin:0}.mf-par{font-weight:700;margin:0}'
		. '.mf-cod{display:flex;flex-wrap:wrap;gap:10px;align-items:center}'
		. '.mf-cod code{font:700 clamp(20px,5.5vw,26px)/1.2 ui-monospace,SFMono-Regular,Consolas,monospace;letter-spacing:.04em;padding:10px 14px;border-radius:10px;background:var(--bg);border:1px solid var(--bd);user-select:all;overflow-wrap:anywhere}'
		. '.mf-btn{display:inline-block;font:600 16px/1 system-ui,sans-serif;padding:13px 18px;border-radius:10px;border:0;cursor:pointer;text-decoration:none;text-align:center}'
		. '.mf-copiar{background:var(--tx);color:var(--bg)}.mf-ir{background:var(--ac);color:var(--bg);margin-top:14px;display:block}'
		. '.mf-conf{color:var(--ok);font-size:14px;margin:12px 0 0;font-weight:600}.mf-nota{font-size:13px;color:var(--mu);margin:8px 0 0}'
		. '.mf-alerta{background:var(--wab);color:var(--wa);border-radius:10px;padding:10px 12px;font-size:15px;margin:12px 0 0}'
		. '.mf-resp{font-size:18px}'
		. 'table{width:100%;border-collapse:collapse;font-size:15px}th,td{text-align:left;vertical-align:top;padding:10px;border-bottom:1px solid var(--bd)}th{width:38%;color:var(--mu);font-weight:600}'
		. '.mf-tab{overflow-x:auto}.mf-tab th{width:auto}'
		. 'ol,ul{padding-left:22px}li{margin:6px 0}'
		. 'details{border:1px solid var(--bd);border-radius:10px;padding:12px 14px;margin:10px 0}summary{font-weight:600;cursor:pointer}details p{margin:10px 0 0}'
		. '.mf-autor{border-top:1px solid var(--bd);margin-top:36px;padding-top:8px;font-size:15px}.mf-autor p{margin:6px 0}'
		. '.mf-aviso{font-size:14px;color:var(--mu);background:var(--sf);border-radius:10px;padding:12px 14px;margin:24px 0}'
		. '.mf-cards{list-style:none;padding:0;display:grid;gap:12px}.mf-cards li{margin:0;border:1px solid var(--bd);border-radius:12px;padding:12px;display:flex;gap:14px;align-items:center}.mf-cards img{flex:none;border-radius:10px;width:84px;height:84px}'
		. '.mf-cards a{font-weight:700}.mf-cards p{margin:4px 0 0;font-size:15px;color:var(--mu)}'
		. '.mf-rod{border-top:1px solid var(--bd);margin-top:40px;padding:20px 0 32px;font-size:14px;color:var(--mu)}.mf-rod a{color:var(--mu);margin-right:14px}';
}

function mf_cupons_head( $args ) {
	$icone = get_site_icon_url( 32 );
	$h  = '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">';
	$h .= '<meta name="viewport" content="width=device-width,initial-scale=1">';
	$h .= '<title>' . esc_html( $args['titulo'] ) . '</title>';
	$h .= '<meta name="description" content="' . esc_attr( $args['descricao'] ) . '">';
	$h .= '<meta name="robots" content="' . ( $args['indexar'] ? 'index,follow,max-snippet:-1,max-image-preview:large' : 'noindex,nofollow' ) . '">';
	$h .= '<link rel="canonical" href="' . esc_url( $args['url'] ) . '">';
	if ( $icone ) {
		$h .= '<link rel="icon" href="' . esc_url( $icone ) . '">';
	}
	$h .= '<meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="Marketfacil">';
	$h .= '<meta property="og:type" content="' . esc_attr( $args['og_tipo'] ) . '">';
	$h .= '<meta property="og:title" content="' . esc_attr( $args['titulo'] ) . '">';
	$h .= '<meta property="og:description" content="' . esc_attr( $args['descricao'] ) . '">';
	$h .= '<meta property="og:url" content="' . esc_url( $args['url'] ) . '">';
	$h .= '<meta property="og:image" content="' . esc_url( $args['og_imagem'] ) . '">';
	$h .= '<meta name="twitter:card" content="summary_large_image">';
	if ( ! empty( $args['modificado'] ) ) {
		$h .= '<meta property="article:modified_time" content="' . esc_attr( $args['modificado'] ) . '">';
	}
	$h .= '<style>' . mf_cupons_css() . '</style>';
	$h .= mf_cupons_json_ld( $args['json_ld'] );
	$h .= apply_filters( 'mf_cupons_head_extra', '' );
	$h .= '</head><body>';
	$h .= '<header class="mf-top"><div class="mf-w"><a class="mf-marca" href="' . esc_url( home_url( '/' ) ) . '">Marketfacil</a>';
	$h .= '<nav class="mf-nav" aria-label="Principal"><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Cupons</a><a href="' . esc_url( home_url( '/links/' ) ) . '">Links</a></nav></div></header>';
	return $h;
}

function mf_cupons_rodape() {
	$f  = '<footer class="mf-rod"><div class="mf-w"><p>';
	$f .= '<a href="' . esc_url( home_url( '/' ) ) . '">Marketfacil</a>';
	$f .= '<a href="' . esc_url( home_url( '/calculadoras/calculadora-de-precos-mercado-livre/' ) ) . '">Calculadora Mercado Livre</a>';
	$f .= '<a href="' . esc_url( home_url( '/calculadoras/calculadora-de-precos-shopee/' ) ) . '">Calculadora Shopee</a>';
	$f .= '<a href="' . esc_url( home_url( '/quem-somos/' ) ) . '">Quem somos</a>';
	$f .= '<a href="' . esc_url( home_url( '/politica-de-privacidade/' ) ) . '">Privacidade</a>';
	$f .= '</p><p>© ' . esc_html( gmdate( 'Y' ) ) . ' Marketfacil</p></div></footer>';
	return $f;
}

function mf_cupons_script_copiar() {
	// Único JS da página: copia o código do cupom. Sem dependências.
	return '<script>document.addEventListener("click",function(e){var b=e.target.closest("[data-copiar]");if(!b)return;'
		. 'var c=b.getAttribute("data-copiar"),r=b.textContent,ok=function(){b.textContent="Copiado!";setTimeout(function(){b.textContent=r},2000)};'
		. 'if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(c).then(ok)}'
		. 'else{var t=document.createElement("textarea");t.value=c;document.body.appendChild(t);t.select();try{document.execCommand("copy");ok()}catch(x){}t.remove()}});</script>';
}

/* ------------------------------------------------------------------ */
/* Página de cupom                                                     */
/* ------------------------------------------------------------------ */

function mf_cupons_entidades_marketfacil() {
	$casa = home_url( '/' );
	return array(
		array(
			'@type'  => 'Organization',
			'@id'    => $casa . '#organization',
			'name'   => 'Marketfacil',
			'url'    => $casa,
			'logo'   => 'https://marketfacil.com.br/wp-content/uploads/2024/02/favicon-marketfacil-300x300.webp',
			'sameAs' => array( 'https://www.instagram.com/market.facil/', 'https://www.youtube.com/@market-facil' ),
		),
		array(
			'@type'    => 'Person',
			'@id'      => $casa . '#lucas',
			'name'     => 'Lucas Sertori',
			'jobTitle' => 'Fundador da Marketfacil',
			'worksFor' => array( '@id' => $casa . '#organization' ),
		),
	);
}

function mf_cupons_html_cupom( $post ) {
	$id        = $post->ID;
	$url       = get_permalink( $post );
	$casa      = home_url( '/' );
	$parceiro  = mf_cupons_campo( $id, 'mf_parceiro' );
	$parceiro  = $parceiro ? $parceiro : get_the_title( $post );
	$codigo    = mf_cupons_campo( $id, 'mf_codigo' );
	$a_conf    = 'a_confirmar' === mf_cupons_campo( $id, 'mf_codigo_status' );
	$conferido = mf_cupons_campo( $id, 'mf_conferido_em' );
	$link      = mf_cupons_campo( $id, 'mf_link' );
	$link      = mf_cupons_link_ok( $link ) ? $link : '';
	$rotulo    = mf_cupons_campo( $id, 'mf_link_rotulo' );
	$rotulo    = $rotulo ? $rotulo : 'Ir para ' . $parceiro;
	$site      = mf_cupons_campo( $id, 'mf_site' );
	$beneficio = mf_cupons_campo( $id, 'mf_beneficio' );
	$categoria = mf_cupons_campo( $id, 'mf_categoria' );
	$resposta  = mf_cupons_campo( $id, 'mf_resposta' );
	$resumo    = mf_cupons_campo( $id, 'mf_resumo' );
	$passos    = mf_cupons_campo( $id, 'mf_passos' );
	$para_quem = mf_cupons_campo( $id, 'mf_para_quem' );
	$nao_serve = mf_cupons_campo( $id, 'mf_nao_serve' );
	$faq       = mf_cupons_campo( $id, 'mf_faq' );
	$historico = mf_cupons_campo( $id, 'mf_historico' );
	$sameas    = mf_cupons_campo( $id, 'mf_sameas' );
	$titulo    = mf_cupons_titulo( $id );
	$h1        = mf_cupons_h1( $id );
	$descricao = mf_cupons_campo( $id, 'mf_meta_desc' );
	$descricao = $descricao ? $descricao : wp_trim_words( wp_strip_all_tags( $resposta ), 30, '…' );
	$logo      = mf_cupons_logo( $id );
	$publicado = get_post_time( 'c', true, $post );
	$modificado = get_post_modified_time( 'c', true, $post );
	$indexar   = 'publish' === $post->post_status;
	$rel       = 'sponsored nofollow noopener';

	// JSON-LD: um grafo só. Offer apenas quando há código ou benefício confirmado.
	$grafo   = mf_cupons_entidades_marketfacil();
	$org_par = array(
		'@type' => 'Organization',
		'@id'   => $url . '#parceiro',
		'name'  => $parceiro,
	);
	if ( $site ) {
		$org_par['url'] = $site;
	}
	if ( $logo ) {
		$org_par['logo'] = $logo[0];
	}
	if ( $sameas ) {
		$org_par['sameAs'] = array_values( array_filter( $sameas, 'is_string' ) );
	}
	$grafo[] = $org_par;

	$pagina = array(
		'@type'         => 'WebPage',
		'@id'           => $url . '#webpage',
		'url'           => $url,
		'name'          => $h1,
		'description'   => $descricao,
		'inLanguage'    => 'pt-BR',
		'datePublished' => $publicado,
		'dateModified'  => $modificado,
		'isPartOf'      => array(
			'@type' => 'WebSite',
			'@id'   => $casa . '#website',
			'url'   => $casa,
			'name'  => 'Marketfacil',
		),
		'author'        => array( '@id' => $casa . '#lucas' ),
		'publisher'     => array( '@id' => $casa . '#organization' ),
		'about'         => array( '@id' => $url . '#parceiro' ),
		'breadcrumb'    => array( '@id' => $url . '#breadcrumb' ),
	);
	if ( $conferido ) {
		$pagina['lastReviewed'] = $conferido;
	}
	if ( $logo ) {
		$pagina['primaryImageOfPage'] = array(
			'@type'  => 'ImageObject',
			'url'    => $logo[0],
			'width'  => $logo[1],
			'height' => $logo[2],
		);
	}

	if ( $codigo || $beneficio ) {
		$oferta = array(
			'@type'     => 'Offer',
			'@id'       => $url . '#oferta',
			'name'      => $codigo ? 'Cupom ' . $parceiro . ' ' . $codigo : $parceiro . ': ' . $beneficio,
			'category'  => $codigo ? 'cupom de desconto' : 'oferta',
			'url'       => $url,
			'offeredBy' => array( '@id' => $url . '#parceiro' ),
		);
		$desc_oferta = array();
		if ( $codigo ) {
			$desc_oferta[] = 'Código ' . $codigo . ' para usar na ' . $parceiro . '.';
		}
		if ( $beneficio ) {
			$desc_oferta[] = $beneficio . '.';
		}
		$desc_oferta[] = 'As condições são definidas pelo parceiro.';
		$oferta['description'] = implode( ' ', $desc_oferta );
		$grafo[]               = $oferta;
		$pagina['mainEntity']  = array( '@id' => $url . '#oferta' );
	}
	$grafo[] = $pagina;

	if ( $faq ) {
		$perguntas = array();
		foreach ( $faq as $item ) {
			if ( empty( $item['p'] ) || empty( $item['r'] ) ) {
				continue;
			}
			$perguntas[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $item['p'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $item['r'] ),
				),
			);
		}
		if ( $perguntas ) {
			$grafo[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => $perguntas,
			);
		}
	}

	$grafo[] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $url . '#breadcrumb',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $casa ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Cupons', 'item' => home_url( '/cupons/' ) ),
			array( '@type' => 'ListItem', 'position' => 3, 'name' => $parceiro ),
		),
	);

	$o = mf_cupons_head(
		array(
			'titulo'     => $titulo,
			'descricao'  => $descricao,
			'url'        => $url,
			'indexar'    => $indexar,
			'og_tipo'    => 'article',
			'og_imagem'  => ( $logo && $logo[1] >= 600 ) ? $logo[0] : mf_cupons_og_padrao(),
			'modificado' => $modificado,
			'json_ld'    => array(
				'@context' => 'https://schema.org',
				'@graph'   => $grafo,
			),
		)
	);

	$o .= '<main class="mf-w"><article>';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › <a href="' . esc_url( home_url( '/cupons/' ) ) . '">Cupons</a> › ' . esc_html( $parceiro ) . '</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';

	// Caixa do cupom.
	$o .= '<section class="mf-box" aria-label="' . esc_attr( $codigo ? 'Cupom ' . $parceiro : 'Indicação ' . $parceiro ) . '">';
	if ( $logo ) {
		$o .= '<img class="mf-capa" src="' . esc_url( $logo[0] ) . '" width="' . (int) $logo[1] . '" height="' . (int) $logo[2] . '" alt="' . esc_attr( ( $codigo ? 'Cupom de desconto ' : 'Indicação Marketfacil: ' ) . $parceiro ) . '" fetchpriority="high">';
	}
	$o .= '<div class="mf-box-top">';
	$o .= '<div><p class="mf-par">' . esc_html( $parceiro ) . '</p>';
	if ( $categoria ) {
		$o .= '<p class="mf-rot">' . esc_html( $categoria ) . '</p>';
	}
	$o .= '</div></div>';
	if ( $codigo ) {
		$o .= '<p class="mf-rot">Código do cupom</p><div class="mf-cod"><code id="mf-codigo">' . esc_html( $codigo ) . '</code>';
		$o .= '<button type="button" class="mf-btn mf-copiar" data-copiar="' . esc_attr( $codigo ) . '">Copiar</button></div>';
	} elseif ( $beneficio ) {
		$o .= '<p class="mf-rot">Sem código: a condição vale pelo link</p><p class="mf-par">' . esc_html( $beneficio ) . '</p>';
	} elseif ( 'servico' === mf_cupons_campo( $id, 'mf_tipo' ) ) {
		$o .= '<p class="mf-rot">Sem cupom: é uma indicação da Marketfacil</p>';
	} else {
		$o .= '<p class="mf-rot">Sem código no momento: entre pelo link de parceria</p>';
	}
	if ( $a_conf ) {
		$o .= '<p class="mf-alerta"><strong>Código a confirmar.</strong> Estamos conferindo com o parceiro qual código vale hoje.</p>';
	}
	if ( $conferido ) {
		$o .= '<p class="mf-conf">✓ Conferido em ' . esc_html( mf_cupons_data_br( $conferido ) ) . '</p>';
	}
	if ( $link ) {
		// esc_attr só troca & por &amp; (o navegador desfaz): a URL chega igual ao parceiro.
		$o .= '<a class="mf-btn mf-ir" href="' . esc_attr( $link ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo ) . '</a>';
		$o .= '<p class="mf-nota">Link de parceria. Veja o aviso no fim da página.</p>';
	}
	$o .= '</section>';

	if ( $resposta ) {
		$o .= '<p class="mf-resp">' . mf_cupons_texto( $resposta ) . '</p>';
	}

	if ( $resumo || $link ) {
		$o .= '<h2>Resumo</h2><table><tbody>';
		foreach ( $resumo as $linha ) {
			if ( ! is_array( $linha ) || count( $linha ) < 2 ) {
				continue;
			}
			$o .= '<tr><th scope="row">' . esc_html( $linha[0] ) . '</th><td>' . mf_cupons_texto( $linha[1] ) . '</td></tr>';
		}
		if ( $link ) {
			// Mesmo link do botão, com os mesmos parâmetros e o mesmo rel.
			$o .= '<tr><th scope="row">Link de parceria</th><td><a href="' . esc_attr( $link ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo ) . '</a></td></tr>';
		}
		$o .= '</tbody></table>';
	}

	if ( $passos ) {
		$o .= '<h2>' . esc_html( $codigo ? 'Como usar o cupom ' . $parceiro : 'Como usar a indicação' ) . '</h2><ol>';
		foreach ( $passos as $passo ) {
			$o .= '<li>' . mf_cupons_texto( $passo ) . '</li>';
		}
		$o .= '</ol>';
	}

	if ( $para_quem ) {
		$o .= '<h2>Para quem serve</h2><ul>';
		foreach ( $para_quem as $item ) {
			$o .= '<li>' . mf_cupons_texto( $item ) . '</li>';
		}
		$o .= '</ul>';
		if ( $nao_serve ) {
			$o .= '<p><strong>Talvez não valha a pena se:</strong></p><ul>';
			foreach ( $nao_serve as $item ) {
				$o .= '<li>' . mf_cupons_texto( $item ) . '</li>';
			}
			$o .= '</ul>';
		}
	}

	if ( $faq ) {
		$o .= '<h2>Perguntas frequentes</h2>';
		foreach ( $faq as $item ) {
			if ( empty( $item['p'] ) || empty( $item['r'] ) ) {
				continue;
			}
			$o .= '<details><summary>' . esc_html( $item['p'] ) . '</summary><p>' . mf_cupons_texto( $item['r'] ) . '</p></details>';
		}
	}

	// Autoria e histórico.
	$o .= '<section class="mf-autor" aria-label="Autoria"><h2>Quem escreve e histórico</h2>';
	$o .= '<p>Por <strong>Lucas Sertori</strong>, da <a href="' . esc_url( home_url( '/quem-somos/' ) ) . '">Marketfacil</a>. A Marketfacil ensina a vender no Mercado Livre e na Shopee e mantém esta lista de parceiros para os alunos e para quem acompanha o canal.</p>';
	$o .= '<p>Publicado em ' . esc_html( get_post_time( 'd/m/Y', false, $post ) ) . ' · Atualizado em ' . esc_html( get_post_modified_time( 'd/m/Y', false, $post ) ) . '</p>';
	if ( $historico ) {
		$o .= '<ul>';
		foreach ( $historico as $item ) {
			if ( empty( $item['texto'] ) ) {
				continue;
			}
			$o .= '<li>' . ( ! empty( $item['data'] ) ? '<strong>' . esc_html( mf_cupons_data_br( $item['data'] ) ) . ':</strong> ' : '' ) . mf_cupons_texto( $item['texto'] ) . '</li>';
		}
		$o .= '</ul>';
	}
	$o .= '</section>';

	// Outros cupons (links internos).
	$outros = get_posts(
		array(
			'post_type'      => 'cupom',
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'post__not_in'   => array( $id ),
			'orderby'        => 'rand',
			'no_found_rows'  => true,
		)
	);
	if ( $outros ) {
		$o .= '<h2>Outros cupons e parceiros</h2><ul>';
		foreach ( $outros as $p ) {
			$o .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( mf_cupons_h1( $p->ID ) ) . '</a></li>';
		}
		$o .= '<li><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Ver todos os cupons</a></li></ul>';
	}

	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</article></main>' . mf_cupons_rodape();
	if ( $codigo ) {
		$o .= mf_cupons_script_copiar();
	}
	$o .= '</body></html>';
	return $o;
}

function mf_cupons_aviso_afiliado() {
	return apply_filters(
		'mf_cupons_aviso_afiliado',
		'<strong>Aviso de parceria:</strong> alguns links desta página são de parceria. Se você contratar por eles ou usar o cupom, a Marketfacil pode receber uma comissão, sem custo extra para você. O desconto, o preço e as regras são definidos pelo parceiro e podem mudar sem aviso; confira no site dele antes de fechar.'
	);
}

/* ------------------------------------------------------------------ */
/* Hub /cupons/                                                        */
/* ------------------------------------------------------------------ */

function mf_cupons_html_hub() {
	$casa  = home_url( '/' );
	$url   = home_url( '/cupons/' );
	$posts = get_posts(
		array(
			'post_type'      => 'cupom',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);

	$ultimo = '';
	foreach ( $posts as $p ) {
		$c = mf_cupons_campo( $p->ID, 'mf_conferido_em' );
		if ( $c > $ultimo ) {
			$ultimo = $c;
		}
	}
	list( $mes, $ano ) = mf_cupons_mes_ano( $ultimo );
	$titulo    = 'Cupons de desconto para quem vende em marketplace (' . $mes . ' ' . $ano . ') | Marketfacil';
	$h1        = 'Cupons de desconto para quem vende no Mercado Livre e na Shopee';
	$descricao = 'Cupons e indicações da Marketfacil para quem vende em marketplace: JoomPulse, Letzee, Jodda.ia, Olist, contador, advogado, certificado digital e registro de imagens. Códigos conferidos e com data.';

	$itens = array();
	$pos   = 1;
	foreach ( $posts as $p ) {
		$itens[] = array(
			'@type'    => 'ListItem',
			'position' => $pos++,
			'url'      => get_permalink( $p ),
			'name'     => mf_cupons_h1( $p->ID ),
		);
	}
	$grafo   = mf_cupons_entidades_marketfacil();
	$grafo[] = array(
		'@type'       => 'CollectionPage',
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => $h1,
		'description' => $descricao,
		'inLanguage'  => 'pt-BR',
		'publisher'   => array( '@id' => $casa . '#organization' ),
		'breadcrumb'  => array( '@id' => $url . '#breadcrumb' ),
		'mainEntity'  => array(
			'@type'           => 'ItemList',
			'itemListElement' => $itens,
		),
	);
	$grafo[] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $url . '#breadcrumb',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $casa ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Cupons' ),
		),
	);

	$o  = mf_cupons_head(
		array(
			'titulo'    => $titulo,
			'descricao' => $descricao,
			'url'       => $url,
			'indexar'   => true,
			'og_tipo'   => 'website',
			'og_imagem' => mf_cupons_og_padrao(),
			'json_ld'   => array(
				'@context' => 'https://schema.org',
				'@graph'   => $grafo,
			),
		)
	);
	$o .= '<main class="mf-w">';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › Cupons</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';
	$o .= '<p class="mf-resp">Aqui ficam os cupons e as indicações da Marketfacil para quem vende em marketplace. Cada página mostra o código, o link do parceiro e a data em que conferimos.</p>';

	$com_codigo = array_filter(
		$posts,
		function ( $p ) {
			return '' !== mf_cupons_campo( $p->ID, 'mf_codigo' );
		}
	);
	if ( $com_codigo ) {
		$o .= '<h2>Todos os cupons ativos</h2><div class="mf-tab"><table><thead><tr><th>Parceiro</th><th>Código</th><th>Conferido em</th></tr></thead><tbody>';
		foreach ( $com_codigo as $p ) {
			$o .= '<tr><td><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( mf_cupons_campo( $p->ID, 'mf_parceiro' ) ) . '</a></td>';
			$o .= '<td><code>' . esc_html( mf_cupons_campo( $p->ID, 'mf_codigo' ) ) . '</code></td>';
			$o .= '<td>' . esc_html( mf_cupons_data_br( mf_cupons_campo( $p->ID, 'mf_conferido_em' ) ) ) . '</td></tr>';
		}
		$o .= '</tbody></table></div>';
	}

	$grupos = array(
		'sistema' => 'Sistemas e ferramentas',
		'servico' => 'Serviços para quem vende',
	);
	foreach ( $grupos as $tipo => $nome ) {
		$lista = array_filter(
			$posts,
			function ( $p ) use ( $tipo ) {
				return mf_cupons_campo( $p->ID, 'mf_tipo' ) === $tipo;
			}
		);
		if ( ! $lista ) {
			continue;
		}
		$o .= '<h2>' . esc_html( $nome ) . '</h2><ul class="mf-cards">';
		foreach ( $lista as $p ) {
			$cat  = mf_cupons_campo( $p->ID, 'mf_categoria' );
			$card = mf_cupons_card( $p->ID );
			$o   .= '<li>';
			if ( $card ) {
				$o .= '<img src="' . esc_url( $card[0] ) . '" width="84" height="84" alt="" loading="lazy" decoding="async">';
			}
			$o .= '<div><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( mf_cupons_h1( $p->ID ) ) . '</a>';
			$o .= '<p>' . esc_html( trim( $cat . ( $cat ? ' · ' : '' ) . 'Conferido em ' . mf_cupons_data_br( mf_cupons_campo( $p->ID, 'mf_conferido_em' ) ) ) ) . '</p></div></li>';
		}
		$o .= '</ul>';
	}

	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</main>' . mf_cupons_rodape() . '</body></html>';
	return $o;
}
