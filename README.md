# Web Development Components

Reusable components for websites, grouped into three categories. Every component must be accessible: the target is WCAG 2.2 level AA.

| Folder | Category | Sheet in `details.xlsx` |
|---|---|---|
| `ui-ux-components/` | Visual and interactive UI: accordion, tabs, modal | UI-UX Components |
| `web-components/` | Site features and scripts: watermark, USA map | Web Components |
| `form-component/` | Form controls: radio, checkbox, select | Form Components |

## Use a component

- **Instructions and examples:** see [docs/COMPONENTS.md](docs/COMPONENTS.md), which links to the document for each component.
- **HTML components:** open the `.html` file in a browser, then copy its CSS, HTML and JavaScript into your project.
- **Watermark (PHP 8.0+ with GD):** see [its document](web-components/watermark/README.md).

## Use many components

Build one CSS file and one JavaScript file for each website, with the components you choose: see [library/README.md](library/README.md).

## Documentation

- [AGENTS.md](AGENTS.md): rules and workflow for AI agents and contributors
- [docs/DEVELOPMENT-NOTES.md](docs/DEVELOPMENT-NOTES.md): requirements, standard code pattern and final checklist
- [docs/ACCESSIBILITY.md](docs/ACCESSIBILITY.md): accessibility standard, patterns and test procedure
- [docs/COMPONENTS.md](docs/COMPONENTS.md): component status, known issues and backlog
