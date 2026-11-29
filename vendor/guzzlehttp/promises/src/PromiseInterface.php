<?php
/**
 * GuzzleHttp，Promise，承诺接口
 */

declare(strict_types=1);

namespace GuzzleHttp\Promise;

/**
 * A promise represents the eventual result of an asynchronous operation.
 * 承诺表示异步操作的最终结果。
 *
 * The primary way of interacting with a promise is through its then method,
 * which registers callbacks to receive either a promise’s eventual value or
 * the reason why the promise cannot be fulfilled.
 * 与承诺交互的主要方式是通过其 then 方法，该方法注册回调函数，以接收承诺最终的值，或获取承诺无法兑现的原因。
 *
 * @see https://promisesaplus.com/
 */
interface PromiseInterface
{
    public const PENDING = 'pending';
    public const FULFILLED = 'fulfilled';
    public const REJECTED = 'rejected';

    /**
     * Appends fulfillment and rejection handlers to the promise, and returns
     * a new promise resolving to the return value of the called handler.
	 * 将满足和拒绝处理程序附加到 Promise 上，并返回一个新的 Promise，该 Promise 的结果为调用的处理程序的返回值。
     *
     * @param callable $onFulfilled Invoked when the promise fulfills.
     * @param callable $onRejected  Invoked when the promise is rejected.
     */
    public function then(
        ?callable $onFulfilled = null,
        ?callable $onRejected = null
    ): PromiseInterface;

    /**
     * Appends a rejection handler callback to the promise, and returns a new
     * promise resolving to the return value of the callback if it is called,
     * or to its original fulfillment value if the promise is instead
     * fulfilled.
	 * 将一个拒绝处理程序回调函数附加到 Promise 上，并返回一个新的 Promise：如果回调函数被调用，则该 Promise 解决为回调函数的返回值；如果 Promise 被成功解决，则解为原始的解决值。
     *
     * @param callable $onRejected Invoked when the promise is rejected.
     */
    public function otherwise(callable $onRejected): PromiseInterface;

    /**
     * Get the state of the promise ("pending", "rejected", or "fulfilled").
	 * 获得承诺的状态(“未决的”、“拒绝的”或“实现”)。
     *
     * The three states can be checked against the constants defined on
     * PromiseInterface: PENDING, FULFILLED, and REJECTED.
	 * 这三个状态可以检查在PromiseInterface中定义的常量:PENDING、实现和拒绝。
     */
    public function getState(): string;

    /**
     * Resolve the promise with the given value.
	 * 用给定的值解析promise
     *
     * @param mixed $value
     *
     * @throws \RuntimeException if the promise is already resolved.
     */
    public function resolve($value): void;

    /**
     * Reject the promise with the given reason.
	 * 用给定的理由拒绝承诺
     *
     * @param mixed $reason
     *
     * @throws \RuntimeException if the promise is already resolved.
     */
    public function reject($reason): void;

    /**
     * Cancels the promise if possible.
	 * 如果可能，取消承诺。
     *
     * @see https://github.com/promises-aplus/cancellation-spec/issues/7
     */
    public function cancel(): void;

    /**
     * Waits until the promise completes if possible.
	 * 如果可能的话，等待直到承诺完成。
     *
     * Pass $unwrap as true to unwrap the result of the promise, either
     * returning the resolved value or throwing the rejected exception.
	 * 将$ unwrap作为实现承诺的结果,要么返回解析值,要么抛出拒绝的异常。
     *
     * If the promise cannot be waited on, then the promise will be rejected.
	 * 如果承诺不能等待,那么承诺将被拒绝。
     *
     * @return mixed
     *
     * @throws \LogicException if the promise has no wait function or if the
     *                         promise does not settle after waiting.
     */
    public function wait(bool $unwrap = true);
}
