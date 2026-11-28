<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Floyd-Steinberg dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererFloydSteinberg extends ADitherer
{
    /** @inheritDoc */
    protected const DIVISOR = 16;

    /** @inheritDoc */
    protected const KERNEL = [
        [1, 0, 7],
        [-1, 1, 3],
        [0, 1, 5],
        [1, 1, 1],
    ];
}
