<?php
/**
 * DeepCopy，过滤器，主义，Doctrine 代理过滤器
 */

namespace DeepCopy\Filter\Doctrine;

use DeepCopy\Filter\Filter;

/**
 * @final
 */
class DoctrineProxyFilter implements Filter
{
    /**
     * Triggers the magic method __load() on a Doctrine Proxy class to load the
     * actual entity from the database.
	 * 触发 Doctrine 代理类的魔术方法 __load()，从数据库中加载实际实体。
     *
     * {@inheritdoc}
     */
    public function apply($object, $property, $objectCopier)
    {
        $object->__load();
    }
}
