<?php

namespace Opencart\Catalog\Model\Extension\Hpsb\Shipping;

use Opencart\System\Library\Hpsb\System\Library\Shipping;

class SicepatSiunt extends \Opencart\System\Engine\Model {

    function getQuote(array $address): array {

        $this->load->language('extension/hpsb/shipping/hp_shipping_bundle');

        if (is_null($this->registry->get('shipping'))) {
            require_once(DIR_OPENCART . 'extension/hpsb/system/library/shipping.php');

            $this->registry->set('shipping', new Shipping($this->registry));
        }



        $berat = $this->cart->getWeight();

        $unit = $this->weight->getUnit($this->config->get('config_weight_class_id'));

        if ($unit == 'g') {
            $berat = $berat;
        } else if ($unit == 'kg') {
            $berat = $berat * 1000;
        }

        // normalization
        if ($berat == 0) {
            $berat = 1;
        }

        $title = "SiCepat SiUntung";

        $costs = array();

        if (!empty($address['sub_district_id'])) {
            $costs = $this->shipping->getCosts($this->config->get('module_bundle_sub_district_id'), $address['sub_district_id'], $berat, "SIUNT", "SICEPAT");

            if ($costs && $costs['cost']) {
                $status = true;

                if ($this->cart->getSubTotal() < $this->config->get('module_bundle_total_shipping_sicepat')) {
                    $status = false;
                }
            } else {
                $status = false;
            }
        } else {
            $status = false;
        }

        if ($status && $this->config->get('module_bundle_geo_zone_id_sicepat')) {
            $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "zone_to_geo_zone WHERE geo_zone_id = '" . (int)$this->config->get('module_bundle_geo_zone_id_sicepat') . "' AND country_id = '" . (int)$address['country_id'] . "' AND (zone_id = '" . (int)$address['zone_id'] . "' OR zone_id = '0')");

            if ($query->num_rows) {
                $status = true;
            } else {
                $status = false;
            }
        }

        $method_data = array();

        if ($status) {
            $cost = $costs['cost'];

            $berat = explode('.', $berat);

            if (empty($berat[1])) {
                $berat[1] = 0;
            }
            /* penentuan harga */

            if ((float) $berat[0] < 1) {
                $berat = $berat[0] . "." . $berat[1];
            } elseif ((float) $berat[1] <= 0.3) {
                $berat = $berat[0];
            } else {
                $berat = $berat[0] . "." . $berat[1];
            }

            /*total shipping*/
            $h_fee = (float) $this->config->get('module_bundle_handling_fee');
            if ($this->config->get('module_bundle_handling_fee_mode') == "perweight") {
                $cost += ($h_fee * (int) $berat);
            } else {
                $cost += $h_fee;
            }

            $quote_data = array();

            $cost = ($this->config->get('config_currency') == 'IDR') ? $cost : $this->currency->convert($cost, 'IDR', 'USD');

            $quote_data['sicepat_siunt'] = array(
                'code' => 'sicepat_siunt.sicepat_siunt',
                'name' => sprintf($this->language->get('text_description'), $title),
                'cost' => $cost,
                'text_kg' => $unit,
                'text_day' => $this->language->get('text_day'),
                'weight' => $unit == 'kg' ? round($berat / 1000, 2) : $berat,
                'image' => HTTP_SERVER . 'extension/hpsb/catalog/view/image/shipping/sicepat.png',
                'etd' => $costs['etd'],
                'tax_class_id' => $this->config->get('module_bundle_tax_class_id_sicepat'),
                'text' => $this->currency->format($this->tax->calculate($cost, $this->config->get('module_bundle_tax_class_id_sicepat'), $this->config->get('config_tax')), $this->session->data['currency']),
            );

            $method_data = array(
                'code' => 'sicepat_siunt.sicepat_siunt',
                'name' => sprintf($this->language->get('text_title'), $title),
                'quote' => $quote_data,
                'sort_order' => $this->config->get('shipping_sicepat_siunt_sort_order'),
                'error' => false,
            );
        }

        return $method_data;
    }
}
