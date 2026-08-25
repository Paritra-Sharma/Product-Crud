<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Mails extends Model
{
    use HasFactory;

   protected $fillable = ['contant']; // You only need to save content directly here now

    // Get all users associated with this mail history record
    public function users()
    {
        return $this->belongsToMany(User::class, 'mail_user', 'mails_id', 'user_id');
    }

    // Get all products associated with this mail history record
    public function products()
    {
        return $this->belongsToMany(Product::class, 'mail_product', 'mails_id', 'product_id');
    }
}