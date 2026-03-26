@extends('layouts.site')

@section('title', 'Mitho Khana | Services')

@section('content')
<section class="page-head page-head-rich">
    <div class="container split-hero">
        <div>
            <p class="eyebrow">What We Offer</p>
            <h1>Complete dining and event services for every occasion.</h1>
            <p class="lead">From daily dine-in to premium event hosting, Mitho Khana provides flexible services built around your time, budget, and guest preferences.</p>
            <div class="hero-actions">
                <a href="{{ route('contact') }}" class="btn-primary">Request a Booking</a>
                <a href="{{ route('about') }}" class="btn-secondary">Know Our Team</a>
            </div>
        </div>
        <aside class="info-card spotlight">
            <h3>Service Snapshot</h3>
            <div class="stats-grid">
                <div><b>7 Days</b><span>Open Weekly</span></div>
                <div><b>3 Types</b><span>Service Modes</span></div>
                <div><b>24 hrs</b><span>Booking Response</span></div>
                <div><b>Custom</b><span>Menu Planning</span></div>
            </div>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container cards-3">
        <article class="info-card service-card">
            <h3>Dine-In Experience</h3>
            <p>Comfort seating, music, and full menu support for lunch, dinner, and special gatherings.</p>
            <ul class="feature-list">
                <li>Fast table allocation and order management</li>
                <li>Family combo and chef recommendation menus</li>
                <li>Live counter options on selected evenings</li>
            </ul>
        </article>
        <article class="info-card service-card">
            <h3>Private Events</h3>
            <p>End-to-end event setup for birthdays, reunions, office dinners, and festive celebrations.</p>
            <ul class="feature-list">
                <li>Custom seating and décor coordination</li>
                <li>Dedicated floor staff during events</li>
                <li>Tailored vegetarian/non-vegetarian packages</li>
            </ul>
        </article>
        <article class="info-card service-card">
            <h3>Catering</h3>
            <p>Reliable catering for corporate meetings, social functions, and home celebrations.</p>
            <ul class="feature-list">
                <li>On-site buffet and boxed-meal options</li>
                <li>Portion planning based on guest size</li>
                <li>Delivery and setup assistance available</li>
            </ul>
        </article>
    </div>
</section>

<section class="section section-tone">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">How We Work</p>
            <h2>Simple process from inquiry to service delivery.</h2>
        </div>
        <div class="process-grid">
            <article class="step-card"><span>01</span><h4>Share Requirement</h4><p>Tell us date, guest count, and service type.</p></article>
            <article class="step-card"><span>02</span><h4>Plan & Confirm</h4><p>We prepare a menu and estimate aligned to your budget.</p></article>
            <article class="step-card"><span>03</span><h4>Service Execution</h4><p>Our team handles food, timing, and on-ground coordination.</p></article>
            <article class="step-card"><span>04</span><h4>Follow-Up</h4><p>Post-event review and support for your next booking.</p></article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Packages</p>
            <h2>Choose a plan that matches your event size.</h2>
        </div>
        <div class="pricing-grid">
            <article class="info-card price-card">
                <h3>Essential</h3>
                <p class="price-note">For small gatherings</p>
                <ul class="feature-list compact">
                    <li>Up to 25 guests</li>
                    <li>Standard menu selection</li>
                    <li>Basic seating arrangement</li>
                    <li>2 service staff</li>
                </ul>
            </article>
            <article class="info-card price-card featured">
                <h3>Celebration</h3>
                <p class="price-note">Most popular</p>
                <ul class="feature-list compact">
                    <li>Up to 60 guests</li>
                    <li>Expanded customizable menu</li>
                    <li>Décor coordination support</li>
                    <li>Dedicated floor manager</li>
                </ul>
            </article>
            <article class="info-card price-card">
                <h3>Grand Event</h3>
                <p class="price-note">For large events</p>
                <ul class="feature-list compact">
                    <li>Up to 120 guests</li>
                    <li>Premium menu stations</li>
                    <li>Full event setup assistance</li>
                    <li>Extended staffing coverage</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Popular Menu</p>
            <h2>Menu items with Nepali prices (NPR).</h2>
        </div>
        <article class="info-card">
            <ul class="quick-lines">
                <li><span>Chicken Momo (Steam)</span><b>NPR 180</b></li>
                <li><span>Chicken Momo (Fried)</span><b>NPR 220</b></li>
                <li><span>Veg Momo</span><b>NPR 150</b></li>
                <li><span>Chowmein (Veg)</span><b>NPR 160</b></li>
                <li><span>Chowmein (Chicken)</span><b>NPR 220</b></li>
                <li><span>Dal Bhat Set (Veg)</span><b>NPR 280</b></li>
                <li><span>Dal Bhat Set (Chicken)</span><b>NPR 380</b></li>
                <li><span>Chicken Sekuwa</span><b>NPR 320</b></li>
                <li><span>Buff Chilli</span><b>NPR 340</b></li>
                <li><span>Paneer Chilli</span><b>NPR 320</b></li>
                <li><span>Thukpa (Chicken)</span><b>NPR 250</b></li>
                <li><span>Newari Khaja Set</span><b>NPR 650</b></li>
            </ul>
        </article>
    </div>
</section>

<section class="section">
    <div class="container split">
        <article class="info-card">
            <h3>Service Coverage</h3>
            <p>Primary operations in Itahari, Dharan, and nearby Sunsari locations with flexible scheduling for neighboring areas.</p>
            <p class="muted-sp">Need a custom setup? We can design a menu and operations plan for your venue.</p>
        </article>
        <article class="info-card">
            <h3>Frequently Asked</h3>
            <ul class="feature-list compact">
                <li>Minimum booking: 24 hours prior for standard events</li>
                <li>Advance booking recommended for weekends</li>
                <li>Both veg and non-veg packages available</li>
                <li>Custom invoice and bill support for corporate clients</li>
            </ul>
        </article>
    </div>
</section>

<section class="section section-tone">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Live Table Structure</p>
            <h2>Current table availability on our floor.</h2>
        </div>

        @if(session('success'))
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif

        <div class="table-status-grid">
            @forelse($tables as $table)
                @php
                    $isPending = in_array($table->id, $pendingTableIds ?? [], true);
                    $isMyPending = in_array($table->id, $myPendingTableIds ?? [], true);
                @endphp
                <article class="info-card table-status-card">
                    <div class="table-status-head">
                        <h3>Table {{ $table->table_number }}</h3>
                        <span class="table-badge status-{{ $table->status }}">{{ $table->status }}</span>
                    </div>

                    @if($table->status === 'available' && $isPending)
                        <p>Reservation request is pending admin approval for this table.</p>
                    @elseif($table->status === 'available')
                        <p>This table is currently open for reservation.</p>
                    @elseif($table->status === 'reserved')
                        <p>Reserved{{ $table->reservedBy ? ' by '.$table->reservedBy->name : '' }}.</p>
                    @else
                        <p>This table is currently occupied.</p>
                    @endif

                    @auth
                        @if(auth()->user()->role === 'customer')
                            <form method="POST" action="{{ route('customer.tables.reserve', $table->id) }}">
                                @csrf
                                <button class="btn btn-primary reserve-action" type="submit" {{ $table->status === 'available' && ! $isPending ? '' : 'disabled' }}>
                                    @if($table->status !== 'available')
                                        Not Available
                                    @elseif($isMyPending)
                                        Request Pending
                                    @elseif($isPending)
                                        Pending Approval
                                    @else
                                        Reserve Table
                                    @endif
                                </button>
                            </form>
                        @else
                            <p class="muted-sp">Only customer accounts can reserve tables from website.</p>
                        @endif
                    @else
                        @if($table->status === 'available' && ! $isPending)
                            <a href="{{ route('register', ['table' => $table->id]) }}" class="btn btn-outline-secondary reserve-action">Sign Up to Reserve</a>
                        @else
                            <button class="btn btn-outline-secondary reserve-action" type="button" disabled>Not Available</button>
                        @endif
                    @endauth
                </article>
            @empty
                <p>No tables found right now.</p>
            @endforelse
        </div>
    </div>
</section>
@endsection
