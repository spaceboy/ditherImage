<?php declare(strict_types = 1);

namespace Spaceboy\DitherImage\Model\Exceptions;

/**
 * 'Runtime' Exception.
 *
 * @copyright 2026 Sportisimo s.r.o.
 * @package   Spaceboy\DitherImage\Model\Exceptions
 * @author    Jiri Votocek
 * @since     2026-11-28
 */
final class RuntimeException extends ADitherImageException
{
    /** @inheritDoc */
    protected const MESSAGE = 'Error while creating or reading image: %s';
}
