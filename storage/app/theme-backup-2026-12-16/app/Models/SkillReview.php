<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SkillReview extends Model
{
    protected $fillable = ['skill_request_id','skill_id','reviewer_id','reviewee_id','rating','title','comment','is_visible'];
    protected function casts(): array { return ['is_visible' => 'boolean']; }
    public function skill() { return $this->belongsTo(Skill::class); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewer_id'); }
    public function reviewee() { return $this->belongsTo(User::class, 'reviewee_id'); }
    public function skillRequest() { return $this->belongsTo(SkillRequest::class); }
}
