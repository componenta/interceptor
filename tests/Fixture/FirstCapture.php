<?php

declare(strict_types=1);

use Componenta\Interceptor\CallableContext;
use Componenta\Interceptor\CallbackInterceptorFactory;
use Componenta\Interceptor\ContextHandler;
use Componenta\Interceptor\Tests\Fixture\PassThroughExecutor;

require dirname(__DIR__) . '/bootstrap.php';

final class FirstCaptureTarget
{
    public static function selected(): void { echo 'selected'; }
    public static function changed(): void { echo 'changed'; }
}

$entry = $argv[1];
class_exists($entry === 'context' ? CallableContext::class : CallbackInterceptorFactory::class);
$method = 'selected';
$target = ['FirstCaptureAlias', &$method];
spl_autoload_register(static function (string $name) use (&$method): void {
    $method = 'changed';
    if ($name === 'FirstCaptureAlias') {
        class_alias(FirstCaptureTarget::class, $name);
    }
}, prepend: true);

if ($entry === 'context') {
    $context = new CallableContext($target);
    ($context->getCallable())();
} else {
    $interceptor = $entry === 'around'
        ? CallbackInterceptorFactory::around($target, static fn (): null => null)
        : CallbackInterceptorFactory::$entry($target);
    $handler = new ContextHandler(new PassThroughExecutor());
    $context = new CallableContext($entry === 'catch'
        ? static fn (): never => throw new RuntimeException('expected')
        : static fn (): null => null);
    $interceptor->intercept($context, $handler);
}

if ($method !== 'changed') {
    throw new LogicException('Expected application autoload to change the original slot.');
}
