<?php
namespace Opencart\Admin\Controller\Extension\Hpsb\Localisation;
class Village extends \Opencart\System\Engine\Controller {
    private $error = array();

    public function index(): void {
        $this->load->language('extension/hpsb/localisation/village');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/village');

        $this->getList();
    }

    public function add(): void {
        $this->load->language('extension/hpsb/localisation/village');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/village');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_village->addVillage($this->request->post);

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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function edit(): void {
        $this->load->language('extension/hpsb/localisation/village');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/village');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_village->editVillage($this->request->get['village_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function delete(): void {
        $this->load->language('extension/hpsb/localisation/village');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/village');

        if (isset($this->request->post['selected'])) {
            foreach ($this->request->post['selected'] as $village_id) {
                $this->model_extension_hpsb_localisation_village->deleteVillage($village_id);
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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getList();
    }

    protected function getList() : void {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'v.name';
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

        if (isset($this->request->get['filter_subdistrict'])) {
            $filter_subdistrict = $this->request->get['filter_subdistrict'];
        } else {
            $filter_subdistrict = "";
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

        if (isset($this->request->get['filter_subdistrict'])) {
            $url .= '&filter_subdistrict=' . $this->request->get['filter_subdistrict'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        $data['add'] = $this->url->link('extension/hpsb/localisation/village.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        $data['delete'] = $this->url->link('extension/hpsb/localisation/village.delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

        $data['villages'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'filter_name' => $filter_name,
            'filter_subdistrict' => $filter_subdistrict,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin'),
        );

        $village_total = $this->model_extension_hpsb_localisation_village->getVillagesTotal($filter_data);

        $results = $this->model_extension_hpsb_localisation_village->getVillages($filter_data);

        foreach ($results as $result) {
            $data['villages'][] = array(
                'sub_district_id' => $result['sub_district_id'],
                'village_id' => $result['village_id'],
                'subdistrict' => $result['subdistrict'],
                'name' => $result['name'],
                'edit' => $this->url->link('extension/hpsb/localisation/village.edit', 'user_token=' . $this->session->data['user_token'] . '&village_id=' . $result['village_id'] . $url, true),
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

        $data['sort_name'] = $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . '&sort=v.name' . $url, true);
        $data['sort_subdistrict'] = $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . '&sort=s.name' . $url, true);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $village_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($village_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($village_total - $this->config->get('config_limit_admin'))) ? $village_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $village_total, ceil($village_total / $this->config->get('config_limit_admin')));

        $data['sort'] = $sort;
        $data['order'] = $order;
        $data['filter_name'] = $filter_name;
        $data['filter_subdistrict'] = $filter_subdistrict;
        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/village_list', $data));
    }

    protected function getForm(): void {
        $data['text_form'] = !isset($this->request->get['village_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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
            'href' => $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        if (!isset($this->request->get['village_id'])) {
            $data['action'] = $this->url->link('extension/hpsb/localisation/village.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        } else {
            $data['action'] = $this->url->link('extension/hpsb/localisation/village.edit', 'user_token=' . $this->session->data['user_token'] . '&village_id=' . $this->request->get['village_id'] . $url, true);
        }

        $data['cancel'] = $this->url->link('extension/hpsb/localisation/village', 'user_token=' . $this->session->data['user_token'] . $url, true);

        if (isset($this->request->get['village_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $village_info = $this->model_extension_hpsb_localisation_village->getVillage($this->request->get['village_id']);
        }

        if (isset($this->request->post['name'])) {
            $data['name'] = $this->request->post['name'];
        } elseif (!empty($village_info)) {
            $data['name'] = $village_info['name'];
        } else {
            $data['name'] = '';
        }

        if (isset($this->request->post['sub_district_id'])) {
            $data['sub_district_id'] = $this->request->post['sub_district_id'];
        } elseif (!empty($village_info)) {
            $data['sub_district_id'] = $village_info['sub_district_id'];
        } else {
            $data['sub_district_id'] = $this->config->get('module_bundle_sub_district_id');
        }

        if (isset($this->request->post['zone_id'])) {
            $data['zone_id'] = $this->request->post['zone_id'];
        } elseif (!empty($village_info)) {
            $data['zone_id'] = $village_info['zone_id'];
        } else {
            $data['zone_id'] = $this->config->get('module_bundle_city_id');
        }

        if (isset($this->request->post['country_id'])) {
            $data['country_id'] = $this->request->post['country_id'];
        } elseif (!empty($village_info)) {
            $data['country_id'] = $village_info['country_id'];
        } else {
            $data['country_id'] = $this->config->get('module_bundle_province_id');
        }

        $this->load->model('localisation/country');

        $data['countries'] = $this->model_localisation_country->getCountries();
        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/village_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'extension/hpsb/localisation/village')) {
            $this->error['warning'] = $this->language->get('error_permission');
        }

        if ((utf8_strlen($this->request->post['name']) < 1) || (utf8_strlen($this->request->post['name']) > 64)) {
            $this->error['name'] = $this->language->get('error_name');
        }

        return !$this->error;
    }

    public function autocomplete() {
        $json = array();

        if (isset($this->request->get['filter_name'])) {
            $filter_data = array(
                "filter_name" => $this->request->get['filter_name']
            );

            $this->load->model('extension/hpsb/localisation/village');
            $results = $this->model_extension_hpsb_localisation_village->getVillages($filter_data);

            foreach ($results as $result) {
                $json[] = array(
                    'sub_district_id' => $result['sub_district_id'],
                    'village_id' => $result['village_id'],
                    'subdistrict' => $result['subdistrict'],
                    'name' => $result['name'],
                );
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}
