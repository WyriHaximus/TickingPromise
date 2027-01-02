<?php

declare(strict_types=1);

use React\Promise\PromiseInterface;

use function PHPStan\Testing\assertType;
use function WyriHaximus\React\futureFunctionPromise;
use function WyriHaximus\React\futurePromise;
use function WyriHaximus\React\tickingFuturePromise;
use function WyriHaximus\React\tickingPromise;
use function WyriHaximus\React\timedPromise;

assertType(PromiseInterface::class . '<bool>', futurePromise(true));
assertType(PromiseInterface::class . '<null>', futurePromise());

assertType(PromiseInterface::class . '<bool>', timedPromise(1, true));
assertType(PromiseInterface::class . '<null>', timedPromise(1));

assertType(PromiseInterface::class . '<bool>', tickingPromise(1, static function (): void {
}, true));
assertType(PromiseInterface::class . '<null>', tickingPromise(1, static function (): void {
}));

assertType(PromiseInterface::class . '<null>', tickingFuturePromise(static function (): void {
}, true));
assertType(PromiseInterface::class . '<null>', tickingFuturePromise(static function (): void {
}));

/**
 * Ultimatally this should be `PromiseInterface<void>` but that's not possible yet.
 */
assertType(PromiseInterface::class . '<void|true>', futureFunctionPromise(true, static function (): void {
}));
