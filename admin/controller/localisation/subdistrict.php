<?php
namespace Opencart\Admin\Controller\Extension\Hpsb\Localisation;
class Subdistrict extends \Opencart\System\Engine\Controller {

    private $error = array();

    public function index(): void {
        $this->load->language('extension/hpsb/localisation/subdistrict');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/subdistrict');

        $this->getList();
    }

    public function add(): void {
        $this->load->language('extension/hpsb/localisation/subdistrict');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/subdistrict');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_subdistrict->addSubdistrict($this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function edit(): void {
        $this->load->language('extension/hpsb/localisation/subdistrict');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/subdistrict');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_subdistrict->editSubdistrict($this->request->get['subdistrict_id'], $this->request->post);

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function delete(): void {
        $this->load->language('extension/hpsb/localisation/subdistrict');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/subdistrict');

        if (isset($this->request->post['selected']) && $this->validateDelete()) {
            foreach ($this->request->post['selected'] as $subdistrict_id) {
                $this->model_extension_hpsb_localisation_subdistrict->deleteSubdistrict($subdistrict_id);
            }

            $this->session->data['success'] = $this->language->get('text_success');

            $url = '';

            if (isset($this->request->get['sort'])) {
                $url .= '&sort=' . $this->request->get['sort'];
            }

            if (isset($this->request->get['order'])) {
                $url .= '&order=' . $this->request->get['order'];
            }

            if (isset($this->request->get['page'])) {
                $url .= '&page=' . $this->request->get['page'];
            }

            $this->response->redirect($this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getList();
    }

    protected function getList(): void {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 's.name';
        }

        if (isset($this->request->get['order'])) {
            $order = $this->request->get['order'];
        } else {
            $order = 'ASC';
        }

        if (isset($this->request->get['page'])) {
            $page = $this->request->get['page'];
        } else {
            $page = 1;
        }
        if (isset($this->request->get['filter_name'])) {
            $filter_name = $this->request->get['filter_name'];
        } else {
            $filter_name = "";
        }

        if (isset($this->request->get['filter_city'])) {
            $filter_city = $this->request->get['filter_city'];
        } else {
            $filter_city = "";
        }
        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }
        if (isset($this->request->get['filter_name'])) {
            $url .= '&filter_name=' . $this->request->get['filter_name'];
        }

        if (isset($this->request->get['filter_city'])) {
            $url .= '&filter_city=' . $this->request->get['filter_city'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        $data['add'] = $this->url->link('extension/hpsb/localisation/subdistrict.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        $data['delete'] = $this->url->link('extension/hpsb/localisation/subdistrict.delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

        $data['zones'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'filter_name' => $filter_name,
            'filter_city' => $filter_city,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin'),
        );

        $zone_total = $this->model_extension_hpsb_localisation_subdistrict->getTotalSubdistricts();

        $results = $this->model_extension_hpsb_localisation_subdistrict->getSubdistricts($filter_data);

        foreach ($results as $result) {
            $data['zones'][] = array(
                'sub_district_id' => $result['sub_district_id'],
                'country' => $result['country'],
                'zone' => $result['zone'],
                'name' => $result['name'],
                'edit' => $this->url->link('extension/hpsb/localisation/subdistrict.edit', 'user_token=' . $this->session->data['user_token'] . '&subdistrict_id=' . $result['sub_district_id'] . $url, true),
            );
        }

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];

            unset($this->session->data['success']);
        } else {
            $data['success'] = '';
        }

        if (isset($this->request->post['selected'])) {
            $data['selected'] = (array) $this->request->post['selected'];
        } else {
            $data['selected'] = array();
        }

        $url = '';

        if ($order == 'ASC') {
            $url .= '&order=DESC';
        } else {
            $url .= '&order=ASC';
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['sort_country'] = $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . '&sort=c.name' . $url, true);
        $data['sort_name'] = $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . '&sort=s.name' . $url, true);
        $data['sort_zone'] = $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . '&sort=z.name' . $url, true);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $zone_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($zone_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($zone_total - $this->config->get('config_limit_admin'))) ? $zone_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $zone_total, ceil($zone_total / $this->config->get('config_limit_admin')));

        $data['sort'] = $sort;
        $data['order'] = $order;
         $data['filter_name'] = $filter_name;
        $data['filter_city'] = $filter_city;
         $data['user_token'] = $this->session->data['user_token'];
        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/subdistrict_list', $data));
    }

    protected function getForm(): void {
        $data['text_form'] = !isset($this->request->get['subdistrict_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->error['name'])) {
            $data['error_name'] = $this->error['name'];
        } else {
            $data['error_name'] = '';
        }

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        if (isset($this->request->get['page'])) {
            $url .= '&page=' . $this->request->get['page'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        if (!isset($this->request->get['subdistrict_id'])) {
            $data['action'] = $this->url->link('extension/hpsb/localisation/subdistrict.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        } else {
            $data['action'] = $this->url->link('extension/hpsb/localisation/subdistrict.edit', 'user_token=' . $this->session->data['user_token'] . '&subdistrict_id=' . $this->request->get['subdistrict_id'] . $url, true);
        }

        $data['cancel'] = $this->url->link('extension/hpsb/localisation/subdistrict', 'user_token=' . $this->session->data['user_token'] . $url, true);

        if (isset($this->request->get['subdistrict_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $subdistrict_info = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrict($this->request->get['subdistrict_id']);
        }

        if (isset($this->request->post['status'])) {
            $data['status'] = $this->request->post['status'];
        } elseif (!empty($subdistrict_info)) {
            $data['status'] = $subdistrict_info['status'];
        } else {
            $data['status'] = '1';
        }

        if (isset($this->request->post['name'])) {
            $data['name'] = $this->request->post['name'];
        } elseif (!empty($subdistrict_info)) {
            $data['name'] = $subdistrict_info['name'];
        } else {
            $data['name'] = '';
        }

        if (isset($this->request->post['zone_id'])) {
            $data['zone_id'] = $this->request->post['zone_id'];
        } elseif (!empty($subdistrict_info)) {
            $data['zone_id'] = $subdistrict_info['zone_id'];
        } else {
            $data['zone_id'] = $this->config->get('module_bundle_city_id');
        }

        if (isset($this->request->post['country_id'])) {
            $data['country_id'] = $this->request->post['country_id'];
        } elseif (!empty($subdistrict_info)) {
            $data['country_id'] = $subdistrict_info['country_id'];
        } else {
            $data['country_id'] = $this->config->get('module_bundle_province_id');
        }

        $this->load->model('localisation/country');

        $data['countries'] = $this->model_localisation_country->getCountries();
        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/subdistrict_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'extension/hpsb/localisation/subdistrict')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if ((utf8_strlen($this->request->post['name']) < 1) || (utf8_strlen($this->request->post['name']) > 64)) {
            $this->error['name'] = $this->language->get('error_name');
        }

        return !$this->error;
    }

    protected function validateDelete() {
        if (!$this->user->hasPermission('modify', 'extension/hpsb/localisation/subdistrict')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        $this->load->model('setting/store');
        $this->load->model('customer/customer');
        $this->load->model('localisation/geo_zone');

        foreach ($this->request->post['selected'] as $zone_id) {
            if ($this->config->get('config_zone_id') == $zone_id) {
                $this->error['warning'] = $this->language->get('error_default');
            }

            $store_total = $this->model_setting_store->getTotalStoresByZoneId($zone_id);

            if ($store_total) {
                $this->error['warning'] = sprintf($this->language->get('error_store'), $store_total);
            }

            $address_total = $this->model_customer_customer->getTotalAddressesByZoneId($zone_id);

            if ($address_total) {
                $this->error['warning'] = sprintf($this->language->get('error_address'), $address_total);
            }

            $zone_to_geo_zone_total = $this->model_localisation_geo_zone->getTotalZoneToGeoZoneByZoneId($zone_id);

            if ($zone_to_geo_zone_total) {
                $this->error['warning'] = sprintf($this->language->get('error_zone_to_geo_zone'), $zone_to_geo_zone_total);
            }
        }

        return !$this->error;
    }

    public function autocomplete() {
        $json = array();

        if (isset($this->request->get['filter_name'])) {
            $city_id = isset($this->request->get['city_id']) ? $this->request->get['city_id'] : 0;
            $filter_data = array(
                "filter_name" => $this->request->get['filter_name'],
                "filter_city_id" => $city_id,
                'start'            => 0,
                'limit'            => 5
            );

            $this->load->model('extension/hpsb/localisation/subdistrict');
            $results = $this->model_extension_hpsb_localisation_subdistrict->getSubdistricts($filter_data);

            foreach ($results as $result) {
                $json[] = array(
                    'sub_district_id' => $result['sub_district_id'],
                    'name' => $result['name'],
                );
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function autocompleteCity() {
        $json = array();

        if (isset($this->request->get['filter_name'])) {
            $filter_data = array(
                "filter_name" => $this->request->get['filter_name'],
                'start'            => 0,
                'limit'            => 5
            );

            $this->load->model('extension/hpsb/localisation/subdistrict');
            $results = $this->model_extension_hpsb_localisation_subdistrict->getZones($filter_data);

            foreach ($results as $result) {
                $type = ($result['type'] == "Kota") ? "Kota" : "Kab.";
                $json[] = array(
                    'zone_id' => $result['zone_id'],
                    'name' => $result['name'],
                );
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function subdistrict() {
        $json = [];
    
        $this->load->model('extension/hpsb/localisation/subdistrict');
        $subdistrict_info = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrict((int)$this->request->get['subdistrict_id']);
    
        if ($subdistrict_info) {
            $json = $this->model_extension_hpsb_localisation_subdistrict->getSubdistrictVillage((int)$subdistrict_info['sub_district_id']);
        }
    
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function zone() {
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

    public function village() {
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
