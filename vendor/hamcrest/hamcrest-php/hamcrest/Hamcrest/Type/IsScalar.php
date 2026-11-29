<?php
/**
 * Hamcrest，类型，是否 Scalar
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is a scalar (boolean, integer, double, or string).
 * 测试值是否是标量（布尔值、整数、双精度值或字符串）。
 */
class IsScalar extends IsTypeOf
{

    public function __construct()
    {
        parent::__construct('scalar');
    }

    public function matches($item)
    {
        return is_scalar($item);
    }

    /**
     * Is the value a scalar (boolean, integer, double, or string)?
	 * 值是标量（布尔型、整型、双精度或字符串）吗？
     *
     * @factory
     */
    public static function scalarValue()
    {
        return new self;
    }
}
