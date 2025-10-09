<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Url extends Model
{
    protected $table = 'minicodes';

    protected $fillable = [
        'uuid',
        'long_url',
        'link_name',
        'short_code',
        'clicks'
    ];

    public static function generateCode($length)
    {
        $characters = '1234567890qwertyuiopasdfghjklzxcvbnmQWERTYUIOPASDFGHJKLZXCVBNM';
        $charLength = strlen($characters);
        $randomStr = '';

        for ($i = 0; $i < $length; $i++)
        {
            $randomStr = $randomStr . $characters[random_int(0, $charLength -1)];
        }

        return $randomStr;
    }

}
