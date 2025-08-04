<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event\Total;

use Opencart\System\Library\Hpsb\System\Library\Shipping as ShippingLib;

class Shipping extends \Opencart\System\Engine\Controller {

    public function index(string $route, array &$args, mixed &$output){

        $find = "$('#input-country').trigger('change');";

        $replace = "
        $('#input-country').trigger('change');

		

        $('input[name=\'postcode\']').parent().parent().hide();
		html = `<div class=\"row mb-3 required\">
        
        <input type=\"hidden\" name=\"postcode\" value=\"{{ postcode }}\" />`;

		html += `<label class=\"col-sm-4 col-form-label\" for=\"input-subdistrict-id\">SubDistrict</label><div class=\"col-sm-8\">
        
        <select name=\"sub_district_id\" id=\"input-subdistrict-id\" class=\"form-control\"></select></div></div>`;

		$('select[name=\'zone_id\']').parent().parent().after(html);

		$('select[name=\'zone_id\']').on('change', function() {
		$.ajax({
		url: 'index.php?route=extension/hpsb/module/hp_shipping_bundle|zone&zone_id=' + $('#input-zone').val(),
		dataType: 'json',
		beforeSend: function() {
		$('select[name=\'zone_id\']').prop('disabled', true);
		},
		complete: function() {
		$('select[name=\'zone_id\']').prop('disabled', false);
		},
		success: function(json) {
		html = '<option value=\"\">" . $this->language->get('text_select') . "</option>';

		if (json['subdistrict'] && json['subdistrict'] != '') {
		for (i = 0; i < json['subdistrict'].length; i++) {
		html += '<option value=\"' + json['subdistrict'][i]['sub_district_id'] + '\"';

		html += '>' +  json['subdistrict'][i]['name'] + '</option>';
		}
		} else {
		html += '<option value=\"0\" selected=\"selected\">" . $this->language->get('text_none') . "</option>';
		}

		$('select[name=\'sub_district_id\']').html(html);
		$('input[name=\'postcode\']').val('');
		},
		error: function(xhr, ajaxOptions, thrownError) {
		
		}
		});
		});

		$('select[name=\'sub_district_id\']').on('change', function() {
		if($.isNumeric($('select[name=\'sub_district_id\']').val())) {
		var the_value = $('select[name=\'sub_district_id\'] option:selected').text();
		$('input[name=\'postcode\']').val(the_value);
		} else {
		$('input[name=\'postcode\']').val('');
		}
		});

        ";

        $output = str_replace( $find, $replace, $output );

		$output = str_replace("$('#input-zone').html(html);", "$('#input-zone').html(html); $('select[name=\'zone_id\']').trigger('change');", $output);

		$output = str_replace("html += '>' + json['zone'][i]['name'] + '</option>';", "
		
		var type = json['zone'][i]['type'] == 'Kota' ? 'Kota' : 'Kab.';
		html += '>' + type + ' ' + json['zone'][i]['name'] + '</option>';
		
		", $output);

		$output = str_replace("extension/opencart/total/shipping.quote", "extension/hpsb/event/total/shipping.quote", $output);

		$shipping_html = "
		if (json['shipping_methods'][i]['quote'][j]['image']) {
			html +=  '<label for=\"input-shipping-method-' + code + '\"><img src=\"' + json['shipping_methods'][i]['quote'][j]['image'] +'\" />' + json['shipping_methods'][i]['quote'][j]['name'] + ' - ' + json['shipping_methods'][i]['quote'][j]['text'] + ' ( ' + json['shipping_methods'][i]['quote'][j]['weight']  + '' + json['shipping_methods'][i]['quote'][j]['text_kg']  + ', ' + json['shipping_methods'][i]['quote'][j]['etd']  + '' + json['shipping_methods'][i]['quote'][j]['text_day'] + ') </label>';
			} else {
			html += '  <label for=\"input-shipping-method-' + code + '\">' + json['shipping_methods'][i]['quote'][j]['name'] + ' - ' + json['shipping_methods'][i]['quote'][j]['text'] + '</label>';
		}
		";


		$output = str_replace("html += '  <label for=\"input-shipping-method-' + code + '\">' + json['shipping_methods'][i]['quote'][j]['name'] + ' - ' + json['shipping_methods'][i]['quote'][j]['text'] + '</label>';", $shipping_html, $output);

		

    }

	public function language(string $route, array &$args){
		$this->loadLang();
	}

	public function loadLang(){
		if($this->config->get('config_language') == 'en-gb'){
			$_['entry_country']          = 'Province';
			$_['entry_zone']             = 'City/Regency';
			$_['entry_postcode']         = 'SubDistrict';
			$_['entry_village']          = 'Village';
			$_['entry_area']             = 'Area';
			$_['error_country']          = 'Please select a Province';
			$_['error_zone']             = 'Please select a City/Regency';
			$_['error_city']             = 'Please select a SubDistrict';
			$_['error_village']          = 'Please select a Village';
			$_['error_area']             = 'Please select a Area';
			$_['text_kg']            	 = 'Kg';
			$_['text_day']               = 'Day(s) ';
			$_['text_city']              = 'Post Code';
			$_['text_shipping_from']     = 'Shipping from';
		}else{
			$_['entry_country']          = 'Provinsi';
			$_['entry_zone']             = 'Kota/Kab.';
			$_['entry_postcode']         = 'Kecamatan';
			$_['entry_village']          = 'Desa';
			$_['entry_area']             = 'Area';
			$_['error_country']          = 'Silahkan pilih Provinsi';
			$_['error_zone']             = 'Silahkan pilih Kota/Kab.';
			$_['error_city']             = 'Silahkan pilih Kecamatan';
			$_['error_village']          = 'Silahkan pilih Desa';
			$_['error_area']             = 'Silahkan pilih Area';
			$_['text_kg']                = 'Kg';
			$_['text_day']               = 'Hari';
			$_['text_shipping_from']     = 'Pengiriman dari';
		}
		

		

		foreach ($_ as $key => $value) {
			$this->language->set($key, $value);
		}
	}


	/**
	 * @return void
	 */
	public function quote(): void {
		$this->load->language('extension/opencart/total/shipping');

		$this->loadLang();

		$json = [];

		$keys = [
			'postcode',
			'country_id',
			'zone_id'
		];

		foreach ($keys as $key) {
			if (!isset($this->request->post[$key])) {
				$this->request->post[$key] = '';
			}
		}

		if (!$this->cart->hasProducts()) {
			$json['error']['warning'] = $this->language->get('error_product');
		}

		if (!$this->cart->hasShipping()) {
			$json['error']['warning'] = sprintf($this->language->get('error_no_shipping'), $this->url->link('information/contact', 'language=' . $this->config->get('config_language')));
		}

		$this->load->model('localisation/country');

		$country_info = $this->model_localisation_country->getCountry((int)$this->request->post['country_id']);

		if ($country_info && $country_info['postcode_required'] && (oc_strlen($this->request->post['postcode']) < 2 || oc_strlen($this->request->post['postcode']) > 10)) {
			//$json['error']['postcode'] = $this->language->get('error_postcode');
		}

		if ($this->request->post['country_id'] == '') {
			$json['error']['country'] = $this->language->get('error_country');
		}

		if ($this->request->post['zone_id'] == '') {
			$json['error']['zone'] = $this->language->get('error_zone');
		}

		if (!$json) {
			if ($country_info) {
				$country = $country_info['name'];
				$iso_code_2 = $country_info['iso_code_2'];
				$iso_code_3 = $country_info['iso_code_3'];
				$address_format = $country_info['address_format'];
			} else {
				$country = '';
				$iso_code_2 = '';
				$iso_code_3 = '';
				$address_format = '';
			}

			$this->load->model('localisation/zone');

			$zone_info = $this->model_localisation_zone->getZone($this->request->post['zone_id']);

			if ($zone_info) {
				$zone = $zone_info['name'];
				$zone_code = $zone_info['code'];
			} else {
				$zone = '';
				$zone_code = '';
			}

			if ($this->config->get('module_bundle_shipping_from')) {
				$base_shipping_info     = $this->model_localisation_zone->getZone($this->config->get('module_bundle_city_id'));

				$json['base_shipping']      = $base_shipping_info ? $base_shipping_info['name'] : '';
				$json['text_shipping_from'] = $this->language->get('text_shipping_from');
			}

			$this->session->data['shipping_address'] = [
				'postcode'   => $this->request->post['postcode'],
				'zone_id'    => $this->request->post['zone_id'],
				'zone'       => $zone,
				'zone_code'  => $zone_code,
				'country_id' => $this->request->post['country_id'],
				'sub_district_id'     => $this->request->post['sub_district_id'],
				'country'    => $country,
				'iso_code_2' => $iso_code_2,
				'iso_code_3' => $iso_code_3
			];

			if (isset($this->session->data['shipping_address']['sub_district_id'])) {

				if(is_null($this->registry->get('shipping'))){
					require_once (DIR_EXTENSION.'hpsb/system/library/shipping.php');
		
					$this->registry->set('shipping', new ShippingLib($this->registry));
				}

				$this->shipping->getAllCourriersCost($this->config->get('module_bundle_sub_district_id'), $this->session->data['shipping_address']['sub_district_id']);
			}

			$this->tax->setShippingAddress($this->request->post['country_id'], $this->request->post['zone_id']);

			// Shipping Methods
			$this->load->model('checkout/shipping_method');

			$shipping_methods = $this->model_checkout_shipping_method->getMethods($this->session->data['shipping_address']);

			if ($shipping_methods) {
				$json['shipping_methods'] = $this->session->data['shipping_methods'] = $shipping_methods;
			} else {
				$json['error']['warning'] = sprintf($this->language->get('error_no_shipping'), $this->url->link('information/contact', 'language=' . $this->config->get('config_language')));
			}
		}

		$this->response->addHeader('Content-Type: application/json');
		$this->response->setOutput(json_encode($json));
	}

}