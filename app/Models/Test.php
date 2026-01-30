<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Test extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'skill', 'bio'];
    /** @use HasFactory<\Database\Factories\TestFactory> */
    //php artisan tinker
    //use App\Models\Test
    //Test::create(['name'=>'Mustermann', 'skill'=>99, 'bio'=>'Lorem Ipsum efok olau kolpasu']),
    //Test::find(1)
    //Test::all
}
