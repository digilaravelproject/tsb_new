<?php

namespace App\Constants;

class Status
{
    public const ENABLE = 1;

    public const DISABLE = 0;

    public const YES = 1;

    public const NO = 0;

    public const VERIFIED = 1;

    public const UNVERIFIED = 0;

    public const PAYMENT_INITIATE = 0;

    public const PAYMENT_SUCCESS = 1;

    public const PAYMENT_PENDING = 2;

    public const PAYMENT_REJECT = 3;

    public const ORDER_PENDING = 0;

    public const ORDER_PROCESSING = 1;

    public const ORDER_DISPATCHED = 2;

    public const ORDER_DELIVERED = 3;

    public const ORDER_CANCELED = 4;

    public const ORDER_RETURNED = 9;

    public const PRODUCT_TYPE_SIMPLE = 'simple';

    public const PRODUCT_TYPE_VARIABLE = 'variable';

    public const ATTRIBUTE_TYPE_TEXT = 'text';

    public const ATTRIBUTE_TYPE_COLOR = 'color';

    public const ATTRIBUTE_TYPE_IMAGE = 'image';

    public const DISCOUNT_FIXED = 'fixed';

    public const DISCOUNT_PERCENT = 'percent';
}
