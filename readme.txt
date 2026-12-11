=== Custom Login Page of Your Website ===
Contributors: ermaldbilla
Tags: login, custom login, login logo, login background, login page
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.3.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Brand your WordPress login page with your own logo and a background image or gradient. Lightweight, accessible, no tracking.

== Description ==

Custom Login Page of Your Website lets you give the WordPress login screen (wp-login.php) the look of your site in a minute, from one simple settings page.

= Features =

* **Custom logo**: pick a logo from the media library. It links to your home page and uses your site title as its text alternative.
* **Background image**: pick any image from the media library. It covers the whole screen.
* **Gradient background**: choose two colors for a diagonal gradient.
* **Readable on any background**: the links under the form get a solid panel so the text stays readable.
* **One-click reset** to the default WordPress login page.

= Light and private =

* Loads one small stylesheet on the login page only, and its admin script on its own settings page only.
* No external requests, no fonts, no tracking, no ads, no database tables.
* All settings are removed when you delete the plugin.

= Accessible =

The settings page and the login styles follow WCAG 2.2 AA: every field has a label and help text, everything works with the keyboard, focus is always visible, and selections are announced to screen readers.

== Installation ==

1. In your dashboard go to **Plugins > Add New**, search for "Custom Login Page of Your Website", then click **Install Now** and **Activate**.
2. Or upload the `custom-login-page-of-your-website` folder to `/wp-content/plugins/` and activate it from the **Plugins** screen.
3. Go to **Settings > Custom Login Page**.
4. Choose a background type (None, Image or Gradient), set your logo if you want one, then click **Save Changes**.
5. Log out, or open your login page in a private window, to see the result.

== Frequently Asked Questions ==

= Can I use an image and a gradient at the same time? =

No. You choose one background type at a time, which keeps the login page clean.

= Does it change my theme or the rest of my site? =

No. The styles load only on the login screen (wp-login.php). Nothing is added to your theme or to other admin pages.

= What size should my logo be? =

The logo is shown at up to 100 × 100 pixels and keeps its proportions. A square image of at least 200 × 200 pixels looks sharp on high-resolution screens.

= What happens if I don't set a logo? =

The default WordPress logo stays in place.

= How do I go back to the default login page? =

Go to **Settings > Custom Login Page** and click **Reset settings**, or set the background type to "None" and remove the logo.

= Does the plugin collect any data? =

No. It makes no external requests and stores only its five settings in your own database.

= Does it work with multisite? =

Yes. Each site has its own settings, and deleting the plugin removes them from every site.

== Screenshots ==

1. The settings page under Settings > Custom Login Page.
2. Login page with a gradient background.
3. Login page with a background image.

== Changelog ==

= 1.3.0 =
* Compatibility: tested up to WordPress 7.2 and PHP 8.3. Requires WordPress 6.2 and PHP 7.4.
* Fix: the logo and background buttons shared one media window, so a second selection could fill the wrong field.
* Fix: the WordPress logo is no longer hidden when no custom logo is set.
* Fix: the "Upload logo" button could submit the form.
* Security: stricter sanitizing of all settings, safe CSS output of image URLs, capability check and nonce on reset, which now runs through admin-post.php.
* Accessibility: labels and descriptions on every field, gradient colors grouped in a fieldset, screen-reader announcements, focus kept on the right button, visible focus on the login page, readable links on custom backgrounds, reduced-motion support.
* Custom logo now links to your home page and uses your site title as its text.
* All text is translatable (text domain custom-login-page-of-your-website).
* Added a "Settings" link on the Plugins screen.
* Data removal moved to uninstall.php, now multisite-aware.
* Smaller package: screenshots moved out of the plugin folder.

= 1.2 =
* Added custom logo option and settings reset.

= 1.1 =
* Added gradient background option.
* Added media library integration for selecting background images.
* Improved settings interface for choosing background options.

= 1.0 =
* Initial release with custom background image option.

== Upgrade Notice ==

= 1.3.0 =
Fixes the media picker filling the wrong field, keeps the WordPress logo when no custom logo is set, and improves security and accessibility. Recommended for all users.
