<?php

declare(strict_types=1);

namespace Componenta\Interceptor;

/**
 * Intercepts callable execution within a pipeline.
 *
 * An interceptor receives the current execution context and
 * a handler representing the remainder of the pipeline.
 *
 * Implementations may:
 * - perform logic before delegating to the handler
 * - perform logic after the handler returns
 * - short-circuit execution by not delegating further
 *
 * Each call to the handler executes the remaining chain again. The interceptor
 * is responsible for any repeated effects. Do not retain the handler or the
 * context beyond execution.
 */
interface InterceptorInterface
{
    /**
     * Intercept callable execution.
     *
     * @param CallableContextInterface $context Callable execution context.
     * @param ContextHandlerInterface $handler Continuation of execution.
     *
     * @return mixed Execution result.
     */
    public function intercept(
        CallableContextInterface $context,
        ContextHandlerInterface $handler
    ): mixed;
}
