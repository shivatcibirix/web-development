# Agent instructions

This repository is a library of reusable website components. Each one must be easy to copy into another site and must meet WCAG 2.2 AA.

## Read before working

- `docs/DEVELOPMENT-NOTES.md`: the owner's requirements, the standard code pattern and the final checklist
- `docs/COMPONENTS.md`: what exists, known issues, and the backlog
- `docs/ACCESSIBILITY.md`: required for any work that produces HTML, CSS or JavaScript

## Hard rules

1. **Never edit `details.xlsx`.** The owner maintains it by hand, and it is the source of truth for which components are wanted. Read it through a temporary copy outside the repository. It may have changed since `docs/COMPONENTS.md` was written, so compare them first.
2. **Suggest, don't add.** If you think a component is missing, tell the owner and wait for approval before building it.
3. **Accessibility is part of "done".** A component that fails the procedure in `docs/ACCESSIBILITY.md` is not finished.
4. **Never overwrite watermark source images** in `web-components/watermark/*/source/`. Running a demo script rewrites files in `destination/`.
5. **Do not edit vendor code** (`ui-ux-components/usa-map/usmap*.js`) without asking. Its licence restricts changes.
6. **Never edit `library/dist/`.** Change the component's page, then rebuild all projects with `php library/build.php`.
7. **Commit or push only when the owner asks.**

## Where files go

| Category | Location |
|---|---|
| UI-UX | `ui-ux-components/<name>.html` |
| Form | `form-component/<name>.html` (the folder name is singular) |
| Web | `web-components/<name>/`, a folder per component |

Each component also has its own document with a tested example: `docs/components/<name>.md` for UI-UX and form components, `web-components/<name>/README.md` for web components.

- **`ui-ux-components`**: what the visitor sees and uses. Runs in the browser with HTML, CSS and JavaScript.
- **`web-components`**: does a bigger task or adds functionality. Usually runs on the server, for example with PHP.
- **`form-component`**: form fields, including any server code they need.

If a component fits two folders, use the category in `details.xlsx`.

A ready-made component gets its own folder with a `README.md`, in any category.

Use lowercase kebab-case names. Do not rename existing folders.

## Component conventions

- One self-contained demo page per component, with its CSS and JavaScript in the same file, unless it needs server code or assets.
- Our own components use plain HTML, CSS and JavaScript. No framework, build step or CDN.
- Ready-made components are allowed, even with jQuery. The sheet names Slick and Theia, which go in `ui-ux-components/<name>/`; ask before adding any other. See "Ready-made components" in `docs/DEVELOPMENT-NOTES.md`.
- Prefer native elements (`<button>`, `<dialog>`, `<select>`, `<input>`) to ARIA rebuilds.
- Every component must work alone and merged into one library. Start all public names with `wd-` and the component name (`.wd-accordion-header`), and mark the code with `data-library`. See section 4 of `docs/DEVELOPMENT-NOTES.md`.
- Support several instances on one page: initialize by class name or `data-*` attribute, never by ID. Follow the pattern in `docs/DEVELOPMENT-NOTES.md`.
- Set options with `data-*` attributes, for example `data-single="true"`.
- Give each component a small CSS transition that suits it, not the same one everywhere, and turn it off under reduced motion. See section 6 of `docs/DEVELOPMENT-NOTES.md`.
- Keep content usable when JavaScript fails.
- Comment the reason for non-obvious code, not what it does.
- PHP: `declare(strict_types=1)`, PHP 8.0+, and paths built from `__DIR__`.

`ui-ux-components/accordion-accessible.html` is the best existing example of component code.

## Starting page

```html
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Component name</title>
<style>
  /* component CSS */
</style>
</head>
<body>
<main>
  <h1>Component name</h1>
  <!-- component HTML -->
</main>
<script>
(function () {
  // component JavaScript
})();
</script>
</body>
</html>
```

## Workflow

1. Compare `details.xlsx` with `docs/COMPONENTS.md`, and read the owner's notes for the component.
2. Check the pattern for that component in `docs/ACCESSIBILITY.md`.
3. Build it, then run the automated and manual checks.
4. Write or update the component's document, test its example, and update its row in `docs/COMPONENTS.md`.
5. Report what you tested, what failed, and what still needs a person to check. Never claim a check you did not run.
6. Wait for the owner's approval before starting the next component.
