# Wellness @ The Clinic: WordPress theme

A custom theme for [wellnessattheclinic.com](https://wellnessattheclinic.com/) that replaces Salient and the page builders.

**Status:** not yet run on a WordPress install. Test on a staging copy before using it on the live site.

## Install (staging copy first)

1. Back up the site (files and database).
2. Upload `wellness-clinic-theme.zip` under **Appearance > Themes > Add New > Upload Theme**, then activate it.
3. Go to **Appearance > Import site content** and click **Run import**.
4. Check every page, the contact form, the reviews widget and the booking links.

The import adds new fields, assigns page templates, sets menu order and the front page. It does not change existing page content, so reactivating Salient brings the old pages back.

## Page templates

| Template | Used by |
|---|---|
| Home | Front page |
| Service category | Medical Services, Wellbeing Services |
| Service | The individual treatment pages |
| About | About page |
| Contact | Contact page |
| Policy / legal | Terms, Refund, Privacy, Disclaimer, Cookies |

## Editing

- **Page text and images:** edit the page and use the **Page content** box.
- **Phone, emails, hours, booking link, footer, booking banner:** **Appearance > Customize > Clinic details**.
- **New service:** add a page under Medical or Wellbeing Services and pick the **Service** template. It appears on the category page and in the footer service list. Add it to the header menu yourself.
- **Menus:** the import creates the header, Quicklinks and Policies menus under **Appearance > Menus**.

## Plugins

Still used: Yoast SEO, Forminator (contact form 373), Trustindex (reviews), CookieYes, Click to Chat, Site Kit.

The theme does not need Salient Core, Salient Portfolio or WPBakery. Deactivate them only after the new site has been checked.

## Note

`wellness-clinic-theme/data/content.json` is a snapshot of the live site taken on 16 December 2026. Edits made on the old site after that date are not in it.
