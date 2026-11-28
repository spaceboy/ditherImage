<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Stucki dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererStucki extends ADitherer
{
    /** @inheritDoc */
    protected function ditherPixel(int $x, int $y, int $error): void
    {
        $this->spread(
            $x,
            $y,
            $error,
            42,
            [
                [1, 0, 8],
                [2, 0, 4],
                [-2, 1, 2],
                [-1, 1, 4],
                [0, 1, 8],
                [1, 1, 4],
                [2, 1, 2],
                [-2, 2, 1],
                [-1, 2, 2],
                [0, 2, 4],
                [1, 2, 2],
                [2, 2, 1],
            ]
        );
    }
}
