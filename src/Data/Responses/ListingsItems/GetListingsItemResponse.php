<?php

namespace Jasara\AmznSPA\Data\Responses\ListingsItems;

use Jasara\AmznSPA\Contracts\IsFlatResponse;
use Jasara\AmznSPA\Contracts\KeepsRawBody;
use Jasara\AmznSPA\Data\Responses\BaseResponse;
use Jasara\AmznSPA\Data\Schemas\ListingsItems\ListingsItemSchema;
use stdClass;

class GetListingsItemResponse extends BaseResponse implements IsFlatResponse, KeepsRawBody
{
    private ?string $raw_body = null;

    public function __construct(
        public ?ListingsItemSchema $item,
    ) {
    }

    public static function mapResponseToParameter(): string
    {
        return 'item';
    }

    public function setRawBody(string $raw_body): void
    {
        $this->raw_body = $raw_body;
    }

    public function getRawBody(): ?string
    {
        return $this->raw_body;
    }

    /**
     * The `attributes` object as sent by Amazon, with JSON objects decoded as stdClass and JSON lists as arrays,
     * so an object in a position that should hold a list can be told apart. Keys are not converted to snake case.
     */
    public function getRawAttributes(): ?stdClass
    {
        if ($this->raw_body === null) {
            return null;
        }

        $body = json_decode($this->raw_body);
        $attributes = $body instanceof stdClass ? ($body->attributes ?? null) : null;

        return $attributes instanceof stdClass ? $attributes : null;
    }
}
