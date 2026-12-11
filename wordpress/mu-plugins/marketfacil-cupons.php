<?php
/**
 * Plugin Name: Marketfacil Cupons
 * Description: Tipo de conteúdo "cupom" em /cupons/{parceiro}/ e hub /cupons/, com modelo leve próprio (sem tema, sem page builder), JSON-LD e sitemap do Rank Math. LUC-588.
 * Version: 1.5.0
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
define( 'MF_CUPONS_VERSION', '1.5.0' );

/**
 * Campos do cupom. Tipo "json" = string com JSON, validada na gravação.
 *
 * mf_parceiro       Nome do parceiro como aparece no texto ("JoomPulse").
 * mf_codigo         Código do cupom. Vazio = parceiro sem cupom (serviço ou oferta por link).
 * mf_codigo_status  "confirmado" ou "a_confirmar". "a_confirmar" mostra um aviso na página.
 * mf_conferido_em   Data da última conferência (AAAA-MM-DD). Alimenta o selo, o dateModified e o mês do title.
 * mf_conferido_fonte  De onde veio a data: "checagem" (ou vazio) = conferida pela Marketfacil; "parceiro" =
 *                   (1.4.6) "nao_confirmado" = a conferência automática falhou 2 vezes seguidas ou a manual
 *                   está sem data: a página fica sem selo, sem lastReviewed e sem validFrom.
 *                   informada pelo parceiro, sem checagem. Só "checagem" mostra o selo "Cupom conferido em"
 *                   e vira dateModified/lastReviewed; "parceiro" mostra "Informado pelo parceiro em".
 *                   A rotina de segunda grava mf_conferido_em = AAAA-MM-DD e mf_conferido_fonte = checagem.
 * mf_vantagem       JSON do bloco "Por que assinar com o cupom da Marketfacil" (logo abaixo do código):
 *                   {"itens":["..."],"conta":{"plano":"Starter","preco":97.9,"pct":30,"meses":3,
 *                   "visto_em":"AAAA-MM-DD","fonte":"página de planos da Jodda.ia"},"titulo":"..."}. Sem "conta" = sem cálculo.
 *                   "titulo" é opcional (padrão "Por que assinar com o cupom da Marketfacil").
 * mf_link           Endereço de parceria (vai com rel="sponsored nofollow").
 * mf_link_rotulo    Texto do botão ("Ir para a JoomPulse").
 * mf_link2          Segundo destino de parceria, opcional (ex.: Olist Envios para quem já usa o Tiny). Byte a byte, mesmo rel.
 * mf_link2_rotulo   Texto do segundo botão ("Já uso o Tiny: ativar o Olist Envios").
 * mf_site           Site oficial do parceiro (Organization.url no JSON-LD).
 * mf_tipo           "sistema" ou "servico" (agrupa o hub).
 * mf_categoria      Rótulo curto da área ("Análise de mercado").
 * mf_h1             H1 próprio (para serviço sem cupom). Vazio = "Cupom de desconto {Parceiro}: {código}".
 * mf_titulo_seo     Title próprio. Desde o 1.4.6, {mes} e {ano} são apagados (cupom fixo, sem data). Vazio = padrão com o código.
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
 * mf_slugs_antigos  JSON: ["slug-antigo", ...]. /cupons/{slug-antigo}/ e /parceiros/{slug-antigo}/ respondem 301 para a URL atual.
 * mf_guia_url       Post do blog sobre o mesmo assunto ("Leia o guia completo").
 * mf_guia_titulo    Texto do link para o guia.
 * mf_cupom_id       (análise) ID do post de cupom do mesmo parceiro. Liga a análise ao cupom nos dois sentidos.
 * mf_depoimentos    (análise) JSON: {"uso":"...","evento":"...","para_quem":"..."}. Fala do Lucas, nunca inventada.
 * mf_parceiro_de    (análise) Contração antes do nome: "da" (padrão, "da JoomPulse"), "do" ("do Bling") ou "de".
 *                   Vazio = o lugar marcado no texto ([mf-depoimento chave]) sai só como comentário HTML.
 * mf_imagens        JSON: [{"id":123,"secao":"passos","alt":"...","legenda":"...","arquivo":"...","mensal":false}, ...].
 *                   secao: lead, resumo, passos, para_quem, faq (no texto) ou galeria (fim da página).
 */
function mf_cupons_campos() {
	return array(
		'mf_parceiro'      => 'texto',
		'mf_codigo'        => 'texto',
		'mf_codigo_status' => 'texto',
		'mf_conferido_em'  => 'texto',
		'mf_conferido_fonte' => 'texto',
		'mf_vantagem'      => 'json',
		'mf_link'          => 'url',
		'mf_link_rotulo'   => 'texto',
		'mf_link2'         => 'url',
		'mf_link2_rotulo'  => 'texto',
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
		'mf_slugs_antigos' => 'json',
		'mf_guia_url'      => 'url',
		'mf_guia_titulo'   => 'texto',
		'mf_imagens'       => 'json',
		'mf_cupom_id'      => 'inteiro',
		'mf_depoimentos'   => 'json',
		'mf_parceiro_de'   => 'texto',
	);
}

/* ------------------------------------------------------------------ */
/* Registro do tipo de conteúdo e dos campos                           */
/* ------------------------------------------------------------------ */

/** Os dois tipos: "cupom" (/cupons/, sistemas com código) e "parceiro" (/parceiros/, serviços sem cupom). */
function mf_cupons_tipos() {
	return array( 'cupom', 'parceiro' );
}

/** Os três tipos com modelo próprio: cupom, parceiro e "analise" (/analises/, páginas "é confiável / vale a pena"). */
function mf_cupons_tipos_todos() {
	return array( 'cupom', 'parceiro', 'analise' );
}

add_action( 'init', 'mf_cupons_registrar' );
function mf_cupons_registrar() {
	$comum = array(
		'public'              => true,
		'show_in_rest'        => true,
		'menu_position'       => 21,
		'supports'            => array( 'title', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
		'exclude_from_search' => false,
	);
	register_post_type(
		'cupom',
		$comum + array(
			'labels'      => array(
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
			'description' => 'Cupons de desconto de parceiros da Marketfacil.',
			'has_archive' => 'cupons',
			'rewrite'     => array(
				'slug'       => 'cupons',
				'with_front' => false,
			),
			'rest_base'   => 'cupons',
			'menu_icon'   => 'dashicons-tickets-alt',
		)
	);
	register_post_type(
		'parceiro',
		$comum + array(
			'labels'      => array(
				'name'               => 'Parceiros',
				'singular_name'      => 'Parceiro',
				'add_new'            => 'Adicionar parceiro',
				'add_new_item'       => 'Adicionar parceiro',
				'edit_item'          => 'Editar parceiro',
				'new_item'           => 'Novo parceiro',
				'view_item'          => 'Ver parceiro',
				'search_items'       => 'Buscar parceiros',
				'not_found'          => 'Nenhum parceiro encontrado',
				'not_found_in_trash' => 'Nenhum parceiro na lixeira',
				'all_items'          => 'Todos os parceiros',
				'menu_name'          => 'Parceiros',
			),
			'description' => 'Serviços e profissionais que a Marketfacil indica (sem cupom).',
			'has_archive' => 'parceiros',
			'rewrite'     => array(
				'slug'       => 'parceiros',
				'with_front' => false,
			),
			'rest_base'   => 'parceiros',
			'menu_icon'   => 'dashicons-groups',
		)
	);
	register_post_type(
		'analise',
		array(
			'labels'              => array(
				'name'               => 'Análises',
				'singular_name'      => 'Análise',
				'add_new'            => 'Adicionar análise',
				'add_new_item'       => 'Adicionar análise',
				'edit_item'          => 'Editar análise',
				'new_item'           => 'Nova análise',
				'view_item'          => 'Ver análise',
				'search_items'       => 'Buscar análises',
				'not_found'          => 'Nenhuma análise encontrada',
				'not_found_in_trash' => 'Nenhuma análise na lixeira',
				'all_items'          => 'Todas as análises',
				'menu_name'          => 'Análises',
			),
			'description'         => 'Análises de ferramentas dos parceiros: é confiável, vale a pena, Reclame Aqui e preço.',
			'public'              => true,
			'show_in_rest'        => true,
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields', 'page-attributes' ),
			'exclude_from_search' => false,
			'has_archive'         => 'analises',
			'rewrite'             => array(
				'slug'       => 'analises',
				'with_front' => false,
			),
			'rest_base'           => 'analises',
			'menu_icon'           => 'dashicons-search',
		)
	);

	foreach ( mf_cupons_tipos_todos() as $tipo_post ) {
		foreach ( mf_cupons_campos() as $chave => $tipo ) {
			register_post_meta(
				$tipo_post,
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
	}

	// 1.2.0: os serviços (mf_tipo = servico) saem do tipo "cupom" e vão para "parceiro". Roda uma vez.
	if ( '1' !== get_option( 'mf_cupons_servicos_migrados' ) ) {
		$servicos = get_posts(
			array(
				'post_type'      => 'cupom',
				'post_status'    => 'any',
				'posts_per_page' => 100,
				'no_found_rows'  => true,
				'meta_key'       => 'mf_tipo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 'servico', // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		foreach ( $servicos as $servico ) {
			set_post_type( $servico->ID, 'parceiro' );
		}
		update_option( 'mf_cupons_servicos_migrados', '1', true );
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
		return in_array( $tipo, mf_cupons_tipos_todos(), true ) ? false : $excluir;
	},
	10,
	2
);

// Hub /cupons/: todos os cupons publicados numa página só, na ordem do campo "Ordem".
add_action(
	'pre_get_posts',
	function ( $query ) {
		if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( mf_cupons_tipos_todos() ) ) {
			$query->set( 'posts_per_page', 100 );
			$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC' ) );
		}
	}
);

/* ------------------------------------------------------------------ */
/* Renderização própria: sai do tema antes de qualquer template        */
/* ------------------------------------------------------------------ */

add_action( 'template_redirect', 'mf_cupons_slug_antigo', 1 );
/** /cupons/{slug-antigo}/ -> 301 para a URL atual do cupom (campo mf_slugs_antigos). */
function mf_cupons_slug_antigo() {
	if ( ! is_404() ) {
		return;
	}
	$caminho = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	if ( ! preg_match( '#^(?:cupons|parceiros|cupom|analises)/([a-z0-9-]+)$#', $caminho, $m ) ) {
		return;
	}
	$achados = get_posts(
		array(
			'post_type'      => mf_cupons_tipos_todos(),
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'no_found_rows'  => true,
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => 'mf_slugs_antigos',
					'value'   => '"' . $m[1] . '"',
					'compare' => 'LIKE',
				),
			),
		)
	);
	if ( $achados && in_array( $m[1], mf_cupons_campo( $achados[0]->ID, 'mf_slugs_antigos' ), true ) ) {
		wp_safe_redirect( get_permalink( $achados[0] ), 301, 'Marketfacil Cupons' );
		exit;
	}
}

add_action( 'template_redirect', 'mf_cupons_renderizar', 99 );
function mf_cupons_renderizar() {
	$tipos = mf_cupons_tipos();
	$todos = mf_cupons_tipos_todos();
	// Feed de uma página ou dos hubs: 301 para a página (o modelo próprio não gera feed).
	if ( is_feed() && ( is_singular( $todos ) || is_post_type_archive( $todos ) ) ) {
		if ( is_singular( $todos ) ) {
			$alvo = get_permalink( get_queried_object_id() );
		} elseif ( is_post_type_archive( 'parceiro' ) ) {
			$alvo = get_post_type_archive_link( 'parceiro' );
		} elseif ( is_post_type_archive( 'analise' ) ) {
			$alvo = get_post_type_archive_link( 'analise' );
		} else {
			$alvo = get_post_type_archive_link( 'cupom' );
		}
		wp_safe_redirect( $alvo, 301, 'Marketfacil Cupons' );
		exit;
	}
	if ( is_singular( 'analise' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			mf_cupons_enviar_cabecalhos();
			echo mf_cupons_html_analise( $post ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* e wp_kses_post.
			exit;
		}
	}
	if ( is_post_type_archive( 'analise' ) ) {
		mf_cupons_enviar_cabecalhos();
		echo mf_cupons_html_hub_analises(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
	if ( is_singular( $tipos ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			mf_cupons_enviar_cabecalhos();
			echo mf_cupons_html_cupom( $post ); // phpcs:ignore WordPress.Security.EscapeOutput -- montado com esc_* abaixo.
			exit;
		}
	}
	if ( is_post_type_archive( 'parceiro' ) ) {
		mf_cupons_enviar_cabecalhos();
		echo mf_cupons_html_hub_parceiros(); // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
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
	$modelo = mf_cupons_campo( $post_id, 'mf_titulo_seo' );
	if ( '' === $modelo ) {
		$modelo = $codigo ? 'Cupom ' . $parceiro . ': ' . $codigo : 'Cupom de desconto ' . $parceiro;
	}
	// 1.4.6: cupom fixo de parceiro não leva mês nem ano no title. {mes} e {ano} antigos são apagados.
	$titulo = trim( preg_replace( '/\s+/u', ' ', str_replace( array( '{mes}', '{ano}' ), '', $modelo ) ) );
	$titulo = preg_replace( '/\s+([:,.)])/u', '$1', $titulo );
	return mf_cupons_com_sufixo( $titulo );
}

/** Acrescenta " | Marketfacil" só se o title continuar com menos de 60 caracteres. */
function mf_cupons_com_sufixo( $titulo ) {
	$com = $titulo . ' | Marketfacil';
	return ( function_exists( 'mb_strlen' ) ? mb_strlen( $com ) : strlen( $com ) ) < 60 ? $com : $titulo;
}

/** <time> com a data em AAAA-MM-DD e o texto em DD/MM/AAAA. */
function mf_cupons_time( $iso ) {
	$t = strtotime( (string) $iso );
	return $t ? '<time datetime="' . esc_attr( gmdate( 'Y-m-d', $t ) ) . '">' . esc_html( gmdate( 'd/m/Y', $t ) ) . '</time>' : '';
}

/** Data da última checagem real (AAAA-MM-DD) ou '' se não houver ou se a data veio do parceiro. */
function mf_cupons_conferido_real( $post_id ) {
	$data = (string) mf_cupons_campo( $post_id, 'mf_conferido_em' );
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $data ) ) {
		return '';
	}
	$fonte = (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' );
	return ( '' === $fonte || 'checagem' === $fonte ) ? $data : '';
}

/** Selo da caixa: "Cupom conferido em" só com checagem real; "Informado pelo parceiro em", sem escudo, quando a data veio do parceiro. */
function mf_cupons_selo( $post_id, $codigo ) {
	$real = mf_cupons_conferido_real( $post_id );
	if ( $real ) {
		return '<span class="mf-ok">' . mf_cupons_svg( 'escudo' ) . ( $codigo ? 'Cupom conferido em ' : 'Conferido em ' ) . mf_cupons_time( $real ) . '</span>';
	}
	$data = (string) mf_cupons_campo( $post_id, 'mf_conferido_em' );
	if ( 'parceiro' === mf_cupons_campo( $post_id, 'mf_conferido_fonte' ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $data ) ) {
		return '<span class="mf-inf">Informado pelo parceiro em ' . mf_cupons_time( $data ) . '</span>';
	}
	return '';
}

/** Valor em reais no formato brasileiro ("R$ 1.234,56"). */
function mf_cupons_reais( $valor ) {
	return 'R$ ' . number_format( (float) $valor, 2, ',', '.' );
}

/**
 * Conta do bloco "Por que assinar": só com preço, percentual e meses válidos.
 * Devolve array( preço, preço com cupom, economia por mês, economia total, meses ) ou array().
 */
function mf_cupons_conta( $conta ) {
	if ( ! is_array( $conta ) || ! isset( $conta['preco'], $conta['pct'], $conta['meses'] ) ) {
		return array();
	}
	// "97,90" viraria 97 com (float): sem número de verdade, sem conta.
	if ( ! is_numeric( $conta['preco'] ) || ! is_numeric( $conta['pct'] ) || ! is_numeric( $conta['meses'] ) ) {
		return array();
	}
	$preco = (float) $conta['preco'];
	$pct   = (float) $conta['pct'];
	$meses = (int) $conta['meses'];
	if ( $preco <= 0 || $pct <= 0 || $pct >= 100 || $meses < 1 ) {
		return array();
	}
	$mensal = round( $preco * $pct / 100, 2 );
	return array( $preco, round( $preco - $mensal, 2 ), $mensal, round( $mensal * $meses, 2 ), $meses );
}

/** Bloco "Por que assinar com o cupom da Marketfacil" (logo abaixo do código). */
function mf_cupons_html_vantagem( $post_id, $codigo ) {
	$v = mf_cupons_campo( $post_id, 'mf_vantagem' );
	if ( ! $codigo || ! $v ) {
		return '';
	}
	$itens = isset( $v['itens'] ) && is_array( $v['itens'] ) ? array_filter( $v['itens'], 'is_string' ) : array();
	$conta = isset( $v['conta'] ) && is_array( $v['conta'] ) ? $v['conta'] : array();
	$c     = mf_cupons_conta( $conta );
	if ( ! $itens && ! $c ) {
		return '';
	}
	$titulo = isset( $v['titulo'] ) && is_string( $v['titulo'] ) && '' !== $v['titulo'] ? $v['titulo'] : 'Por que assinar com o cupom da Marketfacil';
	$o  = '<section class="mf-vant" aria-labelledby="mf-vant-t"><h2 id="mf-vant-t">' . esc_html( $titulo ) . '</h2>';
	$o .= '<p class="mf-vant-fixo">' . mf_cupons_svg( 'escudo' ) . '<span>' . esc_html( mf_cupons_texto_permanente( $codigo ) ) . '</span></p>';
	if ( $c ) {
		list( $preco, $com, $mensal, $total, $meses ) = $c;
		$plano = isset( $conta['plano'] ) ? (string) $conta['plano'] : '';
		$o .= '<div class="mf-conta">';
		$o .= '<p><span>Sem cupom' . ( $plano ? ' (' . esc_html( $plano ) . ')' : '' ) . '</span><strong>' . esc_html( mf_cupons_reais( $preco ) ) . ' por mês</strong></p>';
		$o .= '<p><span>Com ' . esc_html( $codigo ) . ', ' . ( 1 === $meses ? 'no primeiro mês' : 'nos ' . $meses . ' primeiros meses' ) . '</span><strong>' . esc_html( mf_cupons_reais( $com ) ) . ' por mês</strong></p>';
		$o .= '<p class="mf-eco"><span>Você economiza</span><strong>' . esc_html( mf_cupons_reais( $total ) ) . ' no total</strong></p>';
		$o .= '</div>';
		$nota = esc_html( mf_cupons_reais( $mensal ) ) . ' a menos por mês durante ' . ( 1 === $meses ? '1 mês' : $meses . ' meses' ) . '.';
		if ( ! empty( $conta['visto_em'] ) ) {
			$nota .= ' Preço visto em ' . esc_html( mf_cupons_data_br( $conta['visto_em'] ) ) . ( empty( $conta['fonte'] ) ? '' : ' na ' . esc_html( $conta['fonte'] ) ) . '.';
		}
		$o .= '<p class="mf-nota">' . $nota . ' Confira o total na tela de pagamento.</p>';
	}
	if ( $itens ) {
		$o .= '<ul class="mf-vant-l">';
		foreach ( $itens as $item ) {
			$o .= '<li>' . mf_cupons_svg( 'check' ) . '<span>' . mf_cupons_texto( $item ) . '</span></li>';
		}
		$o .= '</ul>';
	}
	return $o . '</section>';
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

/**
 * Imagens explicativas da página (campo mf_imagens), já com URL e tamanho do anexo.
 * Anexo que não existe mais é ignorado.
 */
function mf_cupons_imagens_pagina( $post_id ) {
	$lista = array();
	foreach ( mf_cupons_campo( $post_id, 'mf_imagens' ) as $item ) {
		if ( ! is_array( $item ) || empty( $item['id'] ) ) {
			continue;
		}
		$img = mf_cupons_imagem( $item['id'] );
		if ( ! $img ) {
			continue;
		}
		$lista[] = array(
			'id'      => absint( $item['id'] ),
			'url'     => $img[0],
			'w'       => $img[1],
			'h'       => $img[2],
			'alt'     => isset( $item['alt'] ) ? (string) $item['alt'] : '',
			'legenda' => isset( $item['legenda'] ) ? (string) $item['legenda'] : '',
			'secao'   => isset( $item['secao'] ) ? (string) $item['secao'] : 'galeria',
		);
	}
	return $lista;
}

/**
 * CTA das imagens explicativas: o mesmo link de parceria do botão principal.
 * $cta = array( 'link' => ..., 'rel' => ..., 'texto' => ... ) ou array() sem link.
 */
function mf_cupons_cta_imagens( $link, $rel, $codigo, $parceiro, $rotulo ) {
	if ( ! $link ) {
		return array();
	}
	if ( $codigo ) {
		// "no" quando o rótulo trata o parceiro no masculino ("Ir para o Bling", "Criar conta no Olist Envios").
		$prep  = preg_match( '/\b(o|no|do|ao)\s+' . preg_quote( $parceiro, '/' ) . '/u', (string) $rotulo ) ? ' no ' : ' na ';
		$texto = 'Usar o cupom ' . $codigo . $prep . $parceiro;
	} elseif ( 0 === strpos( $rotulo, 'Ir para' ) ) {
		$texto = $rotulo . ' com a indicação da Marketfacil';
	} else {
		$texto = $rotulo;
	}
	return array(
		'link'  => $link,
		'rel'   => $rel,
		'texto' => $texto,
	);
}

/** Botão CTA no estilo do botão principal. esc_attr no href: a URL chega igual ao parceiro. */
function mf_cupons_html_cta( $cta ) {
	if ( ! $cta ) {
		return '';
	}
	return '<p class="mf-cta"><a class="mf-ir" href="' . esc_attr( $cta['link'] ) . '" rel="' . esc_attr( $cta['rel'] ) . '" target="_blank">' . esc_html( $cta['texto'] ) . mf_cupons_svg( 'seta' ) . '</a></p>';
}

/** <figure> com lazy, srcset (tamanhos gerados pelo WordPress), legenda visível e, com $cta, link de parceria na imagem. */
function mf_cupons_html_figura( $img, $sizes, $classe = 'mf-fx', $cta = array() ) {
	$srcset = function_exists( 'wp_get_attachment_image_srcset' ) ? wp_get_attachment_image_srcset( $img['id'], 'full' ) : '';
	$o = '<figure class="' . esc_attr( $classe ) . '">';
	if ( $cta ) {
		$o .= '<a href="' . esc_attr( $cta['link'] ) . '" rel="' . esc_attr( $cta['rel'] ) . '" target="_blank" title="' . esc_attr( $cta['texto'] ) . '">';
	}
	$o .= '<img src="' . esc_url( $img['url'] ) . '"';
	if ( $srcset ) {
		$o .= ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( $sizes ) . '"';
	}
	$o .= ' width="' . (int) $img['w'] . '" height="' . (int) $img['h'] . '" alt="' . esc_attr( $img['alt'] ) . '" loading="lazy" decoding="async">';
	if ( $cta ) {
		$o .= '</a>';
	}
	if ( '' !== $img['legenda'] ) {
		$o .= '<figcaption>' . esc_html( $img['legenda'] ) . '</figcaption>';
	}
	return $o . '</figure>';
}

/** Figuras de uma seção do texto; a cada 2 imagens no texto, um botão CTA. */
function mf_cupons_html_secao_imagens( $imagens, $secao, $cta = array(), &$contador = null ) {
	$o = '';
	foreach ( $imagens as $img ) {
		if ( $secao === $img['secao'] ) {
			$o .= mf_cupons_html_figura( $img, '(max-width: 620px) 92vw, 560px', 'mf-fx', $cta );
			if ( null !== $contador ) {
				++$contador;
				if ( 0 === $contador % 2 ) {
					$o .= mf_cupons_html_cta( $cta );
				}
			}
		}
	}
	return $o;
}

// Sitemap de imagens do Rank Math: capa e imagens explicativas (o conteúdo do post é vazio).
add_filter(
	'rank_math/sitemap/urlimages',
	function ( $imagens, $post_id ) {
		if ( ! in_array( get_post_type( $post_id ), mf_cupons_tipos_todos(), true ) ) {
			return $imagens;
		}
		$imagens = is_array( $imagens ) ? $imagens : array();
		$ja      = wp_list_pluck( $imagens, 'src' );
		foreach ( mf_cupons_imagens_pagina( $post_id ) as $img ) {
			if ( ! in_array( $img['url'], $ja, true ) ) {
				$imagens[] = array(
					'src'   => $img['url'],
					'title' => $img['legenda'],
					'alt'   => $img['alt'],
				);
			}
		}
		return $imagens;
	},
	10,
	2
);

/** Card quadrado do hub; sem ele, usa a capa. */
function mf_cupons_card( $post_id ) {
	$card = mf_cupons_imagem( mf_cupons_campo( $post_id, 'mf_card_id' ) );
	return $card ? $card : mf_cupons_logo( $post_id );
}

/**
 * Miniatura do card (exibido a 92x92): o tamanho "thumbnail" (150) com o
 * "medium" (300) no srcset, em vez do arquivo 600x600 inteiro. Só para o card
 * quadrado (mf_card_id); sem ele, ou sem os tamanhos gerados, devolve null e o
 * card usa a imagem inteira, como antes.
 * Retorna array( src, srcset ) ou null.
 */
function mf_cupons_card_miniatura( $post_id ) {
	$id = absint( mf_cupons_campo( $post_id, 'mf_card_id' ) );
	if ( ! $id ) {
		return null;
	}
	$p = wp_get_attachment_image_src( $id, 'thumbnail' );
	$m = wp_get_attachment_image_src( $id, 'medium' );
	if ( ! $p || ! $m || (int) $p[1] !== (int) $p[2] || (int) $m[1] !== (int) $m[2] || (int) $p[1] < 92 ) {
		return null;
	}
	$srcset = esc_url( $p[0] ) . ' ' . (int) $p[1] . 'w';
	if ( $m[0] !== $p[0] ) {
		$srcset .= ', ' . esc_url( $m[0] ) . ' ' . (int) $m[1] . 'w';
	}
	return array( $p[0], $srcset );
}

/**
 * srcset da capa (imagem destacada), para o celular baixar a versão de 768 px
 * em vez da de 1200. Vazio se o WordPress não tiver os tamanhos.
 */
function mf_cupons_capa_srcset( $post_id ) {
	$id = get_post_thumbnail_id( $post_id );
	if ( ! $id || ! function_exists( 'wp_get_attachment_image_srcset' ) ) {
		return '';
	}
	$srcset = wp_get_attachment_image_srcset( $id, 'full' );
	return is_string( $srcset ) ? $srcset : '';
}

/** Largura da capa na tela: 100% no celular, ~450 px na coluna do computador. */
function mf_cupons_capa_sizes() {
	return '(min-width: 900px) 450px, 100vw';
}

/**
 * Alt e legenda da capa, com o cupom por extenso. Sem código, o alt começa por
 * "Cupom {parceiro}" (é o que se busca no Google Imagens) e diz "sem código" e o
 * link de parceria (ferramenta) ou o serviço. Nunca inventa código.
 */
function mf_cupons_textos_imagem( $parceiro, $codigo, $categoria, $servico ) {
	if ( $codigo ) {
		return array(
			'alt'     => 'Cupom ' . $parceiro . ' ' . $codigo . ' - Marketfacil',
			'legenda' => 'Cupom ' . $parceiro . ': ' . $codigo,
		);
	}
	if ( $servico && $categoria ) {
		return array(
			'alt'     => 'Cupom ' . $parceiro . ': ' . $categoria . ' para Mercado Livre, indicação da Marketfacil sem código',
			'legenda' => $categoria . ': ' . $parceiro . ', indicação da Marketfacil',
		);
	}
	return array(
		'alt'     => 'Cupom ' . $parceiro . ': indicação da Marketfacil, sem código',
		'legenda' => $parceiro . ': indicação da Marketfacil',
	);
}

function mf_cupons_og_padrao() {
	return apply_filters( 'mf_cupons_og_imagem', 'https://marketfacil.com.br/wp-content/uploads/2026/10/og-marketfacil.jpg' );
}

/* ------------------------------------------------------------------ */
/* <head> e moldura comuns                                             */
/* ------------------------------------------------------------------ */

/* ------------------------------------------------------------------ */
/* Visual: o mesmo do tema Zento do site (cores, Urbanist, header e    */
/* rodapé), recortado em CSS próprio. Sem CSS do tema, sem GreenShift. */
/* ------------------------------------------------------------------ */

/** Fonte dos títulos do site (Urbanist, latin, variável 500 a 800). A mesma que o tema usa. */
function mf_cupons_fonte_url() {
	return apply_filters( 'mf_cupons_fonte_url', 'https://fonts.gstatic.com/s/urbanist/v18/L0x-DF02iFML4hGCyMqlbS0.woff2' );
}

function mf_cupons_logo_site() {
	return apply_filters( 'mf_cupons_logo_site', 'https://marketfacil.com.br/wp-content/uploads/2024/04/logo-marketfacil.webp' );
}

/** Ícones em SVG inline (sem requisição extra). */
function mf_cupons_svg( $nome ) {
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

function mf_cupons_css() {
	$estrela = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath d='M10 2.5c.6 4.6 2.6 6.9 8.5 8.5-5.9 1.6-7.9 3.9-8.5 8.5-.6-4.6-2.6-6.9-8.5-8.5C7.4 9.4 9.4 7.1 10 2.5Zm9-1c.3 1.9 1.1 2.8 3.5 3.5-2.4.7-3.2 1.6-3.5 3.5-.3-1.9-1.1-2.8-3.5-3.5 2.4-.7 3.2-1.6 3.5-3.5Z'/%3E%3C/svg%3E\")";
	$check   = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%230E8A50' stroke-width='3.4' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m5 12.5 4.5 4.5L19 7.5'/%3E%3C/svg%3E\")";
	$xis     = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23C21A80' stroke-width='3.2' stroke-linecap='round'%3E%3Cpath d='M7 7l10 10M17 7 7 17'/%3E%3C/svg%3E\")";
	$mais    = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%236A4EE9' stroke-width='3' stroke-linecap='round'%3E%3Cpath d='M12 5v14M5 12h14'/%3E%3C/svg%3E\")";
	$css = array(
		'@font-face{font-family:Urbanist;font-style:normal;font-weight:500 800;font-display:swap;src:url(' . mf_cupons_fonte_url() . ') format("woff2");unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}',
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
		'.mf-pn .mf-bts{display:flex;gap:10px;margin-top:14px}.mf-pn .mf-bts a{flex:1;text-align:center;border:0}',
		'.mf-roxo,.mf-pn .mf-bts a{background:#6f42c1;color:#fff!important;border-radius:6px;padding:10px 20px;text-decoration:none;transition:background .3s}.mf-roxo:hover,.mf-pn .mf-bts a:hover{background:#343a40}',
		'.mf-sf{display:flex;gap:8px;padding-top:6px}.mf-sf input{flex:1;min-width:0;font:16px var(--fb);padding:12px 18px;border:1px solid var(--bd);border-radius:100px;background:var(--bg);color:var(--tx)}',
		'.mf-sf button{border:0;border-radius:100px;padding:0 20px;background:var(--ac);color:#fff;font:700 16px var(--ft);cursor:pointer;transition:background .2s}.mf-sf button:hover{background:var(--acd)}',
		'.mf-nav{display:none}',
		'@media(min-width:1024px){.mf-hd{padding-top:30px}.mf-hd-in{min-height:100px;padding:12px 24px 12px 44px;gap:4px}.mf-logo{margin:0}.mf-logo img{width:160px;height:32px}'
			. '.mf-menu{display:none}.mf-busca{order:3}.mf-busca .mf-pn{left:auto;width:380px}.mf-busca .mf-ic svg{width:20px;height:20px}'
			. '.mf-nav{display:block;margin-left:auto;margin-right:8px}.mf-nav>ul{display:flex;align-items:center;gap:2px;list-style:none;margin:0;padding:0}.mf-nav li{position:relative;margin:0}'
			. '.mf-nav a,.mf-dd>span{display:block;padding:8px 10px;color:var(--tx);text-decoration:none;font:500 17px/1.2 var(--ft);cursor:pointer}.mf-nav a:hover,.mf-dd:hover>span{color:var(--ac)}'
			. '.mf-dd>span:after{content:"";display:inline-block;width:5px;height:5px;border:solid currentColor;border-width:0 1.6px 1.6px 0;transform:rotate(45deg);margin:0 0 4px 7px}'
			. '.mf-dd ul{display:none;position:absolute;top:100%;left:0;min-width:280px;list-style:none;margin:0;padding:8px;background:var(--bx);border:1px solid var(--bd);border-radius:16px;box-shadow:var(--shm)}.mf-dd:hover ul,.mf-dd:focus-within ul{display:block}.mf-dd ul a{padding:10px 12px;border-radius:10px}.mf-dd ul a:hover{background:var(--acl)}'
			. '.mf-nav .mf-roxo{margin-left:10px;padding:10px 20px;color:#fff}}',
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
		// Cards (hub e "outros cupons"), no desenho dos cards de parceiro da /links.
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
	return implode( '', $css );
}

/** Menu principal do site (o mesmo do tema). */
function mf_cupons_menu() {
	$u = function ( $caminho ) {
		return esc_url( home_url( $caminho ) );
	};
	return array(
		'calculadoras' => array(
			'Calculadora de Preços Amazon'        => $u( '/calculadoras/calculadora-de-precos-amazon/' ),
			'Calculadora de Preços Mercado Livre' => $u( '/calculadoras/calculadora-de-precos-mercado-livre/' ),
			'Calculadora de Preços Shopee'        => $u( '/calculadoras/calculadora-de-precos-shopee/' ),
		),
		'marketplaces' => array(
			'Amazon'        => $u( '/martketplaces/amazon/' ),
			'Mercado Livre' => $u( '/martketplaces/mercado-livre/' ),
			'Shopee'        => $u( '/martketplaces/shopee/' ),
		),
		'soltos'       => array(
			'Lista de Fornecedores' => $u( '/vendas/lista-de-fornecedores-gratuita/' ),
			'Destaques'             => $u( '/conteudo' ),
			'Cupons'                => $u( '/cupons/' ),
		),
		'botoes'       => array(
			'Membros' => 'https://hotmart.com/pt-br/club/marketfacil',
			'App'     => 'https://app.marketfacil.com.br',
		),
	);
}

function mf_cupons_cabecalho() {
	$m     = mf_cupons_menu();
	$lista = function ( $itens ) {
		$h = '';
		foreach ( $itens as $rotulo => $href ) {
			$h .= '<li><a href="' . esc_url( $href ) . '">' . esc_html( $rotulo ) . '</a></li>';
		}
		return $h;
	};
	$busca = '<form class="mf-sf" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '"><label class="mf-sr" for="mf-s">Buscar no site</label><input id="mf-s" type="search" name="s" placeholder="Buscar no site"><button type="submit">Buscar</button></form>';

	$h  = '<header class="mf-hd"><div class="mf-hd-in">';
	$h .= '<details class="mf-busca"><summary class="mf-ic" aria-label="Buscar">' . mf_cupons_svg( 'busca' ) . '</summary><div class="mf-pn">' . $busca . '</div></details>';
	$h .= '<a class="mf-logo" href="' . esc_url( home_url( '/' ) ) . '"><img src="' . esc_url( mf_cupons_logo_site() ) . '" width="160" height="32" alt="Marketfacil"></a>';
	// Desktop.
	$h .= '<nav class="mf-nav" aria-label="Menu principal"><ul>';
	$h .= '<li class="mf-dd"><span tabindex="0">Calculadoras</span><ul>' . $lista( $m['calculadoras'] ) . '</ul></li>';
	$h .= '<li class="mf-dd"><span tabindex="0">Marketplaces</span><ul>' . $lista( $m['marketplaces'] ) . '</ul></li>';
	$h .= $lista( $m['soltos'] );
	foreach ( $m['botoes'] as $rotulo => $href ) {
		$h .= '<li><a class="mf-roxo" href="' . esc_url( $href ) . '">' . esc_html( $rotulo ) . '</a></li>';
	}
	$h .= '</ul></nav>';
	// Celular: menu sem JS.
	$h .= '<details class="mf-menu"><summary class="mf-ic" aria-label="Menu">' . mf_cupons_svg( 'menu' ) . '</summary><nav class="mf-pn" aria-label="Menu principal">';
	$h .= '<span class="mf-pg">Calculadoras</span><ul>' . $lista( $m['calculadoras'] ) . '</ul>';
	$h .= '<span class="mf-pg">Marketplaces</span><ul>' . $lista( $m['marketplaces'] ) . '</ul>';
	$h .= '<span class="mf-pg">Mais</span><ul>' . $lista( $m['soltos'] ) . $lista( array( 'Parceiros que indicamos' => home_url( '/parceiros/' ), 'Análises de ferramentas' => home_url( '/analises/' ) ) ) . '</ul>';
	$h .= '<div class="mf-bts">';
	foreach ( $m['botoes'] as $rotulo => $href ) {
		$h .= '<a href="' . esc_url( $href ) . '">' . esc_html( $rotulo ) . '</a>';
	}
	$h .= '</div></nav></details>';
	$h .= '</div></header>';
	return $h;
}

function mf_cupons_head( $args ) {
	$icone = get_site_icon_url( 32 );
	$h  = '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8">';
	$h .= '<meta name="viewport" content="width=device-width,initial-scale=1">';
	$h .= '<title>' . esc_html( $args['titulo'] ) . '</title>';
	// Só a fonte dos títulos é pré-carregada; o texto usa a fonte do sistema.
	$h .= '<link rel="preload" href="' . esc_url( mf_cupons_fonte_url() ) . '" as="font" type="font/woff2" crossorigin>';
	if ( ! empty( $args['preload_img'] ) ) {
		$h .= '<link rel="preload" as="image" href="' . esc_url( $args['preload_img'] ) . '"';
		if ( ! empty( $args['preload_srcset'] ) ) {
			$h .= ' imagesrcset="' . esc_attr( $args['preload_srcset'] ) . '" imagesizes="' . esc_attr( mf_cupons_capa_sizes() ) . '"';
		}
		$h .= ' fetchpriority="high">';
	}
	$h .= '<meta name="description" content="' . esc_attr( $args['descricao'] ) . '">';
	$h .= '<meta name="robots" content="' . ( $args['indexar'] ? 'index,follow,max-snippet:-1,max-image-preview:large' : 'noindex,nofollow' ) . '">';
	$h .= '<link rel="canonical" href="' . esc_url( $args['url'] ) . '">';
	if ( $icone ) {
		$h .= '<link rel="icon" href="' . esc_url( $icone ) . '">';
	}
	$h .= '<meta name="theme-color" content="#FAF8FF">';
	$h .= '<meta property="og:locale" content="pt_BR"><meta property="og:site_name" content="Marketfacil">';
	$h .= '<meta property="og:type" content="' . esc_attr( $args['og_tipo'] ) . '">';
	$h .= '<meta property="og:title" content="' . esc_attr( $args['titulo'] ) . '">';
	$h .= '<meta property="og:description" content="' . esc_attr( $args['descricao'] ) . '">';
	$h .= '<meta property="og:url" content="' . esc_url( $args['url'] ) . '">';
	$h .= '<meta property="og:image" content="' . esc_url( $args['og_imagem'] ) . '">';
	if ( ! empty( $args['og_alt'] ) ) {
		$h .= '<meta property="og:image:alt" content="' . esc_attr( $args['og_alt'] ) . '">';
	}
	if ( ! empty( $args['og_largura'] ) ) {
		$h .= '<meta property="og:image:width" content="' . (int) $args['og_largura'] . '"><meta property="og:image:height" content="' . (int) $args['og_altura'] . '"><meta property="og:image:type" content="image/webp">';
	}
	$h .= '<meta name="twitter:card" content="summary_large_image">';
	$h .= '<meta name="twitter:image" content="' . esc_url( $args['og_imagem'] ) . '">';
	if ( ! empty( $args['modificado'] ) ) {
		$h .= '<meta property="article:modified_time" content="' . esc_attr( $args['modificado'] ) . '">';
	}
	$h .= '<style>' . mf_cupons_css() . '</style>';
	$h .= mf_cupons_json_ld( $args['json_ld'] );
	$h .= apply_filters( 'mf_cupons_head_extra', '' );
	$h .= '</head><body>';
	$h .= mf_cupons_cabecalho();
	return $h;
}

function mf_cupons_rodape() {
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
		'Cupons de desconto'      => home_url( '/cupons/' ),
		'Parceiros que indicamos' => home_url( '/parceiros/' ),
		'Análises de ferramentas' => home_url( '/analises/' ),
	);
	$f  = '<footer class="mf-ft"><div class="mf-ft-in">';
	$f .= '<div><p class="mf-ft-t">' . mf_cupons_svg( 'brilho' ) . 'Acesso rápido</p><ul class="mf-ft-l">';
	foreach ( $links as $rotulo => $href ) {
		$f .= '<li><a href="' . esc_url( $href ) . '">' . esc_html( $rotulo ) . '</a></li>';
	}
	$f .= '</ul></div>';
	$f .= '<div><p>Nos Siga nas Redes Sociais</p><ul class="mf-soc">';
	foreach ( $redes as $icone => $rede ) {
		$f .= '<li><a href="' . esc_url( $rede[1] ) . '" aria-label="' . esc_attr( $rede[0] ) . '">' . mf_cupons_svg( $icone ) . '</a></li>';
	}
	$f .= '</ul></div>';
	$f .= '</div><p class="mf-copy">© 2024 Marketfacil</p></footer>';
	return $f;
}

function mf_cupons_script_copiar() {
	// Único JS da página: copia o código do cupom. Sem dependências.
	return '<script>document.addEventListener("click",function(e){var b=e.target.closest("[data-copiar]");if(!b)return;'
		. 'var c=b.getAttribute("data-copiar"),s=b.querySelector("span")||b,r=s.textContent,ok=function(){s.textContent="Copiado!";setTimeout(function(){s.textContent=r},2000)};'
		. 'if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(c).then(ok)}'
		. 'else{var t=document.createElement("textarea");t.value=c;document.body.appendChild(t);t.select();try{document.execCommand("copy");ok()}catch(x){}t.remove()}});</script>';
}

/** Card de parceiro (hub e "outros cupons"). Link interno para a página do cupom. */
function mf_cupons_html_card_parceiro( $p, $carregar = 'lazy' ) {
	$codigo   = mf_cupons_campo( $p->ID, 'mf_codigo' );
	$parceiro = mf_cupons_campo( $p->ID, 'mf_parceiro' );
	$parceiro = $parceiro ? $parceiro : get_the_title( $p );
	$cat      = mf_cupons_campo( $p->ID, 'mf_categoria' );
	$card     = mf_cupons_card( $p->ID );
	$o        = '<li><a class="mf-hc" href="' . esc_url( get_permalink( $p ) ) . '">';
	$mini     = mf_cupons_card_miniatura( $p->ID );
	if ( $mini ) {
		$o .= '<img src="' . esc_url( $mini[0] ) . '" srcset="' . esc_attr( $mini[1] ) . '" sizes="92px" width="92" height="92" alt="" loading="' . esc_attr( $carregar ) . '" decoding="async">';
	} elseif ( $card ) {
		$o .= '<img src="' . esc_url( $card[0] ) . '" width="92" height="92" alt="" loading="' . esc_attr( $carregar ) . '" decoding="async">';
	}
	$o .= '<span class="mf-hc-in"><span class="mf-hc-t">' . esc_html( $parceiro ) . '</span>';
	if ( $cat ) {
		$o .= '<span class="mf-hc-c">' . esc_html( $cat ) . '</span>';
	}
	$o .= '<span class="mf-hc-f">';
	$o .= $codigo
		? '<span class="mf-chip">' . esc_html( $codigo ) . '</span>'
		: '<span class="mf-chip mf-sem">' . esc_html( 'servico' === mf_cupons_campo( $p->ID, 'mf_tipo' ) ? 'Indicação' : 'Oferta da indicação' ) . '</span>';
	$o .= '<span class="mf-hc-b">' . ( $codigo ? 'Ver cupom' : 'Ver detalhes' ) . mf_cupons_svg( 'seta' ) . '</span>';
	$o .= '</span></span></a></li>';
	return $o;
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
			'logo'   => array(
				'@type'  => 'ImageObject',
				'url'    => 'https://marketfacil.com.br/wp-content/uploads/2024/02/favicon-marketfacil-300x300.webp',
				'width'  => 300,
				'height' => 300,
			),
			'sameAs' => apply_filters(
				'mf_cupons_sameas_marketfacil',
				array(
					'https://www.youtube.com/@market-facil',
					'https://www.instagram.com/market.facil/',
					'https://www.tiktok.com/@marketfacil',
					'https://www.facebook.com/market.facill',
					'https://www.linkedin.com/company/83479626/',
				)
			),
		),
		array(
			'@type'    => 'Person',
			'@id'      => $casa . '#lucas',
			'name'     => 'Lucas Sertori',
			'jobTitle' => 'Fundador da Marketfacil',
			'url'      => home_url( '/quem-somos/' ),
			'sameAs'   => apply_filters( 'mf_cupons_sameas_lucas', array( 'https://www.youtube.com/@market-facil', 'https://www.instagram.com/market.facil/' ) ),
			'worksFor' => array( '@id' => $casa . '#organization' ),
		),
		array(
			'@type'      => 'WebSite',
			'@id'        => $casa . '#website',
			'url'        => $casa,
			'name'       => 'Marketfacil',
			'inLanguage' => 'pt-BR',
			'publisher'  => array( '@id' => $casa . '#organization' ),
		),
	);
}

/** É serviço (tipo "parceiro", em /parceiros/)? */
function mf_cupons_eh_servico( $post ) {
	return 'parceiro' === get_post_type( $post );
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
	$conf_real = mf_cupons_conferido_real( $id );
	$link      = mf_cupons_campo( $id, 'mf_link' );
	$link      = mf_cupons_link_ok( $link ) ? $link : '';
	$rotulo    = mf_cupons_campo( $id, 'mf_link_rotulo' );
	$rotulo    = $rotulo ? $rotulo : 'Ir para ' . $parceiro;
	$link2     = mf_cupons_campo( $id, 'mf_link2' );
	$link2     = mf_cupons_link_ok( $link2 ) ? $link2 : '';
	$rotulo2   = mf_cupons_campo( $id, 'mf_link2_rotulo' );
	$rotulo2   = $rotulo2 ? $rotulo2 : 'Outra opção da ' . $parceiro;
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
	$capa_srcset = $logo ? mf_cupons_capa_srcset( $id ) : '';
	$imagens   = mf_cupons_imagens_pagina( $id );
	$publicado = get_post_time( 'c', true, $post );
	// dateModified segue a data da última checagem real (selo "Cupom conferido em"); sem ela, a do post.
	$modificado = $conf_real ? $conf_real : get_post_modified_time( 'c', true, $post );
	$indexar   = 'publish' === $post->post_status;
	$rel       = 'sponsored nofollow noopener';

	$servico  = mf_cupons_eh_servico( $post );
	$txt_img  = mf_cupons_textos_imagem( $parceiro, $codigo, $categoria, $servico );
	$cta_img  = mf_cupons_cta_imagens( $link, $rel, $codigo, $parceiro, $rotulo );
	$n_img    = 0;
	$hub_nome = $servico ? 'Parceiros' : 'Cupons';
	$hub_url  = home_url( $servico ? '/parceiros/' : '/cupons/' );
	$trilha   = ( $servico && $categoria ) ? $categoria : $parceiro;
	$guia_url = mf_cupons_campo( $id, 'mf_guia_url' );
	$guia_url = mf_cupons_link_ok( $guia_url ) ? $guia_url : '';
	$guia_tit = mf_cupons_campo( $id, 'mf_guia_titulo' );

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
	// sameAs: o site oficial mais os perfis do campo mf_sameas. Sem "logo": a capa não é o logo do parceiro.
	$org_same = array_values( array_unique( array_filter( array_merge( $site ? array( $site ) : array(), (array) $sameas ), 'is_string' ) ) );
	if ( $org_same ) {
		$org_par['sameAs'] = $org_same;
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
		'isPartOf'      => array( '@id' => $casa . '#website' ),
		'author'        => array( '@id' => $casa . '#lucas' ),
		'publisher'     => array( '@id' => $casa . '#organization' ),
		'about'         => array( '@id' => $url . '#parceiro' ),
		'breadcrumb'    => array( '@id' => $url . '#breadcrumb' ),
	);
	if ( $conf_real ) {
		$pagina['lastReviewed'] = $conf_real;
	}
	if ( $logo ) {
		// Arte própria da Marketfacil: metadados de licença (Google Imagens mostra o selo "Licenciável").
		$imagem = array(
			'@type'              => 'ImageObject',
			'@id'                => $url . '#capa',
			'url'                => $logo[0],
			'contentUrl'         => $logo[0],
			'width'              => $logo[1],
			'height'             => $logo[2],
			'encodingFormat'     => 'image/webp',
			'caption'            => $txt_img['legenda'],
			'name'               => $txt_img['alt'],
			'inLanguage'         => 'pt-BR',
			'creditText'         => 'Marketfacil',
			'copyrightNotice'    => '© Marketfacil',
			'creator'            => array( '@id' => $casa . '#organization' ),
			'license'            => $casa . 'termos-de-uso/',
			'acquireLicensePage' => $casa . 'contato/',
		);
		$grafo[]                      = $imagem;
		$pagina['primaryImageOfPage'] = array( '@id' => $url . '#capa' );
		$pagina['image']              = array( '@id' => $url . '#capa' );
	}
	foreach ( $imagens as $n => $img ) {
		$grafo[] = array(
			'@type'              => 'ImageObject',
			'@id'                => $url . '#imagem-' . ( $n + 1 ),
			'url'                => $img['url'],
			'contentUrl'         => $img['url'],
			'width'              => $img['w'],
			'height'             => $img['h'],
			'encodingFormat'     => 'image/webp',
			'caption'            => $img['legenda'],
			'name'               => $img['alt'],
			'inLanguage'         => 'pt-BR',
			'creditText'         => 'Marketfacil',
			'copyrightNotice'    => '© Marketfacil',
			'creator'            => array( '@id' => $casa . '#organization' ),
			'license'            => $casa . 'termos-de-uso/',
			'acquireLicensePage' => $casa . 'contato/',
		);
		$atual           = isset( $pagina['image'] ) ? $pagina['image'] : array();
		$atual           = isset( $atual['@id'] ) ? array( $atual ) : $atual;
		$atual[]         = array( '@id' => $url . '#imagem-' . ( $n + 1 ) );
		$pagina['image'] = $atual;
	}

	if ( $codigo || $beneficio ) {
		$oferta = array(
			'@type'     => 'Offer',
			'@id'       => $url . '#oferta',
			'name'      => $codigo ? 'Cupom ' . $parceiro . ' ' . $codigo : $parceiro . ': ' . $beneficio,
			'category'  => $codigo ? 'cupom de desconto' : 'oferta',
			'url'       => $url,
			'offeredBy' => array( '@id' => $url . '#parceiro' ),
			'eligibleRegion' => array(
				'@type' => 'Country',
				'name'  => 'BR',
			),
		);
		if ( $conf_real ) {
			$oferta['validFrom'] = $conf_real;
		}
		if ( $logo ) {
			$oferta['image'] = $logo[0];
		}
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
			array( '@type' => 'ListItem', 'position' => 2, 'name' => $hub_nome, 'item' => $hub_url ),
			array( '@type' => 'ListItem', 'position' => 3, 'name' => $trilha ),
		),
	);

	$o = mf_cupons_head(
		array(
			'titulo'     => $titulo,
			'descricao'  => $descricao,
			'url'        => $url,
			'indexar'    => $indexar,
			'og_tipo'    => 'article',
			'preload_img' => $logo ? $logo[0] : '',
			'preload_srcset' => $capa_srcset,
			'og_imagem'  => ( $logo && $logo[1] >= 600 ) ? $logo[0] : mf_cupons_og_padrao(),
			'og_alt'     => ( $logo && $logo[1] >= 600 ) ? $txt_img['alt'] : '',
			'og_largura' => ( $logo && $logo[1] >= 600 ) ? $logo[1] : 0,
			'og_altura'  => ( $logo && $logo[1] >= 600 ) ? $logo[2] : 0,
			'modificado' => $modificado,
			'json_ld'    => array(
				'@context' => 'https://schema.org',
				'@graph'   => $grafo,
			),
		)
	);

	$o .= '<main class="mf-w"><article>';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › <a href="' . esc_url( $hub_url ) . '">' . esc_html( $hub_nome ) . '</a> › ' . esc_html( $trilha ) . '</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';

	// Caixa do cupom.
	$o .= '<section class="mf-box" aria-label="' . esc_attr( $codigo ? 'Cupom ' . $parceiro : 'Indicação ' . $parceiro ) . '">';
	if ( $logo ) {
		$o .= '<figure class="mf-fig"><img class="mf-capa" src="' . esc_url( $logo[0] ) . '"' . ( $capa_srcset ? ' srcset="' . esc_attr( $capa_srcset ) . '" sizes="' . esc_attr( mf_cupons_capa_sizes() ) . '"' : '' ) . ' width="' . (int) $logo[1] . '" height="' . (int) $logo[2] . '" alt="' . esc_attr( $txt_img['alt'] ) . '" fetchpriority="high" decoding="async">';
		$o .= '<figcaption>' . esc_html( $txt_img['legenda'] ) . '</figcaption></figure>';
	}
	$o .= '<div class="mf-box-in"><div class="mf-box-hd"><div><p class="mf-par">' . esc_html( $parceiro ) . '</p>';
	if ( $categoria ) {
		$o .= '<p class="mf-cat">' . esc_html( $categoria ) . '</p>';
	}
	$o .= '</div>';
	$o .= mf_cupons_selo( $id, $codigo );
	$o .= '</div>';
	if ( $codigo ) {
		$o .= '<p class="mf-rot">Código do cupom</p><div class="mf-cod"><code id="mf-codigo">' . esc_html( $codigo ) . '</code>';
		$o .= '<button type="button" class="mf-copiar" data-copiar="' . esc_attr( $codigo ) . '">' . mf_cupons_svg( 'copiar' ) . '<span>Copiar</span></button></div>';
	} elseif ( $beneficio ) {
		$o .= '<p class="mf-rot">Sem código: a condição vale pelo botão abaixo</p><p class="mf-ben">' . esc_html( $beneficio ) . '</p>';
	} elseif ( 'servico' === mf_cupons_campo( $id, 'mf_tipo' ) ) {
		$o .= '<p class="mf-rot">Sem cupom: é uma indicação da Marketfacil</p>';
	} else {
		$o .= '<p class="mf-rot">Sem código no momento: acesse pelo botão abaixo</p>';
	}
	if ( $a_conf ) {
		$o .= '<p class="mf-alerta"><strong>Código a confirmar.</strong> Estamos conferindo com o parceiro qual código vale hoje.</p>';
	}
	if ( $link ) {
		// esc_attr só troca & por &amp; (o navegador desfaz): a URL chega igual ao parceiro.
		$o .= '<a class="mf-ir" href="' . esc_attr( $link ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo ) . mf_cupons_svg( 'seta' ) . '</a>';
		if ( $link2 ) {
			$o .= '<a class="mf-ir mf-ir2" href="' . esc_attr( $link2 ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo2 ) . mf_cupons_svg( 'seta' ) . '</a>';
		}
		$o .= '<p class="mf-nota">Indicação com parceria. Veja o aviso no fim da página.</p>';
	}
	$o .= '</div></section>';
	$o .= mf_cupons_html_vantagem( $id, $codigo );

	if ( $resposta ) {
		$o .= '<p class="mf-lead">' . mf_cupons_texto( $resposta ) . '</p>';
	}
	if ( $guia_url ) {
		$o .= '<p class="mf-guia">' . mf_cupons_svg( 'livro' ) . '<span>Leia o guia completo: <a href="' . esc_url( $guia_url ) . '">' . esc_html( $guia_tit ? $guia_tit : $guia_url ) . '</a></span></p>';
	}
	foreach ( mf_cupons_analises_do_cupom( $id ) as $analise ) {
		$o .= '<p class="mf-guia">' . mf_cupons_svg( 'escudo' ) . '<span>' . ( 'parceiro' === get_post_type( $id ) ? 'Antes de contratar' : 'Antes de assinar' ) . ': <a href="' . esc_url( get_permalink( $analise ) ) . '">' . esc_html( mf_cupons_h1( $analise->ID ) ) . '</a></span></p>';
	}
	$o .= mf_cupons_html_secao_imagens( $imagens, 'lead', $cta_img, $n_img );

	if ( $resumo || $link ) {
		$o .= '<h2>Resumo</h2><div class="mf-card"><table><tbody>';
		foreach ( $resumo as $linha ) {
			if ( ! is_array( $linha ) || count( $linha ) < 2 ) {
				continue;
			}
			$o .= '<tr><th scope="row">' . esc_html( $linha[0] ) . '</th><td>' . mf_cupons_texto( $linha[1] ) . '</td></tr>';
		}
		if ( $link ) {
			// Mesmo link do botão, com os mesmos parâmetros e o mesmo rel.
			$o .= '<tr><th scope="row">Acesse pela Marketfacil</th><td><a href="' . esc_attr( $link ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo ) . '</a>' . ( $link2 ? '<br><a href="' . esc_attr( $link2 ) . '" rel="' . esc_attr( $rel ) . '" target="_blank">' . esc_html( $rotulo2 ) . '</a>' : '' ) . '</td></tr>';
		}
		$o .= '</tbody></table></div>';
		$o .= mf_cupons_html_secao_imagens( $imagens, 'resumo', $cta_img, $n_img );
	}

	if ( $passos ) {
		$o .= '<h2>' . esc_html( $codigo ? 'Como usar o cupom ' . $parceiro : 'Como usar a indicação' ) . '</h2><ol class="mf-passos">';
		foreach ( $passos as $passo ) {
			$o .= '<li>' . mf_cupons_texto( $passo ) . '</li>';
		}
		$o .= '</ol>';
		$o .= mf_cupons_html_secao_imagens( $imagens, 'passos', $cta_img, $n_img );
	}

	if ( $para_quem ) {
		$o .= '<h2>Para quem serve</h2><ul class="mf-li">';
		foreach ( $para_quem as $item ) {
			$o .= '<li>' . mf_cupons_texto( $item ) . '</li>';
		}
		$o .= '</ul>';
		if ( $nao_serve ) {
			$o .= '<h3>Talvez não valha a pena se:</h3><ul class="mf-li mf-nao">';
			foreach ( $nao_serve as $item ) {
				$o .= '<li>' . mf_cupons_texto( $item ) . '</li>';
			}
			$o .= '</ul>';
		}
		$o .= mf_cupons_html_secao_imagens( $imagens, 'para_quem', $cta_img, $n_img );
	}

	if ( $faq ) {
		$o .= '<h2>Perguntas frequentes</h2><div class="mf-faq">';
		foreach ( $faq as $item ) {
			if ( empty( $item['p'] ) || empty( $item['r'] ) ) {
				continue;
			}
			$o .= '<details><summary>' . esc_html( $item['p'] ) . '</summary><p>' . mf_cupons_texto( $item['r'] ) . '</p></details>';
		}
		$o .= '</div>';
		$o .= mf_cupons_html_secao_imagens( $imagens, 'faq', $cta_img, $n_img );
	}

	// Galeria: as imagens que não entraram no texto.
	$galeria  = array();
	$no_texto = array_keys(
		array_filter(
			array(
				'lead'      => true,
				'resumo'    => ( $resumo || $link ),
				'passos'    => (bool) $passos,
				'para_quem' => (bool) $para_quem,
				'faq'       => (bool) $faq,
			)
		)
	);
	foreach ( $imagens as $img ) {
		if ( ! in_array( $img['secao'], $no_texto, true ) ) {
			$galeria[] = $img;
		}
	}
	if ( $galeria ) {
		$o .= '<h2>' . esc_html( ( $codigo ? 'Imagens do cupom ' : 'Imagens da indicação ' ) . $parceiro ) . '</h2><ul class="mf-gal">';
		foreach ( $galeria as $img ) {
			$o .= '<li>' . mf_cupons_html_figura( $img, '(max-width: 899px) 45vw, 290px', 'mf-gfig', $cta_img ) . '</li>';
		}
		$o .= '</ul>' . mf_cupons_html_cta( $cta_img );
	}

	// Autoria e histórico.
	$o .= '<h2>Quem escreve e histórico</h2><section class="mf-card mf-autor" aria-label="Autoria"><span class="mf-av" aria-hidden="true">LS</span><div>';
	$o .= '<p>Por <strong>Lucas Sertori</strong>, da <a href="' . esc_url( home_url( '/quem-somos/' ) ) . '">Marketfacil</a>. A Marketfacil ensina a vender no Mercado Livre e na Shopee e mantém esta lista de parceiros para os alunos e para quem acompanha o canal.</p>';
	$o .= '<p class="mf-meta"><span>' . mf_cupons_svg( 'relogio' ) . 'Publicado em ' . mf_cupons_time( get_post_time( 'Y-m-d', false, $post ) ) . '</span><span>Atualizado em ' . mf_cupons_time( get_post_modified_time( 'Y-m-d', false, $post ) ) . '</span></p>';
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
	$o .= '</div></section>';

	// Outros cupons (links internos).
	$outros = get_posts(
		array(
			'post_type'      => mf_cupons_tipos(),
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'post__not_in'   => array( $id ),
			'orderby'        => 'rand',
			'no_found_rows'  => true,
		)
	);
	if ( $outros ) {
		$o .= '<h2>Outros cupons e parceiros</h2><ul class="mf-grid">';
		foreach ( $outros as $p ) {
			$o .= mf_cupons_html_card_parceiro( $p );
		}
		$o .= '</ul><p class="mf-links-hub"><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Ver todos os cupons</a><a href="' . esc_url( home_url( '/parceiros/' ) ) . '">Ver os serviços que indicamos</a></p>';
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
		'<strong>Aviso de parceria:</strong> alguns botões e imagens desta página levam a parceiros. Se você contratar por eles ou usar o cupom, a Marketfacil pode receber uma comissão, sem custo extra para você. O desconto, o preço e as regras são definidos pelo parceiro e podem mudar sem aviso; confira no site dele antes de fechar.'
	);
}

/* ------------------------------------------------------------------ */
/* Hub /cupons/                                                        */
/* ------------------------------------------------------------------ */

/** Posts publicados de um tipo, na ordem do campo "Ordem". */
function mf_cupons_lista( $tipo ) {
	return get_posts(
		array(
			'post_type'      => $tipo,
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => array( 'menu_order' => 'ASC', 'title' => 'ASC' ),
			'no_found_rows'  => true,
		)
	);
}

/** Data mais recente de conferência e de modificação de uma lista. */
function mf_cupons_datas( $posts ) {
	$conf = '';
	$mod  = '';
	foreach ( $posts as $p ) {
		$c = mf_cupons_conferido_real( $p->ID );
		$m = $c ? $c : get_post_modified_time( 'c', true, $p );
		$conf = $c > $conf ? $c : $conf;
		$mod  = $m > $mod ? $m : $mod;
	}
	return array( $conf, $mod );
}

function mf_cupons_hub_grafo( $url, $h1, $descricao, $posts, $trilha, $modificado ) {
	$casa  = home_url( '/' );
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
	$pagina  = array(
		'@type'       => 'CollectionPage',
		'@id'         => $url . '#webpage',
		'url'         => $url,
		'name'        => $h1,
		'description' => $descricao,
		'inLanguage'  => 'pt-BR',
		'isPartOf'    => array( '@id' => $casa . '#website' ),
		'about'       => array( '@id' => $casa . '#organization' ),
		'publisher'   => array( '@id' => $casa . '#organization' ),
		'breadcrumb'  => array( '@id' => $url . '#breadcrumb' ),
		'mainEntity'  => array(
			'@type'           => 'ItemList',
			'itemListElement' => $itens,
		),
	);
	if ( $modificado ) {
		$pagina['dateModified'] = $modificado;
	}
	$grafo[] = $pagina;
	$grafo[] = array(
		'@type'           => 'BreadcrumbList',
		'@id'             => $url . '#breadcrumb',
		'itemListElement' => array(
			array( '@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => $casa ),
			array( '@type' => 'ListItem', 'position' => 2, 'name' => $trilha ),
		),
	);
	return array(
		'@context' => 'https://schema.org',
		'@graph'   => $grafo,
	);
}

function mf_cupons_hub_grade( $posts, $eager = false ) {
	$o = '<ul class="mf-grid">';
	foreach ( $posts as $i => $p ) {
		// Os primeiros cards aparecem logo na abertura: sem lazy.
		$o .= mf_cupons_html_card_parceiro( $p, ( $eager && $i < 2 ) ? 'eager' : 'lazy' );
	}
	return $o . '</ul>';
}

function mf_cupons_html_hub() {
	$casa     = home_url( '/' );
	$url      = home_url( '/cupons/' );
	$posts    = mf_cupons_lista( 'cupom' );
	$servicos = mf_cupons_lista( 'parceiro' );
	list( $ultimo, $modificado ) = mf_cupons_datas( $posts );
	$titulo    = mf_cupons_com_sufixo( 'Cupons para vendedores de marketplace' );
	$h1        = 'Cupons de desconto para quem vende no Mercado Livre e na Shopee';
	$nomes     = array_map(
		function ( $p ) {
			return mf_cupons_campo( $p->ID, 'mf_parceiro' );
		},
		$posts
	);
	$descricao = 'Cupons da Marketfacil para quem vende em marketplace: ' . implode( ', ', array_filter( $nomes ) ) . '. Data e fonte em cada página.';

	$o  = mf_cupons_head(
		array(
			'titulo'     => $titulo,
			'descricao'  => $descricao,
			'url'        => $url,
			'indexar'    => true,
			'og_tipo'    => 'website',
			'og_imagem'  => mf_cupons_og_padrao(),
			'modificado' => $modificado,
			'json_ld'    => mf_cupons_hub_grafo( $url, $h1, $descricao, $posts, 'Cupons', $modificado ),
		)
	);
	$o .= '<main class="mf-w">';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › Cupons</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';
	$o .= '<p class="mf-lead" style="margin-top:0">Aqui ficam os cupons da Marketfacil para quem vende em marketplace. Cada página mostra o código, o acesso ao parceiro e a data da informação: conferida pela Marketfacil ou informada pelo parceiro.</p>';
	$o .= '<ul class="mf-pills" style="margin-top:18px"><li>' . count( $posts ) . ' cupons</li><li>' . count( $servicos ) . ' serviços indicados</li>';
	if ( $ultimo ) {
		$o .= '<li>Conferidos em ' . mf_cupons_time( $ultimo ) . '</li>';
	}
	$o .= '</ul>';

	if ( $posts ) {
		$o .= '<h2>Sistemas e ferramentas</h2>' . mf_cupons_hub_grade( $posts, true );
	}
	if ( $servicos ) {
		$o .= '<h2>Serviços que indicamos (sem cupom)</h2>' . mf_cupons_hub_grade( $servicos );
		$o .= '<p class="mf-links-hub"><a href="' . esc_url( home_url( '/parceiros/' ) ) . '">Ver todos os serviços e profissionais que indicamos</a></p>';
	}

	$analises = mf_cupons_lista( 'analise' );
	if ( $analises ) {
		$o .= '<h2>Análises: é confiável? Vale a pena?</h2>' . mf_cupons_html_lista_analises( $analises );
		$o .= '<p class="mf-links-hub"><a href="' . esc_url( home_url( '/analises/' ) ) . '">Ver todas as análises</a></p>';
	}

	$com_codigo = array_filter(
		$posts,
		function ( $p ) {
			return '' !== mf_cupons_campo( $p->ID, 'mf_codigo' );
		}
	);
	if ( $com_codigo ) {
		$o .= '<h2>Todos os cupons ativos</h2><div class="mf-card mf-tab"><table><thead><tr><th>Parceiro</th><th>Código</th><th>Conferido em</th></tr></thead><tbody>';
		foreach ( $com_codigo as $p ) {
			$o .= '<tr><td><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( mf_cupons_campo( $p->ID, 'mf_parceiro' ) ) . '</a></td>';
			$o .= '<td><code>' . esc_html( mf_cupons_campo( $p->ID, 'mf_codigo' ) ) . '</code></td>';
			$real = mf_cupons_conferido_real( $p->ID );
			$data = (string) mf_cupons_campo( $p->ID, 'mf_conferido_em' );
			if ( $real ) {
				$celula = mf_cupons_time( $real );
			} elseif ( 'parceiro' === mf_cupons_campo( $p->ID, 'mf_conferido_fonte' ) && preg_match( '/^\d{4}-\d{2}-\d{2}$/', $data ) ) {
				$celula = mf_cupons_time( $data ) . ' (informado pelo parceiro)';
			} else {
				$celula = '-';
			}
			$o .= '<td>' . $celula . '</td></tr>';
		}
		$o .= '</tbody></table></div>';
	}

	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</main>' . mf_cupons_rodape() . '</body></html>';
	return $o;
}

function mf_cupons_html_hub_parceiros() {
	$casa     = home_url( '/' );
	$url      = home_url( '/parceiros/' );
	$posts    = mf_cupons_lista( 'parceiro' );
	$cupons   = mf_cupons_lista( 'cupom' );
	list( $ultimo, $modificado ) = mf_cupons_datas( $posts );
	$titulo    = mf_cupons_com_sufixo( 'Parceiros para vendedores de marketplace' );
	$h1        = 'Serviços e profissionais que a Marketfacil indica';
	$descricao = 'Contabilidade, advogado, certificado digital e registro de fotos para quem vende no Mercado Livre e na Shopee: os profissionais que a Marketfacil indica.';

	$o  = mf_cupons_head(
		array(
			'titulo'     => $titulo,
			'descricao'  => $descricao,
			'url'        => $url,
			'indexar'    => true,
			'og_tipo'    => 'website',
			'og_imagem'  => mf_cupons_og_padrao(),
			'modificado' => $modificado,
			'json_ld'    => mf_cupons_hub_grafo( $url, $h1, $descricao, $posts, 'Parceiros', $modificado ),
		)
	);
	$o .= '<main class="mf-w">';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › Parceiros</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';
	$o .= '<p class="mf-lead" style="margin-top:0">Profissionais e serviços para quem vende em marketplace, indicados pela Marketfacil. Não há cupom: a indicação é pelo botão ou pelo contato de cada página, e cada uma mostra a data em que conferimos.</p>';
	$o .= '<ul class="mf-pills" style="margin-top:18px"><li>' . count( $posts ) . ' serviços indicados</li>';
	if ( $ultimo ) {
		$o .= '<li>Conferidos em ' . mf_cupons_time( $ultimo ) . '</li>';
	}
	$o .= '</ul>';
	if ( $posts ) {
		$o .= '<h2>Serviços para quem vende</h2>' . mf_cupons_hub_grade( $posts, true );
	}
	if ( $cupons ) {
		$o .= '<h2>Ferramentas com cupom de desconto</h2>' . mf_cupons_hub_grade( $cupons );
		$o .= '<p class="mf-links-hub"><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Ver todos os cupons</a></p>';
	}
	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</main>' . mf_cupons_rodape() . '</body></html>';
	return $o;
}


/* ------------------------------------------------------------------ */
/* 1.4.6: conferência semanal automática, mapa dos parceiros e seed     */
/* ------------------------------------------------------------------ */

/**
 * Os cupons da Marketfacil são fixos de parceiro, não promoções com prazo. A conferência só confirma,
 * uma vez por semana, que o destino e o código continuam funcionando, e avisa se a condição pública mudar.
 *
 * Campos privados (com "_", fora da REST e da página pública; editados no quadro "Conferência e parceria"):
 *   _mf_prova_texto      Texto que precisa aparecer no HTML do destino (o código ou o nome do plano). Opcional.
 *   _mf_conf_modo        "auto" (padrão) ou "manual" (anti-bot, página só em JavaScript).
 *   _mf_conf_manual_em   Data da última conferência manual (AAAA-MM-DD).
 *   _mf_portal           Portal de afiliado (só no admin).
 *   _mf_comissao         Nossa comissão (só no admin; nunca sai em página pública).
 *   _mf_enderecos        Outros endereços de indicação, um por linha (só no admin).
 * Estado da conferência (gravado pela rotina):
 *   _mf_conf_status (ok | falha | manual | sem_destino), _mf_conf_motivo, _mf_conf_falhas, _mf_conf_ultima (ISO),
 *   _mf_conf_tokens (JSON: partes do endereço de afiliado que o parceiro manteve na 1ª conferência boa),
 *   _mf_conf_trecho (trecho de texto em volta da prova, para avisar mudança de condição), _mf_conf_rebaixado.
 */
function mf_cupons_texto_permanente( $codigo ) {
	return apply_filters( 'mf_cupons_texto_permanente', $codigo . ' é um cupom exclusivo e permanente da Marketfacil: não é promoção com prazo.', $codigo );
}

/** Quem vê e mexe no mapa, na comissão e na conferência (filtro mf_cupons_capacidade). */
function mf_cupons_cap() {
	return (string) apply_filters( 'mf_cupons_capacidade', 'manage_options' );
}

function mf_cupons_campos_privados() {
	return array( '_mf_prova_texto', '_mf_conf_modo', '_mf_conf_manual_em', '_mf_portal', '_mf_comissao', '_mf_enderecos' );
}

/** Data de hoje no fuso do site (AAAA-MM-DD). */
function mf_cupons_hoje() {
	return function_exists( 'wp_date' ) ? wp_date( 'Y-m-d' ) : gmdate( 'Y-m-d' );
}

// Agenda semanal. Roda no servidor (WP-Cron); o cron real da hospedagem chama o wp-cron.php (veja o pacote da manhã).
add_action( 'init', 'mf_cupons_agendar', 20 );
function mf_cupons_agendar() {
	if ( ! wp_next_scheduled( 'mf_cupons_conferir_todos' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'weekly', 'mf_cupons_conferir_todos' );
	}
}
if ( function_exists( 'register_deactivation_hook' ) ) {
	register_deactivation_hook(
		__FILE__,
		function () {
			wp_clear_scheduled_hook( 'mf_cupons_conferir_todos' );
		}
	);
}
add_action( 'mf_cupons_conferir_todos', 'mf_cupons_conferir_todos' );

/** Confere todos os cupons e parceiros publicados (sem lista fixa) e avisa o IndexNow só das páginas cuja data mudou. */
function mf_cupons_conferir_todos() {
	if ( get_transient( 'mf_cupons_conferindo' ) ) {
		return array(); // outra rodada em andamento
	}
	set_transient( 'mf_cupons_conferindo', 1, 30 * MINUTE_IN_SECONDS );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	}
	$mudaram = array();
	foreach ( mf_cupons_tipos() as $tipo ) {
		foreach ( mf_cupons_lista( $tipo ) as $p ) {
			$r = mf_cupons_conferir_um( $p->ID );
			if ( ! empty( $r['data_mudou'] ) ) {
				$mudaram[] = get_permalink( $p );
			}
		}
	}
	update_option( 'mf_cupons_conf_ultima_rodada', gmdate( 'c' ), false );
	delete_transient( 'mf_cupons_conferindo' );
	if ( $mudaram ) {
		$mudaram[] = home_url( '/cupons/' );
		$mudaram[] = home_url( '/parceiros/' );
		mf_cupons_indexnow( array_values( array_unique( $mudaram ) ) );
	}
	return $mudaram;
}

/**
 * Partes do endereço de afiliado que identificam a indicação: os valores da query string
 * e o trecho do caminho igual ao código (ex.: /planos-e-precos/MARKETFACIL/).
 */
function mf_cupons_tokens_afiliado( $url, $codigo ) {
	$tokens = array();
	$q      = (string) wp_parse_url( $url, PHP_URL_QUERY );
	if ( '' !== $q ) {
		parse_str( $q, $vars );
		foreach ( $vars as $k => $v ) {
			if ( is_string( $v ) && '' !== $v ) {
				$tokens[] = $k . '=' . $v;
			}
		}
	}
	$caminho = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	foreach ( '' === $caminho ? array() : explode( '/', $caminho ) as $parte ) {
		if ( $codigo && 0 === strcasecmp( $parte, $codigo ) ) {
			$tokens[] = '/' . $parte;
		}
	}
	return $tokens;
}

function mf_cupons_url_tem_token( $url, $token ) {
	if ( '/' === $token[0] ) {
		return false !== stripos( '/' . trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) . '/', $token . '/' );
	}
	list( $k, $v ) = array_pad( explode( '=', $token, 2 ), 2, '' );
	parse_str( (string) wp_parse_url( $url, PHP_URL_QUERY ), $vars );
	return isset( $vars[ $k ] ) && 0 === strcasecmp( (string) $vars[ $k ], $v );
}

/** Texto visível em volta da prova (para avisar quando o parceiro muda a condição na página pública). */
function mf_cupons_trecho_prova( $html, $prova ) {
	$texto = preg_replace( '/\s+/u', ' ', wp_strip_all_tags( preg_replace( '#<(script|style|noscript)[^>]*>.*?</\1>#is', ' ', (string) $html ) ) );
	if ( '' === $prova ) {
		return '';
	}
	$i = function_exists( 'mb_stripos' ) ? mb_stripos( $texto, $prova ) : stripos( $texto, $prova );
	if ( false === $i ) {
		return '';
	}
	$ini = max( 0, $i - 160 );
	return trim( function_exists( 'mb_substr' ) ? mb_substr( $texto, $ini, 320 + ( function_exists( 'mb_strlen' ) ? mb_strlen( $prova ) : strlen( $prova ) ) ) : substr( $texto, $ini, 320 + strlen( $prova ) ) );
}

/**
 * Uma conferência. Devolve array( 'status', 'motivo', 'data_mudou' ).
 * Passou: grava mf_conferido_em = hoje com fonte "checagem" (dateModified e lastmod acompanham).
 * Falhou 2 vezes seguidas: fonte "nao_confirmado" (sem selo), código "a_confirmar" e e-mail ao admin.
 */
function mf_cupons_conferir_um( $post_id ) {
	$codigo  = (string) mf_cupons_campo( $post_id, 'mf_codigo' );
	$link    = (string) mf_cupons_campo( $post_id, 'mf_link' );
	$modo    = (string) get_post_meta( $post_id, '_mf_conf_modo', true );
	$antes   = (string) mf_cupons_campo( $post_id, 'mf_conferido_em' );
	$fonte0  = (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' );
	update_post_meta( $post_id, '_mf_conf_ultima', gmdate( 'c' ) );

	if ( 'manual' === $modo ) {
		$manual = (string) get_post_meta( $post_id, '_mf_conf_manual_em', true );
		mf_cupons_aplicar_manual( $post_id, $manual );
		update_post_meta( $post_id, '_mf_conf_status', 'manual' );
		update_post_meta( $post_id, '_mf_conf_motivo', $manual ? 'Conferência manual em ' . mf_cupons_data_br( $manual ) : ( 'nao_confirmado' === (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' ) ? 'Manual, sem data: página sem selo' : 'Manual, sem data nova: mantida a última conferência real' ) );
		return array( 'status' => 'manual', 'motivo' => '', 'data_mudou' => $antes !== (string) mf_cupons_campo( $post_id, 'mf_conferido_em' ) || $fonte0 !== (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' ) );
	}
	if ( ! mf_cupons_link_ok( $link ) ) {
		update_post_meta( $post_id, '_mf_conf_status', 'sem_destino' );
		update_post_meta( $post_id, '_mf_conf_motivo', 'Sem endereço de destino' );
		return array( 'status' => 'sem_destino', 'motivo' => '', 'data_mudou' => false );
	}

	$prova  = trim( (string) get_post_meta( $post_id, '_mf_prova_texto', true ) );
	$motivo = '';
	$resp   = ( function_exists( 'wp_safe_remote_get' ) ? 'wp_safe_remote_get' : 'wp_remote_get' )(
		$link,
		array(
			'timeout'     => 15,
			'redirection' => 10,
			'user-agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36 MarketfacilCupons/' . MF_CUPONS_VERSION,
			'headers'     => array( 'Accept-Language' => 'pt-BR,pt;q=0.9' ),
		)
	);
	$html    = '';
	$final   = $link;
	$antibot = false;
	if ( is_wp_error( $resp ) ) {
		$motivo = 'Erro de conexão: ' . $resp->get_error_message();
	} else {
		$cod  = (int) wp_remote_retrieve_response_code( $resp );
		$html = (string) wp_remote_retrieve_body( $resp );
		if ( isset( $resp['http_response'] ) && is_object( $resp['http_response'] ) && method_exists( $resp['http_response'], 'get_response_object' ) ) {
			$obj   = $resp['http_response']->get_response_object();
			$final = ( is_object( $obj ) && ! empty( $obj->url ) ) ? (string) $obj->url : $link;
		}
		$antibot = ( 403 === $cod || 503 === $cod || 429 === $cod ) && preg_match( '/cf-chl|challenge-platform|Just a moment|Attention Required|captcha/i', $html );
		if ( $antibot ) {
			$motivo = 'Bloqueado por anti-bot (HTTP ' . $cod . '): marque a conferência como manual';
		} elseif ( 200 !== $cod ) {
			$motivo = 'O destino respondeu HTTP ' . $cod;
		}
	}
	if ( '' === $motivo ) {
		// O parâmetro de afiliado continua na URL final quando o parceiro o mantinha na 1ª conferência boa.
		// Os tokens valem para o destino em que foram guardados; se o mf_link mudar, são recalculados.
		$guardados = json_decode( (string) get_post_meta( $post_id, '_mf_conf_tokens', true ), true );
		$tokens    = mf_cupons_tokens_afiliado( $link, $codigo );
		if ( ! is_array( $guardados ) || md5( $link ) !== (string) get_post_meta( $post_id, '_mf_conf_tokens_de', true ) ) {
			$guardados = array_values( array_filter( $tokens, function ( $t ) use ( $final ) { return mf_cupons_url_tem_token( $final, $t ); } ) );
			update_post_meta( $post_id, '_mf_conf_tokens', wp_json_encode( $guardados ) );
			update_post_meta( $post_id, '_mf_conf_tokens_de', md5( $link ) );
		}
		foreach ( $guardados as $t ) {
			if ( ! mf_cupons_url_tem_token( $final, $t ) ) {
				$motivo = 'O parceiro tirou ' . $t . ' do endereço final (' . $final . ')';
				break;
			}
		}
	}
	if ( '' === $motivo && '' !== $prova && false === stripos( $html, $prova ) ) {
		$motivo = 'O texto de prova "' . $prova . '" não aparece na página do parceiro';
	}

	$titulo = get_the_title( $post_id );
	if ( $antibot ) {
		// Anti-bot não prova que o cupom morreu: não conta falha nem tira o selo; avisa uma vez para marcar como manual.
		if ( 'bloqueado' !== (string) get_post_meta( $post_id, '_mf_conf_status', true ) ) {
			mf_cupons_email(
				'Conferência bloqueada por anti-bot: ' . $titulo,
				"O site do parceiro bloqueou a conferência automática.\n\nDestino: $link\nMotivo: $motivo\n\nConfira à mão e marque o cupom como conferência manual, com a data, no quadro \"Conferência e parceria\".\nMapa dos parceiros: " . admin_url( 'edit.php?post_type=cupom&page=mf-cupons-mapa' )
			);
		}
		update_post_meta( $post_id, '_mf_conf_status', 'bloqueado' );
		update_post_meta( $post_id, '_mf_conf_motivo', $motivo );
		return array( 'status' => 'bloqueado', 'motivo' => $motivo, 'data_mudou' => false );
	}
	if ( '' === $motivo ) {
		update_post_meta( $post_id, '_mf_conf_falhas', 0 );
		update_post_meta( $post_id, '_mf_conf_status', 'ok' );
		update_post_meta( $post_id, '_mf_conf_motivo', 'Destino 200' . ( $prova ? ' e prova "' . $prova . '" encontrada' : '' ) );
		update_post_meta( $post_id, 'mf_conferido_em', mf_cupons_hoje() );
		update_post_meta( $post_id, 'mf_conferido_fonte', 'checagem' );
		$rebaixado = (string) get_post_meta( $post_id, '_mf_conf_rebaixado', true );
		if ( '' !== $rebaixado ) {
			// Volta o status que o código tinha antes do rebaixamento ('1' = gravado pela 1ª versão desta rotina).
			update_post_meta( $post_id, 'mf_codigo_status', '1' === $rebaixado ? 'confirmado' : $rebaixado );
			delete_post_meta( $post_id, '_mf_conf_rebaixado' );
		}
		// Mudou a condição pública? Compara o trecho em volta da prova com o da conferência anterior.
		$trecho   = mf_cupons_trecho_prova( $html, $prova );
		$anterior = (string) get_post_meta( $post_id, '_mf_conf_trecho', true );
		if ( '' !== $trecho && '' !== $anterior && $trecho !== $anterior ) {
			mf_cupons_email(
				'Condição mudou na página do parceiro: ' . $titulo,
				"A página do parceiro mudou em volta do texto de prova \"$prova\".\n\nAntes:\n$anterior\n\nAgora:\n$trecho\n\nConfira o benefício publicado em " . get_permalink( $post_id ) . "\nMapa dos parceiros: " . admin_url( 'edit.php?post_type=cupom&page=mf-cupons-mapa' )
			);
		}
		if ( '' !== $trecho ) {
			update_post_meta( $post_id, '_mf_conf_trecho', $trecho );
		}
	} else {
		$falhas = (int) get_post_meta( $post_id, '_mf_conf_falhas', true ) + 1;
		update_post_meta( $post_id, '_mf_conf_falhas', $falhas );
		update_post_meta( $post_id, '_mf_conf_status', 'falha' );
		update_post_meta( $post_id, '_mf_conf_motivo', $motivo );
		if ( $falhas >= 2 && 'nao_confirmado' !== $fonte0 ) {
			// Nenhum cupom morto fica com selo.
			update_post_meta( $post_id, 'mf_conferido_fonte', 'nao_confirmado' );
			$status0 = (string) mf_cupons_campo( $post_id, 'mf_codigo_status' );
			if ( $codigo && 'a_confirmar' !== $status0 ) {
				update_post_meta( $post_id, 'mf_codigo_status', 'a_confirmar' );
				update_post_meta( $post_id, '_mf_conf_rebaixado', '' !== $status0 ? $status0 : 'confirmado' );
			}
			mf_cupons_email(
				'Cupom não confirmado: ' . $titulo,
				"A conferência automática falhou 2 vezes seguidas.\n\nCupom: $titulo (" . ( $codigo ? $codigo : 'sem código' ) . ")\nDestino: $link\nMotivo: $motivo\n\nO selo saiu da página e o código aparece como \"a confirmar\" até a próxima conferência boa.\nPágina: " . get_permalink( $post_id ) . "\nMapa dos parceiros: " . admin_url( 'edit.php?post_type=cupom&page=mf-cupons-mapa' )
			);
		}
	}
	$depois = (string) mf_cupons_campo( $post_id, 'mf_conferido_em' );
	$fonte1 = (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' );
	return array( 'status' => '' === $motivo ? 'ok' : 'falha', 'motivo' => $motivo, 'data_mudou' => $antes !== $depois || $fonte0 !== $fonte1 );
}

/** AAAA-MM-DD válida e não futura. */
function mf_cupons_data_valida( $data ) {
	$data = (string) $data;
	return (bool) preg_match( '/^(\d{4})-(\d{2})-(\d{2})$/', $data, $m ) && checkdate( (int) $m[2], (int) $m[3], (int) $m[1] ) && $data <= mf_cupons_hoje();
}

/**
 * Conferência manual: com data, a página mostra essa data no selo. Sem data, mantém a última conferência real
 * que já estava gravada (fonte "checagem"); se não houver nenhuma, fica sem selo. Nenhuma data inventada.
 */
function mf_cupons_aplicar_manual( $post_id, $data ) {
	if ( mf_cupons_data_valida( $data ) ) {
		update_post_meta( $post_id, 'mf_conferido_em', $data );
		update_post_meta( $post_id, 'mf_conferido_fonte', 'checagem' );
		return;
	}
	$real = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) mf_cupons_campo( $post_id, 'mf_conferido_em' ) )
		&& in_array( (string) mf_cupons_campo( $post_id, 'mf_conferido_fonte' ), array( '', 'checagem' ), true );
	if ( ! $real ) {
		update_post_meta( $post_id, 'mf_conferido_fonte', 'nao_confirmado' );
	}
}

function mf_cupons_email( $assunto, $texto ) {
	$para = apply_filters( 'mf_cupons_email_admin', get_option( 'admin_email' ) );
	return $para ? wp_mail( $para, '[Marketfacil Cupons] ' . $assunto, $texto ) : false;
}

/**
 * IndexNow: reaproveita a chave do Instant Indexing do Rank Math (o arquivo /{chave}.txt já responde 200).
 * O filtro mf_cupons_indexnow_chave permite informar outra chave.
 */
function mf_cupons_indexnow_chave() {
	$chave = '';
	$opcoes = get_option( 'rank-math-options-instant-indexing' );
	if ( is_array( $opcoes ) && ! empty( $opcoes['indexnow_api_key'] ) ) {
		$chave = (string) $opcoes['indexnow_api_key'];
	}
	return (string) apply_filters( 'mf_cupons_indexnow_chave', $chave );
}

function mf_cupons_indexnow( $urls ) {
	$chave = mf_cupons_indexnow_chave();
	if ( ! $urls || ! preg_match( '/^[a-zA-Z0-9-]{8,128}$/', $chave ) ) {
		update_option( 'mf_cupons_indexnow_ultimo', array( 'em' => gmdate( 'c' ), 'resultado' => $urls ? 'sem chave do Rank Math' : 'nada a enviar', 'urls' => $urls ), false );
		return false;
	}
	$host = (string) wp_parse_url( home_url( '/' ), PHP_URL_HOST );
	$resp = wp_remote_post(
		'https://api.indexnow.org/indexnow',
		array(
			'timeout' => 15,
			'headers' => array( 'Content-Type' => 'application/json; charset=utf-8' ),
			'body'    => wp_json_encode(
				array(
					'host'        => $host,
					'key'         => $chave,
					'keyLocation' => home_url( '/' . $chave . '.txt' ),
					'urlList'     => array_values( $urls ),
				)
			),
		)
	);
	$cod = is_wp_error( $resp ) ? $resp->get_error_message() : (int) wp_remote_retrieve_response_code( $resp );
	update_option( 'mf_cupons_indexnow_ultimo', array( 'em' => gmdate( 'c' ), 'resultado' => $cod, 'urls' => $urls ), false );
	return $cod;
}

// Cupom ou parceiro novo publicado: hub e sitemap já o incluem sozinhos (consulta sem lista fixa); aqui vai o IndexNow.
add_action( 'transition_post_status', 'mf_cupons_ao_publicar', 10, 3 );
function mf_cupons_ao_publicar( $novo, $antigo, $post ) {
	if ( 'publish' === $novo && 'publish' !== $antigo && in_array( $post->post_type, mf_cupons_tipos_todos(), true ) ) {
		$hubs  = array( 'parceiro' => '/parceiros/', 'analise' => '/analises/' );
		$lista = array( get_permalink( $post ), home_url( $hubs[ $post->post_type ] ?? '/cupons/' ) );
		if ( function_exists( 'wp_schedule_single_event' ) ) {
			wp_schedule_single_event( time() + 60, 'mf_cupons_indexnow_evento', array( $lista ) );
		} else {
			mf_cupons_indexnow( $lista );
		}
	}
}
add_action( 'mf_cupons_indexnow_evento', 'mf_cupons_indexnow' );

// lastmod do sitemap do Rank Math acompanha a última conferência real.
add_filter(
	'rank_math/sitemap/entry',
	function ( $url, $tipo, $objeto ) {
		if ( is_object( $objeto ) && isset( $objeto->post_type ) && in_array( $objeto->post_type, mf_cupons_tipos(), true ) ) {
			$real = mf_cupons_conferido_real( $objeto->ID );
			if ( $real ) {
				$url['mod'] = $real . 'T12:00:00+00:00';
			}
		}
		return $url;
	},
	10,
	3
);

/* ---------- seed do cadastro (portal, comissão, prova, modo e campos do 1.4.5 das páginas novas) ---------- */

/**
 * Lê seed-parceiros.php (junto do plugin; PHP que devolve um array, para não ficar baixável como JSON)
 * e preenche só os campos vazios. Cada página recebe o seed uma vez por versão; página que ainda não existe
 * recebe quando for criada.
 * Formato: {"versao":"…","parceiros":{"slug":{"_mf_portal":"…","_mf_comissao":"…","_mf_prova_texto":"…",
 *          "_mf_conf_modo":"auto|manual","campos":{"mf_link2":"…","mf_vantagem":{…}}}}}
 */
add_action( 'init', 'mf_cupons_aplicar_seed', 30 );
function mf_cupons_aplicar_seed( $arquivo = '' ) {
	$arquivo = $arquivo ? $arquivo : __DIR__ . '/seed-parceiros.php';
	if ( ! is_readable( $arquivo ) ) {
		return 0;
	}
	$seed = include $arquivo;
	if ( ! is_array( $seed ) || empty( $seed['parceiros'] ) || get_option( 'mf_cupons_seed_versao' ) === ( $seed['versao'] ?? '' ) ) {
		return 0;
	}
	$feitos  = 0;
	$estado  = get_option( 'mf_cupons_seed_slugs' );
	$prontos = ( is_array( $estado ) && ( $estado['versao'] ?? '' ) === ( $seed['versao'] ?? '' ) ) ? (array) $estado['slugs'] : array();
	foreach ( $seed['parceiros'] as $slug => $dados ) {
		if ( in_array( $slug, $prontos, true ) ) {
			continue;
		}
		$achado = get_posts( array( 'post_type' => mf_cupons_tipos(), 'name' => $slug, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'posts_per_page' => 1, 'no_found_rows' => true ) );
		if ( ! $achado ) {
			continue;
		}
		$id        = $achado[0]->ID;
		$prontos[] = $slug;
		foreach ( $dados as $chave => $valor ) {
			if ( 'campos' === $chave && is_array( $valor ) ) {
				$campos = mf_cupons_campos();
				foreach ( $valor as $k => $v ) {
					if ( isset( $campos[ $k ] ) && '' === (string) get_post_meta( $id, $k, true ) ) {
						$v = is_array( $v ) ? wp_json_encode( $v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) : (string) $v;
						update_post_meta( $id, $k, mf_cupons_sanitizar( $v, $campos[ $k ] ) );
						$feitos++;
					}
				}
			} elseif ( in_array( $chave, mf_cupons_campos_privados(), true ) && '' === (string) get_post_meta( $id, $chave, true ) ) {
				update_post_meta( $id, $chave, sanitize_textarea_field( (string) $valor ) );
				$feitos++;
			}
		}
	}
	update_option( 'mf_cupons_seed_slugs', array( 'versao' => (string) ( $seed['versao'] ?? '' ), 'slugs' => $prontos ), false );
	if ( count( $prontos ) === count( $seed['parceiros'] ) ) {
		update_option( 'mf_cupons_seed_versao', (string) ( $seed['versao'] ?? '' ), true );
	}
	return $feitos;
}

/* ---------- cadastro do cupom: quadro "Conferência e parceria" ---------- */

add_action( 'add_meta_boxes', 'mf_cupons_quadro' );
function mf_cupons_quadro() {
	if ( ! current_user_can( mf_cupons_cap() ) ) {
		return;
	}
	foreach ( mf_cupons_tipos() as $tipo ) {
		add_meta_box( 'mf-cupons-conf', 'Conferência e parceria (só no admin)', 'mf_cupons_quadro_html', $tipo, 'normal', 'high' );
	}
}

function mf_cupons_quadro_html( $post ) {
	wp_nonce_field( 'mf_cupons_quadro', 'mf_cupons_quadro_nonce' );
	$v    = function ( $k ) use ( $post ) { return (string) get_post_meta( $post->ID, $k, true ); };
	$modo = $v( '_mf_conf_modo' ) ? $v( '_mf_conf_modo' ) : 'auto';
	echo '<table class="form-table"><tbody>';
	echo '<tr><th><label for="mf_prova">Texto de prova</label></th><td><input class="regular-text" id="mf_prova" name="_mf_prova_texto" value="' . esc_attr( $v( '_mf_prova_texto' ) ) . '"><p class="description">Opcional. Precisa aparecer no HTML da página do parceiro (o código ou o nome do plano). Se o texto em volta mudar, o admin recebe um e-mail.</p></td></tr>';
	echo '<tr><th>Conferência</th><td><label><input type="radio" name="_mf_conf_modo" value="auto"' . checked( $modo, 'auto', false ) . '> Automática, toda semana</label><br><label><input type="radio" name="_mf_conf_modo" value="manual"' . checked( $modo, 'manual', false ) . '> Manual (anti-bot ou página só em JavaScript)</label></td></tr>';
	echo '<tr><th><label for="mf_manual">Última conferência manual</label></th><td><input type="date" id="mf_manual" name="_mf_conf_manual_em" value="' . esc_attr( $v( '_mf_conf_manual_em' ) ) . '"><p class="description">Só vale no modo manual. Sem data, a página fica sem selo.</p></td></tr>';
	echo '<tr><th><label for="mf_portal">Portal de afiliado</label></th><td><input class="regular-text" id="mf_portal" name="_mf_portal" value="' . esc_attr( $v( '_mf_portal' ) ) . '"></td></tr>';
	echo '<tr><th><label for="mf_comissao">Nossa comissão</label></th><td><input class="regular-text" id="mf_comissao" name="_mf_comissao" value="' . esc_attr( $v( '_mf_comissao' ) ) . '"><p class="description">Nunca aparece na página pública.</p></td></tr>';
	echo '<tr><th><label for="mf_end">Outros endereços de indicação</label></th><td><textarea class="large-text" rows="3" id="mf_end" name="_mf_enderecos">' . esc_textarea( $v( '_mf_enderecos' ) ) . '</textarea><p class="description">Um por linha. O endereço principal e o segundo botão ficam nos campos mf_link e mf_link2.</p></td></tr>';
	$st = $v( '_mf_conf_status' );
	if ( $st ) {
		echo '<tr><th>Último resultado</th><td>' . esc_html( $st . ': ' . $v( '_mf_conf_motivo' ) ) . '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post', 'mf_cupons_salvar_quadro', 10, 2 );
function mf_cupons_salvar_quadro( $post_id, $post ) {
	if ( ! isset( $_POST['mf_cupons_quadro_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mf_cupons_quadro_nonce'] ) ), 'mf_cupons_quadro' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) || ! current_user_can( mf_cupons_cap() ) || ! in_array( $post->post_type, mf_cupons_tipos(), true ) ) {
		return;
	}
	foreach ( mf_cupons_campos_privados() as $k ) {
		$val = isset( $_POST[ $k ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $k ] ) ) : '';
		if ( '_mf_conf_modo' === $k ) {
			$val = 'manual' === $val ? 'manual' : 'auto';
		}
		if ( '_mf_conf_manual_em' === $k && ! mf_cupons_data_valida( $val ) ) {
			$val = '';
		}
		update_post_meta( $post_id, $k, $val );
	}
	if ( 'manual' === get_post_meta( $post_id, '_mf_conf_modo', true ) ) {
		mf_cupons_aplicar_manual( $post_id, (string) get_post_meta( $post_id, '_mf_conf_manual_em', true ) );
	}
}

/* ---------- mapa dos parceiros (Cupons → Mapa dos parceiros) ---------- */

add_action( 'admin_menu', 'mf_cupons_menu_admin' );
function mf_cupons_menu_admin() {
	add_submenu_page( 'edit.php?post_type=cupom', 'Mapa dos parceiros', 'Mapa dos parceiros', mf_cupons_cap(), 'mf-cupons-mapa', 'mf_cupons_mapa_html' );
}

/** Conteúdo cru da /links (para a coluna "Na /links"). */
function mf_cupons_conteudo_links() {
	$p = get_page_by_path( 'links' );
	return $p ? (string) $p->post_content : '';
}

/** Linhas do mapa: um parceiro por linha, sem lista fixa. */
function mf_cupons_mapa_linhas() {
	$links  = mf_cupons_conteudo_links();
	$linhas = array();
	foreach ( mf_cupons_tipos() as $tipo ) {
		foreach ( mf_cupons_lista( $tipo ) as $p ) {
			$id    = $p->ID;
			$ends  = array_values( array_filter( array_merge( array( mf_cupons_campo( $id, 'mf_link' ), mf_cupons_campo( $id, 'mf_link2' ) ), preg_split( '/\R/', (string) get_post_meta( $id, '_mf_enderecos', true ) ) ) ) );
			$na    = array();
			foreach ( $ends as $e ) {
				$na[ $e ] = '' !== $links && ( false !== strpos( $links, 'href="' . $e . '"' ) || false !== strpos( $links, 'href="' . esc_attr( $e ) . '"' ) );
			}
			$vant = mf_cupons_campo( $id, 'mf_vantagem' );
			$ben  = (string) mf_cupons_campo( $id, 'mf_beneficio' );
			if ( '' === $ben && ! empty( $vant['conta']['pct'] ) ) {
				$ben = $vant['conta']['pct'] . '% por ' . (int) $vant['conta']['meses'] . ' mês(es)';
			}
			$linhas[] = array(
				'id'        => $id,
				'parceiro'  => mf_cupons_campo( $id, 'mf_parceiro' ) ? mf_cupons_campo( $id, 'mf_parceiro' ) : get_the_title( $p ),
				'tipo'      => $tipo,
				'codigo'    => (string) mf_cupons_campo( $id, 'mf_codigo' ),
				'portal'    => (string) get_post_meta( $id, '_mf_portal', true ),
				'enderecos' => $na,
				'beneficio' => $ben,
				'comissao'  => (string) get_post_meta( $id, '_mf_comissao', true ),
				'conferido' => (string) mf_cupons_campo( $id, 'mf_conferido_em' ),
				'fonte'     => (string) mf_cupons_campo( $id, 'mf_conferido_fonte' ),
				'modo'      => get_post_meta( $id, '_mf_conf_modo', true ) ? (string) get_post_meta( $id, '_mf_conf_modo', true ) : 'auto',
				'status'    => (string) get_post_meta( $id, '_mf_conf_status', true ),
				'motivo'    => (string) get_post_meta( $id, '_mf_conf_motivo', true ),
				'ultima'    => (string) get_post_meta( $id, '_mf_conf_ultima', true ),
			);
		}
	}
	return $linhas;
}

function mf_cupons_mapa_html() {
	if ( ! current_user_can( mf_cupons_cap() ) ) {
		return;
	}
	$prox = wp_next_scheduled( 'mf_cupons_conferir_todos' );
	echo '<div class="wrap"><h1>Mapa dos parceiros</h1>';
	if ( isset( $_GET['mf_conferido'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>Conferência feita.</p></div>';
	}
	echo '<p>Conferência automática toda semana. Última rodada: ' . esc_html( (string) get_option( 'mf_cupons_conf_ultima_rodada', '-' ) ) . '. Próxima: ' . esc_html( $prox ? gmdate( 'Y-m-d H:i', $prox ) . ' UTC' : 'não agendada' ) . '. Comissão e portal aparecem só aqui.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'mf_cupons_conferir_agora' );
	echo '<input type="hidden" name="action" value="mf_cupons_conferir_agora"><p><button class="button button-primary" name="id" value="todos">Conferir todos agora</button></p>';
	echo '<table class="widefat striped"><thead><tr><th>Parceiro</th><th>Código</th><th>Portal</th><th>Endereços de indicação (na /links?)</th><th>Benefício do cliente</th><th>Nossa comissão</th><th>Última conferência</th><th>Resultado</th><th></th></tr></thead><tbody>';
	foreach ( mf_cupons_mapa_linhas() as $l ) {
		$ends = '';
		foreach ( $l['enderecos'] as $e => $na ) {
			$ends .= '<div><code style="word-break:break-all">' . esc_html( $e ) . '</code> ' . ( $na ? '✅ na /links' : '— fora da /links' ) . '</div>';
		}
		$data = $l['conferido'] ? mf_cupons_data_br( $l['conferido'] ) . ' (' . ( $l['fonte'] ? $l['fonte'] : 'checagem' ) . ')' : '-';
		echo '<tr><td><a href="' . esc_url( get_edit_post_link( $l['id'] ) ) . '">' . esc_html( $l['parceiro'] ) . '</a><br><small>' . esc_html( $l['tipo'] . ', ' . $l['modo'] ) . '</small></td>';
		echo '<td>' . esc_html( $l['codigo'] ? $l['codigo'] : '-' ) . '</td>';
		$portal = $l['portal'] ? ( preg_match( '#^https?://#i', $l['portal'] ) ? '<a href="' . esc_url( $l['portal'] ) . '" target="_blank" rel="noopener">' . esc_html( (string) wp_parse_url( $l['portal'], PHP_URL_HOST ) ) . '</a>' : esc_html( $l['portal'] ) ) : '-';
		echo '<td>' . $portal . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<td>' . $ends . '</td><td>' . esc_html( $l['beneficio'] ? $l['beneficio'] : '-' ) . '</td><td>' . esc_html( $l['comissao'] ? $l['comissao'] : '-' ) . '</td>'; // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<td>' . esc_html( $data ) . '</td><td>' . esc_html( ( $l['status'] ? $l['status'] : 'ainda não conferido' ) . ( $l['motivo'] ? ': ' . $l['motivo'] : '' ) ) . '</td>';
		echo '<td><button class="button" name="id" value="' . (int) $l['id'] . '">Conferir agora</button></td></tr>';
	}
	echo '</tbody></table></form></div>';
}

add_action( 'admin_post_mf_cupons_conferir_agora', 'mf_cupons_conferir_agora' );
function mf_cupons_conferir_agora() {
	if ( ! current_user_can( mf_cupons_cap() ) ) {
		wp_die( 'Sem permissão.' );
	}
	check_admin_referer( 'mf_cupons_conferir_agora' );
	$id = isset( $_POST['id'] ) ? sanitize_text_field( wp_unslash( $_POST['id'] ) ) : '';
	if ( 'todos' === $id ) {
		mf_cupons_conferir_todos();
	} elseif ( absint( $id ) && in_array( get_post_type( absint( $id ) ), mf_cupons_tipos(), true ) ) {
		$r = mf_cupons_conferir_um( absint( $id ) );
		if ( ! empty( $r['data_mudou'] ) ) {
			mf_cupons_indexnow( array( get_permalink( absint( $id ) ) ) );
		}
	}
	wp_safe_redirect( admin_url( 'edit.php?post_type=cupom&page=mf-cupons-mapa&mf_conferido=1' ) );
	exit;
}

/* ------------------------------------------------------------------ */
/* Análises (/analises/{marca}-e-confiavel/): "é confiável", "vale a pena" */
/* ------------------------------------------------------------------ */

/** Análises publicadas ligadas a um cupom (campo mf_cupom_id da análise). */
function mf_cupons_analises_do_cupom( $cupom_id ) {
	return get_posts(
		array(
			'post_type'      => 'analise',
			'post_status'    => 'publish',
			'posts_per_page' => 5,
			'no_found_rows'  => true,
			'meta_key'       => 'mf_cupom_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => (string) absint( $cupom_id ), // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
}

/** Lista de análises (hubs): título como link e a meta description embaixo. */
function mf_cupons_html_lista_analises( $analises ) {
	$o = '<ul class="mf-al">';
	foreach ( $analises as $a ) {
		$o .= '<li><a href="' . esc_url( get_permalink( $a ) ) . '"><strong>' . esc_html( mf_cupons_h1( $a->ID ) ) . '</strong>';
		$desc = mf_cupons_campo( $a->ID, 'mf_meta_desc' );
		if ( $desc ) {
			$o .= '<span>' . esc_html( $desc ) . '</span>';
		}
		$o .= '</a></li>';
	}
	return $o . '</ul>';
}

/**
 * Troca as marcas do texto da análise:
 * [mf-depoimento chave]  fala do Lucas (mf_depoimentos); vazio = só um comentário HTML marcando o lugar.
 * [mf-imagem ID]         figura do campo mf_imagens, com o link de parceria.
 * [mf-cta]               botão com o link de parceria.
 * [mf-cupom]             caixa com o código e o link para a página do cupom.
 * [mf-cupom slug]        a mesma caixa para outro cupom publicado, pelo slug (ex.: [mf-cupom olist-envios]),
 *                        com o destino e o rótulo do botão daquele cupom.
 */
function mf_cupons_marcas_analise( $html, $ctx ) {
	return preg_replace_callback(
		'/\[mf-(depoimento|imagem|cta|cupom)(?:\s+([a-z0-9_-]+))?\]/',
		function ( $m ) use ( $ctx ) {
			$arg = isset( $m[2] ) ? $m[2] : '';
			switch ( $m[1] ) {
				case 'depoimento':
					$fala = isset( $ctx['depoimentos'][ $arg ] ) && is_string( $ctx['depoimentos'][ $arg ] ) ? trim( $ctx['depoimentos'][ $arg ] ) : '';
					if ( '' === $fala ) {
						return '<!-- mf-depoimento:' . esc_html( $arg ) . ' (vazio: preencher mf_depoimentos.' . esc_html( $arg ) . ' com a fala do Lucas) -->';
					}
					return '<blockquote class="mf-dep" data-depoimento="' . esc_attr( $arg ) . '"><p>' . mf_cupons_texto( $fala ) . '</p><footer>Lucas Sertori, fundador da Marketfacil</footer></blockquote>';
				case 'imagem':
					foreach ( $ctx['imagens'] as $img ) {
						if ( (string) $img['id'] === $arg ) {
							return mf_cupons_html_figura( $img, '(max-width: 620px) 92vw, 560px', 'mf-fx', $ctx['cta'] );
						}
					}
					return '';
				case 'cta':
					return mf_cupons_html_cta( $ctx['cta'] );
				case 'cupom':
					$c   = $ctx['cupom'];
					$cta = $ctx['cta'];
					$nom = $ctx['parceiro'];
					if ( '' !== $arg ) {
						$c = get_posts( array( 'post_type' => mf_cupons_tipos(), 'name' => $arg, 'post_status' => 'publish', 'posts_per_page' => 1, 'no_found_rows' => true ) );
						$c = $c ? $c[0] : null;
						if ( ! ( $c instanceof WP_Post ) ) {
							return '';
						}
						$nom = mf_cupons_campo( $c->ID, 'mf_parceiro' );
						$nom = $nom ? $nom : get_the_title( $c );
						$dst = mf_cupons_campo( $c->ID, 'mf_link' );
						$rot = mf_cupons_campo( $c->ID, 'mf_link_rotulo' );
						$cta = mf_cupons_link_ok( $dst ) ? mf_cupons_cta_imagens( $dst, 'sponsored nofollow noopener', mf_cupons_campo( $c->ID, 'mf_codigo' ), $nom, $rot ? $rot : 'Ir para ' . $nom ) : null;
					}
					if ( ! $c ) {
						return '';
					}
					$cod = mf_cupons_campo( $c->ID, 'mf_codigo' );
					$o   = '<aside class="mf-mini" aria-label="' . esc_attr( ( $cod ? 'Cupom ' : 'Indicação ' ) . $nom ) . '">';
					$o  .= '<p class="mf-rot">' . esc_html( $cod ? 'Cupom ' . $nom . ' da Marketfacil' : 'Indicação da Marketfacil' ) . '</p>';
					if ( $cod ) {
						$o .= '<div class="mf-cod"><code>' . esc_html( $cod ) . '</code><button type="button" class="mf-copiar" data-copiar="' . esc_attr( $cod ) . '">' . mf_cupons_svg( 'copiar' ) . '<span>Copiar</span></button></div>';
					}
					$o .= '<p style="margin-top:12px">' . ( $cod ? 'Como usar o cupom e a data da última conferência' : 'Como funciona o atendimento e a data da última conferência' ) . ': <a href="' . esc_url( get_permalink( $c ) ) . '">' . esc_html( mf_cupons_h1( $c->ID ) ) . '</a>.</p>';
					if ( $cta ) {
						$o .= '<a class="mf-ir" href="' . esc_attr( $cta['link'] ) . '" rel="' . esc_attr( $cta['rel'] ) . '" target="_blank">' . esc_html( $cta['texto'] ) . mf_cupons_svg( 'seta' ) . '</a>';
					}
					return $o . '</aside>';
			}
			return '';
		},
		$html
	);
}

function mf_cupons_html_analise( $post ) {
	$id         = $post->ID;
	$url        = get_permalink( $post );
	$casa       = home_url( '/' );
	$parceiro   = mf_cupons_campo( $id, 'mf_parceiro' );
	$parceiro   = $parceiro ? $parceiro : get_the_title( $post );
	$conferido  = mf_cupons_campo( $id, 'mf_conferido_em' );
	$link       = mf_cupons_campo( $id, 'mf_link' );
	$link       = mf_cupons_link_ok( $link ) ? $link : '';
	$site       = mf_cupons_campo( $id, 'mf_site' );
	$sameas     = mf_cupons_campo( $id, 'mf_sameas' );
	$resposta   = mf_cupons_campo( $id, 'mf_resposta' );
	$resumo     = mf_cupons_campo( $id, 'mf_resumo' );
	$faq        = mf_cupons_campo( $id, 'mf_faq' );
	$historico  = mf_cupons_campo( $id, 'mf_historico' );
	$h1         = mf_cupons_h1( $id );
	$titulo     = mf_cupons_titulo( $id );
	$descricao  = mf_cupons_campo( $id, 'mf_meta_desc' );
	$descricao  = $descricao ? $descricao : wp_trim_words( wp_strip_all_tags( $resposta ), 30, '…' );
	$capa       = mf_cupons_logo( $id );
	$imagens    = mf_cupons_imagens_pagina( $id );
	$publicado  = get_post_time( 'c', true, $post );
	$modificado = get_post_modified_time( 'c', true, $post );
	$indexar    = 'publish' === $post->post_status;
	$rel        = 'sponsored nofollow noopener';
	$cupom      = get_post( absint( mf_cupons_campo( $id, 'mf_cupom_id' ) ) );
	$cupom      = ( $cupom instanceof WP_Post && 'publish' === $cupom->post_status && in_array( $cupom->post_type, mf_cupons_tipos(), true ) ) ? $cupom : null;
	$codigo     = $cupom ? mf_cupons_campo( $cupom->ID, 'mf_codigo' ) : '';
	$de         = mf_cupons_campo( $id, 'mf_parceiro_de' );
	$de         = in_array( $de, array( 'da', 'do', 'de' ), true ) ? $de : 'da';
	$servico    = $cupom && 'parceiro' === $cupom->post_type;
	$rotulo     = mf_cupons_campo( $id, 'mf_link_rotulo' );
	$rotulo     = $rotulo ? $rotulo : ( ( $cupom ? mf_cupons_campo( $cupom->ID, 'mf_link_rotulo' ) : '' ) ?: 'Ir para ' . ( 'do' === $de ? 'o' : ( 'da' === $de ? 'a' : '' ) ) . ' ' . $parceiro );
	$rotulo     = trim( preg_replace( '/\s+/', ' ', $rotulo ) );
	$cta        = mf_cupons_cta_imagens( $link, $rel, $codigo, $parceiro, $rotulo );
	$hub_url    = home_url( '/analises/' );
	$capa_alt   = $capa ? (string) get_post_meta( get_post_thumbnail_id( $id ), '_wp_attachment_image_alt', true ) : '';

	// JSON-LD: Article + WebPage + FAQPage + BreadcrumbList + Organization. Sem Review, nota ou Product.
	$grafo   = mf_cupons_entidades_marketfacil();
	$org_par = array(
		'@type' => 'Organization',
		'@id'   => $url . '#parceiro',
		'name'  => $parceiro,
	);
	if ( $site ) {
		$org_par['url'] = $site;
	}
	$org_same = array_values( array_unique( array_filter( array_merge( $site ? array( $site ) : array(), (array) $sameas ), 'is_string' ) ) );
	if ( $org_same ) {
		$org_par['sameAs'] = $org_same;
	}
	$grafo[] = apply_filters( 'mf_cupons_analise_org_parceiro', $org_par, $id );

	$pagina = array(
		'@type'         => 'WebPage',
		'@id'           => $url . '#webpage',
		'url'           => $url,
		'name'          => $h1,
		'description'   => $descricao,
		'inLanguage'    => 'pt-BR',
		'datePublished' => $publicado,
		'dateModified'  => $modificado,
		'isPartOf'      => array( '@id' => $casa . '#website' ),
		'about'         => array( '@id' => $url . '#parceiro' ),
		'breadcrumb'    => array( '@id' => $url . '#breadcrumb' ),
		'mainEntity'    => array( '@id' => $url . '#artigo' ),
	);
	if ( $conferido ) {
		$pagina['lastReviewed'] = $conferido;
	}
	$artigo = array(
		'@type'            => 'Article',
		'@id'              => $url . '#artigo',
		'headline'         => $h1,
		'description'      => $descricao,
		'inLanguage'       => 'pt-BR',
		'datePublished'    => $publicado,
		'dateModified'     => $modificado,
		'author'           => array( '@id' => $casa . '#lucas' ),
		'publisher'        => array( '@id' => $casa . '#organization' ),
		'about'            => array( '@id' => $url . '#parceiro' ),
		'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
		'isPartOf'         => array( '@id' => $url . '#webpage' ),
	);
	if ( $capa ) {
		$grafo[] = array(
			'@type'              => 'ImageObject',
			'@id'                => $url . '#capa',
			'url'                => $capa[0],
			'contentUrl'         => $capa[0],
			'width'              => $capa[1],
			'height'             => $capa[2],
			'encodingFormat'     => 'image/webp',
			'caption'            => $capa_alt,
			'inLanguage'         => 'pt-BR',
			'creditText'         => 'Marketfacil',
			'copyrightNotice'    => '© Marketfacil',
			'creator'            => array( '@id' => $casa . '#organization' ),
			'license'            => $casa . 'termos-de-uso/',
			'acquireLicensePage' => $casa . 'contato/',
		);
		$pagina['primaryImageOfPage'] = array( '@id' => $url . '#capa' );
		$pagina['image']              = array( '@id' => $url . '#capa' );
		$artigo['image']              = array( '@id' => $url . '#capa' );
	}
	$grafo[] = $pagina;
	$grafo[] = $artigo;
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
			array( '@type' => 'ListItem', 'position' => 2, 'name' => 'Análises', 'item' => $hub_url ),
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
			'og_imagem'  => ( $capa && $capa[1] >= 600 ) ? $capa[0] : mf_cupons_og_padrao(),
			'og_alt'     => ( $capa && $capa[1] >= 600 ) ? $capa_alt : '',
			'og_largura' => ( $capa && $capa[1] >= 600 ) ? $capa[1] : 0,
			'og_altura'  => ( $capa && $capa[1] >= 600 ) ? $capa[2] : 0,
			'modificado' => $modificado,
			'json_ld'    => array(
				'@context' => 'https://schema.org',
				'@graph'   => $grafo,
			),
		)
	);

	$o .= '<main class="mf-w"><article class="mf-art">';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › <a href="' . esc_url( $hub_url ) . '">Análises</a> › ' . esc_html( $parceiro ) . '</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';
	$o .= '<p class="mf-meta"><span>' . mf_cupons_svg( 'relogio' ) . 'Por <a href="' . esc_url( home_url( '/quem-somos/' ) ) . '">Lucas Sertori</a></span><span>Atualizado em ' . mf_cupons_time( get_post_modified_time( 'Y-m-d', false, $post ) ) . '</span>';
	if ( $conferido ) {
		$o .= '<span>' . mf_cupons_svg( 'escudo' ) . 'Dados conferidos em ' . mf_cupons_time( $conferido ) . '</span>';
	}
	$o .= '</p>';
	// Aviso de parceria visível logo no começo.
	$o .= '<p class="mf-disc"><strong>A Marketfacil é parceira ' . $de . ' ' . esc_html( $parceiro ) . ' e pode receber comissão</strong> se você ' . ( $servico ? 'contratar' : 'assinar' ) . ' pela nossa indicação' . ( $codigo ? ' ou usar o nosso cupom' : '' ) . '. O preço para você não muda. Os pontos fracos estão nesta página do mesmo jeito que os fortes.</p>';
	if ( $resposta ) {
		$o .= '<div class="mf-tldr"><strong>Resposta curta</strong>' . mf_cupons_texto( $resposta ) . '</div>';
	}
	if ( $resumo ) {
		$o .= '<h2>Ficha rápida</h2><div class="mf-card"><table><tbody>';
		foreach ( $resumo as $linha ) {
			if ( is_array( $linha ) && count( $linha ) >= 2 ) {
				$o .= '<tr><th scope="row">' . esc_html( $linha[0] ) . '</th><td>' . mf_cupons_texto( $linha[1] ) . '</td></tr>';
			}
		}
		$o .= '</tbody></table></div>';
	}

	// Corpo: HTML do editor, sem os filtros do tema (nada de wptexturize), limpo com wp_kses_post.
	$ctx = array(
		'depoimentos' => mf_cupons_campo( $id, 'mf_depoimentos' ),
		'imagens'     => $imagens,
		'cta'         => $cta,
		'cupom'       => $cupom,
		'parceiro'    => $parceiro,
	);
	$o .= mf_cupons_marcas_analise( wp_kses_post( (string) $post->post_content ), $ctx );

	if ( $faq ) {
		$o .= '<h2>Perguntas frequentes</h2><div class="mf-faq">';
		foreach ( $faq as $item ) {
			if ( ! empty( $item['p'] ) && ! empty( $item['r'] ) ) {
				$o .= '<details><summary>' . esc_html( $item['p'] ) . '</summary><p>' . mf_cupons_texto( $item['r'] ) . '</p></details>';
			}
		}
		$o .= '</div>';
	}

	$o .= '<h2>Quem escreve e histórico</h2><section class="mf-card mf-autor" aria-label="Autoria"><span class="mf-av" aria-hidden="true">LS</span><div>';
	$o .= '<p>Por <strong>Lucas Sertori</strong>, da <a href="' . esc_url( home_url( '/quem-somos/' ) ) . '">Marketfacil</a>. A Marketfacil ensina a vender no Mercado Livre e na Shopee. É parceira ' . $de . ' ' . esc_html( $parceiro ) . '.</p>';
	$o .= '<p class="mf-meta"><span>' . mf_cupons_svg( 'relogio' ) . 'Publicado em ' . mf_cupons_time( get_post_time( 'Y-m-d', false, $post ) ) . '</span><span>Atualizado em ' . mf_cupons_time( get_post_modified_time( 'Y-m-d', false, $post ) ) . '</span></p>';
	if ( $historico ) {
		$o .= '<ul>';
		foreach ( $historico as $item ) {
			if ( ! empty( $item['texto'] ) ) {
				$o .= '<li>' . ( ! empty( $item['data'] ) ? '<strong>' . esc_html( mf_cupons_data_br( $item['data'] ) ) . ':</strong> ' : '' ) . mf_cupons_texto( $item['texto'] ) . '</li>';
			}
		}
		$o .= '</ul>';
	}
	$o .= '</div></section>';

	$o .= '<p class="mf-links-hub">';
	if ( $cupom ) {
		$o .= '<a href="' . esc_url( get_permalink( $cupom ) ) . '">' . esc_html( mf_cupons_h1( $cupom->ID ) ) . '</a>';
	}
	$o .= '<a href="' . esc_url( $hub_url ) . '">Outras análises</a><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Todos os cupons</a></p>';
	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</article></main>' . mf_cupons_rodape();
	if ( $codigo ) {
		$o .= mf_cupons_script_copiar();
	}
	return $o . '</body></html>';
}

function mf_cupons_html_hub_analises() {
	$casa      = home_url( '/' );
	$url       = home_url( '/analises/' );
	$posts     = mf_cupons_lista( 'analise' );
	list( $ultimo, $modificado ) = mf_cupons_datas( $posts );
	$titulo    = mf_cupons_com_sufixo( 'Análises: ferramentas para vendedores' );
	$h1        = 'Análises de ferramentas e serviços para quem vende em marketplace';
	$descricao = 'É confiável? Vale a pena? Análises das ferramentas e serviços que a Marketfacil indica, com Reclame Aqui, preço, prós e contras e para quem não vale, sempre com fonte e data.';

	$o  = mf_cupons_head(
		array(
			'titulo'     => $titulo,
			'descricao'  => $descricao,
			'url'        => $url,
			'indexar'    => true,
			'og_tipo'    => 'website',
			'og_imagem'  => mf_cupons_og_padrao(),
			'modificado' => $modificado,
			'json_ld'    => mf_cupons_hub_grafo( $url, $h1, $descricao, $posts, 'Análises', $modificado ),
		)
	);
	$o .= '<main class="mf-w">';
	$o .= '<nav class="mf-bc" aria-label="Trilha"><a href="' . esc_url( $casa ) . '">Início</a> › Análises</nav>';
	$o .= '<h1>' . esc_html( $h1 ) . '</h1>';
	$o .= '<p class="mf-lead" style="margin-top:0">Antes de assinar uma ferramenta ou contratar um serviço, a dúvida é se ele é confiável e se vale o preço. Aqui a Marketfacil responde com o que dá para conferir: Reclame Aqui, registro da empresa, preço, prós e contras, e para quem não serve. Somos parceiros dessas empresas e dizemos isso em cada página.</p>';
	if ( $posts ) {
		$o .= '<h2>Análises publicadas</h2>' . mf_cupons_html_lista_analises( $posts );
	}
	$o .= '<p class="mf-links-hub"><a href="' . esc_url( home_url( '/cupons/' ) ) . '">Ver os cupons</a><a href="' . esc_url( home_url( '/parceiros/' ) ) . '">Ver os serviços que indicamos</a></p>';
	$o .= '<p class="mf-aviso">' . mf_cupons_texto( mf_cupons_aviso_afiliado() ) . '</p>';
	$o .= '</main>' . mf_cupons_rodape() . '</body></html>';
	return $o;
}
