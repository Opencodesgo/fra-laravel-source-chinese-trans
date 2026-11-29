<?php
/**
 * Hamcrest，类型，是否双数
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is a float/double.
 * 测试值是否为float/double类型。
 *
 * PHP returns "double" for values of type "float".
 * PHP返回类型“浮动”的值“double”。
 */
class IsDouble extends IsTypeOf
{

    /**
     * Creates a new instance of IsDouble
	 * 创建一个新的IsDouble实例
     */
    public function __construct()
    {
        parent::__construct('double');
    }

    /**
     * Is the value a float/double?
	 * 值是浮动/ double吗?
     *
     * @factory floatValue
     */
    public static function doubleValue()
    {
        return new self;
    }
}
