<?php
use App\Models\ContentBlock;

if (! function_exists('getContent')) {
    function getContent(string $key, $default = null) {
        $block = ContentBlock::where('key', $key)->first();
        return $block ? $block->value : $default;
    }
}
