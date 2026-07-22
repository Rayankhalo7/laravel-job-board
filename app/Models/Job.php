<?php

namespace App\Models;


class Job 
{
    public static function all()
    {
        return
        [
            ['title' => 'Software Engineer', 'salary' => '1900 €'],
            ['title' => 'Graphic Designer', 'salary' => '1800 €']

        ];
    }
}

/* namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    
} */
