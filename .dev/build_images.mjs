/**
 * Width variants of the theme's photographs, and the manifest inc/images.php
 * reads to give them srcset, sizes, width and height.
 *
 * The photographs in assets/images/ are referenced by URL from three places a
 * release cannot rewrite: the patterns, the templates, and the starter pages a
 * site stored when it activated the theme. So the files keep their names and
 * their pixel sizes, and the smaller copies sit beside them as
 * `<name>-<width>.webp`. inc/images.php adds them to each <img> as it renders.
 *
 *   node .dev/build_images.mjs           # write missing or stale variants and the manifest
 *   node .dev/build_images.mjs --check   # change nothing; exit 1 if anything is missing or stale
 *   node .dev/build_images.mjs --force   # rebuild every variant
 *
 * Run it after adding or replacing a photograph in assets/images/ (top level
 * only: subfolders such as logos/ are left alone). A photograph whose bytes no
 * longer match the hash in the manifest is treated as new and gets fresh
 * variants, so a replaced photograph never keeps the old one's small copies.
 *
 * Widths: 480, 768, 1200 and 1600, only where a variant is at most 85% of the
 * original's width (a 768 copy of an 800px photograph would save nothing).
 *
 * Quality: WebP at 80, smart chroma subsampling, effort 6. Photographs that sit
 * under a cover's overlay (QUALITY below) use 75: at 100% crops, side by side,
 * they could not be told apart from the originals.
 *
 * Re-encoding an original: only the files in REENCODE, and only when the new
 * file is more than 15% smaller. Each was compared with the original as 100%
 * crops, by eye, before it was listed. Re-encoding the output again saves far
 * less than 15%, so running the script twice never degrades a photograph twice.
 * In a run that re-encodes a photograph, its variants are made from the pixels
 * as they were before. A photograph in REENCODE that is replaced later is
 * re-encoded too, so the run saves the original and 100% crops of both
 * versions to a temporary folder and says where: compare them by eye before
 * committing, and if the difference shows, put the original back and take the
 * file out of REENCODE.
 *
 * @package Industry
 */

import sharp from 'sharp';
import { createHash } from 'node:crypto';
import { existsSync, mkdtempSync, readFileSync, readdirSync, statSync, writeFileSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';

const here = dirname( fileURLToPath( import.meta.url ) );
const images = resolve( here, '../assets/images' );
const manifestFile = join( images, 'manifest.json' );

const WIDTHS = [ 480, 768, 1200, 1600 ];
const MAX_STEP = 0.85;
const DEFAULT_QUALITY = 80;

// Under an overlay of 40% or more: hero (40, dark), counters (70, dark),
// feedback (70, dark), film (70, brand yellow), quote (80, dark).
const QUALITY = {
	'hero.webp': 75,
	'counters.webp': 75,
	'feedback.webp': 75,
	'film.webp': 75,
	'quote.webp': 75,
};

// Originals re-encoded in place (same name, same pixel size) at their QUALITY.
// Left out on purpose: the sector and project photographs, which no overlay
// covers. At 75 only project-2 and project-4 saved more than 15% (5 KB and
// 10 KB), and project-4 lost the glints on its dark steel.
const REENCODE = new Set( [ 'hero.webp', 'counters.webp', 'feedback.webp', 'film.webp', 'quote.webp' ] );
const REENCODE_MIN_SAVING = 0.15;

const args = new Set( process.argv.slice( 2 ) );
const check = args.has( '--check' );
const force = args.has( '--force' );

const sha1 = ( buffer ) => createHash( 'sha1' ).update( buffer ).digest( 'hex' );
const encode = ( input, quality ) => input.webp( { quality, effort: 6, smartSubsample: true } );
const kb = ( bytes ) => ( bytes / 1024 ).toFixed( 1 ) + ' KB';

const old = existsSync( manifestFile ) ? JSON.parse( readFileSync( manifestFile, 'utf8' ) ) : { images: {} };
const files = readdirSync( images ).filter( ( f ) => statSync( join( images, f ) ).isFile() );

// A variant is `<base>-<width>.webp` beside an original called `<base>.<ext>`.
const originals = files.filter( ( f ) => /\.(webp|jpe?g|png)$/i.test( f ) ).filter( ( f ) => {
	const m = f.match( /^(.+)-(\d+)\.webp$/ );
	if ( ! m || ! WIDTHS.includes( Number( m[ 2 ] ) ) ) {
		return true;
	}
	return ! files.some( ( o ) => o !== f && o.replace( /\.(webp|jpe?g|png)$/i, '' ) === m[ 1 ] );
} ).sort();

const manifest = { images: {} };
const report = [];
const reencoded = [];
let stale = 0;

for ( const file of originals ) {
	const path = join( images, file );
	const base = file.replace( /\.(webp|jpe?g|png)$/i, '' );
	let bytes = readFileSync( path );
	const before = bytes.length;
	const meta = await sharp( bytes ).metadata();
	const quality = QUALITY[ file ] || DEFAULT_QUALITY;
	const widths = WIDTHS.filter( ( w ) => w <= meta.width * MAX_STEP );
	const known = old.images[ file ];
	const fresh = known && known.sha1 === sha1( bytes ) && widths.every( ( w ) => existsSync( join( images, `${ base }-${ w }.webp` ) ) );
	const row = { file, size: `${ meta.width }x${ meta.height }`, before, after: before, variants: [] };

	if ( fresh && ! force ) {
		row.note = 'unchanged';
	} else {
		stale++;
		if ( ! check ) {
			// Variants come from these pixels, decoded before any re-encode.
			const source = sharp( bytes, { failOn: 'none' } );

			if ( REENCODE.has( file ) && ( ! known || known.sha1 !== sha1( bytes ) ) ) {
				const smaller = await encode( source.clone(), quality ).toBuffer();
				if ( smaller.length < before * ( 1 - REENCODE_MIN_SAVING ) ) {
					writeFileSync( path, smaller );
					reencoded.push( { file, original: bytes, smaller, width: meta.width, height: meta.height } );
					bytes = smaller;
					row.note = `re-encoded at ${ quality }`;
				} else {
					row.note = `kept (re-encode saved only ${ ( 100 * ( 1 - smaller.length / before ) ).toFixed( 1 ) }%)`;
				}
			}

			for ( const w of widths ) {
				await encode( source.clone().resize( { width: w, kernel: 'lanczos3' } ), quality ).toFile( join( images, `${ base }-${ w }.webp` ) );
			}
			row.note = row.note || 'variants written';
		} else {
			row.note = 'STALE';
		}
	}

	row.after = bytes.length;
	for ( const w of widths ) {
		const v = join( images, `${ base }-${ w }.webp` );
		row.variants.push( `${ w }: ${ existsSync( v ) ? kb( statSync( v ).size ) : 'missing' }` );
	}
	report.push( row );

	manifest.images[ file ] = {
		width: meta.width,
		height: meta.height,
		variants: widths,
		sha1: sha1( bytes ),
	};
}

for ( const row of report ) {
	const change = row.after === row.before ? kb( row.before ) : `${ kb( row.before ) } -> ${ kb( row.after ) }`;
	console.log( `${ row.file.padEnd( 18 ) } ${ row.size.padEnd( 10 ) } ${ change.padEnd( 22 ) } [${ row.variants.join( ', ' ) }]  ${ row.note }` );
}

// Every re-encode is checked by eye before it is committed: keep the original
// and 100% crops of both versions (the middle of the photograph) to compare.
if ( reencoded.length ) {
	const keep = mkdtempSync( join( tmpdir(), 'industry-reencode-' ) );
	for ( const r of reencoded ) {
		const name = r.file.replace( /\.(webp|jpe?g|png)$/i, '' );
		const width = Math.min( 800, r.width );
		const height = Math.min( 600, r.height );
		const region = { left: Math.floor( ( r.width - width ) / 2 ), top: Math.floor( ( r.height - height ) / 2 ), width, height };
		writeFileSync( join( keep, r.file ), r.original );
		await sharp( r.original ).extract( region ).png().toFile( join( keep, `${ name }-crop-before.png` ) );
		await sharp( r.smaller ).extract( region ).png().toFile( join( keep, `${ name }-crop-after.png` ) );
	}
	console.log( `\nRe-encoded ${ reencoded.map( ( r ) => r.file ).join( ', ' ) }. Before committing, compare <name>-crop-before.png with <name>-crop-after.png in ${ keep } at 100%, by eye. If you can see a difference, copy the original back from that folder and take the photograph out of REENCODE.` );
}

// One line per photograph, so a diff shows which one changed.
const json = '{\n\t"generator": ".dev/build_images.mjs",\n\t"images": {\n' +
	Object.entries( manifest.images ).map( ( [ file, data ] ) => `\t\t${ JSON.stringify( file ) }: ${ JSON.stringify( data ) }` ).join( ',\n' ) +
	'\n\t}\n}\n';
if ( check ) {
	const current = existsSync( manifestFile ) ? readFileSync( manifestFile, 'utf8' ) : '';
	if ( stale || current !== json ) {
		console.error( `\n${ stale } photograph(s) need variants, or the manifest is out of date: run node .dev/build_images.mjs` );
		process.exit( 1 );
	}
	console.log( '\nAll variants and the manifest are current.' );
} else {
	writeFileSync( manifestFile, json );
	console.log( `\n${ Object.keys( manifest.images ).length } photographs; manifest written to assets/images/manifest.json` );
}
