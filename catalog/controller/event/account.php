<?php

namespace Opencart\Catalog\Controller\Extension\Hpsb\Event;

class Account extends \Opencart\System\Engine\Controller {

    public function address_get_address(string $route, array &$args, mixed &$output): mixed {

        if(VERSION >= '4.0.2.3'){
            $address_id = $args[1] ?? 0;
        }else{
            $address_id = $args[0] ?? 0;
        }

        $address_query = $this->db->query("SELECT * FROM `" . DB_PREFIX . "address` WHERE `address_id` = '" . (int)$address_id . "'");

        if ($address_query->num_rows) {
        $output['sub_district_id'] = $address_query->row['sub_district_id'];
        $output['village_id'] = $address_query->row['village_id'];
        $output['area_id'] = $address_query->row['area_id'];
        }

        return $output;
    }

    public function address_add_address(string $route, array &$args, mixed &$output): mixed {
        $address_id = $output;
        $data =  $args[1] ?? [];
        if ($address_id) {
            if (isset($data['sub_district_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET sub_district_id = '".(int)$data['sub_district_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['village_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET village_id = '".(int)$data['village_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['area_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET area_id = '".(int)$data['area_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
        }

    }

    public function address_edit_address(string $route, array &$args, mixed &$output): mixed {
        $address_id = $args[0] ?? 0;
        $data =  $args[1] ?? [];
        if ($address_id) {
            if (isset($data['sub_district_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET sub_district_id = '".(int)$data['sub_district_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['village_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET village_id = '".(int)$data['village_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
            if (isset($data['area_id'])) {
            $this->db->query("UPDATE ".DB_PREFIX."address SET area_id = '".(int)$data['area_id']."' WHERE address_id = '".(int)$address_id."' ");
            }
        }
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
