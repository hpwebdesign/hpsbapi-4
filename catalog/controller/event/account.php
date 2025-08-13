<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event;

class Account extends \Opencart\System\Engine\Controller {

    public function address_get_address(string $route, array &$args, mixed &$output): mixed {

        if(VERSION >= '4.0.2.3'){
            $address_id = $args[1] ?? 0;
        }else{
            $address_id = $args[0] ?? 0;
        }

        $address_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "address` WHERE `address_id` = '" . (int)$address_id . "'");

        if ($address_query->num_rows) {
        $output['sub_district_id'] = $address_query->row['sub_district_id'];
        $output['village_id'] = $address_query->row['village_id'];
        $output['area_id'] = $address_query->row['area_id'];
        }

        return $output;
    }

    public function address_add_address(string $route, array &$args, mixed &$output) {
        $address_id = $output;
        $data =  $args[1] ?? [];
        if ($address_id) {
            if (isset($data['sub_district_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET sub_district_id = '".(int)$data['sub_district_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['village_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET village_id = '".(int)$data['village_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['area_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET area_id = '".(int)$data['area_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
        }

    }

    public function address_edit_address(string $route, array &$args, mixed &$output) {
        $address_id = $args[0] ?? 0;
        $data =  $args[1] ?? [];
        if ($address_id) {
            if (isset($data['sub_district_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET sub_district_id = '".(int)$data['sub_district_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['village_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET village_id = '".(int)$data['village_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['area_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET area_id = '".(int)$data['area_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
        }
    }

    public function address_list(string $route, array &$args, mixed &$output) {
        $data['list'] = $this->getList();
    }

    public function list(): void {
        $this->load->language('account/address');

        if (!$this->customer->isLogged() || (!isset($this->request->get['customer_token']) || !isset($this->session->data['customer_token']) || ($this->request->get['customer_token'] != $this->session->data['customer_token']))) {
            $this->session->data['redirect'] = $this->url->link('account/address', 'language=' . $this->config->get('config_language'));

            $this->response->redirect($this->url->link('account/login', 'language=' . $this->config->get('config_language')));
        }

        $this->response->setOutput($this->getList());
    }

    protected function getList(): string {
        $data['addresses'] = [];

        $this->load->model('account/address');

        $results = $this->model_account_address->getAddresses($this->customer->getId());

        foreach ($results as $result) {
           
            $format = '{firstname} {lastname}' . "\n" . '{company}' . "\n" . '{address_1}' . "\n" . '{address_2}' . "\n" . '{city} {postcode}' . "\n" . '{zone}' . "\n" . '{country}';
            
            $find = [
                '{firstname}',
                '{lastname}',
                '{company}',
                '{address_1}',
                '{address_2}',
                '{city}',
                '{postcode}',
                '{zone}',
                '{zone_code}',
                '{country}'
            ];

            $replace = [
                'firstname' => $result['firstname'],
                'lastname'  => $result['lastname'],
                'company'   => $result['company'],
                'address_1' => $result['address_1'],
                'address_2' => $result['address_2'],
                'city'      => $result['city'],
                'postcode'  => $result['postcode'],
                'zone'      => $result['zone'],
                'zone_code' => $result['zone_code'],
                'country'   => $result['country']
            ];

            $data['addresses'][] = [
                'address_id' => $result['address_id'],
                'address'    => str_replace(["\r\n", "\r", "\n"], '<br/>', preg_replace(["/\s\s+/", "/\r\r+/", "/\n\n+/"], '<br/>', trim(str_replace($find, $replace, $format)))),
                'edit'       => $this->url->link('account/address.form', 'language=' . $this->config->get('config_language') . '&customer_token=' . $this->session->data['customer_token'] . '&address_id=' . $result['address_id']),
                'delete'     => $this->url->link('account/address.delete', 'language=' . $this->config->get('config_language') . '&customer_token=' . $this->session->data['customer_token'] . '&address_id=' . $result['address_id'])
            ];
        }

        return $this->load->view('account/address_list', $data);
    }

    public function address_form(string &$route, array &$data, mixed &$output): void {
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');
        $address_info = [];
        if (isset($this->request->get['address_id'])) {
            $this->load->model('account/address');

            $address_info = $this->model_account_address->getAddress($this->customer->getId(), $this->request->get['address_id']);
        }
        if (isset($address_info['sub_district_id'])) {
            $data['sub_district_id'] = $address_info['sub_district_id'];
        } else {
            $data['sub_district_id'] = 0;
        }

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-country').trigger('change');";
        $replace = "
        $('#input-zone').on('change', function () {
    var element = this;
        $.ajax({
            url: 'index.php?route=extension/hpsb/localisation/zone&language={{ language }}&zone_id=' + $('#input-zone').val(),
            dataType: 'json',
            beforeSend: function () {
                $(element).prop('disabled', true);
                $('#input-subdistrict').prop('disabled', true);
            },
            complete: function () {
                $(element).prop('disabled', false);
                $('#input-subdistrict').prop('disabled', false);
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

                $('#input-subdistrict').html(html);
                $('#input-subdistrict').trigger('change');
            },
            error: function (xhr, ajaxOptions, thrownError) {
               
            }
        });
});

$('#input-subdistrict').on('change', function() {
if($.isNumeric($('#input-subdistrict').val())) {
var the_value = $('#input-subdistrict option:selected').text();
$('input[name=\'city\']').val(the_value);
} else {
$('input[name=\'city\']').val('');
}
});
        $('#input-city').parent().hide();
        $('#input-country').trigger('change');";
        $output = str_replace( $find, $replace, $template_buffer );
            
        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "{% for custom_field in custom_fields %}";
        $replace = '
        <div class="row mb-3 required">
         <label for="input-subdistrict" class="col-sm-2 col-form-label">{{ entry_subdistrict }}</label>
        <div class="col-sm-10">
          <select name="sub_district_id" id="input-subdistrict" class="form-select"></select>
          <div id="error-subdistrict" class="invalid-feedback"></div>
          </div>
        </div>
        {% for custom_field in custom_fields %}';
        $output = str_replace( $find, $replace, $template_buffer );

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find = "$('#input-zone').html(html);";
        $replace = "$('#input-zone').html(html);;
        $('#input-zone').trigger('change');";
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
        $dir_template = DIR_TEMPLATE . 'default/template/';
        $template_file = $dir_template . $route . '.twig';
        if (file_exists( $template_file ) && is_file( $template_file )) {
            
            return file_get_contents( $template_file );
        }
        trigger_error("Cannot find template file for route '$route'");
        exit;
    }

    
}
