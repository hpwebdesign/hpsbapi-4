<?php
namespace Opencart\Admin\Model\Extension\Hpsb\Module;
class BundleSetting extends \Opencart\System\Engine\Model {
    public function ifInstalled($type, $code)
    {
        $extension_data = [];

        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "extension WHERE `type` = '" . $this->db->escape($type) . "' AND `code` = '" . $this->db->escape($code) . "' ");

        return (int)$query->row['total'];
    }

    public function editSetting($data, $store_id = 0)
    {
        foreach (json_decode($this->config->get('hpsb_supported_shipping')) as $shipping => $name) {

            $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type` = 'shipping' AND `code` = '" . $this->db->escape($shipping) . "'");

            $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '" . (int)$store_id . "' AND `code` = 'shipping_" . $this->db->escape($shipping) . "'");

        }

        if (isset($data['module_bundle_preferred_shipping']) && $data['module_bundle_preferred_shipping']) {
            foreach ($data['module_bundle_preferred_shipping'] as $key) {
                $this->db->query("INSERT INTO " . DB_PREFIX . "extension SET `extension` = 'hpsb', `type` = 'shipping', `code` = '" . $this->db->escape($key) . "'");

                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '" . (int)$store_id . "' AND `code` = 'shipping_" . $this->db->escape($key) . "'");

                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET store_id = '" . (int)$store_id . "', `code` = 'shipping_" . $this->db->escape($key) . "', `key` = 'shipping_" . $this->db->escape($key) . "_status', `value` = '1'");
            }
        }

        foreach ($this->request->post as $item => $value) {
            if (substr($item, 0, 8) == 'shipping') {
                $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = '" . $item . "'");

                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code`='" . substr($item, 0, strlen($item) - 11) . "', `key` = '" . $item . "', `value` = '" . $value . "'");
            }
        }

    }

    public function installSupportedShipping()
    {
        // Shippings
        $shippings = [
            // 'first_reg' => 'Regular Service',
            // 'first_ons' => 'ONS Service',
            // 'first_sds' => 'SDS Service',
            // 'idl_icon' => 'IDL Ekonomis (iCON)',
            // 'idl_ireg' => 'IDL Regular (iREG)',
            // 'idl_isds' => 'IDL Same Day Service (iSDS)',
            // 'idl_ions' => 'IDL Overnight Service (iONS)',
            // 'idl_iscf' => 'IDL Special Fleet (iSCF)',
            'jne_oke' => 'JNE OKE',
            'jne_reg' => 'JNE Regular',
            'jne_yes' => 'JNE YES',
            'jne_ctcsps' => 'JNE City Courier',
            'jne_jtr' => 'JNE Trucking',
            'jne_jtr_lt130' => 'JNE Trucking < 130Kg',
            'jne_jtr_gt130' => 'JNE Trucking > 130Kg',
            'jne_jtr_gt200' => 'JNE Trucking > 200Kg',
            'jnt_ez' => 'J&T EZ (Regular Service)',
            'ncs_nrs' => 'NRS Reguler Service',
            'ncs_ons' => 'ONS Overnight Service',
            'ncs_sds' => 'SDS Same Day Service',
            'ninja_standard' => 'Ninja Standard',
            'ninja_nextday' => 'Ninja Next Day',
            'sicepat_reg' => 'Sicepat Reguler',
            'sicepat_best' => 'Sicepat Best',
            'sicepat_siunt' => 'Sicepat SiUntung',
            'sicepat_gokil' => 'Sicepat Gokil',
            'pos_biasa' => 'POS Biasa',
            'pos_nextday' => 'POS Next Day',
            'pos_sameday' => 'POS Same Day',
            'pos_cargo' => 'POS Cargo',
            'pos_valueable' => 'POS Valuable Goods',
            'pos_dangerous' => 'POS Dangerous Goods',
            'tiki_eco' => 'TIKI Economy',
            'tiki_reg' => 'TIKI Regular',
            'tiki_sds' => 'TIKI Same Day Service',
            'tiki_hds' => 'TIKI Holiday Delivery Service',
            'tiki_ons' => 'TIKI One Night Service',
            // 'pahala_express' => 'Pahala Express (Regular Service)',
            // 'pahala_ons' => 'Pahala ONS (Over Night Service)',
            // 'pahala_sds' => 'Pahala SDS (Same Day Service)',
            'wahana_normal' => 'Wahana DES (Regular Service)',
            // 'jet_reg' => 'JET Regular',
            // 'jet_pri' => 'JET Priority',
            // 'jet_crg' => 'JET Cargo',
            // 'jet_fx' => 'JET Fashion Expres',
            // 'jet_xps' => 'JET Express',
            'lion_regpack' => 'Lion Regular Package',
            'lion_onepack' => 'Lion One Day Service',
            "rpx_sdp" => "SameDay Package",
            "rpx_mdp" => "MidDay Package",
            "rpx_ndp" => "Next Day Package",
            "rpx_rgp" => "Regular Package",
            "star_reguler" => "Star Reguler",
            "star_express" => "Star Express",
            "star_motor" => "Star MOTOR",
            "star_motorcc" => "Star MOTOR 150 - 250 CC",
            'dakota_cargo' => 'Dakota Reguler',
            'anteraja_reg' => 'AnterAja Reguler',
            'anteraja_sd' => 'AnterAja Same Day',
            'anteraja_nd' => 'AnterAja Next Day',
            'ide_std' => 'IDexpress Standard Service',
            'sap_reg' => 'SAP Regular',
            'sap_ods' => 'SAP One Day Service',
            'sap_sds' => 'SAP Same Day Service',
            'sap_cargo' => 'SAP Cargo Darat',
            // 'jtl_ext' => 'JTL Extra',
            // 'jtl_std' => 'JTL Express Standart',
            // 'jtl_eco' => 'JTL Express Economy',
            // 'jtl_non_ext' => 'JTL Non Express (Minimal 5 kg)',
            // 'jtl_og' => 'JTLog (Minimal 10 kg)',
            // 'jtl_happy' => 'JTL Happy (Minimal 100 kg)',
        ];

        $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key`='hpsb_supported_shipping'");
        $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code`='hpwd', `key`='hpsb_supported_shipping',  `value`='" . $this->db->escape(json_encode($shippings, true)) . "'");

        return $this->db->getLastId();
    }

    public function uninstallTable()
    {

        $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key`='hpsb_supported_shipping'");

        $this->cache->delete('country.admin');
        $this->cache->delete('country.catalog');
        $this->cache->delete('country');

        $sqls[] = " DROP table IF EXISTS `" . DB_PREFIX . "zone`";
        $sqls[] = " DROP table IF EXISTS `" . DB_PREFIX . "country`";
        $sqls[] = " DROP table IF EXISTS `hp_subdistrict`";
        $sqls[] = " DROP table IF EXISTS `hp_village`";
        $sqls[] = " DROP table IF EXISTS `hp_area`";

        $sqls[] = " RENAME TABLE `" . DB_PREFIX . "country_hpwd` TO " . DB_PREFIX . "country";
        $sqls[] = " RENAME TABLE `" . DB_PREFIX . "zone_hpwd` TO " . DB_PREFIX . "zone";

        $sqls[] = " DELETE FROM `" . DB_PREFIX . "setting` where " . DB_PREFIX . "setting.code like '%bundle%'";


        $table_column['address'] = ["sub_district_id", "city_id", "village_id", "area_id"];
        $table_column['order'] = [
            "payment_sub_district_id",
            "shipping_sub_district_id",
            "payment_village_id",
            "shipping_village_id",
            "payment_area_id",
            "shipping_area_id"];

        foreach ($table_column as $table => $columns) {
            foreach ($columns as $column) {
                $query = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . $table . "` LIKE '%" . $column . "%';");
                if ($query->num_rows) {
                    $sqls[] = " ALTER TABLE `" . DB_PREFIX . $table . "` DROP " . $column . "";
                }
            }
        }

        $error = 0;

        foreach ($sqls as $sql) {

            if (!$this->db->query($sql)) {
                $error++;
            }
            sleep(0.2);
        }

        return $error ? false : true;
    }

    public function countRows($table)
    {
        $query = $this->db->query("SELECT COUNT(*) AS total FROM " . DB_PREFIX . "" . $table . "");
        return $query->row['total'];
    }

    public function tableExist($table)
    {
        $query = $this->db->query("SHOW TABLES LIKE '%" . $table . "%'");
        return $query->num_rows;
    }

    public function installTable() {
        $this->installSupportedShipping();

        $this->cache->delete('country.admin');
        $this->cache->delete('country.catalog');
        $this->cache->delete('country');

        $sqls = [];


        if ($this->tableExist('country_hpwd') < 1) {
            $sqls[] = "  RENAME TABLE " . DB_PREFIX . "country TO " . DB_PREFIX . "country_hpwd ; ";
            $sqls[] = "  RENAME TABLE " . DB_PREFIX . "zone TO " . DB_PREFIX . "zone_hpwd ; ";
        }


        $table_column['address'] = ["sub_district_id", "city_id", "village_id", "area_id"];

        $table_column['order'] = [
            "payment_sub_district_id",
            "shipping_sub_district_id",
            "payment_village_id",
            "shipping_village_id",
            "payment_area_id",
            "shipping_area_id"];

        foreach ($table_column as $table => $columns) {

            foreach ($columns as $column) {
                $query = $this->db->query("SHOW COLUMNS FROM `" . DB_PREFIX . $table . "` LIKE '%" . $column . "%';");
                if (!$query->num_rows) {
                    $sqls[] = "ALTER TABLE `" . DB_PREFIX . $table . "` ADD " . $column . " INT(11) NOT NULL AFTER " . $table . "_id";
                }
            }
        }

    $sqls[] = " CREATE TABLE IF NOT EXISTS `oc_country` (
          `country_id` int(5) NOT NULL AUTO_INCREMENT,
          `name` varchar(30) NOT NULL,
          `code` varchar(10) NOT NULL,
          `status` enum('1','0') NOT NULL DEFAULT '1',
          `address_format_id` int(11) NOT NULL,
          `iso_code_2` varchar(5) NOT NULL,
          `iso_code_3` varchar(5) NOT NULL,
          `postcode_required` enum('1','0') NOT NULL DEFAULT '1',
          PRIMARY KEY (`country_id`)
        ) ENGINE=MyISAM  DEFAULT CHARSET=utf8 ; ";

        $sqls[] = " CREATE TABLE IF NOT EXISTS `oc_zone` (
          `zone_id` int(11) NOT NULL AUTO_INCREMENT,
          `country_id` int(11) NOT NULL,
          `type` varchar(10) NOT NULL,
          `name` varchar(128) NOT NULL,
          `postal_code` int(11) NOT NULL,
          `code` varchar(5) NOT NULL DEFAULT '',
          `status` enum('1','0') NOT NULL DEFAULT '1',
          PRIMARY KEY (`zone_id`),
          KEY `country_id` (`country_id`)
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8";

        $sqls[] = " CREATE TABLE IF NOT EXISTS `hp_subdistrict` (
          `sub_district_id` int(11) NOT NULL AUTO_INCREMENT,
          `city_id` int(11) NOT NULL,
          `name` varchar(128) NOT NULL,
          `status` enum('1','0') NOT NULL DEFAULT '1',
          PRIMARY KEY (`sub_district_id`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 ; ";

        $sqls[] = "CREATE TABLE IF NOT EXISTS `hp_village` (
            `village_id` INT(11) NOT NULL AUTO_INCREMENT ,
            `sub_district_id` INT(11) NOT NULL ,
            `name` VARCHAR(255) NOT NULL ,
             PRIMARY KEY  (`village_id`)) ENGINE = MyISAM;";

        $sqls[] = "CREATE TABLE IF NOT EXISTS `hp_area` (
            `area_id` INT(11) NOT NULL AUTO_INCREMENT ,
            `village_id` INT(11) NOT NULL ,
            `name` VARCHAR(255) NOT NULL ,
            PRIMARY KEY  (`area_id`)) ENGINE = MyISAM;";
        $sqls[] = " CREATE TABLE IF NOT EXISTS `oc_country_normalisation` (
          `country_normalisation_id` int(11) NOT NULL AUTO_INCREMENT,
          `country_id_old` int(11) NOT NULL,
          `country_id_new` int(11) NOT NULL,
          PRIMARY KEY (`country_normalisation_id`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 ; ";

        $sqls[] = " CREATE TABLE IF NOT EXISTS `oc_zone_normalisation` (
          `zone_normalisation_id` int(11) NOT NULL AUTO_INCREMENT,
          `zone_id_old` int(11) NOT NULL,
          `zone_id_new` int(11) NOT NULL,
          PRIMARY KEY (`zone_normalisation_id`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 ; ";

        $sqls[] = " CREATE TABLE IF NOT EXISTS `oc_subdistrict_normalisation` (
          `subdistrict_normalisation_id` int(11) NOT NULL AUTO_INCREMENT,
          `subdistrict_id_old` int(11) NOT NULL,
          `subdistrict_id_new` int(11) NOT NULL,
          PRIMARY KEY (`subdistrict_normalisation_id`)
        ) ENGINE=MyISAM DEFAULT CHARSET=latin1 ; ";

        $error = 0;

        foreach ($sqls as $sql) {

            if (!$this->db->query($sql)) {
                $error++;
            }
            sleep(1);
        }

        if ($this->insertBasicRows()) {
            $error++;
        }
        if ($this->insertNormalisation()) {
            $error++;
        }
        return ($error < 1) ? true : false;
    }

    public function insertBasicRows() {

        $sqls[] = " TRUNCATE " . DB_PREFIX . "geo_zone";
        $sqls[] = " TRUNCATE " . DB_PREFIX . "zone_to_geo_zone";

        // define correct separator
        $sep = (DIRECTORY_SEPARATOR == "/") ? "/" : "\\";

        $error = 0;

        $this->ImportSQL(file_get_contents(DIR_EXTENSION . 'hpsb' . $sep . 'admin' . $sep . 'model' . $sep . 'module' . $sep . 'basic_scheleton_new.sql'));

        // rename table for custom prefix compatibility
        if (DB_PREFIX != 'oc_') {
            $sqls[]="  DROP TABLE " . DB_PREFIX . "country; ";
            $sqls[]="  DROP TABLE " . DB_PREFIX . "zone ; ";
            $sqls[]="  RENAME TABLE `oc_country` TO " . DB_PREFIX . "country ; ";
            $sqls[]="  RENAME TABLE `oc_zone` TO " . DB_PREFIX . "zone ; ";
        }

        foreach ($sqls as $sql) {
            if (!$this->db->query($sql))
                $error++;
        }

        return $error ? false : true;
    }

    public function insertNormalisation() {
        // define correct separator
        $sep = (DIRECTORY_SEPARATOR == "/") ? "/" : "\\";

        $error = 0;

       $this->ImportSQL(file_get_contents(DIR_EXTENSION . 'hpsb' . $sep . 'admin' . $sep . 'model' . $sep . 'module' . $sep . 'normalisation.sql'));

        // rename table for custom prefix compatibility
        if (DB_PREFIX != 'oc_') {
            if ($this->tableExist(DB_PREFIX . 'country_normalisation')) {
                $sqls[]="  DROP TABLE " . DB_PREFIX . "country_normalisation; ";
            }
            if ($this->tableExist(DB_PREFIX . 'zone_normalisation')) {
                $sqls[]="  DROP TABLE " . DB_PREFIX . "zone_normalisation ; ";
            }
            if ($this->tableExist(DB_PREFIX . 'subdistrict_normalisation')) {
                $sqls[]="  DROP TABLE " . DB_PREFIX . "subdistrict_normalisation ; ";
            }
            $sqls[] = "  RENAME TABLE `oc_country_normalisation` TO " . DB_PREFIX . "country_normalisation;";
            $sqls[] = "  RENAME TABLE `oc_zone_normalisation` TO " . DB_PREFIX . "zone_normalisation;";
            $sqls[] = "  RENAME TABLE `oc_subdistrict_normalisation` TO " . DB_PREFIX . "subdistrict_normalisation;";

            foreach ($sqls as $sql) {

            if (!$this->db->query($sql))
                    $error++;
            }
        }



        return $error ? false : true;
    }

    public function apiusage($val) {
        $this->db->query("UPDATE " . DB_PREFIX . "setting SET `value` = '" . $val . "' WHERE `key` = 'module_bundle_api_usage'");

        if ($val) {
            $this->db->query("UPDATE " . DB_PREFIX . "setting SET store_id = '0', `code` = 'hpwd', `value` = SUBSTRING(`value`,1,32) WHERE `key` = 'hpwd_theq'");
        } else {
            $this->db->query("UPDATE " . DB_PREFIX . "setting SET store_id = '0', `code` = 'hpwd', `value` = CONCAT(`value`,'" . mt_rand(2, 999) . "') WHERE `key` = 'hpwd_theq'");
        }
    }

    public function getAddress(int $address_id): array {
        $address_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "address` WHERE `address_id` = '" . (int)$address_id . "'");

        if ($address_query->num_rows) {
            $country_query = $this->db->query("SELECT *, c.name FROM `" . DB_PREFIX . "country` c LEFT JOIN `" . DB_PREFIX . "address_format` af ON (c.`address_format_id` = af.`address_format_id`) WHERE `country_id` = '" . (int)$address_query->row['country_id'] . "'");

            if ($country_query->num_rows) {
                $country = $country_query->row['name'];
                $iso_code_2 = $country_query->row['iso_code_2'];
                $iso_code_3 = $country_query->row['iso_code_3'];
                $address_format = $country_query->row['address_format'];
            } else {
                $country = '';
                $iso_code_2 = '';
                $iso_code_3 = '';
                $address_format = '';
            }

            $zone_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "zone` WHERE `zone_id` = '" . (int)$address_query->row['zone_id'] . "'");

            if ($zone_query->num_rows) {
                $zone = $zone_query->row['name'];
                $zone_code = $zone_query->row['code'];
            } else {
                $zone = '';
                $zone_code = '';
            }

            return [
                'address_id'     => $address_query->row['address_id'],
                'customer_id'    => $address_query->row['customer_id'],
                'firstname'      => $address_query->row['firstname'],
                'lastname'       => $address_query->row['lastname'],
                'company'        => $address_query->row['company'],
                'address_1'      => $address_query->row['address_1'],
                'address_2'      => $address_query->row['address_2'],
                'postcode'       => $address_query->row['postcode'],
                'city'           => $address_query->row['city'],
                'zone_id'        => $address_query->row['zone_id'],
                'zone'           => $zone,
                'zone_code'      => $zone_code,
                'country_id'     => $address_query->row['country_id'],
                'country'        => $country,
                'iso_code_2'     => $iso_code_2,
                'iso_code_3'     => $iso_code_3,
                'address_format' => $address_format,
                'sub_district_id' => $address_query->row['sub_district_id'],
                'village_id' => $address_query->row['village_id'],
                'area_id' => $address_query->row['area_id'],
                'custom_field'   => json_decode($address_query->row['custom_field'], true),
                'default'        => $address_query->row['default']
            ];
        }

        return [];
    }

    /**
     * @param int $customer_id
     *
     * @return array
     */
    public function getAddresses(int $customer_id): array {
        $address_data = [];

        $query = $this->db->query("SELECT `address_id` FROM `" . DB_PREFIX . "address` WHERE `customer_id` = '" . (int)$customer_id . "'");

        foreach ($query->rows as $result) {
            $address_info = $this->getAddress($result['address_id']);

            if ($address_info) {
                $address_data[] = $address_info;
            }
        }

        return $address_data;
    }

    public function ImportSQL($sql) {
        foreach (explode(";", $sql) as $sql) {
            $sql = trim($sql);

            if ($sql) {
                $this->db->query($sql);
            }
        }
    }

    public function getSingleAddress() {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."address WHERE sub_district_id > 0 AND country_id > 0 AND zone_id > 0 ORDER BY address_id DESC");
        return $query->row;
    }

    public function checkCountry() {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."country WHERE country_id = 5 AND name = 'Jawa Barat'");
            if ($query->num_rows) {
                return true;
            }
        return false;
    }

    public function checkZone() {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."zone WHERE zone_id = 1 AND name = 'Mataram'");
            if ($query->num_rows) {
                return true;
            }
        return false;
    }

    public function checkSubdistrict() {
        $query = $this->db->query("SELECT * FROM hp_subdistrict WHERE sub_district_id = 1 AND name = 'Mataram'");
            if ($query->num_rows) {
                return true;
            }
        return false;
    }

    public function checkNewAddress() {
        $address = $this->getSingleAddress();
        if ($address) {
            $query = $this->db->query("SELECT * FROM hp_subdistrict WHERE sub_district_id = '".(int)$address['sub_district_id']."' AND name = '".$this->db->escape($address['city'])."'");
            if ($query->num_rows) {
                return true;
            } 
        } else {
            return true;
        } 
       
        return false;
    }

    public function getAllAddress() {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."address ORDER BY address_id DESC");
        return $query->rows;
    }

    public function getNormalisationCountry($country_id) {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."country_normalisation WHERE country_id_old = '".(int)$country_id."'");
        if ($query->num_rows) {
            return $query->row['country_id_new'];
        }
        return 0;
    }

    public function getNormalisationZone($zone_id) {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."zone_normalisation WHERE zone_id_old = '".(int)$zone_id."'");
        if ($query->num_rows) {
            return $query->row['zone_id_new'];
        }
        return 0;
    }

    public function getNormalisationSubdistrict($subdistrict_id) {
        $query = $this->db->query("SELECT * FROM ".DB_PREFIX."subdistrict_normalisation WHERE subdistrict_id_old = '".(int)$subdistrict_id."'");
        if ($query->num_rows) {
            return $query->row['subdistrict_id_new'];
        }
        return 0;
    }

    public function patchAddress() {
        $addresses = $this->getAllAddress();

        foreach ($addresses as $address) {
            $country_id = $this->getNormalisationCountry($address['country_id']);
            $sub_district_id = $this->getNormalisationSubdistrict($address['sub_district_id']);
            $zone_id = $this->getNormalisationZone($address['zone_id']);
            $this->db->query("UPDATE ".DB_PREFIX."address SET country_id = '".(int)$country_id."',zone_id = '".(int)$zone_id."',sub_district_id = '".(int)$sub_district_id."' WHERE address_id = '".(int)$address['address_id']."' ");
        }

        return true;
    }
}
