<?php
namespace Opencart\Catalog\Controller\Extension\Hpsb\Startup;

use Opencart\System\Library\Hpsb\System\Library\Shipping;

class HpShippingBundle extends \Opencart\System\Engine\Controller {

    public function index(): void {
        // Shipping
        if (is_null($this->registry->get('shipping'))) {
            require_once(DIR_OPENCART . 'extension/hpsb/system/library/shipping.php');

            $this->registry->set('shipping', new Shipping($this->registry));
        }

    }

}
