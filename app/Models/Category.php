<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Category extends Model
{
    use HasFactory;
    protected $fillable = ['name','slug','icon','description','is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function skills() { return $this->hasMany(Skill::class); }

    /** Paper stocks used across the theme. Each category keeps one colour everywhere. */
    public const PAPERS = ['sky', 'canary', 'salmon', 'mint', 'lilac', 'amber'];
    public function paper(): string { return self::PAPERS[((int) $this->id) % count(self::PAPERS)]; }
}
