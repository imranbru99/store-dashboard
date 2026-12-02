@extends('layouts.app')
@section('title', 'Store Dashboard')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>For retail in Mexico City, Fieldlane uses Store Dashboard instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Store Dashboard</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Store Dashboard</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fieldlane</h3><p>Money record, Payer, Due, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Mexico City</h3><p>Person, Role title, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Store Dashboard</h3><p>Supplier, Item, Last cost, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fieldlane</h3><p>Entry, Happened, Follow up, File reference</p></div></a></div>
</div></section>
@endsection
