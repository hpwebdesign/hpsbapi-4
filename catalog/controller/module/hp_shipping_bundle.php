<?php
namespace Opencart\Catalog\Controller\Extension\Hpsb\Module;
class HpShippingBundle extends \Opencart\System\Engine\Controller {

    public function index() {
        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');
        $this->load->model('catalog/product');

         $this->load->language('extension/shipping/hp_shipping_bundle');

        $data['check_shipping_cost_status'] = $this->config->get('module_bundle_check_shipping_cost_status') && $this->config->get('module_bundle_status');
        $data['placeholder'] = $this->config->get('module_bundle_check_shipping_cost_placeholder_' . $this->config->get('config_language_id'));
        $data['heading_title'] = $this->config->get('module_bundle_check_shipping_cost_heading_' . $this->config->get('config_language_id'));
        $data['description'] = $this->config->get('module_bundle_check_shipping_cost_description_' . $this->config->get('config_language_id'));

        if(!$data['check_shipping_cost_status']){
            return;
        }

        $active_shipping = $this->config->get('module_bundle_preferred_shipping');
        $shippings = array();
        if ($active_shipping) {
            foreach ($active_shipping as $result) {

                $arr = explode("_", $result);
                $name = $arr[0];

                if (!in_array($name, $shippings)) {
                    $shippings[$name] =  'extension/hpsb/catalog//view/image/shipping/' . $name . '.png';
                }
            }
        } else {
            $shippings = array();
        }
         $product_info = [];
        if (isset($this->request->get['product_id'])) {
            $product_info = $this->model_catalog_product->getProduct($this->request->get['product_id']);
        }
        $this->load->model('localisation/country');
        $data['product_id'] = $this->request->get['product_id'] ?? 0;
        $data['countries'] = $this->model_localisation_country->getCountries();
        $data['quantity'] = $product_info['quantity'] ?? 1;
        $data['shippings'] = $shippings;
        $data['weight'] =  $product_info ? (float)round($product_info['weight'], 2) : 0;
       

        return $this->response->setOutput($this->load->view('extension/hpsb/module/hp_shipping_bundle', $data));
    }

    public function getShippingCost(){
        // Shipping Methods
    $method_data = array();

    $this->load->model('setting/extension');
    $shippings = $this->config->get('module_bundle_preferred_shipping');

    $shipping_address = array();

    if(isset($this->request->post['weight'])) {
        $weight = $this->request->post['weight'];
    }

    if(isset($this->request->post['courier'])) {
        $courier = $this->request->post['courier'];
    } else {
        $courier = '';
    }

    if (isset($this->request->post['zone_id'])) {
      $shipping_address['zone_id'] = $this->request->post['zone_id'];
    }

    if (isset($this->request->post['country_id'])) {
      $shipping_address['country_id'] = $this->request->post['country_id'];
    }

    if (isset($this->request->post['subdistrict_id'])) {
      $shipping_address['sub_district_id'] = $this->request->post['subdistrict_id'];
    }

    $sub_district_id = isset($this->request->post['subdistrict_id']) ? $this->request->post['subdistrict_id'] : 0;
    
    $unit = $this->weight->getUnit($this->config->get('config_weight_class_id'));
    $minimum = 1;
    $this->load->model('catalog/product');
    if(isset($this->request->get['product_id'])) {
        $product_info = $this->model_catalog_product->getProduct($this->request->get['product_id']);
        $minimum = $product_info['minimum'];
        $unit = $this->weight->getUnit($product_info['weight_class_id']);

    }

    if ($unit == 'g') {
            $weight = $weight;
    } else if ($unit == 'kg') {
            $weight = $weight * 1000;
    }
    if ($weight == 0) {
        $weight = 1;
    }

    $total_weight = $weight * $minimum;
    if ($sub_district_id) {
        $this->shipping->getAllCourriersCheckCost($this->config->get('module_bundle_sub_district_id'),$sub_district_id,$total_weight);
    }

        $results = $this->shipping->getCostsCheckShipping($this->config->get('module_bundle_sub_district_id'),$sub_district_id,$total_weight, $courier);
            if(count($results) > 0){
                foreach ($results as $key => $value) {
                    $results[$key]['service'] = $value['service'];
                    $cost = ($this->session->data['currency'] == 'IDR') ? "Rp. ". number_format($value['cost'],0,",",".") : $this->currency->format($this->currency->convert($value['cost'], 'IDR', 'USD'),$this->session->data['currency']);
                    $results[$key]['cost'] = $cost;
                    $results[$key]['etd'] = $value['etd'];
                }
            }
        
    $this->response->setOutput(json_encode($results));


}

private function shippingservice() {
        // Shippings
        return  array(
            'first_reg' => 'Regular Service',
            'first_ons' => 'ONS Service',
            'first_sds' => 'SDS Service',
            'idl_icon' => 'IDL Ekonomis (iCON)',
            'idl_ireg' => 'IDL Regular (iREG)',
            'idl_isds' => 'IDL Same Day Service (iSDS)',
            'idl_ions' => 'IDL Overnight Service (iONS)',
            'idl_iscf' => 'IDL Special Fleet (iSCF)',
            'jne_oke'   => 'JNE OKE',
            'jne_reg'   => 'JNE Regular',
            'jne_yes'   => 'JNE YES',
            'jnt_ez'        => 'J&T EZ (Regular Service)',
            'ncs_nrs'   => 'NRS Reguler Service',
            'ncs_ons'   => 'ONS Overnight Service',
            'ncs_sds'   => 'SDS Same Day Service',
            'ninja_standard' => 'Ninja Standard',
            'ninja_nextday'  => 'Ninja Next Day',
            'sicepat_reg'     => 'Sicepat Reguler',
            'sicepat_best'     => 'Sicepat Best',
            'sicepat_siunt'     => 'Sicepat SiUntung',
            'sicepat_gokil' => 'Sicepat Gokil',
            'pos_biasa'     => 'POS Biasa',
            'pos_paketkilat' => 'POS Paket Kilat',
            'pos_express'   => 'POS Express',
            'tiki_eco'      => 'TIKI Economy',
            'tiki_reg'      => 'TIKI Regular',
            'tiki_sds'      => 'TIKI Same Day Service',
            'tiki_hds'      => 'TIKI Holiday Delivery Service',
            'tiki_ons'      => 'TIKI One Night Service',
            'pahala_express'    => 'Pahala Express (Regular Service)',
            'pahala_ons'    => 'Pahala ONS (Over Night Service)',
            'pahala_sds'    => 'Pahala SDS (Same Day Service)',
            'wahana_normal'    => 'Wahana Normal (Regular Service)',
            'jet_reg'       => 'JET Regular',
            'jet_pri'       => 'JET Priority',
            'jet_crg'       => 'JET Cargo',
            'lion_regpack'  => 'Lion Regular Package',
            'lion_onepack'  => 'Lion One Day Service',
            "rpx_sdp" => "SameDay Package",
            "rpx_mdp" => "MidDay Package",
            "rpx_ndp" => "Next Day Package",
            "rpx_rgp" => "Regular Package",
            "star_reguler" => "Star Reguler",
            "star_express" => "Star Express",
            "star_motor"   => "Star MOTOR",
            "star_motorcc"=> "Star MOTOR 150 - 250 CC",
            'anteraja_reg' => 'AnterAja Reguler',
            'anteraja_sd' => 'AnterAja Same Day',
            'anteraja_nd' => 'AnterAja Next Day',
            'anteraja_nd' => 'AnterAja Next Day',
            'dakota_cargo' => 'Dakota Reguler',
            'ide_std' => 'IDexpress Standard Service',
            'sap_reg' => 'SAP Regular',
            'sap_ods' => 'SAP One Day Service',
            'sap_sds' => 'SAP Same Day Service',
            'sap_cargo' => 'SAP Cargo Darat'
            );
        }

    public function zone() {
        $json = array();

        $this->load->model('localisation/zone');

        $zone_info = $this->model_localisation_zone->getZone($this->request->get['zone_id']);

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

    public function subdistrict() {
        $json = [];

        $this->load->model('extension/hpsb/localisation/subdistrict');

        $subdistrict_info = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrict($this->request->get['sub_district_id']);

        if ($subdistrict_info) {
            $json = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrictVillage($subdistrict_info['sub_district_id']);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function village() {
        $json = [];

        $this->load->model('extension/hpsb/localisation/subdistrict');
        
        $village_info = $this->model_extension_hpsb_localisation_subdistrict->getVillage($this->request->get['village_id']);

        if ($village_info) {
            $json = $this->model_extension_hpsb_localisation_subdistrict->getArea($village_info['village_id']);
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

}
