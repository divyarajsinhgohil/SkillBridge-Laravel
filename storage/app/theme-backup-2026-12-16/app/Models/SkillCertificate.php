<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SkillCertificate extends Model
{
    protected $fillable = ['user_id','skill_id','skill_request_id','certificate_code','issued_at'];
    protected function casts(): array { return ['issued_at'=>'date']; }
    public function user() { return $this->belongsTo(User::class); }
    public function skill() { return $this->belongsTo(Skill::class); }
    public function skillRequest() { return $this->belongsTo(SkillRequest::class); }
}
