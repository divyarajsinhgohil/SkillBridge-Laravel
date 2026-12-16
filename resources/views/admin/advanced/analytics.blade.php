@extends('layouts.admin')
@section('title','Analytics')
@section('page-heading','Platform analytics')
@section('content')
<dl class="figures">
@foreach(['users'=>'Users','skills'=>'Skills','active_skills'=>'Approved skills','requests'=>'Requests','pending_requests'=>'Pending requests','bookings'=>'Bookings','open_reports'=>'Open reports','reviews'=>'Reviews','certificates'=>'Certificates'] as $key=>$label)
    <div @class(['needs-you' => $key === 'open_reports' && $stats[$key] > 0])><dt>{{ $label }}</dt><dd>{{ number_format($stats[$key]) }}</dd></div>
@endforeach
</dl>
<div class="twin">
    <section class="panel"><h2>New members by month</h2>
        @php $maxMonthly = max(1, (int) $monthlyUsers->max('total')); @endphp
        @if($monthlyUsers->count())
        <div class="bars">@foreach($monthlyUsers as $month)
            <div class="bars__row"><span>{{ \Carbon\Carbon::create($month->year,$month->month,1)->format('M Y') }}</span><div class="bars__track"><i style="width:{{ (int) ($month->total / $maxMonthly * 88) }}%"></i><strong>{{ $month->total }}</strong></div></div>
        @endforeach</div>
        @else<p class="quiet">No user registrations in the selected period.</p>@endif
    </section>
    <section class="panel"><h2>Export data</h2><p class="quiet">Download CSV reports for spreadsheets and audits.</p>
        <div class="exports">@foreach(['users','skills','requests','bookings','reviews'] as $type)<a class="btn btn--line btn--sm" href="{{ route('admin.exports',$type) }}"><x-icon name="download" size="18"/> {{ ucfirst($type) }}</a>@endforeach</div>
    </section>
</div>
<h2 class="twin__title">Most requested skills</h2>
<div class="sheet-wrap"><table class="sheet"><thead><tr><th>Skill</th><th>Level</th><th class="num">Requests</th></tr></thead><tbody>
@foreach($popularSkills as $skill)<tr><td><strong>{{ $skill->title }}</strong></td><td data-label="Level">{{ $skill->level }}</td><td class="num" data-label="Requests">{{ $skill->requests_count }}</td></tr>@endforeach
</tbody></table></div>
@endsection
