# Radio button

Custom-styled radio buttons for choosing one option. CSS only, no JavaScript.

**File:** `form-component/radio.html`

## How to use

1. Copy the CSS once per page.
2. Paste the `<fieldset>` block for each question.
3. Give each group its own `name`. Groups with the same `name` in one form act as a single group.

## Example

```html
<fieldset class="wd-radio-group">
    <legend class="wd-radio-legend">Delivery method</legend>

    <label class="wd-radio">
        <input type="radio" class="wd-radio-input" name="delivery" value="standard" checked>
        <span class="wd-radio-circle"></span>
        Standard
    </label>

    <label class="wd-radio">
        <input type="radio" class="wd-radio-input" name="delivery" value="express">
        <span class="wd-radio-circle"></span>
        Express
    </label>
</fieldset>
```

## Options

These are standard HTML attributes on the `<input>`.

| Option | Effect |
|---|---|
| `checked` | Selected at the start |
| `required` | The visitor must choose an option. Say so in the legend too, for example "Delivery method (required)" |

To change the colour, set `--wd-accent` on `:root`. All components share it.

There is no disabled style yet. A `disabled` option can't be selected, but it looks the same as the others.

## Accessibility

- Keep the `<legend>`: screen readers announce it as the question.
- Keep the `<span class="wd-radio-circle">` directly after the `<input>`, or the selected and focus styles stop working.
- Arrow keys change the selection, and the selected dot stays visible in high contrast mode.
