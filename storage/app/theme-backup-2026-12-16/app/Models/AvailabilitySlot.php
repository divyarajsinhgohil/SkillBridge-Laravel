<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AvailabilitySlot extends Model
{
    protected $fillable = ['user_id','starts_at','ends_at','mode','location','is_available'];
    protected function casts(): array { return ['starts_at'=>'datetime','ends_at'=>'datetime','is_available'=>'boolean']; }
    public function user() { return $this->belongsTo(User::class); }
    public function booking() { return $this->hasOne(SessionBooking::class); }
}
