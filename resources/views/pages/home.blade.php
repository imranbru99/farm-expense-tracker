@extends('layouts.app')
@section('title', 'Lumenpost')
@section('meta_description', 'For agriculture in Manila, Lumenpost uses Farm Expense Tracker instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Manila · Agriculture</p>
<h1>Farm Expense Tracker</h1>
<p>For agriculture in Manila, Lumenpost uses Farm Expense Tracker instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Lumenpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Lumenpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Expense Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Expense Tracker</h3><p>Field, Crop or herd, Irrigated, Channel</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Expense Tracker</h3><p>Account, Contact, Credit ok, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Lumenpost</h3><p>Money record, Payer, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Manila</h3><p>Person, Role title, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Expense Tracker</h3><p>Supplier, Supplier SKU, Pack quantity, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Lumenpost</h3><p>Entry, Time, Owner, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Lumenpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-expense-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-expense-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
