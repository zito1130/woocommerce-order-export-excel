=== WooCommerce Order Export for 7-11/全家 ===
Contributors: zito
Tags: woocommerce, export, excel, orders, spreadsheet
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

將 WooCommerce 訂單匯出為 Excel XLSX 文件，支援 7-11、全家、新竹貨運格式。

== Description ==
這是一款可將 WooCommerce 訂單依據不同物流方式（7-11、全家、新竹貨運）匯出為 Excel 的插件，格式符合超商與物流匯入格式需求。

== Features ==
* 批次操作中加入匯出選項
* 自動標記訂單備註為已匯出
* 支援多種檔案格式 (XLSX/XLS)
* 7-11 匯出使用範本檔案保留原始格式
* 全家/新竹貨運自動生成完整表格
* 可依據不同物流格式切換欄位

== Installation ==
1. 將插件上傳至 `/wp-content/plugins/` 目錄
2. 建立插件目錄下的 `/assets/templates/` 資料夾
3. 將 711-export-example.xlsm 範本檔案放入上述目錄
4. 啟用插件後，前往 WooCommerce > 訂單列表，選取訂單後使用批次操作匯出

== Changelog ==
= 1.3.0 =
* 新增後台訂單列表的匯出時間欄位

= 1.2.0 =
* 新增 7-11 範本檔案支援功能
* 優化 Excel 寫入效能
* 修正新竹貨運欄位對齊問題

= 1.1.0 =
* 支援 7-11 直接使用 xlsm 範本檔案輸出
* 新增自動跳過範本檔案既有標題功能
* 調整檔案副檔名對應邏輯