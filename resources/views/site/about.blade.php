@extends('layouts.site')

@section('title', 'Mitho Khana | About')

@section('content')
<section class="page-head page-head-rich">
    <div class="container split-hero">
        <div>
            <p class="eyebrow">About Us</p>
            <h1>Food rooted in Nepali warmth, served with modern hospitality.</h1>
            <p class="lead">Mitho Khana began as a local dining space in Itahari and has grown into a full-service restaurant for families, professionals, and celebrations. We combine authentic taste, clean ingredients, and thoughtful service to make every visit memorable.</p>
            <div class="chip-row">
                <span class="chip">Since 2016</span>
                <span class="chip">Locally Sourced Ingredients</span>
                <span class="chip">Event Friendly Venue</span>
            </div>
        </div>
        <aside class="info-card spotlight">
            <h3>At a Glance</h3>
            <div class="stats-grid">
                <div><b>120+</b><span>Seats</span></div>
                <div><b>35+</b><span>Team Members</span></div>
                <div><b>4.8/5</b><span>Guest Rating</span></div>
                <div><b>500+</b><span>Events Hosted</span></div>
            </div>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container cards-3">
        <article class="info-card">
            <h3>Our Mission</h3>
            <p>Deliver high-quality meals and reliable service with consistency, creativity, and care in every interaction.</p>
        </article>
        <article class="info-card">
            <h3>Our Vision</h3>
            <p>Become the most trusted dining and event destination in Sunsari for guests seeking quality and comfort.</p>
        </article>
        <article class="info-card">
            <h3>Our Promise</h3>
            <p>Fresh preparation, transparent pricing, clean spaces, and a staff culture that values every guest.</p>
        </article>
    </div>
</section>

<section class="section section-tone">
    <div class="container split">
        <div class="info-card">
            <h3>Our Journey</h3>
            <div class="timeline">
                <div class="timeline-item">
                    <b>2016</b>
                    <p>Started as a cozy neighborhood kitchen focused on home-style Nepali favorites.</p>
                </div>
                <div class="timeline-item">
                    <b>2019</b>
                    <p>Expanded the menu with grill, fusion, and family combo offerings.</p>
                </div>
                <div class="timeline-item">
                    <b>2022</b>
                    <p>Launched private event hosting for birthdays, business dinners, and gatherings.</p>
                </div>
                <div class="timeline-item">
                    <b>Today</b>
                    <p>Serving daily dine-in, reservations, and custom event food programs across the region.</p>
                </div>
            </div>
        </div>
        <div class="info-card">
            <h3>What Makes Us Different</h3>
            <ul class="feature-list">
                <li>Dedicated prep kitchen with hygiene-first workflows.</li>
                <li>Menu balance between comfort food and premium experiences.</li>
                <li>Team training focused on guest speed, empathy, and consistency.</li>
                <li>Flexible space planning for both small and large group bookings.</li>
                <li>Strong local supplier network for freshness and seasonal variety.</li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Inside Mitho Khana</p>
            <h2>Spaces and flavors you can explore.</h2>
        </div>
        <div class="photo-scroll">
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1200&q=80" alt="Restaurant seating area">
                <figcaption>Main dining hall</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1514933651103-005eec06c04b?auto=format&fit=crop&w=1200&q=80" alt="Decorated table setup">
                <figcaption>Family dining setup</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80" alt="Plated food and drinks">
                <figcaption>Signature platter</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1200&q=80" alt="Restaurant ambience">
                <figcaption>Warm evening ambience</figcaption>
            </figure>
        </div>
    </div>
</section>
@endsection
