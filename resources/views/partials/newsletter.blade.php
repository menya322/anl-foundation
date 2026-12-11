{{-- Newsletter strip. POST /newsletter stores the subscriber and returns here with #newsletter. --}}
<section id="newsletter" aria-labelledby="newsletter-title" class="bg-cream pb-16 pt-4 lg:pb-20">
    <div class="container-site">
        <div class="flex flex-col gap-6 rounded-2xl border border-line bg-white p-6 shadow-card md:flex-row md:items-center md:justify-between md:p-8 lg:px-10">
            <div class="flex items-start gap-4">
                <span class="grid size-14 shrink-0 place-items-center rounded-full bg-sand text-brand-orange">
                    <x-heroicon-o-envelope class="size-7" aria-hidden="true" />
                </span>
                <div>
                    <h2 id="newsletter-title" class="text-2xl md:text-[1.75rem]">Stay Updated</h2>
                    <p class="mt-1 text-muted">Job tips, event invites and impact stories, straight to your inbox.</p>
                </div>
            </div>

            @if (session('newsletter_ok'))
                <div role="status" class="flex items-center gap-3 rounded-lg bg-sand px-5 py-4 md:max-w-md">
                    <x-heroicon-o-check-circle class="size-6 shrink-0 text-brand-green" aria-hidden="true" />
                    <p class="font-semibold text-ink">You're subscribed. Thanks for staying connected!</p>
                </div>
            @else
                <form method="POST" action="{{ route('newsletter.store') }}" class="relative flex w-full flex-col gap-3 sm:flex-row md:max-w-md">
                    @csrf
                    <x-honeypot />
                    <label for="newsletter-email" class="sr-only">Email address</label>
                    <input type="email" id="newsletter-email" name="email" required autocomplete="email" placeholder="Your email address"
                           class="min-w-0 flex-1 rounded-lg border border-line bg-cream px-4 py-3 text-ink placeholder:text-muted focus:border-brand-green focus:outline-none focus:ring-2 focus:ring-brand-green/30">
                    <x-button type="submit" variant="primary">Subscribe</x-button>
                </form>
            @endif
        </div>
    </div>
</section>
