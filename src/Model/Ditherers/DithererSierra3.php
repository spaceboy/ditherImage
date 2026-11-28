<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Sierra 3 dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererSierra3 extends ADitherer
{
    /** @inheritDoc */
    protected function ditherPixel(int $x, int $y, int $error): void
    {
        $this->spread(
            $x,
            $y,
            $error,
            32,
            [
                [1, 0, 5],
                [2, 0, 3],
                [-2, 1, 2],
                [-1, 1, 4],
                [0, 1, 5],
                [1, 1, 4],
                [2, 1, 2],
                [-1, 2, 2],
                [0, 2, 3],
                [1, 2, 2],
            ]
        );
    }
}
