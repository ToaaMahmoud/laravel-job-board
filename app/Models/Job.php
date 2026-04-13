<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job
{
    public static function allJobs(): array{
        return [
            ['title' => 'Engineer', 'salary' => '$1223'],
            ["title" => "Desginer", "salary" => "$87545"]

        ];
    }
}
