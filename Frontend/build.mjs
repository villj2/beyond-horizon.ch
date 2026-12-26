import { watch } from 'node:fs';
import { mkdir, readFile, readdir, writeFile } from 'node:fs/promises';
import { dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import CleanCSS from 'clean-css';
import * as sass from 'sass';
import { build as bundle } from 'esbuild';

process.chdir(fileURLToPath(new URL('.', import.meta.url)));
const check = process.argv.includes('--check');
const watching = process.argv.includes('--watch');

function compile() {
  const result = sass.compile('scss/bootstrap.scss', {
    loadPaths: ['node_modules'],
    quietDeps: true,
    sourceMap: true,
    sourceMapIncludeSources: true,
    charset: false
  });
  const map = result.sourceMap;
  map.sources = map.sources.map(url => relative('dist/css', fileURLToPath(url)).replaceAll('\\', '/'));
  const min = new CleanCSS({ rebase: false, sourceMap: true }).minify({
    'bootstrap.css': { styles: result.css }
  });
  if (min.errors.length) throw new Error(min.errors.join('\n'));
  return {
    'css/bootstrap.css': result.css + '\n/*# sourceMappingURL=bootstrap.css.map */\n',
    'css/bootstrap.css.map': JSON.stringify(map),
    'css/bootstrap.min.css': min.styles + '\n/*# sourceMappingURL=bootstrap.min.css.map */\n',
    'css/bootstrap.min.css.map': min.sourceMap.toString()
  };
}

async function browserLicenses() {
  const notices = [];
  for (const file of ['bootstrap/LICENSE', 'photoswipe/LICENSE', 'imagesloaded/LICENSE.md', 'ev-emitter/LICENSE.md']) {
    const text = await readFile(join('node_modules', file), 'utf8');
    notices.push(file.split('/')[0] + '\n' + text.replace(/[ \t]+$/gm, '').trim());
  }
  return notices.join('\n\n') + '\n';
}

async function build() {
  // Compile all entries before touching deployed assets. Never clean dist.
  const js = await bundle({
    entryPoints: ['static/js/site.js'],
    bundle: true,
    minify: true,
    legalComments: 'eof',
    target: 'es2020',
    write: false
  });
  const outputs = {
    ...compile(),
    'js/site.js': js.outputFiles[0].contents,
    'js/licenses.txt': await browserLicenses(),
    'css/photoswipe.css': (await readFile('node_modules/photoswipe/dist/photoswipe.css', 'utf8'))
      .replace(/[ \t]+$/gm, '').trimEnd() + '\n'
  };
  for (const path of await readdir('static', { recursive: true, withFileTypes: true })) {
    if (!path.isFile()) continue;
    const source = join(path.parentPath, path.name);
    const target = relative('static', source).replaceAll('\\', '/');
    if (target.startsWith('js/')) continue;
    if (target in outputs) throw new Error(`Duplicate output: ${target}`);
    outputs[target] = await readFile(source);
  }
  const changed = [];
  for (const [name, data] of Object.entries(outputs)) {
    const dest = join('dist', name);
    const current = await readFile(dest).catch(error => {
      if (error.code !== 'ENOENT') throw error;
    });
    if (current?.equals(Buffer.from(data))) continue;
    changed.push(name);
    if (!check) {
      await mkdir(dirname(dest), { recursive: true });
      await writeFile(dest, data);
    }
  }
  if (check && changed.length) throw new Error(`Missing or outdated in dist: ${changed.join(', ')}`);
  console.log(`Checked ${Object.keys(outputs).length} assets, updated ${changed.length}.`);
}

// Queue one more run if a file changes while compilation is in progress.
let pending = Promise.resolve();
function rebuild() {
  pending = pending.then(build).catch(error => {
    console.error(error.toString());
    if (!watching) process.exitCode = 1;
  });
}
if (watching) {
  let timer;
  for (const folder of ['scss', 'static']) {
    watch(folder, { recursive: true }, () => {
      clearTimeout(timer);
      timer = setTimeout(rebuild, 100);
    });
  }
  console.log('Watching scss and static. Press Ctrl+C to stop.');
}
rebuild();
