<?php

namespace Modules\Catalog\App\Models;

class Department
{
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id',
        'description'
    ];

    static function idByDescription($description)
    {
        $department = Department::where('description', $description)->first();
        if ($department) {
            return $department->id;
        }
        return '15';
    }

    public function provinces()
    {
        return $this->hasMany(Province::class);
    }
}