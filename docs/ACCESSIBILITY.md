# Accessibility standard

**Target: WCAG 2.2 level AA.** The ADA does not define a technical test for private websites. WCAG AA is the usual benchmark, and the US rule for state and local government sites (ADA Title II) names WCAG 2.1 AA.

Do not describe a component as "ADA certified": no official certification exists. Automated tools find only some problems, so passing axe is necessary but not sufficient. A component can also become inaccessible through the content, colours or headings of the site that uses it.

## Requirements for every component

**Structure**
- Valid page: `<!DOCTYPE html>`, `lang`, `<title>`, one `<main>`, one `<h1>`, and headings in order.
- Native elements first. Use `<button>` for actions and `<a href>` for navigation, never a clickable `<div>`.
- Images have `alt`, which is empty when the image is decorative. Decorative icons are hidden from screen readers.

**Keyboard**
- Everything works without a mouse, in a logical order, with no keyboard trap.
- Focus is always visible, with at least 3:1 contrast, and is not covered by sticky content.
- Closed or hidden content cannot be focused or read. Use `hidden`, `display: none` or `visibility: hidden`; height or opacity alone is not enough.
- Any drag action also has a single-click alternative.

**Visual**
- Text contrast is at least 4.5:1, or 3:1 for large text (24px, or 18.66px bold).
- Control borders, icons and state indicators have at least 3:1 contrast.
- Colour is never the only signal.
- Targets are at least 24×24px; aim for 44×44px.
- The page works at 200% zoom and at 320px width without horizontal scrolling.
- Selected and focused states remain visible in Windows high contrast mode (`forced-colors: active`).

**Motion and time**
- Respect `prefers-reduced-motion`.
- Anything that moves automatically for more than 5 seconds has a pause control.

**Screen readers**
- Every control has an accessible name that contains its visible label.
- State is exposed (`aria-expanded`, `aria-selected`, `checked`) and stays in sync with the display.
- Updates that do not move focus are announced with `role="status"`, or `role="alert"` if urgent.

**Forms**
- Every field has a visible `<label>`. A placeholder is not a label. Related radios and checkboxes sit in a `<fieldset>` with a `<legend>`.
- Errors are described in text, linked with `aria-describedby`, and marked with `aria-invalid="true"`.
- Required fields are stated in text. Personal data fields use `autocomplete`.

## Patterns by component

Follow the [WAI-ARIA Authoring Practices](https://www.w3.org/WAI/ARIA/apg/patterns/) where a pattern exists.

| Component | Key requirements |
|---|---|
| Accordion | `<button aria-expanded>` inside a heading; closed panels hidden from everyone |
| Modal box | `<dialog>` with `showModal()`; has a name; Esc closes it; focus returns to the opener |
| Tabbing | `tablist`, `tab`, `tabpanel`; arrow keys move between tabs; only the active tab is in the Tab order |
| Tab to accordion | Roles, states and keys change with the layout; the open panel and focus survive resizing |
| Marquee | Visible pause button; static under reduced motion; duplicated items hidden from screen readers and focus |
| Tooltip | Opens on hover and focus, closes with Esc, stays open while hovered. **With clickable links it is not a tooltip:** use a button that toggles a popover, not `role="tooltip"` |
| Range slider | Native `<input type="range">`; label for each handle; visible value |
| Slider | Named region; previous and next buttons; pause if it autoplays; off-screen slides not focusable |
| Sidebar stick | Never covers focused content; stops sticking on small or zoomed screens |
| Load more, pagination | Status announced; focus moves to the first new item; pagination uses real links in a labelled `<nav>` with `aria-current="page"` |
| Lazy load image | Meaningful `alt`; `width` and `height` set; image available without JavaScript |
| User journey | No visible UI; tell users what is collected, and never store sensitive data |
| USA map | Every state reachable by keyboard; a text list of state links as an equivalent |
| Radio, checkboxes | Native inputs in a `<fieldset>`; custom visuals follow checked, focus, disabled and high contrast states |
| File uploading | Native file input; drag and drop is optional; announce selected files, progress and errors; remove buttons name the file |
| Select dropdown | Native `<select>` by default; a custom version must follow the full APG combobox or listbox pattern |

Watermark and the WebP converter are server scripts with no interface. Pages that show their output still need `alt` text.

## Automated check

Needs Node.js and Chrome. Install outside the repository so that no `node_modules` is added here:

```bash
mkdir -p ~/a11y-check && cd ~/a11y-check
npm init -y && npm i axe-core puppeteer-core
```

Save this as `check.js` in that folder. Set `CHROME_PATH` if Chrome is installed elsewhere.

```js
// Usage: node check.js page.html [more.html ...]
const puppeteer = require('puppeteer-core');
const path = require('path');
const { pathToFileURL } = require('url');
const wait = ms => new Promise(r => setTimeout(r, ms));

const audit = page => page.evaluate(async () => {
  const r = await axe.run(document, {
    runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa', 'best-practice']
  });
  const list = (type, rules) => rules.map(v => `${type} ${v.id} (${v.impact}): ${v.nodes.map(n => n.target).join(' | ')}`);
  return [...list('FAIL', r.violations), ...list('REVIEW', r.incomplete)];
});

async function check(browser, file) {
  const page = await browser.newPage();
  const issues = new Set();
  page.on('pageerror', e => issues.add(`FAIL script error: ${e.message}`));
  await page.setViewport({ width: 1280, height: 800 });
  await page.goto(pathToFileURL(path.resolve(file)).href, { timeout: 20000 });
  await wait(1000);
  await page.addScriptTag({ path: require.resolve('axe-core/axe.min.js') });
  (await audit(page)).forEach(i => issues.add(i));
  // Second pass with expandable content open
  await page.evaluate(() => document.querySelectorAll('[aria-expanded="false"]').forEach(e => e.click()));
  await wait(500);
  (await audit(page)).forEach(i => issues.add(i));
  await page.setViewport({ width: 320, height: 800 });
  await wait(300);
  if (await page.evaluate(() => document.documentElement.scrollWidth > innerWidth)) {
    issues.add('FAIL horizontal scrolling at 320px');
  }
  return { file, issues: [...issues] };
}

(async () => {
  const browser = await puppeteer.launch({
    executablePath: process.env.CHROME_PATH || 'C:/Program Files/Google/Chrome/Application/chrome.exe'
  });
  try {
    const results = await Promise.all(process.argv.slice(2).map(f => check(browser, f)));
    results.forEach(r => console.log(`\n${r.file}\n  ${r.issues.join('\n  ') || 'PASS'}`));
    if (results.some(r => r.issues.some(i => i.startsWith('FAIL')))) process.exitCode = 1;
  } finally {
    await browser.close();
  }
})().catch(e => { console.error(e); process.exit(1); });
```

Run it on the changed pages:

```bash
node ~/a11y-check/check.js ui-ux-components/accordion-accessible.html
```

Every `FAIL` must be fixed. Look at each `REVIEW` item by hand. The script opens only `aria-expanded` content, so test dialogs, error messages and other states separately.

## Manual check

- [ ] Tab, Shift+Tab, Enter, Space, Esc and arrow keys work as the pattern describes
- [ ] Focus is always visible, and never lands on hidden content
- [ ] Names, roles, states and updates are correct in the browser's accessibility tree
- [ ] Layout holds at 200% zoom and 320px width
- [ ] Contrast is checked for hover, focus, selected, disabled and error states
- [ ] Reduced motion and forced colours are tested (Chrome DevTools > Rendering)
- [ ] Two instances on the same page work independently
- [ ] Content is still usable with JavaScript off
- [ ] **By a person:** tested with a screen reader, such as NVDA with Chrome or VoiceOver with Safari

Agents cannot do the last item. Report it as outstanding.
