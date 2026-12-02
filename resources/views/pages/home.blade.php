@extends('layouts.app')

@section('title', 'Viharanear')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Viharanear</h1>
        <p>Viharanear lists a temple or center, the tradition practiced there, the city, and the last time you confirmed the schedule.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Temples</a></div>
        <ul><li><strong>Center</strong> — recorded on each temples row.</li><li><strong>Tradition</strong> — recorded on each temples row.</li><li><strong>City</strong> — recorded on each temples row.</li><li><strong>Checked</strong> — recorded on each temples row.</li><li><strong>Schedule</strong> — recorded on each temples row.</li><li><strong>Visited</strong> — recorded on each temples row.</li><li><strong>Note</strong> — recorded on each temples row.</li></ul>
    </div>
</section>
@endsection
