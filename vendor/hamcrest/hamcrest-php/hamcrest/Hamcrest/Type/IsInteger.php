<?php
/**
 * Hamcrest，类型，是否整型
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is an integer.
 * 测试值是否为整数。
 */
class IsInteger extends IsTypeOf
{

    /**
     * Creates a new instance of IsInteger
	 * 创建IsInteger的新实例
     */
    public function __construct()
    {
        parent::__construct('integer');
    }

    /**
     * Is the value an integer?
	 * 该值是整数吗？
     *
     * @factory intValue
     */
    public static function integerValue()
    {
        return new self;
    }
}
