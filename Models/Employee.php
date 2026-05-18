<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'name',
        'address',
        'bank_account',
        'designation',
        'tax_code',
        'business_name',
        'business_address',
        'contact_number'
    ];

    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }
}