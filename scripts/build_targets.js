#!/usr/bin/env node
/**
 * Compile JPG/PNG marker images into a single MindAR `targets.mind`.
 *
 *   node scripts/build_targets.js -o <output.mind> -i <img1> <img2> ...
 *
 * Input order = target_index order. The first -i image becomes targetIndex 0,
 * the second targetIndex 1, etc.
 *
 * Deps (installed by package.json):
 *   - mind-ar           (provides OfflineCompiler)
 *   - @napi-rs/canvas   (drop-in for node-canvas, no native build on Windows)
 *
 * Note: package.json maps "canvas" -> "@napi-rs/canvas" via `overrides`,
 * so mind-ar's internal `import 'canvas'` transparently resolves to the
 * NAPI implementation.
 */

'use strict';

const fs   = require('fs');
const path = require('path');

// mind-ar uses @tensorflow/tfjs (pure JS) and registers its custom kernels
// (BinomialFilter etc.) ONLY for the 'cpu' backend, so switching to WASM
// or another backend breaks. We accept the CPU speed for now — the only
// real speedup option is @tensorflow/tfjs-node (native), which requires
// Visual Studio Build Tools on Windows.
let tfBackendActive = 'cpu';

// Same trick mind-ar uses internally — gets us @napi-rs/canvas via overrides.
let canvasPkg;
try {
    canvasPkg = require('canvas');
} catch (e) {
    console.error('FATAL: cannot load canvas package. Run:  npm install');
    console.error('       (' + (e && e.message ? e.message : e) + ')');
    process.exit(10);
}
const { loadImage } = canvasPkg;

let OfflineCompiler;
try {
    ({ OfflineCompiler } = require('mind-ar/src/image-target/offline-compiler.js'));
} catch (e) {
    console.error('FATAL: cannot load mind-ar OfflineCompiler.');
    console.error('       Run:  npm install');
    console.error('       (' + (e && e.message ? e.message : e) + ')');
    process.exit(10);
}

function parseArgs(argv) {
    const args = argv.slice(2);
    const oIdx = args.indexOf('-o');
    const iIdx = args.indexOf('-i');
    if (oIdx < 0 || iIdx < 0) {
        console.error('Usage: node build_targets.js -o <out.mind> -i <img1> <img2> ...');
        process.exit(2);
    }
    const output = args[oIdx + 1];
    if (!output) {
        console.error('Missing output path after -o');
        process.exit(2);
    }

    // Inputs are every token after -i, stopping at -o (if -o comes later) or end of args.
    const stop = (oIdx > iIdx) ? oIdx : args.length;
    const inputs = args.slice(iIdx + 1, stop).filter(Boolean);

    if (inputs.length === 0) {
        console.error('No input images. Use -i <img1> <img2> ...');
        process.exit(2);
    }
    return { output, inputs };
}

async function main() {
    const { output, inputs } = parseArgs(process.argv);

    console.log('build_targets.js — compiling ' + inputs.length + ' image(s)  [tfjs backend: ' + tfBackendActive + ']');
    inputs.forEach((p, i) => console.log('  [' + i + '] ' + p));

    for (const p of inputs) {
        if (!fs.existsSync(p)) {
            console.error('Missing input file: ' + p);
            process.exit(3);
        }
    }

    const images = [];
    for (const p of inputs) {
        try {
            // loadImage returns a canvas Image — exactly what mind-ar's
            // compileImageTargets expects (it calls ctx.drawImage(image, 0, 0)).
            const img = await loadImage(p);
            images.push(img);
        } catch (err) {
            console.error('Failed to read image: ' + p + ' — ' + (err.message || err));
            process.exit(4);
        }
    }

    const compiler = new OfflineCompiler();
    let lastPct = -1;
    await compiler.compileImageTargets(images, (pct) => {
        const p = Math.round(pct);
        if (p !== lastPct) { lastPct = p; process.stdout.write('\r  progress: ' + p + '%   '); }
    });
    process.stdout.write('\n');

    const buffer = compiler.exportData();
    const outDir = path.dirname(output);
    if (!fs.existsSync(outDir)) fs.mkdirSync(outDir, { recursive: true });
    fs.writeFileSync(output, Buffer.from(buffer));

    const stat = fs.statSync(output);
    console.log('Wrote ' + output + ' (' + stat.size + ' bytes, ' + inputs.length + ' markers).');
}

main().catch((err) => {
    console.error('Compile failed: ' + (err && err.stack ? err.stack : err));
    process.exit(1);
});
