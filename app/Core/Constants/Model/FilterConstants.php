<?php

namespace App\Core\Constants\Model;

final class FilterConstants
{
    public const TYPE_EQUALS = '=';
    public const TYPE_NOT_EQUALS = '!=';
    public const TYPE_GT = '>';
    public const TYPE_GTE = '>=';
    public const TYPE_LT = '<';
    public const TYPE_LTE = '<=';
    public const TYPE_LIKE = 'like';
    public const TYPE_IN = 'in';
    public const TYPE_BETWEEN = 'between';

    public const TYPES = [
        self::TYPE_EQUALS,
        self::TYPE_NOT_EQUALS,
        self::TYPE_GT,
        self::TYPE_GTE,
        self::TYPE_LT,
        self::TYPE_LTE,
        self::TYPE_LIKE,
        self::TYPE_IN,
        self::TYPE_BETWEEN
    ];
}
