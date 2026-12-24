
<x-layout>
    <section class="hero">
        <div class="container">
            <h1>{{ $title }}</h1>
            <p>{{ $tagline }}</p>

            <p>
                Welcome to Campus Hub, a place where
                students connect, share ideas and
                develop new skills.
            </p>

            <a href="{{ route('about') }}" class="btn">
                Explore Our Club
            </a>
        </div>
    </section>

    <section class="features container">
        <h2>What We Offer</h2>

        <div class="cards">
            <div class="card">
                <h3>Learning</h3>
                <p>Learn new skills through activities and workshops.</p>
            </div>

            <div class="card">
                <h3>Community</h3>
                <p>Meet students and build meaningful connections.</p>
            </div>

            <div class="card">
                <h3>Growth</h3>
                <p>Improve your confidence and professional skills.</p>
            </div>
        </div>
    </section>
</x-layout>
