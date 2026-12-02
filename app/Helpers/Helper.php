<?php

if (! function_exists('generateCrudTitle')) {
    function generateCrudTitle(string $model, string $action): string
    {
        $actions = [
            'create' => __('create'),
            'edit' => __('edit'),
            'index' => __('index'),
            'show' => __('show'),
            'info' => __('info'),
        ];

        $actionLabel = $actions[$action] ?? __($action);

        return __($model).' '.$actionLabel;
    }
}
