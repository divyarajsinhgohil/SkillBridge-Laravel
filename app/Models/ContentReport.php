<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ContentReport extends Model
{
    protected $fillable = ['reporter_id','skill_id','reported_user_id','reason','details','status','admin_notes'];
    public function reporter() { return $this->belongsTo(User::class, 'reporter_id'); }
    public function skill() { return $this->belongsTo(Skill::class); }
    public function reportedUser() { return $this->belongsTo(User::class, 'reported_user_id'); }
}
