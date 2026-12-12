<?php
/**
 * Marketfacil SEO e GEO, lote 2: guias e comparativos em /guias/.
 *
 * Carregado pelo marketfacil-seo-geo.php (seção 4). Usa a mesma moldura da página do IA Fácil
 * (plugin Marketfacil Cursos, funções mfcs_*). Sem a moldura, ou sem as páginas publicadas
 * no WordPress (mãe "guias" e as 4 filhas), nada muda.
 *
 * Também liga as páginas de cupom e de análise de volta para os guias e acrescenta a seção
 * "JoomPro ou Alibaba?" na análise da JoomPro, sem mexer no plugin Marketfacil Cupons.
 *
 * Regras do texto: sem a palavra "link" no que aparece; preço e recurso só com fonte e data;
 * o que não deu para conferir aparece com o marcador "a confirmar" (mfsg_g_pendente) e está
 * listado no PR. Nenhum marcador vai ao ar: o teste do lote 2 falha se houver um.
 */

defined( 'ABSPATH' ) || exit;

/** Data em que preços, planos e recursos dos guias foram lidos nas páginas oficiais. */
define( 'MFSG_GUIAS_CONFERIDO', '2026-12-11' );
/** Data de publicação dos guias (a mesma do lote 2). */
define( 'MFSG_GUIAS_PUBLICADO', '2026-12-11' );

/* Lote 3: mais 8 guias (preço e uso da JoomPulse, mais vendidos, vendas do concorrente, JoomPro,
   fornecedor da China, preço do Olist Tiny e curso de Mercado Livre Ads). */
require_once __DIR__ . '/guias-lote3.php';

/* ------------------------------------------------------------------ */
/* Ajudantes de HTML                                                   */
/* ------------------------------------------------------------------ */

/** Fonte externa: abre em outra aba, sem passar autoridade. */
function mfsg_g_ext( $rotulo, $url ) {
	return '<a href="' . esc_url( $url ) . '" rel="nofollow noopener" target="_blank">' . esc_html( $rotulo ) . '</a>';
}

/** Página do próprio site. */
function mfsg_g_int( $rotulo, $caminho ) {
	return '<a href="' . esc_url( home_url( $caminho ) ) . '">' . esc_html( $rotulo ) . '</a>';
}

/** Marcador visível do que não deu para conferir. */
function mfsg_g_pendente( $texto ) {
	return '<mark class="mfsg-pend" style="background:#FFF4D9;color:#7A4F00">[a confirmar: ' . esc_html( $texto ) . ']</mark>';
}

/** Tabela de comparação. $cab: cabeçalhos; $linhas: a 1ª célula de cada linha vira o th da linha. */
function mfsg_g_tabela( $legenda, $cab, $linhas ) {
	$o = '<div class="mf-card mf-tab"><table><caption class="mf-sr">' . esc_html( $legenda ) . '</caption><thead><tr>';
	foreach ( $cab as $c ) {
		$o .= '<th scope="col">' . esc_html( $c ) . '</th>';
	}
	$o .= '</tr></thead><tbody>';
	foreach ( $linhas as $l ) {
		$o .= '<tr>';
		foreach ( $l as $i => $cel ) {
			$o .= 0 === $i ? '<th scope="row">' . $cel . '</th>' : '<td>' . $cel . '</td>';
		}
		$o .= '</tr>';
	}
	return $o . '</tbody></table></div>';
}

function mfsg_g_fonte( $html ) {
	return '<p class="mf-fonte">' . $html . '</p>';
}

/** Caixa do cupom, sempre apontando para a página do cupom no próprio site (é lá que fica o botão do parceiro). */
function mfsg_g_cupom( $parceiro, $codigo, $beneficio, $caminho ) {
	$o  = '<div class="mf-mini"><p class="mf-rot">Cupom ' . esc_html( $parceiro ) . ' da Marketfacil</p>';
	$o .= '<p><code>' . esc_html( $codigo ) . '</code> ' . $beneficio . '</p>';
	$o .= '<a class="mf-ir" href="' . esc_url( home_url( $caminho ) ) . '">Ver o cupom ' . esc_html( $parceiro ) . ' e como usar ' . mfcs_svg( 'seta' ) . '</a>';
	$o .= '<p class="mf-nota">A Marketfacil é parceira ' . ( 'Bling' === $parceiro ? 'do' : 'da' ) . ' ' . esc_html( $parceiro ) . ' e pode receber comissão se você assinar ou comprar pela indicação.</p></div>';
	return $o;
}

/** CSS só destes guias (o resto vem da moldura do Marketfacil Cursos). */
function mfsg_g_css() {
	return '<style>.mf-tab table{min-width:640px}.mf-tab td,.mf-tab th{padding-right:14px}.mf-tab tbody th{color:var(--tx)}'
		. '.mfsg-perf{list-style:none;margin:0;padding:0;display:grid;gap:12px}.mfsg-perf li{margin:0;padding:16px 18px;background:var(--bx);border:1px solid var(--bd);border-radius:20px;box-shadow:var(--sh)}'
		. '.mfsg-perf strong{display:block;font:800 17px/1.35 var(--ft);color:var(--acd)}.mfsg-perf span{display:block;margin-top:4px}'
		. '.mfsg-src{font-size:14.5px;line-height:1.55;padding-left:20px}.mfsg-src li{margin:6px 0}</style>';
}

/* ------------------------------------------------------------------ */
/* Os guias                                                            */
/* ------------------------------------------------------------------ */

/** Páginas: chave = caminho da página no WordPress (get_page_uri). */
function mfsg_guias() {
	$lote2 = array(
		'guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre' => 'mfsg_guia_pesquisa',
		'guias/alternativas-ao-nubimetrics'                           => 'mfsg_guia_nubimetrics',
		'guias/como-importar-da-china-para-vender-no-mercado-livre'   => 'mfsg_guia_importar',
		'guias/melhor-erp-para-mercado-livre'                         => 'mfsg_guia_erp',
	);
	return function_exists( 'mfsg_guias_lote3' ) ? array_merge( $lote2, mfsg_guias_lote3() ) : $lote2;
}

/** Fontes que vários guias citam. Cada uma: rótulo, URL, data da leitura. */
function mfsg_g_fontes_base() {
	$d = MFSG_GUIAS_CONFERIDO;
	return array(
		'joompulse'   => array( 'Site da JoomPulse (recursos e teste grátis)', 'https://joompulse.com/', $d ),
		'joompulse_p' => array( 'Análise "A JoomPulse é confiável?" da Marketfacil (planos e Reclame Aqui)', home_url( '/analises/joompulse-e-confiavel/' ), '2026-12-09' ),
		'nubi'        => array( 'Site da Nubimetrics', 'https://www.nubimetrics.com/br/', $d ),
		'nubi_ra'     => array( 'Reclame Aqui da Nubimetrics', 'https://www.reclameaqui.com.br/empresa/nubimetrics/', $d ),
		'jaguar'      => array( 'Preços do Jaguar Sheet', 'https://jaguarsheet.com/pt/precos', $d ),
		'avantpro'    => array( 'Site e planos da Avantpro', 'https://avantpro.com.br/', $d ),
		'realtrends'  => array( 'Preços da Real Trends', 'https://www.real-trends.com/br/precos', $d ),
		'tendencias'  => array( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/', $d ),
		'maisvend'    => array( 'Mais vendidos do Mercado Livre', 'https://www.mercadolivre.com.br/mais-vendidos', $d ),
		'joompro'     => array( 'Site da JoomPro (pagamento, prazos, inspeção e desembaraço)', 'https://joom.pro/pt-br', $d ),
		'joompro_a'   => array( 'Análise "A JoomPro é confiável?" da Marketfacil (CNPJ e Reclame Aqui)', home_url( '/analises/joompro-e-confiavel/' ), '2026-12-10' ),
		'alibaba_ta'  => array( 'Alibaba.com, Trade Assurance', 'https://activities.alibaba.com/alibaba/buyer/cp/trade-assurance.php', $d ),
		'radar'       => array( 'Receita Federal, habilitação de pessoa jurídica no Siscomex (Radar)', 'https://www.gov.br/receitafederal/pt-br/assuntos/aduana-e-comercio-exterior/manuais/habilitacao/pessoas/pessoa-juridica', $d ),
		'ml_homolog'  => array( 'Mercado Livre, produtos que dependem de homologação de órgãos do governo', 'https://global-selling.mercadolibre.com/help/1072', $d ),
		'inmetro'     => array( 'Inmetro, avaliação da conformidade', 'https://www.gov.br/inmetro/pt-br/assuntos/avaliacao-da-conformidade', $d ),
		'olist'       => array( 'Planos do ERP da Olist (Olist Tiny)', 'https://olist.com/planos/', $d ),
		'olist_c'     => array( 'Página do cupom Olist Tiny da Marketfacil (condição com o código)', home_url( '/cupons/olist-tiny/' ), '2026-12-10' ),
		'olist_a'     => array( 'Análise "A Olist é confiável?" da Marketfacil (Reclame Aqui)', home_url( '/analises/olist-e-confiavel/' ), '2026-12-10' ),
		'bling'       => array( 'Planos e preços do Bling', 'https://www.bling.com.br/planos-e-precos', $d ),
		'bling_a'     => array( 'Análise "O Bling é confiável?" da Marketfacil (Reclame Aqui)', home_url( '/analises/bling-e-confiavel/' ), '2026-12-10' ),
		'tiny_bling'  => array( 'Guia "Qual o melhor: Tiny ou Bling?" da Marketfacil', home_url( '/martketplaces/qual-o-melhor-tiny-ou-bling/' ), $d ),
	);
}

function mfsg_g_fontes( $chaves ) {
	$base = mfsg_g_fontes_base();
	$out  = array();
	foreach ( $chaves as $c ) {
		$out[] = $base[ $c ];
	}
	return $out;
}

/** 1. Melhor ferramenta de pesquisa de mercado para Mercado Livre. */
function mfsg_guia_pesquisa() {
	$data  = mfcs_time( MFSG_GUIAS_CONFERIDO );
	$tab   = mfsg_g_tabela(
		'Comparativo de ferramentas de pesquisa de mercado para o Mercado Livre',
		array( 'Ferramenta', 'O que faz', 'Onde funciona', 'Preço (fonte e data abaixo)', 'Teste grátis' ),
		array(
			array( 'JoomPulse', 'Pesquisa de produto, concorrentes, categorias e tendências, com busca por imagem e calculadora de margem', 'Mercado Livre e Shopee', 'Plano Diamond a R$ 664/mês no mensal ou R$ 332/mês no anual (09/12/2026). 40% de desconto com o cupom <code>MARKETFACIL40</code>', 'Sim, sem cartão' ),
			array( 'Nubimetrics', 'Módulos de mercado (produtos), concorrência e do seu negócio, e uma versão Enterprise', 'Mercado Livre', 'Não publicado no site. O preço é pedido ao comercial', 'O site tem o botão "Experimente grátis"; a duração não aparece na página' ),
			array( 'Jaguar Sheet', 'Leva as vendas, os anúncios, as promoções e a publicidade da sua conta para o Google Sheets a cada hora', 'Mercado Livre (7 países)', 'R$ 109/mês ou R$ 91/mês no anual (1 conta); R$ 219/mês ou R$ 183/mês no anual (contas ilimitadas)', '14 dias, sem cartão' ),
			array( 'Avantpro', 'Extensão do navegador e painéis com produtos, demanda, concorrência e preços', 'Mercado Livre, Shopee e Amazon', 'R$ 59,90/mês ou R$ 599/ano (1 marketplace); combo R$ 99,90/mês ou R$ 999/ano', 'Não informado na página de planos' ),
			array( 'Real Trends', 'Gestão da conta (respostas com IA, etiquetas, preços automáticos) com análise de mercado, tendências e palavras mais buscadas', 'Mercado Livre', 'De R$ 115 a R$ 445/mês, pela faixa de vendas; no anual, de R$ 69 a R$ 267/mês. Sem impostos', '30 dias, sem cartão' ),
			array( 'Tendências e Mais vendidos do Mercado Livre', 'Buscas em destaque na semana e ranking dos mais vendidos por categoria', 'Mercado Livre', 'Grátis', 'Não se aplica' ),
		)
	);
	$o  = '<h2>Quais são as ferramentas de pesquisa de mercado para o Mercado Livre?</h2>';
	$o .= '<p>A tabela compara seis opções de pesquisa de mercado para quem vende no Mercado Livre, pagas e grátis. Preços e recursos foram lidos nas páginas oficiais em ' . $data . ', menos os planos da JoomPulse, lidos em 09/12/2026 para a nossa análise. Preço muda: confira na página da ferramenta antes de assinar.</p>' . $tab;
	$o .= mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'JoomPulse', 'https://joompulse.com/' ) . ', ' . mfsg_g_int( 'análise da JoomPulse', '/analises/joompulse-e-confiavel/' ) . ', ' . mfsg_g_ext( 'Nubimetrics', 'https://www.nubimetrics.com/br/' ) . ', ' . mfsg_g_ext( 'preços do Jaguar Sheet', 'https://jaguarsheet.com/pt/precos' ) . ', ' . mfsg_g_ext( 'planos da Avantpro', 'https://avantpro.com.br/' ) . ', ' . mfsg_g_ext( 'preços da Real Trends', 'https://www.real-trends.com/br/precos' ) . ' e ' . mfsg_g_ext( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ) . ', lidos em ' . $data . '.' );

	$o .= '<h2>Como escolher a ferramenta de pesquisa de mercado?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Diga qual pergunta você quer responder.</strong> "O que vender e contra quem?" é pesquisa de mercado (JoomPulse, Nubimetrics, Avantpro, Real Trends). "Quanto a minha conta lucrou?" é dado da sua conta (Jaguar Sheet).</li>';
	$o .= '<li><strong>Veja onde você vende.</strong> Se vende ou quer vender também na Shopee, prefira uma ferramenta que cubra os dois marketplaces.</li>';
	$o .= '<li><strong>Compare o preço com o uso.</strong> Ferramenta paga compensa quando você escolhe produto ou revisa concorrentes toda semana. Para uma consulta por mês, as ferramentas grátis do Mercado Livre podem bastar.</li>';
	$o .= '<li><strong>Teste antes.</strong> JoomPulse, Jaguar Sheet e Real Trends mostram teste grátis sem cartão na página oficial. Teste com uma categoria que você conhece bem e veja se os números fazem sentido.</li>';
	$o .= '<li><strong>Entenda de onde vêm os números.</strong> As vendas de anúncios de outros vendedores são calculadas por cada ferramenta, não vêm de um relatório do Mercado Livre. Use para comparar produtos e tendências, não como valor exato.</li></ol>';

	$o .= '<h2>Para quem é cada opção?</h2>' . mfsg_g_perfis( array(
		array( 'Vende no Mercado Livre e na Shopee e escolhe produto toda semana', 'JoomPulse. Cobre os dois marketplaces, tem busca por imagem e teste grátis sem cartão, e é a ferramenta que a Marketfacil indica. Com o cupom MARKETFACIL40, a assinatura sai com 40% de desconto.' ),
		array( 'Ainda não vende ou está validando a primeira ideia', 'Comece pelas Tendências e pelos Mais vendidos do Mercado Livre, que são grátis. Quando for escolher produto de verdade, use o teste grátis da JoomPulse.' ),
		array( 'Quer os números da própria conta em planilha', 'Jaguar Sheet. O foco dele são as vendas, as comissões e a publicidade da sua conta no Google Sheets, e não a pesquisa de concorrentes.' ),
		array( 'Quer ver dados no próprio anúncio, pelo navegador, gastando pouco', 'Avantpro, com plano de R$ 59,90 por mês para um marketplace.' ),
		array( 'Quer gestão da operação (perguntas, etiquetas, preços) junto com os dados', 'Real Trends, que cobra pela faixa de vendas do mês.' ),
		array( 'Empresa grande que quer contrato, consultoria e dados por categoria', 'Nubimetrics Enterprise ou Real Trends Market Pro, os dois com preço sob consulta.' ),
	) );

	$o .= '<h2>Por que a Marketfacil indica a JoomPulse?</h2>';
	$o .= '<p>Somos parceiros da JoomPulse e dizemos isso antes de tudo: a Marketfacil pode receber comissão se você assinar pela nossa indicação. A indicação vem do uso com os nossos alunos e clientes. Nas palavras do Lucas Sertori: "Desde o começo da parceria, a JoomPulse ajuda os nossos clientes a encontrar produtos novos com margem e a analisar a concorrência."</p>';
	$o .= '<p>O que dá para conferir de fora: a JoomPulse é do Joom Group, tem CNPJ no Brasil e reputação Ótima no Reclame Aqui (nota 8,13 de 01/06 a 30/11/2026, lida em 09/12/2026). O ponto de atenção é o preço, que pesa para quem está começando. Os detalhes estão na ' . mfsg_g_int( 'análise "A JoomPulse é confiável?"', '/analises/joompulse-e-confiavel/' ) . '. Se você já usa a Nubimetrics, veja a comparação direta em ' . mfsg_g_int( 'JoomPulse vs Nubimetrics', '/guias/alternativas-ao-nubimetrics/' ) . '.</p>';
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );

	$o .= '<h2>As ferramentas grátis do Mercado Livre bastam?</h2>';
	$o .= '<p>Para começar, sim. As ' . mfsg_g_ext( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ) . ' mostram as buscas em destaque da última semana, e a página de ' . mfsg_g_ext( 'Mais vendidos', 'https://www.mercadolivre.com.br/mais-vendidos' ) . ' mostra o ranking por categoria. Elas dizem o que está em alta, mas não mostram quanto cada concorrente vende, o preço médio da categoria nem a evolução das vendas ao longo do tempo. Quando a decisão envolve comprar estoque, vale testar uma ferramenta paga.</p>';
	$o .= '<p>Depois de escolher o produto, calcule o preço com as tarifas e o frete na ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . '. Se o produto vier de fora, veja ' . mfsg_g_int( 'como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) . '.</p>';

	return array(
		'titulo'   => 'Melhor ferramenta de pesquisa de mercado para Mercado Livre: 6 opções | Marketfacil',
		'desc'     => 'JoomPulse, Nubimetrics, Jaguar Sheet, Avantpro, Real Trends e as Tendências do Mercado Livre comparados: preço, teste grátis e para quem serve cada um.',
		'h1'       => 'Qual é a melhor ferramenta de pesquisa de mercado para o Mercado Livre?',
		'trilha'   => 'Ferramentas de pesquisa de mercado',
		'resposta' => 'Depende do que você precisa. Para escolher produto e olhar concorrentes no Mercado Livre e na Shopee, a JoomPulse é a opção que a Marketfacil indica, com teste grátis sem cartão. Para começar sem gastar, use as Tendências e os Mais vendidos do próprio Mercado Livre. Para planilhas da sua conta, o Jaguar Sheet.',
		'parceiros' => 'da JoomPulse',
		'corpo'    => $o,
		'lista'    => array(
			'nome'  => 'Ferramentas de pesquisa de mercado para o Mercado Livre',
			'itens' => array(
				array( 'JoomPulse', 'https://joompulse.com/' ),
				array( 'Nubimetrics', 'https://www.nubimetrics.com/br/' ),
				array( 'Jaguar Sheet', 'https://jaguarsheet.com/pt' ),
				array( 'Avantpro', 'https://avantpro.com.br/' ),
				array( 'Real Trends', 'https://www.real-trends.com/br/' ),
				array( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ),
			),
		),
		'faq'      => array(
			array( 'p' => 'Qual a melhor ferramenta de pesquisa de mercado para o Mercado Livre?', 'r' => 'Depende do perfil. Para quem vende no Mercado Livre e na Shopee e escolhe produto com frequência, a Marketfacil indica a JoomPulse, que cobre os dois marketplaces e tem teste grátis sem cartão. Para começar sem gastar, as Tendências e os Mais vendidos do Mercado Livre são grátis. A Marketfacil é parceira da JoomPulse.' ),
			array( 'p' => 'Existe ferramenta grátis de pesquisa de mercado no Mercado Livre?', 'r' => 'Sim. O próprio Mercado Livre tem a página de Tendências, com as buscas em destaque da semana, e a de Mais vendidos, com o ranking por categoria. Elas não mostram quanto cada concorrente vende.' ),
			array( 'p' => 'Quanto custa a JoomPulse?', 'r' => 'Em 09/12/2026, o plano Diamond custava R$ 664 por mês no mensal ou R$ 332 por mês no anual. Com o cupom MARKETFACIL40, a assinatura tem 40% de desconto. Há teste grátis sem cartão.' ),
			array( 'p' => 'Quanto custa a Nubimetrics?', 'r' => 'A Nubimetrics não mostrava preço no site em 11/12/2026: o valor é pedido ao comercial. O site oferece um cadastro para experimentar grátis.' ),
			array( 'p' => 'O Jaguar Sheet faz pesquisa de produto?', 'r' => 'O foco do Jaguar Sheet são os dados da sua própria conta: ele leva vendas, anúncios, promoções e publicidade do Mercado Livre para o Google Sheets a cada hora. Para pesquisar produtos e concorrentes, use uma ferramenta de mercado.' ),
			array( 'p' => 'As ferramentas mostram as vendas exatas dos concorrentes?', 'r' => 'Não. As vendas de anúncios de outros vendedores são calculadas por cada ferramenta, não vêm de um relatório do Mercado Livre. Use os números para comparar produtos e tendências.' ),
			array( 'p' => 'Tem cupom de ferramenta de pesquisa de mercado?', 'r' => 'Tem. O cupom MARKETFACIL40 dá 40% de desconto na assinatura da JoomPulse. O passo a passo está na <a href="' . esc_url( home_url( '/cupons/joompulse/' ) ) . '">página do cupom JoomPulse</a>.' ),
		),
		'fontes'   => mfsg_g_fontes( array( 'joompulse', 'joompulse_p', 'nubi', 'jaguar', 'avantpro', 'realtrends', 'tendencias', 'maisvend' ) ),
		'relac'    => array(
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
			array( 'A JoomPulse é confiável?', '/analises/joompulse-e-confiavel/' ),
			array( 'Alternativas ao Nubimetrics: JoomPulse vs Nubimetrics', '/guias/alternativas-ao-nubimetrics/' ),
			array( 'Como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
			array( 'Quanto custa a JoomPulse', '/guias/joompulse-preco/' ),
			array( 'Como ver as vendas do concorrente no Mercado Livre', '/guias/como-ver-as-vendas-do-concorrente-no-mercado-livre/' ),
			array( 'Produtos mais vendidos no Mercado Livre', '/guias/produtos-mais-vendidos-no-mercado-livre/' ),
		),
	);
}

/** 2. Alternativas ao Nubimetrics / JoomPulse vs Nubimetrics. */
function mfsg_guia_nubimetrics() {
	$data = mfcs_time( MFSG_GUIAS_CONFERIDO );
	$o  = '<h2>JoomPulse ou Nubimetrics: qual a diferença?</h2>';
	$o .= '<p>As duas mostram dados de mercado e de concorrentes para quem vende no Mercado Livre. A diferença está em onde funcionam, em como cobram e no que vem junto. Dados lidos nas páginas oficiais em ' . $data . ', menos os planos da JoomPulse, lidos em 09/12/2026.</p>';
	$o .= mfsg_g_tabela(
		'JoomPulse vs Nubimetrics',
		array( 'Critério', 'JoomPulse', 'Nubimetrics' ),
		array(
			array( 'Onde funciona', 'Mercado Livre e Shopee', 'Mercado Livre' ),
			array( 'O que mostra', 'Produtos, concorrentes, categorias e tendências, com busca por imagem e calculadora de margem', 'Mercado (produtos), concorrência e o seu negócio, com uma versão Enterprise' ),
			array( 'Preço publicado', 'Sim. Diamond a R$ 664/mês no mensal ou R$ 332/mês no anual (09/12/2026)', 'Não. O site não mostra preço; o valor é pedido ao comercial' ),
			array( 'Teste grátis', 'Sim, sem cartão de crédito', 'O site tem o botão "Experimente grátis"; a duração não aparece na página' ),
			array( 'Importação', 'Mostra importação com preço de compra; é do mesmo grupo da JoomPro', 'Não aparece na página inicial' ),
			array( 'Reclame Aqui', 'Ótima, nota 8,13, empresa verificada (01/06 a 30/11/2026, lida em 09/12/2026)', 'Sem reputação definida: teve 3 reclamações no período, abaixo do mínimo de 10 avaliadas para calcular a nota. Empresa não verificada (01/06 a 30/11/2026, lida em 11/12/2026)' ),
			array( 'Cupom da Marketfacil', '<code>MARKETFACIL40</code>: 40% na assinatura', 'Não temos' ),
		)
	);
	$o .= mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'site da JoomPulse', 'https://joompulse.com/' ) . ', ' . mfsg_g_int( 'análise da JoomPulse', '/analises/joompulse-e-confiavel/' ) . ', ' . mfsg_g_ext( 'site da Nubimetrics', 'https://www.nubimetrics.com/br/' ) . ' e ' . mfsg_g_ext( 'Reclame Aqui da Nubimetrics', 'https://www.reclameaqui.com.br/empresa/nubimetrics/' ) . ', lidos em ' . $data . '.' );

	$o .= '<h2>Por que procurar uma alternativa ao Nubimetrics?</h2>';
	$o .= '<p>A Nubimetrics é uma ferramenta conhecida de inteligência de mercado do Mercado Livre. Os motivos mais comuns para olhar alternativas são práticos, não de qualidade:</p>' . mfcs_li( array(
		'Você quer saber o preço antes de falar com um vendedor: a Nubimetrics não publica preço no site.',
		'Você também vende na Shopee e quer os dois marketplaces na mesma ferramenta.',
		'Você quer testar sozinho, sem demonstração, antes de decidir.',
		'Você precisa de outra coisa: dados da sua conta em planilha ou gestão da operação, e não pesquisa de mercado.',
	) );

	$o .= '<h2>Quais são as outras alternativas ao Nubimetrics?</h2>';
	$o .= mfsg_g_tabela(
		'Outras alternativas ao Nubimetrics',
		array( 'Alternativa', 'Foco', 'Preço lido em ' . mfcs_data_br( MFSG_GUIAS_CONFERIDO ), 'Teste grátis' ),
		array(
			array( 'Real Trends', 'Gestão da conta com análise de mercado, tendências e palavras mais buscadas', 'De R$ 115 a R$ 445/mês pela faixa de vendas; anual de R$ 69 a R$ 267/mês', '30 dias, sem cartão' ),
			array( 'Avantpro', 'Extensão e painéis de produtos, demanda, concorrência e preços (Mercado Livre, Shopee e Amazon)', 'R$ 59,90/mês ou R$ 599/ano por marketplace', 'Não aparece na página de planos' ),
			array( 'Jaguar Sheet', 'Dados da sua conta no Google Sheets (vendas, anúncios, publicidade)', 'A partir de R$ 91/mês no anual', '14 dias, sem cartão' ),
			array( 'Tendências do Mercado Livre', 'Buscas em destaque da semana', 'Grátis', 'Não se aplica' ),
		)
	);
	$o .= mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'preços da Real Trends', 'https://www.real-trends.com/br/precos' ) . ', ' . mfsg_g_ext( 'planos da Avantpro', 'https://avantpro.com.br/' ) . ', ' . mfsg_g_ext( 'preços do Jaguar Sheet', 'https://jaguarsheet.com/pt/precos' ) . ' e ' . mfsg_g_ext( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ) . ', lidos em ' . $data . '. A comparação completa está em ' . mfsg_g_int( 'melhor ferramenta de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ) . '.' );

	$o .= '<h2>Para quem é cada opção?</h2>' . mfsg_g_perfis( array(
		array( 'Vende no Mercado Livre e na Shopee e quer preço claro', 'JoomPulse: cobre os dois marketplaces, mostra o preço e tem teste grátis sem cartão. Com o cupom MARKETFACIL40, 40% de desconto.' ),
		array( 'Empresa grande, só no Mercado Livre, que quer atendimento próximo e contrato', 'Nubimetrics, com o plano Enterprise, ou o Market Pro da Real Trends. Os dois são sob consulta.' ),
		array( 'Quer dados e gestão da operação no mesmo lugar', 'Real Trends.' ),
		array( 'Quer gastar pouco e ver dados pelo navegador', 'Avantpro.' ),
		array( 'Quer só os números da própria conta', 'Jaguar Sheet.' ),
	) );

	$o .= '<h2>Como trocar do Nubimetrics para a JoomPulse sem perder nada?</h2><ol class="mf-passos">';
	$o .= '<li>Abra o teste grátis da JoomPulse antes de cancelar a outra ferramenta.</li>';
	$o .= '<li>Pesquise nas duas as mesmas três categorias que você conhece bem e compare o que cada uma mostra.</li>';
	$o .= '<li>Confira a data de renovação do seu plano atual para não pagar mais um período sem querer.</li>';
	$o .= '<li>Se a JoomPulse atender, assine com o cupom <code>MARKETFACIL40</code> e confira os 40% na tela de pagamento.</li></ol>';
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );
	$o .= '<p>Antes de assinar, leia a ' . mfsg_g_int( 'análise "A JoomPulse é confiável?"', '/analises/joompulse-e-confiavel/' ) . ', com o Reclame Aqui, os prós e os contras.</p>';

	return array(
		'titulo'   => 'Alternativas ao Nubimetrics: JoomPulse vs Nubimetrics | Marketfacil',
		'desc'     => 'JoomPulse vs Nubimetrics: marketplaces, preço publicado, teste grátis e cupom. Mais 4 alternativas ao Nubimetrics para quem vende no Mercado Livre.',
		'h1'       => 'Alternativas ao Nubimetrics: JoomPulse vs Nubimetrics e outras opções',
		'trilha'   => 'Alternativas ao Nubimetrics',
		'resposta' => 'A alternativa ao Nubimetrics que a Marketfacil indica é a JoomPulse: as duas mostram mercado e concorrentes no Mercado Livre, mas a JoomPulse também cobre a Shopee, publica o preço no site e tem teste grátis sem cartão. Real Trends, Avantpro e Jaguar Sheet são alternativas com outro foco: gestão da conta, extensão no navegador e planilhas.',
		'parceiros' => 'da JoomPulse',
		'corpo'    => $o,
		'lista'    => array(
			'nome'  => 'Alternativas ao Nubimetrics',
			'itens' => array(
				array( 'JoomPulse', 'https://joompulse.com/' ),
				array( 'Real Trends', 'https://www.real-trends.com/br/' ),
				array( 'Avantpro', 'https://avantpro.com.br/' ),
				array( 'Jaguar Sheet', 'https://jaguarsheet.com/pt' ),
				array( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ),
			),
		),
		'faq'      => array(
			array( 'p' => 'Qual a melhor alternativa ao Nubimetrics?', 'r' => 'Para quem vende no Mercado Livre e na Shopee, a Marketfacil indica a JoomPulse: cobre os dois marketplaces, publica o preço e tem teste grátis sem cartão. Para gestão da conta junto com dados, a Real Trends. A Marketfacil é parceira da JoomPulse.' ),
			array( 'p' => 'JoomPulse ou Nubimetrics: qual é melhor?', 'r' => 'Depende do seu caso. A JoomPulse cobre Mercado Livre e Shopee e mostra o preço no site. A Nubimetrics é só do Mercado Livre e tem preço sob consulta, com uma versão Enterprise para empresas grandes. Teste as duas com as mesmas categorias antes de decidir.' ),
			array( 'p' => 'Quanto custa a Nubimetrics?', 'r' => 'Em 11/12/2026, o site da Nubimetrics não mostrava preço: o valor é pedido ao comercial.' ),
			array( 'p' => 'A JoomPulse funciona na Shopee?', 'r' => 'Sim. A JoomPulse mostra dados do Mercado Livre e da Shopee, segundo o site dela.' ),
			array( 'p' => 'Existe alternativa grátis ao Nubimetrics?', 'r' => 'As Tendências e os Mais vendidos do Mercado Livre são grátis, mas não mostram quanto cada concorrente vende. JoomPulse, Real Trends e Jaguar Sheet têm teste grátis sem cartão.' ),
			array( 'p' => 'Tem cupom da JoomPulse?', 'r' => 'Tem: MARKETFACIL40, com 40% de desconto na assinatura. Veja a <a href="' . esc_url( home_url( '/cupons/joompulse/' ) ) . '">página do cupom JoomPulse</a>.' ),
		),
		'fontes'   => mfsg_g_fontes( array( 'joompulse', 'joompulse_p', 'nubi', 'nubi_ra', 'realtrends', 'avantpro', 'jaguar', 'tendencias' ) ),
		'relac'    => array(
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
			array( 'A JoomPulse é confiável?', '/analises/joompulse-e-confiavel/' ),
			array( 'Melhor ferramenta de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ),
			array( 'Quanto custa a JoomPulse', '/guias/joompulse-preco/' ),
			array( 'Como ver as vendas do concorrente no Mercado Livre', '/guias/como-ver-as-vendas-do-concorrente-no-mercado-livre/' ),
		),
	);
}

/** Tabela JoomPro x importar sozinho pelo Alibaba, usada no guia de importação e na análise da JoomPro. */
function mfsg_g_tabela_alibaba() {
	return mfsg_g_tabela(
		'JoomPro ou Alibaba: comparação das etapas da importação',
		array( 'Etapa', 'Importar sozinho (ex.: Alibaba.com)', 'Importar pela JoomPro' ),
		array(
			array( 'Quem importa', 'A sua empresa, habilitada no Radar da Receita Federal', 'A JoomPro cuida da documentação, dos impostos e do Siscomex, segundo o site' ),
			array( 'Negociação', 'Você negocia direto com o fornecedor, em geral em inglês e em dólar', 'A JoomPro negocia com fornecedores verificados e mostra a estimativa do custo final' ),
			array( 'Pagamento', 'Pelo Alibaba.com; pedidos pagos pela plataforma podem ter o Trade Assurance', '30% para iniciar a produção e 70% quando a carga chega ao Brasil. Há opção de pagar o saldo 60 dias depois, sujeita a análise de crédito' ),
			array( 'Qualidade', 'Você contrata a inspeção, se quiser', 'Inspeção de qualidade e quantidade antes do embarque' ),
			array( 'Frete e desembaraço', 'Você contrata agente de carga e despachante', 'Frete internacional, desembaraço e entrega no seu estoque' ),
			array( 'Pedido mínimo', 'Definido por cada fornecedor', 'Filtro de pedido mínimo no catálogo; importação marítima a partir de R$ 2.000' ),
			array( 'Prazo', 'Depende do frete escolhido', 'Aéreo para pequenas quantidades em até 30 dias; estoque local em até 15 dias' ),
			array( 'Cupom da Marketfacil', 'Não temos', '<code>MARKETFACIL10</code>: 10% na primeira compra' ),
		)
	);
}

function mfsg_g_fonte_alibaba() {
	return mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'site da JoomPro', 'https://joom.pro/pt-br' ) . ', ' . mfsg_g_ext( 'Trade Assurance do Alibaba.com', 'https://activities.alibaba.com/alibaba/buyer/cp/trade-assurance.php' ) . ' e ' . mfsg_g_ext( 'habilitação no Siscomex, Receita Federal', 'https://www.gov.br/receitafederal/pt-br/assuntos/aduana-e-comercio-exterior/manuais/habilitacao/pessoas/pessoa-juridica' ) . ', lidos em ' . mfcs_time( MFSG_GUIAS_CONFERIDO ) . '. Segundo o Alibaba.com, o Trade Assurance cobre pedidos pagos pela plataforma a fornecedores que participam do programa; os prazos e o que ele cobre estão na página oficial, em inglês.' );
}

/** 3. Como importar da China para vender no Mercado Livre. */
function mfsg_guia_importar() {
	$data = mfcs_time( MFSG_GUIAS_CONFERIDO );
	$o  = '<h2>Dá para importar no CPF e revender no Mercado Livre?</h2>';
	$o .= '<p>Para vender com regularidade, não. A venda no Mercado Livre pede nota fiscal, e a nota da sua empresa precisa de uma mercadoria que entrou no estoque com documento de importação. A compra feita no CPF em site estrangeiro não gera esse documento para a empresa. Por isso o caminho é importar como empresa: com CNPJ, por conta própria ou por uma empresa que faça a importação por você. Fale com o seu contador sobre o regime de impostos antes do primeiro pedido.</p>';

	$o .= '<h2>Quais são os passos para importar da China e vender no Mercado Livre?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Tenha o CNPJ e um contador.</strong> O regime de impostos da empresa muda o custo final da mercadoria importada.</li>';
	$o .= '<li><strong>Valide a demanda antes de comprar.</strong> Veja quanto o produto vende e quantos concorrentes tem no Mercado Livre. As opções estão em ' . mfsg_g_int( 'ferramentas de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ) . '.</li>';
	$o .= '<li><strong>Confira se o produto precisa de certificação.</strong> Produtos regulados pelo Inmetro precisam do selo, e produtos de telecomunicação precisam de homologação da Anatel. O Mercado Livre pede essas informações no anúncio.</li>';
	$o .= '<li><strong>Escolha como importar.</strong> Sozinho, com a empresa habilitada no Radar da Receita Federal, fornecedor, agente de carga e despachante; ou por uma plataforma que cuida do processo, como a JoomPro.</li>';
	$o .= '<li><strong>Calcule o custo final.</strong> Produto, frete, seguro, impostos de importação e o despacho. Depois, ponha esse custo na ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . ' e veja se sobra margem.</li>';
	$o .= '<li><strong>Comece pequeno.</strong> Um primeiro pedido com poucas unidades mostra se o produto vende antes de você empatar caixa.</li>';
	$o .= '<li><strong>Receba com nota e anuncie.</strong> Com a mercadoria no estoque e a nota de entrada, crie o anúncio com as certificações do produto.</li></ol>';
	$o .= mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'habilitação no Siscomex (Radar), Receita Federal', 'https://www.gov.br/receitafederal/pt-br/assuntos/aduana-e-comercio-exterior/manuais/habilitacao/pessoas/pessoa-juridica' ) . ', ' . mfsg_g_ext( 'Mercado Livre, produtos que dependem de homologação', 'https://global-selling.mercadolibre.com/help/1072' ) . ' e ' . mfsg_g_ext( 'Inmetro, avaliação da conformidade', 'https://www.gov.br/inmetro/pt-br/assuntos/avaliacao-da-conformidade' ) . ', lidos em ' . $data . '.' );

	$o .= '<h2>JoomPro ou Alibaba: qual a diferença para quem vai importar?</h2>';
	$o .= '<p>No Alibaba.com você compra direto do fornecedor e cuida, ou contrata quem cuide, de todo o resto. Na JoomPro você faz o pedido e ela cuida do fornecedor, da inspeção, do frete e do desembaraço até o seu estoque, com o custo em reais. A tabela mostra cada etapa.</p>';
	$o .= mfsg_g_tabela_alibaba() . mfsg_g_fonte_alibaba();

	$o .= '<h2>Quanto custa importar da China?</h2>';
	$o .= '<p>Não existe um número único. O custo final soma o preço do produto, o frete internacional, o seguro, os tributos de importação (Imposto de Importação, IPI, PIS e Cofins-Importação e ICMS), o despachante e a armazenagem. As alíquotas dependem da classificação fiscal (NCM) de cada produto, então peça ao contador ou ao despachante o cálculo do seu item. Na JoomPro, a cotação já vem em reais com impostos e frete; importando sozinho, monte a conta com a ' . mfsg_g_int( 'calculadora de importação', '/calculadoras/calculadora-de-importacao-simplificada/' ) . ' e confirme com o despachante.</p>';

	$o .= '<h2>Para quem é cada caminho?</h2>' . mfsg_g_perfis( array(
		array( 'Primeira importação, sem Radar e sem despachante', 'JoomPro. Você faz o pedido como empresa e recebe no estoque, com cotação em reais e pagamento de 30% no início. Com o cupom MARKETFACIL10, 10% na primeira compra.' ),
		array( 'Quer testar um produto com poucas unidades', 'JoomPro, com envio aéreo de pequenas quantidades em até 30 dias, segundo o site. Pelo Alibaba, depende do pedido mínimo de cada fornecedor.' ),
		array( 'Já importa, tem Radar, agente de carga e despachante', 'Comprar direto no Alibaba.com pode sair mais barato por unidade, porque você não paga pelo serviço. Use pedidos com o Trade Assurance.' ),
		array( 'Ainda não sabe o que vender', 'Antes de importar, valide a demanda com uma ferramenta de pesquisa de mercado e com o teste grátis da JoomPulse.' ),
	) );

	$o .= '<h2>A JoomPro é confiável para importar?</h2>';
	$o .= '<p>A JoomPro é a empresa de importação do Joom Group no Brasil, com CNPJ ativo (55.212.611/0002-76) e reputação Ótima no Reclame Aqui (nota 8,0 de 01/06 a 30/11/2026, lida em 10/12/2026). As reclamações falam sobretudo de atraso, devolução e estorno, o que pesa em qualquer importação. A análise completa está em ' . mfsg_g_int( 'A JoomPro é confiável?', '/analises/joompro-e-confiavel/' ) . '. A Marketfacil é parceira da JoomPro.</p>';
	$o .= mfsg_g_cupom( 'JoomPro', 'MARKETFACIL10', 'dá 10% de desconto na primeira compra (primeira importação) na JoomPro. Código conferido em 10/12/2026.', '/cupons/joompro/' );

	return array(
		'titulo'   => 'Como importar da China para vender no Mercado Livre | Marketfacil',
		'desc'     => 'Como importar da China para vender no Mercado Livre: CNPJ, Radar, nota fiscal, certificações, custo final e a diferença entre JoomPro e Alibaba.',
		'h1'       => 'Como importar da China para vender no Mercado Livre',
		'trilha'   => 'Importar da China',
		'resposta' => 'Para importar da China e revender no Mercado Livre, você precisa de CNPJ, de habilitação no Radar (ou de quem importe por você), da nota fiscal da mercadoria e das certificações exigidas para o produto. Valide a demanda antes, calcule o custo final com impostos e frete e comece com um pedido pequeno.',
		'parceiros' => 'da JoomPro e da JoomPulse',
		'corpo'    => $o,
		'lista'    => array(
			'nome'  => 'Formas de importar da China para vender no Mercado Livre',
			'itens' => array(
				array( 'Importar pela JoomPro', 'https://joom.pro/pt-br' ),
				array( 'Importar sozinho pelo Alibaba.com', 'https://www.alibaba.com/' ),
			),
		),
		'faq'      => array(
			array( 'p' => 'Preciso de CNPJ para importar da China e vender no Mercado Livre?', 'r' => 'Para vender com regularidade e emitir nota fiscal, sim. A mercadoria precisa entrar no estoque da empresa com documento de importação.' ),
			array( 'p' => 'Preciso de Radar para importar?', 'r' => 'Se a sua empresa importa sozinha, sim: a habilitação no Siscomex (Radar) é pedida à Receita Federal. Se você compra de uma empresa que faz a importação, como a JoomPro, ela cuida dessa etapa, segundo o site dela.' ),
			array( 'p' => 'Quanto tempo demora importar da China?', 'r' => 'Depende do frete. Na JoomPro, o envio aéreo de pequenas quantidades leva até 30 dias, segundo o site. O frete marítimo é mais barato por unidade e mais demorado.' ),
			array( 'p' => 'JoomPro ou Alibaba: qual é melhor?', 'r' => 'Para a primeira importação, sem Radar nem despachante, a JoomPro cuida do processo inteiro e mostra o custo em reais. Para quem já importa e tem toda a estrutura, comprar direto no Alibaba.com pode sair mais barato por unidade. A Marketfacil é parceira da JoomPro.' ),
			array( 'p' => 'Quais produtos importados precisam de certificação no Mercado Livre?', 'r' => 'Produtos regulados pelo Inmetro precisam do selo, e produtos de telecomunicação precisam da homologação da Anatel. Confira a regra do seu produto antes de comprar.' ),
			array( 'p' => 'A JoomPro é confiável?', 'r' => 'Sim. Tem CNPJ ativo e reputação Ótima no Reclame Aqui (nota 8,0 de 01/06 a 30/11/2026). Veja a <a href="' . esc_url( home_url( '/analises/joompro-e-confiavel/' ) ) . '">análise da JoomPro</a>.' ),
			array( 'p' => 'Tem cupom da JoomPro?', 'r' => 'Tem: MARKETFACIL10, com 10% na primeira compra. Veja a <a href="' . esc_url( home_url( '/cupons/joompro/' ) ) . '">página do cupom JoomPro</a>.' ),
		),
		'fontes'   => mfsg_g_fontes( array( 'joompro', 'joompro_a', 'alibaba_ta', 'radar', 'ml_homolog', 'inmetro' ) ),
		'relac'    => array(
			array( 'Cupom JoomPro MARKETFACIL10', '/cupons/joompro/' ),
			array( 'A JoomPro é confiável?', '/analises/joompro-e-confiavel/' ),
			array( 'Ferramentas de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ),
			array( 'Calculadora de importação', '/calculadoras/calculadora-de-importacao-simplificada/' ),
			array( 'O que é a JoomPro e como funciona', '/guias/o-que-e-a-joompro/' ),
			array( 'Fornecedor da China para vender no Mercado Livre', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/' ),
		),
	);
}

/** 4. Olist Tiny ou Bling / melhor ERP para vender no Mercado Livre. */
function mfsg_guia_erp() {
	$data = mfcs_time( MFSG_GUIAS_CONFERIDO );
	$o  = '<h2>Olist Tiny ou Bling: qual a diferença?</h2>';
	$o .= '<p>Os dois são sistemas de gestão (ERP) que integram com o Mercado Livre, importam os pedidos, controlam o estoque e emitem a nota fiscal. A diferença está em como cobram: o Bling cobra pela quantidade de pedidos de marketplace e pelo número de usuários; o Olist Tiny cobra pelo plano, sem limite de pedidos. Preços dos planos lidos em ' . $data . '.</p>';
	$o .= mfsg_g_tabela(
		'Olist Tiny vs Bling',
		array( 'Critério', 'Olist Tiny', 'Bling' ),
		array(
			array( 'Empresa', 'Olist (o antigo Tiny ERP)', 'LWSA (a antiga Locaweb)' ),
			array( 'Plano de entrada', 'Avance: R$ 66/mês no mensal ou R$ 55/mês no anual', 'Cobalto: R$ 60/mês no mensal (equivale a R$ 50/mês no anual)' ),
			array( 'Outros planos (mensal)', 'Construa R$ 177; Impulsione R$ 390; Domine R$ 948', 'Titânio a partir de R$ 120; Diamante R$ 650; Elite a partir de R$ 1.250' ),
			array( 'Limite de pedidos', 'Sem limite de volume de pedidos; a emissão de notas depende do armazenamento do plano', 'Conta pedidos de marketplace e API: Cobalto até 200, Titânio de 500 a 5.000 (pela faixa), Diamante até 10.000 por mês' ),
			array( 'Usuários', 'Ilimitados', 'Cobalto 5, Titânio 50, Diamante 100, Elite ilimitados' ),
			array( 'Integrações', 'Mais de 40 marketplaces; integração por API a partir do Construa', 'Mais de 400 canais, segundo o Bling' ),
			array( 'Teste grátis', '30 dias, no plano Impulsione', 'Sim, sem cartão, no Cobalto, no Titânio e no Diamante' ),
			array( 'Reclame Aqui', 'Boa, nota 7,8 (01/06 a 30/11/2026, lida em 10/12/2026)', 'Ótima, nota 8,2 (01/06 a 30/11/2026, lida em 10/12/2026)' ),
			array( 'Cupom da Marketfacil', '<code>MARKETFACIL</code>: nos mensais, 30 dias grátis mais 6 meses com 50% OFF; nos anuais, 38% OFF no 1º ano. O Avance não mostrou desconto (10/12/2026)', '<code>MARKETFACIL</code> no campo "Código de parceiro". O benefício é definido pelo Bling' ),
		)
	);
	$o .= mfsg_g_fonte( 'Fontes: ' . mfsg_g_ext( 'planos do ERP da Olist', 'https://olist.com/planos/' ) . ' e ' . mfsg_g_ext( 'planos e preços do Bling', 'https://www.bling.com.br/planos-e-precos' ) . ', lidos em ' . $data . '; Reclame Aqui nas análises da ' . mfsg_g_int( 'Olist', '/analises/olist-e-confiavel/' ) . ' e do ' . mfsg_g_int( 'Bling', '/analises/bling-e-confiavel/' ) . '; condição do cupom na ' . mfsg_g_int( 'página do cupom Olist Tiny', '/cupons/olist-tiny/' ) . '. Preço muda: confira na tela de contratação.' );

	$o .= '<h2>Qual é o melhor ERP para vender no Mercado Livre?</h2>';
	$o .= '<p>Não existe um melhor para todos: a escolha depende de quantos pedidos você tem e de como é o seu catálogo. Existem outros ERPs que integram com o Mercado Livre; esta página compara os dois que a Marketfacil conhece de perto e indica.</p>';
	$o .= '<p>Na experiência da Marketfacil, contada no guia ' . mfsg_g_int( 'Qual o melhor: Tiny ou Bling?', '/martketplaces/qual-o-melhor-tiny-ou-bling/' ) . ', o Bling é mais simples de configurar e funciona muito bem em operações com poucos produtos e poucas variações. O Olist Tiny se sai melhor em operações complexas: kits, kits de kits, variações, várias empresas e logística com terceiros.</p>';

	$o .= '<h2>Para quem é cada opção?</h2>' . mfsg_g_perfis( array(
		array( 'Começando, com até 200 pedidos de marketplace por mês', 'Bling Cobalto, de R$ 60 por mês no mensal, com teste grátis sem cartão. É o plano de entrada mais barato dos dois.' ),
		array( 'Muitos pedidos ou equipe grande', 'Olist Tiny, que não limita pedidos nem usuários. No Bling, a conta sobe com a faixa de pedidos e de usuários.' ),
		array( 'Catálogo com kits, variações ou várias empresas', 'Olist Tiny, pela experiência da Marketfacil com os dois sistemas.' ),
		array( 'Quer o desconto mais claro na assinatura', 'Olist Tiny com o cupom MARKETFACIL: 6 meses com 50% OFF nos planos mensais (menos o Avance), condição vista em 10/12/2026.' ),
		array( 'Quer a reputação mais alta no Reclame Aqui', 'Bling, com nota Ótima de 8,2 no último semestre; a Olist tem Boa, de 7,8.' ),
	) );

	$o .= '<h2>Como escolher entre Olist Tiny e Bling?</h2><ol class="mf-passos">';
	$o .= '<li>Conte quantos pedidos de marketplace você teve no último mês e quantas pessoas vão usar o sistema.</li>';
	$o .= '<li>Liste o que o seu catálogo tem: kits, variações, produtos com validade.</li>';
	$o .= '<li>Abra o teste grátis dos dois e cadastre os mesmos 10 produtos, com a integração do Mercado Livre.</li>';
	$o .= '<li>Emita uma nota de teste em cada um. Para emitir nota, a empresa precisa de ' . mfsg_g_int( 'certificado digital', '/parceiros/certificado-digital-para-mercado-livre/' ) . '.</li>';
	$o .= '<li>Assine com o cupom e confira o valor final na tela de contratação.</li></ol>';
	$o .= mfsg_g_cupom( 'Olist Tiny', 'MARKETFACIL', 'no cadastro da Olist: nos planos mensais, 30 dias grátis mais 6 meses com 50% OFF (condição vista em 10/12/2026).', '/cupons/olist-tiny/' );
	$o .= mfsg_g_cupom( 'Bling', 'MARKETFACIL', 'no campo "Código de parceiro" do cadastro do Bling (código aceito em 10/12/2026).', '/cupons/bling/' );

	return array(
		'titulo'   => 'Olist Tiny ou Bling: melhor ERP para o Mercado Livre | Marketfacil',
		'desc'     => 'Olist Tiny ou Bling? Preços de 11/12/2026, limite de pedidos, usuários, teste grátis e cupom de cada ERP, e para qual vendedor do Mercado Livre cada um serve.',
		'h1'       => 'Olist Tiny ou Bling: qual o melhor ERP para vender no Mercado Livre?',
		'trilha'   => 'Olist Tiny ou Bling',
		'resposta' => 'Os dois integram com o Mercado Livre e emitem nota fiscal. O Bling sai mais barato para poucos pedidos: o Cobalto custa R$ 60/mês, com até 200 pedidos de marketplace. O Olist Tiny não limita pedidos nem usuários desde o Avance, de R$ 66/mês, e, na experiência da Marketfacil, lida melhor com kits e variações.',
		'parceiros' => 'da Olist e do Bling',
		'corpo'    => $o,
		'lista'    => array(
			'nome'  => 'ERPs para vender no Mercado Livre',
			'itens' => array(
				array( 'Olist Tiny', 'https://olist.com/planos/' ),
				array( 'Bling', 'https://www.bling.com.br/planos-e-precos' ),
			),
		),
		'faq'      => array(
			array( 'p' => 'Olist Tiny ou Bling: qual é melhor?', 'r' => 'Para começar com poucos pedidos, o Bling Cobalto (R$ 60 por mês, até 200 pedidos de marketplace) é o plano de entrada mais barato. Para muitos pedidos, equipe grande ou catálogo com kits e variações, o Olist Tiny, que não limita pedidos nem usuários. A Marketfacil é parceira dos dois.' ),
			array( 'p' => 'Qual o ERP mais barato para vender no Mercado Livre?', 'r' => 'Entre os dois, em 11/12/2026: Bling Cobalto a R$ 60 por mês no mensal (equivale a R$ 50 no anual) e Olist Tiny Avance a R$ 66 por mês no mensal ou R$ 55 no anual.' ),
			array( 'p' => 'Olist Tiny e Tiny ERP são a mesma coisa?', 'r' => 'Sim. O Tiny ERP entrou para a Olist e passou a se chamar Olist Tiny, ou ERP da Olist.' ),
			array( 'p' => 'O Bling tem limite de pedidos?', 'r' => 'Tem, para pedidos de marketplace e de API: até 200 no Cobalto, de 500 a 5.000 no Titânio e até 10.000 no Diamante. Pedidos manuais, do PDV e da loja virtual não contam, segundo o Bling.' ),
			array( 'p' => 'Qual tem teste grátis?', 'r' => 'Os dois. O Bling tem teste sem cartão no Cobalto, no Titânio e no Diamante. A Olist mostrava 30 dias grátis no plano Impulsione.' ),
			array( 'p' => 'Tem cupom do Olist Tiny e do Bling?', 'r' => 'Tem. MARKETFACIL nos dois: veja o <a href="' . esc_url( home_url( '/cupons/olist-tiny/' ) ) . '">cupom do Olist Tiny</a> e o <a href="' . esc_url( home_url( '/cupons/bling/' ) ) . '">cupom do Bling</a>.' ),
			array( 'p' => 'Preciso de certificado digital para emitir nota pelo ERP?', 'r' => 'Sim, para emitir nota fiscal eletrônica da empresa. Veja o <a href="' . esc_url( home_url( '/parceiros/certificado-digital-para-mercado-livre/' ) ) . '">certificado digital para quem vende no Mercado Livre</a>.' ),
		),
		'fontes'   => mfsg_g_fontes( array( 'olist', 'olist_c', 'olist_a', 'bling', 'bling_a', 'tiny_bling' ) ),
		'relac'    => array(
			array( 'Cupom Olist Tiny MARKETFACIL', '/cupons/olist-tiny/' ),
			array( 'Cupom Bling MARKETFACIL', '/cupons/bling/' ),
			array( 'A Olist é confiável?', '/analises/olist-e-confiavel/' ),
			array( 'O Bling é confiável?', '/analises/bling-e-confiavel/' ),
			array( 'Quanto custa o Olist Tiny', '/guias/olist-tiny-preco/' ),
		),
	);
}

/** Lista "para quem é cada opção". */
function mfsg_g_perfis( $itens ) {
	$o = '<ul class="mfsg-perf">';
	foreach ( $itens as $i ) {
		$o .= '<li><strong>' . esc_html( $i[0] ) . '</strong><span>' . wp_kses( $i[1], array( 'a' => array( 'href' => true ), 'code' => array() ) ) . '</span></li>';
	}
	return $o . '</ul>';
}

/* ------------------------------------------------------------------ */
/* Montagem da página                                                  */
/* ------------------------------------------------------------------ */

function mfsg_guia_ld( $url, $g ) {
	$casa   = home_url( '/' );
	$pessoa = array( '@id' => home_url( '/autor/lucas-sertori/' ) . '#person' );
	$cit    = array();
	foreach ( $g['fontes'] as $f ) {
		$cit[] = array( '@type' => 'CreativeWork', 'name' => $f[0], 'url' => $f[1], 'dateModified' => $f[2] );
	}
	$itens = array();
	foreach ( $g['lista']['itens'] as $i => $it ) {
		$itens[] = array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $it[0], 'url' => $it[1] );
	}
	return array(
		array(
			'@type'            => 'Article',
			'@id'              => $url . '#artigo',
			'headline'         => $g['h1'],
			'description'      => $g['desc'],
			'abstract'         => $g['resposta'],
			'inLanguage'       => 'pt-BR',
			'author'           => $pessoa,
			'publisher'        => array( '@id' => $casa . '#organization' ),
			'datePublished'    => MFSG_GUIAS_PUBLICADO,
			'dateModified'     => MFSG_GUIAS_CONFERIDO,
			'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
			'image'            => mfcs_og_padrao(),
			'hasPart'          => array( '@id' => $url . '#lista' ),
			'citation'         => $cit,
		),
		array(
			'@type'           => 'ItemList',
			'@id'             => $url . '#lista',
			'name'            => $g['lista']['nome'],
			'numberOfItems'   => count( $itens ),
			'itemListElement' => $itens,
		),
		array(
			'@type'         => 'WebPage',
			'@id'           => $url . '#webpage',
			'url'           => $url,
			'name'          => $g['titulo'],
			'description'   => $g['desc'],
			'inLanguage'    => 'pt-BR',
			'isPartOf'      => array( '@id' => $casa . '#website' ),
			'mainEntity'    => array( '@id' => $url . '#artigo' ),
			'breadcrumb'    => array( '@id' => $url . '#trilha' ),
			'author'        => $pessoa,
			'datePublished' => MFSG_GUIAS_PUBLICADO,
			'dateModified'  => MFSG_GUIAS_CONFERIDO,
		),
	);
}

function mfsg_guia_html( $post, $g ) {
	$url    = get_permalink( $post );
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Guias', home_url( '/guias/' ) ), array( $g['trilha'], $url ) );
	$grafo  = array_merge( mfcs_org(), array( mfcs_pessoa_ld( 'lucas-sertori' ) ), mfsg_guia_ld( $url, $g ), array( mfcs_trilha_ld( $url, $trilha ), mfcs_faq_ld( $url, $g['faq'] ) ) );
	$lucas  = '<a href="' . esc_url( home_url( '/autor/lucas-sertori/' ) ) . '">Lucas Sertori</a>';

	$o  = mfcs_head( array( 'titulo' => $g['titulo'], 'descricao' => $g['desc'], 'url' => $url, 'og_tipo' => 'article', 'og_imagem' => mfcs_og_padrao(), 'modificado' => MFSG_GUIAS_CONFERIDO . 'T08:00:00-03:00', 'grafo' => $grafo ) );
	$o .= mfsg_g_css() . '<main class="mf-w mf-art">' . mfcs_trilha_html( $trilha );
	$o .= '<h1>' . esc_html( $g['h1'] ) . '</h1>';
	$o .= '<p class="mf-meta"><span>' . mfcs_svg( 'relogio' ) . '<span>Por ' . $lucas . ', cofundador da Marketfacil</span></span><span>Atualizado em ' . mfcs_time( MFSG_GUIAS_CONFERIDO ) . '</span></p>';
	$disc = ! empty( $g['disc'] ) ? $g['disc'] : 'A Marketfacil é parceira ' . $g['parceiros'] . ' e pode receber comissão quando você assina ou compra pela nossa indicação. Isso não muda os dados da comparação: cada preço e recurso tem fonte e data.';
	$o   .= '<p class="mf-disc">' . esc_html( $disc ) . '</p>';
	$o .= '<p class="mf-tldr"><strong>Resposta rápida</strong>' . esc_html( $g['resposta'] ) . '</p>';
	$o .= $g['corpo'];
	$o .= '<h2>Perguntas frequentes</h2>' . mfcs_faq_html( $g['faq'] );

	$o .= '<h2>Leia também</h2><ul class="mf-al">';
	foreach ( $g['relac'] as $r ) {
		$o .= '<li><a href="' . esc_url( home_url( $r[1] ) ) . '"><strong>' . esc_html( $r[0] ) . '</strong></a></li>';
	}
	$o .= '</ul>';

	$o .= '<h2>Fontes</h2><ul class="mfsg-src">';
	foreach ( $g['fontes'] as $f ) {
		$interna = 0 === strpos( $f[1], home_url( '/' ) );
		$o      .= '<li>' . ( $interna ? '<a href="' . esc_url( $f[1] ) . '">' . esc_html( $f[0] ) . '</a>' : mfsg_g_ext( $f[0], $f[1] ) ) . ', lido em ' . mfcs_time( $f[2] ) . '.</li>';
	}
	$o .= '</ul>';

	$o .= '<h2>Quem escreve</h2>' . mfcs_caixa_pessoa( 'lucas-sertori', 'Quem escreve' );
	$aviso = ! empty( $g['aviso'] ) ? $g['aviso'] : 'Aviso de parceria: a Marketfacil é parceira ' . $g['parceiros'] . ' e pode receber comissão pelas indicações e cupons desta página. As outras empresas citadas não são parceiras e não pagaram para aparecer. Preços, planos e recursos mudam: os valores acima são os das páginas oficiais nas datas indicadas. Os nomes das empresas e marcas pertencem aos donos.';
	$o    .= '<p class="mf-aviso">' . esc_html( $aviso ) . '</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/** Hub /guias/. */
function mfsg_guias_hub_html( $post ) {
	$url    = get_permalink( $post );
	$trilha = array( array( 'Início', home_url( '/' ) ), array( 'Guias', $url ) );
	$titulo = 'Guias e comparativos para quem vende no Mercado Livre | Marketfacil';
	$desc   = 'Preço e uso da JoomPulse e da JoomPro, produtos mais vendidos, vendas de concorrentes, fornecedor da China, ERP e cursos de Ads, com fonte e data.';
	$itens  = array();
	$html   = '';
	$guias  = mfsg_guias();
	$grupos = function_exists( 'mfsg_guias_grupos' ) ? mfsg_guias_grupos() : array();
	$usados = array();
	foreach ( $grupos as $nome => $slugs ) {
		$caminhos = array();
		foreach ( $slugs as $s ) {
			if ( isset( $guias[ 'guias/' . $s ] ) ) {
				$caminhos[] = 'guias/' . $s;
			}
		}
		$usados = array_merge( $usados, $caminhos );
		$html  .= '<h2>' . esc_html( $nome ) . '</h2>' . mfsg_hub_lista( $caminhos, $guias, $itens );
	}
	$resto = array_diff( array_keys( $guias ), $usados );
	if ( $resto ) {
		$html .= ( $grupos ? '<h2>Outros guias</h2>' : '' ) . mfsg_hub_lista( $resto, $guias, $itens );
	}
	$grafo = array_merge(
		mfcs_org(),
		array(
			array(
				'@type'        => 'CollectionPage',
				'@id'          => $url . '#webpage',
				'url'          => $url,
				'name'         => $titulo,
				'description'  => $desc,
				'inLanguage'   => 'pt-BR',
				'isPartOf'     => array( '@id' => home_url( '/' ) . '#website' ),
				'breadcrumb'   => array( '@id' => $url . '#trilha' ),
				'dateModified' => MFSG_GUIAS_CONFERIDO,
				'mainEntity'   => array( '@type' => 'ItemList', 'name' => 'Guias e comparativos da Marketfacil', 'itemListElement' => $itens ),
			),
			mfcs_trilha_ld( $url, $trilha ),
		)
	);
	$o  = mfcs_head( array( 'titulo' => $titulo, 'descricao' => $desc, 'url' => $url, 'og_tipo' => 'website', 'og_imagem' => mfcs_og_padrao(), 'modificado' => MFSG_GUIAS_CONFERIDO . 'T08:00:00-03:00', 'grafo' => $grafo ) );
	$o .= '<main class="mf-w">' . mfcs_trilha_html( $trilha ) . '<h1>Guias e comparativos para quem vende no Mercado Livre</h1>';
	$o .= '<p class="mf-lead">Comparações de ferramentas e serviços com preço, fonte e data, e o que serve para cada tipo de vendedor. Quando a Marketfacil é parceira de uma das empresas, a página diz isso no topo.</p>';
	$o .= '<div style="margin-top:28px">' . $html . '</div>';
	$o .= '<p class="mf-links-hub">' . mfsg_g_int( 'Cupons de desconto', '/cupons/' ) . mfsg_g_int( 'Análises: é confiável?', '/analises/' ) . mfsg_g_int( 'Calculadoras', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . '</p>';
	$o .= '</main>' . mfcs_rodape() . '</body></html>';
	return $o;
}

/** Lista de guias do hub; acrescenta cada guia ao ItemList do CollectionPage. */
function mfsg_hub_lista( $caminhos, $guias, &$itens ) {
	$o = '<ul class="mf-al">';
	foreach ( $caminhos as $caminho ) {
		$g       = call_user_func( $guias[ $caminho ] );
		$u       = home_url( '/' . $caminho . '/' );
		$itens[] = array( '@type' => 'ListItem', 'position' => count( $itens ) + 1, 'name' => $g['h1'], 'url' => $u );
		$o      .= '<li><a href="' . esc_url( $u ) . '"><strong>' . esc_html( $g['h1'] ) . '</strong><span>' . esc_html( $g['desc'] ) . '</span></a></li>';
	}
	return $o . '</ul>';
}

/** Roda antes do roteador do Marketfacil Cursos (98), como a página do IA Fácil. */
add_action( 'template_redirect', 'mfsg_renderizar_guias', 97 );
function mfsg_renderizar_guias() {
	if ( is_feed() || is_preview() || ! is_page() || ! mfsg_tem_moldura() ) {
		return;
	}
	$p = get_queried_object();
	if ( ! ( $p instanceof WP_Post ) || 'publish' !== $p->post_status ) {
		return;
	}
	$uri = get_page_uri( $p );
	if ( 'guias' === $uri ) {
		mfcs_enviar( mfsg_guias_hub_html( $p ) );
	}
	$guias = mfsg_guias();
	if ( isset( $guias[ $uri ] ) ) {
		mfcs_enviar( mfsg_guia_html( $p, call_user_func( $guias[ $uri ] ) ) );
	}
}

/* ------------------------------------------------------------------ */
/* Ligações de volta: cupons e análises -> guias                       */
/* ------------------------------------------------------------------ */

/**
 * O que entra em cada página do plugin Marketfacil Cupons. Chave: "tipo/slug".
 * 'antes' é o trecho exato do HTML antes do qual o bloco entra (a 1ª ocorrência).
 * Se o trecho não existir, a página sai como está.
 */
function mfsg_pontes() {
	$pesquisa = array( array( 'Comparativo das ferramentas de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ), array( 'JoomPulse vs Nubimetrics e outras alternativas', '/guias/alternativas-ao-nubimetrics/' ) );
	$importar = array( array( 'Como importar da China para vender no Mercado Livre (JoomPro ou Alibaba)', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) );
	$erp      = array( array( 'Olist Tiny ou Bling: qual o melhor ERP para vender no Mercado Livre', '/guias/melhor-erp-para-mercado-livre/' ) );
	/* Lote 3: os guias novos entram no mesmo bloco "Compare antes". */
	$pesquisa[] = array( 'Quanto custa a JoomPulse: planos e preço com o cupom', '/guias/joompulse-preco/' );
	$pesquisa[] = array( 'O que é a JoomPulse e como usar', '/guias/o-que-e-a-joompulse/' );
	$importar[] = array( 'O que é a JoomPro e como funciona a importação', '/guias/o-que-e-a-joompro/' );
	$importar[] = array( 'Onde achar fornecedor da China para vender no Mercado Livre', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/' );
	$olist      = array_merge( array( array( 'Quanto custa o Olist Tiny: planos e preço com o cupom', '/guias/olist-tiny-preco/' ) ), $erp );
	return array(
		'cupom/joompulse'              => array( 'antes' => '<h2>Resumo</h2>', 'guias' => $pesquisa ),
		'cupom/joompro'                => array( 'antes' => '<h2>Resumo</h2>', 'guias' => $importar ),
		'cupom/olist-tiny'             => array( 'antes' => '<h2>Resumo</h2>', 'guias' => $olist ),
		'cupom/bling'                  => array( 'antes' => '<h2>Resumo</h2>', 'guias' => $erp ),
		'analise/joompulse-e-confiavel' => array( 'antes' => '<h2>Prós e contras</h2>', 'guias' => $pesquisa ),
		'analise/joompro-e-confiavel'  => array( 'antes' => '<h2>Prós e contras</h2>', 'guias' => $importar, 'secao' => 'mfsg_secao_joompro_alibaba' ),
		'analise/olist-e-confiavel'    => array( 'antes' => '<h2>Prós e contras</h2>', 'guias' => $olist ),
		'analise/bling-e-confiavel'    => array( 'antes' => '<h2>Prós e contras</h2>', 'guias' => $erp ),
	);
}

/** Bloco "Compare antes" no estilo do "Antes de assinar" das páginas de cupom. */
function mfsg_ponte_html( $guias ) {
	$o = '';
	foreach ( $guias as $g ) {
		$icone = function_exists( 'mf_cupons_svg' ) ? mf_cupons_svg( 'livro' ) : '';
		$o    .= '<p class="mf-guia mfsg-ponte">' . $icone . '<span>Compare antes: <a href="' . esc_url( home_url( $g[1] ) ) . '">' . esc_html( $g[0] ) . '</a></span></p>';
	}
	return $o;
}

/** Seção que reforça "A JoomPro é confiável?" e responde "JoomPro ou Alibaba?". */
function mfsg_secao_joompro_alibaba() {
	$o  = '<h2>JoomPro ou Alibaba: qual é mais seguro para importar?</h2>';
	$o .= '<p>Os dois são caminhos sérios, com riscos diferentes. No Alibaba.com você compra direto do fornecedor, em dólar, e a proteção vem do Trade Assurance nos pedidos pagos pela plataforma; o resto (Radar, frete, despachante, impostos) fica com a sua empresa. Na JoomPro você paga 30% para iniciar e 70% quando a carga chega ao Brasil, com inspeção antes do embarque e o desembaraço por conta dela. Para a primeira importação, isso tira do seu caminho as etapas em que mais se erra.</p>';
	$o .= mfsg_g_tabela_alibaba() . mfsg_g_fonte_alibaba();
	$o .= '<p>O passo a passo completo, com CNPJ, certificações e custo final, está em ' . mfsg_g_int( 'como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) . '. Seção atualizada em ' . mfcs_time( MFSG_GUIAS_CONFERIDO ) . '.</p>';
	return $o;
}

/** Chave "tipo/slug" da página do plugin Marketfacil Cupons que está sendo vista, ou ''. */
function mfsg_ponte_chave() {
	if ( is_admin() || is_feed() || is_preview() || ! is_singular( array( 'cupom', 'analise' ) ) ) {
		return '';
	}
	$p = get_queried_object();
	if ( ! ( $p instanceof WP_Post ) ) {
		return '';
	}
	$chave = $p->post_type . '/' . $p->post_name;
	return isset( mfsg_pontes()[ $chave ] ) ? $chave : '';
}

/** Antes do roteador do Marketfacil Cupons (99), abre um buffer só nas 8 páginas da lista. */
add_action( 'template_redirect', 'mfsg_buffer_pontes', 2 );
function mfsg_buffer_pontes() {
	$chave = mfsg_ponte_chave();
	if ( '' === $chave || ! function_exists( 'mfcs_time' ) ) {
		return;
	}
	ob_start(
		function ( $html ) use ( $chave ) {
			return mfsg_aplicar_ponte( $html, $chave );
		}
	);
}

/** Põe o bloco (e a seção, se houver) antes do trecho marcado. Sem o trecho, ou se já aplicado, devolve igual. */
function mfsg_aplicar_ponte( $html, $chave ) {
	$cfg = mfsg_pontes()[ $chave ] ?? null;
	if ( ! $cfg || false !== strpos( $html, 'mfsg-ponte' ) ) {
		return $html;
	}
	$pos = strpos( $html, $cfg['antes'] );
	if ( false === $pos ) {
		return $html;
	}
	$bloco = mfsg_ponte_html( $cfg['guias'] );
	if ( ! empty( $cfg['secao'] ) ) {
		$bloco = call_user_func( $cfg['secao'] ) . $bloco;
	}
	return substr_replace( $html, $bloco, $pos, 0 );
}
