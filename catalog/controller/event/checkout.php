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
        if (isset($this->session->data['payment_address']['village_id'])) {
        $data['payment_village_id'] = $this->session->data['payment_address']['village_id'];
        } elseif (isset($this->session->data['shipping_address']['village_id'])) {
        $data['payment_village_id'] = $this->session->data['shipping_address']['village_id'];
        } else {
        $data['payment_village_id'] = '';
        }
        if (isset($this->session->data['payment_address']['area_id'])) {
        $data['payment_area_id'] = $this->session->data['payment_address']['area_id'];
        } elseif (isset($this->session->data['shipping_address']['area_id'])) {
        $data['payment_area_id'] = $this->session->data['shipping_address']['area_id'];
        } else {
        $data['payment_area_id'] = '';
        }
        if (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } elseif (isset($this->session->data['shipping_address']['sub_district_id'])) {
        $data['shipping_sub_district_id'] = $this->session->data['shipping_address']['sub_district_id'];
        } else {
        $data['shipping_sub_district_id'] = '';
        }
        if (isset($this->session->data['shipping_address']['village_id'])) {
        $data['shipping_village_id'] = $this->session->data['payment_address']['village_id'];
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
            $find='<td class="text-end"><a href="{{ order.view }}" data-bs-toggle="tooltip" title="{{ button_view }}" class="btn btn-info"><i class="fa-solid fa-eye"></i></a></td>';
            $replace='<td class="text-end">
            {% if order.download_invoice %}<a href="{{ order.download_invoice }}" target="_blank" class="btn btn-warning" data-toggle="tooltip" title="{{ button_invoice }}"><i class="fa fa-file-pdf"></i></a>{% endif %} 
            <a href="{{ order.view }}" data-bs-toggle="tooltip" title="{{ button_view }}" class="btn btn-info"><i class="fa-solid fa-eye"></i></a>
            </td>';
            $output = str_replace( $find, $replace, $template_buffer );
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
        {% if village %}
        <div class="col mb-3 required">
          <label for="input-shipping-village" class="form-label">{{ entry_village }}</label>
          <select name="village_id" id="input-shipping-subdistrict" class="form-select"></select>
          <div id="error-shipping-village" class="invalid-feedback"></div>
        </div>
        {% endif %}
        {% if area %}
        <div class="col mb-3 required">
          <label for="input-shipping-area" class="form-label">{{ entry_area }}</label>
          <select name="area_id" id="input-shipping-subdistrict" class="form-select"></select>
          <div id="error-shipping-area" class="invalid-feedback"></div>
        </div>
        {% endif %}
        {% for custom_field in custom_fields %}';
        $output = str_replace( $find, $replace, $template_buffer );

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "html += '>' + json['zone'][i]['name'] + '</option>';";
        $replace = "var type = json['zone'][i]['type'] == 'Kota' ? 'Kota' : 'Kab.';
        html += '>' + json['zone'][i]['name'] + '</option>';";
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
        $this->load->language('extension/hpsb/payment/hp_payment_bundle');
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

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "html += '>' + json['zone'][i]['name'] + '</option>';";
        $replace = "var type = json['zone'][i]['type'] == 'Kota' ? 'Kota' : 'Kab.';
        html += '>' + json['zone'][i]['name'] + '</option>';";
        $output = str_replace( $find, $replace, $template_buffer );

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-payment-zone').html(html);";
        $replace = "$('#input-payment-zone').trigger('change');
        $('#input-payment-zone').html(html);";
        $output = str_replace( $find, $replace, $template_buffer );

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
