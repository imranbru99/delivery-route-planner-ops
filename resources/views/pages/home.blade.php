@extends('layouts.app')
@section('title', 'Lumenline')
@section('meta_description', 'Penang is where Lumenline put Delivery Route Planner. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Penang · Transport</p>
<h1>Delivery Route Planner</h1>
<p>Penang is where Lumenline put Delivery Route Planner. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenline keeps</h2>
<p class="lede">These six books are the operating record for Delivery Route Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Delivery Route Planner</h3><p>Stop, Route, Sequence, Trip cost</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Delivery Route Planner</h3><p>Account, Contact, Credit ok, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenline</h3><p>Reference, Chase on, Receipt sent, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Penang</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Delivery Route Planner</h3><p>Supplier, Item, Supplier SKU, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenline</h3><p>Entry, Happened, Owner, Follow up</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@delivery-route-planner-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@delivery-route-planner-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
