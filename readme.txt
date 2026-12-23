=== Melazhari Popup for Contact Form 7 ===
Contributors: melazhari
Tags: contact form 7, popup, form message, modal, thank you
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Shows a popup with your own message after a Contact Form 7 form is submitted.

== Description ==

The default confirmation of Contact Form 7 is a small line under the form that visitors can miss. This plugin shows your message in a clear popup instead.

* Turn the popup on or off for each form
* Set the title and message for success and for errors, and the button text
* Animated success and error icons
* Closes with the button, the cross, the Escape key or a click outside
* Works with the keyboard and with screen readers, and respects reduced motion
* Texts can be translated with WPML and Polylang
* Loads nothing on your site while no form uses a popup

This plugin needs [Contact Form 7](https://wordpress.org/plugins/contact-form-7/). It is an independent add-on, not affiliated with or endorsed by the authors of Contact Form 7.

= Author =

This plugin is made by [Mohamed Elazhari](https://melazhari.com). The source code is on [GitHub](https://github.com/Melazhari1/cf7-popup).

== Installation ==

1. Install and activate Contact Form 7.
2. In the admin, go to Plugins > Add New Plugin and search for "Melazhari Popup for Contact Form 7", or upload the plugin folder to `/wp-content/plugins/`.
3. Activate the plugin.
4. Open Form Popup in the admin menu, turn on the popup for a form, write your messages and save.

== Frequently Asked Questions ==

= When does the error message show? =

When a field is missing or wrong, when the submission is taken for spam, and when the email cannot be sent. The messages under each field stay visible.

= What happens if I leave a message empty? =

No popup shows for that case, and the visitor sees the normal Contact Form 7 message.

= Can I use HTML in the messages? =

Yes, the same HTML that is allowed in posts, such as links, bold text and images.

= How do I translate the texts? =

Save the settings once. With WPML, open the String Translation screen. With Polylang, open Languages > Translations. Then look for "CF7 Popup".

= Does it collect any data? =

No. It stores one option in your database, the popup settings. It does not read or store what visitors send.

== Screenshots ==

1. The success popup.
2. The error popup, when a field is missing.
3. The settings page: one card for each form.
4. The popup on a phone.

== Changelog ==

= 1.1.0 =
* The plugin, formerly CF7 Popup, is now called Melazhari Popup for Contact Form 7.
* New: redesigned popup and settings page.
* New: the popup works with the keyboard and with screen readers.
* New: a separate title for the error popup.
* New: Settings link in the Plugins screen.
* New: the plugin's data is removed when you delete it.
* Improved: styles and scripts load only when a form uses a popup.
* Fixed: texts were missing from the Polylang translations screen.
* Fixed: the status in the settings page switched to French.
* Fixed: a default form message could stay hidden when no popup replaced it.
* Fixed: no confirmation was shown after saving the settings.

= 1.0 =
* First version.

== Upgrade Notice ==

= 1.1.0 =
New design, keyboard support and several fixes. Your current settings are kept.
