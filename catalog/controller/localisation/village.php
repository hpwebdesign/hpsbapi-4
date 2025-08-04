<?php
namespace Opencart\Catalog\Controller\Extension\Hpsb\Localisation;
class Village extends \Opencart\System\Engine\Controller {
public function index() {
        $json = [];

        $this->load->model('extension/hpsb/localisation/subdistrict');
        $village_info = $this->model_extension_hpsb_localisation_subdistrict->getVillage((int)$this->request->get['village_id']);

        if ($village_info) {
            $json = $this->model_extension_hpsb_localisation_subdistrict->getArea((int)$village_info['village_id']);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

}