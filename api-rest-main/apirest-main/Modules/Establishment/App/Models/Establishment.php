<?php

namespace Modules\Establishment\App\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Catalog\App\Models\Country;
use Modules\Catalog\App\Models\Department;
use Modules\Catalog\App\Models\District;
use Modules\Catalog\App\Models\Province;

class Establishment extends Model
{
    protected $fillable = [
        'description',
        'country_id',
        'department_id',
        'province_id',
        'district_id',
        'address',
        'email',
        'telephone',
        'code',
        'active'
    ];

    protected $casts = [
        'active' => 'boolean'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function province()
    {
        return $this->belongsTo(Province::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }
}
