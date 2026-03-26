@extends('layouts.site')

@section('title', 'Mitho Khana | Home')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <p class="eyebrow">Welcome to Mitho Khana</p>
            <h1>Modern dining experience with comfort, taste, and style.</h1>
            <p class="lead">From weekday lunches to weekend celebrations, we bring fresh ingredients, chef-led menus, and thoughtful service to every table.</p>
            <div class="hero-actions">
                <a href="{{ route('contact') }}" class="btn-primary">Book a Table</a>
                <a href="{{ route('services') }}" class="btn-secondary">View Services</a>
            </div>
        </div>
        <div class="hero-card">
            <h3>Quick Information</h3>
            <ul>
                <li><span>Opening Hours</span><b>10:00 AM - 11:00 PM</b></li>
                <li><span>Live Music</span><b>Friday & Saturday</b></li>
                <li><span>Specialty</span><b>Fusion Grill & Seafood</b></li>
                <li><span>Private Events</span><b>Up to 120 Guests</b></li>
            </ul>
        </div>
    </div>
</section>

<section class="section">
    <div class="container cards-3">
        <article class="info-card">
            <h3>Chef-Curated Menu</h3>
            <p>Seasonal dishes built around fresh local ingredients and bold flavor combinations.</p>
        </article>
        <article class="info-card">
            <h3>Premium Ambience</h3>
            <p>Thoughtful interiors and warm hospitality for family dinners, dates, and business meals.</p>
        </article>
        <article class="info-card">
            <h3>Event Ready</h3>
            <p>Custom food packages and seating layouts for birthdays, corporate evenings, and celebrations.</p>
        </article>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <p class="eyebrow">Photo Gallery</p>
            <h2>Scrollable highlights from our dining spaces and signature plates.</h2>
        </div>
        <div class="photo-scroll">
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=1100&q=80" alt="Restaurant interior with warm lights">
                <figcaption>Evening ambience setup</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1100&q=80" alt="Fine dining table setup">
                <figcaption>Fine dining table styling</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1100&q=80" alt="Chef plating gourmet food">
                <figcaption>Chef's tasting plates</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1424847651672-bf20a4b0982b?auto=format&fit=crop&w=1100&q=80" alt="Guests dining together">
                <figcaption>Guest dining moments</figcaption>
            </figure>
            <figure class="photo-card">
                <img src="https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?auto=format&fit=crop&w=1100&q=80" alt="Prepared gourmet dish">
                <figcaption>Seasonal chef specials</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="section">
    <div class="container cards-3">
        <article class="info-card">
            <h3>Lunch Favorites</h3>
            <p>Fast and fresh options for office guests, students, and travelers on weekday afternoons.</p>
        </article>
        <article class="info-card">
            <h3>Family Dinner Plans</h3>
            <p>Comfort-focused menu combinations with kid-friendly options and larger sharing portions.</p>
        </article>
        <article class="info-card">
            <h3>Weekend Signature Nights</h3>
            <p>Special menus, live stations, and chef showcases every Friday and Saturday evening.</p>
        </article>
    </div>
</section>

<section class="section">
    <div class="container split">
        <article class="info-card">
            <h3>Why Guests Choose Us</h3>
            <p>Consistent food quality, friendly staff, and smooth reservations make us a reliable choice for regular dining and special plans.</p>
        </article>
        <article class="info-card">
            <h3>Reservation Promise</h3>
            <p>Tell us your preferred time and group size, and we prepare seating, service flow, and menu recommendations ahead of arrival.</p>
        </article>
    </div>
</section>

<div class="chat-widget" aria-live="polite">
    <button class="chat-toggle" type="button" aria-label="Open chat support">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
        </svg>
    </button>
    <div class="chat-panel" role="dialog" aria-label="Chat with Mitho Khana support">
        <div class="chat-head">
            <div>
                <p class="chat-title">Need help?</p>
                <p class="chat-subtitle">Ask about reservations, menus, or events.</p>
            </div>
            <button class="chat-close" type="button" aria-label="Close chat">&times;</button>
        </div>
        <div class="chat-thread">
            <div class="chat-bubble bot">
                <p>Namaste! I’m here to help. Want to book a table, ask about today’s specials, or plan a group event?</p>
                <div class="chat-quick">
                    <button type="button" data-reply="I want to reserve a table tonight.">Reserve a table</button>
                    <button type="button" data-reply="What are today’s specials?">Today’s specials</button>
                    <button type="button" data-reply="Do you host birthday events?">Birthday event</button>
                </div>
            </div>
        </div>
        <form class="chat-form">
            @csrf
            <input type="text" name="message" placeholder="Type your question..." autocomplete="off" aria-label="Type your message">
            <button type="submit">Send</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const widget = document.querySelector('.chat-widget');
    if (!widget) return;

    const panel = widget.querySelector('.chat-panel');
    const toggle = widget.querySelector('.chat-toggle');
    const closeBtn = widget.querySelector('.chat-close');
    const form = widget.querySelector('.chat-form');
    const thread = widget.querySelector('.chat-thread');
    const quickButtons = widget.querySelectorAll('.chat-quick button');

    const botReplies = [
        "Got it! Please share your preferred date, time, and number of guests.",
        "Our team will confirm shortly. Meanwhile, would you like to see vegetarian options?",
        "We can arrange live music and custom cakes for events. Should I note that down?"
    ];

    const openPanel = () => panel.classList.add('open');
    const closePanel = () => panel.classList.remove('open');

    const addMessage = (text, sender = 'user') => {
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${sender}`;
        bubble.innerHTML = `<p>${text}</p>`;
        thread.appendChild(bubble);
        thread.scrollTop = thread.scrollHeight;
    };

    toggle?.addEventListener('click', () => {
        panel.classList.toggle('open');
        if (panel.classList.contains('open')) {
            setTimeout(() => widget.querySelector('input[name=\"message\"]')?.focus(), 200);
        }
    });

    closeBtn?.addEventListener('click', closePanel);

    quickButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const reply = btn.dataset.reply || btn.textContent;
            addMessage(reply, 'user');
            setTimeout(() => addMessage(botReplies[0], 'bot'), 400);
            openPanel();
        });
    });

    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        const input = form.querySelector('input[name=\"message\"]');
        const text = input.value.trim();
        if (!text) return;

        addMessage(text, 'user');
        input.value = '';

        const botText = botReplies[Math.floor(Math.random() * botReplies.length)];
        setTimeout(() => addMessage(botText, 'bot'), 450);
    });
})();
</script>
@endpush
