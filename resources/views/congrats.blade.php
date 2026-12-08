<x-guest-layout>
    <div class="rwg-page-container d-flex flex-column justify-content-between text-center"
         style="min-height: 100vh; min-height: 100dvh;">

        <!-- Top Header -->
        <x-rwg-header :backUrl="route('dashboard')" />

        <!-- Thank You Message -->
        <div class="w-100 mb-auto pt-4 px-2 animate-entry">
            <h1 class="text-white fw-bold mb-3" style="font-size: clamp(1.75rem, 5.5vw, 2.1rem); text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);">
                Thank You
            </h1>
            <p class="text-white mx-auto mb-0" style="max-width: 310px; font-size: 0.95rem; line-height: 1.5; opacity: 0.95; text-shadow: 0 1px 6px rgba(0, 0, 0, 0.6);">
                Thank you for taking part in the Christmas Trail Challenge. Keep sharing the joy, and have a magical day at Resorts World Genting.
            </p>
        </div>

        <!-- Bottom Action -->
        <div class="w-100 text-center pt-4 pb-2 animate-entry delay-2">
            <a href="{{ route('dashboard') }}" class="rwg-btn-gold text-decoration-none mx-auto" style="max-width: 260px;">
                COMPLETE
            </a>
        </div>
    </div>
</x-guest-layout>
