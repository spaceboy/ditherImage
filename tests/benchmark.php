<?php declare(strict_types = 1);

require __DIR__ . '/../vendor/autoload.php';

use Spaceboy\DitherImage\Model\Ditherers\DithererAtkinson;
use Spaceboy\DitherImage\Model\Ditherers\DithererBurkes;
use Spaceboy\DitherImage\Model\Ditherers\DithererFloydSteinberg;
use Spaceboy\DitherImage\Model\Ditherers\DithererJarvis;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra2;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra24a;
use Spaceboy\DitherImage\Model\Ditherers\DithererSierra3;
use Spaceboy\DitherImage\Model\Ditherers\DithererStucki;
use Spaceboy\DitherImage\Model\RgbColor;

$width = (int) ($argv[1] ?? 800);
$height = (int) ($argv[2] ?? 600);
$runs = (int) ($argv[3] ?? 3);

function makeImage(int $w, int $h): GdImage
{
    mt_srand(42);
    $image = imagecreatetruecolor($w, $h);
    for ($y = 0; $y < $h; ++$y) {
        for ($x = 0; $x < $w; ++$x) {
            $r = (int) (255 * $x / $w);
            $g = (int) (255 * $y / $h);
            $b = mt_rand(0, 255);
            imagesetpixel($image, $x, $y, ($r << 16) | ($g << 8) | $b);
        }
    }

    return $image;
}

$black = new RgbColor('#000');
$white = new RgbColor('#fff');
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

echo "Image {$width}x{$height}, best of $runs\n";
foreach ($classes as $name => $class) {
    $best = INF;
    $hash = '';
    for ($i = 0; $i < $runs; ++$i) {
        $image = makeImage($width, $height);
        $start = hrtime(true);
        $result = (new $class($image))->dither(127, $black, $white);
        $best = min($best, (hrtime(true) - $start) / 1e9);
        $bits = '';
        for ($y = 0; $y < $height; ++$y) {
            for ($x = 0; $x < $width; ++$x) {
                $bits .= (imagecolorat($result, $x, $y) & 0xFF) === 255 ? '1' : '0';
            }
        }
        $hash = md5($bits);
    }
    printf("%-15s %8.3f s  %s\n", $name, $best, $hash);
}
