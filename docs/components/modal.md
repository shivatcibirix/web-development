# Modal

A dialog that opens over the page. Built on the browser's `<dialog>` element.

**File:** `ui-ux-components/modal.html`

## How to use

1. Copy the CSS and the script once per page.
2. Add a button with `data-wd-modal-open="name"`.
3. Add a `<dialog class="wd-modal">` with the same name in `data-wd-modal="name"`.

Every modal needs its own name. Several buttons can open the same modal. Modals added to the page later work without extra code.

## Example

```html
<button type="button" class="wd-modal-button" data-wd-modal-open="delivery" aria-haspopup="dialog">Delivery details</button>

<dialog class="wd-modal wd-modal-slide-top" data-wd-modal="delivery">
  <div class="wd-modal-header">
    <h2 class="wd-modal-title">Delivery details</h2>
    <button type="button" class="wd-modal-close" data-wd-modal-close aria-label="Close">&times;</button>
  </div>
  <div class="wd-modal-body">
    <p>Delivery takes 5 to 7 days.</p>
  </div>
  <div class="wd-modal-footer">
    <button type="button" class="wd-modal-button" data-wd-modal-close>Cancel</button>
    <button type="button" class="wd-modal-button">Confirm</button>
  </div>
</dialog>
```

The footer is optional. Buttons without `data-wd-modal-close`, such as Confirm, do nothing until you add your own code.

## Options

| Option | Effect |
|---|---|
| No extra class | Fades in and grows slightly |
| `wd-modal-slide-top`, `wd-modal-slide-bottom`, `wd-modal-slide-left`, `wd-modal-slide-right` | Slides in from that side |
| `--wd-modal-width` | Maximum width, default `500px` |
| `--wd-modal-speed` | Animation time, default `.3s` |
| `--wd-accent` | Focus outline colour, shared by all components. Set it on `:root` |

```css
.my-wide-modal { --wd-modal-width: 800px; }
```

Put your own class after `wd-modal` and load its CSS after the modal CSS.

## Accessibility

- Keep `.wd-modal-title`: screen readers announce it as the modal's name. Without a visible title, add `aria-label` to the `<dialog>`.
- Always include a visible close button.
- Esc, a click outside, and any `data-wd-modal-close` button close the modal. Focus then returns to the button that opened it.
- Without JavaScript, the content appears in the page.

## Browser support

The opening animation needs Chrome or Edge 117, Safari 17.5 or Firefox 129. In older browsers the modal still opens, without the animation.
