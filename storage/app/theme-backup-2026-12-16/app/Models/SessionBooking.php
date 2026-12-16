<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SessionBooking extends Model
{
    protected $fillable = ['availability_slot_id','learner_id','teacher_id','skill_id','topic','notes','status'];
    public function slot() { return $this->belongsTo(AvailabilitySlot::class, 'availability_slot_id'); }
    public function learner() { return $this->belongsTo(User::class, 'learner_id'); }
    public function teacher() { return $this->belongsTo(User::class, 'teacher_id'); }
    public function skill() { return $this->belongsTo(Skill::class); }
}
