import { cpSync, lstatSync, mkdirSync, mkdtempSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = fileURLToPath(new URL('../', import.meta.url));
const stagingRoot = join(root, 'tmp');
mkdirSync(stagingRoot, { recursive: true });
const stage = mkdtempSync(join(stagingRoot, 'vercel-source-'));

const sources = [
    '.dockerignore',
    '.vercel/project.json',
    'artisan',
    'Caddyfile',
    'Dockerfile.vercel',
    'composer.json',
    'composer.lock',
    'package.json',
    'package-lock.json',
    'vercel.json',
    'vite.config.js',
    'app',
    'bootstrap',
    'config',
    'database/migrations',
    'lang',
    'public/index.php',
    'public/favicon.ico',
    'public/robots.txt',
    'public/images',
    'resources',
    'routes',
];

for (const source of sources) {
    const destination = join(stage, source);
    mkdirSync(dirname(destination), { recursive: true });
    cpSync(join(root, source), destination, {
        recursive: true,
        filter(path) {
            return !lstatSync(path).isSymbolicLink()
                && !/\/bootstrap\/cache\/.*\.php$/.test(path.replaceAll('\\', '/'));
        },
    });
}

console.log(stage);
