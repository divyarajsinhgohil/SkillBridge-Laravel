@extends('layouts.admin')
@section('title','Advanced analytics')
@section('page-heading','Platform analytics')
@section('content')
<div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px">
@foreach(['users'=>'Users','skills'=>'Skills','active_skills'=>'Approved skills','requests'=>'Requests','pending_requests'=>'Pending requests','bookings'=>'Bookings','open_reports'=>'Open reports','reviews'=>'Reviews','certificates'=>'Certificates'] as $key=>$label)
<div class="stat-card" style="padding:20px;background:#fff;border:1px solid #eceaf2;border-radius:14px"><span>{{ $label }}</span><h2>{{ number_format($stats[$key]) }}</h2></div>
@endforeach
</div>
<div class="panel" style="padding:22px;margin-top:22px"><h2>New members · recent months</h2>
@php $maxMonthly = max(1, (int) $monthlyUsers->max('total')); @endphp
@forelse($monthlyUsers as $month)<div style="display:grid;grid-template-columns:100px 1fr 40px;gap:12px;align-items:center;margin:10px 0"><span>{{ \Carbon\Carbon::create($month->year,$month->month,1)->format('M Y') }}</span><div style="height:12px;background:#eee;border-radius:99px;overflow:hidden"><div style="height:100%;width:{{ (int)($month->total/$maxMonthly*100) }}%;background:#6d3df5"></div></div><strong>{{ $month->total }}</strong></div>@empty<p>No user registrations in the selected period.</p>@endforelse
</div>
<div class="panel" style="padding:22px;margin-top:22px"><h2>Popular skills by request count</h2><table style="width:100%;border-collapse:collapse"><thead><tr><th align="left">Skill</th><th align="left">Level</th><th align="right">Requests</th></tr></thead><tbody>@foreach($popularSkills as $skill)<tr><td style="padding:10px 0">{{ $skill->title }}</td><td>{{ $skill->level }}</td><td align="right">{{ $skill->requests_count }}</td></tr>@endforeach</tbody></table></div>
<div class="panel" style="padding:22px;margin-top:22px"><h2>Export data</h2><p>Download CSV reports for spreadsheets and audits.</p><div style="display:flex;gap:10px;flex-wrap:wrap">@foreach(['users','skills','requests','bookings','reviews'] as $type)<a class="btn btn-ghost btn-sm" href="{{ route('admin.exports',$type) }}">Export {{ ucfirst($type) }}</a>@endforeach</div></div>
@endsection
