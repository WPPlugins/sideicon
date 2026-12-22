=== Sideicon - Add Icons to Button Blocks ===
Contributors: mykytadudariev, measuredcode
Tags: button icon, icon button, button block, icons, social icons
Requires at least: 7.1
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Button icon for the core Button block: icons for button blocks before or after the text, or an icon button, with no front-end JavaScript.

== Description ==

Sideicon adds a button icon to the core Button block. Select a button, press **Icon** in its toolbar and pick an icon: it shows before the text, after the text, or alone as an icon button. The icons for button blocks come from the WordPress icon library, so there is no icon font to load and no extra block to insert.

WordPress has no setting for this: a Button block holds only text. Sideicon adds the setting to the buttons you already use, in the editor and on the site.

**How to use it**

* **Choose an icon.** Select a Button block and press **Icon** in the block toolbar, or **Add icon** under **Icon** in the block settings. Search by name and pick an icon from the list.
* **Pick the position.** Under **Icon** in the block settings, choose **Before text**, **After text** or **Icon only**.
* **Change or remove it.** The Icon panel shows the chosen icon with **Change** and **Remove**.

**Which icons**

* The WordPress icon collection: arrows, calendar, cart, download, envelope, search, share, star and more.
* The Sideicon collection: phone, play, pause, lock, close, link and globe, plus single-color logos of WhatsApp, Telegram, Instagram, Facebook, YouTube, TikTok, LinkedIn and X for social buttons.
* Any collection your theme or another plugin registers through the WordPress Icon API appears in the same list.

**What visitors get**

* The icon takes the button's font size and text color, including hover colors, so it matches the button in every style.
* Screen readers announce the button text and skip the icon. An icon-only button keeps its text in the page, visually hidden, so it is still announced, and the editor asks for text when it is empty.
* The icon is a plain SVG added on the server: it works with JavaScript turned off.

**Lightweight and safe to remove**

Sideicon loads one small stylesheet only on pages that show a button with an icon, and no JavaScript on the front end. It stores no settings, creates no tables and connects to no external service. The icon setting lives in the block's attributes, so deactivating or deleting the plugin leaves every button valid, with its text visible.

== Installation ==

1. Install Sideicon through the Plugins screen, or upload it to `/wp-content/plugins/`, and activate it.
2. Edit a post, page or template, select a Button block and press **Icon** in its toolbar.

== Frequently Asked Questions ==

= Which icons can I use? =

Every icon the site registers through the WordPress Icon API: the WordPress collection, the Sideicon collection, and collections from your theme or other plugins. The picker groups them by collection.

= Can I add my own icons? =

Yes, a theme or plugin can register its own collection, for example in a theme's `functions.php`:

`add_action( 'init', function () { wp_register_icon_collection( 'my-theme', array( 'label' => 'My Theme' ) ); wp_register_icon( 'my-theme/leaf', array( 'label' => 'Leaf', 'file_path' => get_theme_file_path( 'icons/leaf.svg' ) ) ); } );`

The icons then appear in the picker. Draw them with filled shapes on a 24 by 24 grid: WordPress 7.1 removes stroke settings from registered icons, so outline-only icons render as solid shapes there.

= Why is my icon-only button wider than it is tall? =

It keeps the padding your theme gives every button, which is usually wider at the sides. To make it square, set the same horizontal and vertical padding under **Dimensions** in the button's **Styles** tab.

= What happens if an icon is no longer available? =

If you switch to a theme that lacks a collection you used, the button shows its text without an icon, even if it was icon-only. The Icon panel says the icon is not available and offers to choose another or remove it.

= What happens to my content if I deactivate or delete Sideicon? =

Nothing breaks. The buttons open in the editor without "unexpected or invalid content" warnings and show on your site with their text, just without icons. Sideicon stores nothing outside the blocks. If you activate it again, the icons come back, unless you saved the post in the meantime: the editor then drops the icon settings it no longer knows.

= Why does it need WordPress 7.1? =

WordPress 7.1 is the first version with the public Icon API that Sideicon reads its icons from. On an older version it does not activate and names the version it needs.

= Does it add JavaScript to my site? =

Only in the block editor. On the front end the icon is a plain SVG with a few lines of CSS.

= Where do the icons come from? =

The brand logos are copied from the Social Icons block of WordPress, and lock, close, link and globe from the WordPress icon library (`@wordpress/icons` 10.0.0), all under GPLv2 or later. Phone, play and pause were drawn for Sideicon. WhatsApp, Telegram, Instagram, Facebook, YouTube, TikTok, LinkedIn and X are trademarks of their owners; Sideicon is not affiliated with or endorsed by them.

== Screenshots ==

1. The icon picker opened from the button toolbar, and the Icon panel with the chosen icon and its position.
2. Buttons on the front end with icons before and after the text, a call button and icon-only social buttons.

== Changelog ==

= 1.0.0 =
* Initial release.
