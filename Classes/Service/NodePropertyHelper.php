<?php

namespace Mireo\RepeatableFields\Service;

use Mireo\RepeatableFields\Model\Repeatable;
use Neos\ContentRepository\Core\Projection\ContentGraph\Node;
use Neos\ContentRepositoryRegistry\ContentRepositoryRegistry;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Property\PropertyMapper;
use Neos\Flow\Property\PropertyMappingConfiguration;
use Mireo\RepeatableFields\TypeConverter\RepeatableConverter;

#[Flow\Scope('singleton')]
class NodePropertyHelper
{
    #[Flow\Inject]
    protected PropertyMapper $propertyMapper;

    #[Flow\Inject]
    protected ContentRepositoryRegistry $contentRepositoryRegistry;

    /**
     * Whether the first segment of the property path is a property of type "repeatable"
     */
    public function isRepeatableProperty(Node $node, string $propertyPath): bool
    {
        $propertyName = explode('.', $propertyPath)[0];
        $nodeType = $this->contentRepositoryRegistry->get($node->contentRepositoryId)
            ->getNodeTypeManager()
            ->getNodeType($node->nodeTypeName);
        if ($nodeType === null || !$nodeType->hasProperty($propertyName)) {
            return false;
        }
        return strtolower($nodeType->getPropertyType($propertyName)) === 'repeatable';
    }

    /**
     * @return Repeatable|mixed the converted repeatable, or the value at the sub path if one is given
     * @throws \Neos\Flow\Property\Exception
     * @throws \Neos\Flow\Security\Exception
     */
    public function getRepeatableValue(Node $node, string $propertyPath)
    {
        $nodeType = $this->contentRepositoryRegistry->get($node->contentRepositoryId)
            ->getNodeTypeManager()
            ->getNodeType($node->nodeTypeName);

        $explodedPropertyName = explode('.', $propertyPath);
        $propertyName = $explodedPropertyName[0];

        $value = $node->getProperty($propertyName) ?? [];
        $configuration = new PropertyMappingConfiguration();
        $properties = $nodeType?->getConfiguration(sprintf('properties.%s.ui.inspector.editorOptions', $propertyName));
        $configuration->setTypeConverterOption(RepeatableConverter::class, 'properties', $properties);
        /** @var Repeatable $repeatable */
        $repeatable = $this->propertyMapper->convert($value, 'repeatable', $configuration);
        if (isset($explodedPropertyName[1])) {
            array_shift($explodedPropertyName);
            return $repeatable->offsetGet(implode('.', $explodedPropertyName));
        }

        return $repeatable;
    }
}
