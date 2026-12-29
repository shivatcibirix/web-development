# Development notes

Read these notes before building or changing any component. The first three are the owner's requirements and apply to every component.

## 1. Every component must be accessible

- Every component must support ADA compliance and pass the accessibility check. The target is WCAG 2.2 AA.
- Requirements, patterns and the check script are in [ACCESSIBILITY.md](ACCESSIBILITY.md).
- A component is not finished until the check passes with no `FAIL` lines and the manual checks are done.

## 2. Every component must work many times on one page

- Initialize by class name or `data-*` attribute, **never by ID**.
- Loop over every match. `document.querySelector('.tabs')` finds only the first one.
- Search inside the current component (`root.querySelector`), not the whole document.
- Keep state inside each instance, not in global variables.
- Using one instance must not change another.
- Don't style by ID.

**IDs are still needed for accessibility links** such as `aria-controls`, `aria-labelledby`, `aria-describedby` and `<label for>`. They must be unique on the page, so create them in JavaScript when the markup has none. Never use them to find or start a component.

**Radio buttons:** each group needs its own `name`. Two groups with the same `name` in one form act as a single group.

### Standard pattern

This small show/hide component follows the rules above. Use the same structure for new components.

```html
<div class="show-more" data-open="false">
  <button type="button" class="show-more-button">Delivery details</button>
  <div class="show-more-content"><p>Delivery takes 5 to 7 days.</p></div>
</div>

<div class="show-more" data-open="true">
  <button type="button" class="show-more-button">Return policy</button>
  <div class="show-more-content"><p>Returns are free for 30 days.</p></div>
</div>
```

```css
.show-more-button { min-height: 44px; padding: 0 1rem; font: inherit; }
.show-more-button:focus-visible { outline: 3px solid #1d4ed8; outline-offset: 2px; }
```

```js
(function () {
  var count = 0;

  function uniqueId(prefix) {
    var id;
    do { id = prefix + '-' + (++count); } while (document.getElementById(id));
    return id;
  }

  function setup(root) {
    if (root.dataset.ready) return; // already initialized
    var button = root.querySelector('.show-more-button');
    var content = root.querySelector('.show-more-content');
    if (!button || !content) return;
    root.dataset.ready = 'true';

    if (!content.id) content.id = uniqueId('show-more');
    button.setAttribute('aria-controls', content.id);

    function set(open) {
      button.setAttribute('aria-expanded', open);
      content.hidden = !open;
    }

    button.addEventListener('click', function () {
      set(button.getAttribute('aria-expanded') !== 'true');
    });
    set(root.dataset.open === 'true');
  }

  // Call again after adding HTML with AJAX: initShowMore(newElement)
  function init(container) {
    container = container || document;
    if (container.matches && container.matches('.show-more')) setup(container);
    container.querySelectorAll('.show-more').forEach(setup);
  }

  window.initShowMore = init;
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function () { init(); });
  } else {
    init();
  }
})();
```

## 3. Keep the code small

- Write as little code as possible, so the CSS and JavaScript files stay small.
- **Do not use JavaScript for anything CSS can do**, such as hover effects, animation, sticky position and responsive layout.
- Use JavaScript only where behaviour or accessibility needs it, such as keyboard support or `aria-expanded`.

## 4. HTML and CSS

- Start every class with the component name (`.tabs-button`, not `.button`), so it doesn't clash with the website's CSS.
- Don't style bare elements such as `button` or `p` from a component. Limit the rule to the component: `.tabs-content p`.
- Avoid `!important` and long selectors, so each website can override the design.
- Put colours and sizes that change per website in CSS variables on the component: `.tabs { --tabs-color: #1d4ed8; }`. Recheck contrast whenever a colour changes.
- Let the heading level change to suit the page. Style the class, not `h2` or `h3`.
- Design for mobile first. Components should fill their container, not a fixed width.

## 5. JavaScript

- Use plain JavaScript where possible. Ask the owner before adding a library.
- Wrap the code in a function so it adds no global names, except one `init` function if AJAX content needs it.
- Do nothing, without errors, when the component is not on the page.
- Set options with `data-*` attributes, so one script serves every variation.
- Content must stay readable when JavaScript is off or fails.
- Throttle work done on scroll and resize, or use `IntersectionObserver` and `ResizeObserver`.

## 6. Performance and SEO

- Keep important content in the HTML, not only in JavaScript, so search engines can read it.
- Give every image a `width` and `height` to prevent layout shift.
- Don't lazy load the main image at the top of the page.
- Animate `transform` and `opacity` where possible.
- Use real links with an `href` for anything that opens a page, including pagination.

## 7. Security

- Treat everything from a visitor as unsafe: form fields, URL parameters and stored values. Show it with `textContent`, not `innerHTML`, and use `htmlspecialchars()` in PHP.
- Validate forms on the server as well. Browser validation only helps the visitor.
- For file uploads, check type and size on the server, create a new file name, and block uploaded files from running as code.
- Never put passwords or API keys in the repository.
- Don't record personal data in the user journey component.

## 8. Before you finish

- [ ] The accessibility check passes with no `FAIL` lines
- [ ] Works fully with the keyboard only
- [ ] Two or more instances work independently on one page, with no duplicate IDs
- [ ] Works when added to the page later, if it can be used in AJAX content
- [ ] No unnecessary code, and no JavaScript doing what CSS can do
- [ ] No errors in the browser console
- [ ] Works at 320px, tablet and desktop widths
- [ ] Tested in Chrome, Edge, Firefox and Safari, or the untested ones are reported
- [ ] Content is readable with JavaScript off
- [ ] [COMPONENTS.md](COMPONENTS.md) is updated
- [ ] `details.xlsx` is unchanged
