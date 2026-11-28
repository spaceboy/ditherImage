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
    /** @var array<int, array<int, int>> Image colors map. */
    protected array $map = [];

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

        $this->map = [];
        for ($y = 0; $y < $height; ++$y) {
            for ($x = 0; $x < $width; ++$x) {
                $this->map[$y][$x] = imagecolorat($image, $x, $y) & 0xFF;
            }
        }

        for ($y = 0; $y < $height; ++$y) {
            for ($x = 0; $x < $width; ++$x) {
                $old = max(0, min(255, $this->map[$y][$x]));
                $new = $old >= $threshold ? 255 : 0;
                $this->map[$y][$x] = $new;
                $this->ditherPixel($x, $y, $old - $new);
            }
        }

        for ($y = 0; $y < $height; ++$y) {
            for ($x = 0; $x < $width; ++$x) {
                imagesetpixel($image, $x, $y, ($this->map[$y][$x] === 255 ? $whiteColor : $blackColor));
            }
        }

        return $image;
    }

    /**
     * Spread quantization error to neighbours (pixels outside the image are skipped).
     *
     * @param int                         $x
     * @param int                         $y
     * @param int                         $error
     * @param int                         $divisor
     * @param array<int, array<int, int>> $kernel  List of [dx, dy, weight].
     *
     * @return void
     */
    protected function spread(int $x, int $y, int $error, int $divisor, array $kernel): void
    {
        foreach ($kernel as [$dx, $dy, $weight]) {
            $nx = $x + $dx;
            $ny = $y + $dy;
            if ($nx < 0 || $nx >= $this->width || $ny < 0 || $ny >= $this->height) {
                continue;
            }
            $this->map[$ny][$nx] += (int) round($error * $weight / $divisor);
        }
    }

    /**
     * Dithering method.
     *
     * @param int $x
     * @param int $y
     * @param int $error
     *
     * @return void
     */
    abstract protected function ditherPixel(int $x, int $y, int $error): void;
}
