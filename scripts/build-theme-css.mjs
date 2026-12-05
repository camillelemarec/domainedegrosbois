import fs from 'node:fs';
import path from 'node:path';
import postcss from 'postcss';
import tailwind from '@tailwindcss/postcss';

const root = process.cwd();
const from = path.join(root, 'wp-content/themes/grosbois/assets/src/theme.css');
const to = path.join(root, 'wp-content/themes/grosbois/assets/css/theme.css');
const css = fs.readFileSync(from, 'utf8');
const result = await postcss([tailwind()]).process(css, { from });
fs.mkdirSync(path.dirname(to), { recursive: true });
fs.writeFileSync(to, result.css);
const forbidden = /fonts\.googleapis|fonts\.gstatic|cdn\.jsdelivr|fontsource\.org/i;
if (forbidden.test(result.css)) {
  console.error('La feuille compilée appelle un CDN de polices.');
  process.exit(1);
}
console.log('theme.css', result.css.length);
