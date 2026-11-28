<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Bill Atkinson dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererAtkinson extends ADitherer
{
    /** @inheritDoc */
    protected const DIVISOR = 8;

    /** @inheritDoc */
    protected const KERNEL = [
        [1, 0, 1],
        [2, 0, 1],
        [-1, 1, 1],
        [0, 1, 1],
        [1, 1, 1],
        [0, 2, 1],
    ];
}
