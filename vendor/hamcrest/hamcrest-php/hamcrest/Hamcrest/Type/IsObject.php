<?php
/**
 * Hamcrest，类型，是否对象
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is an object.
 * 测试值是否为对象。
 */
class IsObject extends IsTypeOf
{

    /**
     * Creates a new instance of IsObject
	 * 创建一个新的IsObject实例
     */
    public function __construct()
    {
        parent::__construct('object');
    }

    /**
     * Is the value an object?
	 * 值是否是对象？
     *
     * @factory anObject
     */
    public static function objectValue()
    {
        return new self;
    }
}
