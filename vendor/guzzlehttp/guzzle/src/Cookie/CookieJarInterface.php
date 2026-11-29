<?php
/**
 * GuzzleHttp，Cookie，cookie 压缩接口
 */

namespace GuzzleHttp\Cookie;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Stores HTTP cookies.
 * 存储HTTP cookie。
 *
 * It extracts cookies from HTTP requests, and returns them in HTTP responses.
 * CookieJarInterface instances automatically expire contained cookies when
 * necessary. Subclasses are also responsible for storing and retrieving
 * cookies from a file, database, etc.
 * 它从HTTP请求中提取Cookie，并在HTTP响应中返回。CookieJarInterface实例会在必要时自动过期所包含的Cookie。
 * 子类还负责从文件、数据库等存储和检索Cookie。
 *
 * @see https://docs.python.org/2/library/cookielib.html Inspiration
 *
 * @extends \IteratorAggregate<SetCookie>
 */
interface CookieJarInterface extends \Countable, \IteratorAggregate
{
    /**
     * Create a request with added cookie headers.
	 * 创建一个添加了cookie头的请求。
     *
     * If no matching cookies are found in the cookie jar, then no Cookie
     * header is added to the request and the same request is returned.
	 * 如果在 Cookie 网格中未找到匹配的 Cookie，则不会向请求中添加任何 Cookie 头部，而是返回相同的请求。
     *
     * @param RequestInterface $request Request object to modify.
     *
     * @return RequestInterface returns the modified request.
     */
    public function withCookieHeader(RequestInterface $request): RequestInterface;

    /**
     * Extract cookies from an HTTP response and store them in the CookieJar.
	 * 从HTTP响应中提取cookie并将其存储在CookieJar中
     *
     * @param RequestInterface  $request  Request that was sent
     * @param ResponseInterface $response Response that was received
     */
    public function extractCookies(RequestInterface $request, ResponseInterface $response): void;

    /**
     * Sets a cookie in the cookie jar.
	 * 将饼干放入cookie压缩
     *
     * @param SetCookie $cookie Cookie to set.
     *
     * @return bool Returns true on success or false on failure
     */
    public function setCookie(SetCookie $cookie): bool;

    /**
     * Remove cookies currently held in the cookie jar.
	 * 移除目前保存在cookie压缩包中的cookie。
     *
     * Invoking this method without arguments will empty the whole cookie jar.
     * If given a $domain argument only cookies belonging to that domain will
     * be removed. If given a $domain and $path argument, cookies belonging to
     * the specified path within that domain are removed. If given all three
     * arguments, then the cookie with the specified name, path and domain is
     * removed.
	 * 调用此方法且不传参数将清空整个 Cookie 储存。如果传入 $domain 参数，则仅删除属于该域名的 Cookie。
	 * 如果提供 $domain 和 $path 参数，则会删除该域名下指定路径的 Cookie。如果提供全部三个参数，则会删除具有指定名称、路径和域名的 Cookie。
     *
     * @param string|null $domain Clears cookies matching a domain
     * @param string|null $path   Clears cookies matching a domain and path
     * @param string|null $name   Clears cookies matching a domain, path, and name
     */
    public function clear(?string $domain = null, ?string $path = null, ?string $name = null): void;

    /**
     * Discard all sessions cookies.
	 * 丢弃所有会话cookie。
     *
     * Removes cookies that don't have an expire field or a have a discard
     * field set to true. To be called when the user agent shuts down according
     * to RFC 2965.
	 * 移除没有过期字段或设置discard字段为true的Cookie。根据RFC 2965，当用户代理关闭时调用此函数。
     */
    public function clearSessionCookies(): void;

    /**
     * Converts the cookie jar to an array.
	 * 将cookie压缩转换为数组
     */
    public function toArray(): array;
}
