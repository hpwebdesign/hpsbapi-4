<?php

namespace Opencart\System\Library\Hpsb\System\Library;

class Shipping
{ 
	private object $config;
	private object $customer;
	private object $session;
	private object $db;
	private object $tax;
	private object $weight;
	private object $cart;
   public function __construct(\Opencart\System\Engine\Registry $registry) {
 
        $this->config = $registry->get('config');
        $this->customer = $registry->get('customer');
        $this->session = $registry->get('session');
        $this->db = $registry->get('db');
        $this->tax = $registry->get('tax');
        $this->weight = $registry->get('weight');
        $this->cart = $registry->get('cart');
    }

    protected function translateServiceName($courierName,$serviceName,$is_ctc = null) {
        $courierName = strtolower($courierName);
        $serviceName = $serviceName;

        // solve CTC and CTCYES for JNE REG and JNE YES as well as REG and YES JNE service
        if($is_ctc) {
            $jne_service =  array(
                "REG" => "CTC",
                "YES" => "CTCYES"
            );
        } else {
            $jne_service =  array(
                "REG" => "REG",
                "YES" => "YES"
            );
        }

        $jne_service = array_merge($jne_service, ["JTRLT130", "JTRGT130", "JTRGT200"]);

        $data = array(
            "jne" => $jne_service,
            "pos" => array(
                "BIASA" => "Pos Reguler",
                "VALUEABLE"  => "PAKETPOS VALUABLE GOODS",
                "DANGEROUS"  => "PAKETPOS DANGEROUS GOODS",
                "NEXTDAY"    => "Pos Nextday",
                "SAMEDAY"    => "Pos Sameday",
                "CARGO"      => "Pos KARGO",
            ),
            "idl" => array(
                "IREG" => 'iREG'
            )
        );

        if (isset($data[$courierName][$serviceName])) {
            return $data[$courierName][$serviceName];
        }else{
            return $serviceName;
        }
    }

    protected function getCache($key)
    {
        $cache = new \Opencart\System\Library\Cache('file');
        return $cache->get($key);
    }

    protected function setCache($key, $value)
    {
        $cache = new \Opencart\System\Library\Cache('file');
        return $cache->set($key, $value);
    }

    protected function getActiveCouriers() {
        $activeCourriers = $this->config->get('module_bundle_preferred_shipping');

        $courriers = [];

        if($activeCourriers) {
            foreach ($activeCourriers as $courier) {
                $courierPart = explode("_",$courier);
                $courriers[] = array(
                    "name" => strtolower($courierPart[0]),
                    "service" => strtoupper($courierPart[1])
                );
            }

            return $courriers;
        }  else {
            return array();
        }
    }

    protected function isCached($courrier,$origin_id,$dest_id,$weight)
    {
        $cacheKey = 'hpwd.' . $courrier . '.'. $origin_id . '.' . $dest_id . '.' . $weight;

        $cache = $this->getCache($cacheKey);

        return ($cache) ? true : false;
    }

    protected function cacheCourriers($courriers,$origin_id,$dest_id,$weight) {
        $weight = $weight >= 1000 ? $weight : 1000;
        $key = ($this->config->get('module_bundle_apitype') == 'ownapi') ? $this->config->get('module_bundle_rajaongkirapi') : $this->config->get('hpwd_theq');
        $curl = curl_init();

        $requestBody = http_build_query([
            "origin" => $origin_id,
            "destination" => $dest_id,
            "weight" => $weight,
            "courier" => strtolower(implode(":", $courriers)),
            'price' => 'lowest'
        ]);

        $url = "https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost";

        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => $requestBody,
            CURLOPT_HTTPHEADER => array(
                "content-type: application/x-www-form-urlencoded",
                "key: " . $key . "",
            ),
        ));

        $res = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return;
        } else {
            $response = json_decode($res, true);
       // print_r( $response);
            $results = [];

            if ($response['meta']['code'] == 200) {
                $results = $response['data'];
            }
            $grouped = [];

            foreach ($results as $result) {

                $code = $result['code'];

                    if (!isset($grouped[$code])) {
                        $grouped[$code] = [];
                    }
                    $grouped[$code][] = $result;
            }
            foreach ($grouped as $code => $items) {
                if ($code == 'J&T'){
                    $courrierName = 'jnt';
                } else {
                    $courrierName = $code;
                }

                $this->setCache('hpwd.' . strtolower($courrierName) . '.' . $origin_id . '.' . $dest_id . '.' . $weight, json_encode($items));
            }
        }
    }

    public function getAllCourriersCheckCost($origin_id, $dest_id, $weight) {

        // status
        if ($this->config->get('module_bundle_status')) {
            $activeCouriers = $this->getActiveCouriers();
        } else {
            $activeCouriers = array();
        }

        $courriers = [];

        foreach ($activeCouriers as $courrier) {
            $isCached = $this->isCached($courrier['name'],$origin_id,$dest_id,$weight);
            if (!$isCached && !in_array($courrier['name'],$courriers)) {
                if ($courrier['name'] == "dakota") {
                    continue;
                }
                $courriers[] = $courrier['name'];
            }
        }

        if (!empty($courriers)) {
            $this->cacheCourriers($courriers,$origin_id,$dest_id,$weight);
        }

    }

    public function getAllCourriersCost($origin_id, $dest_id) {
        $weight  = $this->cart->getWeight();

        // weight correction
        $weight = $weight < 1 ? 1 : $weight;
        $unit    = $this->weight->getUnit($this->config->get('config_weight_class_id'));
        if ($unit == 'g') {
            $weight = $weight;
        } else if ($unit == 'kg') {
            $weight = $weight * 1000;
        }
        if ($weight == 0) {
            $weight = 1;
        }

        // status
        if ($this->config->get('module_bundle_status')) {
            $activeCouriers = $this->getActiveCouriers();
        } else {
            $activeCouriers = array();
        }

        $courriers = [];

        foreach ($activeCouriers as $courrier) {
            $isCached = $this->isCached($courrier['name'],$origin_id,$dest_id,$weight);
            if (!$isCached && !in_array($courrier['name'],$courriers)) {
                if ($courrier['name'] == "dakota") {
                    continue;
                }
                $courriers[] = $courrier['name'];
            }
        }

        if (!empty($courriers)) {
            $this->cacheCourriers($courriers,$origin_id,$dest_id,$weight);
        }

    }

    public function getCostsCheckShipping($origin_id, $dest_id, $weight, $courrier) {
            $data = [];
        if ($this->config->get('module_bundle_status')) {
            // weight correction
            $weight = $weight < 1000 ? 1000 : $weight;

            if ($this->isCached(strtolower($courrier),$origin_id,$dest_id,$weight)) {

                $cacheKey = 'hpwd.' . strtolower($courrier) . '.' . $origin_id . '.' . $dest_id . '.' . $weight;

                $cache = $this->getCache($cacheKey);

                $costs_data = json_decode($cache, true);
                
                foreach ($costs_data as $cost_data) {    
                   $data[] = $cost_data;
                }
            }
        }

        return $data;
    }

    public function getCosts($origin_id, $dest_id, $weight, $type, $courrier) {

        if ($this->config->get('module_bundle_setting_status')) {
            // weight correction
            $weight = $weight < 1000 ? 1000 : $weight;

            if ($this->isCached(strtolower($courrier),$origin_id,$dest_id,$weight)) {

                $cacheKey = 'hpwd.' . strtolower($courrier) . '.' . $origin_id . '.' . $dest_id . '.' . $weight;

                $cache = $this->getCache($cacheKey);

                $costs_data = json_decode($cache, true);

                $is_ctc = $courrier == "JNE" ? strpos(json_encode($costs_data),"CTC") : 0;

                $service = $this->translateServiceName($courrier,$type,$is_ctc);

                foreach ($costs_data as $cost_data) {
                    if ($cost_data['service'] == $service) {
                        $cost = $cost_data;
                        return array(
                            "cost" => $cost['cost'],
                            "etd" => $cost['etd'],
                        );
                    }
                }
            }
        }

        return false;
    }

    public function getIC($origin_id, $dest_id, $weight, $type, $courrier) {
        $weight = $weight < 1000 ? 1000 : $weight;

        $key = ($this->config->get('module_bundle_apitype') == 'ownapi') ? $this->config->get('module_bundle_rajaongkirapi') : $this->config->get('hpwd_theq');

        $costs_data = array();
        if ($origin_id && $dest_id && $weight && $type && $courrier) {
            $costs_data = $this->getCache('hpwd.ISC.' . $courrier . '.' . $origin_id . '.' . $dest_id . '.' . $weight);
        }
        if (!$costs_data) {
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/calculate/international-cost",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => "origin=" . $origin_id . "&destination=" . $dest_id . "&weight=" . $weight . "&courier=" . strtolower($courrier) . "&price=lowest",
                CURLOPT_HTTPHEADER => array(
                    "content-type: application/x-www-form-urlencoded",
                    "key: " . $key . "",
                ),
            ));

            $costs_data = curl_exec($curl);
            $err = curl_error($curl);

            curl_close($curl);

            if ($err) {
                return false;
            }
        }

        $costs = array();
        $response = json_decode($costs_data, true);
        $results = $response['data'];
        // $currency = $response['rajaongkir']['currency']['value'];

        if ($response['meta']['code'] == 200) {
            $this->setCache('hpwd.ISC.' . $courrier . '.' . $origin_id . '.' . $dest_id . '.' . $weight, $costs_data);

            $ar_type = array();

            if ($courrier == "JNE") {
                $ar_type[] = "INTL Service";
            } else if ($courrier == "POS") {
                if ($type == "PCL") {
                    $ar_type[] = "PAKETPOS CEPAT LN";
                } else if ($type == "PBL") {
                    $ar_type[] = "PAKETPOS BIASA LN";
                } else if ($type == "EMS") {
                    $ar_type[] = "EMS BARANG";
                } else if ($type == "RLN") {
                    $ar_type[] = "R LN";
                }
            } else if ($courrier == "TIKI") {
                $ar_type[] = "Paket";
            }

            foreach ($results as $arr => $val) {
                if (in_array($val['service'], $ar_type)) {
                    $costs = array(
                        'cost' => $val['cost'],
                        'etd' => $val['etd'],
                        'currency' => $val['currency'],
                        'currency_value' => 1,
                    );
                }
            }

            return $costs;

        } else {
            return array();
        }
    }

    public function getDakotaCost($origin_id, $subdistrict_id, $weight) {
        $weight = $weight / 1000;

        // Origin
        $sql_origin = "SELECT name FROM `" . DB_PREFIX . "zone` WHERE zone_id = " . (int)$origin_id; // Bantul
        $origin = $this->db->query($sql_origin)->row;

        // Destination
        $sql_destination = "SELECT c.name as 'provinsi', z.name as 'kota', s.name as kecamatan FROM `hp_subdistrict` s INNER JOIN `" . DB_PREFIX . "zone` z ON s.city_id = z.zone_id INNER JOIN `" . DB_PREFIX . "country` c ON z.country_id = c.country_id where sub_district_id = " . (int)$subdistrict_id;
        $destination = $this->db->query($sql_destination)->row;

        $ak     = urlencode($origin['name']);
        $tpr    = urlencode($destination['provinsi']);
        $tko    = urlencode($destination['kota']);
        $tkec   = urlencode($destination['kecamatan']);

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.dakotacargo.co.id/api/dbs/price/?ak=$ak&tpr=$tpr&tko=$tko&tke=$tkec",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET"
        ]);

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            return false;
        } else {
            $result = json_decode($response, true);
            if (is_array($result)) {
                $cost = (int)$result['price'][0]['pokok'];
                $min = $result['price'][0]['minkg'];
                $kgnext = (int)$result['price'][0]['kgnext'];
                $etd = $result['price'][0]['estHari'];

                $data = [];

                if ($weight <= $min) {
                    $data['cost'] = $cost;
                } else {
                    $weight -= $min;
                    $cost += $weight * $kgnext;
                    $data['cost'] = $cost;
                }
                $data['etd'] = $etd;
            } else {
                return [];
            }
            return $data;
        }
    }
}
