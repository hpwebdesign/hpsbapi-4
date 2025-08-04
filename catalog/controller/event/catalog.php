<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event;

class Catalog extends \Opencart\System\Engine\Controller {

    public function mail_order_add(string $route, array &$data): void {
        $order_status_id = $data[1]; 
        $order_info = $data[0];
        if ($this->config->get('module_pdf_invoice_status') && $this->config->get('module_pdf_invoice_attach') && (!$this->config->get('module_pdf_invoice_order_complete') || in_array($order_status_id, $this->config->get('config_complete_status')))) {
            $this->load->model('extension/hppdfi/module/pdf_invoice');

            $pdf_invoice = $this->model_extension_hppdfi_module_pdf_invoice->getInvoice($order_info, true);
            $dir = DIR_CACHE . 'invoices/';
            if ($pdf_invoice) {
                $mail->addAttachment($dir.$pdf_invoice,$pdf_invoice);
                $data['pdf_invoice'] = $pdf_invoice;
            }
        }
    }

    public function account_order_list(string &$route, array &$data, mixed &$output): void {
         $this->language->load('extension/hppdfi/module/pdf_invoice');
        $orders = [];
                foreach($data['orders'] as &$result) {
                    $order_info = $this->model_account_order->getOrder($result['order_id']);

                    if ($this->config->get('module_pdf_invoice_status') && $this->config->get('module_pdf_invoice_download') && $order_info && (!$this->config->get('module_pdf_invoice_order_complete') || in_array($order_info['order_status_id'], $this->config->get('config_complete_status')))) {
                        $download_invoice = $this->url->link('extension/hppdfi/module/pdf_invoice.generate', 'order_id=' . $result['order_id']);
                    } else {
                        $download_invoice = '';
                    }
                    
                    $result['download_invoice'] = $download_invoice;
                    $orders[] = $result;
                }
        $data['orders'] = $orders;
        $template_buffer = $this->getTemplateBuffer($route,$output);
            $find='<td class="text-end"><a href="{{ order.view }}" data-bs-toggle="tooltip" title="{{ button_view }}" class="btn btn-info"><i class="fa-solid fa-eye"></i></a></td>';
            $replace='<td class="text-end">
            {% if order.download_invoice %}<a href="{{ order.download_invoice }}" target="_blank" class="btn btn-warning" data-toggle="tooltip" title="{{ button_invoice }}"><i class="fa fa-file-pdf"></i></a>{% endif %} 
            <a href="{{ order.view }}" data-bs-toggle="tooltip" title="{{ button_view }}" class="btn btn-info"><i class="fa-solid fa-eye"></i></a>
            </td>';
            $output = str_replace( $find, $replace, $template_buffer );
    }

    public function account_order_info(string &$route, array &$data, mixed &$output): void {
      $this->language->load('extension/hppdfi/module/pdf_invoice');
        if ($this->config->get('module_pdf_invoice_status') && $this->config->get('module_pdf_invoice_download') && (!$this->config->get('module_pdf_invoice_order_complete') || in_array($order_info['order_status_id'], $this->config->get('config_complete_status')))) {
                $this->language->load('extension/module/pdf_invoice');
            $data['button_invoice'] = $this->language->get('button_invoice');
            $data['download_invoice'] = $this->url->link('extension/hppdfi/module/pdf_invoice.generate', 'order_id='.$data['order_id'], true);
        }

        $template_buffer = $this->getTemplateBuffer($route,$output);
        $find='<h1>{{ heading_title }}</h1>';
        $replace='<h1>{{ heading_title }}</h1>
                 {% if download_invoice %}<div class="pull-left"><a href="{{ download_invoice }}" target="_blank" class="btn btn-primary"><i class="fa fa-file-pdf"></i> {{ button_invoice }}</a></div>{% endif %}';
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
