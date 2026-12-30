<?php

declare(strict_types=1);

namespace SuperKernel\Mimic\Contract;

use RuntimeException;
use SuperKernel\Mimic\Source\SourceFile;
use Throwable;

/**
 * Turns a source file into a path from which PHP can load its transformed code.
 *
 * MimicFactory selects the bundled FileDriver or StreamDriver; a driver of your own implements this interface.
 */
interface MimicDriverInterface
{
    /**
     * Prepares transformed source without executing it or registering an autoloader.
     *
     * @return non-empty-string|null A loadable path, or null when cache publication is unavailable
     *
     * @throws Throwable        When source transformation fails; the original failure propagates unchanged
     * @throws RuntimeException When the stream protocol cannot be registered
     */
    public function prepare(SourceFile $source): ?string;
}
