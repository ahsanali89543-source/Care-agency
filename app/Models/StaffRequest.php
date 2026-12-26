<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffRequest extends Model
{
    protected $table = 'staff_requests';
    
    protected $fillable = ['organisation','contact_name','phone','email','service_type','location','details'];
}
