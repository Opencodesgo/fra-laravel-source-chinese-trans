<?php
/**
 * Hamcrest，类型，是否资源
 */

namespace Hamcrest\Type;

/*
 Copyright (c) 2010 hamcrest.org
 */
use Hamcrest\Core\IsTypeOf;

/**
 * Tests whether the value is a resource.
 * 测试该值是否为资源。
 */
class IsResource extends IsTypeOf
{

    /**
     * Creates a new instance of IsResource
	 * 创建一个新的IsResource实例
     */
    public function __construct()
    {
        parent::__construct('resource');
    }

    /**
     * Is the value a resource?
	 * 这个值是一种资源吗？
     *
     * @factory
     */
    public static function resourceValue()
    {
        return new self;
    }
}
