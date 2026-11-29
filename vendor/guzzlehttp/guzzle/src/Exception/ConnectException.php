<?php
/**
 * GuzzleHttp，异常，连接异常
 */

namespace GuzzleHttp\Exception;

use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;

/**
 * Exception thrown when a connection cannot be established.
 * 当无法建立连接时引发的异常。
 *
 * Note that no response is present for a ConnectException
 * 注意,一个ConnectException没有响应。
 */
class ConnectException extends TransferException implements NetworkExceptionInterface
{
    /**
     * @var RequestInterface
     */
    private $request;

    /**
     * @var array
     */
    private $handlerContext;

    public function __construct(
        string $message,
        RequestInterface $request,
        ?\Throwable $previous = null,
        array $handlerContext = []
    ) {
        parent::__construct($message, 0, $previous);
        $this->request = $request;
        $this->handlerContext = $handlerContext;
    }

    /**
     * Get the request that caused the exception
	 * 获取引起异常的请求
     */
    public function getRequest(): RequestInterface
    {
        return $this->request;
    }

    /**
     * Get contextual information about the error from the underlying handler.
	 * 从底层处理程序获取有关错误的上下文信息
     *
     * The contents of this array will vary depending on which handler you are
     * using. It may also be just an empty array. Relying on this data will
     * couple you to a specific handler, but can give more debug information
     * when needed.
	 * 这个数组的内容会根据您使用的处理器的不同而有所不同。它也可能只是一个空数组。
	 * 依赖此数据将使您适应特定的处理程序,但在需要时可以提供更多的调试信息。
     */
    public function getHandlerContext(): array
    {
        return $this->handlerContext;
    }
}
