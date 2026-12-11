<?php

declare(strict_types=1);

namespace Mireo\RepeatableFields\Normalizer;

use Mireo\RepeatableFields\Model\Repeatable;
use Mireo\RepeatableFields\Model\RepeatableValue;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

/**
 * Stores repeatable property values in the content repository as their raw array.
 *
 * Sub-properties (e.g. assets) are kept as the values the editor sends and are
 * converted on read, because their types are only known from the node type
 * configuration (see NodePropertyHelper).
 */
final class RepeatableNormalizer implements NormalizerInterface, DenormalizerInterface
{
    public function normalize($object, ?string $format = null, array $context = []): array
    {
        return $object->toArray();
    }

    public function supportsNormalization($data, ?string $format = null): bool
    {
        return $data instanceof Repeatable || $data instanceof RepeatableValue;
    }

    public function denormalize($data, $type, ?string $format = null, array $context = []): array
    {
        if (is_string($data)) {
            $data = json_decode($data, true);
        }
        return is_array($data) ? $data : [];
    }

    public function supportsDenormalization($data, $type, ?string $format = null): bool
    {
        return strtolower(ltrim((string)$type, '\\')) === 'repeatable';
    }
}
