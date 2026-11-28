<?php declare(strict_types = 1);

/**
 * Example of image dithering.
 *
 * @author Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */

use Spaceboy\DitherImage\DitherImage;
use Spaceboy\DitherImage\Model\Exceptions\ADitherImageException;

const TEST_IMAGE = '/test01.png';
const TEST_TRESHOLD = 127;

require_once(__DIR__ . '/../vendor/autoload.php');

$imageFileName = ($argv[1] ?? __DIR__ . TEST_IMAGE);
$imageTreshold = (isset($argv[2]) ? (int) $argv[2] : TEST_TRESHOLD);

$outputDir = __DIR__ . '/output';
if (!is_dir($outputDir) || !is_writable($outputDir)) {
    if(!mkdir($outputDir) && !is_dir($outputDir))
    {
        echo PHP_EOL . "Can't create directory ({$outputDir})." . PHP_EOL;
        exit(1);
    }
}

foreach (
    [
        DitherImage::ATKINSON => 'atkinson',
        DitherImage::BURKES => 'burkes',
        DitherImage::FLOYD_STEINBERG => 'floyd-steinberg',
        DitherImage::JARVIS => 'jarvis',
        DitherImage::SIERRA2 => 'sierra2',
        DitherImage::SIERRA2_4A => 'sierra2-4a',
        DitherImage::SIERRA3 => 'sierra3',
        DitherImage::STUCKI => 'stucki',
    ] as $method => $name
) {
    echo "Processing {$name} method...";
    try {
        $image = DitherImage
            ::fromPng($imageFileName)
            ->setThreshold($imageTreshold)
            ->setBlack('000')
            ->setWhite('fff')
            ->dither($method);
        $outputFileName = __DIR__ . '/output/' . pathinfo($imageFileName, PATHINFO_BASENAME) . '-'. $name . '.png';
        imagepng($image, $outputFileName);
        echo ' Done.' . PHP_EOL;
    }
    catch (ADitherImageException $e) {
        echo PHP_EOL . " - ERROR: {$e->getMessage()}" . PHP_EOL;
    }
}
