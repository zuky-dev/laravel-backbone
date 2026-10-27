<?php

namespace App\Core\Helpers;

class FormHelper
{
    public static function attributeString(array $attributes = []): string
    {
        $attrString = '';
        foreach ($attributes as $name => $value) {
            if ($name == 'type') {
                continue;
            }

            if (is_numeric($name)) {
                $attrString .= "$value ";
            } else {
                if (str_contains($value, ' ')) {
                    $value = "\"$value\"";
                }
                $attrString .= "$name=$value ";
            }
        }
        return $attrString;
    }
}
