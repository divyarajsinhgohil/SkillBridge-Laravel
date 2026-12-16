<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','email','password','role','bio','location','avatar'];

    protected $hidden = ['password','remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    public function skills() { return $this->hasMany(Skill::class); }
    public function favoriteSkills() { return $this->belongsToMany(Skill::class, 'skill_favorites')->withTimestamps(); }
    public function reviewsReceived() { return $this->hasMany(SkillReview::class, 'reviewee_id'); }
    public function availabilitySlots() { return $this->hasMany(AvailabilitySlot::class); }
    public function bookingsAsLearner() { return $this->hasMany(SessionBooking::class, 'learner_id'); }
    public function bookingsAsTeacher() { return $this->hasMany(SessionBooking::class, 'teacher_id'); }
    public function learningProgress() { return $this->hasMany(LearningProgress::class); }
    public function requestsMade() { return $this->hasMany(SkillRequest::class, 'requester_id'); }
    public function requestsReceived() { return $this->hasMany(SkillRequest::class, 'owner_id'); }
    /** Skill ids this user has saved, loaded once per request. */
    protected ?\Illuminate\Support\Collection $savedSkillIds = null;
    public function hasSaved(Skill $skill): bool
    {
        $this->savedSkillIds ??= $this->favoriteSkills()->pluck('skills.id');
        return $this->savedSkillIds->contains($skill->id);
    }
    public function paper(): string { return Category::PAPERS[((int) $this->id) % count(Category::PAPERS)]; }
    public function isAdmin(): bool { return $this->role === 'admin'; }
    public function initials(): string { return collect(explode(' ', trim($this->name)))->filter()->map(fn($p) => strtoupper(substr($p,0,1)))->take(2)->join(''); }

    public function conversationsAsUserOne()
    {
        return $this->hasMany(Conversation::class, 'user_one_id');
    }

    public function conversationsAsUserTwo()
    {
        return $this->hasMany(Conversation::class, 'user_two_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }
    public function unreadMessagesCount()
    {
        return \App\Models\Message::whereHas('conversation', function ($query) {
            $query->where('user_one_id', $this->id)
                ->orWhere('user_two_id', $this->id);
        })
        ->where('sender_id', '!=', $this->id)
        ->whereNull('read_at')
        ->count();
    }
}
