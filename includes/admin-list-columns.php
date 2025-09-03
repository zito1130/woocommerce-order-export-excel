<?php

// 在訂單列表新增「最近匯出日期」欄位
add_filter('manage_woocommerce_page_wc-orders_columns', function ($columns) {
    $columns['last_exported'] = '最近匯出日期';
    return $columns;
});

// 填入「最近匯出日期」欄位的值
add_action('manage_woocommerce_page_wc-orders_custom_column', function ($column, $order_id) {
    if ($column === 'last_exported') {
        $order = wc_get_order($order_id);
        $exported_date = $order->get_meta('_last_exported_date', true);
        echo $exported_date ? esc_html($exported_date) : '尚未匯出';
    }
}, 10, 2);