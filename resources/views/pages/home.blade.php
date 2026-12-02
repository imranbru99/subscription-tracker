@extends('layouts.app')

@section('title', 'Sublist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Austin</p>
        <h1>Sublist</h1>
        <p>Sublist names a subscription, the renewal date, the price, and whether you still want it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Subs</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Subscription Tracker record.</li><li><strong>Renews</strong> — stored on each Subscription Tracker record.</li><li><strong>Price</strong> — stored on each Subscription Tracker record.</li><li><strong>Still want it</strong> — stored on each Subscription Tracker record.</li><li><strong>Note</strong> — stored on each Subscription Tracker record.</li></ul>
    </div>
</section>
@endsection
