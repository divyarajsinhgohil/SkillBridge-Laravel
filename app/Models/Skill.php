<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
class Skill extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','category_id','title','slug','short_description','description','level','mode','location','image','is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    protected static function booted(): void { static::creating(function($skill){ if (!$skill->slug) $skill->slug = Str::slug($skill->title).'-'.Str::lower(Str::random(5)); }); }
    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
    public function requests() { return $this->hasMany(SkillRequest::class); }
    public function favorites() { return $this->hasMany(SkillFavorite::class); }
    public function reviews() { return $this->hasMany(SkillReview::class)->where('is_visible', true); }
    public function progressEntries() { return $this->hasMany(LearningProgress::class); }
    /** Everything a flyer (partials/skill-card) needs, in one query. */
    public function scopeForCards($query) { return $query->with(['user','category'])->withCount('requests')->withAvg('reviews','rating'); }
    public function format(): string { return $this->mode === 'Both' ? 'Online or in person' : $this->mode; }
    public function averageRating(): float { return (float) $this->reviews()->avg('rating'); }
}
