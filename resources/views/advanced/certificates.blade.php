@extends('layouts.account')
@section('title','Certificates')
@section('heading','Certificates')
@section('intro','Certificates are issued for completed learning requests.')
@section('desk')
@if($certificates->count())
<div class="certs">@foreach($certificates as $certificate)
<div class="cert-wrap" data-cert>
    <article class="cert paper-{{ $certificate->skill->category->paper() }}">
        <header><x-brand/><span>Certificate of learning</span></header>
        <p>Awarded to</p>
        <h2>{{ auth()->user()->name }}</h2>
        <p class="cert__skill">for completing <strong>{{ $certificate->skill->title }}</strong>, taught by {{ $certificate->skillRequest->owner->name }}</p>
        <footer><div><span>Issued</span>{{ $certificate->issued_at->format('j F Y') }}</div><div><span>Certificate code</span>{{ $certificate->certificate_code }}</div></footer>
    </article>
    <button class="btn btn--line btn--sm" type="button" data-print><x-icon name="printer" size="18"/> Print or save as PDF</button>
</div>
@endforeach</div>
@else<x-empty title="No certificates yet" :href="route('advanced.progress')" action="View learning progress">Complete a learning request and issue your certificate from Learning progress.</x-empty>@endif
@endsection
