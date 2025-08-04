<?php

namespace Opencart\Admin\Controller\Extension\Hpsb\Event;

class Admin extends \Opencart\System\Engine\Controller {
    public function menu_left(string $route, array &$data, mixed &$output): void {
        $settings = array();

         $hpsb = [];
         if ($this->user->hasPermission('access', 'extension/hpsb/module/bundle_setting')) {
                $hpsb[] = array(
                    'name'     => 'Settings',
                    'href'     => $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true),
                    'children' => array()
                );

            $data['menus'][] = array(
                'id'       => 'menu-hpsb',
                'icon'     => 'fa fa-file-pdf fw',
                'name'     => 'HP Shipping Bundle',
                'href'     => '',
                'children' =>  $hpsb
            );
           }
        if ($this->user->hasPermission('access', 'extension/hpsb/module/bundle_setting')) {

            $menu_left = '<li><a href="' . $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true) . '">HP Shipping Bundle</a></li>';
        
            $output = str_replace('<ul id="collapse-hpwd" class="collapse">', '<ul id="collapse-hpwd" class="collapse">' . $menu_left,  $output);
        }
        if ($this->user->hasPermission('access', 'extension/hpsb/localisation/subdistrict')) {
            $menu_left = '<li><a href="' . $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'], true) . '">Subdistrict</a></li>';
        
            $output = str_replace('<ul id="collapse-8-2" class="collapse show" style="">', '<ul id="collapse-8-2" class="collapse show" style="">' . $menu_left,  $output);
        }
        if ($this->user->hasPermission('access', 'extension/hpsb/localisation/area')) {
            $menu_left = '<li><a href="' . $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'], true) . '">Area</a></li>';
        
            $output = str_replace('<ul id="collapse-8-2" class="collapse show" style="">', '<ul id="collapse-8-2" class="collapse show" style="">' . $menu_left,  $output);
        }
        if ($this->user->hasPermission('access', 'extension/hpsb/localisation/village')) {
            $menu_left = '<li><a href="' . $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'], true) . '">Village</a></li>';
        
            $output = str_replace('<ul id="collapse-8-2" class="collapse show" style="">', '<ul id="collapse-8-2" class="collapse show" style="">' . $menu_left,  $output);
        }

    }
    public function common_header(string $route, array &$data, mixed &$output): void {
        $this->session->data['hp_ext'][]= array(
        "code" => "hpsb",
        "group" => "module_bundle",
        "link" => "extension/module/bundle_setting",
        "name" => "HP Shipping Bundle",
        "db_key" => "hpwd_theq");
    }

    public function sale_order_list(string $route, array &$data, mixed &$output): void {
         $this->load->language('extension/hppdfi/sale/order');
    
        $data['download_pdf_invoices'] = $this->url->link('extension/hppdfi/module/pdf_invoice.generate', 'user_token=' . $this->session->data['user_token'],true);
            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '<button type="submit" id="button-invoice" form="form-order" formaction="{{ invoice }}" formtarget="_blank" data-bs-toggle="tooltip" title="{{ button_invoice_print }}" class="btn btn-info"><i class="fa-solid fa-print"></i></button>';
            $replace = '<button type="submit" id="button-invoice" form="form-order" formaction="{{ invoice }}" formtarget="_blank" data-bs-toggle="tooltip" title="{{ button_invoice_print }}" class="btn btn-info"><i class="fa-solid fa-print"></i></button>
            {% if download_pdf_invoices %}<button type="submit" id="button-invoice" form="form-order" formaction="{{ download_pdf_invoices }}" formtarget="_blank" data-toggle="tooltip" title="{{ button_pdf_attach }}" class="btn btn-info"><i class="fa fa-file-pdf"></i></button>{% endif %}';
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "$('#button-shipping, #button-invoice').prop('disabled', true);";
            $replace = "$('#button-shipping, #button-invoice, #button-pdf-invoice').prop('disabled', true);";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = " $('#button-invoice').prop('disabled', false);";
            $replace = " $('#button-invoice').prop('disabled', false);
                        $('#button-invoice, #button-pdf-invoice').prop('disabled', false);";
            $output = str_replace( $find, $replace, $template_buffer );

    }

    public function sale_order_info(string $route, array &$data, mixed &$output): void {
         $this->load->language('extension/hppdfi/sale/order');
        $data['download_pdf_invoice'] = $this->url->link('extension/hppdfi/module/pdf_invoice.generate', 'user_token=' . $this->session->data['user_token'] . '&order_id=' . (int)$this->request->get['order_id'], true);
            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = '<div class="float-end">';
            $replace = '<div class="float-end">{% if download_pdf_invoice %}<a href="{{ download_pdf_invoice }}" target="_blank" data-toggle="tooltip" title="{{ button_pdf_attach }}" class="btn btn-info" style="margin-right:4px;"><i class="fa fa-file-pdf"></i></a>{% endif %}';
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "{{ footer }}";
            $replace = "
            <script><!--
                (function($){
                  $(document).ready(function(){
                    $('input[name=notify]').change(function(){
                      if ($(this).prop('checked')) {
                        $('#form-group-pdf-invoice').show();
                      } else {
                        $('#form-group-pdf-invoice').hide();
                      }
                    }).change();
                  });
                })(jQuery);
            //--></script>
            {{ footer }}";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "$('#history').load('index.php?route=sale/order.history&user_token={{ user_token }}&order_id=' + $('#input-order-id').val());";
            $replace = "$('#history').load('index.php?route=sale/order.history&user_token={{ user_token }}&order_id=' + $('#input-order-id').val());
                       $('input[name=notify], input[name=attach_invoice_pdf]').prop('checked', false);
                        $('#form-group-pdf-invoice').hide();";
            $output = str_replace( $find, $replace, $template_buffer );

            $template_buffer = $this->getTemplateBuffer($route,$output);
            $find = "<legend>{{ text_history_add }}</legend>";
            $replace = '<legend>{{ text_history_add }}</legend>
                        <div id="form-group-pdf-invoice" class="row mb-3" style="display:none;">
                  <label class="col-sm-2 col-form-label">{{ entry_pdf_attach }}</label>
                  <div class="col-sm-10">
                    <div class="form-check form-switch form-switch-lg">
                      <input type="hidden" name="attach_invoice_pdf" value="0"/>
                      <input type="checkbox" name="attach_invoice_pdf" value="1" id="input-attach_invoice_pdf" class="form-check-input"/>
                    </div>
                  </div>
                </div>';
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
