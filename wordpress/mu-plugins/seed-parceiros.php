<?php
/**
 * Seed do cadastro dos parceiros (Marketfacil Cupons 1.4.6). Lido por mf_cupons_aplicar_seed().
 * É PHP, e não JSON, para não ficar baixável pela URL do plugin.
 * Repositório público: aqui só vão o portal e as regras de comissão que o próprio parceiro publica. Valores combinados em particular ficam só no admin (campo Nossa comissão), preenchidos à mão.
 * Só preenche campo vazio. Para reaplicar, troque a versao.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
return array(
	'versao' => '2026-12-10.1',
	'parceiros' => array(
		'bling' => array(
			'_mf_portal' => 'https://www.bling.com.br/parceiro',
			'_mf_comissao' => '10% recorrente por cliente indicado (regra pública: bling.com.br/programa-de-parceiros)',
			'_mf_prova_texto' => 'MARKETFACIL',
			'_mf_conf_modo' => 'auto',
			'_mf_enderecos' => 'http://parceiro.bling.com.br/seuencanto',
			'campos' => array(
				'mf_conferido_fonte' => 'checagem',
				'mf_vantagem' => array(
					'titulo' => 'Por que assinar com o cupom da Marketfacil',
					'itens' => array(
						'O código vai junto pelo botão: a página de planos do Bling já abre com ele.',
						'Você confere o valor final na tela de pagamento do Bling antes de assinar.',
					),
				),
			),
		),
		'olist-envios' => array(
			'_mf_portal' => 'https://comunidade.olist.com/affiliate/coupons/',
			'_mf_conf_modo' => 'auto',
			'campos' => array(
				'mf_conferido_fonte' => 'checagem',
				'mf_link2' => 'https://erp.tiny.com.br/olist_envios?cupom=MARKETFACIL',
				'mf_link2_rotulo' => 'Já uso o Olist Tiny: ativar o Envios',
				'mf_vantagem' => array(
					'titulo' => 'Por que usar o cupom da Marketfacil',
					'itens' => array(
						'Dois caminhos com o mesmo código: cadastro novo ou ativação dentro do Olist Tiny.',
						'O valor final aparece na simulação de frete: confira antes de gerar a etiqueta.',
					),
				),
			),
		),
		'olist-tiny' => array(
			'_mf_portal' => 'https://comunidade.olist.com/affiliate/coupons/',
			'_mf_conf_modo' => 'auto',
			'_mf_enderecos' => 'https://olist.com/lp/sistema-de-gestao/?parceiro=MARKETFACIL',
		),
		'jodda-ia' => array(
			'_mf_portal' => 'https://afiliados.joddaia.com.br/painel/divulgar',
			'_mf_conf_modo' => 'auto',
			'_mf_enderecos' => 'https://joddaia.com.br/?ref=MARKETFACIL30',
		),
		'letzee' => array(
			'_mf_portal' => 'https://app.letzee.ai/rewards',
			'_mf_prova_texto' => '15 dias',
			'_mf_conf_modo' => 'auto',
		),
		'joompro' => array(
			'_mf_portal' => 'Sem portal: rastreio por UTM combinado com a Joom',
			'_mf_conf_modo' => 'auto',
		),
		'joompulse' => array(
			'_mf_portal' => 'Sem portal: rastreio por UTM combinado com a Joom',
			'_mf_conf_modo' => 'auto',
		),
		'registro-de-fotos-mercado-livre' => array(
			'_mf_portal' => 'https://registro.avctoris.com/affiliations',
			'_mf_conf_modo' => 'auto',
		),
		'certificado-digital-para-mercado-livre' => array(
			'_mf_conf_modo' => 'manual',
		),
		'advogado-mercado-livre' => array(
			'_mf_conf_modo' => 'auto',
		),
		'contabilidade-para-mercado-livre' => array(
			'_mf_conf_modo' => 'auto',
		),
	),
);
