import { build } from 'esbuild';
import { copyFile, mkdir } from 'node:fs/promises';

const root = 'wp-content/themes/tahfeez-path';
await mkdir(root + '/LICENSES', { recursive: true });
for (const pkg of ['lenis', '@oddbird/popover-polyfill']) {
  await copyFile('node_modules/' + pkg + '/LICENSE', root + '/LICENSES/' + pkg.split('/').pop() + '.txt');
}
await build({
  entryPoints: { home: root + '/js/main.js', site: root + '/js/site.js' },
  outdir: root + '/js/vendor',
  format: 'esm',
  bundle: true,
  legalComments: 'inline',
  minify: true,
  target: 'es2020',
  banner: { js: '/*! Tahfeez Path | GSAP 3.14.2 https://gsap.com/standard-license/ | Lenis 1.3.30 MIT | OddBird Popover 0.6.1 BSD-3-Clause */' },
});
