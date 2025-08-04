<?php
namespace Opencart\Admin\Controller\Extension\Hpsb\Localisation;
class Area extends \Opencart\System\Engine\Controller {
    private $error = array();

    public function index(): void {
        $this->load->language('extension/hpsb/localisation/area');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/area');

        $this->getList();
    }

    public function add(): void {
        $this->load->language('extension/hpsb/localisation/area');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/area');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_area->addArea($this->request->post);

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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function edit(): void {
        $this->load->language('extension/hpsb/localisation/area');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/area');

        if (($this->request->server['REQUEST_METHOD'] == 'POST') && $this->validateForm()) {
            $this->model_extension_hpsb_localisation_area->editArea($this->request->get['area_id'], $this->request->post);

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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getForm();
    }

    public function delete() : void {
        $this->load->language('extension/hpsb/localisation/area');

        $this->document->setTitle($this->language->get('heading_title'));

        $this->load->model('extension/hpsb/localisation/area');

        if (isset($this->request->post['selected'])) {
            foreach ($this->request->post['selected'] as $village_id) {
                $this->model_extension_hpsb_localisation_area->deleteArea($village_id);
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

            $this->response->redirect($this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true));
        }

        $this->getList();
    }

    protected function getList() : void {
        if (isset($this->request->get['sort'])) {
            $sort = $this->request->get['sort'];
        } else {
            $sort = 'a.name';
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

        if (isset($this->request->get['filter_village'])) {
            $filter_village = $this->request->get['filter_village'];
        } else {
            $filter_village = "";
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

        if (isset($this->request->get['filter_village'])) {
            $url .= '&filter_village=' . $this->request->get['filter_village'];
        }

        $data['breadcrumbs'] = array();

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
        );

        $data['breadcrumbs'][] = array(
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        $data['add'] = $this->url->link('extension/hpsb/localisation/area.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        $data['delete'] = $this->url->link('extension/hpsb/localisation/area.delete', 'user_token=' . $this->session->data['user_token'] . $url, true);

        $data['areas'] = array();

        $filter_data = array(
            'sort' => $sort,
            'order' => $order,
            'filter_name' => $filter_name,
            'filter_village' => $filter_village,
            'start' => ($page - 1) * $this->config->get('config_limit_admin'),
            'limit' => $this->config->get('config_limit_admin'),
        );

        $area_total = $this->model_extension_hpsb_localisation_area->getAreasTotal($filter_data);

        $results = $this->model_extension_hpsb_localisation_area->getAreas($filter_data);

        foreach ($results as $result) {
            $data['areas'][] = array(
                'area_id' => $result['area_id'],
                'village_id' => $result['village_id'],
                'village' => $result['village'],
                'name' => $result['name'],
                'edit' => $this->url->link('extension/hpsb/localisation/area.edit', 'user_token=' . $this->session->data['user_token'] . '&area_id=' . $result['area_id'] . $url, true),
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

        $data['sort_name'] = $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . '&sort=a.name' . $url, true);
        $data['sort_village'] = $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . '&sort=v.name' . $url, true);

        $url = '';

        if (isset($this->request->get['sort'])) {
            $url .= '&sort=' . $this->request->get['sort'];
        }

        if (isset($this->request->get['order'])) {
            $url .= '&order=' . $this->request->get['order'];
        }

        $pagination = new Pagination();
        $pagination->total = $area_total;
        $pagination->page = $page;
        $pagination->limit = $this->config->get('config_limit_admin');
        $pagination->url = $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url . '&page={page}', true);

        $data['pagination'] = $pagination->render();

        $data['results'] = sprintf($this->language->get('text_pagination'), ($area_total) ? (($page - 1) * $this->config->get('config_limit_admin')) + 1 : 0, ((($page - 1) * $this->config->get('config_limit_admin')) > ($area_total - $this->config->get('config_limit_admin'))) ? $area_total : ((($page - 1) * $this->config->get('config_limit_admin')) + $this->config->get('config_limit_admin')), $area_total, ceil($area_total / $this->config->get('config_limit_admin')));

        $data['sort'] = $sort;
        $data['order'] = $order;
        $data['filter_name'] = $filter_name;
        $data['filter_village'] = $filter_village;
        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/area_list', $data));
    }

    protected function getForm(): void {
        $data['text_form'] = !isset($this->request->get['area_id']) ? $this->language->get('text_add') : $this->language->get('text_edit');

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
            'href' => $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true),
        );

        if (!isset($this->request->get['area_id'])) {
            $data['action'] = $this->url->link('extension/hpsb/localisation/area.add', 'user_token=' . $this->session->data['user_token'] . $url, true);
        } else {
            $data['action'] = $this->url->link('extension/hpsb/localisation/area.edit', 'user_token=' . $this->session->data['user_token'] . '&area_id=' . $this->request->get['area_id'] . $url, true);
        }

        $data['cancel'] = $this->url->link('extension/hpsb/localisation/area', 'user_token=' . $this->session->data['user_token'] . $url, true);

        if (isset($this->request->get['area_id']) && ($this->request->server['REQUEST_METHOD'] != 'POST')) {
            $area_info = $this->model_extension_hpsb_localisation_area->getArea($this->request->get['area_id']);
        }

        if (isset($this->request->post['name'])) {
            $data['name'] = $this->request->post['name'];
        } elseif (!empty($area_info)) {
            $data['name'] = $area_info['name'];
        } else {
            $data['name'] = '';
        }

        if (isset($this->request->post['village_id'])) {
            $data['village_id'] = $this->request->post['village_id'];
        } elseif (!empty($area_info)) {
            $data['village_id'] = $area_info['village_id'];
        } else {
            $data['village_id'] = '';
        }

        if (isset($this->request->post['sub_district_id'])) {
            $data['sub_district_id'] = $this->request->post['sub_district_id'];
        } elseif (!empty($area_info)) {
            $data['sub_district_id'] = $area_info['sub_district_id'];
        } else {
            $data['sub_district_id'] = $this->config->get('module_bundle_sub_district_id');
        }

        if (isset($this->request->post['zone_id'])) {
            $data['zone_id'] = $this->request->post['zone_id'];
        } elseif (!empty($area_info)) {
            $data['zone_id'] = $area_info['zone_id'];
        } else {
            $data['zone_id'] = $this->config->get('module_bundle_city_id');
        }

        if (isset($this->request->post['country_id'])) {
            $data['country_id'] = $this->request->post['country_id'];
        } elseif (!empty($area_info)) {
            $data['country_id'] = $area_info['country_id'];
        } else {
            $data['country_id'] = $this->config->get('module_bundle_province_id');
        }

        $this->load->model('localisation/country');

        $data['countries'] = $this->model_localisation_country->getCountries();
        $data['user_token'] = $this->session->data['user_token'];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/localisation/area_form', $data));
    }

    protected function validateForm() {
        if (!$this->user->hasPermission('modify', 'extension/hpsb/localisation/area')) {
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
                "filter_name" => $this->request->get['filter_name'],
            );

            $this->load->model('extension/hpsb/localisation/area');
            $results = $this->model_extension_hpsb_localisation_area->getAreas($filter_data);

            foreach ($results as $result) {
                $json[] = array(
                    'area_id' => $result['area_id'],
                    'name' => $result['name'],
                );
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }
}
