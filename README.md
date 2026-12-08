# WordPress Block Toolkit

A native Gutenberg addon with eight custom blocks and styling extensions for core blocks. No Elementor or external frontend libraries required.

## Requirements
WordPress 6.5+, PHP 7.4+. Modern browser. Runtime compatibility must be verified on a staging site.

## Installation
Upload the release ZIP via Plugins > Add New > Upload Plugin, activate it, and open Block Toolkit in the admin menu. Edit a page using the Block Editor, open the inserter, and search for WordPress Block Toolkit or an individual block. Select the block and open the settings sidebar to edit its content and options.

## Blocks
- Advanced Info Box: heading, description, symbol and link.
- Accordion & FAQ: editable question/answer items, native details elements.
- Advanced Tabs: editable text panels, keyboard navigation on the frontend.
- Animated Counter: number, label, prefix, suffix and duration.
- Advanced Post Grid: published posts, category ID, count and columns.
- Notice Box: information, success, warning and error variants.
- Countdown Timer: ISO 8601 date with explicit timezone offset and expiry message.
- Before & After Image: media library images and comparison slider.

## Extensions
Select a core block and open Block Toolkit in the settings sidebar. Set responsive visibility, spacing, border, shadow, hover and entrance animation. These presets apply to the first HTML element of the rendered core block; blocks without a suitable wrapper may not support all effects. Preview the published page at the relevant viewport size. Use WordPress's native device preview; arbitrary per-block CSS is not included.

Disabling a custom block hides it from the inserter while preserving registered existing blocks. Disabling extensions hides their editor controls but preserves saved frontend styles. Deactivating the plugin removes dynamic post grids and interactive behavior; static block HTML generally remains, without plugin styling. Uninstall deletes plugin options, not post content.

## Development
PHP, block.json and browser JavaScript using WordPress packages. No Node build required. The metadata array in assets/editor.js mirrors blocks/*/block.json; keep both synchronized when changing attributes. See TESTING.md before release.

## License
GPL-2.0-or-later.
