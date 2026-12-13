# BoAZ dashboard

A small WordPress plugin that makes the dashboard easier to use, especially on a phone.

- **No more mystery icons.** When the sidebar is collapsed, every icon has its name below it, including icons added by other plugins.
- **One-handed phone use.** On screens up to 782px wide, the toolbar moves to the bottom edge, with smaller icons and a short label under each one. Submenus open upward. The toolbar works the same way on your public pages while you're signed in.
- **Automatic dark mode.** The dashboard follows your device's light or dark setting. Photos, videos and button links (`class="btn"`) keep their real colors, in the editors too.

It doesn't edit any WordPress files, so updates can't overwrite it. Visitors who aren't signed in never load any of it. Deactivate it to get the normal dashboard back.

## Screenshots

**On a computer, in dark mode.** The collapsed sidebar has a name under every icon.

![WordPress dashboard in dark mode, with a name under each icon in the collapsed sidebar](screenshots/desktop-dark.png)

**On a phone.** The toolbar is at the bottom edge, with a label under each icon.

<img src="screenshots/phone.png" width="375" alt="WordPress dashboard at phone width, with the labeled toolbar at the bottom of the screen">

**The settings, on your profile page.**

![Profile page with the two BoAZ dashboard checkboxes, for labels and for dark mode](screenshots/profile-settings.png)

## Install

1. On this page, choose **Code > Download ZIP**.
2. In WordPress, go to **Plugins > Add Plugin > Upload Plugin** and choose the ZIP file.
3. Activate **BoAZ dashboard**.

Needs WordPress 7.0 and PHP 8.1 or newer. It doesn't update itself; to update, upload the new ZIP and let WordPress replace the old copy.

## Settings

Each user has two checkboxes on their profile page (**Users > Profile**), both on to start with:

- labels under the icons, and the toolbar at the bottom on phones
- dark mode when the device is in dark mode

## How it works

| File | What it does |
|---|---|
| `boaz-dashboard.php` | Loads the styles, adds the toolbar labels and the profile checkboxes |
| `labels.css` | Sidebar labels and the bottom toolbar |
| `dark.css` | Dark mode, loaded only when the device asks for it |

Dark mode flips the colors of the whole page with a CSS filter, then flips photos, videos, the sidebar and the toolbar back. That covers nearly every screen, including other plugins' screens, but some colors shift a little.

## Known limits

- Tested with WordPress 7.2 in desktop Chrome, at phone and desktop widths. Not yet tested in Safari on an iPhone. The block editor has only had a quick check.
- On public pages, the toolbar can cover things a theme or plugin fixes to the bottom of the screen on phones. The Bottom Tab Bar plugin used on the author's site is handled: its bar sits just above the toolbar.
- On phones narrower than 360px, the longest labels are cut short on public pages.
- The toolbar has hand-picked short labels for WordPress, Yoast SEO and W3 Total Cache. Other plugins' buttons use their own text.

## License

[GPL-2.0-or-later](LICENSE)
