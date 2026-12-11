<?php

namespace Mireo\RepeatableFields\Aspects;

use Mireo\RepeatableFields\Model\Repeatable;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Aop\JoinPointInterface;

/**
 * Routes conversions to the "repeatable" type to the RepeatableConverter
 *
 * @Flow\Scope("singleton")
 * @Flow\Aspect
 */
class PropertyMapperAspect
{
    /**
     * @Flow\Before("method(Neos\Flow\Property\PropertyMapper->findFirstEligibleTypeConverterInObjectHierarchy())")
     * @param JoinPointInterface $joinPoint The current joinpoint
     * @return void
     */
    public function findFirstEligibleTypeConverterInObjectHierarchy(JoinPointInterface $joinPoint)
    {
        $targetType = $joinPoint->getMethodArgument('targetType');
        if ($targetType == 'repeatable' || $targetType == Repeatable::class) {
            $joinPoint->setMethodArgument('sourceType', 'repeatable');
            $joinPoint->setMethodArgument('targetType', Repeatable::class);
        }
    }
}
