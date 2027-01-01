# Anhur

Anhur is a sub-theme of W3CSS Theme (machine name `drupal8_w3css_theme`). On
wide screens it keeps the main menu visible in a fixed column at the left of the
page. On narrow screens the menu is hidden and a button in the header opens it.

- Project page: [drupal.org/project/anhur](https://www.drupal.org/project/anhur)
- Issue queue:
  [drupal.org/project/issues/anhur](https://www.drupal.org/project/issues/anhur)
- Documentation:
  [docs.flashwebcenter.com/anhur](https://docs.flashwebcenter.com/anhur)
- Live demo: [anhur.flashwebcenter.com](https://anhur.flashwebcenter.com)


## Requirements

- Drupal 11.3 or later, or Drupal 12.
- W3CSS Theme 3.0. Install it first. Anhur does not work without it, and it is
  the release that Anhur's class names and settings follow.


## Installation

1. Install W3CSS Theme 3.0 (for example `composer require drupal/d8w3css`).
1. Install Anhur into `themes/contrib`, for example
   `composer require drupal/anhur-anhur`.
1. Go to Appearance (`/admin/appearance`) and scroll to "Anhur".
1. Click "Install and set as default".

With Drush 13 (without it, use the Appearance steps above):
`drush theme:enable drupal8_w3css_theme anhur`, then
`drush config:set system.theme default anhur -y`, then `drush cr`.

Installing the theme also adds its default block placements (main menu, account
menu, search, branding, footer menu and the page blocks). Check them at
`/admin/structure/block` for the Anhur theme and move any that clash with blocks
you already have.


## What is different from W3CSS Theme

Anhur changes the page layout, the header and the menu. The content regions come
from the base theme.

- **Fixed menu column on wide screens.** The main menu and the account menu are
  placed in the "Primary Menu Vertical" region. From 993 pixels wide and up,
  they show in a column 250 pixels wide at the left, and the page content sits
  to the right of it. The menu open and close buttons are hidden, because the
  menu is always visible. The whole layout is at most 1600 pixels wide.
- **Hidden menu on narrow screens.** Below 993 pixels, the column is hidden. A
  menu button at the left of the header opens it as a side panel. The header
  sticks to the top of the window.
- **Header with three parts.** The menu button is at the left, the Site branding
  block in "Header" is centered, and the search button is at the right.
- **Search panel.** The Search block goes in the "Fixed Search Bar" region. It
  does not show on the page. The search button opens it as a full-width panel at
  the top of the window. A close button, the Escape key, or a click outside the
  panel closes it. Opening the search closes the side menu.
- **Horizontal menu is still available.** A menu block you place in "Primary
  Menu" shows as the base theme's horizontal bar below the header. Anhur places
  none there by default.
- **Footer order.** On the front page, the three footer regions show first. On
  every page, the bottom regions, the footer menu and the copyright follow, in
  one footer.
- **Colors.** The default color scheme is `w3-theme-00014` (SlateGray). Anhur
  adds a few contrast fixes for this scheme: one heading color in the page
  regions, a darker input focus border and footer text that takes the footer
  color. They apply only while this scheme is selected. If you pick another
  scheme, you get that scheme's own colors.
- **Focus.** Links, buttons and fields show a visible outline on keyboard focus.

The regions are the base theme's 22, plus "Fixed Search Bar" (23 in total).


## Configuration

Anhur has no settings of its own. It uses the settings form of W3CSS Theme: go
to `/admin/appearance/settings/anhur` to set the website width, color scheme and
region colors, fonts, social links, copyright and the rest. Anhur's own defaults
are the color scheme above and the copyright text "Copyright %year% - All Rights
Reserved". Social links are empty and turned off, and the credit link is off.

The fixed column takes 250 pixels from the page width. Long menu labels, deep
menus and a narrow website width setting leave less room for content.


## Checking that it works

1. Open the front page in a window wider than 993 pixels. The main menu shows in
   a column at the left, and the page content is to its right. There is no menu
   open button.
1. Click the search button in the header. The search panel slides down from the
   top and the cursor is in the search field. Press Escape. The panel closes.
1. Make the window narrower than 993 pixels, or use a phone. The column is gone
   and a menu button shows at the left of the header.
1. Click the menu button. The menu opens as a panel. Close it with its close
   button.
1. Scroll down on the narrow window. The header stays at the top.
1. Press the Tab key. A visible outline moves with the focus.


## CSS layers and upgrading to W3CSS Theme 3.x

The theme's stylesheet is written inside CSS layers. The layer order is owned by the W3CSS Theme (css/base/w3css-layers.css, loaded first on every page); this theme keeps no copy of it. Its rules sit in `w3css.subtheme`, which beats the W3CSS Theme's own layers whatever the selector specificity. Color values are custom properties in `w3css.tokens`, the keyboard focus ring is in `w3css.base`, and the few `!important` rules live in `w3css.locked`. Check the file with `python3 scripts/css-layers-check.py` (manifest: css-layers.json; the script is the W3CSS Theme's own copy). The library no longer depends on the deprecated `drupal8_w3css_theme/d8w3css-global-styling` alias: it uses `drupal8_w3css_theme/base-layers`. A site that overrides or extends this theme's library keeps the same library id.

## Custom CSS and JavaScript

Anhur 3.0 uses the `w3css-` class names and ids of W3CSS Theme 3.0, for example
`w3css-main-nav-vertical` and `w3css-page-wrapper`. W3.CSS library classes that
start with `w3-` are unchanged. Custom CSS or JavaScript written against the old
names must be renamed. The base theme ships a script for it and a table of old
and new names: `docs/CLASS-MIGRATION.md` in the W3CSS Theme folder.

Put your own CSS, JavaScript and templates in a sub-theme of Anhur. The folder
`anhur_subtheme` in this package is an empty starter. Copy it to
`themes/custom`, and rename the folder, its files, the library name inside them
and the name in the `.info.yml` file before you enable it.


## Helpful links

- [W3CSS Theme project page](https://www.drupal.org/project/d8w3css)
- [W3CSS Theme documentation](https://docs.flashwebcenter.com/w3css-theme)
- [Predefined color themes](https://w3css.flashwebcenter.com/w3css-theme/color-themes)
- [Anhur demo site](https://anhur.flashwebcenter.com/)
- [Anhur issue queue](https://www.drupal.org/project/issues/anhur)
