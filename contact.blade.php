
<x-layout>
    <section class="page-section container">

        <h1>{{ $title }}</h1>

        <p>We would love to hear from you!</p>

        <div class="contact-box">
            <h3>Get in Touch</h3>

            <p>Email: campushub@example.com</p>
            <p>Location: University Campus</p>
            <p>Opening Hours: Monday - Friday</p>
        </div>

        <h2>Send Us a Message</h2>

        <form class="contact-form">
            <input type="text" placeholder="Your Name">

            <input type="email" placeholder="Your Email">

            <textarea placeholder="Your Message"></textarea>

            <button type="button" class="btn">
                Send Message
            </button>
        </form>

    </section>
</x-layout>
