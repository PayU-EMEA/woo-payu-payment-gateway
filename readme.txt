=== PayU GPO Payment for WooCommerce ===
Contributors: payusa
Tags: PayU, payment, payment gateway, płatności, credit card
Requires at least: 5.0
Tested up to: 7.2
Stable tag: 2.12.4
Requires PHP: 7.4
License: Apache License 2.0

PayU fast online payments for WooCommerce. Banks, BLIK, credit or debit cards, Installments, Apple Pay, Google Pay.

== Description ==
**PayU payment module for WooCommerce**

The plugin offers the following payment methods:

* PayU - standard - payer will be redirected to PayU's hosted payment page where any available payment type configured on your POS can be chosen
* PayU - bank list - payment type list will be displayed, depending on chosen type the payer will be either redirected directly to the bank or to PayU's hosted payment page
* PayU - payment card - payer will be redirected to PayU's hosted card form where credit, debit or prepaid card data can be securely entered
* PayU - secure form - a secure form collecting credit, debit or prepaid card data will be displayed
* PayU - Blik - payer will be redirected to Blik's page
* PayU - Google Pay - payer can use their saved cards in Google Pay wallet directly on the checkout page
* PayU - Apple Pay - payer can use their saved cards in Apple Pay wallet directly on the checkout page
* PayU - installments - payer will be redirected to installment payment form
* PayU - Klarna - payer will be redirected to Klarna payment form
* PayU - PayPo - payer will be redirected to PayPo payment form
* PayU - Twisto - payer will be redirected to Twisto payment form
* PayU - Twisto pay in 3 - payer will be redirected to Twisto pay in 3 payment form
* PayU - PragmaPay - payer will be redirected to PragmaPay payment form (only for business clients)

Detailed information about each method and its configuration [can be found here](https://github.com/PayU-EMEA/woo-payu-payment-gateway).

== Installation ==
If you have any questions or would like to raise an issue please contact [our technical support](https://polandeng.support.payu.com/s/?language=en_US).

= Minimum Requirements =
PayU merchant account - if you do not have an account you can [**register a production account**](https://poland.payu.com/commercial-offer/) or [**register a sandbox account**](https://registration-merch-prod.snd.payu.com/boarding/#/registerSandbox/?lang=en)

**Note:** Module works only with `REST API` POS type (POS type is configured in PayU merchant panel after you register).

Following PHP libraries are required: cURL i hash.

= Automatic installation =
Use [automatic installation and activation](https://wordpress.org/support/article/managing-plugins/#automatic-plugin-installation) available in Wordpress admin panel. Module name is `PayU GPO Payment for WooCommerce`.

== Frequently Asked Questions ==

= Does this load external javascript resources ? =

Yes, it does.
* For card payment we used [PayU Secure Form](https://developers.payu.com/europe/docs/checkout/secure-form/) and for proper working it is necessary to load Secure Form JS SDK from the secure.payu.com domain. As a result, you do not need to have PCI DSS, PayU does it for you.
* For presenting credit payment options like minimal installment amount or "buy now pay later" we used [Credit Widget](https://developers.payu.com/europe/docs/payment-solutions/credit/installments/#credit-widget-installments) and plugin loads the script from the static.payu.com domain.
* For integrate with Google Pay we used [pay.js](https://pay.google.com/gp/p/js/pay.js)
* For integrate with Apple Pay we used [apple-pay-sdk.js](https://applepay.cdn-apple.com/jsapi/1.latest/apple-pay-sdk.js)

== Changelog ==
= 2.12.4 - 2026-12-17 =
* [Fix] Reveive/Discard Waiting For Confirmation orders for HPOS
* [Add] Nonce in Reveive/Discard Waiting For Confirmation orders
* [Fix] Always uses currency from order
* [Add] Check currency and amount in notification
* [Fix] Apple Pay not working when using ALTCHA plugin

= 2.12.3 - 2026-11-30 =
* [Fix] Incorrect amount in Apple Pay and Google Pay on classic checkout
* [Fix] Excessively displayed error message in some themes

= 2.12.2 - 2026-11-19 =
* [Fix] Incorrect amount in Apple Pay and Google Pay on blocks checkout

= 2.12.1 - 2026-11-17 =
* [Fix] Add order status to meta after successful status update

= 2.12.0 - 2026-11-02 =
* [Fix] Change order status for custom statuses
* [Update] Optimized loading Google Pay and Apple Pay scripts
* [Fix] Products without discount

= 2.11.0 - 2026-09-08 =
* [Add] Apple Pay as separate method
* [Fix] Total in Google Pay and repayment
* [Fix] Icons size

= 2.10.3 - 2026-09-08 =
* [Fix] Error in older WooCommerce

= 2.10.2 - 2026-09-01 =
* [Fix] Availability of methods by shipping

= 2.10.1 - 2026-04-10 =
* [Fix] Error when edit page with block editor

= 2.10.0 - 2026-03-27 =
* [Add] Google Pay as separate method

= 2.9.1 - 2026-02-05 =
* [Fix] Incorrect address when retrieving payment status
* [Fix] "Call to a member function get_total() on bool" for WooCommerce Subscriptions
* [Fix] sf-init.js loading in header

= 2.9.0 - 2025-10-13 =
* [Update] Better configuration checking

= 2.8.0 - 2025-10-06 =
* [Update] Change default order status from 'canceled` to 'failed' for 'CANCELED' payment notification
* [Add] Show info about payment on Thank You page
* [Add] 60 seconds cache for retrieve payment methods
* [Add] PragmaPay as separate method
* [Remove] Auto migration configuration from 1.X versions

= 2.7.2 - 2025-07-09 =
* [Fix] Limit widget script load

= 2.7.1 - 2025-06-23 =
* [Fix] Add missing check for payByLinks array in PayU Installments

= 2.7.0 - 2025-06-11 =
* [Add] Twisto Slice as separate method
* [Add] Support more currencies in buy now pay later payments
* [Update] New credit widget implementation, showing widget on Blocks cart and checkout
* [Update] Autofocus next field in Secure Form
* [Update] The order number is at the beginning of the description in PayU

= 2.6.1 - 2024-09-26 =
* [Fix] Not be accessed before initialization

= 2.6.0 - 2024-09-21 =
* [Add] PayU - secure form via WooCommerce Blocks

= 2.5.0 - 2024-07-23 =
* [Add] PayU - bank list via WooCommerce Blocks

[See changelog for all versions](https://raw.githubusercontent.com/PayU-EMEA/woo-payu-payment-gateway/master/changelog.txt).
