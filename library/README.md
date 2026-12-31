# Component library

Joins the components you choose into one CSS file and one JavaScript file, so a website doesn't need code copied from many pages. Each website is a **project** with its own components and files.

## Build a project

1. Start WAMP and open `http://localhost/web-development/library/build.php`. The page works only on your own computer.
2. Enter a project name. "Project A" becomes the folder `project-a`.
3. Tick the components.
4. Click **Create and build**.

The files are saved in `library/dist/<project>/`:

| File | Use |
|---|---|
| `wd.min.css`, `wd.min.js` | Live websites |
| `wd.css`, `wd.js` | Reading and debugging |

The first line of each file names the project and its components.

## Change a project

- **Different components:** open the project from the list at the top, change it, and click **Save and build**.
- **After changing a component:** click **Rebuild all projects**. This updates the files of every project, but not the websites: copy the new files to each website.
- **Remove a project:** delete its entry in `library/projects.json` and its folder in `library/dist/`.

Projects are saved in `library/projects.json`. Keep this file in git.

## Use it on a website

1. Copy the project's `wd.min.css` and `wd.min.js` to the website.
2. Add them once, in the `<head>`:

```html
<link rel="stylesheet" href="wd.min.css">
<script src="wd.min.js" defer></script>
```

3. Paste the HTML of each component where you need it. The examples are in each component's document, linked from [docs/COMPONENTS.md](../docs/COMPONENTS.md). Skip any step there about copying CSS or scripts.

If the project has only `details` and `radio`, you don't need the JavaScript file.

## Command line

```bash
php library/build.php                       # rebuild all projects
php library/build.php project-a             # rebuild one project
php library/build.php project-a modal tabs  # create or change a project
```

## Good to know

- **Don't edit the files in `dist/`.** The next build replaces them. Change the component's own page, then build again.
- **New components appear in the list automatically** when their page has `data-library` blocks. See section 4 of [DEVELOPMENT-NOTES.md](../docs/DEVELOPMENT-NOTES.md). Existing projects don't get them until you tick them.
- The build stops with a message if two components use the same name, or if the shared core script differs between files.
- The USA map and watermark are not included: the map has a licence question, and the watermark is a server script.
