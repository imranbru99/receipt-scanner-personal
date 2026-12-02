@extends('layouts.app')

@section('title', 'Slipkeep')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Porto</p>
        <h1>Slipkeep</h1>
        <p>Slipkeep stores a personal receipt: merchant, total, the date, and what you bought.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Slips</a>
        </div>
        <ul><li><strong>Merchant</strong> — stored on each Receipt Scanner Personal record.</li><li><strong>Total</strong> — stored on each Receipt Scanner Personal record.</li><li><strong>Date</strong> — stored on each Receipt Scanner Personal record.</li><li><strong>What you bought</strong> — stored on each Receipt Scanner Personal record.</li></ul>
    </div>
</section>
@endsection
