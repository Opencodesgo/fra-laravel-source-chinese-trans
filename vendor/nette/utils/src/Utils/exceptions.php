<?php
/**
 * Nette，Utils，exceptions
 */

/**
 * This file is part of the Nette Framework (https://nette.org)
 * Copyright (c) 2004 David Grudl (https://davidgrudl.com)
 */

declare(strict_types=1);

namespace Nette\Utils;


/**
 * An error occurred while working with the image.
 * 处理映像时发生错误
 */
class ImageException extends \Exception
{
}


/**
 * The image file is invalid or in an unsupported format.
 * 图像文件无效或格式不受支持
 */
class UnknownImageFileException extends ImageException
{
}


/**
 * JSON encoding or decoding failed.
 * JSON编码或解码失败
 */
class JsonException extends \JsonException
{
}


/**
 * Regular expression pattern or execution failed.
 * 正则表达式模式或执行失败
 */
class RegexpException extends \Exception
{
}


/**
 * Type validation failed. The value doesn't match the expected type constraints.
 * 类型验证失败。该值与预期的类型约束不匹配。
 */
class AssertionException extends \Exception
{
}
