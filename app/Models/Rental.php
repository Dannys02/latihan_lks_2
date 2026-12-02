<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = ['customer_name', 'rental_date', 'return_date', 'actual_return_date', 'total_price', 'status'];

    public function rentalDetails()
    {
        return $this->hasMany(RentalDetail::class);
    }

    protected function casts(): array {
        return [
            'rental_date' => 'date',
            'return_date' => 'date',
        ];
    }
}
