<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

use GdImage;
use Spaceboy\DitherImage\Model\Exceptions\ADitherImageException;
use Spaceboy\DitherImage\Model\Exceptions\RuntimeException;
use Spaceboy\DitherImage\Model\RgbColor;

/**
 * Parent of ditherers.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
abstract class ADitherer
{
    /** @var int Divisor of the error diffusion kernel. */
    protected const DIVISOR = 1;

    /** @var array<int, array<int, int>> Error diffusion kernel, list of [dx, dy, weight]. */
    protected const KERNEL = [];

    /** @var int Image height. */
    protected int $height;

    /** @var int Image width. */
    protected int $width;

    /**
     * Constructor.
     *
     * @param GdImage $image
     */
    public function __construct(protected GdImage $image)
    {
        $this->width = imagesx($image);
        $this->height = imagesy($image);
    }

    /**
     * Dithers image.
     *
     * @param int      $threshold
     * @param RgbColor $black
     * @param RgbColor $white
     *
     * @return GdImage
     * @throws ADitherImageException
     */
    public function dither(int $threshold, RgbColor $black, RgbColor $white): GdImage
    {
        $image = $this->image;

        if (imagefilter($image, IMG_FILTER_GRAYSCALE) === false) {
            RuntimeException::throw('GD Image error (imageFilter IMG_FILTER_GRAYSCALE).');
        }

        $width = $this->width;
        $height = $this->height;

        $blackColor = $black->colorAllocate($image);
        $whiteColor = $white->colorAllocate($image);

        // Flat map with 2 px padding on both sides and 2 extra rows, so neighbours never need bounds checks.
        $stride = $width + 4;
        $map = array_fill(0, $stride * ($height + 2), 0);

        for ($y = 0; $y < $height; ++$y) {
            $i = $y * $stride + 2;
            for ($x = 0; $x < $width; ++$x) {
                $map[$i++] = imagecolorat($image, $x, $y) & 0xFF;
            }
        }

        $divisor = static::DIVISOR;
        $offsets = [];
        $tables = [];
        foreach (static::KERNEL as $n => [$dx, $dy, $weight]) {
            $offsets[$n] = $dy * $stride + $dx;
            for ($error = -255; $error <= 255; ++$error) {
                $tables[$n][$error + 255] = (int) round($error * $weight / $divisor);
            }
        }
        $count = count($offsets);

        for ($y = 0; $y < $height; ++$y) {
            $i = $y * $stride + 2;
            for ($x = 0; $x < $width; ++$x, ++$i) {
                $old = $map[$i];
                $old = $old < 0 ? 0 : ($old > 255 ? 255 : $old);
                $new = $old >= $threshold ? 255 : 0;
                $map[$i] = $new;
                if ($old === $new) {
                    continue;
                }
                $error = $old - $new + 255;
                for ($n = 0; $n < $count; ++$n) {
                    $map[$i + $offsets[$n]] += $tables[$n][$error];
                }
            }
        }

        for ($y = 0; $y < $height; ++$y) {
            $i = $y * $stride + 2;
            for ($x = 0; $x < $width; ++$x) {
                imagesetpixel($image, $x, $y, ($map[$i++] === 255 ? $whiteColor : $blackColor));
            }
        }

        return $image;
    }
}
