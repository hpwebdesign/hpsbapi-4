<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event;

class Footer extends \Opencart\System\Engine\Controller {
    public function index(string $route, array &$args, mixed &$output): void {
        if ($this->config->get('module_bundle_status') && $this->config->get('module_bundle_check_shipping_cost_status')) {
            $product_id = isset($this->request->get['product_id']) ? $this->request->get['product_id'] : 0;
            $button_placement = $this->config->get('module_bundle_placement_position') ? $this->config->get('module_bundle_placement_position') : '#product';
            $html = "<script>
            $(document).ready(function(){
                if ($('$button_placement').length){
                    $('$button_placement').after(\"<div id='hpsb'></div>\");
                    $('#hpsb').html('');
                    $('#hpsb').load('index.php?route=extension/hpsb/module/hp_shipping_bundle&product_id=$product_id');
                }
            });
        </script>";

            $output = str_replace('</body>', $html . '</body>',  $output);
        }
    }

 
}
