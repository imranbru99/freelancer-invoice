@extends('layouts.app')
@section('title', 'Freelancer Invoice')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>In Austin, Yarrowgate runs Freelancer Invoice as the daily book of the office, from the first quote to the paid invoice.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Freelancer Invoice</h3><p>Invoice number, Bill to, Tax, Opened</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Freelancer Invoice</h3><p>Account, Contact, Owner, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowgate</h3><p>Payer, Issued, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Austin</h3><p>Role title, Shift, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Freelancer Invoice</h3><p>Item, Supplier SKU, Next delivery, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowgate</h3><p>Witness, File reference, Cost impact, Visible to the team</p></div></a></div>
</div></section>
@endsection
