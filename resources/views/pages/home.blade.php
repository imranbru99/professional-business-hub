@extends('layouts.app')
@section('title', 'Driftfield')
@section('meta_description', 'Driftfield in Busan: For professional services in Busan, Driftfield uses Professional Business Hub instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Busan · Professional services</p>
<h1>Professional Business Hub</h1>
<p>Driftfield in Busan: For professional services in Busan, Driftfield uses Professional Business Hub instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Driftfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Driftfield keeps</h2>
<p class="lede">These six books are the operating record for Professional Business Hub. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Professional Business Hub</h3><p>Matter, Opened, Hours, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Professional Business Hub</h3><p>Account, Contact, Owner, Amount</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Driftfield</h3><p>Payer, Due, Net, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Busan</h3><p>Role title, Hourly rate, Hired, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Professional Business Hub</h3><p>Item, Pack quantity, Next delivery, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Driftfield</h3><p>Owner, Witness, Minutes, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Driftfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@professional-business-hub.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@professional-business-hub.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
