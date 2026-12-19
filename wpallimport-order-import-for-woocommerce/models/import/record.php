<?php
use wpai_woocommerce_order_add_on\XmlImportWooCommerceShopOrder;
/** Core calls this adapter for every chunk and record. GPL-2.0-or-later. */
class PMWOI_Import_Record {
    public $data = array();
    public $engine = false;
    public $options;

    public function parse($parsingData = array()) {
        if ($parsingData['import']->options['custom_type'] !== 'shop_order') {
            return false;
        }
        // The controller/cron object may predate installation in this request.
        $import = $parsingData['import'];
        $options = PMWOI_Migration::refresh_options($import->options, $import->id);
        if ($options !== $import->options) {
            $import->set(array('options' => $options))->update();
        }
        add_filter('user_has_cap', array($this, '_filter_has_cap_unfiltered_html'));
        kses_init();
        $this->options = $parsingData['import']->options;
        $this->engine = new XmlImportWooCommerceShopOrder($parsingData);
        $this->data = $this->engine->parse();
        remove_filter('user_has_cap', array($this, '_filter_has_cap_unfiltered_html'));
        kses_init();
        return $this->data;
    }
    public function import($importData = array()) {
        if ($importData['import']->options['custom_type'] === 'shop_order') {
            $this->engine->import($importData);
        }
    }
    public function saved_post($importData) {
        if ($importData['import']->options['custom_type'] === 'shop_order') {
            $this->engine->after_save_post($importData);
        }
    }
    public function _filter_has_cap_unfiltered_html($caps) {
        $caps['unfiltered_html'] = true;
        return $caps;
    }
}
