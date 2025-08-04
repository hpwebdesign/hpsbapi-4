<?php

namespace Opencart\Admin\Controller\Extension\Hpsb\Event;

class Customer extends \Opencart\System\Engine\Controller {
    
    public function customer_save(string $route, array &$data): void {
        $json = [];
        $this->load->language('extension/hpsb/customer/customer');
        if (isset($this->request->post['address'])) {
            foreach ($this->request->post['address'] as $key => $value) {
                if (!isset($value['country_id']) || $value['country_id'] == '') {
                    $json['error']['address_' . $key . '_country'] = $this->language->get('error_country');
                }
                if (!isset($value['zone_id']) || $value['zone_id'] == '') {
                    $json['error']['address_' . $key . '_zone'] = $this->language->get('error_zone');
                }
                if (!isset($value['sub_district_id']) || $value['sub_district_id'] == '') {
                    $json['error']['address_' . $key . '_subdistrict'] = $this->language->get('error_sub_district_id');
                     $json['error']['warning'] = $this->language->get('error_warning');
                   
                }
                if($this->config->get('module_bundle_village')) {
                    if (!isset($value['village_id']) || $value['village_id'] == '') {
                    $json['error']['address_' . $key . '_village'] = $this->language->get('error_village');
                    $json['error']['warning'] = $this->language->get('error_warning');
                   
                }
                 }
                 if($this->config->get('module_bundle_area')) {
                    if (!isset($value['area_id']) || $value['area_id'] == '') {
                    $json['error']['address_' . $key . '_area'] = $this->language->get('error_area');
                    $json['error']['warning'] = $this->language->get('error_warning');
                   
                }
                 }
            }
            if ($json) {
             $this->response->addHeader('Content-Type: application/json');
             $this->response->setOutput(json_encode($json));
            }
        }

    }

    public function add_customer(string $route, array &$args, mixed &$output): void {
       $customer_id = $output;
       $data = $args[0] ?? [];
       $this->db->query("DELETE FROM `" . DB_PREFIX . "address` WHERE `customer_id` = '" . (int)$customer_id . "'");

        if (isset($data['address'])) {
            foreach ($data['address'] as $address) {
                $sub_district_id = $address['sub_district_id'] ?? 0;
                $village_id = $address['village_id'] ?? 0;
                $area_id = $address['area_id'] ?? 0;
                $this->db->query("INSERT INTO `" . DB_PREFIX . "address` SET `address_id` = '" . (int)$address['address_id'] . "', `customer_id` = '" . (int)$customer_id . "', `firstname` = '" . $this->db->escape($address['firstname']) . "', `lastname` = '" . $this->db->escape($address['lastname']) . "', `company` = '" . $this->db->escape($address['company']) . "', `address_1` = '" . $this->db->escape($address['address_1']) . "', `address_2` = '" . $this->db->escape($address['address_2']) . "', `city` = '" . $this->db->escape($address['city']) . "', `postcode` = '" . $this->db->escape($address['postcode']) . "', `country_id` = '" . (int)$address['country_id'] . "', `zone_id` = '" . (int)$address['zone_id'] . "', `custom_field` = '" . $this->db->escape(isset($address['custom_field']) ? json_encode($address['custom_field']) : json_encode([])) . "', `default` = '" . (isset($address['default']) ? (int)$address['default'] : 0) . "', sub_district_id = '" . (int)$sub_district_id . "', village_id = '" . (int)$village_id . "', area_id = '" . (int)$area_id . "'");
            }
        }

    }

    public function edit_customer(string $route, array &$args, mixed &$output): void {
       $customer_id = $args[0] ?? 0;
       $data = $args[1] ?? [];
       $this->db->query("DELETE FROM `" . DB_PREFIX . "address` WHERE `customer_id` = '" . (int)$customer_id . "'");

        if (isset($data['address'])) {
            foreach ($data['address'] as $address) {
                $sub_district_id = $address['sub_district_id'] ?? 0;
                $village_id = $address['village_id'] ?? 0;
                $area_id = $address['area_id'] ?? 0;
                $this->db->query("INSERT INTO `" . DB_PREFIX . "address` SET `address_id` = '" . (int)$address['address_id'] . "', `customer_id` = '" . (int)$customer_id . "', `firstname` = '" . $this->db->escape($address['firstname']) . "', `lastname` = '" . $this->db->escape($address['lastname']) . "', `company` = '" . $this->db->escape($address['company']) . "', `address_1` = '" . $this->db->escape($address['address_1']) . "', `address_2` = '" . $this->db->escape($address['address_2']) . "', `city` = '" . $this->db->escape($address['city']) . "', `postcode` = '" . $this->db->escape($address['postcode']) . "', `country_id` = '" . (int)$address['country_id'] . "', `zone_id` = '" . (int)$address['zone_id'] . "', `custom_field` = '" . $this->db->escape(isset($address['custom_field']) ? json_encode($address['custom_field']) : json_encode([])) . "', `default` = '" . (isset($address['default']) ? (int)$address['default'] : 0) . "', sub_district_id = '" . (int)$sub_district_id . "', village_id = '" . (int)$village_id . "', area_id = '" . (int)$area_id . "'");
            }
        }

    }

    public function get_address(string $route, array &$args, mixed &$output): mixed {
        $address_id = $args[0] ?? 0;
        $address_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "address` WHERE `address_id` = '" . (int)$address_id . "'");
        if ($address_query->num_rows) {
        $output['sub_district_id'] = $address_query->row['sub_district_id'];
        $output['village_id'] = $address_query->row['village_id'];
        $output['area_id'] = $address_query->row['area_id'];
        }

        return $output;

    }

    public function customer_form(string $route, array &$data, mixed &$output): void {
        $this->load->language('extension/hpsb/customer/customer');
        $this->load->model('extension/hpsb/module/bundle_setting');
        $data['village'] = $this->config->get('module_bundle_village');
        $data['area'] = $this->config->get('module_bundle_area');
        if (isset($this->request->get['customer_id'])) {
            $data['addresses'] = $this->model_extension_hpsb_module_bundle_setting->getAddresses((int)$this->request->get['customer_id']);
        } else {
            $data['addresses'] = [];
        }
        
            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '// Custom Fields';
            $replace = "
            html += '  <div class=\"row mb-3 required\">';
        html += '    <label class=\"col-sm-2 col-form-label\" for=\"input-sub-district-id' + address_row + '\">{{ entry_city }}</label>';
        html += '    <div class=\"col-sm-10\"><input type=\"hidden\" name=\"address[' + address_row + '][city]\" value=\"\" placeholder=\"{{ entry_city }}\" id=\"input-city' + address_row + '\" class=\"form-control\" /><select name=\"address[' + address_row + '][sub_district_id]\" id=\"input-subdistrict' + address_row + '\" onchange=\"subdistrict(this, ' + address_row + ' , \'\');\" class=\"form-control\"><option value=\"\">{{ text_none }}</option></select> <div id=\"error-address-' + address_row + '-subdistrict\" class=\"invalid-feedback\"></div></div>';
        html += '  </div>';
        html += '{% if village %}<div class=\"row mb-3 required\">';
        html += '    <label class=\"col-sm-2 col-form-label\" for=\"input-village-id' + address_row + '\">{{ entry_village }}</label>';
        html += '    <div class=\"col-sm-10\"><select name=\"address[' + address_row + '][village_id]\" id=\"input-village' + address_row + '\" onchange=\"village(this, ' + address_row + ', \'\');\" class=\"form-control\"><option value=\"\">{{ text_none }}</option></select></div>';
        html += ' <div id=\"error-address-' + address_row + '-village\" class=\"invalid-feedback\"></div></div>{% endif %}';
        html += '{% if area %}<div class=\"row mb-3 required\">';
        html += '    <label class=\"col-sm-2 col-form-label\" for=\"input-area-id' + address_row + '\">{{ entry_area }}</label>';
        html += '    <div class=\"col-sm-10\"><select name=\"address[' + address_row + '][area_id]\" id=\"input-village' + address_row + '\" class=\"form-control\"><option value=\"\">{{ text_none }}</option></select></div>';
        html += '  <div id=\"error-address-' + address_row + '-area\" class=\"invalid-feedback\"></div></div>{% endif %}';
           // Custom Fields";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '$(this).parent().before(html);';
            $replace = "$(this).parent().before(html);
                $('#input-address-' + address_row + '-city').parent().parent().hide();
            ";
            $output = str_replace( $find, $replace, $template_buffer );

             $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '{% set address_row = address_row + 1 %}';
            $replace = "<script type=\"text/javascript\"><!--
        $('input[name=\'address[{{ address_row }}][city]\']').parent().parent().hide();

        html = '<div class=\"row mb-3 required\">';
        html += '<label class=\"col-sm-2 col-form-label\" for=\"input-city{{ address_row }}\">{{ entry_city }}</label>';
        html += '<div class=\"col-sm-10\"><input type=\"hidden\" name=\"address[{{ address_row }}][city]\" value=\"{{ address.city }}\" />';
        html += '<select name=\"address[{{ address_row }}][sub_district_id]\" id=\"input-subdistrict{{ address_row }}\" class=\"form-control\">';
        html += '{% if error_address[address_row].subdistrict %}';
        html += '<div id=\"error-address-' + address_row + '-subdistrict\" class=\"invalid-feedback\">{{ error_address[address_row].subdistrict }}</div>{% endif %}';
        html += '</select></div></div>';
        html += '{% if village %}<div class=\"row mb-3 required\">';
        html += '<label class=\"col-sm-2 col-form-label\" for=\"input-village{{ address_row }}\">{{ entry_village }}</label>';
        html += '<div class=\"col-sm-10\">';
        html += '<select name=\"address[{{ address_row }}][village_id]\" id=\"input-village{{ address_row }}\" class=\"form-control\">';
        html += '{% if error_address[address_row].village %}';
        html += '<div id=\"error-address-' + address_row + '-village\" class=\"invalid-feedback\">{{ error_address[address_row].village }}</div>{% endif %}';
        html += '</select></div></div>{% endif %}';
        html += '{% if area %}<div class=\"row mb-3 required\">';
        html += '<label class=\"col-sm-2 col-form-label\" for=\"input-area{{ address_row }}\">{{ entry_area }}</label>';
        html += '<div class=\"col-sm-10\">';
        html += '<select name=\"address[{{ address_row }}][area_id]\" id=\"input-area{{ address_row }}\" class=\"form-control\">';
        html += '{% if error_address[address_row].area %}';
        html += '<div id=\"error-address-' + address_row + '-area\" class=\"invalid-feedback\">{{ error_address[address_row].area }}</div>{% endif %}';
        html += '</select></div></div>{% endif %}';

        $('select[name=\"address[{{ address_row }}][zone_id]\"]').parent().parent().after(html);

        $('select[name=\"address[{{ address_row }}][zone_id]\"]').attr(\"onchange\", \"zone(this, '{{ address_row }}', '{{ address.sub_district_id }}');\");
        $('select[name=\"address[{{ address_row }}][sub_district_id]\"]').attr(\"onchange\", \"subdistrict(this, '{{ address_row }}', '{{ address.village_id }}');\");
        $('select[name=\"address[{{ address_row }}][village_id]\"]').attr(\"onchange\", \"village(this, '{{ address_row }}', '{{ address.area_id }}');\");
        //--></script>
            {% set address_row = address_row + 1 %}";
            $output = str_replace( $find, $replace, $template_buffer );
         
        $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "$('#tab-address select[name$=\'[country_id]\']:disabled:first').trigger('change');";
            $replace = "$('#tab-address select[name=\'address[' + $(element).attr('data-address-row') + '][zone_id]\']').trigger('change');
                $('#tab-address select[name$=\'[country_id]\']:disabled:first').trigger('change');
            ";
            $output = str_replace( $find, $replace, $template_buffer );
    
         $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "html += '      <select name=\"address[' + address_row + '][zone_id]\" id=\"input-address-' + address_row + '-zone\" class=\"form-select\" disabled><option value=\"\">{{ text_none|escape('js') }}</option></select>';";
            $replace = "html += '      <select onchange=\"zone(this,'+address_row+',0)\" name=\"address[' + address_row + '][zone_id]\" id=\"input-address-' + address_row + '-zone\" class=\"form-select\" disabled><option value=\"\">{{ text_none|escape('js') }}</option></select>';";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "html += '>' + json['zone'][i]['name'] + '</option>';";
            $replace = "var type = json['zone'][i]['type'] == 'Kota' ? 'Kota' : 'Kab.';
                        html += '>' + json['zone'][i]['name'] + '</option>';";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '{{ footer }}';
            $replace = "<script>
           // $('select[name=\'address[' + index + '][city]\']').parent().hide();
            function zone(element, index, sub_district_id) {
                $.ajax({
                url: 'index.php?route=extension/hpsb/localisation/subdistrict.zone&user_token={{ user_token }}&zone_id=' + element.value,
                dataType: 'json',
                beforeSend: function() {
                $(element).prop('disabled', true);
                },
                complete: function() {
                 $(element).prop('disabled', false);
                },
                success: function(json) {
                html = '<option value=\"\">{{ text_select }}</option>';

                if (json['subdistrict'] && json['subdistrict'] != '') {
                for (i = 0; i < json['subdistrict'].length; i++) {
                html += '<option value=\"' + json['subdistrict'][i]['sub_district_id'] + '\"';

                if (json['subdistrict'][i]['sub_district_id'] == sub_district_id) {
                html += ' selected=\"selected\"';
                }

                html += '>' +  json['subdistrict'][i]['name'] + '</option>';
                }
                } else {
                html += '<option value=\"0\" selected=\"selected\">{{ text_none }}</option>';
                }

                $('select[name=\'address[' + index + '][sub_district_id]\']').html(html);

                $('input[name=\'address[' + index + '][city]\']').val('');


                $('select[name=\'address[' + index + '][sub_district_id]\']').trigger('change');

                },
                error: function(xhr, ajaxOptions, thrownError) {
                 alert(thrownError + ' ' + xhr.statusText + ' ' + xhr.responseText);
                }
                });




                $('select[name=\'address[' + index + '][sub_district_id]\']').on('change', function() {
                if($.isNumeric($('select[name=\'address[' + index + '][sub_district_id]\']').val())) {
                var the_value = $('select[name=\'address[' + index + '][sub_district_id]\'] option:selected').text();
                $('input[name=\'address[' + index + '][city]\']').val(the_value);
                } else {
                $('input[name=\'address[' + index + '][city]\']').val('');
                }
                });
                }
                function subdistrict(element, index, village_id) {
                $.ajax({
                url: 'index.php?route=extension/hpsb/localisation/subdistrict.subdistrict&user_token={{ user_token }}&sub_district_id=' + element.value,
                dataType: 'json',
                beforeSend: function() {
                $('select[name=\'address[' + index + '][sub_district_id]\']').prop('disabled', true);
                },
                complete: function() {
                $('select[name=\'address[' + index + '][sub_district_id]\']').prop('disabled', false);
                },
                success: function(json) {
                html = '<option value=\"\">{{ text_select }}</option>';
                json.forEach(village => {
                if (village_id == village.village_id) {
                html += '<option selected value=\"'+village.village_id+'\">'+village.name+'</option>';
                }else{
                html += '<option value=\"'+village.village_id+'\">'+village.name+'</option>';
                }
                });
                if (!json) {
                html += '<option value=\"0\" selected=\"selected\">{{ text_none }}</option>';
                }

                $('select[name=\'address[' + index + '][village_id]\']').html(html);
                $('select[name=\'address[' + index + '][village_id]\']').trigger('change');

                },
                error: function(xhr, ajaxOptions, thrownError) {
                // alert(thrownError + '' + xhr.statusText +'' + xhr.responseText);
                }
                });
                }
                function village(element, index, area_id) {
                $.ajax({
                url: 'index.php?route=lextension/hpsb/localisation/subdistrict.village&user_token={{ user_token }}&village_id=' + element.value,
                dataType: 'json',
                beforeSend: function() {
                $('select[name=\'address[' + index + '][village_id]\']').prop('disabled', true);
                },
                complete: function() {
                $('select[name=\'address[' + index + '][village_id]\']').prop('disabled', false);
                },
                success: function(json) {
                html = '<option value=\"\">{{ text_select }}</option>';
                json.forEach(area => {
                if (area_id == area.area_id) {
                html += '<option selected value=\"'+area.area_id+'\">'+area.name+'</option>';
                }else{
                html += '<option value=\"'+area.area_id+'\">'+area.name+'</option>';
                }
                });
                if (!json) {
                html += '<option value=\"0\" selected=\"selected\">{{ text_none }}</option>';
                }

                $('select[name=\'address[' + index + '][area_id]\']').html(html);
                if(area_id) {
                $('select[name=\'address[' + index + '][area_id]\']').trigger('change');
                }
                },
                error: function(xhr, ajaxOptions, thrownError) {
                // alert(thrownError + '' + xhr.statusText + '' + xhr.responseText);
                }
                });
                }
                </script>
            {{ footer }}";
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
