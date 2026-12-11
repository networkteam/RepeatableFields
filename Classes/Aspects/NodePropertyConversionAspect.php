<?php

declare(strict_types=1);

namespace Mireo\RepeatableFields\Aspects;

use Mireo\RepeatableFields\Model\RepeatableValue;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Aop\JoinPointInterface;

/**
 * The Neos UI converts property values only to types known to the object manager.
 * "repeatable" is not one, so the raw array would reach the content repository,
 * which rejects it. This wraps the raw value for repeatable properties instead.
 *
 * @Flow\Aspect
 */
class NodePropertyConversionAspect
{
    /**
     * @Flow\Around("method(Neos\Neos\Ui\Domain\Service\NodePropertyConversionService->convert())")
     */
    public function wrapRepeatableValue(JoinPointInterface $joinPoint): mixed
    {
        $propertyType = (string)$joinPoint->getMethodArgument('propertyType');
        $rawValue = $joinPoint->getMethodArgument('rawValue');

        if (strtolower(ltrim($propertyType, '\\')) === 'repeatable' && $rawValue !== null) {
            return RepeatableValue::fromRawValue($rawValue);
        }

        return $joinPoint->getAdviceChain()->proceed($joinPoint);
    }
}
