<?php

/**
 * Here is your custom functions.
 */

function result(int $code, string $message, mixed $data = null)
{
    $obj = [];
    $obj['code'] = $code;
    $obj['message'] = $message;
    if ($data) {
        $obj['data'] = $data;
    }
    return json($obj);
}
