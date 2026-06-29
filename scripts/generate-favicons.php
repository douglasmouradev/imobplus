<?php

function writeIco(array $pngPaths, string $icoPath): void
{
    $count = count($pngPaths);
    $header = pack('vvv', 0, 1, $count);
    $entries = '';
    $images = '';
    $offset = 6 + (16 * $count);

    foreach ($pngPaths as $pngPath) {
        $png = file_get_contents($pngPath);
        $size = getimagesize($pngPath);
        $width = $size[0];
        $height = $size[1];

        $entries .= pack(
            'CCCCvvVV',
            $width >= 256 ? 0 : $width,
            $height >= 256 ? 0 : $height,
            0,
            0,
            1,
            32,
            strlen($png),
            $offset
        );

        $images .= $png;
        $offset += strlen($png);
    }

    file_put_contents($icoPath, $header.$entries.$images);
}

$base = __DIR__.'/../public/images';
$logoPath = $base.'/logo.png';
$publicRoot = __DIR__.'/../public';

if (! is_file($logoPath)) {
    fwrite(STDERR, "logo.png not found at {$logoPath}\n");
    exit(1);
}

$source = imagecreatefrompng($logoPath);

if ($source === false) {
    fwrite(STDERR, "Could not read logo.png\n");
    exit(1);
}

$sourceWidth = imagesx($source);
$sourceHeight = imagesy($source);

foreach ([16 => 'favicon-16x16.png', 32 => 'favicon-32x32.png', 180 => 'apple-touch-icon.png'] as $size => $filename) {
    $img = imagecreatetruecolor($size, $size);
    imagealphablending($img, false);
    imagesavealpha($img, true);

    $transparent = imagecolorallocatealpha($img, 0, 0, 0, 127);
    imagefilledrectangle($img, 0, 0, $size, $size, $transparent);

    imagecopyresampled($img, $source, 0, 0, 0, 0, $size, $size, $sourceWidth, $sourceHeight);
    imagepng($img, $base.'/'.$filename);
}

writeIco([
    $base.'/favicon-16x16.png',
    $base.'/favicon-32x32.png',
], $publicRoot.'/favicon.ico');

echo "Favicons generated from logo.png.\n";
