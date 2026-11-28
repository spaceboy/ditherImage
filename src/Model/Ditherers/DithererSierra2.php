<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Sierra 2 dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererSierra2 extends ADitherer
{
    /** @inheritDoc */
    protected const DIVISOR = 16;

    /** @inheritDoc */
    protected const KERNEL = [
        [1, 0, 4],
        [2, 0, 3],
        [-2, 1, 1],
        [-1, 1, 2],
        [0, 1, 3],
        [1, 1, 2],
        [2, 1, 1],
    ];
}
