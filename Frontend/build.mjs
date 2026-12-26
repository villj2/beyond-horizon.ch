import { watch } from 'node:fs';
import { mkdir, readFile, readdir, writeFile } from 'node:fs/promises';
import { dirname, join, relative } from 'node:path';
import { fileURLToPath } from 'node:url';
import CleanCSS from 'clean-css';
import less from 'less';

process.chdir(fileURLToPath(new URL('.', import.meta.url)));
const check = process.argv.includes('--check');
const watching = process.argv.includes('--watch');

async function compile(entry, name) {
  const filename = `less/${entry}.less`;
  const result = await less.render(await readFile(filename, 'utf8'), {
    filename,
    math: 'parens', // matches the old Grunt strictMath setting
    sourceMap: {
      sourceMapBasepath: process.cwd(),
      sourceMapRootpath: '../../',
      outputSourceFiles: true,
      sourceMapURL: `${name}.css.map`
    }
  });
  // Link the minified map to the readable CSS, which maps back to Less.
  const min = new CleanCSS({ rebase: false, sourceMap: true }).minify({
    [`${name}.css`]: { styles: result.css.replace(/\/\*# sourceMappingURL=.*?\*\/\s*$/, '') }
  });
  if (min.errors.length) throw new Error(min.errors.join('\n'));
  return {
    [`css/${name}.css`]: result.css,
    [`css/${name}.css.map`]: result.map,
    [`css/${name}.min.css`]: `${min.styles}\n/*# sourceMappingURL=${name}.min.css.map */\n`,
    [`css/${name}.min.css.map`]: min.sourceMap.toString()
  };
}

async function build() {
  // Compile both entries before touching deployed assets. Never clean dist.
  const outputs = {
    ...await compile('bootstrap', 'bootstrap'),
    ...await compile('theme', 'bootstrap-theme')
  };
  for (const path of await readdir('static', { recursive: true, withFileTypes: true })) {
    if (!path.isFile()) continue;
    const source = join(path.parentPath, path.name);
    const target = relative('static', source).replaceAll('\\', '/');
    if (target in outputs) throw new Error(`Duplicate output: ${target}`);
    outputs[target] = await readFile(source);
  }
  for (const font of await readdir('fonts')) {
    if (font.startsWith('glyphicons-')) outputs[`fonts/${font}`] = await readFile(join('fonts', font));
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
  for (const folder of ['less', 'static', 'fonts']) {
    watch(folder, { recursive: true }, () => {
      clearTimeout(timer);
      timer = setTimeout(rebuild, 100);
    });
  }
  console.log('Watching less, static and fonts. Press Ctrl+C to stop.');
}
rebuild();
