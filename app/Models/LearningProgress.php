<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LearningProgress extends Model
{
    protected $fillable = ['user_id','skill_id','progress_percent','notes','target_date'];
    protected function casts(): array { return ['target_date'=>'date']; }
    public function user() { return $this->belongsTo(User::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
}
