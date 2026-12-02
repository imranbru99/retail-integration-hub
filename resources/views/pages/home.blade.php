@extends('layouts.app')
@section('title', 'Beaconworks')
@section('meta_description', 'Accra is where Beaconworks put Retail Integration Hub. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Retail</p>
<h1>Retail Integration Hub</h1>
<p>Accra is where Beaconworks put Retail Integration Hub. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Beaconworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Beaconworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Integration Hub. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Integration Hub</h3><p>Counter, SKU, Aisle, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Integration Hub</h3><p>Shopper, Loyalty code, Visits, Opted in</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Beaconworks</h3><p>Money record, Issued, Paid, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Person, Shift, Review, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Integration Hub</h3><p>Supplier, Pack quantity, Last cost, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Beaconworks</h3><p>Entry, Owner, Follow up, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Beaconworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-integration-hub.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-integration-hub.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
