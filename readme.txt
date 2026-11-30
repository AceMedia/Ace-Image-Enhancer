=== Ace Image Enhancer ===
Contributors: shanerounce
Tags: images, webp, avif, svg, performance
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.4.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds modern image handling (WebP/AVIF) with configurable settings and secure SVG upload support with XSS sanitization.

== Description ==

Adds modern image handling (WebP/AVIF) with configurable settings and secure SVG upload support with XSS sanitization.

With a retained JPEG or PNG and a matching modern copy, Lens can offer both in a responsive picture. The browser picks the format from the same HTML, including pages served from Ace Redis Cache. Existing picture elements keep their own sources. On WordPress with template enhancement this covers the rendered page. Earlier versions with the HTML Tag Processor apply it to post content.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install the zip from Plugins > Add New.
2. Activate it through the Plugins screen.
3. Configure image conversion and optional SVG tools under Media > Image Enhancer.
4. SVG uploads require PHP DOM. Raster conversions require a working WordPress image editor with support for the selected format.

== Frequently Asked Questions ==

= Where do I report a bug or ask for a feature? =

Open an issue on the plugin's GitHub repository.

== Changelog ==

= 1.4.4 =
* Serve WebP or AVIF in a typed picture source with the retained JPEG or PNG as the browser fallback.
* Keep responsive sizes, dimensions and loading attributes. Record original filenames during reprocessing.
* Build the release ZIP using the version in the plugin header.

= 1.4.3 =
* Let WordPress read WebP EXIF orientation, credit and copyright on PHP 8.6 with EXIF enabled.
* Keep older PHP behaviour and existing image types unchanged.

= 1.4.2.1 =
* Offer the PHP 8.6 WebP EXIF hook on the preceding 1.4.2 media-selection profile.
* Preserve that profile for feature-only canary upgrades; main remains on 1.4.3.

= 1.4.2 =
* Keep avatar discovery requests read-only while retaining legacy URL lookup.

= 1.4.1 =
* Harden SVG uploads, sideloads and editing with a DOM allowlist.
* Check attachment permissions and keep file operations inside uploads.
* Reject filename collisions and roll back incomplete file renames.
* Fix editor save controls and PHP 8.5 resource compatibility.

== Privacy and external services ==

Image conversion and SVG editing run locally. The plugin does not send images, account details or site content to an external service. The bundled SVG-Edit editor is distributed under the MIT licence in svgedit/LICENSE-MIT.txt. Its upstream source and build instructions are available at https://github.com/SVG-Edit/svgedit. The embedded editor can store preferences and artwork in the browser when you choose its local storage option.

== SVG limitations ==

SVG uploads are limited to 5 MB. Compressed SVGZ, scripts, styles, embedded documents, animation and external references are rejected. Basic shapes, text, gradients and local icon references are supported. Disable SVG uploads in settings to reject new SVG files. Existing files are not rewritten automatically.

Bulk processing and site-wide rename operations require an administrator. Individual attachments must also be editable by the current user. Renaming changes public URLs, so arrange redirects where needed. No images are changed merely by activating the plugin.
