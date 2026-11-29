<?php

declare(strict_types=1);

namespace Componenta\Interceptor\Internal;

use Componenta\Reflection\CallableInspector;
use TypeError;

/** @internal Preserves the interceptor's throwing, representation-preserving contract. */
final class NativeCallable
{
    private function __construct() {}

    /** @param callable|string|array<array-key, mixed> $target */
    public static function capture(callable|string|array $target): callable
    {
        return CallableInspector::tryInspect($target, deferAbstractDispatch: false)
            ?? throw new TypeError('Expected a valid PHP callable.');
    }
}
