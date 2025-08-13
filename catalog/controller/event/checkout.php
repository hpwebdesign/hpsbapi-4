<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event;

use Opencart\System\Library\Hpsb\System\Library\Shipping;

class Checkout extends \Opencart\System\Engine\Controller {

    public function checkout_register(string &$route, array &$data, mixed &$output): void {
        if (isset($this->session->data['payment_address']['sub_district_id'])) {
        $data['payment_sub_district_id'] = $this->session->data['payment_address']['sub_district_id'];
        } elseif (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['payment_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } else {
        $data['payment_sub_district_id'] = '';
        }
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');
        if (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } elseif (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } else {
        $data['shipping_sub_district_id'] = '';
        }
        
        $route = str_replace('checkout/register', 'extension/hpsb/checkout/register', $route);
    }

    public function checkout_checkout(string &$route, array &$data, mixed &$output): void {
        if ($this->config->get('module_bundle_status')) {
            if (!$this->customer->isLogged()) {
            $data['register'] = $this->load->controller('extension/hpsb/checkout/register');
            } else {
                $data['register'] = '';
            }
        }
    }

    public function shipping_address_validate(string &$route, array &$args, mixed &$output): void {
        if (($this->request->get['route'] ?? '') !== 'checkout/shipping_address|save') {
            return;
        }

        $json = json_decode($output, true) ?: [];

        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');

        if (empty($this->request->post['sub_district_id'])) {
            $json['error']['subdistrict'] = $this->language->get('error_sub_district');
        }

        $output = json_encode($json);
    }

    public function shipping_address(string &$route, array &$data, mixed &$output): void {
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');
        if (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } elseif (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } else {
        $data['shipping_sub_district_id'] = '';
        }


        //var_dump($this->session->data['shipping_address']['village_id']);

        if (isset($this->session->data['shipping_address']['village_id'])) {
        $data['shipping_village_id'] = $this->session->data['shipping_address']['village_id'];
        } elseif (isset($this->session->data['shipping_address']['village_id'])) {
        $data['shipping_village_id'] = $this->session->data['shipping_address']['village_id'];
        } else {
        $data['shipping_village_id'] = '';
        }
        if (isset($this->session->data['shipping_address']['area_id'])) {
        $data['shipping_area_id'] = $this->session->data['shipping_address']['area_id'];
        } elseif (isset($this->session->data['shipping_address']['area_id'])) {
        $data['shipping_area_id'] = $this->session->data['shipping_address']['area_id'];
        } else {
        $data['shipping_area_id'] = '';
        }
        $data['village'] = $this->config->get('module_bundle_village');
        $data['area'] = $this->config->get('module_bundle_area');

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-shipping-country').trigger('change');";
        $replace = "
        $('#input-shipping-zone').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/zone&language={{ language }}&zone_id=' + $('#input-shipping-zone').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-shipping-subdistrict').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-shipping-subdistrict').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['subdistrict'] && json['subdistrict'] != '') {
                    for (i = 0; i < json['subdistrict'].length; i++) {
                        html += '<option value=\"' + json['subdistrict'][i]['sub_district_id'] + '\"';

                        if (json['subdistrict'][i]['sub_district_id'] == '{{ sub_district_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['subdistrict'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-shipping-subdistrict').html(html);
                $('#input-shipping-subdistrict').trigger('change');
            },
            error: function (xhr, ajaxOptions, thrownError) {
               
            }
        });
    });
});
{% if village %}
$('#input-shipping-subdistrict').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/subdistrict&language={{ language }}&sub_district_id=' + $('#input-shipping-subdistrict').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-shipping-village').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-shipping-village').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['village'] && json['village'] != '') {
                    for (i = 0; i < json['village'].length; i++) {
                        html += '<option value=\"' + json['village'][i]['village_id'] + '\"';

                        if (json['village'][i]['village_id'] == '{{ village_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['village'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-shipping-village').html(html);
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    });
});
{% endif %}
{% if area %}
$('#input-shipping-village').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/village&language={{ language }}&village_id=' + $('#input-shipping-village').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-shipping-area').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-shipping-area').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['area'] && json['area'] != '') {
                    for (i = 0; i < json['area'].length; i++) {
                        html += '<option value=\"' + json['area'][i]['area_id'] + '\"';

                        if (json['area'][i]['area_id'] == '{{ area_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['area'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-shipping-area').html(html);
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    });
});
{% endif %}
$('#input-shipping-subdistrict').on('change', function() {
if($.isNumeric($('#input-shipping-subdistrict').val())) {
var the_value = $('#input-shipping-subdistrict option:selected').text();
$('input[name=\'city\']').val(the_value);
} else {
$('input[name=\'city\']').val('');
}
});
        $('#input-shipping-city').parent().hide();
        $('#input-shipping-country').trigger('change');";
        $output = str_replace( $find, $replace, $template_buffer );
            
        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "{% for custom_field in custom_fields %}";
        $replace = '
        <div class="col mb-3 required">
          <label for="input-shipping-subdistrict" class="form-label">{{ entry_subdistrict }}</label>
          <select name="sub_district_id" id="input-shipping-subdistrict" class="form-select"></select>
          <div id="error-shipping-subdistrict" class="invalid-feedback"></div>
        </div>
        {% for custom_field in custom_fields %}';
        $output = str_replace( $find, $replace, $template_buffer );

        // $template_buffer = $this->getTemplateBuffer($route,$output);
        // $find = "html += '>' + json['zone'][i]['name'] + '</option>';";
        // $replace = "var type = '';
        // html += '>' + json['zone'][i]['name'] + '</option>';";
        // $output = str_replace( $find, $replace, $template_buffer );
        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "url: 'index.php?route=checkout/shipping_address.save&language={{ language }}',";
        $replace = "url: 'index.php?route=extension/hpsb/event/checkout.save&language={{ language }}',";
        $output = str_replace( $find, $replace, $template_buffer );

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-shipping-zone').html(html);";
        $replace = "$('#input-shipping-zone').trigger('change');
        $('#input-shipping-zone').html(html);";
        $output = str_replace( $find, $replace, $template_buffer );

    }

    public function getAllCourriersCost(string &$route, array &$data): void
    {
        if (is_null($this->registry->get('shipping'))) {
            require_once(DIR_EXTENSION . 'hpsb/system/library/shipping.php');

            $this->registry->set('shipping', new Shipping($this->registry));
        }

        if (isset($this->session->data['shipping_address']['sub_district_id'])) {

            $this->shipping->getAllCourriersCost($this->config->get('module_bundle_sub_district_id'), $this->session->data['shipping_address']['sub_district_id']);
        }
    }

    public function payment_address(string &$route, array &$data, mixed &$output): void {
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');
        if (isset($this->session->data['payment_address']['sub_district_id'])) {
        $data['payment_sub_district_id'] = $this->session->data['payment_address']['sub_district_id'];
        } elseif (isset($this->session->data['payment_address']['sub_district_id'])) {
        $data['payment_sub_district_id'] = $this->session->data['payment_address']['sub_district_id'];
        } else {
        $data['payment_sub_district_id'] = '';
        }
        if (isset($this->session->data['payment_address']['village_id'])) {
        $data['payment_village_id'] = $this->session->data['payment_address']['village_id'];
        } elseif (isset($this->session->data['payment_address']['village_id'])) {
        $data['payment_village_id'] = $this->session->data['payment_address']['village_id'];
        } else {
        $data['payment_village_id'] = '';
        }
        if (isset($this->session->data['payment_address']['area_id'])) {
        $data['payment_area_id'] = $this->session->data['payment_address']['area_id'];
        } elseif (isset($this->session->data['payment_address']['area_id'])) {
        $data['payment_area_id'] = $this->session->data['payment_address']['area_id'];
        } else {
        $data['payment_area_id'] = '';
        }
        $data['village'] = $this->config->get('module_bundle_village');
        $data['area'] = $this->config->get('module_bundle_area');

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-payment-country').trigger('change');";
        $replace = "
        $('#input-payment-zone').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/zone&language={{ language }}&zone_id=' + $('#input-payment-zone').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-payment-subdistrict').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-payment-subdistrict').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['subdistrict'] && json['subdistrict'] != '') {
                    for (i = 0; i < json['subdistrict'].length; i++) {
                        html += '<option value=\"' + json['subdistrict'][i]['sub_district_id'] + '\"';

                        if (json['subdistrict'][i]['sub_district_id'] == '{{ sub_district_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['subdistrict'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-payment-subdistrict').html(html);
                $('#input-payment-subdistrict').trigger('change');
            },
            error: function (xhr, ajaxOptions, thrownError) {
               
            }
        });
    });
});
{% if village %}
$('#input-payment-subdistrict').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/subdistrict&language={{ language }}&sub_district_id=' + $('#input-payment-subdistrict').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-payment-village').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-payment-village').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['village'] && json['village'] != '') {
                    for (i = 0; i < json['village'].length; i++) {
                        html += '<option value=\"' + json['village'][i]['village_id'] + '\"';

                        if (json['village'][i]['village_id'] == '{{ village_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['village'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-payment-village').html(html);
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    });
});
{% endif %}
{% if area %}
$('#input-payment-village').on('change', function () {
    var element = this;

    chain.attach(function () {
        return $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/village&language={{ language }}&village_id=' + $('#input-payment-village').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-payment-area').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-payment-area').prop('disabled', false);
            },
            success: function (json) {

                html = '<option value=\"\">{{ text_select|escape('js') }}</option>';
                if (json['area'] && json['area'] != '') {
                    for (i = 0; i < json['area'].length; i++) {
                        html += '<option value=\"' + json['area'][i]['area_id'] + '\"';

                        if (json['area'][i]['area_id'] == '{{ area_id }}') {
                            html += ' selected';
                        }

                        html += '>' + json['area'][i]['name'] + '</option>';
                    }
                } else {
                    html += '<option value=\"0\" selected>{{ text_none|escape('js') }}</option>';
                }

                $('#input-payment-area').html(html);
            },
            error: function (xhr, ajaxOptions, thrownError) {
                
            }
        });
    });
});
{% endif %}
$('#input-payment-subdistrict').on('change', function() {
if($.isNumeric($('#input-payment-subdistrict').val())) {
var the_value = $('#input-payment-subdistrict option:selected').text();
$('input[name=\'city\']').val(the_value);
} else {
$('input[name=\'city\']').val('');
}
});
        $('#input-payment-city').parent().hide();
        $('#input-payment-country').trigger('change');";
        $output = str_replace( $find, $replace, $template_buffer );
            
        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "{% for custom_field in custom_fields %}";
        $replace = '
        <div class="col mb-3 required">
          <label for="input-payment-subdistrict" class="form-label">{{ entry_subdistrict }}</label>
          <select name="sub_district_id" id="input-payment-subdistrict" class="form-select"></select>
          <div id="error-payment-subdistrict" class="invalid-feedback"></div>
        </div>
        {% if village %}
        <div class="col mb-3 required">
          <label for="input-payment-village" class="form-label">{{ entry_village }}</label>
          <select name="village_id" id="input-payment-subdistrict" class="form-select"></select>
          <div id="error-payment-village" class="invalid-feedback"></div>
        </div>
        {% endif %}
        {% if area %}
        <div class="col mb-3 required">
          <label for="input-payment-area" class="form-label">{{ entry_area }}</label>
          <select name="area_id" id="input-payment-subdistrict" class="form-select"></select>
          <div id="error-payment-area" class="invalid-feedback"></div>
        </div>
        {% endif %}
        {% for custom_field in custom_fields %}';
        $output = str_replace( $find, $replace, $template_buffer );

        

        // $template_buffer = $this->getTemplateBuffer($route,$output);
        // $find = "html += '>' + json['zone'][i]['name'] + '</option>';";
        // $replace = "var type = json['zone'][i]['type'] == 'Kota' ? 'Kota' : 'Kab.';
        // html += '>' + json['zone'][i]['name'] + '</option>';";
        // $output = str_replace( $find, $replace, $template_buffer );

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-payment-zone').html(html);";
        $replace = "$('#input-payment-zone').trigger('change');
        $('#input-payment-zone').html(html);";
        $output = str_replace( $find, $replace, $template_buffer );

    }

    public function save(): void {
        $this->load->language('checkout/shipping_address');
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');

        $json = [];

        // Validate cart has products and has stock.
        if ((!$this->cart->hasProducts() && empty($this->session->data['vouchers'])) || (!$this->cart->hasStock() && !$this->config->get('config_stock_checkout'))) {
            $json['redirect'] = $this->url->link('checkout/cart', 'language=' . $this->config->get('config_language'), true);
        }

        // Validate minimum quantity requirements.
        $products = $this->cart->getProducts();

        foreach ($products as $product) {
            if (!$product['minimum']) {
                $json['redirect'] = $this->url->link('checkout/cart', 'language=' . $this->config->get('config_language'), true);

                break;
            }
        }

        // Validate if customer is logged in or customer session data is not set
        if (!$this->customer->isLogged() || !isset($this->session->data['customer'])) {
            $json['redirect'] = $this->url->link('account/login', 'language=' . $this->config->get('config_language'), true);
        }

        // Validate if shipping not required
        if (!$this->cart->hasShipping()) {
            $json['redirect'] = $this->url->link('checkout/cart', 'language=' . $this->config->get('config_language'), true);
        }

        if (!$json) {
            $keys = [
                'firstname',
                'lastname',
                'company',
                'address_1',
                'address_2',
                'city',
                'postcode',
                'country_id',
                'zone_id',
                'custom_field'
            ];

            foreach ($keys as $key) {
                if (!isset($this->request->post[$key])) {
                    $this->request->post[$key] = '';
                }
            }

            if ((oc_strlen($this->request->post['firstname']) < 1) || (oc_strlen($this->request->post['firstname']) > 32)) {
                $json['error']['firstname'] = $this->language->get('error_firstname');
            }

            if ((oc_strlen($this->request->post['lastname']) < 1) || (oc_strlen($this->request->post['lastname']) > 32)) {
                $json['error']['lastname'] = $this->language->get('error_lastname');
            }

            if ((oc_strlen($this->request->post['address_1']) < 3) || (oc_strlen($this->request->post['address_1']) > 128)) {
                $json['error']['address_1'] = $this->language->get('error_address_1');
            }

            if ((oc_strlen($this->request->post['city']) < 2) || (oc_strlen($this->request->post['city']) > 128)) {
                $json['error']['city'] = $this->language->get('error_city');
            }

            $this->load->model('localisation/country');

            $country_info = $this->model_localisation_country->getCountry((int)$this->request->post['country_id']);

            if ($country_info && $country_info['postcode_required'] && (oc_strlen($this->request->post['postcode']) < 2 || oc_strlen($this->request->post['postcode']) > 10)) {
                $json['error']['postcode'] = $this->language->get('error_postcode');
            }

            if ($this->request->post['country_id'] == '') {
                $json['error']['country'] = $this->language->get('error_country');
            }

            if ($this->request->post['zone_id'] == '') {
                $json['error']['zone'] = $this->language->get('error_zone');
            }

            if ($this->request->post['sub_district_id'] == '') {
                $json['error']['subdistrict'] = $this->language->get('error_sub_district');
            }

            // Custom field validation
            $this->load->model('account/custom_field');

            $custom_fields = $this->model_account_custom_field->getCustomFields($this->customer->getGroupId());

            foreach ($custom_fields as $custom_field) {
                if ($custom_field['location'] == 'address') {
                    if ($custom_field['required'] && empty($this->request->post['custom_field'][$custom_field['custom_field_id']])) {
                        $json['error']['custom_field_' . $custom_field['custom_field_id']] = sprintf($this->language->get('error_custom_field'), $custom_field['name']);
                    } elseif (($custom_field['type'] == 'text') && !empty($custom_field['validation']) && !preg_match(html_entity_decode($custom_field['validation'], ENT_QUOTES, 'UTF-8'), $this->request->post['custom_field'][$custom_field['custom_field_id']])) {
                        $json['error']['custom_field_' . $custom_field['custom_field_id']] = sprintf($this->language->get('error_regex'), $custom_field['name']);
                    }
                }
            }
        }

        if (!$json) {
            // If no default address add it
            $address_id = $this->customer->getAddressId();

            if (!$address_id) {
                $this->request->post['default'] = 1;
            }

            $this->load->model('account/address');

            $json['address_id'] = $this->model_account_address->addAddress($this->customer->getId(), $this->request->post);

            $json['addresses'] = $this->model_account_address->getAddresses($this->customer->getId());

            $this->session->data['shipping_address'] = $this->model_account_address->getAddress($this->customer->getId(), $json['address_id']);

            $json['success'] = $this->language->get('text_success');

            // Clear payment and shipping methods
            unset($this->session->data['shipping_method']);
            unset($this->session->data['shipping_methods']);
            unset($this->session->data['payment_method']);
            unset($this->session->data['payment_methods']);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

  
    protected function getTemplateBuffer( $route, $event_template_buffer ) {
        // if there already is a modified template from view/*/before events use that one
        if ($event_template_buffer) {
            return $event_template_buffer;
        }

        // load the template file (possibly modified by ocmod and vqmod) into a string buffer
        
            if ($this->config->get('config_theme') == 'default') {
                $theme = $this->config->get('theme_default_directory');
            } else {
                $theme = $this->config->get('config_theme');
            }
              $dir_template = DIR_TEMPLATE ;
            
        
     $template_file = $dir_template . $route . '.twig';
        if (file_exists( $template_file ) && is_file( $template_file )) {
            
            return file_get_contents( $template_file );
        }
        if ($this->isAdmin()) {
            trigger_error("Cannot find template file for route '$route'");
            exit;
        }
        $dir_template = DIR_TEMPLATE;
        $template_file = $dir_template . $route . '.twig';
        if (file_exists( $template_file ) && is_file( $template_file )) {
            
            return file_get_contents( $template_file );
        }
        trigger_error("Cannot find template file for route '$route'");
        exit;
    }

    
}
