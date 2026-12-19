=== WP All Import - Order Import for WooCommerce ===
Contributors: soflyy, wpallimport
Tags: woocommerce, orders, import, csv, xml
Requires at least: 5.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Drag & drop to import WooCommerce orders from any CSV, XML, or Excel file. Move your order history to a new store or bulk edit the orders you have.

== Description ==

Import WooCommerce orders from CSV, Excel, or XML files with Order Import for WooCommerce, the order add-on for [WP All Import](https://wordpress.org/plugins/wp-all-import/).

Moving to a new store? Bring your order history with you, from another WooCommerce site, another platform, an ERP, a marketplace, or a plain spreadsheet.

Use our Drag & Drop interface to map the data in your file to the order fields. Your file can have any layout and any column names.

Link each order to the customer who placed it and each line item to a product in your store.

Need to fix a batch of orders? Export them with [WP All Export](https://wordpress.org/plugins/wp-all-export/), edit them in a spreadsheet, and import the changes back.

Importing old orders won't send your customers a pile of emails. Those are turned off by default.

**[Click here to try WP All Import right now](https://www.wpallimport.com/try/).**

[youtube https://www.youtube.com/watch?v=6E3vJcwsL9k]

= Import WooCommerce Orders from CSV, Excel, and XML =

The left side of the plugin looks just like the WooCommerce order editor, and the right side displays the data from your CSV, XML, or Excel file.

**Drag & drop the data from your file into the WooCommerce order fields to import it.**

There are no rules about how your file has to be organized. Keep the column names your old system gave you, or upload its XML as it is. WP All Import reads files of any structure.

Big files are fine too. WP All Import splits them into chunks, so a long order history can be imported on ordinary hosting.

Orders with several products work too. The items can share one column or sit in separate XML elements.

= Migrate WooCommerce Orders to a New Store =

Most order imports start with a move. You are setting up a new WooCommerce site, or leaving another platform behind, and the orders have to come along.

The trick is to do it in the right order. Import your products and customers first, then your orders.

That way each order can be matched to an existing customer by username, email address, user ID, or a custom field. Each line item can be linked to a product by its ID, SKU, or title.

Our plugin doesn't create customer accounts. When a customer isn't in your store, you decide what happens to the order: import it as a guest order or skip it. Guest orders keep the billing name, company, address, email, and phone from your file.

Everything else on the order comes across too: the status, dates, customer note, payment method and transaction ID, shipping address, line items, shipping, coupons, fees, taxes, and the order total. Dates can be in almost any format your old system used.

= Bulk Edit Your WooCommerce Orders =

Sooner or later, a group of orders will need fixing. Maybe they were given the wrong status, or a payment method was recorded under the wrong name.

Editing them one at a time in WooCommerce is slow. It is much faster to export the orders with [WP All Export](https://wordpress.org/plugins/wp-all-export/) and its [Order Export add-on](https://wordpress.org/plugins/order-export-for-woocommerce/), make your changes in a spreadsheet, and import the file back.

When you import it, match the rows in your file to the orders already in your store by order ID or a custom field. Running the same import again later updates the orders it created.

You choose exactly what gets updated. Update the order status and leave the addresses, items, and totals alone, or update everything. It's up to you.

= Import Old Orders Without Emailing Your Customers =

WooCommerce emails your customers when an order is marked processing or completed. That's what you want for a new sale. It is not what you want for an order from three years ago.

So during an import, those emails are turned off by default. The notes WooCommerce adds to an order each time its status changes are off by default too.

If you do want either of them for a particular import, you can turn it back on.

= Import Orders from a URL or on a Schedule =

If another system keeps adding to your order file, uploading it by hand every week gets old quickly.

WP All Import Pro can download your file from a URL or FTP, including Google Sheets, and run the import on a schedule. The free edition of WP All Import imports files that you upload.

= Free Version of Order Import for WooCommerce =

With the free version of Order Import for WooCommerce, you can:

* Import orders from CSV, XML, and Excel files using the free or paid edition of WP All Import

* Import order status, dates, customer notes, and payment details

* Assign orders to existing customers, or import them as guest orders

* Import billing and shipping addresses

* Import line items, shipping, coupons, fees, taxes, and order totals

* Update orders you have already imported, and choose which data to update

* Import orders without sending emails to your customers

* Import into stores that use High-Performance Order Storage (HPOS) or legacy order storage

= WooCommerce Import Add-On Pro =

With WooCommerce Import Add-On Pro, you get all the free features plus:

* Import refunds

* Import order notes

* Get premium technical support (see below)

WP All Import Pro adds a few more things on top: importing files from a URL or FTP, including Google Sheets, scheduled imports, and custom PHP functions to change your data as it is imported.

**[Upgrade to a WP All Import package that includes WooCommerce Import Add-On Pro.](https://www.wpallimport.com/pricing/?utm_source=wpallimport-order-import-free&utm_medium=readme&utm_campaign=order-import)**

= Premium Support =

You can submit the [support form on our website](https://www.wpallimport.com/support/). While we try to assist users of our free plugins, support is not guaranteed and depends on our capacity. WP All Import packages that include WooCommerce Import Add-On Pro come with premium support.

= Related Plugins =

[Import any XML, CSV, or Excel file to WordPress](https://wordpress.org/plugins/wp-all-import/)

[Import Products from any XML or CSV to WooCommerce](https://wordpress.org/plugins/woocommerce-xml-csv-product-import/)

[Export Orders to CSV/XML for WooCommerce](https://wordpress.org/plugins/order-export-for-woocommerce/)

[Export any WordPress data to CSV, Excel, or XML](https://wordpress.org/plugins/wp-all-export/)

[Import WordPress users from XML, CSV, or Excel](https://wordpress.org/plugins/wpallimport-user-import/)

= Related Tutorials =

[How to Import WooCommerce Orders](https://www.wpallimport.com/documentation/how-to-import-woocommerce-orders/)

[How to Import WooCommerce Customers](https://www.wpallimport.com/documentation/how-to-import-woocommerce-customers/)

[How to Export WooCommerce Orders to CSV, Excel, or XML](https://www.wpallimport.com/documentation/how-to-export-woocommerce-orders-to-csv-or-xml/)

== Installation ==

1. Install and activate [WooCommerce](https://wordpress.org/plugins/woocommerce/).
2. Install and activate [WP All Import](https://wordpress.org/plugins/wp-all-import/) 4.2.0 or later, or WP All Import Pro 6.1.0 or later.
3. Install and activate this plugin.
4. Create a new import with WP All Import and choose WooCommerce Orders as the import type.

== Frequently Asked Questions ==

= Does this work with the free version of WP All Import? =

Yes. It works with WP All Import 4.2.0 or later, and with WP All Import Pro 6.1.0 or later. If your version is older, the plugin shows a notice asking you to update WP All Import.

= Does this create customer accounts? =

No. Each order is either assigned to a customer who already has an account in your store, or imported as a guest order. If you want orders linked to accounts, import your customers first, then your orders.

= Will imports saved with WooCommerce Import Add-On Pro 4.x keep their settings? =

Yes. Saved order imports keep their settings, and their refund and note settings stay saved even when only this plugin is active.

= I already use WooCommerce Import Add-On Pro. Do I need this plugin? =

Yes, from version 5.0.0. WooCommerce Import Add-On Pro 5.0.0 and later uses this plugin to import orders and installs it for you. Version 4.x imports orders on its own, and this plugin leaves order imports to it.

== Changelog ==

= 1.0.0 =
* Initial release
