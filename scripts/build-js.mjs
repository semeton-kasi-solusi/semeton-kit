import { build } from 'esbuild';
import { copyFileSync, rmSync, mkdirSync } from 'node:fs';

const out = 'dist';
rmSync(`${out}/chunks`, { recursive: true, force: true });
mkdirSync(out, { recursive: true });

await build({
  entryPoints: { 'semeton-kit': 'resources/js/semeton-kit.js', alpine: 'resources/js/alpine.js' },
  outdir: out,
  bundle: true,
  splitting: true,
  format: 'esm',
  minify: true,
  target: ['es2022'],
  chunkNames: 'chunks/[name]-[hash]',
  legalComments: 'none',
  logLevel: 'info',
});

copyFileSync('node_modules/pdfjs-dist/build/pdf.worker.min.mjs', `${out}/pdf.worker.min.mjs`);
console.log('✓ pdf.worker.min.mjs disalin');
