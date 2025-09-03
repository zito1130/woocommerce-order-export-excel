<?php
/**
 * Plugin Name: WooCommerce Order Export for 7-11/全家
 * Description: 將WooCommerce訂單導出為Excel XLSX文件的插件。
 * Version: 1.3.0
 * Author: zito
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/includes/admin-list-columns.php';

use WOOExport\ExportHandler;

add_filter('bulk_actions-woocommerce_page_wc-orders', function ($bulk_actions) {
    $bulk_actions['export_orders_711'] = __('匯出為711', 'woocommerce');
    $bulk_actions['export_orders_familymart'] = __('匯出為全家', 'woocommerce');
    $bulk_actions['export_orders_hct_remit'] = __('匯出為新竹貨運（匯款）', 'woocommerce');
    $bulk_actions['export_orders_hct_cash'] = __('匯出為新竹貨運（到付）', 'woocommerce');
    return $bulk_actions;
});

add_action('handle_bulk_actions-woocommerce_page_wc-orders', function ($redirect_to, $action, $post_ids) {
    if (str_starts_with($action, 'export_orders_')) {
        $exporter = new ExportHandler();
        $exporter->export($action, $post_ids);
        exit;
    }
    return $redirect_to;
}, 10, 3);