<?php

namespace Jasara\AmznSPA\Tests\Types;

use Jasara\AmznSPA\Data\Base\Data;
use Jasara\AmznSPA\Data\Schemas\FulfillmentInbound\v0\NonPartneredSmallParcelDataOutputSchema;

use function PHPStan\Testing\assertType;

/**
 * Type assertions checked by PHPStan only; this file is never executed.
 */
function dataToArrayTypes(Data $data, NonPartneredSmallParcelDataOutputSchema $schema): void
{
    assertType('array<string, mixed>', $data->toArray());
    assertType('array<string, mixed>', $schema->toArray());
}
