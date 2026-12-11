<?php

declare(strict_types=1);

namespace Mireo\RepeatableFields\FlowQueryOperations;

use Mireo\RepeatableFields\Service\NodePropertyHelper;
use Neos\ContentRepository\Core\Projection\ContentGraph\Node;
use Neos\ContentRepository\NodeAccess\FlowQueryOperations\PropertyOperation as NodeAccessPropertyOperation;
use Neos\Eel\FlowQuery\FlowQuery;
use Neos\Flow\Annotations as Flow;

/**
 * Returns repeatable properties as converted Repeatable objects.
 *
 * Neos 9 nodes cannot be intercepted with AOP anymore, so this operation
 * replaces the former aspect on Node::getProperty(). All other properties are
 * handled by the default property operation.
 *
 * Usage: ${q(node).property('repeatableProperty')} or
 *        ${q(node).property('repeatableProperty.fieldName')}
 */
class PropertyOperation extends NodeAccessPropertyOperation
{
    protected static $priority = 110;

    #[Flow\Inject]
    protected NodePropertyHelper $nodePropertyHelper;

    public function evaluate(FlowQuery $flowQuery, array $arguments): mixed
    {
        $context = $flowQuery->getContext();
        $propertyPath = $arguments[0] ?? null;
        if (is_string($propertyPath) && isset($context[0]) && $context[0] instanceof Node) {
            if ($this->nodePropertyHelper->isRepeatableProperty($context[0], $propertyPath)) {
                return $this->nodePropertyHelper->getRepeatableValue($context[0], $propertyPath);
            }
        }

        return parent::evaluate($flowQuery, $arguments);
    }
}
