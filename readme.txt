=== Fincontrol for WooCommerce ===
Contributors: fincontrol
Tags: accounting, bulgaria, invoices, vat, bookkeeping
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatic bookkeeping of your WooCommerce sales in Fincontrol - accounting software for Bulgarian companies.

== Description ==

Fincontrol is accounting software for companies in Bulgaria. This plugin connects your WooCommerce store to your Fincontrol account. After that, every night Fincontrol takes the paid orders and books them on its own:

* an invoice for every paid order, with the order number (and, for card payments, the transaction and the QR code under Art. 52o of Ordinance N-18);
* a credit note for every refund;
* payment fees as expenses and payouts to your bank - without double entries when you upload the bank statement;
* the sales go into the VAT ledgers (for VAT registered companies) and into the monthly e-shop audit file for the NRA.

It works next to the plugins that issue sales documents in the store (for example Bulgarisation for WooCommerce): they handle the documents for the buyer, Fincontrol handles the accounting.

= What you need =

* A Fincontrol account with a plan and the "Connected shop" add-on (from 9 EUR per month). Prices: https://fincontrol.bg
* Your store must use HTTPS.

= How the connection works =

The plugin adds a page under WooCommerce - Fincontrol with a "Connect to Fincontrol" button. The button opens Fincontrol, where you log in. From there WooCommerce's own approval screen opens in your store. Only after you click "Approve" does WooCommerce create a REST API key with **read** permission and send it to Fincontrol. With this key Fincontrol can read orders and refunds - it cannot change anything in your store.

To disconnect, delete the key "Fincontrol" in WooCommerce - Settings - Advanced - REST API, or remove the connection in Fincontrol.

== External services ==

This plugin is an interface to Fincontrol (https://fincontrol.bg), a paid accounting service run by Fincontrol EOOD, Bulgaria.

The plugin itself does not send any data and makes no requests to external servers. When you click "Connect to Fincontrol", your browser opens https://app.fincontrol.bg/woo/connect with the address of your store. After you approve the connection in WooCommerce, Fincontrol reads, once per night, through the WooCommerce REST API: orders (number, date, status, amounts, line items, shipping and fees, payment method and transaction ID, billing name, company, address and e-mail of the buyer) and refunds. This data is used only to keep the accounting of your company.

* Terms of use: https://fincontrol.bg/en/terms
* Privacy policy: https://fincontrol.bg/en/privacy

== Installation ==

1. Install and activate the plugin (WooCommerce must be active).
2. Go to WooCommerce - Fincontrol and click "Connect to Fincontrol".
3. Log in to Fincontrol and, in "Connected shop", click "Connect".
4. In your store, click "Approve".

== Frequently Asked Questions ==

= Can Fincontrol change my orders or products? =

No. The key that WooCommerce creates has read permission only.

= Do I need an accountant? =

No. You can keep your books yourself in Fincontrol, or choose the plan where Fincontrol's accountants do it for you.

= Is it only for Bulgaria? =

Yes. Fincontrol keeps accounts under Bulgarian law, and the store must sell in EUR.

== Changelog ==

= 1.0.0 =
* First version: one-click connection of the store to Fincontrol.
