<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class template extends Model
{
    use HasFactory;



    protected $table = "template";

    protected $fillable = [
        'design_name',
        'creater',
        'subject',
        'design'
    ];
    public function getCategoriesDropdown()
    {
        return $this->pluck('design_name', 'design_name');
    }
}
