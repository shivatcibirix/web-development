# Development notes

Read these notes before building or changing any component. Sections 1 to 6 are the owner's requirements and apply to every component. The owner has also approved the rules marked **Decided** in the later sections.

## Where each component goes

- **`ui-ux-components`**: what the visitor sees and uses. Runs in the browser with HTML, CSS and JavaScript.
- **`web-components`**: does a bigger task or adds functionality. Usually runs on the server, for example with PHP.
- **`form-component`**: form fields, including any server code they need.

If a component fits two folders, use the category in `details.xlsx`. Custom and ready-made components follow the same rule.

## 1. Every component must be accessible

- Every component must support ADA compliance and pass the accessibility check. The target is WCAG 2.2 AA.
- Requirements, patterns and the check script are in [ACCESSIBILITY.md](ACCESSIBILITY.md).
- A component is not finished until the check passes with no `FAIL` lines and the manual checks are done.

## 2. Every component must work many times on one page

- Initialize by class name or `data-*` attribute, **never by ID**.
- Loop over every match. `document.querySelector('.wd-tabs')` finds only the first one.
- Search inside the current component (`root.querySelector`), not the whole document.
- If a component can be nested in itself, use `:scope >` so the outer one ignores the inner one.
- Keep state inside each instance, not in global variables. Using one instance must not change another.

**IDs are still needed for accessibility links** such as `aria-controls`, `aria-labelledby`, `aria-describedby` and `<label for>`. They must be unique on the page, so create them with `wd.id()` when the markup has none. Never use them to style, find or start a component.

**Radio buttons:** each group needs its own `name`. Two groups with the same `name` in one form act as a single group.

## 3. Keep the code small and simple

- Write as little code as possible, so the CSS and JavaScript files stay small.
- **Do not use JavaScript for anything CSS can do**, such as hover effects, animation, sticky position and responsive layout.
- Check for a built-in HTML feature first: `<details>`, `<dialog>`, `popover`, `<input type="range">`.
- Use JavaScript only where behaviour or accessibility needs it, such as keyboard support or `aria-expanded`.

**The code must be as simple as possible, so any developer can read and edit it.** Small means no unnecessary code, not shortened code. If a shorter version is harder to understand, use the clearer one.

- Use clear names: `openItem`, not `current` or `x`.
- Use normal `if / else`. Use `a ? b : c` only for one very simple choice, and never put one inside another.
- Do one step per line, and one job per function.
- Avoid clever tricks. If one is really needed, explain it in a comment.
- Write comments in plain words, and say why the code is needed.

```js
// Hard to edit
show(!wide.matches && i === current ? -1 : i);

// Easy to edit
if (isAccordion() && alreadyOpen) {
  showItem(NONE); // clicking an open accordion item closes it
} else {
  showItem(i);
}
```

## 4. Every component must work alone and in one shared library

Each component works on its own. The owner will also merge all or some of them into one library, like Bootstrap. No component may break another, or the website it is added to.

### Names

Everything visible outside the component starts with the prefix `wd-` and the component name. Without a prefix, names such as `.modal` and `.accordion` clash with Bootstrap and many themes.

| Item | Format | Example |
|---|---|---|
| Class | `wd-<component>`, `wd-<component>-<part>` | `.wd-tabs`, `.wd-tabs-panel` |
| CSS variable | `--wd-<component>-<name>` | `--wd-modal-width` |
| `@keyframes` | `wd-<component>-<name>` | `wd-main-nav-drop` |
| Attribute found from `document` | `data-wd-<component>-<name>` | `data-wd-modal-open` |
| Option on the component's own element | `data-<name>` | `data-single="true"` |
| State class | `is-<state>`, always joined to a component class in CSS | `.wd-accordion-item.is-open` |
| Custom event | `wd-<component>:<action>` | `wd-modal:open` |

Check this list before naming a component, and add each new one:

| Class prefix | File |
|---|---|
| `wd-accordion` | `ui-ux-components/accordion-accessible.html` |
| `wd-details` | `ui-ux-components/accordion.html` |
| `wd-modal` | `ui-ux-components/modal.html` |
| `wd-tabs` | `ui-ux-components/tabbing.html` |
| `wd-tab-accordion` | `ui-ux-components/tab-to-accordion.html` |
| `wd-radio` | `form-component/radio.html` |
| `wd-main-nav` | `ui-ux-components/n-level-menu.html` |

### Marking the code to merge

In each demo page, mark the component's code with `data-library`. Everything unmarked is demo only and stays out of the library.

```html
<style>/* demo page only */</style>
<style data-library="tabs">/* component CSS */</style>

<script data-library="core">/* shared core, see below */</script>
<script data-library="tabs">/* component JavaScript */</script>
```

To build the library, run `library/build.php` (see [its document](../library/README.md)). It joins the marked blocks of the chosen components and adds `core` once, before the other scripts. The order of the components must not matter. Never edit the files in `library/dist/`.

### CSS rules

- Never style `html`, `body`, `*` or bare elements. The only exception is a page scroll lock: `html:has(.wd-modal[open])`.
- Never depend on a CSS reset, or on another component's CSS. Set `box-sizing`, `margin` and `font` where the component needs them.
- Don't use `@layer`. Website CSS outside a layer would override the component.
- Use the shared accent colour with a fallback, so one line can recolour the whole library: `var(--wd-accent, #1d4ed8)`.
- Put overlays in the browser's top layer with `<dialog>` or `popover`; they need no `z-index`. Otherwise use: sticky elements 100, dropdowns 500, full-screen panels 1000.

### JavaScript rules

- The only global name is `wd`. Wrap everything else in a function.
- Listen on the component, not on `document`. If `document` is needed, act only on the component's own class or attribute.
- Never use `stopPropagation()` or `stopImmediatePropagation()`: they break other components.
- Handle Esc only when the component is open.
- Don't change `body` styles or add classes to `html` or `body`.

### Shared core

Components that need setup use this script. It starts every instance, prevents double setup and creates IDs. **It must be identical in every file**, so change it everywhere or nowhere.

```js
/* wd core: identical in every component. Include it once per page. */
window.wd = window.wd || (function () {
  var components = [], count = 0;

  function start(component, container) {
    var roots = Array.from(container.querySelectorAll(component.selector));
    if (container.matches && container.matches(component.selector)) roots.unshift(container);
    roots.forEach(function (root) {
      if (root.dataset.wdReady) return;
      root.dataset.wdReady = 'true';
      component.setup(root);
    });
  }

  return {
    // Unique ID for ARIA links
    id: function (prefix) {
      var id;
      do { id = 'wd-' + prefix + '-' + (++count); } while (document.getElementById(id));
      return id;
    },
    // Register a component and start every instance on the page
    add: function (selector, setup) {
      var component = { selector: selector, setup: setup };
      components.push(component);
      if (document.readyState !== 'loading') start(component, document);
      else document.addEventListener('DOMContentLoaded', function () { start(component, document); });
    },
    // Start all components inside HTML added later, for example by AJAX
    init: function (container) {
      components.forEach(function (component) { start(component, container || document); });
    }
  };
})();
```

Skip the core when a component doesn't need it. The modal uses `document` listeners, and the radio button and minimal accordion have no JavaScript. One element can hold only one component that uses the core.

### Example component

This small show/hide component follows all the rules above. Use the same structure for new components.

```html
<div class="wd-show-more" data-open="false">
  <button type="button" class="wd-show-more-button">Delivery details</button>
  <div class="wd-show-more-content"><p>Delivery takes 5 to 7 days.</p></div>
</div>

<div class="wd-show-more" data-open="true">
  <button type="button" class="wd-show-more-button">Return policy</button>
  <div class="wd-show-more-content"><p>Returns are free for 30 days.</p></div>
</div>
```

```css
.wd-show-more-button { min-height: 44px; padding: 0 1rem; font: inherit; }
.wd-show-more-button:focus-visible { outline: 3px solid var(--wd-accent, #1d4ed8); outline-offset: 2px; }
.wd-show-more-content { animation: wd-show-more-reveal .25s; }
@keyframes wd-show-more-reveal { from { clip-path: inset(0 0 100%); } to { clip-path: inset(0); } } /* uncovers from top to bottom */
@media (prefers-reduced-motion: reduce) {
  .wd-show-more-content { animation: none; }
}
```

```js
wd.add('.wd-show-more', function (root) {
  var button = root.querySelector('.wd-show-more-button');
  var content = root.querySelector('.wd-show-more-content');
  if (!button || !content) return;

  if (!content.id) content.id = wd.id('show-more');
  button.setAttribute('aria-controls', content.id);

  function set(open) {
    button.setAttribute('aria-expanded', open);
    content.hidden = !open;
  }

  button.addEventListener('click', function () {
    set(button.getAttribute('aria-expanded') !== 'true');
  });
  set(root.dataset.open === 'true');
});
```

After adding HTML to the page with AJAX, call `wd.init(newElement)`.

## 5. Every component must have its own document

| Category | Component | Document |
|---|---|---|
| UI-UX | `ui-ux-components/<name>.html` | `docs/components/<name>.md` |
| Form | `form-component/<name>.html` | `docs/components/<name>.md` |
| Web | `web-components/<name>/` | `web-components/<name>/README.md` |

Web components are larger, so each one has its own folder that also holds its document. Ready-made components do the same, in any category.

Each document needs these parts, in this order:

1. What the component does, and its file
2. How to use it, step by step
3. A sample example that has been tested
4. Options
5. Accessibility: what the person using it must do or keep
6. Limits or common problems, if any
7. Version, with a short list of changes (see section 11)

## 6. Every component must have a small transition

- Give every component a small transition, wherever one is possible and useful. Nothing should jump or appear suddenly.
- **Do not use the same transition everywhere.** Choose one that suits how the component behaves.
- Keep it short, about .2s to .3s. It must never delay the visitor or hide content they need.
- Use CSS, not JavaScript.
- Turn it off under `prefers-reduced-motion: reduce`.
- Check opening, closing and fast repeated clicks. Also check that hidden content can't be reached with the Tab key.

Check this list before choosing, and add each new component:

| Component | Transition |
|---|---|
| `wd-accordion`, `wd-details` | The panel slides open and closed, and the plus icon turns |
| `wd-modal` | The window grows slightly as it fades in, or slides with an extra class. The background fades |
| `wd-tabs` | The new panel fades in |
| `wd-tab-accordion` | Slides as an accordion, fades as tabs |
| `wd-radio` | The dot grows from the centre |
| `wd-main-nav` | Desktop: the submenu drops down a little. Mobile: the panels slide sideways and the background fades |

Variants of one component, such as the two accordions, should match each other.

## 7. HTML and CSS

- Avoid `!important` and long selectors, so each website can override the design.
- Put colours and sizes that change per website in CSS variables on the component. Recheck contrast whenever a colour changes.
- Let the heading level change to suit the page. Style the class, not `h2` or `h3`.
- Design for mobile first. Components should fill their container, not a fixed width.
- Newer CSS is fine if older browsers still show usable content. Note the limit in the component's document.

### Browsers (Decided)

Every component must work in older browsers, but not very old ones. It must work perfectly in Safari on iPhone, iPad and Mac.

| Browser | Oldest version | Released |
|---|---|---|
| Safari on iPhone, iPad and Mac | 15.4 | March 2022 |
| Chrome and Edge, on computers and Android | 100 | March 2022 |
| Firefox | 98 | March 2022 |

**In the oldest versions**, everything must open, close, work with the keyboard and be readable. Only extras, such as an animation, may be missing.

Before using a newer feature, check its versions on [caniuse.com](https://caniuse.com). If it is newer than the table, use it only for extras, or add a fallback:

| Feature | Safari | Rule |
|---|---|---|
| `@media (scripting)` | 17 | Never use it to open, close or hide content that must work. Use `[data-wd-ready]`, which the script adds. It may only prevent a flash of content before the script runs |
| `popover` | 17 on Mac, 18.3 on iPhone | Needs a fallback |
| `content: "+" / ""` | 17.4 | Write `content: "+";` before it, or the icon is missing |
| `overflow: clip` | 16 | Write `overflow: hidden;` before it |
| `@starting-style`, `allow-discrete` | 17.5 | Animation only |
| `::details-content` | 18.4 | Animation only |

`:has()` works in Safari 15.4, but needs Chrome 105 and Firefox 121, so use it only for extras.

**Safari on iPhone and Mac:**

- Clicking a button doesn't focus it. If focus must return to the button, call `button.focus()` first.
- Use `100dvh` for full-height panels, with `100vh` before it, because the address bar changes the height.
- Form fields need a font size of at least 16px, or the iPhone zooms in.
- Nothing may work only on hover, because phones have no hover.

### Screen sizes (Decided)

Use only these two widths. Each component uses one or both.

| Screen | Starts at | CSS |
|---|---|---|
| Phone | 0 | No media query |
| Tablet | 768px | `@media (min-width: 768px)` |
| Desktop | 992px | `@media (min-width: 992px)` |

### Shared design (Decided)

All components should look like one family. Use these variables, always with the default value, so each component also works alone:

| Variable | Default | Use |
|---|---|---|
| `--wd-accent` | `#1d4ed8` | Selected items, focus outline, main buttons |
| `--wd-text` | `#1a1a1a` | Text |
| `--wd-background` | `#fff` | Background |
| `--wd-border` | `#e2e8f0` | Decorative lines only. Form field borders need 3:1 contrast |
| `--wd-radius` | `8px` | Round corners |
| `--wd-space` | `1rem` | Space inside and between items |

```css
.wd-example { padding: var(--wd-space, 1rem); border-radius: var(--wd-radius, 8px); }
```

A website changes them once for all components: `:root { --wd-accent: #b91c1c; }`. Add a new shared variable only when several components need it.

## 8. JavaScript

- Use plain JavaScript for our own components. Ready-made components may use jQuery, see below.
- Do nothing, without errors, when the component is not on the page.
- Set options with `data-*` attributes, so one script serves every variation.
- Content must stay readable when JavaScript is off. Hide or close content only after the script has added `data-wd-ready`. Use `@media (scripting)` only for extras, see section 7.
- Throttle work done on scroll and resize, or use `IntersectionObserver` and `ResizeObserver`.

### Words inside JavaScript (Decided)

Websites can be in any language. Use English by default, and let the HTML change every word the script adds:

```html
<nav class="wd-example" data-close-text="Fermer">
```

```js
var closeText = root.dataset.closeText || 'Close';
```

List these attributes under Options in the component's document. This includes hidden words for screen readers, such as `aria-label`.

### Ready-made components

Plain JavaScript is not a hard rule. A ready-made component that is tested and has many options, such as Slick or Theia Sticky Sidebar, can be better than writing our own. Both `ui-ux-components/` and `web-components/` can hold custom and ready-made components.

- Ask the owner before adding one that the spreadsheet doesn't name.
- Choose the folder by what the component does (see "Where each component goes"). Slick and Theia run in the browser, so they go in `ui-ux-components/`.
- Give it its own folder, for example `ui-ux-components/slider/`, with its licence file and a `README.md`. Write its version, source and licence in the `README.md`.
- Check that the licence allows use on client websites.
- Keep all its files in the folder. Don't load them from a CDN.
- Don't edit the original files. Put our settings, styles and fixes in separate files, so they stay easy to edit.
- If it needs jQuery, say so in the `README.md`, and load jQuery only once per page.
- It keeps its own class names and code style. The `wd-` prefix and the code rules in these notes apply only to the code we add.
- It is not merged into the `wd` library. Add its files to the website separately.
- It must still pass the accessibility check. If it fails, fix it with our own settings and code, or tell the owner.

## 9. Performance and SEO

- Keep important content in the HTML, not only in JavaScript, so search engines can read it.
- Give every image a `width` and `height` to prevent layout shift.
- Don't lazy load the main image at the top of the page.
- Animate `transform` and `opacity` where possible.
- Use real links with an `href` for anything that opens a page, including pagination.

## 10. Security

- Treat everything from a visitor as unsafe: form fields, URL parameters and stored values. Show it with `textContent`, not `innerHTML`, and use `htmlspecialchars()` in PHP.
- Validate forms on the server as well. Browser validation only helps the visitor.
- For file uploads, check type and size on the server, create a new file name, and block uploaded files from running as code.
- Never put passwords or API keys in the repository.
- Don't record personal data in the user journey component.

## 11. Changing an existing component

- Class names, `data-*` attributes and HTML structure may already be in use on websites. Change them only when needed, and tell the owner that the CSS, HTML and JavaScript must be copied again together.
- Update the component's document and test its example in the same change.

### Versions (Decided)

Each component has its own version number, so you can see which websites have an old copy. Start at `1.0.0`.

| Change | Example |
|---|---|
| Small fix, HTML stays the same | `1.0.0` to `1.0.1` |
| New option, HTML stays the same | `1.0.1` to `1.1.0` |
| The website must change its HTML | `1.1.0` to `2.0.0` |

- Write the version in the first comment of the component's CSS and JavaScript: `/* wd-tabs 1.0.0 */`.
- In the component's document, list each version with its date and what changed, newest first.

## 12. Before you finish

- [ ] The accessibility check passes with no `FAIL` lines
- [ ] Works fully with the keyboard only
- [ ] Two or more instances work independently on one page, with no duplicate IDs
- [ ] Works when added to the page later, if it can be used in AJAX content
- [ ] No unnecessary code, and no JavaScript doing what CSS or HTML can do
- [ ] The code is simple: another developer can read and edit it without help
- [ ] Has a small transition that suits it, listed in section 6, and none under reduced motion
- [ ] All names follow section 4, and the class prefix is in the list
- [ ] Works on one page with all other components merged, and with Bootstrap loaded
- [ ] No errors in the browser console
- [ ] Works at 320px, 768px and 992px, and uses only the screen sizes in section 7
- [ ] Tested in the browsers listed in section 7, or the untested ones are reported
- [ ] Content is readable with JavaScript off
- [ ] Uses the shared design variables, and the HTML can change every word the script adds
- [ ] The version number and list of changes are updated
- [ ] The component's document is complete, with a tested example
- [ ] [COMPONENTS.md](COMPONENTS.md) is updated
- [ ] `details.xlsx` is unchanged by the developer or agent

### Tests by a person (Decided)

The owner or their team does these. An agent can't, so it must report them as outstanding.

- [ ] iPhone with Safari, and an Android phone with Chrome: open, close, scroll and turn the phone
- [ ] Safari on a Mac: mouse and keyboard
- [ ] An older Safari, 15.4 or 16, on a real device or a testing service
- [ ] A screen reader, such as NVDA with Chrome or VoiceOver with Safari: names and open or closed states are read correctly
- [ ] The design looks right

### When a component is finished (Decided)

A component is finished when the checks above pass, the tests by a person are done, and the owner approves it. Only then start the next component.
