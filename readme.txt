=== Guidami – Accessibility Widget & Toolbar for WCAG ===
Contributors: guidami
Tags: accessibility, accessibility widget, accessibility toolbar, wcag, ada
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Free accessibility widget and toolbar for WordPress: text size, contrast, dyslexia font, reading guide, color filters. WCAG scans and AI fixes.

== Description ==

**Guidami** adds an accessibility widget and toolbar to your WordPress site, so every visitor can adjust your pages to how they read and see. Text size, contrast, dyslexia-friendly fonts, reading guides, color blindness filters and stopping animations are one click away, on every page, without changing your theme.

The widget is free and goes live in about a minute. When you want to go further, the Guidami dashboard scans your site against WCAG 2.2, suggests AI-powered fixes and tracks your progress.

= An accessibility menu your visitors can use =

Visitors open the accessibility button and adjust the page for themselves:

* **Text:** text size, letter spacing, line height, text alignment, dyslexia-friendly font, magnifier, reading mask and reading guide.
* **Colors:** contrast modes, dark mode, saturation, color blindness filters, blue light filter and smart contrast.
* **Navigation:** highlight headings and links, larger cursor, navigation help, tooltips and descriptions.
* **Calm reading:** stop animations, hide images, mute sounds and slide control.
* **Reset:** one button brings the page back to its original look.

= WCAG scanning and AI-powered fixes =

Your WordPress site is connected to a Guidami dashboard, where you can:

* Scan your pages for accessibility issues with automated, Lighthouse-powered WCAG checks.
* Fix common issues such as missing image alt text, ARIA labels and color contrast with AI-powered suggestions you review and approve.
* Generate image descriptions (alt text) in bulk.
* Monitor pages over time and see your accessibility score improve.
* Download audit reports that support your WCAG 2.2, ADA and EAA documentation.

Scanning, AI fixes, image descriptions, monitoring and reports are part of the paid Guidami plans.

= Built for WordPress =

* **One-minute setup:** enter your e-mail and a 6-digit code, or paste the embed code from your Guidami dashboard. No password or credit card needed.
* **Lightweight:** one small script, loaded asynchronously from Guidami so it does not hold up your pages.
* **Works with caching and optimization plugins:** the plugin purges common page caches after connecting and keeps WP Rocket, LiteSpeed Cache, Autoptimize, SiteGround Optimizer and Cloudflare Rocket Loader from delaying the widget.
* **Checks itself:** after connecting, the plugin loads your home page and confirms that the widget really appears.
* **Already using Guidami?** If the Guidami code is in your theme, the plugin finds it, shows its status and can take it over for you.
* **Any theme, any builder:** the widget is added through WordPress itself, so it works with block themes, classic themes and page builders.

= Free plan =

The Guidami Free plan includes the accessibility widget on one website for up to 1,000 page views a month. Paid plans add more websites and page views, WCAG scanning, AI-powered fixes, image descriptions and page monitoring. See [Guidami pricing](https://guidami.io/pricing).

= Accessibility and the law =

Guidami helps you find and reduce barriers on your site and track your progress toward WCAG 2.2. A widget alone does not make a website conform to WCAG, the ADA, the EAA or any other law or standard.

= Getting started =

1. Install and activate the plugin, then open **Guidami** in your WordPress menu.
2. Enter your e-mail address and press **Send code**.
3. Type the 6-digit code from the e-mail. A free Guidami account is created (or the site is added to your existing account) and the widget goes live on every page.

Already added this site in your Guidami dashboard? Open **Already copied the code from your Guidami dashboard?**, paste the embed code and press **Connect with this code**.

The widget's appearance, position and features are managed in your Guidami dashboard. Use **Guidami dashboard** on the plugin screen to open it.

== External services ==

This plugin connects to the Guidami service operated by Berkut Teknoloji.

* **Setup with your e-mail** (only when you use it): the plugin sends your e-mail address, your first and last name from your WordPress profile, the site title, the site address, the WordPress language, the WordPress version and the plugin version to Guidami (apim.berkut.tr). To prove the request comes from this site, Guidami then calls a short-lived endpoint on your site (/wp-json/guidami/v1/verify), which answers only for 10 minutes after the request. When you enter the code, the same site details and the code are sent again. Guidami e-mails you the code and creates or updates your account and site.
* **Setup with an embed code:** nothing is sent. The code is checked and stored only in your WordPress database.
* **On every front-end page view** (after connecting): visitors' browsers load the widget script from Guidami's servers (apim.berkut.tr), which receive the visitor's IP address, user agent and page URL as part of the request.

To check that the widget appears, the plugin loads your own home page from your server.

* Terms of Service: https://guidami.io/terms-of-service
* Privacy Policy: https://guidami.io/privacy-policy

== Frequently Asked Questions ==

= Is the accessibility widget free? =

Yes. The Guidami Free plan includes the widget on one website for up to 1,000 page views a month. Paid plans add more page views and websites, plus WCAG scanning, AI-powered fixes and monitoring.

= Does Guidami make my site WCAG, ADA or EAA compliant? =

No tool can guarantee that on its own. Guidami helps visitors adjust your pages and helps you find and fix accessibility issues, and its reports support your WCAG 2.2, ADA and EAA documentation. Conformance also depends on your content, theme and design.

= Does Guidami help with the European Accessibility Act (EAA)? =

The European Accessibility Act has applied to many products and services sold in the EU since 28 June 2025. Its technical standard, EN 301 549, builds on WCAG. Guidami helps you find and fix WCAG issues, track your progress and keep audit reports for your documentation. Meeting the EAA also depends on your content, design and processes, so Guidami supports that work rather than guaranteeing it.

= Will the widget slow down my site? =

The widget is a single script loaded asynchronously, so your page content does not wait for it. The plugin also tells common optimization plugins not to delay or combine it.

= Does it work with my theme or page builder? =

Yes. The widget is added through the standard WordPress script system, so it works with block themes, classic themes and page builders.

= Where do I change the widget's colors, position or features? =

In your Guidami dashboard. Use the **Guidami dashboard** link on the plugin screen.

= Can I use Guidami on more than one site? =

Yes. Install the plugin on each site and connect it with the same e-mail address. Each site is added to your Guidami account, within your plan's website limit.

= I connected but don't see the widget. =

Your page cache probably still serves the old page. Press **Purge cache and test again** on the plugin screen. On WordPress.com, edge caching cannot be purged by plugins; save any page or wait a few minutes.

= What happens when I deactivate or delete the plugin? =

The widget disappears from your site and the plugin purges common page caches. Deleting the plugin also removes its settings. Your site stays in your Guidami account, so you can connect it again later.

== Screenshots ==

1. The Guidami accessibility menu on a website: visitors adjust text, spacing, colors and reading aids.
2. Setup with your e-mail: enter your address and Guidami sends you a 6-digit code.
3. Enter the code to put the widget live. No password or credit card needed.
4. Status screen: the plugin checks that the widget appears on your home page and links to your Guidami dashboard.
5. Already have a Guidami account? Paste the embed code from your dashboard instead.

== Changelog ==

= 1.0.5 =
* New plugin name and description that say what the plugin does: an accessibility widget and toolbar.
* New FAQ about the European Accessibility Act (EAA).

= 1.0.4 =
* Clearer plugin description and more answers in the FAQ.

= 1.0.3 =
* Fix: the embed code field starts empty and shows its hint text.

= 1.0.2 =
* The widget script is always added through the WordPress script queue, also on themes without wp_head().
* Translations are delivered by translate.wordpress.org.

= 1.0.1 =
* Tested with WordPress 7.2.

= 1.0.0 =
* First release.
* Setup with your e-mail and a 6-digit code: creates a free Guidami account or adds the site to your existing one.
* Setup with the embed code from your Guidami dashboard, or adopt the code already in your theme.
* Progress screen while the site is being connected.
* Clearer error messages when Guidami cannot be reached.
