<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        'client_name', 
        'whatsapp_number', 
        'package_foundation', 
        'package_infrastructure', 
        'additional_features', 
        'total_price', 
        'status'
    ];
}