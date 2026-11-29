<?php
/**
 * Nette，exceptions
 */

/**
 * This file is part of the Nette Framework (https://nette.org)
 * Copyright (c) 2004 David Grudl (https://davidgrudl.com)
 */

declare(strict_types=1);

namespace Nette;


/**
 * The value is outside the allowed range.
 * 该值超出了允许的范围
 */
class ArgumentOutOfRangeException extends \InvalidArgumentException
{
}


/**
 * The object is in a state that does not allow the requested operation.
 * 对象处于不允许所请求操作的状态
 */
class InvalidStateException extends \RuntimeException
{
}


/**
 * The requested feature is not implemented.
 * 请求的特性未实现
 */
class NotImplementedException extends \LogicException
{
}


/**
 * The requested operation is not supported.
 * 请求的操作不被支持
 */
class NotSupportedException extends \LogicException
{
}


/**
 * The requested feature is deprecated and no longer available.
 * 请求的特性已弃用，不再可用。
 */
class DeprecatedException extends NotSupportedException
{
}


/**
 * Cannot access the requested class property or method.
 * 无法访问请求的类属性或方法
 */
class MemberAccessException extends \Error
{
}


/**
 * Failed to read from or write to a file or stream.
 * 读取或写入文件或流失败
 */
class IOException extends \RuntimeException
{
}


/**
 * The requested file does not exist.
 * 请求的文件不存在
 */
class FileNotFoundException extends IOException
{
}


/**
 * The requested directory does not exist.
 * 请求的目录不存在
 */
class DirectoryNotFoundException extends IOException
{
}


/**
 * The provided argument has invalid type or format.
 * 提供的参数具有无效的类型或格式
 */
class InvalidArgumentException extends \InvalidArgumentException
{
}


/**
 * The requested array or collection index does not exist.
 * 请求的数组或集合索引不存在
 */
class OutOfRangeException extends \OutOfRangeException
{
}


/**
 * The returned value has unexpected type or format.
 * 返回值具有意外的类型或格式
 */
class UnexpectedValueException extends \UnexpectedValueException
{
}


/**
 * Houston, we have a problem.
 * Houston，我们有麻烦了。
 */
class ShouldNotHappenException extends \LogicException
{
}
