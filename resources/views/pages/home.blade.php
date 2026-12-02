@extends('layouts.app')

@section('title', 'Hrpulse')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Valencia</p>
        <h1>Hrpulse</h1>
        <p>Hrpulse is a month: headcount, open roles, and people out this week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">HR</a>
        </div>
        <ul><li><strong>Month</strong> — stored on each HR Dashboard record.</li><li><strong>Headcount</strong> — stored on each HR Dashboard record.</li><li><strong>Open roles</strong> — stored on each HR Dashboard record.</li><li><strong>Out this week</strong> — stored on each HR Dashboard record.</li></ul>
    </div>
</section>
@endsection
