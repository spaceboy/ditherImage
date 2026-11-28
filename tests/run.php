<?php declare(strict_types = 1);

require __DIR__ . '/../vendor/autoload.php';

use Spaceboy\DitherImage\Model\Ditherers\ADitherer;
use Spaceboy\DitherImage\Model\Ditherers\DithererAtkinson;
use Spaceboy\DitherImage\Model\Ditherers\DithererBurkes;
use Spaceboy\DitherImage\Model\Ditherers\DithererFloydSteinberg;
use Spaceboy\DitherImage\Model\Ditherers\DithererJarvis;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra2;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra24a;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra3;
use Spaceboy\DitherImage\Model\Ditherers\DithererStucki;
use Spaceboy\DitherImage\Model\RgbColor;

$failures = 0;

function check(bool $condition, string $message): void
{
    global $failures;
    if (!$condition) {
        ++$failures;
        echo "FAIL: $message\n";
    }
}

function gray(int $w, int $h, int $value): GdImage
{
    $image = imagecreatetruecolor($w, $h);
    imagefill($image, 0, 0, ($value << 16) | ($value << 8) | $value);

    return $image;
}

/** @return float Ratio of white pixels. */
function whiteRatio(GdImage $image): float
{
    $white = 0;
    $w = imagesx($image);
    $h = imagesy($image);
    for ($y = 0; $y < $h; ++$y) {
        for ($x = 0; $x < $w; ++$x) {
            if ((imagecolorat($image, $x, $y) & 0xFF) === 255) {
                ++$white;
            }
        }
    }

    return $white / ($w * $h);
}

$black = new RgbColor('#000');
$white = new RgbColor('#fff');

/** @var array<string, class-string<ADitherer>> $classes */
$classes = [
    'Atkinson' => DithererAtkinson::class,
    'Burkes' => DithererBurkes::class,
    'FloydSteinberg' => DithererFloydSteinberg::class,
    'Jarvis' => DithererJarvis::class,
    'Sierra2' => DithererSierra2::class,
    'Sierra24a' => DithererSierra24a::class,
    'Sierra3' => DithererSierra3::class,
    'Stucki' => DithererStucki::class,
];

foreach ($classes as $name => $class) {
    // Pure white stays white, pure black stays black.
    $img = (new $class(gray(20, 20, 255)))->dither(128, $black, $white);
    check(whiteRatio($img) === 1.0, "$name: white image must stay white");

    $img = (new $class(gray(20, 20, 0)))->dither(128, $black, $white);
    check(whiteRatio($img) === 0.0, "$name: black image must stay black");

    // Threshold respected for flat images.
    $img = (new $class(gray(10, 10, 100)))->dither(50, $black, $white);
    check(whiteRatio($img) > 0.0, "$name: gray 100 with threshold 50 must have white pixels");

    // Average brightness preserved (error diffusion).
    foreach ([64, 128, 200] as $value) {
        $img = (new $class(gray(64, 64, $value)))->dither(128, $black, $white);
        $ratio = whiteRatio($img);
        $expected = $value / 255;
        // Atkinson and Sierra 2-4a intentionally lose part of the error.
        $tolerance = in_array($name, ['Atkinson'], true) ? 0.30 : 0.08;
        check(abs($ratio - $expected) <= $tolerance, "$name: gray $value ratio $ratio, expected ~$expected");
    }

    // Tiny images must not fail on edges.
    $img = (new $class(gray(1, 1, 130)))->dither(128, $black, $white);
    check(imagesx($img) === 1 && imagesy($img) === 1, "$name: 1x1 image");
}

// Mid-gray with threshold 0: everything white; with threshold 256: everything black.
$img = (new DithererFloydSteinberg(gray(8, 8, 10)))->dither(0, $black, $white);
check(whiteRatio($img) === 1.0, 'threshold 0 gives all white');
$img = (new DithererFloydSteinberg(gray(8, 8, 250)))->dither(256, $black, $white);
check(whiteRatio($img) === 0.0, 'threshold 256 gives all black');

echo $failures === 0 ? "OK\n" : "$failures failure(s)\n";
exit($failures === 0 ? 0 : 1);
