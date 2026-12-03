@extends('layouts.app')
@section('title', 'Stonehall')
@section('meta_description', 'Addis Ababa is where Stonehall put Driving School. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Addis Ababa · Local business</p>
<h1>Driving School</h1>
<p>Addis Ababa is where Stonehall put Driving School. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Stonehall</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Stonehall keeps</h2>
<p class="lede">These six books are the operating record for Driving School. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Driving School</h3><p>Job title, Booked for, Charge, Finished</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Driving School</h3><p>Account, Contact, Window start, Tax</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Stonehall</h3><p>Reference, Chase on, Approved, Due</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Addis Ababa</h3><p>Emergency contact, Language, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Driving School</h3><p>Ships from, Tax number, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Stonehall</h3><p>Location, Follow up, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Stonehall Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@driving-school-ops.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@driving-school-ops.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
