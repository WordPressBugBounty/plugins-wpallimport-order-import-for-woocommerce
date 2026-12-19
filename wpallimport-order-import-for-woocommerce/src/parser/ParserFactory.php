<?php
namespace wpai_woocommerce_order_add_on\parser;
use wpai_woocommerce_order_add_on\helpers\ParserOptions;
class ParserFactory {
    public static function generate($type, $options) {
        $class = apply_filters('pmwoi_order_parser_class', OrdersParser::class);
        return new $class(new ParserOptions($options));
    }
}
