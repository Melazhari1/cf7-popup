# Melazhari Popup for Contact Form 7

![Melazhari Popup for Contact Form 7](.wordpress-org/banner-1544x500.png)

A WordPress plugin that shows a popup with your own message after a [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) form is submitted.

| Success | Error |
|---|---|
| ![Success popup](.wordpress-org/screenshot-1.png) | ![Error popup](.wordpress-org/screenshot-2.png) |

## Features

- Turn the popup on or off for each form
- Set the title and message for success and for errors, and the button text
- Closes with the button, the cross, the Escape key or a click outside
- Works with the keyboard and with screen readers, and respects reduced motion
- Texts can be translated with WPML and Polylang
- Loads nothing while no form uses a popup

![Settings page](.wordpress-org/screenshot-3.png)

## Installation

1. Install and activate Contact Form 7.
2. Download this repository into `wp-content/plugins/melazhari-popup-for-contact-form-7`.
3. Activate **Melazhari Popup for Contact Form 7** in the Plugins screen.
4. Open **Form Popup** in the admin menu, turn on the popup for a form, write your messages and save.

Requires WordPress 6.0 and PHP 7.4 or later.

## Repository

| Path | Content |
|---|---|
| `melazhari-popup-for-contact-form-7.php` | The plugin |
| `assets/` | Styles and scripts of the popup and of the settings page |
| `uninstall.php` | Removes the saved option when the plugin is deleted |
| `readme.txt` | Text of the WordPress.org page, with the changelog |
| `.wordpress-org/` | Icon, banner and screenshots of the WordPress.org page |

To build the zip for WordPress.org: `git archive --prefix=melazhari-popup-for-contact-form-7/ -o melazhari-popup-for-contact-form-7.zip HEAD`

## Author

**Mohamed Elazhari**, [melazhari.com](https://melazhari.com)

This is an independent add-on, not affiliated with the authors of Contact Form 7.

## License

[GPL v2 or later](LICENSE)
