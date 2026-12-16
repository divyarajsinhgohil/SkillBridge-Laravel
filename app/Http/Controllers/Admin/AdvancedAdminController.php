<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContentReport;
use App\Models\SessionBooking;
use App\Models\Skill;
use App\Models\SkillCertificate;
use App\Models\SkillRequest;
use App\Models\SkillReview;
use App\Models\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdvancedAdminController extends Controller
{
    public function reports()
    {
        $reports = ContentReport::with(['reporter','skill','reportedUser'])->latest()->paginate(20);
        return view('admin.advanced.reports', compact('reports'));
    }

    public function updateReport(Request $request, ContentReport $report)
    {
        $data = $request->validate([
            'status'=>'required|in:open,reviewing,resolved,dismissed',
            'admin_notes'=>'nullable|string|max:2000',
        ]);
        $report->update($data);
        return back()->with('success','Report moderation status saved.');
    }

    public function export(string $type): StreamedResponse
    {
        abort_unless(in_array($type,['users','skills','requests','bookings','reviews'],true),404);
        $file = 'skillbridge-'.$type.'-'.now()->format('Ymd-His').'.csv';
        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output','w');
            fwrite($out, "\xEF\xBB\xBF");
            switch ($type) {
                case 'users':
                    fputcsv($out,['ID','Name','Email','Role','Location','Created']);
                    User::orderBy('id')->chunk(500,function($rows) use ($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->name,$r->email,$r->role,$r->location,$r->created_at]); });
                    break;
                case 'skills':
                    fputcsv($out,['ID','Title','Owner ID','Category ID','Level','Mode','Active','Created']);
                    Skill::orderBy('id')->chunk(500,function($rows) use ($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->title,$r->user_id,$r->category_id,$r->level,$r->mode,$r->is_active,$r->created_at]); });
                    break;
                case 'requests':
                    fputcsv($out,['ID','Skill ID','Requester ID','Owner ID','Status','Created']);
                    SkillRequest::orderBy('id')->chunk(500,function($rows) use ($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->skill_id,$r->requester_id,$r->owner_id,$r->status,$r->created_at]); });
                    break;
                case 'bookings':
                    fputcsv($out,['ID','Skill ID','Learner ID','Teacher ID','Topic','Status','Created']);
                    SessionBooking::orderBy('id')->chunk(500,function($rows) use ($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->skill_id,$r->learner_id,$r->teacher_id,$r->topic,$r->status,$r->created_at]); });
                    break;
                case 'reviews':
                    fputcsv($out,['ID','Skill ID','Reviewer ID','Reviewee ID','Rating','Visible','Created']);
                    SkillReview::orderBy('id')->chunk(500,function($rows) use ($out){ foreach($rows as $r) fputcsv($out,[$r->id,$r->skill_id,$r->reviewer_id,$r->reviewee_id,$r->rating,$r->is_visible,$r->created_at]); });
                    break;
            }
            fclose($out);
        }, $file, ['Content-Type'=>'text/csv; charset=UTF-8']);
    }

    public function analytics()
    {
        $stats = [
            'users'=>User::count(),
            'skills'=>Skill::count(),
            'active_skills'=>Skill::where('is_active',true)->count(),
            'requests'=>SkillRequest::count(),
            'pending_requests'=>SkillRequest::where('status','pending')->count(),
            'bookings'=>SessionBooking::count(),
            'open_reports'=>ContentReport::whereIn('status',['open','reviewing'])->count(),
            'reviews'=>SkillReview::count(),
            'certificates'=>SkillCertificate::count(),
        ];
        $monthlyUsers = User::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total')
            ->where('created_at','>=',now()->subMonths(5)->startOfMonth())->groupBy('year','month')->orderBy('year')->orderBy('month')->get();
        $popularSkills = Skill::withCount('requests')->orderByDesc('requests_count')->take(8)->get();
        return view('admin.advanced.analytics',compact('stats','monthlyUsers','popularSkills'));
    }
}
