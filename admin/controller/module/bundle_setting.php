<?php
namespace Opencart\Admin\Controller\Extension\Hpsb\Module;
class BundleSetting extends \Opencart\System\Engine\Controller {

    private $error          = [];
    private $v_d            = '';
    protected $events       = [];
    private $version        = '1.0.0.0';
    private $extension_type = 'id';
    private $extension_code = 'hpsbapi';
    private $domain         = '';

    public function __construct($params) {
        parent::__construct($params);
        $this->load->model('setting/event');
        // $this->addStartup();
        $event = $this->model_setting_event->getEventByCode('mail_order_add');

        if ($event) {
            $this->model_setting_event->editStatus($event['event_id'], 0);
        }

        $event = $this->model_setting_event->getEventByCode('mail_order_alert');

        if ($event) {
            $this->model_setting_event->editStatus($event['event_id'], 0);
        }

        $event = $this->model_setting_event->getEventByCode('hpvalidate_dashboard');

        if (empty($event)) {
            $this->model_setting_event->addEvent([
                'code'          => 'hpvalidate_dashboard',
                'trigger'       => 'admin/view/common/dashboard/after',
                'action'        => 'event/hp_validate.dashboard_view',
                'description'   => '',
                'status'        => 1,
                'sort_order'    => 1
            ]);
        } else {
            $this->model_setting_event->editStatus($event['event_id'], 1);
        }

        $event = $this->model_setting_event->getEventByCode('hpvalidate_logout');

        if (empty($event)) {
            $this->model_setting_event->addEvent([
                'code'          => 'hpvalidate_logout',
                'trigger'       => 'admin/controller/common/logout/before',
                'action'        => 'event/hp_validate.logout',
                'description'   => '',
                'status'        => 1,
                'sort_order'    => 1
            ]);
        } else {
            $this->model_setting_event->editStatus($event['event_id'], 1);
        }

        $event = $this->model_setting_event->getEventByCode('hpvalidate_main_menu');

        if (empty($event)) {
            $this->model_setting_event->addEvent([
                'code'          => 'hpvalidate_main_menu',
                'trigger'       => 'admin/controller/common/column_left/after',
                'action'        => 'event/hp_validate.main_menu',
                'description'   => '',
                'status'        => 1,
                'sort_order'    => 1
            ]);
        } else {
            $this->model_setting_event->editStatus($event['event_id'], 1);
        }
        $this->events = [
            [
            'code' => 'hpsb_menu_left',
            'trigger' => 'admin/controller/common/column_left/after',
            'action' => 'extension/hpsb/event/admin.menu_left',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_common_header',
            'trigger' => 'admin/controller/common/header/after',
            'action' => 'extension/hpsb/event/admin.common_header',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_admin_customer_customer',
            'trigger' => 'admin/view/customer/customer_form/before',
            'action' => 'extension/hpsb/event/customer.customer_form',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_admin_customer_customer_save',
            'trigger' => 'admin/controller/customer/customer.save/before',
            'action' => 'extension/hpsb/event/customer.customer_save',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_admin_model_customer_add_customer',
            'trigger' => 'admin/model/customer/customer/addCustomer/after',
            'action' => 'extension/hpsb/event/customer.add_customer',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_admin_model_customer_edit_customer',
            'trigger' => 'admin/model/customer/customer/editCustomer/after',
            'action' => 'extension/hpsb/event/customer.edit_customer',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_admin_model_customer_get_address',
            'trigger' => 'admin/model/customer/customer/getAddress/after',
            'action' => 'extension/hpsb/event/customer.get_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_shipping_address',
            'trigger' => 'catalog/view/checkout/shipping_address/before',
            'action' => 'extension/hpsb/event/checkout.shipping_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_checkout_checkout',
            'trigger' => 'catalog/view/checkout/checkout/before',
            'action' => 'extension/hpsb/event/checkout.checkout_checkout',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_model_account_get_address',
            'trigger' => 'catalog/model/account/address/getAddress/after',
            'action' => 'extension/hpsb/event/account.address_get_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_model_account_add_address',
            'trigger' => 'catalog/model/account/address/addAddress/after',
            'action' => 'extension/hpsb/event/account.address_add_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_model_account_edit_address',
            'trigger' => 'catalog/model/account/address/editAddress/after',
            'action' => 'extension/hpsb/event/account.address_edit_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_account_address_form',
            'trigger' => 'catalog/view/account/address_form/before',
            'action' => 'extension/hpsb/event/account.address_form',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_account_address_list',
            'trigger' => 'catalog/view/account/address/before',
            'action' => 'extension/hpsb/event/account.address_list',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_view_checkout_shipping_address_validate',
            'trigger' => 'catalog/controller/checkout/shipping_address.save/after',
            'action' => 'extension/hpsb/event/checkout.shipping_address_validate',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            [
            'code' => 'hpsb_catalog_view_checkout_payment_address',
            'trigger' => 'catalog/view/checkout/payment_address/before',
            'action' => 'extension/hpsb/event/checkout.payment_address',
            'description' => '',
            'status' => 1,
            'sort_order' => 1
            ],
            // [
            // 'code' => 'hpsb_catalog_view_checkout_payment_address',
            // 'trigger' => 'catalog/controller/checkout/shipping_address.address/before',
            // 'action' => 'extension/hpsb/event/checkout.payment_address',
            // 'description' => '',
            // 'status' => 1,
            // 'sort_order' => 1
            // ],
            [
                'code' => 'hpsb_get_courriers_cost',
                'trigger' => 'catalog/controller/checkout/confirm.confirm/after',
                'action' => 'extension/hpsb/event/checkout.getAllCourriersCost',
                'description' => '',
                'status' => 1,
                'sort_order' => 1
            ],
            [
                'code' => 'hpsb_checkout_page',
                'trigger' => 'catalog/view/checkout/checkout/before',
                'action' => 'extension/hpsb/event/checkout.getAllCourriersCost',
                'description' => '',
                'status' => 1,
                'sort_order' => 1
            ],
            [
                'code' => 'hpsb_total_shipping',
                'trigger' => 'catalog/view/extension/opencart/total/shipping/after',
                'action' => 'extension/hpsb/event/total/shipping',
                'description' => '',
                'status' => 1,
                'sort_order' => 1
            ],
            [
                'code' => 'hpsb_language_total_shipping',
                'trigger' => 'catalog/view/extension/opencart/total/shipping/before',
                'action' => 'extension/hpsb/event/total/shipping.language',
                'description' => '',
                'status' => 1,
                'sort_order' => 1
            ],
            [
                'code' => 'hpsb_catalog_footer',
                'trigger' => 'catalog/controller/common/footer/after',
                'action' => 'extension/hpsb/event/footer.index',
                'description' => '',
                'status' => 1,
                'sort_order' => 1
            ]
        ];
    }

    public function addStartup() {
        $this->load->model('setting/startup');
        $startup = $this->model_setting_startup->getStartup('hpsb');
        if (!$startup) {
            $data = [
                'code' => 'hpsb',
                'action' => 'catalog/extension/hpsb/startup/hp_shipping_bundle',
                'status' => 1,
                'sort_order' => 0
            ];
            $this->model_setting_startup->addStartup($data);
        }
    }
    public function index() {
        $this->domain = str_replace("www.", "", $_SERVER['SERVER_NAME']);
        $this->houseKeeping();
        $this->language->load('extension/hpsb/module/bundle_setting');

        $this->rightman();
        $this->checkLicense();
        if (!$this->validateTable()) {
            if ($this->domain != $this->v_d) {
                $this->storeAuth();
            } else {

                $this->document->setTitle($this->language->get('error_database'));

                $data['install_database'] = $this->url->link('extension/hpsb/module/bundle_setting.installDatabase', 'user_token=' . $this->session->data['user_token'], true);

                $data['text_install_message'] = $this->language->get('text_install_message');

                $data['text_upgrade'] = $this->language->get('text_upgrade');

                $data['error_database'] = $this->language->get('error_database');

                $data['breadcrumbs'] = [];

                $data['breadcrumbs'][] = [
                    'text' => $this->language->get('text_home'),
                    'href' => $this->url->link('common/home', 'user_token=' . $this->session->data['user_token'], true),
                    'separator' => false,
                ];

                $data['header'] = $this->load->controller('common/header');
                $data['column_left'] = $this->load->controller('common/column_left');
                $data['footer'] = $this->load->controller('common/footer');

                $this->response->setOutput($this->load->view('extension/hpsb/module/hpwd_notification', $data));
            }
        } else {
            if ($this->domain != $this->v_d) {
                $this->storeAuth();
            } else {
                $this->getData();
            }
        }
    }

    private function shippingservice() {
        // Shippings
        return [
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
            // 'jne_jtr_lt130' => 'JNE Trucking < 130Kg',
            // 'jne_jtr_gt130' => 'JNE Trucking > 130Kg',
            // 'jne_jtr_gt200' => 'JNE Trucking > 200Kg',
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
            // 'pos_nextday' => 'POS Next Day',
            // 'pos_sameday' => 'POS Same Day',
            'pos_cargo' => 'POS Cargo',
            // 'pos_valueable' => 'POS Valuable Goods',
            // 'pos_dangerous' => 'POS Dangerous Goods',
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
    }

    public function getData(): void {
        $data['version']        = $this->version;
        $data['extension_code'] = $this->extension_code;
        $data['extension_type'] = $this->extension_type;

        $this->load->language('extension/hpsb/module/bundle_setting');

        $this->document->setTitle($this->language->get('heading_title2'));

        $this->load->model('extension/hpsb/module/bundle_setting');

        $this->document->addScript('../extension/hpsb/admin/view/javascript/bootstrap/js/bootstrap-checkbox.min.js');
        $this->document->addStyle('../extension/hpsb/admin/view/javascript/desktop_theme.css');
        $url = "";

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/dashboard', 'user_token=' . $this->session->data['user_token'], true),
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_extension'),
            'href' => $this->url->link('marketplace/extension', 'user_token=' . $this->session->data['user_token'] . '&type=module', true),
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title'),
            'href' => $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'] . $url, true),
        ];
        $this->model_extension_hpsb_module_bundle_setting->installSupportedShipping();
        $this->load->model('localisation/country');

        $data['countries'] = $this->model_localisation_country->getCountries();
        
        $this->load->model('setting/setting');

        if (($this->request->server['REQUEST_METHOD'] == 'POST')) {

            if (!$this->config->get('hpsb_supported_shipping')) {
                $this->model_extension_hpsb_module_bundle_setting->installSupportedShipping();
            }
            $this->request->post['module_bundle_status'] = $this->request->post['module_bundle_status'] ?? 0;

            $this->model_setting_setting->editSetting('module_bundle', $this->request->post);
            $this->model_extension_hpsb_module_bundle_setting->editSetting($this->request->post);
            $this->model_setting_setting->editSetting('module_bundle_setting', ['module_bundle_setting_status' => $this->request->post['module_bundle_status']]);

            $this->session->data['success'] = $this->language->get('text_success');

            $this->response->redirect($this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true));
        }

        $data['heading_title'] = $this->language->get('heading_title2');
        $data['action'] = $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true);

        $data['user_token'] = $this->session->data['user_token'];

        $data['user_token'] = $this->session->data['user_token'];

        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];
        } else if (isset($this->request->get['install']) && $this->request->get['install'] == "true") {
            $data['success'] = $this->language->get('success_install');
        } else if (isset($this->request->get['uninstall']) && $this->request->get['uninstall'] == "true") {
            $data['success'] = $this->language->get('success_uninstall');
        } else {
            $data['success'] = '';
        }

        if ($this->config->get('module_bundle_apitype') == "hpwdapi") {
            $this->load->model('extension/module/system_startup');
            $license = $this->model_extension_module_system_startup->checkLicenseKey($this->extension_code);

            if ($license) {
                $licensewalker = $this->model_extension_module_system_startup->licensewalker($license['license_key'], $this->extension_code, $this->domain);
                $support_expiry =  isset($licensewalker['support_expiry']) ? $licensewalker['support_expiry'] : $license['support_expiry'];
                $data['eligible_date']  = isset($licensewalker['support_expiry']) ? date('d F Y', strtotime($licensewalker['support_expiry'])) : date('d F Y', strtotime($license['support_expiry']));
                $date_now = date("Y-m-d");
                $status = $date_now < $support_expiry;
                $data['eligible_status'] = $status ? $this->language->get('text_active') : $this->language->get('text_inactive');
                $this->model_extension_hpsb_module_bundle_setting->apiusage($status ? 1 : 0);

                if (!$status) {
                    $this->error['warning'] = $this->language->get('text_limit_usage_warning');
                }

            }
        }

        // couriers
        $data['couriers'] = [
            // "first" => [
            //  'first_reg' => 'Regular Service',
            //  'first_ons' => 'ONS Service',
            //  'first_sds' => 'SDS Service'
            // ],
            // "idl" => [
            //  'idl_icon' => 'IDL Ekonomis (iCON)',
            //  'idl_ireg' => 'IDL Regular (iREG)',
            //  'idl_isds' => 'IDL Same Day Service (iSDS)',
            //  'idl_ions' => 'IDL Overnight Service (iONS)',
            //  'idl_iscf' => 'IDL Special Fleet (iSCF)'
            // ],
            // "jet" => [
            //  'jet_reg' => 'JET Regular',
            //  'jet_xps' => 'JET Express',
            //  'jet_fx' => 'JET Fashion Express',
            //  'jet_crg' => 'JET Cargo'
            // ],
            "jne" => [
                'jne_oke' => 'JNE OKE',
                'jne_reg' => 'JNE Regular',
                'jne_yes' => 'JNE YES',
                'jne_ctcsps' => 'JNE City Courier',
                'jne_jtr' => 'JNE Trucking',
                // 'jne_jtr_lt130' => 'JNE Trucking < 130Kg',
                // 'jne_jtr_gt130' => 'JNE Trucking > 130Kg',
                // 'jne_jtr_gt200' => 'JNE Trucking > 200Kg',
            ],
            "ncs" => [
                'ncs_nrs' => 'NRS Reguler Service',
                'ncs_ons' => 'ONS Overnight Service',
                'ncs_sds' => 'SDS Same Day Service'
            ],
            "ninja" => [
                'ninja_standard' => 'Ninja Standard',
                'ninja_nextday' => 'Ninja Next Day'
            ],
            "jnt" => ['jnt_ez' => 'J&T EZ (Regular Service)'],
            "lion" => [
                'lion_regpack' => 'Regular Service',
                'lion_onepack' => 'One Day Service'
            ],
            // "pahala" => [
            //  'pahala_express' => 'Pahala Express (Regular Service)',
            //  'pahala_ons' => 'Pahala ONS (Over Night Service)',
            //  'pahala_sds' => 'Pahala SDS (Same Day Service)'
            // ],
            "pos" => [
                'pos_biasa'     => 'POS Biasa',
                // 'pos_nextday'   => 'POS Next Day',
                // 'pos_sameday'   => 'POS Same Day',
                // 'pos_valueable' => 'POS Valuable Goods',
                // 'pos_dangerous' => 'POS Dangerous Goods',
                'pos_cargo'     => 'POS Cargo'
            ],
            "rpx" => [
                "rpx_sdp" => "SameDay Package",
                "rpx_mdp" => "MidDay Package",
                "rpx_ndp" => "Next Day Package",
                "rpx_rgp" => "Regular Package"
            ],
            "sicepat" => [
                'sicepat_reg' => 'Sicepat Reguler',
                'sicepat_siunt' => 'Sicepat SiUntung',
                'sicepat_best' => 'Sicepat Best',
                'sicepat_gokil' => 'Sicepat Gokil'
            ],
            "tiki" => [
                'tiki_eco' => 'TIKI Economy',
                'tiki_reg' => 'TIKI Regular',
                'tiki_sds' => 'TIKI Same Day Service',
                'tiki_hds' => 'TIKI Holiday Delivery Service',
                'tiki_ons' => 'TIKI One Night Service'
            ],
            "wahana" => [
                'wahana_normal' => 'Wahana DES (Regular Service)'
            ],
            "star" => [
                'star_reguler' => 'Star Reguler',
                'star_express' => 'Star Express',
                'star_motor' => 'Star MOTOR',
                'star_motorcc' => 'Star MOTOR 150 - 250 CC',
            ],
            "dakota" => [
                'dakota_cargo' => 'Dakota Reguler'
            ],
            "anteraja" => [
                'anteraja_reg' => 'AnterAja Reguler',
                'anteraja_sd' => 'AnterAja Same Day',
                'anteraja_nd' => 'AnterAja Next Day'
            ],
            "idexpress" => [
                'ide_std' => 'IDexpress Standard Service',
            ],
            "sap" => [
                'sap_reg' => 'SAP Regular',
                'sap_ods' => 'SAP One Day Service',
                'sap_sds' => 'SAP Same Day Service',
                'sap_cargo' => 'SAP Cargo Darat',
            ],
            // "jtl" => [
            //  'jtl_ext' => 'JTL Extra',
            //  'jtl_std' => 'JTL Express Standart',
            //  'jtl_eco' => 'JTL Express Economy',
            //  'jtl_non_ext' => 'JTL Non Express (Minimal 5 kg)',
            //  'jtl_og' => 'JTLog (Minimal 10 kg)',
            //  'jtl_happy' => 'JTL Happy (Minimal 100 kg)',
            // ]
        ];

        // Shippings
        // $data['shippings'] = $this->config->get('hpsb_supported_shipping') ? json_decode($this->config->get('hpsb_supported_shipping'), true) : [];
        $data['shippings'] = $this->shippingservice();

        $this->load->model('localisation/geo_zone');

        $data['geo_zones'] = $this->model_localisation_geo_zone->getGeoZones();

        $this->load->model('localisation/tax_class');

        $data['tax_classes'] = $this->model_localisation_tax_class->getTaxClasses();

        if ($this->user->hasPermission('modify', 'extension/hpsb/module/bundle_setting')) {
            $data['uninstall'] = $this->url->link('extension/hpsb/module/bundle_setting.uninstallPage', 'user_token=' . $this->session->data['user_token'], true);
        } else {
            $data['uninstall'] = $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true);
        }

        foreach ($data['couriers'] as $code => $val) {

            if (isset($this->request->post['module_bundle_total_shipping_' . $code])) {
                $data['module_bundle_total_shipping_' . $code] = $this->request->post['module_bundle_total_shipping_' . $code];
            } else {
                $data['module_bundle_total_shipping_' . $code] = $this->config->get('module_bundle_total_shipping_' . $code);
            }

            if (isset($this->request->post['module_bundle_assurance_shipping_' . $code])) {
                $data['module_bundle_assurance_shipping_' . $code] = $this->request->post['module_bundle_assurance_shipping_' . $code];
            } else {
                $data['module_bundle_assurance_shipping_' . $code] = $this->config->get('module_bundle_assurance_shipping_' . $code);
            }

            if (isset($this->request->post['module_bundle_assurance_calc_shipping_' . $code])) {
                $data['module_bundle_assurance_calc_shipping_' . $code] = $this->request->post['module_bundle_assurance_calc_shipping_' . $code];
            } else {
                $data['module_bundle_assurance_calc_shipping_' . $code] = $this->config->get('module_bundle_assurance_calc_shipping_' . $code);
            }

            if (isset($this->request->post['module_bundle_cod_shipping_' . $code])) {
                $data['module_bundle_cod_shipping_' . $code] = $this->request->post['module_bundle_cod_shipping_' . $code];
            } else {
                $data['module_bundle_cod_shipping_' . $code] = $this->config->get('module_bundle_cod_shipping_' . $code);
            }
            if (isset($this->request->post['module_bundle_cod_fee_shipping_' . $code])) {
                $data['module_bundle_cod_fee_shipping_' . $code] = $this->request->post['module_bundle_cod_fee_shipping_' . $code];
            } else {
                $data['module_bundle_cod_fee_shipping_' . $code] = $this->config->get('module_bundle_cod_fee_shipping_' . $code);
            }

            if (isset($this->request->post['module_bundle_geo_zone_id_' . $code])) {
                $data['module_bundle_geo_zone_id_' . $code] = $this->request->post['module_bundle_geo_zone_id_' . $code];
            } else {
                $data['module_bundle_geo_zone_id_' . $code] = $this->config->get('module_bundle_geo_zone_id_' . $code);
            }

            if (isset($this->request->post['module_bundle_tax_class_id_' . $code])) {
                $data['module_bundle_tax_class_id_' . $code] = $this->request->post['module_bundle_tax_class_id_' . $code];
            } else {
                $data['module_bundle_tax_class_id_' . $code] = $this->config->get('module_bundle_tax_class_id_' . $code);
            }
        }

        if (isset($this->request->post['module_bundle_status'])) {
            $data['module_bundle_status'] = $this->request->post['module_bundle_status'];
        } else {
            $data['module_bundle_status'] = $this->config->get('module_bundle_status');
        }

        if(isset($this->request->post['module_bundle_check_shipping_cost_status'])) {
            $data['module_bundle_check_shipping_cost_status'] = $this->request->post['module_bundle_check_shipping_cost_status'];
        } else {
            $data['module_bundle_check_shipping_cost_status'] = $this->config->get('module_bundle_check_shipping_cost_status');
        }

        if (isset($this->request->post['module_bundle_preferred_shipping'])) {
            $data['module_bundle_preferred_shipping'] = $this->request->post['module_bundle_preferred_shipping'];
        } else if ($this->config->get('module_bundle_preferred_shipping')) {
            $data['module_bundle_preferred_shipping'] = $this->config->get('module_bundle_preferred_shipping');
        } else {
            $data['module_bundle_preferred_shipping'] = [];
        }

        $sort_orders = [];

        // Get shippings sort order
        foreach ($data['module_bundle_preferred_shipping'] as $shipping) {
            $sort_orders[$shipping] = [
                'name' => $data['shippings'][$shipping],
                'value' => $this->config->get($shipping . '_sort_order')
            ];
        }

        $sort_order = [];

        foreach ($sort_orders as $key => $value) {
            $sort_order[$key] = $value['value'];
        }

        array_multisort($sort_order, SORT_ASC, $sort_orders);

        $data['sort_orders'] = $sort_orders;

        if (isset($this->request->post['module_bundle_placement_position'])) {
            $data['module_bundle_placement_position'] = $this->request->post['module_bundle_placement_position'];
        } else {
            $data['module_bundle_placement_position'] = $this->config->get('module_bundle_placement_position');
        }

        if (isset($this->request->post['module_bundle_handling_fee'])) {
            $data['module_bundle_handling_fee'] = $this->request->post['module_bundle_handling_fee'];
        } else {
            $data['module_bundle_handling_fee'] = $this->config->get('module_bundle_handling_fee');
        }

        if (isset($this->request->post['module_email'])) {
            $data['module_bundle_email'] = $this->request->post['module_bundle_email'];
        } else {
            $data['module_bundle_email'] = $this->config->get('module_bundle_email');
        }

        if (isset($this->request->post['module_bundle_order_id'])) {
            $data['module_bundle_order_id'] = $this->request->post['module_bundle_order_id'];
        } else {
            $data['module_bundle_order_id'] = $this->config->get('module_bundle_order_id');
        }

        if (isset($this->request->post['module_bundle_rajaongkirapi'])) {
            $data['module_bundle_rajaongkirapi'] = $this->request->post['module_bundle_rajaongkirapi'];
        } else {
            $data['module_bundle_rajaongkirapi'] = $this->config->get('module_bundle_rajaongkirapi');
        }

        if (isset($this->request->post['module_bundle_apitype'])) {
            $data['module_bundle_apitype'] = $this->request->post['module_bundle_apitype'];
        } else {
            $data['module_bundle_apitype'] = $this->config->get('module_bundle_apitype');
        }

        if (isset($this->request->post['module_bundle_handling_fee_mode'])) {
            $data['module_bundle_handling_fee_mode'] = $this->request->post['module_bundle_handling_fee_mode'];
        } else {
            $data['module_bundle_handling_fee_mode'] = $this->config->get('module_bundle_handling_fee_mode');
        }

        if (isset($this->request->post['module_bundle_province_id'])) {
            $data['module_bundle_province_id'] = $this->request->post['module_bundle_province_id'];
        } else {
            $data['module_bundle_province_id'] = $this->config->get('module_bundle_province_id');
        }

        if (isset($this->request->post['module_bundle_city_id'])) {
            $data['module_bundle_city_id'] = $this->request->post['module_bundle_city_id'];
        } else {
            $data['module_bundle_city_id'] = $this->config->get('module_bundle_city_id');
        }

        if (isset($this->request->post['module_bundle_sub_district_id'])) {
            $data['module_bundle_sub_district_id'] = $this->request->post['module_bundle_sub_district_id'];
        } else {
            $data['module_bundle_sub_district_id'] = $this->config->get('module_bundle_sub_district_id');
        }

        if (isset($this->request->post['module_bundle_wooden_package'])) {
            $data['module_bundle_wooden_package'] = $this->request->post['module_bundle_wooden_package'];
        } else {
            $data['module_bundle_wooden_package'] = $this->config->get('module_bundle_wooden_package');
        }


        if (isset($this->request->post['module_bundle_shipping_from'])) {
            $data['module_bundle_shipping_from'] = $this->request->post['module_bundle_shipping_from'];
        } else {
            $data['module_bundle_shipping_from'] = $this->config->get('module_bundle_shipping_from');
        }

        if (isset($this->request->post['module_bundle_shipping_available'])) {
            $data['module_bundle_shipping_available'] = $this->request->post['module_bundle_shipping_available'];
        } else {
            $data['module_bundle_shipping_available'] = $this->config->get('module_bundle_shipping_available');
        }

        if (isset($this->request->post['module_bundle_display_image_orderinfo'])) {
            $data['module_bundle_display_image_orderinfo'] = $this->request->post['module_bundle_display_image_orderinfo'];
        } else {
            $data['module_bundle_display_image_orderinfo'] = $this->config->get('module_bundle_display_image_orderinfo');
        }

        if (isset($this->request->post['module_bundle_display_image_ordertotal'])) {
            $data['module_bundle_display_image_ordertotal'] = $this->request->post['module_bundle_display_image_ordertotal'];
        } else {
            $data['module_bundle_display_image_ordertotal'] = $this->config->get('module_bundle_display_image_ordertotal');
        }

        $this->load->model('localisation/language');
        $data['languages'] = $this->model_localisation_language->getLanguages();

        foreach ($data['languages'] as $language) {
            if (isset($this->request->post['module_bundle_check_shipping_cost_placeholder_' . $language['language_id']])) {
                $data['module_bundle_check_shipping_cost_placeholder_' . $language['language_id']] = $this->request->post['module_bundle_check_shipping_cost_placeholder_' . $language['language_id']];
            } else {
                $data['module_bundle_check_shipping_cost_placeholder_' . $language['language_id']] = $this->config->get('module_bundle_check_shipping_cost_placeholder_' . $language['language_id']);
            }

            if (isset($this->request->post['module_bundle_check_shipping_cost_heading_' . $language['language_id']])) {
                $data['module_bundle_check_shipping_cost_heading_' . $language['language_id']] = $this->request->post['module_bundle_check_shipping_cost_heading_' . $language['language_id']];
            } else {
                $data['module_bundle_check_shipping_cost_heading_' . $language['language_id']] = $this->config->get('module_bundle_check_shipping_cost_heading_' . $language['language_id']);
            }

            if (isset($this->request->post['module_bundle_check_shipping_cost_description_' . $language['language_id']])) {
                $data['module_bundle_check_shipping_cost_description_' . $language['language_id']] = $this->request->post['module_bundle_check_shipping_cost_description_' . $language['language_id']];
            } else {
                $data['module_bundle_check_shipping_cost_description_' . $language['language_id']] = $this->config->get('module_bundle_check_shipping_cost_description_' . $language['language_id']);
            }
        }

        if (isset($this->error['warning'])) {
            $data['error_warning'] = $this->error['warning'];
        } else {
            $data['error_warning'] = '';
        }

        if (isset($this->session->data['success'])) {
            $data['success'] = $this->session->data['success'];
            unset($this->session->data['success']);
        } else if (isset($this->request->get['install']) && $this->request->get['install'] == "true") {
            $data['success'] = $this->language->get('success_install');
        } else if (isset($this->request->get['uninstall']) && $this->request->get['uninstall'] == "true") {
            $data['success'] = $this->language->get('success_uninstall');
        } else {
            $data['success'] = '';
        }

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/hpsb/module/bundle_setting', $data));
    }

    public function uninstallPage(): void {
        if ($this->validateTable()) {
            $this->language->load('extension/hpsb/module/bundle_setting');

            $this->document->setTitle($this->language->get('error_database'));

            $data['install_database'] = $this->url->link('extension/hpsb/module/bundle_setting.uninstallDatabase', 'user_token=' . $this->session->data['user_token'], true);

            $data['text_install_message'] = $this->language->get('text_uninstall_message');

            $data['text_upgrade'] = $this->language->get('text_downgrade');

            $data['error_database'] = $this->language->get('text_found_database');

            $data['breadcrumbs'] = [];

            $data['breadcrumbs'][] = [
                'text' => $this->language->get('text_home'),
                'href' => $this->url->link('common/home', 'user_token=' . $this->session->data['user_token'], true),
                'separator' => false,
            ];

            $data['breadcrumbs'][] = [
                'text' => $this->language->get('text_shipping'),
                'href' => $this->url->link('extension/extension', 'user_token=' . $this->session->data['user_token'] . '&type=shipping', true),
            ];

            $data['header'] = $this->load->controller('common/header');
            $data['column_left'] = $this->load->controller('common/column_left');
            $data['footer'] = $this->load->controller('common/footer');

            $this->response->setOutput($this->load->view('extension/module/hpwd_notification', $data));
        }
    }


    public function addEvents(): void {
        $this->load->model('setting/event');

        foreach ($this->events as $event) {
            if (!$this->model_setting_event->getEventByCode($event['code'])) {
                //   print_r($event);
                $this->model_setting_event->addEvent($event);
            }
        }
    }

    protected function deleteEvents(): void {
        $this->load->model('setting/event');

        foreach ($this->events as $event) {
            if ($this->model_setting_event->getEventByCode($event['code'])) {
                $this->model_setting_event->deleteEventByCode($event['code']);
            }
        }
    }

    protected function addPermission(): void {
         $this->load->model('user/user_group');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'access', 'extension/hppdfi/event/admin');
        $this->model_user_user_group->addPermission($this->user->getGroupId(), 'modify', 'extension/hppdfi/event/admin');
    }

    protected function deletePermission(): void {
        $this->load->model('user/user_group');
        $this->model_user_user_group->removePermission($this->user->getGroupId(), 'access', 'extension/hppdfi/event/admin');
        $this->model_user_user_group->removePermission($this->user->getGroupId(), 'modify', 'extension/hppdfi/event/admin');
    }

   

    public function uninstall(): void {
        $this->deleteEvents();
        $this->deletePermission();
        $this->flushdata();
    }

    public function uninstallDatabase() {
        $this->uninstall();
        $this->response->redirect($this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'] . "&uninstall=false", true));
    }

    public function validateTable() {
        $queries[] = $this->db->query("SHOW TABLES LIKE 'hp_subdistrict'");

        $error = 0;

        foreach ($queries as $query) {
            $error += ($query->num_rows) ? 0 : 1;
        }

        return $error ? false : true;
    }

    public function installDatabase() {
        $this->load->model('extension/hpsb/module/bundle_setting');

        $error = 0;

        if ($this->model_extension_hpsb_module_bundle_setting->installTable()) {
            $error++;
        }

        if ($error < 1) {
            $this->response->redirect($this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'] . "&install=true", true));
        } else {
            $this->response->redirect($this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'] . "&install=false", true));
        }

        $this->language->load('extension/hpsb/module/bundle_setting');

        $this->load->model('extension/hpsb/module/bundle_setting');

        $this->model_extension_hpsb_module_bundle_setting->installTable();

        $this->session->data['success'] = $this->language->get('text_success_installed');

        $route = $this->request->get['url'];

        $this->response->redirect($this->url->link($route, 'user_token=' . $this->session->data['user_token'], true));
    }

    private function updateLicense($license_key) {
        $this->load->model('extension/module/system_startup');

        $data = $this->model_extension_module_system_startup->checkLicenseKey($this->extension_code);

        $data['license_key'] = $license_key;

        $this->model_extension_module_system_startup->updateLicenseKey($this->extension_code, $data);
    }

    public function validateOrder() {
        $this->load->language('extension/hpsb/module/bundle_setting');

        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/hpsb/module/bundle_setting')) {
            $json['error'] = $this->language->get('error_permission');
        } else {
            if (isset($this->request->get['email'])) {
                $email = $this->request->get['email'];
            } else {
                $email = '';
            }

            if (isset($this->request->get['order_id'])) {
                $order_id = $this->request->get['order_id'];
            } else {
                $order_id = 0;
            }

            $result = $this->getTheQ($email, $order_id);
            if ($result && $result['shared_api_key']) {

                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'hpwd'");
                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_email'");
                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_order_id'");

                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET store_id = '0', `code` = 'hpwd', `key` = 'hpwd_theq', `value` = '" . $result['shared_api_key'] . "'");
                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET store_id = '0', `code` = 'module_bundle', `key` = 'module_bundle_email', `value` = '" . $email . "'");
                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET store_id = '0', `code` = 'module_bundle', `key` = 'module_bundle_order_id', `value` = '" . $order_id . "'");
                $this->load->model('extension/hpsb/module/bundle_setting');
                $this->model_extension_hpsb_module_bundle_setting->installSupportedShipping();
                $this->updateLicense($result['license_key']);

                $json['success'] = $this->language->get('success_order_validation');

                $date_now = date('d-m-Y H:i:s');
                 $date_expiry    = date('d-m-Y H:i:s',strtotime($result['access_expires']));

                if($date_now > $date_expiry){
                    $json['expired'] = $this->language->get('text_limit_usage_warning');
                }

                $this->load->model('setting/setting');
                $this->model_setting_setting->editValue('module_bundle', 'bundle_email', $email);
                $this->model_setting_setting->editValue('module_bundle', 'bundle_order_id', $order_id);
            } else {
                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'hpwd_theq'");
                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_email'");
                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_order_id'");
                $json['error'] = $this->language->get('error_order_validation');
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function applyApi() {
        $this->load->language('extension/module/bundle_setting');

        $json = [];

        if (isset($this->request->get['apikey'])) {
            $apikey = $this->request->get['apikey'];
        } else {
            $apikey = '';
        }

        // check if API KEY is valid
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/province",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => array(
            "key: ".$apikey.""
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        if ($err) {
            $response = $err;
        } else {
            $response = $response;
        }

        $response = json_decode($response);

        if ($response->meta->code == 200) {
            $json['success'] = $this->language->get('success_valid_api');

            $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = 'module_bundle_rajaongkirapi' AND `value` = '" . $apikey . "'");

            $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET store_id = '0', `code` = 'hpwd', `key` = 'module_bundle_rajaongkirapi', `value` = '" . $apikey . "'");
        } else {
            $json['error'] = $response->rajaongkir->status->description;
        }

        // delete country and zone cache
        $this->cache->delete('admin.country');
        $this->cache->delete('catalog.country');
        $this->cache->delete('zone');

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function clearApi() {
        $this->load->language('extension/hpsb/module/bundle_setting');

        $json = [];

        if (isset($this->request->get['apikey'])) {
            $apikey = $this->request->get['apikey'];
        } else {
            $apikey = '';
        }

        $json['success'] = $this->language->get('success_clear_api');

        $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = 'bundle_rajaongkirapi' AND `value` = '" . $apikey . "'");

        // delete country and zone cache
        $this->cache->delete('admin.country');
        $this->cache->delete('catalog.country');
        $this->cache->delete('zone');

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function sortorder() {
        $this->load->language('extension/hpsb/module/bundle_setting');
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/hpsb/module/bundle_setting')) {
            $json['error'] = $this->language->get('error_permission');
        } else {
            $this->load->language('extension/hpsb/module/bundle_setting');

            $this->load->model('extension/hpsb/module/bundle_setting');
            $this->load->model('setting/setting');

            $json = [];

            $json['success'] = $this->language->get('success_save_sortorder');

            foreach ($this->request->post as $item => $value) {
                if (substr($item, 0, 8) == 'shipping') {
                    $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = '" . $item . "'");
                    $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code`='" . substr($item, 0, strlen($item) - 11) . "', `key` = '" . $item . "', `value` = '" . $value . "'");
                }
            }
        }
        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    public function shipping() {
        $this->load->language('extension/hpsb/module/bundle_setting');
        $json = [];

        if (!$this->user->hasPermission('modify', 'extension/hpsb/module/bundle_setting')) {
            $json['error'] = $this->language->get('error_permission');
        } else {
            if ($this->request->server['REQUEST_METHOD'] == 'POST') {
                $this->load->model('extension/hpsb/module/bundle_setting');
                $this->load->model('setting/setting');

                $json['success'] = $this->language->get('success_save_shipping');

                $shippings = $this->config->get('hpsb_supported_shipping') ? json_decode($this->config->get('hpsb_supported_shipping'), true) : [];

                foreach ($shippings as $shipping => $name) {

                    $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type` = 'shipping' AND `code` = '" . $this->db->escape($shipping) . "'");

                    $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `code` = 'shipping_" . $this->db->escape($shipping) . "'");
                }

                $shippings = [];

                foreach ($this->request->post['module_bundle_preferred_shipping'] as $item) {
                    $shippings[] = $item;
                    //  $expedition = explode("_",$item);

                    $this->db->query("INSERT INTO " . DB_PREFIX . "extension SET `type` = 'shipping', `code` = '" . $this->db->escape($item) . "'");

                    $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `code` = 'shipping_" . $this->db->escape($item) . "'");

                    $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code` = 'shipping_" . $this->db->escape($item) . "', `key` = 'shipping_" . $this->db->escape($item) . "_status', `value` = '1'");

                    //                    $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `key` = 'module_bundle_total_shipping_" . $this->db->escape($shipping[0]) . "'");
                    //                    $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code` = 'module_bundle', `key` = 'module_bundle_total_shipping_" . $this->db->escape($shipping[0]) . "', `value` = '".(int)$this->request->post['module_bundle_total_shipping_'.$shipping[0]]."'");
                    //
                    //                    $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `key` = 'module_bundle_tax_class_id_" . $this->db->escape($shipping[0]) . "'");
                    //                    $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code` = 'module_bundle', `key` = 'module_bundle_tax_class_id_" . $this->db->escape($shipping[0]) . "', `value` = '".(int)$this->request->post['module_bundle_tax_class_id_'.$shipping[0]]."'");
                    //
                    //
                    //                    $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `key` = 'module_bundle_geo_zone_id_" . $this->db->escape($shipping[0]) . "'");
                    //                    $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code` = 'module_bundle', `key` = 'module_bundle_geo_zone_id_" . $this->db->escape($shipping[0]) . "', `value` = '".(int)$this->request->post['module_bundle_geo_zone_id_'.$shipping[0]]."'");

                }

                $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE `key` = 'module_bundle_preferred_shipping'");

                $this->db->query("INSERT INTO " . DB_PREFIX . "setting SET `code` = 'module_bundle', `key` = 'module_bundle_preferred_shipping', `value` = '" . json_encode($shippings) . "', serialized = '1'");
            }
        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($json));
    }

    private function checkLicense() {
        $license = $this->model_extension_module_system_startup->checkLicenseKey($this->extension_code);

            if ($license) {
                if (isset($this->model_extension_module_system_startup->licensewalker)) {
                    $url = $this->model_extension_module_system_startup->licensewalker($license['license_key'], $this->extension_code, $this->domain);
                    $data = $url;
                    $domain = isset($data['domain']) ? $data['domain'] : '';
                    $date_exp = strtotime($data['support_expiry']);
                    $date_now = strtotime(date('Y-m-d'));
                    if ($date_exp <= $date_now) {
                        $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `code` = 'hpwd'");
                        $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_email'");
                        $this->db->query("DELETE FROM `" . DB_PREFIX . "setting` WHERE store_id = '0' AND `key` = 'module_bundle_order_id'");
                    }
                }
            }
    }

    public function install(): void {
        $this->addEvents();
        $this->addPermission();
     $this->houseKeeping();
    }

    public function storeAuth() {
        $data['curl_status'] = $this->curlcheck();
        $data['extension_code'] = $this->extension_code;
        $data['extension_type'] = $this->extension_type;
        $data['user_token']     = $this->session->data['user_token'];

        $this->flushdata();
        $this->document->setTitle($this->language->get('text_validation'));

        $data['text_curl'] = $this->language->get('text_curl');
        $data['text_disabled_curl'] = $this->language->get('text_disabled_curl');

        $data['text_validation'] = $this->language->get('text_validation');
        $data['text_validate_store'] = $this->language->get('text_validate_store');
        $data['text_information_provide'] = $this->language->get('text_information_provide');
        $data['domain_name'] = $this->language->get('text_validate_store');
        $data['domain_name'] = $this->domain;

        $data['breadcrumbs'] = [];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('text_home'),
            'href' => $this->url->link('common/home', 'user_token=' . $this->session->data['user_token'], true),
            'separator' => false,
        ];

        $data['breadcrumbs'][] = [
            'text' => $this->language->get('heading_title2'),
            'href' => $this->url->link('extension/hpsb/module/bundle_setting', 'user_token=' . $this->session->data['user_token'], true),
            'separator' => false,
        ];

        $data['header'] = $this->load->controller('common/header');
        $data['column_left'] = $this->load->controller('common/column_left');
        $data['footer'] = $this->load->controller('common/footer');

        $this->response->setOutput($this->load->view('extension/module/validation', $data));
    }

    public function getTheQ($username, $order_id) {
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL            => "https://api.opencart.id/rest/" . $username . "/" . $order_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_ENCODING       => "",
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_POSTFIELDS     => "extension_code=hpsb",
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
        ]);

        $response = curl_exec($curl);
        $err      = curl_error($curl);

        curl_close($curl);

        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            $result = json_decode($response,true);
        }
        if ($result) {
            return $result['results'];
        } else {
            return '';
        }

    }

    private function rightman() {
        if ($this->internetAccess()) {
            $this->load->model('extension/module/system_startup');

            $license = $this->model_extension_module_system_startup->checkLicenseKey($this->extension_code);

            if ($license) {
                if (isset($this->model_extension_module_system_startup->licensewalker)) {
                    $url = $this->model_extension_module_system_startup->licensewalker($license['license_key'], $this->extension_code, $this->domain);
                    $data = $url;
                    $domain = isset($data['domain']) ? $data['domain'] : '';

                    if ($domain == $this->domain) {
                        $this->v_d = $domain;
                    } else {
                        $this->flushdata();
                    }
                }
            }
        } else {
            $this->error['warning'] = $this->language->get('error_no_internet_access');
        }
    }

    private function houseKeeping() {
        
        $file = 'https://api.hpwebdesign.io/validate-oc4.zip';
        $newfile = DIR_APPLICATION . 'validate.zip';

        if (!file_exists(DIR_APPLICATION . 'controller/common/hp_validate.php') || !file_exists(DIR_APPLICATION . 'model/extension/module/system_startup.php') || !file_exists(DIR_APPLICATION . 'view/template/extension/module/validation.twig')) {

            $file = $this->curl_get_file_contents($file);

            if (file_put_contents($newfile, $file)) {
                $zip = new \ZipArchive();
                $res = $zip->open($newfile);
                if ($res === TRUE) {
                    $zip->extractTo(DIR_APPLICATION);
                    $zip->close();
                    unlink($newfile);
                }
            }
        }

        $this->load->model('extension/module/system_startup');

        if (!isset($this->model_extension_module_system_startup->checkLicenseKey) || !isset($this->model_extension_module_system_startup->licensewalker)) {

            $file = $this->curl_get_file_contents($file);

            if (file_put_contents($newfile, $file)) {
                $zip = new \ZipArchive();
                $res = $zip->open($newfile);
                if ($res === TRUE) {
                    $zip->extractTo(DIR_APPLICATION);
                    $zip->close();
                    unlink($newfile);
                }
            }
        }


        $sql = "CREATE TABLE IF NOT EXISTS `hpwd_license`(
                        `hpwd_license_id` INT(11) NOT NULL AUTO_INCREMENT,
                        `license_key` VARCHAR(64) NOT NULL,
                        `code` VARCHAR(32) NOT NULL,
                        `support_expiry` date DEFAULT NULL,
                         PRIMARY KEY(`hpwd_license_id`)
                    ) ENGINE = InnoDB;";

        $this->db->query($sql);
    }

    public function flushdata(): void {
        $this->load->model('extension/hpsb/module/bundle_setting');
        $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = 'module_bundle_status'");
        $this->db->query("DELETE FROM " . DB_PREFIX . "setting WHERE `key` = 'module_bundle_setting_status'");
        $this->model_extension_hpsb_module_bundle_setting->apiusage(0);
    }

    public function curlcheck() {
        return in_array('curl', get_loaded_extensions()) ? true : false;
    }

    private function internetAccess() {
//  $connected = @fopen("http://google.com","r");
        //return $connected ? true : false;
        return true;
    }

    public function installSupportedShipping() {
        $error = 3;
        // install supported shipping
        $this->load->model('extension/hpsb/module/bundle_setting');

        if ($this->model_extension_hpsb_module_bundle_setting->installSupportedShipping()) {
            $error--;
        }

        // uninstall wahana dan pos shipping
        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='pos_paket_kilat'");
        if ($query->num_rows) {
            $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='pos_paket_kilat'");
            $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='pos_paketkilat'");
            $this->db->query("INSERT INTO " . DB_PREFIX . "extension SET `type`='shipping', `code`='pos_paketkilat'");
            $error--;
        }

        $query = $this->db->query("SELECT * FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='wahana_des'");
        if ($query->num_rows) {
            $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='wahana_des'");
            $this->db->query("DELETE FROM " . DB_PREFIX . "extension WHERE `type`='shipping' AND `code`='wahana_normal'");
            $this->db->query("INSERT INTO " . DB_PREFIX . "extension SET `type`='shipping', `code`='wahana_normal'");
            $error--;
        }

        echo "Success patching database.";
    }

    private function url_get_contents($Url) {
        if (!function_exists('curl_init')){
            die('CURL is not installed!');
        }
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $Url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $output = curl_exec($ch);
        curl_close($ch);
        return $output;
    }

    public function patch() {
        $this->load->model('extension/hpsb/module/bundle_setting');

        if ($this->model_extension_hpsb_module_bundle_setting->checkCountry() && $this->model_extension_hpsb_module_bundle_setting->checkZone() && $this->model_extension_hpsb_module_bundle_setting->checkSubdistrict()) {
            $data['success'] = 1;
            $this->cache->delete('country');
            $this->cache->delete('zone');
            $this->cache->delete('subdistrict');
        } else {

            if (!$this->model_extension_hpsb_module_bundle_setting->installTable()) {
                $this->cache->delete('country');
                $this->cache->delete('zone');
                $this->cache->delete('subdistrict');
                $data['success'] = 1;
            } else {
                $data['success'] = 0;
            }

        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($data));
    }

    public function patchAddress() {
         $this->load->model('extension/hpsb/module/bundle_setting');
        if ($this->model_extension_hpsb_module_bundle_setting->checkNewAddress()) {
            $data['success'] = 1;
        } else {

            if ($this->model_extension_hpsb_module_bundle_setting->patchAddress()) {
                $data['success'] = 1;
            } else {
                $data['success'] = 0;
            }

        }

        $this->response->addHeader('Content-Type: application/json');
        $this->response->setOutput(json_encode($data));
    }

  private function curl_get_file_contents($URL) {
        $c = curl_init();
        curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($c, CURLOPT_URL, $URL);
        $contents = curl_exec($c);
        curl_close($c);

        if ($contents) return $contents;
        else return FALSE;
    }
}
