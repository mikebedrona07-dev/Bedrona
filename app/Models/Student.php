<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name','email','course','year_level'];
 
    public function projects()
    {
    return $this->hashMany(Project::class);
    }
}
