# Complete Controller — HOA Bookkeeping Landing Page

[View page in your browser](https://tbmaui.github.io/cc-landing-hoa/)

Open the link above to see the styled HTML page with its bundled fonts and images. No download or HTML viewer is needed.

This page is available in **WordPress and plain HTML**, built from Brittany's approved Lovable design and the reviewed cc-modern 1.3.15 theme styling.

[Download both formats from the latest release](https://github.com/tbmaui/cc-landing-hoa/releases/latest).

## Choose a format

| Option | Files | Use |
|---|---|---|
| Plain HTML | `html/index.html` and `html/page-imports/` | Upload a complete page-content document without WordPress, PHP, React or npm. |
| HTML fragment | `html/content.html` and `html/page-imports/` | Place the page under the existing site's header/footer; load its scoped CSS and JavaScript as described in `html/README.md`. |
| WordPress | Shared `cc-modern-1.3.15.zip` theme (attached to the sibling page releases) | Upload the shared theme, create a Full Width review draft and insert this page's starter. |
| Existing theme integration | `wordpress/` | Page-specific files plus shared dependency snapshots for an existing cc-modern installation. This folder alone is not an installable theme. |

The standalone HTML contains page content; it does not duplicate the site's header, footer or navigation. The CSS is scoped to the page wrapper, and every asset filename starts with `hoa-` so it can share the `/page-imports/` folder with the other page packages.

## What changed from the Lovable design

- Fonts and colours use the approved brand set (Old Standard TT and Montserrat), like the other five pages. The Lovable draft used EB Garamond and DM Sans.
- The Lovable preview header and footer are left out; the live site supplies its own.
- The site's standard consultation form (with HubSpot and UTM tracking) is added above the closing call to action. Every "Get a Free Quote" button scrolls to it, so quote requests are tracked like the other landing pages.
- FAQ structured data (FAQPage) is included for search.

All page copy, testimonials and FAQ answers are unchanged from the design. The original Lovable export is preserved under `source/reference-app/`.

## Updating and checking the page

```sh
node tools/validate-blocks.js
python -m pip install -r tools/requirements-export.txt
python tools/export_html.py
python -m pip install -r tools/requirements-check.txt
python tools/check-delivery.py --repo .
```

The WordPress pattern passes block validation and PHP syntax checks. It has not yet been opened in a live WordPress editor. HTML layout checks cover 390, 768, 1024, 1440 and 1920px, with no horizontal overflow, broken images or font leaks into the host page. No test leads were sent.

See `html/README.md` for asset paths and embedding. Follow `WRITING-STYLE.md` for copy changes.
