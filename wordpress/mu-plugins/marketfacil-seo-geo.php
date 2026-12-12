<?php
/**
 * Plugin Name: Marketfacil SEO e GEO (lotes 1, 2 e 3)
 * Description: /llms.txt em pt-BR; H1 da home com texto e schema da home como CollectionPage com Organization (sem Article); página do curso IA Fácil em /cursos/ia-facil/ com Course, FAQPage e BreadcrumbList, no mesmo modelo de /cursos/ads-facil/. Lote 2: guias e comparativos em /guias/ (Article, ItemList, FAQPage, BreadcrumbList) e blocos que ligam cupons e análises a eles. Lote 3: mais 8 guias em /guias/ (preço e uso da JoomPulse, mais vendidos, vendas do concorrente, JoomPro, fornecedor da China, preço do Olist Tiny e curso de Mercado Livre Ads) e o hub /guias/ por assunto.
 * Version: 1.2.0
 * Author: Marketfacil
 * Requires PHP: 7.4
 * License: Proprietário
 *
 * Deploy: copiar este arquivo e a pasta marketfacil-seo-geo/ (com o llms.txt) para wp-content/mu-plugins/.
 * Não edita o tema, o Rank Math nem os plugins Marketfacil Cupons e Marketfacil Cursos.
 * Desfazer: apagar o arquivo e a pasta e limpar o cache do LiteSpeed.
 *
 * A página do IA Fácil usa a moldura do plugin Marketfacil Cursos (funções mfcs_*). Sem esse plugin
 * ativo, ou sem a página "ia-facil" (filha de "cursos") publicada no WordPress, nada muda.
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'MFSG_VERSION' ) ) {
	return;
}
define( 'MFSG_VERSION', '1.2.0' );

/* ------------------------------------------------------------------ */
/* 1. /llms.txt                                                        */
/* ------------------------------------------------------------------ */

/** Arquivo servido em /llms.txt. Para mudar o texto, edite o arquivo, sem mexer em código. */
function mfsg_llms_arquivo() {
	return apply_filters( 'mfsg_llms_arquivo', __DIR__ . '/marketfacil-seo-geo/llms.txt' );
}

/**
 * Responde /llms.txt antes do WordPress montar a página. Se existir um llms.txt na raiz do site,
 * o servidor entrega o arquivo estático e este código nem roda.
 */
add_action( 'init', 'mfsg_servir_llms', 1 );
function mfsg_servir_llms() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- só comparado com um caminho fixo.
	$caminho = (string) wp_parse_url( $uri, PHP_URL_PATH );
	if ( '/llms.txt' !== $caminho ) {
		return;
	}
	$arquivo = mfsg_llms_arquivo();
	if ( ! is_readable( $arquivo ) ) {
		return;
	}
	if ( ! headers_sent() ) {
		status_header( 200 );
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		header( 'Cache-Control: public, max-age=3600' );
		header( 'Last-Modified: ' . gmdate( 'D, d M Y H:i:s', (int) filemtime( $arquivo ) ) . ' GMT' );
	}
	if ( 'HEAD' !== ( isset( $_SERVER['REQUEST_METHOD'] ) ? $_SERVER['REQUEST_METHOD'] : 'GET' ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		readfile( $arquivo ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	exit;
}

/* ------------------------------------------------------------------ */
/* 2. Home: H1 com texto e schema CollectionPage + Organization         */
/* ------------------------------------------------------------------ */

/** Texto do H1 da home: o mesmo assunto do title, sem o nome repetido no fim. */
function mfsg_h1_home() {
	return apply_filters( 'mfsg_h1_home', 'Marketfacil: app, cursos e cupons para Mercado Livre e Shopee' );
}

function mfsg_eh_home() {
	return ! is_admin() && is_front_page() && 'page' === get_option( 'show_on_front' );
}

/**
 * A home é a página 15, com título vazio, e o tema Zento imprime o título dentro do H1.
 * Dá texto ao título só no H1 do conteúdo principal da home (não mexe no menu, no title nem no admin).
 */
add_filter( 'the_title', 'mfsg_titulo_home', 10, 2 );
function mfsg_titulo_home( $titulo, $id = 0 ) {
	if ( '' !== trim( (string) $titulo ) || ! mfsg_eh_home() || ! in_the_loop() || ! is_main_query() ) {
		return $titulo;
	}
	if ( (int) $id !== (int) get_option( 'page_on_front' ) ) {
		return $titulo;
	}
	return esc_html( mfsg_h1_home() );
}

/**
 * Rede de segurança: se o tema imprimir o H1 fora do loop, o H1 continua vazio. Nesse caso,
 * troca só o H1 vazio exato do tema na saída da home. Não toca em nenhum outro H1.
 */
add_action( 'template_redirect', 'mfsg_buffer_home', 1 );
function mfsg_buffer_home() {
	if ( mfsg_eh_home() && ! is_feed() && ! is_preview() ) {
		ob_start( 'mfsg_h1_vazio' );
	}
}

function mfsg_h1_vazio( $html ) {
	$vazio = '<h1 class="title ularge textcenter bordered"></h1>';
	if ( false === strpos( $html, $vazio ) ) {
		return $html;
	}
	$cheio = '<h1 class="title ularge textcenter bordered">' . esc_html( mfsg_h1_home() ) . '</h1>';
	$pos   = strpos( $html, $vazio );
	return substr_replace( $html, $cheio, $pos, strlen( $vazio ) );
}

/** Perfis oficiais da Marketfacil (os mesmos do plugin Marketfacil Cursos e do rodapé do site). */
function mfsg_sameas_org() {
	return array(
		'https://www.youtube.com/@market-facil',
		'https://www.instagram.com/market.facil/',
		'https://www.tiktok.com/@marketfacil',
		'https://www.facebook.com/market.facill',
		'https://www.linkedin.com/company/83479626/',
	);
}

/** Seções da home que viram a ItemList do CollectionPage. Só URLs que existem e respondem 200. */
function mfsg_secoes_home() {
	return array(
		array( 'Cupons de desconto para quem vende no Mercado Livre e na Shopee', home_url( '/cupons/' ) ),
		array( 'Cursos da Marketfacil: Ads Fácil e IA Fácil', home_url( '/cursos/' ) ),
		array( 'Parceiros que a Marketfacil indica', home_url( '/parceiros/' ) ),
		array( 'Análises de ferramentas e serviços', home_url( '/analises/' ) ),
		array( 'Calculadora de preços Mercado Livre', home_url( '/calculadoras/calculadora-de-precos-mercado-livre/' ) ),
		array( 'Calculadora de preços Shopee', home_url( '/calculadoras/calculadora-de-precos-shopee/' ) ),
		array( 'App Marketfacil', 'https://app.marketfacil.com.br/' ),
	);
}

function mfsg_tem_tipo( $entidade, $tipo ) {
	if ( ! is_array( $entidade ) || ! isset( $entidade['@type'] ) ) {
		return false;
	}
	return in_array( $tipo, (array) $entidade['@type'], true );
}

/**
 * Schema da home no Rank Math: tira o Article (a home não é um artigo), marca a página como
 * CollectionPage com a lista das seções e completa a Organization com logo e perfis oficiais.
 * O VideoObject da calculadora da Shopee fica como está.
 */
add_filter( 'rank_math/json_ld', 'mfsg_schema_home', 999, 2 );
function mfsg_schema_home( $dados, $jsonld = null ) {
	if ( ! is_array( $dados ) || ! mfsg_eh_home() ) {
		return $dados;
	}
	$casa = trailingslashit( home_url( '/' ) );
	foreach ( $dados as $chave => $e ) {
		if ( mfsg_tem_tipo( $e, 'Article' ) || mfsg_tem_tipo( $e, 'BlogPosting' ) || mfsg_tem_tipo( $e, 'NewsArticle' ) ) {
			unset( $dados[ $chave ] );
			continue;
		}
		if ( mfsg_tem_tipo( $e, 'WebPage' ) ) {
			$itens = array();
			foreach ( mfsg_secoes_home() as $i => $s ) {
				$itens[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $s[0], 'url' => $s[1] );
			}
			$e['@type']      = 'CollectionPage';
			$e['about']      = array( '@id' => $casa . '#organization' );
			$e['publisher']  = array( '@id' => $casa . '#organization' );
			$e['mainEntity'] = array( '@type' => 'ItemList', 'name' => 'O que tem na Marketfacil', 'itemListElement' => $itens );
			$desc = function_exists( 'get_post_meta' ) ? (string) get_post_meta( (int) get_option( 'page_on_front' ), 'rank_math_description', true ) : '';
			if ( '' !== trim( $desc ) && false === strpos( $desc, '%' ) ) {
				$e['description'] = $desc;
			}
			$dados[ $chave ] = $e;
			continue;
		}
		if ( mfsg_tem_tipo( $e, 'Organization' ) ) {
			$e['sameAs'] = array_values( array_unique( array_merge( isset( $e['sameAs'] ) ? (array) $e['sameAs'] : array(), mfsg_sameas_org() ) ) );
			$e['logo']   = array(
				'@type'      => 'ImageObject',
				'@id'        => $casa . '#logo',
				'url'        => 'https://marketfacil.com.br/wp-content/uploads/2024/02/favicon-marketfacil-300x300.webp',
				'contentUrl' => 'https://marketfacil.com.br/wp-content/uploads/2024/02/favicon-marketfacil-300x300.webp',
				'width'      => 300,
				'height'     => 300,
				'caption'    => 'Marketfacil',
			);
			if ( empty( $e['description'] ) ) {
				$e['description'] = 'Site, app e cursos para quem vende no Mercado Livre e na Shopee, com cupons de ferramentas parceiras e calculadoras de preço.';
			}
			$dados[ $chave ] = $e;
		}
	}
	return $dados;
}

/* ------------------------------------------------------------------ */
/* 3. Página do curso IA Fácil: /cursos/ia-facil/                        */
/* ------------------------------------------------------------------ */

/** Data em que os dados abaixo foram lidos na página oficial do IA Fácil. */
define( 'MFSG_IA_CONFERIDO', '2026-12-11' );

/** Página oficial de venda (GreatPages; o checkout é na Hotmart). */
function mfsg_ia_lp() {
	return 'https://lp.marketfacil.com.br/ia-facil';
}

/** Preço da página oficial. A rotina semanal desliga o preço se ele sumir da página oficial. */
function mfsg_ia_preco() {
	return array(
		'avista'    => 'R$ 697',
		'valor'     => '697.00',
		'parcelado' => '12x de R$ 72,09',
		'total'     => 'R$ 865,08',
		'marcas'    => array( '697', '72,09' ),
	);
}

function mfsg_ia_preco_ok() {
	return '0' !== (string) get_option( 'mfsg_ia_preco_ok', '1' );
}

function mfsg_ia_conferido() {
	$d = (string) get_option( 'mfsg_ia_preco_conferido', '' );
	return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $d ) ? $d : MFSG_IA_CONFERIDO;
}

/** Os 11 módulos, com os nomes das aulas como estão na página oficial em 11/12/2026. */
function mfsg_ia_modulos() {
	return array(
		array( 'n' => '01', 't' => 'A guerra do olhar', 'q' => '9 aulas', 'a' => array( 'Apresentação do curso', 'Bem-vindo à economia da atenção', 'O detalhe que muda tudo', 'O custo da imagem ruim: carrinhos abandonados, falta de confiança e devoluções', 'Quais IAs utilizamos e como encontrar as melhores', 'Estrutura de prompt: tópicos', 'Estrutura de prompt: Markdown', 'Estrutura de prompt: JSON', 'Prompts do curso' ) ),
		array( 'n' => '02', 't' => 'Imagem principal com IA que gera cliques', 'q' => '10 aulas', 'a' => array( 'Foto pro em 1 clique: do celular à IA', 'Cores que vendem: escolha a paleta do seu nicho', 'Contraste que destaca seu produto na vitrine', 'Cenário perfeito: ambientação de produto com IA', 'Ângulos de foto que mais vendem no marketplace', 'Simule câmeras profissionais com IA', 'Na prática: ângulos que convertem por categoria', 'Composição de imagem: modelos prontos para copiar', 'Crie sua composição: do esboço à imagem final', 'Teste A/B: descubra qual imagem vende mais' ) ),
		array( 'n' => '03', 't' => 'Carrossel de vendas com IA', 'q' => '6 aulas', 'a' => array( 'Quebre objeções com 1 imagem de IA', 'Análise real de imagem anti-objeção', 'Lifestyle com IA: cenários que vendem', 'Antes e depois com IA', 'Resolução e textura que passam confiança', 'Zoom inteligente no detalhe que vende' ) ),
		array( 'n' => '04', 't' => 'Vídeos práticos para vender', 'q' => '9 aulas', 'a' => array( 'IAs de vídeo para e-commerce', 'Tipos de vídeo com IA', 'Gerando vídeos de produtos com IA', 'Vídeos com avatares em massa', 'Vídeos UGC automatizados', 'Criando vídeos a partir de fotos', 'Vídeos com modelos realistas', 'Criando vídeo com Motion Control, parte 1', 'Criando vídeo com Motion Control, parte 2' ) ),
		array( 'n' => '05', 't' => 'Estratégias por nicho', 'q' => '5 aulas', 'a' => array( 'Moda e vestuário', 'Autopeças e eletrônicos', 'Utilidades e decoração', 'Beleza e cosméticos', 'Kits' ) ),
		array( 'n' => '06', 't' => 'Criação de agentes', 'q' => '5 aulas', 'a' => array( 'Como criar seu próprio agente de IA (2 aulas)', 'Prompt injection', 'Mais 2 aulas, liberadas 7 dias depois da compra' ) ),
		array( 'n' => '07', 't' => 'Ajustando suas imagens', 'q' => '3 aulas', 'a' => array( 'Ajustes finos de texto e cores em imagens criadas com IA', 'Restaurando o produto depois de uma alucinação da IA', 'Site para remover marca d\'água (texto)' ) ),
		array( 'n' => '08', 't' => 'Ajustando seus vídeos', 'q' => '1 aula', 'a' => array( 'Editando seus vídeos no CapCut' ) ),
		array( 'n' => '09', 't' => 'Melhorias para marketplaces', 'q' => '5 aulas', 'a' => array( 'Tamanhos de imagens', 'Imagens com fundo e texto na capa do Mercado Livre', 'Usando a IA para montar imagens de kits', 'Melhorando as imagens de um anúncio com IA', 'Fugindo da comparação de preços' ) ),
		array( 'n' => '10', 't' => 'IA para desenvolver e automatizar', 'q' => '11 aulas', 'a' => array( 'Páginas com IA na prática', 'O que é API e como páginas se falam', 'Token, API key e como ler documentação', 'Interface de desenvolvimento com agentes de IA', 'Mais 7 aulas, liberadas 7 dias depois da compra' ) ),
		array( 'n' => 'B', 't' => 'Bônus: agentes prontos para marketplace', 'q' => '11 aulas', 'a' => array( 'Como usar os agentes de IA', 'Foto com quebra de objeção (3 a 4 objeções)', 'Gerador de 4 fotos de capa', 'Mais 8 agentes, liberados 7 dias depois da compra' ) ),
	);
}

/** Perguntas da página. As respostas repetem o que está na página oficial do IA Fácil. */
function mfsg_ia_faq() {
	$p     = mfsg_ia_preco();
	$preco = mfsg_ia_preco_ok()
		? 'Na página oficial, conferida em ' . mfcs_data_br( mfsg_ia_conferido() ) . ', o IA Fácil é um plano anual de ' . $p['avista'] . ' à vista ou ' . $p['parcelado'] . ' no cartão (total ' . $p['total'] . '), no Pix, no boleto ou no cartão. Depois de 12 meses o plano renova pelo mesmo valor; dá para cancelar a renovação na Hotmart quando quiser.'
		: 'O preço está na página oficial do IA Fácil. É um plano anual pela Hotmart, que renova pelo mesmo valor; dá para cancelar a renovação quando quiser.';
	return array(
		array( 'p' => 'O que é o IA Fácil?', 'r' => 'É o curso de IA da Marketfacil para quem vende no Mercado Livre. São 75 aulas e materiais em 11 módulos, contando o bônus: foto principal, carrossel e vídeo do produto com IA, a partir da foto do celular, e, para quem quiser, automações com o Mercado Livre.' ),
		array( 'p' => 'Quanto custa o IA Fácil?', 'r' => $preco ),
		array( 'p' => 'Quanto vou gastar com as ferramentas de IA?', 'r' => 'As ferramentas não estão no preço do curso. Dá para começar no Gemini, no plano grátis. As pagas mais usadas nas aulas são o Google AI Pro (R$ 96,99 por mês) e o ChatGPT Plus (R$ 99,90 por mês), valores de 11/11/2026 informados na página oficial; não precisa das duas.' ),
		array( 'p' => 'Não sei nada de IA. Consigo?', 'r' => 'Sim. O curso começa pela escolha das ferramentas e pela estrutura de prompt, e você recebe os prompts do curso para copiar e adaptar. Se você só quer foto e vídeo, 8 dos 11 módulos são de imagem, vídeo e marketplace, sem programação.' ),
		array( 'p' => 'Preciso de estúdio, câmera ou fotógrafo?', 'r' => 'Não. O ponto de partida é a foto do celular.' ),
		array( 'p' => 'O curso serve para a Shopee?', 'r' => 'A parte de foto, carrossel e vídeo vale para qualquer marketplace. As medidas e regras de imagem (módulo 09) e as automações (módulo 10) são mostradas no Mercado Livre.' ),
		array( 'p' => 'O Mercado Livre pune foto feita com IA?', 'r' => 'O Mercado Livre confere a capa pela regra de cada categoria: fundo, texto e logo. O curso mostra onde conferir a regra da sua categoria e ensina a manter a foto fiel ao produto real.' ),
		array( 'p' => 'Preciso de computador?', 'r' => 'Para assistir, não: a área de membros da Hotmart abre no celular. As ferramentas de imagem e de vídeo têm versão para celular, mas a parte de automação precisa de computador.' ),
		array( 'p' => 'Recebo tudo na hora?', 'r' => '58 das 75 aulas e materiais abrem no dia da compra: imagem, vídeo, as aulas por nicho, as imagens no padrão do Mercado Livre e a primeira parte das automações (aulas 10.1 a 10.4). As outras 17 abrem no 8º dia.' ),
		array( 'p' => 'Já fiz o Ads Fácil. O IA Fácil repete?', 'r' => 'Não. O <a href="' . esc_url( home_url( '/cursos/ads-facil/' ) ) . '">Ads Fácil</a> é sobre o anúncio patrocinado (Mercado Livre Ads). O IA Fácil é sobre o que o comprador vê quando o anúncio aparece: capa, carrossel e vídeo, além das automações.' ),
		array( 'p' => 'Tem garantia?', 'r' => 'Sim, 7 dias pela Hotmart. Dentro do prazo, você pede o reembolso pela própria Hotmart.' ),
		array( 'p' => 'O IA Fácil é oficial do Mercado Livre?', 'r' => 'Não. É um curso independente da Marketfacil, sem vínculo com o Mercado Livre nem com a Shopee.' ),
		array( 'p' => 'O curso garante vendas?', 'r' => 'Não. Foto boa ajuda o clique, mas a venda também depende de preço, estoque, reputação e Ads.' ),
	);
}

/** Breno Cunha não tem página de especialista no site: entra no schema com o nome informado pelo dono (11/12/2026) e o que a página oficial mostra. */
function mfsg_ia_breno_ld( $url ) {
	return array(
		'@type'       => 'Person',
		'@id'         => $url . '#breno',
		'name'        => 'Breno Cunha',
		'description' => 'Instrutor do IA Fácil. No curso, monta na tela as fotos de cada nicho: moda, autopeças e eletrônicos, utilidades e decoração, beleza e kits.',
		'sameAs'      => array( 'https://www.instagram.com/breno.dcunha/' ),
	);
}

function mfsg_ia_curso_ld( $url ) {
	$lucas  = array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' );
	$breno  = array( '@id' => $url . '#breno' );
	$secoes = array();
	foreach ( mfsg_ia_modulos() as $m ) {
		$secoes[] = array( '@type' => 'Syllabus', 'name' => ( 'B' === $m['n'] ? '' : 'Módulo ' . $m['n'] . ': ' ) . $m['t'], 'description' => $m['q'] . '. ' . implode( '; ', $m['a'] ) . '.' );
	}
	$curso = array(
		'@type'               => 'Course',
		'@id'                 => $url . '#curso',
		'name'                => 'IA Fácil',
		'alternateName'       => 'IA Fácil: curso de IA para quem vende no Mercado Livre',
		'description'         => 'Curso de IA da Marketfacil para quem vende no Mercado Livre: foto principal, carrossel e vídeo do produto com IA a partir da foto do celular, agentes de IA e automações com a API do Mercado Livre. 75 aulas e materiais em 11 módulos.',
		'url'                 => $url,
		'inLanguage'          => 'pt-BR',
		'provider'            => array( '@id' => home_url( '/' ) . '#organization' ),
		'creator'             => array( '@id' => home_url( '/' ) . '#organization' ),
		'instructor'          => array( $lucas, $breno ),
		'educationalLevel'    => 'Iniciante',
		'isAccessibleForFree' => false,
		'about'               => array( array( '@type' => 'Thing', 'name' => 'Inteligência artificial' ), array( '@type' => 'Thing', 'name' => 'Fotos de produto para o Mercado Livre' ) ),
		'teaches'             => array( 'Estrutura de prompt', 'Imagem principal com IA', 'Carrossel de imagens que responde objeções', 'Vídeo de produto com IA', 'Edição de vídeo no CapCut', 'Regras de imagem do Mercado Livre', 'Criação de agentes de IA', 'Automações com a API do Mercado Livre' ),
		'syllabusSections'    => $secoes,
		'hasCourseInstance'   => array(
			array(
				'@type'       => 'CourseInstance',
				'courseMode'  => 'Online',
				'inLanguage'  => 'pt-BR',
				'instructor'  => array( $lucas, $breno ),
				'description' => 'Aulas gravadas na área de membros da Hotmart, no seu ritmo, com canal de suporte e grupo de WhatsApp dos alunos. 58 das 75 aulas e materiais abrem no dia da compra; as outras 17, no 8º dia.',
			),
		),
		'image'               => mfcs_og_padrao(),
	);
	if ( mfsg_ia_preco_ok() ) {
		$curso['offers'] = array(
			array(
				'@type'         => 'Offer',
				'category'      => 'Paid',
				'price'         => mfsg_ia_preco()['valor'],
				'priceCurrency' => 'BRL',
				'availability'  => 'https://schema.org/InStock',
				'url'           => mfsg_ia_lp(),
				'validFrom'     => mfsg_ia_conferido(),
				'seller'        => array( '@id' => home_url( '/' ) . '#organization' ),
			),
		);
	}
	return $curso;
}

function mfsg_ia_html( $post ) {
	$url    = get_permalink( $post );
	$mod    = get_post_modified_time( 'c', true, $post );
	$ok     = mfsg_ia_preco_ok();
	$p      = mfsg_ia_preco();
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Cursos', home_url( '/cursos/' ) ), array( 'IA Fácil', $url ) );
	$faq    = mfsg_ia_faq();
	$titulo = 'IA Fácil: curso de foto, vídeo e IA para o Mercado Livre | Marketfacil';
	$desc   = 'Curso de IA da Marketfacil para o Mercado Livre: foto principal, carrossel e vídeo do produto com IA, e automações. 75 aulas, com Lucas Sertori e Breno Cunha.';

	$grafo = array_merge(
		mfcs_org(),
		array(
			mfcs_pessoa_ld( 'lucas-sertori' ),
			mfsg_ia_breno_ld( $url ),
			mfsg_ia_curso_ld( $url ),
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
			),
			mfcs_trilha_ld( $url, $trilha ),
			mfcs_faq_ld( $url, $faq ),
		)
	);

	$lucas = '<a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a>';
	$breno = '<a href="https://www.instagram.com/breno.dcunha/">Breno Cunha (@breno.dcunha)</a>';

	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'website', 'og_imagem' => mfcs_og_padrao(), 'modificado' => $mod, 'grafo' => $grafo ) );
	$o .= '<main class="mf-w">' . mfcs_trilha_html( $trilha );
	$o .= '<h1>IA Fácil: curso de foto, vídeo e IA para vender no Mercado Livre</h1>';
	$o .= '<p class="mf-lead">O <strong>IA Fácil</strong> é o curso de IA da Marketfacil para quem vende no Mercado Livre, com ' . $lucas . ' e ' . $breno . '. Você parte da foto do celular e chega à foto principal, ao carrossel e ao vídeo do produto. Quem quiser ir além aprende a tirar a IA do chat para automatizar tarefas com o Mercado Livre. São 75 aulas e materiais em 11 módulos, contando o bônus.';
	$o .= $ok ? ' É um plano anual de ' . esc_html( $p['avista'] ) . ' à vista ou ' . esc_html( $p['parcelado'] ) . ', com 7 dias de garantia pela Hotmart.</p>' : ' É um plano anual pela Hotmart, com 7 dias de garantia.</p>';

	$o .= '<div class="mfcs-hero" style="margin-top:24px"><ul class="mfcs-num"><li>11 módulos</li><li>75 aulas e materiais</li><li>58 abrem no dia da compra</li><li>Plano anual</li><li>7 dias de garantia</li></ul>';
	if ( $ok ) {
		$o .= '<p class="mfcs-preco">' . esc_html( $p['avista'] ) . ' à vista, por ano<small>ou ' . esc_html( $p['parcelado'] ) . ' no cartão (total ' . esc_html( $p['total'] ) . '). Depois de 12 meses renova pelo mesmo valor; cancele a renovação na Hotmart quando quiser. Preço da página oficial, conferido em ' . mfcs_time( mfsg_ia_conferido() ) . '.</small></p>';
	}
	$o .= '<a class="mf-ir" href="' . esc_url( mfsg_ia_lp() ) . '">Ver a página oficial do IA Fácil ' . mfcs_svg( 'seta' ) . '</a>';
	$o .= '<p class="mf-nota">A compra é feita pela Hotmart, na página oficial do curso. O IA Fácil é um curso independente, sem vínculo com o Mercado Livre nem com a Shopee. As ferramentas de IA não estão no preço.</p></div>';

	$o .= '<h2>Resumo do curso</h2><div class="mf-card"><table><tbody>';
	$linhas = array(
		'Curso'       => 'IA Fácil, da Marketfacil',
		'Assunto'     => 'Foto principal, carrossel e vídeo do produto com IA para o Mercado Livre, agentes de IA e automações',
		'Quem ensina' => $lucas . ', cofundador da Marketfacil, e ' . $breno,
		'Formato'     => 'Aulas gravadas na área de membros da Hotmart',
		'Conteúdo'    => '11 módulos, 75 aulas e materiais. 58 abrem no dia da compra; as outras 17, no 8º dia',
		'Suporte'     => 'Canal de suporte na área de membros e grupo de WhatsApp dos alunos',
		'Ferramentas' => 'Não estão no preço. Dá para começar no Gemini grátis',
		'Acesso'      => 'Plano anual: renova pelo mesmo valor depois de 12 meses, com cancelamento da renovação na Hotmart',
		'Garantia'    => '7 dias, pela Hotmart',
	);
	if ( $ok ) {
		$linhas['Preço'] = esc_html( $p['avista'] . ' à vista por ano ou ' . $p['parcelado'] . ' (total ' . $p['total'] . ')' );
	}
	foreach ( $linhas as $k => $v ) {
		$o .= '<tr><th scope="row">' . esc_html( $k ) . '</th><td>' . wp_kses( $v, array( 'a' => array( 'href' => true ) ) ) . '</td></tr>';
	}
	$o .= '</tbody></table></div>';

	$o .= '<h2>O que você aprende</h2><ol class="mf-passos">';
	$o .= '<li><strong>Pedir certo para a IA.</strong> Qual IA usar em cada tarefa e a estrutura de prompt, com os prompts do curso para copiar (módulo 01).</li>';
	$o .= '<li><strong>Foto principal e carrossel.</strong> Da foto do celular à capa que chama atenção na busca e às imagens que respondem a dúvida do comprador (módulos 02 e 03).</li>';
	$o .= '<li><strong>Vídeo do produto.</strong> Vídeos a partir da foto, no estilo UGC, com edição no CapCut (módulos 04 e 08).</li>';
	$o .= '<li><strong>Corrigir e publicar no padrão do Mercado Livre.</strong> Recuperar o produto quando a IA muda um detalhe e seguir os tamanhos e regras de imagem (módulos 07 e 09).</li>';
	$o .= '<li><strong>Ir além do chat, se quiser.</strong> Criar seu agente de IA e montar automações com a API do Mercado Livre, sem saber programar (módulos 06 e 10).</li></ol>';

	$o .= '<h2>Módulos e aulas</h2><p>Os nomes abaixo são os da página oficial do curso em ' . mfcs_time( MFSG_IA_CONFERIDO ) . ', na ordem da área de membros. As aulas que abrem 7 dias depois da compra aparecem só no total.</p><div class="mfcs-mod">';
	foreach ( mfsg_ia_modulos() as $i => $m ) {
		$o .= '<details' . ( 0 === $i ? ' open' : '' ) . '><summary><b>' . esc_html( $m['n'] ) . '</b><span>' . esc_html( $m['t'] ) . '<small>' . esc_html( $m['q'] ) . '</small></span></summary><ol>';
		foreach ( $m['a'] as $aula ) {
			$o .= '<li>' . esc_html( $aula ) . '</li>';
		}
		$o .= '</ol></details>';
	}
	$o .= '</div>';

	$o .= '<h2>Para quem é o IA Fácil</h2>' . mfcs_li( array(
		'Vende no Mercado Livre, na Shopee ou em loja própria e tira as fotos do produto sozinho.',
		'Quer uma foto principal que chame atenção na busca, sem pagar estúdio a cada produto novo.',
		'Quer transformar fotos em vídeo e em carrossel que responde a dúvida do comprador.',
		'Nunca usou IA para isso e quer começar do zero, com os prompts do curso.',
		'Já usa o ChatGPT e quer levar a IA para fora do chat, até ela ler os dados da sua conta do Mercado Livre.',
	) );
	$o .= '<h3>Ainda não é para você se</h3>' . mfcs_li( array(
		'Quer uma automação pronta, instalada por outra pessoa: o curso ensina você a montar a sua.',
		'Não tem nenhuma foto do produto: a IA parte da sua foto de celular, ela não inventa o produto.',
		'Já tem fotógrafo e designer e já automatiza a conta pela API: a automação começa do básico.',
		'Espera venda garantida: foto boa ajuda o clique, mas a venda também depende de preço, estoque, reputação e Ads.',
	), 'mf-li mf-nao' );

	$o .= '<h2>Quem ensina</h2>' . mfcs_caixa_pessoa( 'lucas-sertori', 'Professor do IA Fácil' );
	$o .= '<p>No IA Fácil, o Lucas gravou o módulo de automações com o Mercado Livre. O ' . $breno . ' é o instrutor que monta na tela as fotos de cada nicho: moda, autopeças e eletrônicos, utilidades e decoração, beleza e kits.</p>';

	$o .= '<h2>Quanto custa, de verdade</h2>';
	$o .= $ok
		? '<p>O curso é um plano anual: ' . esc_html( $p['avista'] ) . ' à vista (Pix, boleto ou 1x no cartão) ou ' . esc_html( $p['parcelado'] ) . ' no cartão, total de ' . esc_html( $p['total'] ) . '. Depois de 12 meses, a Hotmart renova pelo mesmo valor da sua compra se você não cancelar; dá para cancelar a renovação a qualquer momento, até no dia da compra.</p>'
		: '<p>O curso é um plano anual pela Hotmart, que renova pelo mesmo valor se você não cancelar. O preço atualizado está na página oficial.</p>';
	$o .= '<p>As ferramentas de IA são à parte. Dá para começar no Gemini grátis; as pagas mais usadas nas aulas são o Google AI Pro (R$ 96,99 por mês) e o ChatGPT Plus (R$ 99,90 por mês), segundo a página oficial em 11/11/2026. Não precisa das duas. Algumas IAs de vídeo cobram créditos, e a aula avisa qual é qual.</p>';

	$o .= '<h2>Perguntas frequentes sobre o IA Fácil</h2>' . mfcs_faq_html( $faq );
	$o .= '<div class="mf-mini"><p><strong>Quer ver as aulas de exemplo e o preço atualizado?</strong> Tudo está na página oficial do curso.</p><a class="mf-ir" href="' . esc_url( mfsg_ia_lp() ) . '">Ir para a página oficial do IA Fácil ' . mfcs_svg( 'seta' ) . '</a></div>';
	$o .= '<p>Veja também o <a href="' . esc_url( home_url( '/cursos/ads-facil/' ) ) . '">Ads Fácil, o curso de Mercado Livre Ads</a> e <a href="' . esc_url( home_url( '/cursos/' ) ) . '">todos os cursos da Marketfacil</a>.</p>';
	$o .= '<p class="mf-meta"><span>' . mfcs_svg( 'relogio' ) . 'Por <a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a></span><span>Atualizado em ' . mfcs_time( get_post_modified_time( 'Y-m-d', false, $post ) ) . '</span></p>';
	$o .= '<p class="mf-aviso">Este curso é da própria Marketfacil. Os dados de módulos, preço, acesso e garantia vêm da página oficial do IA Fácil. O curso não garante resultados: eles variam de pessoa para pessoa e dependem de como cada um aplica o conteúdo. As ferramentas citadas podem exigir contas, assinaturas ou créditos próprios.</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/** A moldura do plugin Marketfacil Cursos está disponível? */
function mfsg_tem_moldura() {
	foreach ( array( 'mfcs_head', 'mfcs_rodape', 'mfcs_org', 'mfcs_pessoa_ld', 'mfcs_caixa_pessoa', 'mfcs_trilha_ld', 'mfcs_trilha_html', 'mfcs_faq_ld', 'mfcs_faq_html', 'mfcs_li', 'mfcs_time', 'mfcs_data_br', 'mfcs_svg', 'mfcs_og_padrao', 'mfcs_enviar' ) as $f ) {
		if ( ! function_exists( $f ) ) {
			return false;
		}
	}
	return true;
}

/** Roda antes do roteador do Marketfacil Cursos (prioridade 98) e só para cursos/ia-facil. */
add_action( 'template_redirect', 'mfsg_renderizar_ia', 97 );
function mfsg_renderizar_ia() {
	if ( is_feed() || is_preview() || ! is_page() || ! mfsg_tem_moldura() ) {
		return;
	}
	$p = get_queried_object();
	if ( ! ( $p instanceof WP_Post ) || 'publish' !== $p->post_status ) {
		return;
	}
	if ( 'cursos/ia-facil' === get_page_uri( $p ) ) {
		mfcs_enviar( mfsg_ia_html( $p ) );
	}
}

/* Rotina semanal (no próprio site): o preço do IA Fácil ainda está na página oficial? */

add_action( 'init', 'mfsg_agendar' );
function mfsg_agendar() {
	if ( ! wp_next_scheduled( 'mfsg_conferir_preco_ia' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'weekly', 'mfsg_conferir_preco_ia' );
	}
}

add_action( 'mfsg_conferir_preco_ia', 'mfsg_conferir_preco_ia' );
/**
 * Lê a página oficial do IA Fácil. Se as marcas do preço sumirem duas vezes seguidas, a página
 * deixa de mostrar preço (e o schema deixa de ter offers) e o admin recebe um e-mail.
 * Quando o preço volta a bater, tudo volta sozinho. Custa 1 pedido HTTP por semana.
 */
function mfsg_conferir_preco_ia() {
	$r = wp_remote_get( mfsg_ia_lp(), array( 'timeout' => 20, 'user-agent' => 'Marketfacil-SEO-GEO/' . MFSG_VERSION ) );
	if ( is_wp_error( $r ) || 200 !== (int) wp_remote_retrieve_response_code( $r ) ) {
		return;
	}
	$html = wp_remote_retrieve_body( $r );
	$bate = true;
	foreach ( mfsg_ia_preco()['marcas'] as $marca ) {
		if ( false === strpos( $html, $marca ) ) {
			$bate = false;
		}
	}
	$antes = mfsg_ia_preco_ok();
	if ( $bate ) {
		update_option( 'mfsg_ia_preco_falhas', 0, false );
		update_option( 'mfsg_ia_preco_conferido', gmdate( 'Y-m-d' ), false );
		update_option( 'mfsg_ia_preco_ok', '1', false );
	} else {
		$f = (int) get_option( 'mfsg_ia_preco_falhas', 0 ) + 1;
		update_option( 'mfsg_ia_preco_falhas', $f, false );
		if ( $f >= 2 ) {
			update_option( 'mfsg_ia_preco_ok', '0', false );
		}
	}
	if ( $antes !== mfsg_ia_preco_ok() ) {
		wp_mail( get_option( 'admin_email' ), '[Marketfacil] Preço do IA Fácil ' . ( mfsg_ia_preco_ok() ? 'voltou a bater' : 'mudou na página oficial' ), mfsg_ia_preco_ok() ? 'A página /cursos/ia-facil/ voltou a mostrar o preço.' : 'A página oficial do IA Fácil não mostra mais ' . implode( ' e ', mfsg_ia_preco()['marcas'] ) . '. A página /cursos/ia-facil/ passou a não mostrar preço. Atualize mfsg_ia_preco() no mu-plugin Marketfacil SEO e GEO.' );
		do_action( 'litespeed_purge_url', home_url( '/cursos/ia-facil/' ) );
	}
}

/* ------------------------------------------------------------------ */
/* 4. Lotes 2 e 3: guias e comparativos em /guias/                    */
/* ------------------------------------------------------------------ */

require_once __DIR__ . '/marketfacil-seo-geo/guias.php';
