# Accordion

Questions or headings that open to show their content. There are two versions, and both can be used on the same page.

| Version | File | Choose it when |
|---|---|---|
| Accessible | `ui-ux-components/accordion-accessible.html` | You want smooth animation in every browser, arrow keys, or links that open a panel |
| Minimal | `ui-ux-components/accordion.html` | You want the least code. It uses no JavaScript |

You don't need to write any IDs in either version.

## Accessible version

1. Copy the CSS and both scripts (`core`, then `accordion`) once per page. If the page already has `core`, don't add it again.
2. Paste the `.wd-accordion` block as many times as you need.
3. Add `is-open` to any item that should start open.

```html
<div class="wd-accordion" data-single="false">
  <div class="wd-accordion-item is-open">
    <h2 class="wd-accordion-heading"><button type="button" class="wd-accordion-header">How long is delivery?</button></h2>
    <div class="wd-accordion-panel">
      <div class="wd-accordion-content"><p>Delivery takes 5 to 7 days.</p></div>
    </div>
  </div>
  <div class="wd-accordion-item">
    <h2 class="wd-accordion-heading"><button type="button" class="wd-accordion-header">Can I return an item?</button></h2>
    <div class="wd-accordion-panel">
      <div class="wd-accordion-content"><p>Returns are free for 30 days.</p></div>
    </div>
  </div>
</div>
```

| Option | Effect |
|---|---|
| `data-single="true"` on `.wd-accordion` | Opening one item closes the others in that accordion |
| `is-open` on `.wd-accordion-item` | The item starts open |
| `id="returns"` on `.wd-accordion-panel` | `/page#returns` opens that panel. The ID must be unique |
| `wd.init(element)` | Starts accordions added to the page later, for example by AJAX |

## Minimal version

1. Copy the CSS once per page.
2. Paste one `<details>` block for each question.
3. Add `open` to any item that should start open.

```html
<details class="wd-details" name="delivery-faq" open>
  <summary class="wd-details-header"><h2 class="wd-details-title">How long is delivery?</h2></summary>
  <div class="wd-details-content"><p>Delivery takes 5 to 7 days.</p></div>
</details>
<details class="wd-details" name="delivery-faq">
  <summary class="wd-details-header"><h2 class="wd-details-title">Can I return an item?</h2></summary>
  <div class="wd-details-content"><p>Returns are free for 30 days.</p></div>
</details>
```

| Option | Effect |
|---|---|
| `name` | Items with the same name close each other. Use a different name for each accordion, or remove it to let several items stay open |
| `open` | The item starts open. Use it on only one item per `name` |

## Colour

Set `--wd-accent` on `:root` to change the focus outline. All components share it.

## Accessibility

- Change `h2` to the heading level that fits your page.
- All content can be read without JavaScript.
- The FAQ data (JSON-LD) at the end of the accessible file is a sample. Match it to your real questions or remove it.

## Browser support

The minimal version works in every current browser. The smooth opening needs Chrome or Edge 131; other browsers open the item at once. In browsers older than Chrome 120, Safari 17.2 or Firefox 130, `name` has no effect, so several items can be open together.
