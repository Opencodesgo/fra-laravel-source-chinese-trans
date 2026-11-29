<?php
/**
 * Faker，扩展，生成器感知扩展
 */

declare(strict_types=1);

namespace Faker\Extension;

use Faker\Generator;

/**
 * @experimental This interface is experimental and does not fall under our BC promise
 */
interface GeneratorAwareExtension extends Extension
{
    /**
     * This method MUST be implemented in such a way as to retain the
     * immutability of the extension, and MUST return an instance that has the
     * new Generator.
	 * 此方法必须以保持扩展不可变的方式实现，并且必须返回一个具有新生成器的实例。
     */
    public function withGenerator(Generator $generator): Extension;
}
