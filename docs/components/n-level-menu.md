# N-level menu

Responsive navigation with any number of levels: a menu button with sliding panels below 992px, dropdowns from 992px. A top-level item can also be a multi-column mega menu.

Demo and source: [n-level-menu.html](../../ui-ux-components/n-level-menu.html)

## How to use

1. Copy the CSS and both scripts (`core`, then `main-nav`) once per page. If the page already has `core`, don't add it again.
2. Write the menu as nested lists inside `<nav class="wd-main-nav">`. The script adds the Menu, Close, open and back buttons, IDs and ARIA attributes.

```html
<nav class="wd-main-nav" aria-label="Main">
  <ul>
    <li><a href="/">Home</a></li>
    <li><a href="/services">Services</a>
      <ul>
        <li><a href="/services/design">Design</a></li>
        <li><a href="/services/build">Build</a></li>
      </ul>
    </li>
  </ul>
</nav>
```

- The link must be the first element in its `<li>`, with the submenu `<ul>` directly inside the same `<li>`.
- Give each menu on a page a different `aria-label`.
- For a menu added later with AJAX, call `wd.init(newElement)`.

## Mega menu

Add `wd-main-nav-mega` to a top-level `<li>`. Each `<li>` in its list is one column. Columns have no further submenus.

```html
<li class="wd-main-nav-mega"><a href="/products">Products</a>
  <ul>
    <li><span class="wd-main-nav-heading">Shoes</span>
      <ul>
        <li><a href="/shoes/men">Men</a></li>
        <li><a href="/shoes/women">Women</a></li>
      </ul>
    </li>
    <li><a class="wd-main-nav-heading" href="/bags">Bags</a>
      <ul>
        <li><a href="/bags/travel">Travel</a></li>
      </ul>
    </li>
  </ul>
</li>
```

A column heading can be plain text (`<span>`) or a link. On desktop the columns fill the width of the menu; on mobile they stack in one panel.

## Options

Override these CSS variables, then recheck the contrast:

```css
.wd-main-nav {
  --wd-main-nav-bg: #22716d;
  --wd-main-nav-active: #1b5b58; /* hover, open and submenu background */
  --wd-main-nav-text: #fff;
  --wd-main-nav-line: rgba(255, 255, 255, .2);
  --wd-main-nav-focus: #ffeb3b;
  --wd-main-nav-speed: .3s;
}
```

To change the 992px breakpoint, edit both CSS media queries and the `matchMedia` line in the script.

## Keyboard

| Key | Action |
|---|---|
| Tab, Shift+Tab | Move through the visible links and buttons |
| Enter, Space | Open or close a submenu from its arrow button |
| Esc | Close the current submenu and return to its arrow button. On mobile, at the top level, close the whole menu |

## Limits

- A parent element with a CSS `transform` or `filter` breaks the full-screen position of the mobile panel.
- Browsers without `:has()` still let the page scroll behind the open mobile menu.
- Older browsers without `transition-behavior: allow-discrete` hide a closing panel at once instead of after the slide.
