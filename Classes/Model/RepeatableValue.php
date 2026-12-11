<?php

declare(strict_types=1);

namespace Mireo\RepeatableFields\Model;

use Neos\Flow\Annotations as Flow;

/**
 * The raw value of a repeatable property as written by the editor.
 *
 * The content repository only accepts values matching the declared property
 * type "repeatable", so the editor's raw array is wrapped in this value object
 * before it is written. It is stored as the plain array (see RepeatableNormalizer).
 *
 * @Flow\Proxy(false)
 */
final class RepeatableValue implements \repeatable, \JsonSerializable
{
    /**
     * @param array<int|string,mixed> $value
     */
    public function __construct(public readonly array $value)
    {
    }

    public static function fromRawValue(string|array $rawValue): self
    {
        if (is_string($rawValue)) {
            $rawValue = json_decode($rawValue, true);
        }
        return new self(is_array($rawValue) ? $rawValue : []);
    }

    /**
     * @return array<int|string,mixed>
     */
    public function toArray(): array
    {
        return $this->value;
    }

    public function jsonSerialize(): array
    {
        return $this->value;
    }
}
