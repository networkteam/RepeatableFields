<?php

namespace Mireo\RepeatableFields\Service;

use Mireo\RepeatableFields\Model\Repeatable;
use Neos\ContentRepositoryRegistry\ContentRepositoryRegistry;
use Neos\ContentRepository\Core\Projection\ContentGraph\Node;
use Neos\Flow\Annotations as Flow;
use Neos\Flow\Property\PropertyMapper;
use Neos\Flow\Property\PropertyMappingConfiguration;

class NodePropertyHelper
{
    /**
     * @Flow\Inject
     * @var PropertyMapper
     */
    protected $propertyMapper;

    /**
     * @Flow\Inject
     * @var ContentRepositoryRegistry
     */
    protected $contentRepositoryRegistry;

    /**
     * @param Node $node
     * @param string $propertyName
     * @return mixed
     * @throws \Neos\ContentRepository\Exception\NodeException
     * @throws \Neos\Flow\Property\Exception
     * @throws \Neos\Flow\Security\Exception
     */
    public function getRepeatableValue(Node $node, string $propertyName)
    {
        $contentRepository = $this->contentRepositoryRegistry->get($node->contentRepositoryId);
        $nodeType = $contentRepository->getNodeTypeManager()->getNodeType($node->nodeTypeName);

        $explodedPropertyName = explode('.', $propertyName);

        $expectedPropertyType = "repeatable";

        $value = $node->properties[$explodedPropertyName[0]];
        $configuration = new PropertyMappingConfiguration();
        $properties = $nodeType->getConfiguration(sprintf('properties.%s.ui.inspector.editorOptions', $explodedPropertyName[0]));
        $configuration->setTypeConverterOption('Mireo\RepeatableFields\TypeConverter\RepeatableConverter', 'properties', $properties);
        /** @var Repeatable $value */
        $value = $this->propertyMapper->convert($value, $expectedPropertyType, $configuration);
        if (isset($explodedPropertyName[1])) {
            array_shift($explodedPropertyName);
            return $value->offsetGet(implode(".", $explodedPropertyName));
        }

        return $value;
    }
}
