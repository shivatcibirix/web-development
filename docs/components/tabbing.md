# Tabbing

Shows one panel of content at a time. Tabs can be placed inside other tabs.

**File:** `ui-ux-components/tabbing.html`

## How to use

1. Copy the CSS and both scripts (`core`, then `tabs`) once per page. If the page already has `core`, don't add it again.
2. Paste the `.wd-tabs` block as many times as you need.
3. Keep one `.wd-tabs-panel` for each `.wd-tabs-button`, in the same order. The first button opens the first panel.

You don't need any IDs: the script creates them.

## Example

```html
<div class="wd-tabs">
  <div class="wd-tabs-nav" aria-label="Product information">
    <button type="button" class="wd-tabs-button">Overview</button>
    <button type="button" class="wd-tabs-button">Shipping</button>
  </div>
  <div class="wd-tabs-panel">
    <h2>Overview</h2>
    <p>General information about the product.</p>
  </div>
  <div class="wd-tabs-panel">
    <h2>Shipping</h2>
    <p>Delivery takes 5 to 7 days.</p>
  </div>
</div>
```

To nest tabs, put another complete `.wd-tabs` inside a `.wd-tabs-panel`.

## Options

| Option | Effect |
|---|---|
| `data-start="2"` on `.wd-tabs` | Opens the second tab first |
| `wd.init(element)` | Starts tabs added to the page later, for example by AJAX |
| `--wd-accent` | Colour of the selected tab and focus outline, shared by all components. Set it on `:root` |

## Accessibility

- Give each `.wd-tabs-nav` its own `aria-label` that describes the group.
- Start each panel with a heading. Without JavaScript all panels show, and the headings tell them apart.
- Left and Right arrows, Home and End change tabs. The Tab key moves from the selected tab into its panel.

## Problems

If the number of buttons and panels differs, the tabs don't start, all panels show, and the browser console shows a warning.
