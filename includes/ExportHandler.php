<?php

namespace WOOExport;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportHandler
{
    public function export($shipping_method, $order_ids)
    {
        // 新增範本檔案路徑
        $template_path = plugin_dir_path(__DIR__) . 'assets/templates/711-export-example.xlsm';
        
        // 根據運輸方式載入不同檔案
        if ($shipping_method === 'export_orders_711' && file_exists($template_path)) {
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($template_path);
        } else {
            $spreadsheet = new Spreadsheet();
        }

        $sheet = $spreadsheet->getActiveSheet();

        $headers = match ($shipping_method) {
            'export_orders_familymart' => ['取件人姓名', '取件人手機', '取件門市', '訂單金額', '運費金額', '商品', '溫層'],
            'export_orders_hct_cash', 'export_orders_hct_remit' => ['序號', '訂單號', '收件人姓名', '收件人地址', '收件人電話', '託運備住', '商品別編號', '商品數量', '材積', '代收貨款', '指定配送日期', '指定配送時間'],
            default => ['取件人姓名', '取件人手機', '取件門市', '溫層', '商品', '訂單金額', '運費金額'],
        };

        // 修改標題寫入邏輯 (僅非 711 時寫入標題)
        if ($shipping_method === 'export_orders_711') {
            $row = 7; // 直接從範本的第6行開始寫入資料
        } elseif ($shipping_method === 'export_orders_familymart') {
            $sheet->fromArray($headers, null, 'A20');
            $row = 21;
        } else {
            $sheet->fromArray($headers, null, 'A1');
            $row = 2;
        }

        $products = ["特產", "餅乾", "泡麵", "果凍", "飲料"];

        foreach ($order_ids as $order_id) {
            $order = wc_get_order($order_id);
            $method_name = match ($shipping_method) {
                'export_orders_711' => '7-11',
                'export_orders_familymart' => '全家',
                'export_orders_hct_remit' => '新竹貨運(匯款)',
                'export_orders_hct_cash' => '新竹貨運(到付)',
                default => '未知格式'
            };

            $order->add_order_note('已匯出為 ' . $method_name . ' 格式 - ' . current_time('mysql'));
            $order->update_meta_data('_last_exported_date', current_time('mysql'));
            $order->save();

            $recipient_name = $order->get_shipping_last_name() . $order->get_shipping_first_name();
            $recipient_phone = $order->get_shipping_phone();
            $store_id = $order->get_meta('_shipping_cvs_store_ID');
            $address = $order->get_shipping_state() . $order->get_shipping_city() . $order->get_shipping_address_1();
            $product = $products[array_rand($products)];
            $temperatureMeta = $order->get_meta('temperature-layer');
            $temperatureList = is_array($temperatureMeta) ? $temperatureMeta : [$temperatureMeta];
            $temperature = in_array('frozen', $temperatureList) ? '冷凍' : '常溫';
            $total = ($order->get_total() - $order->get_total_refunded()) - $order->get_shipping_total();
            $shipping = $order->get_shipping_total();

            $rowData = match ($shipping_method) {
                'export_orders_711' => [$recipient_name, $recipient_phone, $store_id, $temperature, $product, $total, $shipping],
                'export_orders_familymart' => [$recipient_name, $recipient_phone, $store_id, $total, $shipping, $product, $temperature],
                'export_orders_hct_remit' => ["", "SS$order_id", $recipient_name, $address, $recipient_phone, $product, "", "1", "3", "0", "", "2"],
                'export_orders_hct_cash' => ["", "SS$order_id", $recipient_name, $address, $recipient_phone, $product, "", "1", "3", ($total + $shipping), "", "2"],
                default => [],
            };

            $sheet->fromArray($rowData, null, "A{$row}");
            $row++;
        }

        // 修改檔案格式設定
        $extension = ($shipping_method === 'export_orders_711') ? 'xlsm' : 'xls'; // 修改副檔名
        $writer = ($shipping_method === 'export_orders_711') 
            ? new Xlsx($spreadsheet)
            : new \PhpOffice\PhpSpreadsheet\Writer\Xls($spreadsheet);

        // 在設定 header 前加入檔名生成邏輯
        $method_name = match ($shipping_method) {
            'export_orders_711' => '7-11',
            'export_orders_familymart' => '全家',
            'export_orders_hct_remit' => '新竹貨運(匯款)',
            'export_orders_hct_cash' => '新竹貨運(到付)',
            default => '未知格式'
        };

        $filename = sprintf(
            "%s_訂單匯出_%s.%s",
            $method_name,
            date('Ymd_His'),
            $extension
        );

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');

        $writer->save('php://output');
    }
}