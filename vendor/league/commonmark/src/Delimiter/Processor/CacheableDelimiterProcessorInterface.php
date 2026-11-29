<?php
/**
 * League，CommonMark，分隔符，处理器，可缓存分隔符处理器接口
 */

declare(strict_types=1);

/*
 * This file is part of the league/commonmark package.
 *
 * (c) Colin O'Dell <colinodell@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace League\CommonMark\Delimiter\Processor;

use League\CommonMark\Delimiter\DelimiterInterface;

/**
 * Special marker interface for delimiter processors that return dynamic values from getDelimiterUse()
 * 用于从getDelimiterUse（）返回动态值的分隔符处理器的特殊标记接口。
 *
 * In order to guarantee linear performance of delimiter processing, the delimiter stack must be able to
 * cache the lower bound when searching for a matching opener. This gets complicated for delimiter processors
 * that use a dynamic number of characters (like with emphasis and its "multiple of 3" rule).
 */
interface CacheableDelimiterProcessorInterface extends DelimiterProcessorInterface
{
    /**
     * Returns a cache key of the factors that determine the number of characters to use.
	 * 返回决定要使用的字符数的因子的缓存键。
     *
     * In order to guarantee linear performance of delimiter processing, the delimiter stack must be able to
     * cache the lower bound when searching for a matching opener. This lower bound is usually quite simple;
     * for example, with quotes, it's just the last opener with that characted. However, this gets complicated
     * for delimiter processors that use a dynamic number of characters (like with emphasis and its "multiple
     * of 3" rule), because the delimiter length being considered may change during processing because of that
     * dynamic logic in getDelimiterUse(). Therefore, we cannot safely cache the lower bound for these dynamic
     * processors without knowing the factors that determine the number of characters to use.
	 * 为了保证分隔符处理的线性性能,分隔符栈必须能够在搜索匹配器时缓存较低的绑定。
	 * 这个下限通常相当简单；例如，对于引号来说，就是包含该字符的最后一个开始符。
	 * 然而，对于使用动态字符数量的分隔符处理器（如强调符号及其“3的倍数”规则），情况就会变得复杂，因为在处理过程中，由于 getDelimiterUse() 中的动态逻辑，所考虑的分隔符长度可能会发生变化。
	 * 因此，如果我们不知道决定使用字符数量的因素，就无法安全地缓存这些动态处理器的下界。
     *
     * At a minimum, this should include the delimiter character, plus any other factors used to determine
     * the result of getDelimiterUse(). The format of the string is not important so long as it is unique
     * (compared to other processors) and consistent for a given set of factors.
	 * 至少应包含分隔符字符，以及用于确定 getDelimiterUse() 结果的其他任何因素。
	 * 只要字符串格式在与其他处理器相比是唯一的，并且对于给定的一组因素保持一致，其格式就无关紧要。
     *
     * If getDelimiterUse() always returns the same hard-coded value, this method should return just
     * the delimiter character.
	 * 如果 getDelimiterUse() 始终返回相同的硬编码值，那么此方法应仅返回分隔符字符。
     */
    public function getCacheKey(DelimiterInterface $closer): string;
}
