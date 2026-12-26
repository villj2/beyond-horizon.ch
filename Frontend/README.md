# Beyond Horizon frontend

Use Node.js 22 or newer and npm. Run these commands from the repository root.

```sh
cd Frontend
npm ci
npm run build
npm test
```

For development, run `npm run watch` after installation. It builds once,
then rebuilds on changes under `less/`, `static/` and `fonts/`. Refresh the
page in your browser to see changes. Stop the watcher with Ctrl+C.

## Where to edit

| Source | Output or use |
| --- | --- |
| `less/bootstrap.less` and its imports | Main stylesheet loaded by Kirby |
| `less/theme.less` | Bootstrap theme |
| `static/js/site.js` | Site JavaScript copied to `dist/js/site.js` |
| `static/js/`, `static/css/`, `static/images/` | Prebuilt scripts, styles and images copied unchanged |
| `fonts/glyphicons-*` | Copied to `dist/fonts/` |
| `fonts/` and `img/` | Custom fonts and images also served directly from these directories |

The Less entry points produce readable CSS, minified CSS and source maps
in `dist/css/`. Kirby loads `bootstrap.css` and `site.js`. JavaScript is
copied as-is. The legacy `site.min.js` file is independent of `site.js`.
The original Bootstrap JS modules in `js/` are retained for the legacy
CommonJS entry point. Editing them does not rebuild the browser bundle.

## Deployment

Commit source changes together with the rebuilt `dist/` files. Run
`npm test` to check that every expected output exists and matches its
source without writing anything. The build never clears `dist/`. When
removing or renaming a source asset, remove its obsolete output manually.

Keep the existing URL paths on the server. Deploy `Frontend/dist/`,
`Frontend/img/` and `Frontend/fonts/` with the PHP site. The host does
not need Node.js, Grunt or `node_modules/`.

Bootstrap 3.3.6 and jQuery 2.2.4 are still in use. The npm audit covers
the build tools only. Review browser libraries separately.
