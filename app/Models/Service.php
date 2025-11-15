<?php
// app/Models/Service.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'name', 'description', 'base_fee', 'is_active'
    ];

    // Relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    // Scope for active services
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}