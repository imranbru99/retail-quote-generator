@extends('layouts.app')
@section('title', 'Mapleworks')
@section('meta_description', 'Mapleworks keeps Retail Quote Generator on one screen so a retail team in London can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">London · Retail</p>
<h1>Retail Quote Generator</h1>
<p>Mapleworks keeps Retail Quote Generator on one screen so a retail team in London can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Mapleworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Mapleworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Quote Generator. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Quote Generator</h3><p>Quote number, Prospect, Valid until, Quote state</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Quote Generator</h3><p>Shopper, Loyalty code, Visits, Last visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Mapleworks</h3><p>Money record, Issued, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · London</h3><p>Person, Shift, Phone, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Quote Generator</h3><p>Supplier, Supplier SKU, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Mapleworks</h3><p>Entry, Time, What happened, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Mapleworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-quote-generator.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-quote-generator.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
