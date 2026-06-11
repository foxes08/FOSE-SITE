import { readFile, writeFile } from 'node:fs/promises';
import { resolve } from 'node:path';

const manifestPath = resolve(process.cwd(), 'public/build/manifest.json');
const raw = await readFile(manifestPath, 'utf8');
const manifest = JSON.parse(raw);

const normalized = {};

for (const [key, value] of Object.entries(manifest)) {
    const resourcesIndex = key.toLowerCase().lastIndexOf('resources/');
    const relativeKey = resourcesIndex >= 0 ? key.slice(resourcesIndex).replaceAll('\\', '/') : key;
    normalized[relativeKey] = value;
}

await writeFile(manifestPath, `${JSON.stringify(normalized, null, 2)}\n`);
