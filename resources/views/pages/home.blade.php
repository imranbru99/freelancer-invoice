@extends('layouts.app')
@section('title', 'Yarrowgate')
@section('meta_description', 'In Austin, Yarrowgate runs Freelancer Invoice as the daily book of the office, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Austin · Professional services</p>
<h1>Freelancer Invoice</h1>
<p>In Austin, Yarrowgate runs Freelancer Invoice as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowgate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowgate keeps</h2>
<p class="lede">These six books are the operating record for Freelancer Invoice. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Freelancer Invoice</h3><p>Invoice number, Bill to, Tax, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Freelancer Invoice</h3><p>Account, Contact, Owner, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowgate</h3><p>Payer, Issued, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Role title, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Freelancer Invoice</h3><p>Item, Supplier SKU, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowgate</h3><p>Witness, File reference, Cost impact, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowgate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@freelancer-invoice.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@freelancer-invoice.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
