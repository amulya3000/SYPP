@extends('layouts.site')

@section('title', 'Mitho Khana | Contact')

@section('content')
<section class="page-head page-head-rich">
    <div class="container split-hero">
        <div>
            <p class="eyebrow">Get In Touch</p>
            <h1>Reserve your table, plan an event, or ask anything.</h1>
            <p class="lead">Our team usually responds within the same day for booking and service inquiries. Share your plan and we will guide you with the right menu and setup options.</p>
            <div class="chip-row">
                <span class="chip">Fast Reply</span>
                <span class="chip">Custom Event Support</span>
                <span class="chip">7 Days Open</span>
            </div>
        </div>
        <aside class="info-card spotlight">
            <h3>Direct Contact</h3>
            <ul class="quick-lines">
                <li><span>Phone</span><b>+977 25-580219</b></li>
                <li><span>Email</span><b>hello@mithokhana.com</b></li>
                <li><span>Location</span><b>Itahari-6, Sunsari, Nepal</b></li>
                <li><span>Response Time</span><b>Within 24 hours</b></li>
            </ul>
        </aside>
    </div>
</section>

<section class="section">
    <div class="container split">
        <article class="info-card contact-pane">
            <h3>Send Us a Message</h3>
            <p class="muted-sp">Use this form to request reservations or event details.</p>
            <form class="contact-form" action="#" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter your name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="Enter phone number">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="Enter email address">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Type</label>
                        <select name="type" class="form-select">
                            <option>Dine-In Reservation</option>
                            <option>Private Event</option>
                            <option>Catering</option>
                            <option>Other Inquiry</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Message</label>
                        <textarea name="message" rows="5" class="form-control" placeholder="Tell us your date, guest count, and requirement..."></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-success px-4">Submit Inquiry</button>
                    </div>
                </div>
            </form>
        </article>

        <article class="info-card contact-pane">
            <h3>Visit Us</h3>
            <p class="muted-sp">We are centrally located in Itahari for easy access.</p>
            <div class="map-mock">
                <div>
                    <strong>Mitho Khana</strong>
                    <p>Itahari-6, Sunsari, Nepal</p>
                </div>
                <span>Map Preview Area</span>
            </div>
            <div class="transport-list">
                <p><strong>By Bus:</strong> 5-10 minutes from Itahari Bus Park.</p>
                <p><strong>By Private Vehicle:</strong> Parking assistance available.</p>
                <p><strong>Landmark:</strong> Near central market and commercial area.</p>
            </div>
        </article>
    </div>
</section>

<section class="section section-tone">
    <div class="container cards-3">
        <article class="info-card">
            <h3>Business Hours</h3>
            <p>Monday - Thursday: 10:00 AM to 10:00 PM</p>
            <p>Friday - Saturday: 10:00 AM to 11:00 PM</p>
            <p>Sunday: 11:00 AM to 9:00 PM</p>
        </article>
        <article class="info-card">
            <h3>Reservation Tips</h3>
            <p>Book weekend tables in advance and mention special occasions for better seating and service planning.</p>
        </article>
        <article class="info-card">
            <h3>Corporate Queries</h3>
            <p>For team lunches or formal dinners, ask for package options and invoice-ready billing support.</p>
        </article>
    </div>
</section>

<section class="section">
    <div class="container cta-strip">
        <div>
            <h3>Ready to plan your next meal or event?</h3>
            <p>Call us now at +977 25-580219 and we will help you finalize quickly.</p>
        </div>
        <a href="tel:+97725580219" class="btn-secondary">Call Now</a>
    </div>
</section>
@endsection
