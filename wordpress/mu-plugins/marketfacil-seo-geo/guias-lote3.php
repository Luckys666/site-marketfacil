<?php
/**
 * Marketfacil SEO e GEO, lote 3: mais 8 guias em /guias/.
 *
 * Carregado pelo guias.php, que junta estes guias aos do lote 2 em mfsg_guias(). Usa os mesmos
 * ajudantes (mfsg_g_*) e a mesma montagem (mfsg_guia_html), com a moldura do Marketfacil Cursos.
 * Sem as páginas filhas de "guias" publicadas no WordPress, nada muda.
 *
 * Regras do texto: as mesmas do lote 2. Preço e recurso só com fonte oficial e data; o que não deu
 * para conferir saiu do texto. Nenhum marcador "a confirmar": o teste do lote 3 falha se houver um.
 */

defined( 'ABSPATH' ) || exit;

/** Data em que os preços e recursos do lote 3 foram lidos nas páginas oficiais. */
define( 'MFSG_LOTE3_CONFERIDO', '2026-12-11' );

/** Páginas do lote 3: chave = caminho da página no WordPress (get_page_uri). */
function mfsg_guias_lote3() {
	return array(
		'guias/joompulse-preco'                                     => 'mfsg_guia_joompulse_preco',
		'guias/o-que-e-a-joompulse'                                 => 'mfsg_guia_joompulse_o_que_e',
		'guias/produtos-mais-vendidos-no-mercado-livre'             => 'mfsg_guia_mais_vendidos',
		'guias/como-ver-as-vendas-do-concorrente-no-mercado-livre' => 'mfsg_guia_vendas_concorrente',
		'guias/o-que-e-a-joompro'                                   => 'mfsg_guia_joompro_o_que_e',
		'guias/fornecedor-da-china-para-vender-no-mercado-livre'    => 'mfsg_guia_fornecedor_china',
		'guias/olist-tiny-preco'                                    => 'mfsg_guia_olist_preco',
		'guias/melhor-curso-de-mercado-livre-ads'                   => 'mfsg_guia_curso_ads',
	);
}

/** Grupos do hub /guias/, na ordem em que aparecem. Caminhos sem "guias/" na frente. */
function mfsg_guias_grupos() {
	return array(
		'JoomPulse e pesquisa de mercado' => array( 'joompulse-preco', 'o-que-e-a-joompulse', 'produtos-mais-vendidos-no-mercado-livre', 'como-ver-as-vendas-do-concorrente-no-mercado-livre', 'melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre', 'alternativas-ao-nubimetrics' ),
		'JoomPro e importação'            => array( 'o-que-e-a-joompro', 'fornecedor-da-china-para-vender-no-mercado-livre', 'como-importar-da-china-para-vender-no-mercado-livre' ),
		'ERP: Olist Tiny e Bling'         => array( 'olist-tiny-preco', 'melhor-erp-para-mercado-livre' ),
		'Mercado Livre Ads'               => array( 'melhor-curso-de-mercado-livre-ads' ),
	);
}

/** Fontes do lote 3. Cada uma: rótulo, URL, data da leitura. */
function mfsg_g3_fontes_base() {
	$d = MFSG_LOTE3_CONFERIDO;
	return array(
		'jp_planos'   => array( 'JoomPulse, planos e preços (inclui as perguntas sobre pagamento, renovação e cancelamento)', 'https://joompulse.com/planos-e-precos', $d ),
		'jp_ultra'    => array( 'JoomPulse, plano Ultra', 'https://joompulse.com/ultra-plan', $d ),
		'jp_home'     => array( 'Site da JoomPulse (recursos e teste grátis sem cartão)', 'https://joompulse.com/', $d ),
		'jp_ext'      => array( 'JoomPulse, extensão do Chrome', 'https://joompulse.com/chrome-extension', $d ),
		'jp_mcp'      => array( 'JoomPulse, conector MCP para ChatGPT e Claude', 'https://joompulse.com/mcp-connector', $d ),
		'jp_forn'     => array( 'JoomPulse, fornecedores locais', 'https://joompulse.com/fornecedores-locais', $d ),
		'jp_dados'    => array( 'JoomPulse, estimativas por categoria do Mercado Livre (novembro de 2026)', 'https://joompulse.com/recursos/categorias', $d ),
		'jp_cupom'    => array( 'Página do cupom JoomPulse da Marketfacil', home_url( '/cupons/joompulse/' ), '2026-12-10' ),
		'jp_analise'  => array( 'Análise "A JoomPulse é confiável?" da Marketfacil (Reclame Aqui e CNPJ)', home_url( '/analises/joompulse-e-confiavel/' ), '2026-12-09' ),
		'ml_mv_api'   => array( 'Mercado Livre Developers, mais vendidos no Mercado Livre (ranking dos 20 por categoria)', 'https://developers.mercadolivre.com.br/pt_br/mais-vendidos-no-mercado-livre', $d ),
		'ml_mv'       => array( 'Mais vendidos do Mercado Livre', 'https://www.mercadolivre.com.br/mais-vendidos', $d ),
		'ml_tend'     => array( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/', $d ),
		'nubi'        => array( 'Site da Nubimetrics', 'https://www.nubimetrics.com/br/', $d ),
		'avantpro'    => array( 'Site e planos da Avantpro', 'https://avantpro.com.br/', $d ),
		'realtrends'  => array( 'Preços da Real Trends', 'https://www.real-trends.com/br/precos', $d ),
		'jpro_home'   => array( 'Site da JoomPro (como funciona, pagamento e prazos)', 'https://joom.pro/pt-br', $d ),
		'jpro_about'  => array( 'JoomPro, sobre nós (empresa e Joom Group)', 'https://joom.pro/pt-br/about', $d ),
		'jpro_enc'    => array( 'JoomPro, importação por conta própria, conta e ordem ou encomenda', 'https://joom.pro/pt-br/services/importacao-por-conta-ordem-encomenda', $d ),
		'jpro_forn'   => array( 'JoomPro, fornecedores para Mercado Livre e Shopee', 'https://joom.pro/pt-br/services/fornecedores-para-mercado-livre-e-shopee', $d ),
		'jpro_custos' => array( 'JoomPro, custos e impostos da importação da China', 'https://joom.pro/pt-br/services/custos-importacao-china-brasil', $d ),
		'jpro_cupom'  => array( 'Página do cupom JoomPro da Marketfacil', home_url( '/cupons/joompro/' ), '2026-12-10' ),
		'jpro_analise' => array( 'Análise "A JoomPro é confiável?" da Marketfacil (CNPJ e Reclame Aqui)', home_url( '/analises/joompro-e-confiavel/' ), '2026-12-10' ),
		'alibaba'     => array( 'Alibaba.com', 'https://www.alibaba.com/', $d ),
		'alibaba_ta'  => array( 'Alibaba.com, Trade Assurance', 'https://activities.alibaba.com/alibaba/buyer/cp/trade-assurance.php', $d ),
		'1688'        => array( '1688.com', 'https://www.1688.com/', $d ),
		'mic'         => array( 'Made-in-China.com', 'https://www.made-in-china.com/', $d ),
		'radar'       => array( 'Receita Federal, habilitação de pessoa jurídica no Siscomex (Radar)', 'https://www.gov.br/receitafederal/pt-br/assuntos/aduana-e-comercio-exterior/manuais/habilitacao/pessoas/pessoa-juridica', $d ),
		'inmetro'     => array( 'Inmetro, avaliação da conformidade', 'https://www.gov.br/inmetro/pt-br/assuntos/avaliacao-da-conformidade', $d ),
		'olist'       => array( 'Planos do ERP da Olist (Olist Tiny)', 'https://olist.com/planos/', $d ),
		'olist_c'     => array( 'Página do cupom Olist Tiny da Marketfacil (condição com o código)', home_url( '/cupons/olist-tiny/' ), '2026-12-10' ),
		'olist_a'     => array( 'Análise "A Olist é confiável?" da Marketfacil (Reclame Aqui)', home_url( '/analises/olist-e-confiavel/' ), '2026-12-10' ),
		'academy'     => array( 'Mercado Ads Academy, cursos e certificações do Mercado Ads', 'https://academy.mercadoads.com/', $d ),
		'ads_lp'      => array( 'Página oficial do curso Ads Fácil', 'https://lp.marketfacil.com.br/ads-facil', $d ),
		'ads_bom'     => array( 'O curso Ads Fácil é bom? (página da Marketfacil)', home_url( '/cursos/ads-facil-e-bom/' ), $d ),
	);
}

function mfsg_g3_fontes( $chaves ) {
	$base = mfsg_g3_fontes_base();
	$out  = array();
	foreach ( $chaves as $c ) {
		$out[] = $base[ $c ];
	}
	return $out;
}

/** Fonte curta no fim de uma tabela: "Fontes: a, b e c, lidos em 11/12/2026." */
function mfsg_g3_fonte_linha( $chaves, $extra = '' ) {
	$base  = mfsg_g3_fontes_base();
	$partes = array();
	foreach ( $chaves as $c ) {
		$f        = $base[ $c ];
		$partes[] = 0 === strpos( $f[1], home_url( '/' ) ) ? '<a href="' . esc_url( $f[1] ) . '">' . esc_html( $f[0] ) . '</a>' : mfsg_g_ext( $f[0], $f[1] );
	}
	$ult = array_pop( $partes );
	$txt = $partes ? implode( ', ', $partes ) . ' e ' . $ult : $ult;
	return mfsg_g_fonte( 'Fontes: ' . $txt . ', lidos em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . '.' . ( $extra ? ' ' . $extra : '' ) );
}

/* ------------------------------------------------------------------ */
/* JoomPulse                                                           */
/* ------------------------------------------------------------------ */

/** 1. Quanto custa a JoomPulse. */
function mfsg_guia_joompulse_preco() {
	$o  = '<h2>Quanto custa cada plano da JoomPulse?</h2>';
	$o .= '<p>A JoomPulse vende três planos. O Diamond e o Ultra podem ser pagos por mês ou por ano; no anual, o preço por mês cai pela metade. O Enterprise é só anual. Valores da página de planos da JoomPulse em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . '.</p>';
	$o .= mfsg_g_tabela(
		'Planos e preços da JoomPulse',
		array( 'Plano', 'Mensal', 'Anual', 'Licenças', 'O que se destaca' ),
		array(
			array( 'Diamond', 'R$ 664/mês', 'R$ 332/mês, cobrados R$ 3.984 por ano', '1', 'Pesquisa de mercado ilimitada, exportação de dados e 600 solicitações por mês para o conector MCP e a JoomAI. Na página de planos você escolhe o marketplace: Mercado Livre ou Shopee' ),
			array( 'Ultra', 'R$ 2.164/mês', 'R$ 1.082/mês, cobrados R$ 12.984 por ano', '5', 'Tudo do Diamond, mais analista dedicado pelo WhatsApp, análise de concorrência ilimitada, dados das categorias principais e 3.000 solicitações por mês para MCP e JoomAI' ),
			array( 'Enterprise', 'Não tem', 'A partir de R$ 4.108/mês, cobrados R$ 49.300 por ano', '15', 'Para marcas e vendedores com mais de R$ 500 mil em vendas por mês: analista pessoal, relatórios sob medida e uso ampliado de JoomAI e MCP' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jp_planos', 'jp_ultra' ), 'Preço muda: confira na página da JoomPulse antes de assinar.' );

	$o .= '<h2>Quanto fica a JoomPulse com o cupom MARKETFACIL40?</h2>';
	$o .= '<p>O cupom MARKETFACIL40 dá 40% de desconto na assinatura. A tabela abaixo é uma conta da Marketfacil: 40% sobre o preço da página de planos. Quem define em quais planos e ciclos o código vale é a JoomPulse, então confira o total na tela de pagamento antes de pagar.</p>';
	$o .= mfsg_g_tabela(
		'Preço da JoomPulse com 40% de desconto',
		array( 'Plano e ciclo', 'Preço da página', 'Com 40% (conta da Marketfacil)' ),
		array(
			array( 'Diamond mensal', 'R$ 664/mês', 'R$ 398,40/mês' ),
			array( 'Diamond anual', 'R$ 3.984/ano (R$ 332/mês)', 'R$ 2.390,40/ano (R$ 199,20/mês)' ),
			array( 'Ultra mensal', 'R$ 2.164/mês', 'R$ 1.298,40/mês' ),
			array( 'Ultra anual', 'R$ 12.984/ano (R$ 1.082/mês)', 'R$ 7.790,40/ano (R$ 649,20/mês)' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jp_planos', 'jp_cupom' ) );
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );

	$o .= '<h2>Como pagar e cancelar a assinatura da JoomPulse?</h2>';
	$o .= '<p>Segundo as perguntas frequentes da página de planos, lidas em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . ':</p>' . mfcs_li( array(
		'O plano mensal só aceita cartão de crédito. O anual aceita cartão de crédito ou Pix.',
		'O anual pode ser dividido em 12 parcelas no cartão. Se você cancelar antes dos 12 meses, as parcelas que faltam continuam sendo cobradas.',
		'Os dois ciclos renovam sozinhos, a cada mês ou a cada ano, até você cancelar.',
		'Dá para cancelar a qualquer momento, e o acesso vale até o fim do período pago.',
		'A data de pagamento é a do dia em que você assinou. Para mudar, é preciso cancelar e assinar de novo.',
	) );
	$o .= '<p>Anote a data de renovação. Na ' . mfsg_g_int( 'análise "A JoomPulse é confiável?"', '/analises/joompulse-e-confiavel/' ) . ', as reclamações mais recentes no Reclame Aqui falam justamente de renovação, cancelamento e reembolso.</p>';

	$o .= '<h2>A JoomPulse vale a pena?</h2>';
	$o .= '<p>Vale quando a ferramenta muda uma decisão que custa mais do que ela. Uma conta de exemplo: com o cupom, o Diamond anual sai por R$ 199,20 por mês. Se a pesquisa te leva a um produto novo que deixa R$ 20 de lucro por venda, 10 vendas no mês pagam a assinatura. Se ela evita um pedido de estoque de um produto que não venderia, paga vários meses de uma vez.</p>';
	$o .= '<p>Não vale se você ainda não vende, se não vai escolher produto nos próximos dias ou se vai abrir a ferramenta uma vez por mês. Nesses casos, comece pelo teste grátis, que não pede cartão, e pelas ' . mfsg_g_ext( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ) . ', que são grátis.</p>';

	$o .= '<h2>Para quem é cada plano?</h2>' . mfsg_g_perfis( array(
		array( 'Vende sozinho ou com uma pessoa e escolhe produto toda semana', 'Diamond anual com o cupom MARKETFACIL40. É o plano de entrada e o que a Marketfacil indica para a maioria dos vendedores.' ),
		array( 'Quer testar por um mês antes de se comprometer', 'Diamond mensal, depois do teste grátis. Custa o dobro do anual por mês, mas não prende por 12 meses.' ),
		array( 'Tem equipe e precisa de várias pessoas na ferramenta', 'Ultra, com 5 licenças e um analista dedicado.' ),
		array( 'Marca ou vendedor com mais de R$ 500 mil por mês', 'Enterprise, com 15 licenças e relatórios sob medida.' ),
		array( 'Ainda não vende', 'Nenhum plano por enquanto. Use o teste grátis e as ferramentas grátis do Mercado Livre até escolher o primeiro produto.' ),
	) );

	$o .= '<h2>Como testar a JoomPulse antes de pagar?</h2><ol class="mf-passos">';
	$o .= '<li>Abra o teste grátis pela ' . mfsg_g_int( 'página do cupom JoomPulse', '/cupons/joompulse/' ) . '. A JoomPulse pede o número de telefone e não pede cartão.</li>';
	$o .= '<li>Pesquise três categorias que você conhece bem e veja se os números fazem sentido para você.</li>';
	$o .= '<li>Escolha um produto e passe o custo pela calculadora de margem da própria JoomPulse e pela ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . '.</li>';
	$o .= '<li>Se for assinar, use o código <code>MARKETFACIL40</code> e confira os 40% na tela de pagamento.</li></ol>';
	$o .= '<p>Para entender cada recurso antes do teste, veja ' . mfsg_g_int( 'o que é a JoomPulse e como usar', '/guias/o-que-e-a-joompulse/' ) . '.</p>';

	return array(
		'titulo'    => 'Quanto custa a JoomPulse? Planos, preço com cupom e se vale a pena | Marketfacil',
		'desc'      => 'Preço da JoomPulse em cada plano (Diamond, Ultra e Enterprise), no mensal e no anual, quanto fica com o cupom MARKETFACIL40 e para quem compensa.',
		'h1'        => 'Quanto custa a JoomPulse? Planos, preço com cupom e se vale a pena',
		'trilha'    => 'Preço da JoomPulse',
		'resposta'  => 'A JoomPulse tem três planos. O Diamond custa R$ 664 por mês no mensal ou R$ 332 por mês no anual (R$ 3.984 por ano). O Ultra, R$ 2.164 ou R$ 1.082 por mês. O Enterprise parte de R$ 4.108 por mês, só no anual. Há teste grátis sem cartão, e o cupom MARKETFACIL40 dá 40% de desconto.',
		'parceiros' => 'da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Planos da JoomPulse',
			'itens' => array(
				array( 'Diamond', 'https://joompulse.com/planos-e-precos' ),
				array( 'Ultra', 'https://joompulse.com/ultra-plan' ),
				array( 'Enterprise', 'https://joompulse.com/planos-e-precos' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Quanto custa a JoomPulse por mês?', 'r' => 'Em 11/12/2026, o plano Diamond custava R$ 664 por mês no mensal ou R$ 332 por mês no anual (R$ 3.984 por ano). O Ultra custava R$ 2.164 por mês ou R$ 1.082 por mês no anual.' ),
			array( 'p' => 'A JoomPulse tem plano grátis?', 'r' => 'Não tem plano grátis permanente. Tem teste grátis, e a página da JoomPulse diz que ele não precisa de cartão de crédito.' ),
			array( 'p' => 'Quanto fica a JoomPulse com o cupom MARKETFACIL40?', 'r' => 'Com 40% sobre o preço da página, o Diamond mensal sai por R$ 398,40 e o Diamond anual por R$ 2.390,40 no ano (R$ 199,20 por mês). É uma conta da Marketfacil: confira o total na tela de pagamento, porque quem define onde o código vale é a JoomPulse.' ),
			array( 'p' => 'Dá para parcelar a JoomPulse?', 'r' => 'O plano anual pode ser pago em 12 parcelas no cartão de crédito. Se você cancelar antes dos 12 meses, as parcelas restantes continuam.' ),
			array( 'p' => 'A assinatura da JoomPulse renova sozinha?', 'r' => 'Sim. O mensal e o anual renovam automaticamente até você cancelar. Depois de cancelar, o acesso vale até o fim do período pago.' ),
			array( 'p' => 'A JoomPulse vale a pena?', 'r' => 'Vale para quem já vende no Mercado Livre ou na Shopee e escolhe produto com frequência. Para quem ainda não vende, o melhor é começar pelo teste grátis. A Marketfacil é parceira da JoomPulse.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'jp_planos', 'jp_ultra', 'jp_home', 'jp_cupom', 'jp_analise' ) ),
		'relac'     => array(
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
			array( 'O que é a JoomPulse e como usar', '/guias/o-que-e-a-joompulse/' ),
			array( 'A JoomPulse é confiável?', '/analises/joompulse-e-confiavel/' ),
			array( 'Alternativas ao Nubimetrics: JoomPulse vs Nubimetrics', '/guias/alternativas-ao-nubimetrics/' ),
			array( 'Melhor ferramenta de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ),
		),
	);
}

/** 2. O que é a JoomPulse e como usar. */
function mfsg_guia_joompulse_o_que_e() {
	$o  = '<h2>O que a JoomPulse faz?</h2>';
	$o .= '<p>A JoomPulse mostra o mercado do Mercado Livre e da Shopee de fora para dentro: o que vende, quem vende, a que preço e em quais categorias ainda há espaço. Ela não vê o painel da sua conta. Recursos listados no site da JoomPulse em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . ':</p>';
	$o .= mfsg_g_tabela(
		'Recursos da JoomPulse',
		array( 'Recurso', 'Para que serve' ),
		array(
			array( 'Análise de categorias', 'Ver quais categorias e nichos vendem mais, quantos vendedores disputam cada uma e como datas e estações mudam as vendas' ),
			array( 'Busca de produtos', 'Filtrar produtos por tipo de envio, tempo de anúncio no ar, avaliações e vendas para achar oportunidades' ),
			array( 'Busca de vendedores', 'Achar um vendedor pelo nome e ver o desempenho dele' ),
			array( 'Calculadora de margem', 'Calcular o lucro com comissão, frete, impostos e preço de compra' ),
			array( 'Busca por imagem', 'Enviar a foto de um produto e ver o potencial de venda dele no Mercado Livre' ),
			array( 'Fornecedores locais e importação', 'Catálogo de produtos de fornecedores do Brasil e opções de importação pela JoomPro, com o custo de compra ao lado dos dados de venda' ),
			array( 'Extensão do Chrome', 'Ver vendas, faturamento, preço, concorrência e taxas na própria página do Mercado Livre e da Shopee' ),
			array( 'Conector MCP e JoomAI', 'Perguntar sobre o mercado no ChatGPT, no Claude ou na assistente da própria JoomPulse e receber a análise com os dados' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jp_home', 'jp_ext', 'jp_mcp', 'jp_forn' ) );

	$o .= '<h2>Como usar a JoomPulse, passo a passo?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Crie a conta.</strong> No site da JoomPulse, informe o telefone para receber a senha de acesso. O teste grátis não pede cartão.</li>';
	$o .= '<li><strong>Comece pelas categorias.</strong> Abra a análise de categorias, escolha a sua e veja faturamento estimado, número de vendedores e sazonalidade.</li>';
	$o .= '<li><strong>Filtre produtos.</strong> Na busca de produtos, filtre por vendas, tempo de anúncio e tipo de envio para achar itens novos que já vendem bem.</li>';
	$o .= '<li><strong>Olhe os concorrentes.</strong> Abra os vendedores que lideram o produto e veja categorias, preços e estratégia de envio.</li>';
	$o .= '<li><strong>Faça a conta.</strong> Ponha o custo na calculadora de margem e confira na ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . '.</li>';
	$o .= '<li><strong>Instale a extensão.</strong> Com a extensão do Chrome, os dados aparecem na página do anúncio enquanto você navega no marketplace.</li></ol>';

	$o .= '<h2>Como usar a JoomPulse no ChatGPT ou no Claude?</h2>';
	$o .= '<p>A JoomPulse tem um conector MCP: você liga a sua conta ao ChatGPT ou ao Claude e pergunta em português. Segundo a página do conector, o endereço é <code>https://joompulse.com/mcp-v2</code>. No Claude, vá em Configurações, Conectores, adicione um conector personalizado com o nome JoomPulse, cole o endereço e autorize com a sua conta. Exemplos de pergunta da própria JoomPulse: "Analise a concorrência na categoria de Lápis no Mercado Livre" e "Faça uma análise de sazonalidade da categoria de Cartas Colecionáveis no Brasil". O Diamond inclui 600 solicitações por mês para o conector e a JoomAI.</p>';

	$o .= '<h2>Os números de vendas da JoomPulse são exatos?</h2>';
	$o .= '<p>Não. A JoomPulse lê o que é público no marketplace e estima as vendas e o faturamento. O Mercado Livre não publica as vendas de cada vendedor. Use os números para comparar produtos, categorias e tendências, e não como o faturamento oficial de um concorrente. Isso vale para qualquer ferramenta do tipo, como mostra ' . mfsg_g_int( 'como ver as vendas do concorrente no Mercado Livre', '/guias/como-ver-as-vendas-do-concorrente-no-mercado-livre/' ) . '.</p>';

	$o .= '<h2>Para quem é a JoomPulse?</h2>' . mfsg_g_perfis( array(
		array( 'Já vende no Mercado Livre ou na Shopee e vai escolher os próximos produtos', 'É o uso principal. Com o cupom MARKETFACIL40, a assinatura tem 40% de desconto.' ),
		array( 'Pensa em importar', 'A JoomPulse é do mesmo grupo da JoomPro e mostra opções de importação ao lado dos dados de venda. Valide o produto antes de pedir cotação.' ),
		array( 'Usa ChatGPT ou Claude no dia a dia', 'O conector MCP leva os dados para a conversa, sem exportar planilha.' ),
		array( 'Ainda não vende', 'Use só o teste grátis por enquanto. Os planos estão em ' . mfsg_g_int( 'quanto custa a JoomPulse', '/guias/joompulse-preco/' ) . '.' ),
	) );

	$o .= '<h2>Quem está por trás da JoomPulse?</h2>';
	$o .= '<p>A JoomPulse é do Joom Group, o mesmo da JoomPro e do marketplace Joom. No site, a empresa aparece como JoomPro Brazil LTDA, em Florianópolis (SC). No Reclame Aqui, a JoomPulse tinha reputação Ótima, nota 8,13 de 01/06 a 30/11/2026, lida em 09/12/2026. Os detalhes estão na ' . mfsg_g_int( 'análise "A JoomPulse é confiável?"', '/analises/joompulse-e-confiavel/' ) . '. A Marketfacil é parceira da JoomPulse.</p>';
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );

	return array(
		'titulo'    => 'O que é a JoomPulse e como usar no Mercado Livre e na Shopee | Marketfacil',
		'desc'      => 'O que é a JoomPulse, o que cada recurso faz, como usar passo a passo, como ligar ao ChatGPT e ao Claude e se os números de vendas são exatos.',
		'h1'        => 'O que é a JoomPulse e como usar para vender no Mercado Livre e na Shopee',
		'trilha'    => 'O que é a JoomPulse',
		'resposta'  => 'A JoomPulse é uma plataforma de dados de mercado do Mercado Livre e da Shopee, do Joom Group. Ela mostra categorias, produtos, vendedores, preços e estimativas de vendas para você escolher o que vender e estudar concorrentes. Funciona no site, numa extensão do Chrome e num conector para ChatGPT e Claude, com teste grátis sem cartão.',
		'parceiros' => 'da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Formas de usar a JoomPulse',
			'itens' => array(
				array( 'Painel no site da JoomPulse', 'https://joompulse.com/' ),
				array( 'Extensão do Chrome', 'https://joompulse.com/chrome-extension' ),
				array( 'Conector MCP para ChatGPT e Claude', 'https://joompulse.com/mcp-connector' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'O que é a JoomPulse?', 'r' => 'É uma plataforma de dados de mercado do Mercado Livre e da Shopee, do Joom Group. Mostra categorias, produtos, vendedores, preços e estimativas de vendas.' ),
			array( 'p' => 'A JoomPulse é grátis?', 'r' => 'Não. Tem teste grátis sem cartão e planos pagos a partir de R$ 332 por mês no anual (Diamond, preço de 11/12/2026). Com o cupom MARKETFACIL40, 40% de desconto.' ),
			array( 'p' => 'A JoomPulse funciona na Shopee?', 'r' => 'Sim. O site e a extensão do Chrome da JoomPulse cobrem o Mercado Livre e a Shopee.' ),
			array( 'p' => 'Como instalar a extensão da JoomPulse?', 'r' => 'Abra a página da extensão no site da JoomPulse, clique em adicionar ao Chrome e faça o login. Depois, os dados aparecem nas páginas de produto e de busca do Mercado Livre e da Shopee.' ),
			array( 'p' => 'A JoomPulse mostra as vendas exatas dos concorrentes?', 'r' => 'Não. As vendas e o faturamento são estimativas feitas com dados públicos. Servem para comparar produtos e categorias.' ),
			array( 'p' => 'JoomPulse e JoomPro são a mesma empresa?', 'r' => 'São do mesmo grupo, o Joom Group. A JoomPulse é de dados de mercado; a JoomPro, de importação para empresas.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'jp_home', 'jp_ext', 'jp_mcp', 'jp_forn', 'jp_planos', 'jp_analise' ) ),
		'relac'     => array(
			array( 'Quanto custa a JoomPulse', '/guias/joompulse-preco/' ),
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
			array( 'A JoomPulse é confiável?', '/analises/joompulse-e-confiavel/' ),
			array( 'Produtos mais vendidos no Mercado Livre', '/guias/produtos-mais-vendidos-no-mercado-livre/' ),
			array( 'O que é a JoomPro', '/guias/o-que-e-a-joompro/' ),
		),
	);
}

/** 3. Produtos mais vendidos no Mercado Livre. */
function mfsg_guia_mais_vendidos() {
	$o  = '<h2>Quais categorias mais vendem no Mercado Livre?</h2>';
	$o .= '<p>A tabela mostra as 10 categorias principais com maior faturamento estimado em novembro de 2026, mês da Black Friday. São estimativas da JoomPulse, feitas com dados públicos, e não números oficiais do Mercado Livre. Lidas em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . '.</p>';
	$o .= mfsg_g_tabela(
		'Categorias com maior faturamento estimado no Mercado Livre em novembro de 2026',
		array( 'Categoria', 'Faturamento estimado', 'Pedidos estimados', 'Valor médio por pedido' ),
		array(
			array( '1. Casa, Móveis e Decoração', 'R$ 4,0 bilhões', '39,9 milhões', 'R$ 100' ),
			array( '2. Acessórios para Veículos', 'R$ 2,8 bilhões', '17,8 milhões', 'R$ 156' ),
			array( '3. Eletrodomésticos', 'R$ 2,5 bilhões', '8,0 milhões', 'R$ 317' ),
			array( '4. Informática', 'R$ 1,9 bilhão', '5,9 milhões', 'R$ 321' ),
			array( '5. Celulares e Telefones', 'R$ 1,7 bilhão', '5,1 milhões', 'R$ 332' ),
			array( '6. Calçados, Roupas e Bolsas', 'R$ 1,6 bilhão', '20,0 milhões', 'R$ 80' ),
			array( '7. Beleza e Cuidado Pessoal', 'R$ 1,4 bilhão', '16,4 milhões', 'R$ 85' ),
			array( '8. Eletrônicos, Áudio e Vídeo', 'R$ 1,2 bilhão', '4,4 milhões', 'R$ 278' ),
			array( '9. Esportes e Fitness', 'R$ 1,2 bilhão', '8,7 milhões', 'R$ 133' ),
			array( '10. Ferramentas', 'R$ 1,1 bilhão', '7,2 milhões', 'R$ 149' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jp_dados' ), 'Faturamento e pedidos arredondados. Novembro tem a Black Friday: em Casa, Móveis e Decoração, o faturamento estimado subiu 34% sobre outubro; em Eletrodomésticos, 38%.' );
	$o .= '<p>Casa, Móveis e Decoração lidera em faturamento e em pedidos, mas também é a mais disputada: a mesma fonte estima mais de 430 mil vendedores ativos na categoria no mês. Calçados, Roupas e Bolsas tem muitos pedidos e valor médio baixo, de cerca de R$ 80. Celulares e Informática faturam alto com menos pedidos, porque cada venda vale mais de R$ 300.</p>';

	$o .= '<h2>Como ver os produtos mais vendidos de cada categoria?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Página Mais vendidos do Mercado Livre.</strong> É grátis e mostra o ranking por categoria. Segundo a documentação do Mercado Livre, o ranking traz os 20 mais vendidos de cada categoria final (a que não tem subcategorias).</li>';
	$o .= '<li><strong>Tendências do Mercado Livre.</strong> Mostra as buscas que mais cresceram na semana. Diz o que as pessoas procuram, não o que compram.</li>';
	$o .= '<li><strong>Ferramenta de dados.</strong> Na JoomPulse, a análise de categorias e a busca de produtos mostram vendas e faturamento estimados, preço médio, número de vendedores e a evolução ao longo dos meses.</li>';
	$o .= '<li><strong>Cruze com a sua margem.</strong> Ponha o custo do produto e as tarifas na ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . ' antes de comprar estoque.</li></ol>';
	$o .= mfsg_g3_fonte_linha( array( 'ml_mv', 'ml_mv_api', 'ml_tend' ) );

	$o .= '<h2>O produto mais vendido é o melhor para você vender?</h2>';
	$o .= '<p>Nem sempre. O topo do ranking costuma ter marca forte, anúncio de catálogo disputado pelo preço e vendedores com Full e reputação alta. Para quem está começando, um produto da segunda ou terceira página de uma subcategoria, com poucas lojas grandes e margem boa, pode render mais do que brigar pelo primeiro lugar. Olhe três coisas além das vendas: quantos vendedores disputam o produto, se ele está concentrado em poucas lojas e quanto sobra depois das tarifas e do frete.</p>';

	$o .= '<h2>Para quem é cada caminho?</h2>' . mfsg_g_perfis( array(
		array( 'Está pesquisando a primeira ideia', 'Mais vendidos e Tendências do Mercado Livre. São grátis e dão uma boa noção do que está em alta.' ),
		array( 'Vai comprar estoque ou importar', 'Uma ferramenta de dados como a JoomPulse, para ver as vendas estimadas, a concorrência e a evolução antes de investir. Com o cupom MARKETFACIL40, 40% de desconto.' ),
		array( 'Quer comparar ferramentas antes', 'Veja a comparação de preços e testes grátis em ' . mfsg_g_int( 'melhor ferramenta de pesquisa de mercado', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ) . '.' ),
	) );
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );

	return array(
		'titulo'    => 'Produtos mais vendidos no Mercado Livre: categorias e como pesquisar | Marketfacil',
		'desc'      => 'As 10 categorias que mais faturaram no Mercado Livre em novembro, segundo estimativas da JoomPulse, e como ver os produtos mais vendidos de cada uma.',
		'h1'        => 'Quais são os produtos mais vendidos no Mercado Livre?',
		'trilha'    => 'Produtos mais vendidos',
		'resposta'  => 'Pelas estimativas da JoomPulse para novembro de 2026, as categorias que mais faturaram no Mercado Livre foram Casa, Móveis e Decoração, Acessórios para Veículos, Eletrodomésticos, Informática e Celulares. Para ver os produtos campeões de cada categoria, use a página Mais vendidos do Mercado Livre, que mostra os 20 primeiros, ou uma ferramenta como a JoomPulse.',
		'parceiros' => 'da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Onde ver os produtos mais vendidos do Mercado Livre',
			'itens' => array(
				array( 'Mais vendidos do Mercado Livre', 'https://www.mercadolivre.com.br/mais-vendidos' ),
				array( 'Tendências do Mercado Livre', 'https://tendencias.mercadolivre.com.br/' ),
				array( 'Análise de categorias da JoomPulse', 'https://joompulse.com/recursos/categorias' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Qual a categoria que mais vende no Mercado Livre?', 'r' => 'Pelas estimativas da JoomPulse para novembro de 2026, Casa, Móveis e Decoração, com cerca de R$ 4,0 bilhões de faturamento e 39,9 milhões de pedidos estimados no mês.' ),
			array( 'p' => 'Onde ver os mais vendidos do Mercado Livre?', 'r' => 'Na página Mais vendidos do próprio Mercado Livre, que é grátis e mostra o ranking dos 20 primeiros por categoria. Para ver vendas e faturamento estimados, use uma ferramenta como a JoomPulse.' ),
			array( 'p' => 'O ranking de mais vendidos mostra quantas unidades cada produto vendeu?', 'r' => 'Não. O ranking mostra a posição. Quantidade e faturamento por mês só aparecem como estimativa em ferramentas de dados.' ),
			array( 'p' => 'Devo vender o produto mais vendido da categoria?', 'r' => 'Nem sempre. Veja quantos vendedores disputam o produto, se ele está concentrado em poucas lojas e quanto sobra depois das tarifas e do frete.' ),
			array( 'p' => 'Os números desta página são oficiais?', 'r' => 'Não. São estimativas da JoomPulse para novembro de 2026, lidas em 11/12/2026. O Mercado Livre não publica o faturamento por categoria.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'jp_dados', 'ml_mv', 'ml_mv_api', 'ml_tend', 'jp_home' ) ),
		'relac'     => array(
			array( 'Como ver as vendas do concorrente no Mercado Livre', '/guias/como-ver-as-vendas-do-concorrente-no-mercado-livre/' ),
			array( 'O que é a JoomPulse e como usar', '/guias/o-que-e-a-joompulse/' ),
			array( 'Melhor ferramenta de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ),
			array( 'Fornecedor da China para vender no Mercado Livre', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/' ),
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
		),
	);
}

/** 4. Como ver as vendas do concorrente no Mercado Livre. */
function mfsg_guia_vendas_concorrente() {
	$o  = '<h2>O que o Mercado Livre mostra de graça sobre o concorrente?</h2>';
	$o .= mfsg_g_tabela(
		'O que dá para ver de um concorrente no próprio Mercado Livre',
		array( 'Onde olhar', 'O que mostra', 'O que não mostra' ),
		array(
			array( 'Página do anúncio', 'Preço, opções de frete, avaliações e um número de vendidos arredondado', 'Em que período as vendas aconteceram e quanto o anúncio vende por mês' ),
			array( 'Perfil do vendedor', 'Reputação, medalha e há quanto tempo vende', 'Faturamento e vendas por produto' ),
			array( 'Mais vendidos', 'A posição dos 20 primeiros produtos de cada categoria', 'Quantas unidades cada um vendeu' ),
			array( 'Tendências', 'As buscas que mais cresceram na semana', 'Vendas' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'ml_mv', 'ml_mv_api', 'ml_tend' ) );
	$o .= '<p>Ou seja: dá para saber quem está na frente, mas não quanto ele vende. Para isso, as ferramentas de dados acompanham os anúncios todos os dias e estimam as vendas e o faturamento.</p>';

	$o .= '<h2>Como estimar as vendas de um concorrente, passo a passo?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Liste os concorrentes.</strong> Busque o seu produto no Mercado Livre e anote os 5 a 10 vendedores que aparecem primeiro, com e sem anúncio patrocinado.</li>';
	$o .= '<li><strong>Abra os anúncios numa ferramenta de dados.</strong> Na JoomPulse, a extensão do Chrome mostra vendas, faturamento e preço estimados na própria página do anúncio; a busca de vendedores mostra o desempenho da loja inteira.</li>';
	$o .= '<li><strong>Compare no tempo.</strong> Veja a evolução das vendas e do preço nos últimos meses. Um concorrente que baixou preço e subiu vendas está comprando posição.</li>';
	$o .= '<li><strong>Olhe a estratégia, não só o número.</strong> Tipo de anúncio (Clássico ou Premium), Full, catálogo, kits e variações explicam boa parte da diferença.</li>';
	$o .= '<li><strong>Faça a sua conta.</strong> Com o preço do concorrente, calcule a sua margem na ' . mfsg_g_int( 'calculadora de preços do Mercado Livre', '/calculadoras/calculadora-de-precos-mercado-livre/' ) . ' antes de entrar na disputa.</li></ol>';

	$o .= '<h2>Quais ferramentas mostram as vendas dos concorrentes?</h2>';
	$o .= mfsg_g_tabela(
		'Ferramentas que estimam as vendas de concorrentes no Mercado Livre',
		array( 'Ferramenta', 'Como mostra', 'Preço (fonte e data abaixo)' ),
		array(
			array( 'JoomPulse', 'Painel, extensão do Chrome e conector para ChatGPT e Claude; Mercado Livre e Shopee', 'Diamond a R$ 664/mês ou R$ 332/mês no anual; 40% com o cupom <code>MARKETFACIL40</code>' ),
			array( 'Nubimetrics', 'Painel com módulos de mercado e concorrência; só Mercado Livre', 'Não publicado no site' ),
			array( 'Avantpro', 'Extensão do navegador e painéis; Mercado Livre, Shopee e Amazon', 'R$ 59,90/mês ou R$ 599/ano por marketplace' ),
			array( 'Real Trends', 'Gestão da conta com análise de mercado; Mercado Livre', 'De R$ 115 a R$ 445/mês pela faixa de vendas, sem impostos' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jp_planos', 'nubi', 'avantpro', 'realtrends' ), 'A comparação completa, com teste grátis, está em ' . mfsg_g_int( 'melhor ferramenta de pesquisa de mercado para o Mercado Livre', '/guias/melhor-ferramenta-de-pesquisa-de-mercado-mercado-livre/' ) . '.' );

	$o .= '<h2>As vendas que as ferramentas mostram são exatas?</h2>';
	$o .= '<p>Não. O Mercado Livre não publica as vendas de cada vendedor, então toda ferramenta calcula uma estimativa com o que é público. Duas ferramentas podem dar números diferentes para o mesmo anúncio. Use os números para comparar concorrentes entre si e para ver a tendência, e desconfie de quem promete o "faturamento real" de outra loja.</p>';

	$o .= '<h2>Para quem é cada opção?</h2>' . mfsg_g_perfis( array(
		array( 'Quer só saber quem está na frente', 'O próprio Mercado Livre: busca, Mais vendidos e o perfil do vendedor. É grátis.' ),
		array( 'Quer estimar vendas e acompanhar concorrentes no Mercado Livre e na Shopee', 'JoomPulse, que é a ferramenta que a Marketfacil indica. Tem teste grátis sem cartão e 40% de desconto com o cupom MARKETFACIL40.' ),
		array( 'Já usa a Nubimetrics', 'Veja a comparação direta em ' . mfsg_g_int( 'JoomPulse vs Nubimetrics', '/guias/alternativas-ao-nubimetrics/' ) . '.' ),
	) );
	$o .= mfsg_g_cupom( 'JoomPulse', 'MARKETFACIL40', 'dá 40% de desconto na assinatura da JoomPulse. Código conferido em 10/12/2026.', '/cupons/joompulse/' );

	return array(
		'titulo'    => 'Como ver as vendas do concorrente no Mercado Livre | Marketfacil',
		'desc'      => 'O que o Mercado Livre mostra de graça sobre um concorrente, como estimar as vendas dele passo a passo e quais ferramentas fazem isso, com preço.',
		'h1'        => 'Como ver as vendas do concorrente no Mercado Livre',
		'trilha'    => 'Vendas do concorrente',
		'resposta'  => 'O Mercado Livre não mostra quanto um concorrente vende por mês: o anúncio traz só um número arredondado de vendidos, sem período. Para estimar as vendas mensais, o faturamento e a evolução de um concorrente, use uma ferramenta de dados como a JoomPulse, a Nubimetrics ou a Avantpro, lembrando que os números são estimativas.',
		'parceiros' => 'da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Ferramentas para estimar as vendas de concorrentes no Mercado Livre',
			'itens' => array(
				array( 'JoomPulse', 'https://joompulse.com/' ),
				array( 'Nubimetrics', 'https://www.nubimetrics.com/br/' ),
				array( 'Avantpro', 'https://avantpro.com.br/' ),
				array( 'Real Trends', 'https://www.real-trends.com/br/' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Dá para ver quanto um concorrente vende no Mercado Livre?', 'r' => 'Não pelo próprio Mercado Livre. O anúncio mostra um número arredondado de vendidos, sem o período. Ferramentas de dados estimam as vendas por mês.' ),
			array( 'p' => 'Qual ferramenta mostra as vendas dos concorrentes?', 'r' => 'JoomPulse, Nubimetrics, Avantpro e Real Trends, entre outras. A Marketfacil indica a JoomPulse, que cobre Mercado Livre e Shopee e tem teste grátis sem cartão. A Marketfacil é parceira da JoomPulse.' ),
			array( 'p' => 'As vendas estimadas são confiáveis?', 'r' => 'Servem para comparar e ver tendência. Não são o faturamento oficial: cada ferramenta calcula a sua estimativa com dados públicos.' ),
			array( 'p' => 'Dá para ver as vendas do concorrente na Shopee?', 'r' => 'A JoomPulse e a Avantpro também mostram dados da Shopee, segundo os sites delas.' ),
			array( 'p' => 'Tem cupom para ferramenta de análise de concorrentes?', 'r' => 'Tem: MARKETFACIL40, com 40% de desconto na JoomPulse. Veja a <a href="' . esc_url( home_url( '/cupons/joompulse/' ) ) . '">página do cupom JoomPulse</a>.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'ml_mv', 'ml_mv_api', 'ml_tend', 'jp_ext', 'jp_planos', 'nubi', 'avantpro', 'realtrends' ) ),
		'relac'     => array(
			array( 'O que é a JoomPulse e como usar', '/guias/o-que-e-a-joompulse/' ),
			array( 'Produtos mais vendidos no Mercado Livre', '/guias/produtos-mais-vendidos-no-mercado-livre/' ),
			array( 'Alternativas ao Nubimetrics: JoomPulse vs Nubimetrics', '/guias/alternativas-ao-nubimetrics/' ),
			array( 'Como clonar anúncio do concorrente no Mercado Livre', '/martketplaces/clonar-anuncio-concorrente-mercado-livre/' ),
			array( 'Cupom JoomPulse MARKETFACIL40', '/cupons/joompulse/' ),
		),
	);
}

/* ------------------------------------------------------------------ */
/* JoomPro e fornecedores                                              */
/* ------------------------------------------------------------------ */

/** 5. O que é a JoomPro e como funciona. */
function mfsg_guia_joompro_o_que_e() {
	$o  = '<h2>Como funciona a JoomPro, passo a passo?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Escolha no catálogo.</strong> Você busca produtos de fornecedores da China ou do Brasil, por categoria, por foto ou com filtro de pedido mínimo, e vê o custo final estimado em reais.</li>';
	$o .= '<li><strong>Faça o pedido.</strong> A JoomPro confere a disponibilidade com os fornecedores verificados, negocia preço e condições e apresenta a estimativa do custo final.</li>';
	$o .= '<li><strong>Pague a entrada.</strong> No pagamento padrão, 30% para iniciar a produção.</li>';
	$o .= '<li><strong>Inspeção antes do embarque.</strong> Qualidade, quantidade e especificações são conferidas antes do envio.</li>';
	$o .= '<li><strong>Frete e desembaraço.</strong> A JoomPro consolida a carga, cuida do frete internacional, dos documentos, dos impostos e do Siscomex.</li>';
	$o .= '<li><strong>Entrega no seu estoque.</strong> Entrega porta a porta, com acompanhamento do pedido e suporte em português. O saldo de 70% é pago quando a carga chega ao Brasil.</li></ol>';
	$o .= mfsg_g3_fonte_linha( array( 'jpro_home' ) );

	$o .= '<h2>Quanto custa importar pela JoomPro e como se paga?</h2>';
	$o .= '<p>A JoomPro não publica uma tabela de taxa: cada cotação vem em reais com produto, frete, impostos e o serviço somados, antes de você confirmar. O que o site publica são as formas de pagamento e os mínimos:</p>';
	$o .= mfsg_g_tabela(
		'Formas de pagamento e prazos da JoomPro',
		array( 'Item', 'Como funciona, segundo a JoomPro' ),
		array(
			array( 'Pagamento padrão', '30% para iniciar a produção e 70% quando os produtos chegam ao Brasil (nas compras locais, depois da validação do fornecedor)' ),
			array( 'Prazo-60', '30% na compra e os 70% por boleto 60 dias depois de receber o pedido, sujeito à análise de crédito' ),
			array( 'Prazo estendido', 'Pedidos acima de R$ 1.155.000: 30% de entrada e o saldo em até 90 dias depois da entrega, sujeito a aprovação de crédito' ),
			array( 'Meios de pagamento', 'Pix, transferência bancária ou cartão de crédito' ),
			array( 'Pedido para testar', 'Envio aéreo de pequenas quantidades em até 30 dias, ou estoque no Brasil com entrega em até 15 dias' ),
			array( 'Importação marítima', 'A partir de R$ 2.000' ),
			array( 'Cupom da Marketfacil', '<code>MARKETFACIL10</code>: 10% na primeira compra' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'jpro_home', 'jpro_custos', 'jpro_cupom' ) );
	$o .= mfsg_g_cupom( 'JoomPro', 'MARKETFACIL10', 'dá 10% de desconto na primeira compra (primeira importação) na JoomPro. Código conferido em 10/12/2026.', '/cupons/joompro/' );

	$o .= '<h2>Preciso de Radar para importar pela JoomPro?</h2>';
	$o .= '<p>Não, segundo a JoomPro. Ela trabalha na importação por encomenda: importa em nome dela, com o CNPJ dela na declaração de importação, e vende o produto para a sua empresa no Brasil com nota fiscal. Você define produto, fornecedor, especificações e quantidade. Na importação por conta própria e na por conta e ordem, a sua empresa precisa estar habilitada no Radar da Receita Federal. Para revender no Mercado Livre com nota, você continua precisando de CNPJ.</p>';
	$o .= mfsg_g3_fonte_linha( array( 'jpro_enc', 'radar' ) );

	$o .= '<h2>Para quem é a JoomPro?</h2>' . mfsg_g_perfis( array(
		array( 'Vende no Mercado Livre ou na Shopee com CNPJ e quer a primeira importação', 'É o caso principal: sem Radar, sem despachante e com o custo em reais antes de fechar. Com o cupom MARKETFACIL10, 10% na primeira compra.' ),
		array( 'Quer testar um produto com poucas unidades', 'O envio aéreo de pequenas quantidades leva até 30 dias, segundo o site.' ),
		array( 'Precisa de caixa para girar o estoque', 'O Prazo-60 deixa pagar o saldo 60 dias depois da entrega, sujeito a crédito.' ),
		array( 'Já importa com Radar, agente de carga e despachante', 'Compare a cotação da JoomPro com a compra direta. A diferença entre os caminhos está em ' . mfsg_g_int( 'como importar da China (JoomPro ou Alibaba)', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) . '.' ),
		array( 'Compra no CPF', 'A JoomPro é para empresas. Para revender com nota no Mercado Livre, abra o CNPJ antes.' ),
	) );

	$o .= '<h2>A JoomPro é confiável?</h2>';
	$o .= '<p>A JoomPro é a empresa de importação do Joom Group, com escritórios no Brasil, na China, em Hong Kong e em Portugal, segundo o site. No Brasil, é a JoomPro Brasil Ltda, em Florianópolis (SC). No Reclame Aqui, tinha reputação Ótima, nota 8,0 de 01/06 a 30/11/2026, lida em 10/12/2026. A ' . mfsg_g_int( 'análise "A JoomPro é confiável?"', '/analises/joompro-e-confiavel/' ) . ' mostra os pontos de atenção. A Marketfacil é parceira da JoomPro.</p>';
	$o .= '<p>Antes de importar, valide se o produto vende: ' . mfsg_g_int( 'o que é a JoomPulse', '/guias/o-que-e-a-joompulse/' ) . ', a ferramenta de dados do mesmo grupo, mostra as vendas estimadas no Mercado Livre e na Shopee.</p>';

	return array(
		'titulo'    => 'O que é a JoomPro e como funciona a importação por ela | Marketfacil',
		'desc'      => 'O que é a JoomPro, como funciona o pedido passo a passo, formas de pagamento (30% e 70%, Prazo-60), se precisa de Radar e para quem compensa.',
		'h1'        => 'O que é a JoomPro e como funciona a importação por ela',
		'trilha'    => 'O que é a JoomPro',
		'resposta'  => 'A JoomPro é a plataforma de importação do Joom Group para empresas. Você escolhe produtos de fornecedores da China ou do Brasil, vê o custo em reais com impostos e frete e faz o pedido. Ela negocia com o fornecedor, inspeciona a carga, cuida do frete e do desembaraço e entrega no seu estoque com nota fiscal.',
		'parceiros' => 'da JoomPro e da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Formas de pagamento da JoomPro',
			'itens' => array(
				array( 'Pagamento padrão (30% e 70%)', 'https://joom.pro/pt-br' ),
				array( 'Prazo-60', 'https://joom.pro/pt-br/services/pagamento-a-prazo' ),
				array( 'Prazo estendido', 'https://joom.pro/pt-br' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'O que é a JoomPro?', 'r' => 'É a plataforma de importação do Joom Group para empresas. Cuida do fornecedor, da inspeção, do frete, do desembaraço e da entrega no seu estoque, com o custo em reais.' ),
			array( 'p' => 'Como funciona o pagamento na JoomPro?', 'r' => 'No padrão, 30% para iniciar a produção e 70% quando a carga chega ao Brasil. Há o Prazo-60, com o saldo 60 dias depois da entrega, sujeito a crédito.' ),
			array( 'p' => 'Preciso de Radar para comprar na JoomPro?', 'r' => 'Não, segundo a JoomPro: ela importa por encomenda, em nome dela, e vende para a sua empresa com nota fiscal. Você precisa de CNPJ.' ),
			array( 'p' => 'Qual o pedido mínimo da JoomPro?', 'r' => 'Depende do produto: o catálogo tem filtro de pedido mínimo. A importação marítima padrão começa em R$ 2.000, e há envio aéreo de pequenas quantidades para teste.' ),
			array( 'p' => 'Quanto tempo demora a entrega da JoomPro?', 'r' => 'O envio aéreo de pequenas quantidades leva até 30 dias, e os produtos com estoque no Brasil chegam em até 15 dias, segundo o site. O marítimo demora mais.' ),
			array( 'p' => 'Tem cupom da JoomPro?', 'r' => 'Tem: MARKETFACIL10, com 10% na primeira compra. Veja a <a href="' . esc_url( home_url( '/cupons/joompro/' ) ) . '">página do cupom JoomPro</a>.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'jpro_home', 'jpro_about', 'jpro_enc', 'jpro_custos', 'radar', 'jpro_cupom', 'jpro_analise' ) ),
		'relac'     => array(
			array( 'Cupom JoomPro MARKETFACIL10', '/cupons/joompro/' ),
			array( 'A JoomPro é confiável?', '/analises/joompro-e-confiavel/' ),
			array( 'Como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
			array( 'Fornecedor da China para vender no Mercado Livre', '/guias/fornecedor-da-china-para-vender-no-mercado-livre/' ),
			array( 'Calculadora de importação', '/calculadoras/calculadora-de-importacao-simplificada/' ),
		),
	);
}

/** 6. Fornecedor da China para vender no Mercado Livre. */
function mfsg_guia_fornecedor_china() {
	$o  = '<h2>Onde achar fornecedor da China para vender no Mercado Livre?</h2>';
	$o .= mfsg_g_tabela(
		'Onde achar fornecedor da China',
		array( 'Canal', 'Como funciona', 'Nota fiscal para revender', 'Ponto de atenção' ),
		array(
			array( 'Alibaba.com', 'Atacado direto de fábricas e atacadistas, em inglês e em dólar', 'Só se a sua empresa importar, com Radar, ou por uma importadora', 'Use pedidos pagos pela plataforma com o Trade Assurance' ),
			array( '1688.com', 'Atacado do mercado interno da China, do mesmo grupo do Alibaba, em chinês', 'Só por uma importadora ou com a sua empresa habilitada', 'Fornecedores vendem para dentro da China: a compra e o envio dependem de intermediário' ),
			array( 'Made-in-China.com', 'Catálogo de fabricantes chineses, em inglês', 'Igual ao Alibaba.com', 'Confira o fornecedor e peça amostra' ),
			array( 'AliExpress', 'Varejo, com envio para pessoa física', 'Não serve para revender com nota da empresa', 'É varejo, não atacado' ),
			array( 'JoomPro', 'Catálogo de fornecedores da China e do Brasil; a JoomPro importa e entrega no seu estoque', 'Sim, em nome do seu CNPJ', 'É para empresas; o custo vem em reais na cotação' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'alibaba', 'alibaba_ta', '1688', 'mic', 'jpro_forn' ) );
	$o .= '<p>Segundo a JoomPro, o catálogo dela tem 18 milhões de produtos de 130 mil fornecedores na China, além de estoque de distribuidores no Brasil. Esse número é da própria empresa.</p>';

	$o .= '<h2>O que conferir num fornecedor chinês antes de comprar?</h2>' . mfcs_li( array(
		'<strong>Certificação do produto.</strong> Itens elétricos e brinquedos podem precisar do selo do Inmetro; aparelhos com radiofrequência, de homologação da Anatel; cosméticos, de regularização na Anvisa. Sem isso, o anúncio pode ser removido.',
		'<strong>Amostra.</strong> Peça uma ou poucas unidades antes do pedido grande e teste como o seu cliente testaria.',
		'<strong>Pedido mínimo e custo final.</strong> Compare o pedido mínimo com o que você vende por mês e some frete, seguro, impostos e despacho ao preço do produto.',
		'<strong>Proteção do pagamento.</strong> No Alibaba.com, prefira pedidos pagos pela plataforma com o Trade Assurance. Em plataformas de importação, veja quando cada parte do valor é paga.',
		'<strong>Marca e originalidade.</strong> Réplica e produto com marca de terceiros sem autorização são removidos pelo Mercado Livre.',
		'<strong>Embalagem.</strong> Para mandar ao Full, cada unidade precisa estar embalada e identificada conforme as regras do Mercado Livre.',
	) );
	$o .= mfsg_g3_fonte_linha( array( 'inmetro', 'alibaba_ta', 'jpro_forn' ) );

	$o .= '<h2>Preciso de Radar para comprar de fornecedor da China?</h2>';
	$o .= '<p>Se a sua empresa importa sozinha, sim: a habilitação no Siscomex (Radar) é pedida à Receita Federal. Se você compra de uma empresa que importa por encomenda, como a JoomPro, quem importa é ela, e a sua empresa recebe a mercadoria com nota fiscal no Brasil. Comprar no CPF e revender não serve para quem vende com regularidade no Mercado Livre, porque a venda pede nota da empresa.</p>';
	$o .= mfsg_g3_fonte_linha( array( 'radar', 'jpro_enc' ) );

	$o .= '<h2>Para quem é cada caminho?</h2>' . mfsg_g_perfis( array(
		array( 'Primeira compra da China, sem Radar', 'JoomPro: você faz o pedido como empresa e recebe com nota fiscal, com o custo em reais. Com o cupom MARKETFACIL10, 10% na primeira compra.' ),
		array( 'Já importa e tem Radar, agente de carga e despachante', 'Alibaba.com ou Made-in-China.com, com pedidos protegidos pelo Trade Assurance quando houver.' ),
		array( 'Quer comprar no Brasil, com entrega rápida', 'Fornecedores e atacadistas nacionais. Veja a ' . mfsg_g_int( 'lista de fornecedores gratuita da Marketfacil', '/vendas/lista-de-fornecedores-gratuita/' ) . ' e o estoque no Brasil do catálogo da JoomPro.' ),
		array( 'Ainda não sabe o que vender', 'Antes de falar com fornecedor, veja quanto o produto vende com uma ferramenta como a JoomPulse.' ),
	) );

	$o .= '<h2>Como validar o produto antes de falar com o fornecedor?</h2>';
	$o .= '<p>Veja se o produto vende no Mercado Livre e contra quem você vai competir. As categorias que mais faturam estão em ' . mfsg_g_int( 'produtos mais vendidos no Mercado Livre', '/guias/produtos-mais-vendidos-no-mercado-livre/' ) . '. Para um produto específico, a JoomPulse mostra as vendas estimadas, o preço médio e os concorrentes, e é do mesmo grupo da JoomPro. Depois, monte o custo com a ' . mfsg_g_int( 'calculadora de importação', '/calculadoras/calculadora-de-importacao-simplificada/' ) . '. O passo a passo completo da importação está em ' . mfsg_g_int( 'como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ) . '.</p>';
	$o .= mfsg_g_cupom( 'JoomPro', 'MARKETFACIL10', 'dá 10% de desconto na primeira compra (primeira importação) na JoomPro. Código conferido em 10/12/2026.', '/cupons/joompro/' );

	return array(
		'titulo'    => 'Fornecedor da China para vender no Mercado Livre: onde achar | Marketfacil',
		'desc'      => 'Onde achar fornecedor da China para vender no Mercado Livre (Alibaba, 1688, Made-in-China e JoomPro), o que conferir antes de comprar e se precisa de Radar.',
		'h1'        => 'Como achar fornecedor da China para vender no Mercado Livre',
		'trilha'    => 'Fornecedor da China',
		'resposta'  => 'Os caminhos mais usados são comprar de fábricas em sites como Alibaba.com, 1688 e Made-in-China, com a sua empresa importando, ou por uma plataforma que importa por você e entrega com nota fiscal brasileira, como a JoomPro. Antes do primeiro pedido, confira a certificação do produto, o custo final com impostos e frete e peça amostra.',
		'parceiros' => 'da JoomPro e da JoomPulse',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Onde achar fornecedor da China',
			'itens' => array(
				array( 'Alibaba.com', 'https://www.alibaba.com/' ),
				array( '1688.com', 'https://www.1688.com/' ),
				array( 'Made-in-China.com', 'https://www.made-in-china.com/' ),
				array( 'JoomPro', 'https://joom.pro/pt-br' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Qual o melhor site de fornecedor da China para vender no Mercado Livre?', 'r' => 'Para a primeira importação, sem Radar, a Marketfacil indica a JoomPro, que importa por você e entrega com nota fiscal. Para quem já importa, o Alibaba.com e o Made-in-China.com dão acesso direto às fábricas. A Marketfacil é parceira da JoomPro.' ),
			array( 'p' => 'Posso comprar no AliExpress para revender no Mercado Livre?', 'r' => 'Para vender com regularidade, não é o caminho: o AliExpress é varejo e a compra no CPF não gera a nota que a sua empresa precisa para vender.' ),
			array( 'p' => 'O 1688 é confiável?', 'r' => 'É um site de atacado do mesmo grupo do Alibaba, voltado ao mercado interno da China e em chinês. A compra e o envio para o Brasil dependem de um intermediário.' ),
			array( 'p' => 'Preciso de CNPJ para comprar de fornecedor da China?', 'r' => 'Para revender com nota no Mercado Livre, sim. Com uma importadora por encomenda, como a JoomPro, você não precisa de Radar, mas precisa de CNPJ.' ),
			array( 'p' => 'Como saber se o fornecedor chinês é confiável?', 'r' => 'Peça amostra, pague pela plataforma com proteção (como o Trade Assurance do Alibaba.com), confira certificações e comece com um pedido pequeno.' ),
			array( 'p' => 'Tem cupom para comprar da China?', 'r' => 'Tem: MARKETFACIL10, com 10% na primeira compra na JoomPro. Veja a <a href="' . esc_url( home_url( '/cupons/joompro/' ) ) . '">página do cupom JoomPro</a>.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'alibaba', 'alibaba_ta', '1688', 'mic', 'jpro_forn', 'jpro_enc', 'radar', 'inmetro', 'jpro_cupom' ) ),
		'relac'     => array(
			array( 'O que é a JoomPro e como funciona', '/guias/o-que-e-a-joompro/' ),
			array( 'Como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
			array( 'Cupom JoomPro MARKETFACIL10', '/cupons/joompro/' ),
			array( 'Lista de fornecedores gratuita', '/vendas/lista-de-fornecedores-gratuita/' ),
			array( 'Como achar fornecedores: 7 maneiras', '/vendas/como-encontrar-fornecedores/' ),
		),
	);
}

/* ------------------------------------------------------------------ */
/* Olist Tiny                                                          */
/* ------------------------------------------------------------------ */

/** 7. Quanto custa o Olist Tiny. */
function mfsg_guia_olist_preco() {
	$o  = '<h2>Quanto custa cada plano do Olist Tiny?</h2>';
	$o .= '<p>Preços da página de planos da Olist em ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . '. Todos os planos têm usuários ilimitados e não limitam o volume de vendas e pedidos; o que muda é o número de anúncios, o armazenamento e os recursos.</p>';
	$o .= mfsg_g_tabela(
		'Planos e preços do Olist Tiny',
		array( 'Plano', 'Mensal', 'Anual (por mês)', 'Anúncios', 'Armazenamento de dados', 'Regime fiscal' ),
		array(
			array( 'Avance', 'R$ 66', 'R$ 55', '2.000', '60 MB', 'Indicado para MEI' ),
			array( 'Construa', 'R$ 177', 'R$ 141,60', '5.000', '200 MB', 'Simples Nacional' ),
			array( 'Impulsione', 'R$ 390', 'R$ 273', '10.000', '400 MB', 'Simples Nacional e Regime Normal' ),
			array( 'Domine', 'R$ 948', 'R$ 568,90', '20.000', '2 GB', 'Simples Nacional e Regime Normal' ),
			array( 'Protagonize', 'Sob consulta', 'Sob consulta', 'Flexível', 'Flexível', 'Simples Nacional e Regime Normal' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'olist' ), 'A Olist mostra 30 dias grátis no plano Impulsione. Preço muda: confira na tela de contratação.' );

	$o .= '<h2>Qual plano do Olist Tiny escolher para vender no Mercado Livre?</h2>';
	$o .= '<p>Para quem vende em marketplace, o ponto que mais pesa é o OMS, o módulo que importa e atualiza os pedidos do marketplace sozinho e dá baixa no estoque. Pela página de planos, o OMS entra a partir do Construa. O Avance emite nota, controla estoque e integra com mais de 40 marketplaces, mas sem o OMS a importação automática dos pedidos fica de fora.</p>' . mfcs_li( array(
		'<strong>Avance:</strong> MEI que vende pouco e quer emitir nota e organizar o estoque.',
		'<strong>Construa:</strong> o ponto de partida para quem vende no Mercado Livre com pedidos todo dia, por causa do OMS e do multiempresa.',
		'<strong>Impulsione:</strong> quem precisa de precificação, automação de separação e expedição e impressão automática de etiqueta e DANFE.',
		'<strong>Domine:</strong> operação grande, com gerente de contas e suporte por telefone.',
	) );

	$o .= '<h2>Quanto fica o Olist Tiny com o cupom MARKETFACIL?</h2>';
	$o .= '<p>Com o código MARKETFACIL aplicado, a página da Olist mostrava em 10/12/2026: nos planos mensais, 30 dias grátis e mais 6 meses com 50% OFF; nos anuais, 30 dias grátis e 38% OFF no primeiro ano. O Avance não mostrou desconto. A tabela é uma conta da Marketfacil com esses percentuais sobre os preços de ' . mfcs_time( MFSG_LOTE3_CONFERIDO ) . ':</p>';
	$o .= mfsg_g_tabela(
		'Preço do Olist Tiny com o cupom MARKETFACIL',
		array( 'Plano', 'Mensal nos 6 primeiros meses (50% OFF)', 'Anual no 1º ano, por mês (38% OFF)' ),
		array(
			array( 'Avance', 'R$ 66 (sem desconto)', 'R$ 55 (sem desconto)' ),
			array( 'Construa', 'R$ 88,50', 'R$ 87,79' ),
			array( 'Impulsione', 'R$ 195', 'R$ 169,26' ),
			array( 'Domine', 'R$ 474', 'R$ 352,72' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'olist', 'olist_c' ), 'A condição é definida pela Olist e pode mudar: confira o valor final na tela da Olist antes de o teste acabar.' );
	$o .= mfsg_g_cupom( 'Olist Tiny', 'MARKETFACIL', 'no cadastro da Olist: nos planos mensais, 30 dias grátis mais 6 meses com 50% OFF (condição vista em 10/12/2026).', '/cupons/olist-tiny/' );

	$o .= '<h2>O Olist Tiny é o mesmo que o Tiny ERP?</h2>';
	$o .= '<p>Sim. O Tiny ERP passou a fazer parte da Olist e hoje é vendido como ERP da Olist, ou Olist Tiny. Os planos antigos do Tiny, como o Essencial citado em textos de 2022, não aparecem mais na página de planos. Quem já era cliente deve conferir na própria conta as condições do plano que tem.</p>';

	$o .= '<h2>Para quem é cada plano?</h2>' . mfsg_g_perfis( array(
		array( 'MEI começando, com poucas vendas', 'Avance, de R$ 66 por mês (R$ 55 no anual). Sem desconto com o cupom.' ),
		array( 'Vende todo dia no Mercado Livre e na Shopee', 'Construa, pelo OMS. Com o cupom MARKETFACIL, R$ 88,50 por mês nos 6 primeiros meses do mensal.' ),
		array( 'Muitos pedidos e expedição própria', 'Impulsione, que tem 30 dias grátis e automação de separação e etiqueta.' ),
		array( 'Está em dúvida entre Olist Tiny e Bling', 'Veja ' . mfsg_g_int( 'Olist Tiny ou Bling: qual o melhor ERP', '/guias/melhor-erp-para-mercado-livre/' ) . '.' ),
	) );

	return array(
		'titulo'    => 'Quanto custa o Olist Tiny (Tiny ERP)? Planos e preço com cupom | Marketfacil',
		'desc'      => 'Preço de cada plano do Olist Tiny, o antigo Tiny ERP, no mensal e no anual, qual plano escolher para o Mercado Livre e quanto fica com o cupom MARKETFACIL.',
		'h1'        => 'Quanto custa o Olist Tiny, o antigo Tiny ERP?',
		'trilha'    => 'Preço do Olist Tiny',
		'resposta'  => 'O Olist Tiny, antigo Tiny ERP, tem quatro planos com preço publicado: Avance a R$ 66 por mês (R$ 55 no anual), Construa a R$ 177 (R$ 141,60), Impulsione a R$ 390 (R$ 273) e Domine a R$ 948 (R$ 568,90). O Protagonize é sob consulta. Todos têm usuários ilimitados, e o Impulsione tem 30 dias grátis.',
		'parceiros' => 'da Olist',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Planos do Olist Tiny',
			'itens' => array(
				array( 'Avance', 'https://olist.com/planos/' ),
				array( 'Construa', 'https://olist.com/planos/' ),
				array( 'Impulsione', 'https://olist.com/planos/' ),
				array( 'Domine', 'https://olist.com/planos/' ),
				array( 'Protagonize', 'https://olist.com/planos/' ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Quanto custa o Tiny ERP por mês?', 'r' => 'Em 11/12/2026, o plano mais barato do Olist Tiny, o Avance, custava R$ 66 por mês no mensal ou R$ 55 por mês no anual. O Construa custava R$ 177 ou R$ 141,60.' ),
			array( 'p' => 'Qual o melhor plano do Olist Tiny para Mercado Livre?', 'r' => 'Para quem vende todo dia em marketplace, o Construa, porque é o primeiro plano com o OMS, que importa os pedidos automaticamente, segundo a página de planos da Olist.' ),
			array( 'p' => 'O Olist Tiny tem teste grátis?', 'r' => 'Tem: 30 dias grátis no plano Impulsione, segundo a página de planos da Olist.' ),
			array( 'p' => 'O Olist Tiny limita pedidos ou usuários?', 'r' => 'Não. Todos os planos têm usuários ilimitados e volume de vendas e pedidos ilimitado. O que muda é o número de anúncios e o armazenamento.' ),
			array( 'p' => 'Tem cupom de desconto do Tiny ERP?', 'r' => 'Tem: MARKETFACIL. Em 10/12/2026, dava 30 dias grátis mais 6 meses com 50% OFF nos planos mensais e 38% OFF no 1º ano nos anuais (o Avance não mostrou desconto). Veja a <a href="' . esc_url( home_url( '/cupons/olist-tiny/' ) ) . '">página do cupom Olist Tiny</a>.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'olist', 'olist_c', 'olist_a' ) ),
		'relac'     => array(
			array( 'Cupom Olist Tiny MARKETFACIL', '/cupons/olist-tiny/' ),
			array( 'Olist Tiny ou Bling: qual o melhor ERP para o Mercado Livre', '/guias/melhor-erp-para-mercado-livre/' ),
			array( 'A Olist é confiável?', '/analises/olist-e-confiavel/' ),
			array( 'Tiny ERP é bom? Vale a pena para quem vende em marketplace?', '/sistema/tiny-erp-e-bom-vale-a-pena/' ),
			array( 'Como importar da China para vender no Mercado Livre', '/guias/como-importar-da-china-para-vender-no-mercado-livre/' ),
		),
	);
}

/* ------------------------------------------------------------------ */
/* Curso de Mercado Livre Ads                                          */
/* ------------------------------------------------------------------ */

/** 8. Melhor curso de Mercado Livre Ads. O Ads Fácil é da Marketfacil, e a página diz isso. */
function mfsg_guia_curso_ads() {
	$o  = '<h2>Quais são as opções de curso de Mercado Livre Ads?</h2>';
	$o .= mfsg_g_tabela(
		'Opções para aprender Mercado Livre Ads',
		array( 'Opção', 'Quem faz', 'Preço', 'O que tem' ),
		array(
			array( 'Mercado Ads Academy', 'Mercado Livre', 'Grátis', 'Cursos online no seu ritmo, para vendedores, marcas e agências, com certificações oficiais do Mercado Ads' ),
			array( 'Ads Fácil', 'Marketfacil (este site)', 'R$ 997 à vista ou 12x de R$ 103,11', '9 módulos e 46 aulas e materiais, de Mercado Livre Ads e Shopee Ads, gravados na tela; acesso por 1 ano e 7 dias de garantia pela Hotmart' ),
			array( 'Artigos e vídeos grátis da Marketfacil', 'Marketfacil', 'Grátis', 'Guia completo de Mercado Livre Ads e artigos sobre ROAS, ACOS, TACOS, orçamento e palavras-chave negativas' ),
		)
	);
	$o .= mfsg_g3_fonte_linha( array( 'academy', 'ads_lp' ) );
	$o .= '<p>Há outros cursos pagos de Mercado Livre Ads à venda em plataformas como a Hotmart. Esta página não compara cursos de terceiros que não conferimos: use os critérios abaixo para avaliar qualquer um, inclusive o nosso.</p>';

	$o .= '<h2>Como escolher um curso de Mercado Livre Ads?</h2><ol class="mf-passos">';
	$o .= '<li><strong>Veja se ensina a conta antes da campanha.</strong> Um bom curso mostra quanto cada venda aguenta pagar de anúncio a partir da sua margem. Sem isso, o anúncio vende e mesmo assim dá prejuízo.</li>';
	$o .= '<li><strong>Confira se é atualizado.</strong> O Mercado Ads muda com frequência. Prefira curso com data de atualização e acesso que acompanhe as mudanças.</li>';
	$o .= '<li><strong>Procure aula na tela, com campanha de verdade.</strong> Onde clicar e o que olhar no relatório valem mais do que slides.</li>';
	$o .= '<li><strong>Teste o professor de graça.</strong> Veja vídeos e artigos abertos antes de pagar.</li>';
	$o .= '<li><strong>Exija garantia e desconfie de promessa de faturamento.</strong> Resultado depende do produto, da margem e da conta de cada um.</li></ol>';

	$o .= '<h2>O curso grátis do Mercado Livre basta?</h2>';
	$o .= '<p>Para aprender como a ferramenta funciona, sim, e é por ele que vale começar: a Mercado Ads Academy é do próprio Mercado Livre, é grátis e dá certificação oficial. O que ela não faz é olhar para a sua margem. Quem já investe em anúncio e não sabe se ele dá lucro costuma precisar de um método para decidir quanto investir, quais anúncios pôr em cada campanha e quando parar. É aí que entra um curso pago, ou os artigos grátis do ' . mfsg_g_int( 'guia completo de Mercado Livre Ads', '/martketplaces/mercado-livre/mercado-livre-ads-guia-completo/' ) . '.</p>';

	$o .= '<h2>Por que a Marketfacil tem um curso e escreve esta comparação?</h2>';
	$o .= '<p>O Ads Fácil é o curso da própria Marketfacil, dado pelo Lucas Sertori, e a Marketfacil recebe pelas vendas dele. Por isso esta página não dá nota nem estrelas, põe a opção grátis do Mercado Livre em primeiro lugar e diz para quem o nosso curso não serve. Os pontos fortes e os de atenção estão em ' . mfsg_g_int( 'o curso Ads Fácil é bom?', '/cursos/ads-facil-e-bom/' ) . '.</p>';

	$o .= '<h2>Para quem é cada opção?</h2>' . mfsg_g_perfis( array(
		array( 'Nunca anunciou no Mercado Livre', 'Mercado Ads Academy, grátis, e o guia completo de Mercado Livre Ads da Marketfacil. Ainda não é hora de curso pago.' ),
		array( 'Já anuncia, mas não sabe se o Ads dá lucro', 'Um curso que ensine a conta da margem e a organização das campanhas. O Ads Fácil foi feito para esse caso, e é nosso.' ),
		array( 'Gasta pouco com anúncio', 'Comece pelos artigos grátis. O preço de um curso pago pesa quando a verba de anúncio é pequena.' ),
		array( 'Quer certificado oficial do Mercado Ads', 'Mercado Ads Academy.' ),
		array( 'Ainda não tem produto à venda', 'Nenhum curso de Ads por enquanto. Comece pela escolha do produto: ' . mfsg_g_int( 'produtos mais vendidos no Mercado Livre', '/guias/produtos-mais-vendidos-no-mercado-livre/' ) . '.' ),
	) );

	return array(
		'titulo'    => 'Melhor curso de Mercado Livre Ads: opções grátis e pagas | Marketfacil',
		'desc'      => 'Mercado Ads Academy (grátis e oficial), Ads Fácil (da Marketfacil) e conteúdo grátis: preço, o que cada um tem e como escolher um curso de Mercado Livre Ads.',
		'h1'        => 'Qual o melhor curso de Mercado Livre Ads?',
		'trilha'    => 'Curso de Mercado Livre Ads',
		'resposta'  => 'Não existe um melhor para todos. Para começar sem gastar, a Mercado Ads Academy, do próprio Mercado Livre, é grátis e dá certificação oficial. Para aprender a calcular quanto cada venda aguenta pagar e ajustar campanhas na prática, há cursos pagos como o Ads Fácil, que é da Marketfacil. Por isso, compare com os critérios desta página.',
		'parceiros' => '',
		'disc'      => 'Aviso: o Ads Fácil, um dos cursos desta comparação, é da própria Marketfacil, e a Marketfacil recebe pelas vendas dele. As outras opções não são parceiras e não pagaram para aparecer. Preço e conteúdo de cada uma têm fonte e data.',
		'aviso'     => 'Aviso: o Ads Fácil é o curso da própria Marketfacil. A Mercado Ads Academy é do Mercado Livre e não tem relação com a Marketfacil. Preço e conteúdo vêm das páginas oficiais nas datas indicadas. Nenhum curso garante resultado. Os nomes das empresas e marcas pertencem aos donos.',
		'corpo'     => $o,
		'lista'     => array(
			'nome'  => 'Opções para aprender Mercado Livre Ads',
			'itens' => array(
				array( 'Mercado Ads Academy', 'https://academy.mercadoads.com/' ),
				array( 'Ads Fácil', home_url( '/cursos/ads-facil/' ) ),
				array( 'Guia completo de Mercado Livre Ads', home_url( '/martketplaces/mercado-livre/mercado-livre-ads-guia-completo/' ) ),
			),
		),
		'faq'       => array(
			array( 'p' => 'Qual o melhor curso de Mercado Livre Ads?', 'r' => 'Para começar, a Mercado Ads Academy, que é grátis e oficial. Para aprender a conta da margem e a gestão das campanhas, um curso pago como o Ads Fácil, que é da Marketfacil. Avalie qualquer curso pelos critérios desta página.' ),
			array( 'p' => 'Existe curso grátis de Mercado Livre Ads?', 'r' => 'Sim. A Mercado Ads Academy, do Mercado Livre, tem cursos grátis e certificações oficiais do Mercado Ads.' ),
			array( 'p' => 'Quanto custa o Ads Fácil?', 'r' => 'R$ 997 à vista ou 12x de R$ 103,11, com acesso por 1 ano e 7 dias de garantia pela Hotmart, na página oficial em 11/12/2026. O Ads Fácil é o curso da Marketfacil.' ),
			array( 'p' => 'O Ads Fácil é o mesmo que o Ads Fácil da Shopee?', 'r' => 'Não. O curso Ads Fácil é da Marketfacil. O Ads Fácil da Shopee é um recurso de anúncios da própria Shopee, sem relação com o curso.' ),
			array( 'p' => 'Vale a pena pagar curso de Mercado Livre Ads?', 'r' => 'Vale para quem já investe em anúncio e não sabe se ele dá lucro. Quem ainda não anuncia ou gasta pouco deve começar pelo conteúdo grátis.' ),
		),
		'fontes'    => mfsg_g3_fontes( array( 'academy', 'ads_lp', 'ads_bom' ) ),
		'relac'     => array(
			array( 'Ads Fácil: curso de Mercado Livre Ads', '/cursos/ads-facil/' ),
			array( 'O curso Ads Fácil é bom?', '/cursos/ads-facil-e-bom/' ),
			array( 'Guia completo de Mercado Livre Ads', '/martketplaces/mercado-livre/mercado-livre-ads-guia-completo/' ),
			array( 'ROAS no Mercado Livre Ads: qual a meta realista', '/martketplaces/mercado-livre/roas-ml-ads-meta-realista/' ),
			array( 'Quanto investir no início do Mercado Livre Ads', '/martketplaces/mercado-livre/orcamento-inicial-ml-ads-quanto-investir/' ),
			array( 'Como ver as vendas do concorrente no Mercado Livre', '/guias/como-ver-as-vendas-do-concorrente-no-mercado-livre/' ),
		),
	);
}
