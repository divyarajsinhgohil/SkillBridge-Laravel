<?php

namespace App\Http\Controllers;

use App\Models\AvailabilitySlot;
use App\Models\ContentReport;
use App\Models\LearningProgress;
use App\Models\SessionBooking;
use App\Models\Skill;
use App\Models\SkillCertificate;
use App\Models\SkillFavorite;
use App\Models\SkillRequest;
use App\Models\SkillReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvancedFeatureController extends Controller
{
    public function favorites()
    {
        $skills = auth()->user()->favoriteSkills()->with(['user','category'])->latest('skill_favorites.created_at')->paginate(9);
        return view('advanced.favorites', compact('skills'));
    }

    public function toggleFavorite(Skill $skill)
    {
        abort_unless($skill->is_active, 404);
        abort_if($skill->user_id === auth()->id(), 422, 'You cannot save your own skill.');
        $favorite = SkillFavorite::where('user_id', auth()->id())->where('skill_id', $skill->id)->first();
        if ($favorite) {
            $favorite->delete();
            return back()->with('success', 'Skill removed from saved skills.');
        }
        SkillFavorite::create(['user_id'=>auth()->id(),'skill_id'=>$skill->id]);
        return back()->with('success', 'Skill saved to your list.');
    }

    public function recommendations()
    {
        $user = auth()->user();
        $categoryIds = $user->favoriteSkills()->pluck('skills.category_id')
            ->merge($user->requestsMade()->with('skill')->get()->pluck('skill.category_id'))
            ->filter()->unique()->values();
        $skills = Skill::with(['user','category'])
            ->where('is_active', true)->where('user_id','!=',$user->id)
            ->when($user->favoriteSkills()->exists(), fn($q) => $q->whereNotIn('id',$user->favoriteSkills()->select('skills.id')))
            ->orderByRaw('CASE WHEN category_id IN ('.($categoryIds->isEmpty() ? '0' : $categoryIds->implode(',')).') THEN 0 ELSE 1 END')
            ->latest()->paginate(9);
        return view('advanced.recommendations', compact('skills'));
    }

    public function progress()
    {
        $progress = LearningProgress::with('skill.user')->where('user_id',auth()->id())->latest()->get();
        $completedRequests = SkillRequest::with('skill','owner')->where('requester_id',auth()->id())->where('status','completed')->latest()->get();
        return view('advanced.progress', compact('progress','completedRequests'));
    }

    public function saveProgress(Request $request, Skill $skill)
    {
        abort_unless($skill->is_active, 404);
        $data = $request->validate([
            'progress_percent'=>'required|integer|min:0|max:100',
            'notes'=>'nullable|string|max:2000',
            'target_date'=>'nullable|date|after_or_equal:today',
        ]);
        LearningProgress::updateOrCreate(
            ['user_id'=>auth()->id(),'skill_id'=>$skill->id],
            $data
        );
        return back()->with('success','Learning progress updated.');
    }

    public function availability()
    {
        $slots = AvailabilitySlot::where('user_id',auth()->id())->with('booking.learner','booking.skill')->orderBy('starts_at')->get();
        $bookings = SessionBooking::with('slot','learner','teacher','skill')
            ->where(fn($q)=>$q->where('learner_id',auth()->id())->orWhere('teacher_id',auth()->id()))
            ->latest()->get();
        $skills = Skill::where('user_id',auth()->id())->where('is_active',true)->orderBy('title')->get();
        return view('advanced.availability', compact('slots','bookings','skills'));
    }

    public function createSlot(Request $request)
    {
        $data = $request->validate([
            'starts_at'=>'required|date|after:now',
            'ends_at'=>'required|date|after:starts_at',
            'mode'=>'required|in:Online,In person',
            'location'=>'nullable|string|max:160',
        ]);
        $overlap = AvailabilitySlot::where('user_id',auth()->id())
            ->where('starts_at','<',$data['ends_at'])->where('ends_at','>',$data['starts_at'])->exists();
        if ($overlap) return back()->withErrors(['starts_at'=>'This time overlaps an existing availability slot.'])->withInput();
        AvailabilitySlot::create($data + ['user_id'=>auth()->id(),'is_available'=>true]);
        return back()->with('success','Availability slot added.');
    }

    public function deleteSlot(AvailabilitySlot $slot)
    {
        abort_unless($slot->user_id === auth()->id(), 403);
        abort_if($slot->booking()->whereIn('status',['pending','confirmed'])->exists(), 422, 'Cancel the booking before deleting this slot.');
        $slot->delete();
        return back()->with('success','Availability slot removed.');
    }

    public function bookSlot(Request $request, AvailabilitySlot $slot)
    {
        abort_unless($slot->is_available && $slot->starts_at->isFuture(), 422, 'This time slot is no longer available.');
        abort_if($slot->user_id === auth()->id(), 422, 'You cannot book your own availability.');
        $data = $request->validate([
            'topic'=>'required|string|max:160',
            'notes'=>'nullable|string|max:1500',
            'skill_id'=>'nullable|exists:skills,id',
        ]);
        if (!empty($data['skill_id'])) {
            $skill = Skill::findOrFail($data['skill_id']);
            abort_unless($skill->user_id === $slot->user_id && $skill->is_active, 422, 'Choose an active skill owned by this teacher.');
        }
        try {
            DB::transaction(function () use ($slot,$data) {
                $locked = AvailabilitySlot::whereKey($slot->id)->lockForUpdate()->firstOrFail();
                if (!$locked->is_available || $locked->booking()->whereIn('status',['pending','confirmed'])->exists()) {
                    abort(422, 'This slot has just been booked by someone else.');
                }
                SessionBooking::create([
                    'availability_slot_id'=>$locked->id,
                    'learner_id'=>auth()->id(),
                    'teacher_id'=>$locked->user_id,
                    'skill_id'=>$data['skill_id'] ?? null,
                    'topic'=>$data['topic'],
                    'notes'=>$data['notes'] ?? null,
                    'status'=>'pending',
                ]);
                $locked->update(['is_available'=>false]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error','This slot is already booked. Please choose another time.');
        }
        return redirect()->route('advanced.availability')->with('success','Booking request sent to the teacher.');
    }

    public function updateBooking(Request $request, SessionBooking $booking)
    {
        abort_unless($booking->teacher_id === auth()->id(), 403);
        $data = $request->validate(['status'=>'required|in:confirmed,cancelled,completed']);
        if ($booking->status !== 'pending' && !($booking->status === 'confirmed' && in_array($data['status'],['cancelled','completed'],true))) {
            return back()->with('error','This booking status cannot be changed.');
        }
        $booking->update(['status'=>$data['status']]);
        if (in_array($data['status'],['cancelled','completed'],true)) {
            $booking->slot()->update(['is_available'=>false]);
        }
        return back()->with('success','Booking status updated.');
    }

    public function review(Request $request, SkillRequest $skillRequest)
    {
        abort_unless($skillRequest->requester_id === auth()->id(), 403);
        abort_unless($skillRequest->status === 'completed', 422, 'You can review after the learning request is completed.');
        $data = $request->validate([
            'rating'=>'required|integer|min:1|max:5',
            'title'=>'nullable|string|max:120',
            'comment'=>'required|string|max:1500',
        ]);
        if (SkillReview::where('skill_request_id',$skillRequest->id)->exists()) {
            return back()->with('error','You have already reviewed this completed request.');
        }
        SkillReview::create($data + [
            'skill_request_id'=>$skillRequest->id,
            'skill_id'=>$skillRequest->skill_id,
            'reviewer_id'=>auth()->id(),
            'reviewee_id'=>$skillRequest->owner_id,
        ]);
        return back()->with('success','Thank you for reviewing this learning experience.');
    }

    public function certificates()
    {
        $certificates = SkillCertificate::with('skill','skillRequest.owner')
            ->where('user_id',auth()->id())->latest()->get();
        return view('advanced.certificates', compact('certificates'));
    }

    public function issueCertificate(SkillRequest $skillRequest)
    {
        abort_unless($skillRequest->requester_id === auth()->id(), 403);
        abort_unless($skillRequest->status === 'completed', 422, 'Certificates are available after a request is completed.');
        $certificate = SkillCertificate::firstOrCreate(
            ['skill_request_id'=>$skillRequest->id],
            ['user_id'=>auth()->id(),'skill_id'=>$skillRequest->skill_id,'certificate_code'=>'SB-'.strtoupper(Str::random(10)),'issued_at'=>now()->toDateString()]
        );
        return redirect()->route('advanced.certificates')->with('success','Certificate issued: '.$certificate->certificate_code);
    }

    public function report(Request $request, Skill $skill)
    {
        abort_unless($skill->is_active, 404);
        abort_if($skill->user_id === auth()->id(), 422, 'You cannot report your own skill.');
        $data = $request->validate([
            'reason'=>'required|in:Misleading information,Inappropriate content,Spam or scam,Copyright concern,Other',
            'details'=>'nullable|string|max:1500',
        ]);
        ContentReport::create($data + ['reporter_id'=>auth()->id(),'skill_id'=>$skill->id,'reported_user_id'=>$skill->user_id]);
        return back()->with('success','Report submitted for admin review.');
    }

    public function showAssistant()
    {
        return view('advanced.assistant', ['skills'=>null,'goal'=>'','selectedLevel'=>'Beginner','selectedMode'=>'Online']);
    }

    public function assistant(Request $request)
    {
        $data = $request->validate(['goal'=>'required|string|max:240','level'=>'required|in:Beginner,Intermediate,Advanced','mode'=>'required|in:Online,In person,Both']);
        $terms = collect(preg_split('/\W+/',strtolower($data['goal'])))->filter(fn($w)=>strlen($w)>2)->unique()->values();
        $query = Skill::with(['user','category'])->where('is_active',true)->where('user_id','!=',auth()->id())
            ->where('level',$data['level'])->whereIn('mode',[$data['mode'],'Both']);
        if ($terms->isNotEmpty()) {
            $query->where(function($q) use ($terms) {
                foreach ($terms as $term) $q->orWhere('title','like','%'.$term.'%')->orWhere('short_description','like','%'.$term.'%')->orWhere('description','like','%'.$term.'%');
            });
        }
        $skills = $query->latest()->take(12)->get();
        if ($skills->isEmpty()) {
            $skills = Skill::with(['user','category'])->where('is_active',true)->where('user_id','!=',auth()->id())->whereIn('mode',[$data['mode'],'Both'])->latest()->take(6)->get();
        }
        return view('advanced.assistant', ['skills'=>$skills,'goal'=>$data['goal'],'selectedLevel'=>$data['level'],'selectedMode'=>$data['mode']]);
    }
}
