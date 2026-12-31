# Watermark

A PHP class that adds image or text watermarks to JPG, PNG and WebP images. Source images are never changed.

**Class:** `web-components/watermark/class/ImageWatermarker.php`
**Examples:** `web-components/watermark/garage-buildings/`
**Full reference:** `web-components/watermark/class/README.txt`

Needs PHP 8.0 or later with the GD extension.

## How to use

1. Put the original images in a `source` folder.
2. Create a script like the example below, next to the `source` folder.
3. Run it from the command line or the browser. The new images are saved in `destination`.

New file names are lowercase with dashes: `Metal Garage.jpg` becomes `metal-garage.jpg`.

## Example

This script sits in `web-components/watermark/garage-buildings/`. Change the paths to match your project.

```php
<?php

require_once __DIR__ . '/../class/ImageWatermarker.php';

$watermarker = new ImageWatermarker([
    'source'      => __DIR__ . '/source',
    'destination' => __DIR__ . '/destination',
    'recursive'   => true,
    'watermarks'  => [
        [
            'type'          => 'image',
            'path'          => __DIR__ . '/watermarks/watermark.png',
            'position'      => 'center',
            'width_percent' => 30,
            'opacity'       => 40,
        ],
    ],
]);

print_r($watermarker->watermarkAll());
```

## Main options

| Option | Default | Effect |
|---|---|---|
| `recursive` | `false` | Includes images in subfolders |
| `overwrite` | `true` | Replaces images that already exist in `destination` |
| `jpeg_quality`, `webp_quality` | `95` | Output quality |
| `png_compression` | `6` | PNG compression level |

Each watermark also accepts `position`, `opacity` and `margin`. Text watermarks use `'type' => 'text'` with `text`, `font` (a `.ttf` file), `font_size` and `color`.

## Problems

**"processed" is 0:** the images are probably in a subfolder. Set `'recursive' => true`.

## Accessibility

The script has no interface. When you show the images on a page, describe them in `alt` text.
