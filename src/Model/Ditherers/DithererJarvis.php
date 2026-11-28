<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Jarvis-Judice-Ninke dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererJarvis extends ADitherer
{
    /** @inheritDoc */
    protected function ditherPixel(int $x, int $y, int $error): void
    {
        $this->spread(
            $x,
            $y,
            $error,
            48,
            [
                [1, 0, 7],
                [2, 0, 5],
                [-2, 1, 3],
                [-1, 1, 5],
                [0, 1, 7],
                [1, 1, 5],
                [2, 1, 3],
                [-2, 2, 1],
                [-1, 2, 3],
                [0, 2, 5],
                [1, 2, 3],
                [2, 2, 1],
            ]
        );
    }
}
