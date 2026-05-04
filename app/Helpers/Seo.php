<?php

namespace App\Helpers;

class Seo
{
    public static function set($model)
    {
        view()->share('model', $model);
    }

    public static function get($model)
    {
        return [
            'title' => $model->seo_title,
            'description' => $model->seo_description,
        ];
    }
}
