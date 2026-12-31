# USA map

A clickable map of US states from Simplemaps.

**Folder:** `ui-ux-components/usa-map/`

> **Not ready for live sites.** The script is marked "trial version", and `license.txt` limits trials to evaluation and prohibits modifying them. Confirm the licence first. The map also doesn't meet the accessibility standard yet.

## How to use

1. Copy `mapdata.js` and `usmap.js`.
2. Before `mapdata.js`, define `amburl`: the start of every state link, without a slash at the end.
3. Add a `<div>` whose ID matches the `div` setting in `mapdata.js`, currently `amb_state_map`.

`test.html` doesn't do steps 2 and 3, so it shows no map.

## Example

```html
<script>var amburl = 'https://example.com';</script>
<script src="mapdata.js"></script>
<script src="usmap.js"></script>

<div id="amb_state_map"></div>
```

With this example, Alabama links to `https://example.com/alabama-metal-buildings`.

## Main settings

Edit these in `mapdata.js`.

| Setting | Effect |
|---|---|
| `main_settings.div` | ID of the element that holds the map |
| `state_color`, `state_hover_color` | State colours |
| `url_new_tab` | `"yes"` opens links in a new tab |
| `state_specific` | Name, link and status of each state |

The map uses a fixed ID, so this setup allows only one map per page.

## Accessibility

- Use `usmap.js`, not `usmap-modified.js`. The modified file removes the vendor's keyboard menus, so no state can be reached by keyboard.
- The vendor's menus have no accessible labels, and focus on the map itself is not visible.
- Add a plain list of state links next to the map, so everyone can reach the same pages.
