# Tab to accordion

Tabs on wide screens that become an accordion on small screens. The open item stays open when the screen size changes.

**File:** `ui-ux-components/tab-to-accordion.html`

Use [Tabbing](tabbing.md) instead if you want tabs on every screen size.

## How to use

1. Copy the CSS and both scripts (`core`, then `tab-accordion`) once per page. If the page already has `core`, don't add it again.
2. Paste the `.wd-tab-accordion` block as many times as you need.
3. Write each title followed by its panel.

You don't need any buttons or IDs: the script creates them.

## Example

```html
<div class="wd-tab-accordion" data-label="Product information">
  <h2 class="wd-tab-accordion-title">Overview</h2>
  <div class="wd-tab-accordion-panel">
    <p>General information about the product.</p>
  </div>

  <h2 class="wd-tab-accordion-title">Delivery</h2>
  <div class="wd-tab-accordion-panel">
    <p>Delivery takes 5 to 7 days.</p>
  </div>
</div>
```

## Options

| Option | Effect |
|---|---|
| `data-label="Product information"` | Name of the tab group for screen readers. Always add it |
| `data-tabs-from="992"` | Screen width in pixels where tabs start, default `768` |
| `data-start="2"` | Opens the second item first |
| `wd.init(element)` | Starts components added to the page later, for example by AJAX |
| `--wd-accent` | Colour of the selected tab and focus outline, shared by all components. Set it on `:root` |

As an accordion, one item is open at a time, and it can be closed. As tabs, one is always open.

## Accessibility

- Give each block on a page its own `data-label`.
- Change `h2` to the heading level that fits your page.
- Put only text or simple inline tags in a title. It becomes a button, so it can't contain a link.
- As tabs: Left and Right arrows, Home and End change tabs. As an accordion: Enter or Space opens and closes an item.
- Without JavaScript, the titles are normal headings and all content is visible.

## Problems

If the number of titles and panels differs, the component doesn't start, all panels show, and the browser console shows a warning.
