<?php
namespace Opencart\Catalog\Controller\Extension\Hpsb\Localisation;
class Subdistrict extends \Opencart\System\Engine\Controller {
public function index() {
        $json = [];
    
        $this->load->model('extension/hpsb/localisation/subdistrict');
        $subdistrict_info = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrict((int)$this->request->get['subdistrict_id']);
    
        if ($subdistrict_info) {
            $json = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrictVillage((int)$subdistrict_info['sub_district_id']);
        }
    
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

}