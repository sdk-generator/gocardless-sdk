<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\OutboundPaymentImport;
use \TypedArray\TypedCollection;

final class OutboundPaymentImportMultiResourceResponseOutboundPaymentImports extends TypedCollection
{
    protected OutboundPaymentImport $type;
}
