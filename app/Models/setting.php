<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'lang'];

    public static function getValue($key, $lang = null, $default = null)
    {
        $lang = $lang ?? app()->getLocale();
        return static::where('key', $key)->where('lang', $lang)->value('value') ?? $default;
    }

    public static function setValue($key, $value, $lang = null)
    {
        $lang = $lang ?? app()->getLocale();
        return static::updateOrCreate(['key' => $key, 'lang' => $lang], ['value' => $value]);
    }
}