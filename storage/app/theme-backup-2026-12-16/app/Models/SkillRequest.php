<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class SkillRequest extends Model
{
    use HasFactory;
    protected $fillable = ['skill_id','requester_id','owner_id','message','status'];
    public function skill() { return $this->belongsTo(Skill::class); }
    public function requester() { return $this->belongsTo(User::class,'requester_id'); }
    public function owner() { return $this->belongsTo(User::class,'owner_id'); }
    public function review() { return $this->hasOne(SkillReview::class); }
    public function certificate() { return $this->hasOne(SkillCertificate::class); }
}
