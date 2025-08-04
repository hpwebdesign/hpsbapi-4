<?php
namespace Opencart\Catalog\Controller\Extension\Hpsb\Localisation;
class Zone extends \Opencart\System\Engine\Controller {
public function index() {
        $json = array();

            $this->load->model('localisation/zone');

            $zone_info = $this->model_localisation_zone->getZone((int)$this->request->get['zone_id']);

            if ($zone_info) {
            $this->load->model('extension/hpsb/localisation/subdistrict');

                $json = array(
                    'zone_id'        => $zone_info['zone_id'],
                    'name'           => $zone_info['name'],
                    'postal_code'    => $zone_info['postal_code'],
                    'subdistrict'    => $this->model_extension_hpsb_localisation_subdistrict->getSubdistrictsByZoneId($this->request->get['zone_id']),
                    'status'         => $zone_info['status']
                );
            }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

}