# Component status

Last compared with `details.xlsx` on 2026-12-31. The spreadsheet decides what is wanted; this file tracks progress.

**Accessible** means every check in [ACCESSIBILITY.md](ACCESSIBILITY.md) passes, including a screen reader test by a person. No component has reached that yet.

## Built

| Component | Location | Accessibility |
|---|---|---|
| Accordion, accessible | `ui-ux-components/accordion-accessible.html` ([how to use](components/accordion.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| Accordion, minimal | `ui-ux-components/accordion.html` ([how to use](components/accordion.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| Modal box | `ui-ux-components/modal.html` ([how to use](components/modal.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| Tabbing | `ui-ux-components/tabbing.html` ([how to use](components/tabbing.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| Tab to accordion | `ui-ux-components/tab-to-accordion.html` ([how to use](components/tab-to-accordion.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| Radio button | `form-component/radio.html` ([how to use](components/radio-button.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| N-level menu, with mega menu | `ui-ux-components/n-level-menu.html` ([how to use](components/n-level-menu.md)) | Agent checks pass in the browsers below; tests by a person outstanding |
| USA map | `ui-ux-components/usa-map/` ([how to use](../ui-ux-components/usa-map/README.md)) | Fails, and the demo does not load |
| Watermark | `web-components/watermark/` ([how to use](../web-components/watermark/README.md)) | Not applicable (server script) |

**Browsers tested by an agent on 2026-12-31**, on Windows: current Chrome, Firefox 162 and WebKit 27.2, and the older Chrome 101, Firefox 98 and WebKit 15.4. WebKit is the engine behind Safari, but it is not Safari itself, so real iPhone, iPad and Mac tests are still needed.

## Older components to update

These were built before some rules in [DEVELOPMENT-NOTES.md](DEVELOPMENT-NOTES.md). Update them only when the owner asks.

- **All built components with the `wd-` prefix:** no version number yet, and only the accent colour is shared. Check that the code is simple enough to edit.
- **Tab to accordion:** its script needs the simpler style most.
- **N-level menu:** the words "Menu", "Close", "Back to" and "submenu" can't be changed from the HTML.

## Known issues

**USA map**
- `test.html` shows no map, for two reasons: `mapdata.js` uses `amburl`, which is never defined, and its `div` setting is `amb_state_map` while the page has `#map`.
- `usmap-modified.js` has `ef.appendChild(e$)` commented out (line 6417). That line adds the vendor's keyboard menus for choosing a state, so without it no state can be reached by keyboard. The original `usmap.js` still has them, although its menus need accessible labels.
- The focusable map container sets `outline: none`, so its focus is invisible.
- The file header says "trial version", and `license.txt` limits trials to evaluation and prohibits modifying them. **The owner should confirm the licence before this is used on a live site.**

**Watermark**
- Every demo except `generate-nested-watermarked-image.php` processes only images directly inside `source/`. The sample images are in a dated subfolder, so those demos report 0 processed. Set `'recursive' => true` to include subfolders.

## Backlog from the spreadsheet

| Component | Category | Owner's notes |
|---|---|---|
| Marquee | UI-UX | |
| Tooltip | UI-UX | Shows HTML content, clickable links and small images |
| Range slider | UI-UX | |
| Exit intent popup | UI-UX | |
| Slider | UI-UX | Customise Slick so that it never needs updating |
| Sidebar stick | UI-UX | Theia sticky |
| Convert to WebP | Web | Script |
| Load more products | Web | Three variants: AJAX append, AJAX replace, and page reload with number pagination |
| Lazy load image | Web | Classic lazy load (swap `data-src` to `src`), `srcset`, `<picture>`, `width` and `height` attributes |
| User journey | Web | Record pages visited in session storage and include them in the form submission |
| Checkboxes | Form | |
| File uploading | Form | |
| Select dropdown | Form | |
