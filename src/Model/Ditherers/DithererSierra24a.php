<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Ditherers;

/**
 * Implementation of Sierra 2-4a dithering.
 *
 * @author  Spaceboy <jiri.votocek@centrum.cz>
 * @licence MIT
 */
final class DithererSierra24a extends ADitherer
{
    /** @inheritDoc */
    protected const DIVISOR = 4;

    /** @inheritDoc */
    protected const KERNEL = [
        [1, 0, 2],
        [-1, 1, 1],
        [0, 1, 1],
    ];
}
