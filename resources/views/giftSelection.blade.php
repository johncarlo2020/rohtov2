<x-guest-layout>
    <div class="rwg-page-container d-flex flex-column justify-content-between"
         style="min-height: 100vh; min-height: 100dvh;">

        <!-- Top Header -->
        <x-rwg-header :backUrl="route('dashboard')" />

        <!-- Middle Card: How to Redeem Your Exclusive Gift -->
        <div class="w-100 my-auto py-2">
            <div class="p-4 rounded-4 shadow-lg text-white"
                 style="background: rgba(0, 0, 0, 0.72); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.1);">

                <div class="text-center mb-3">
                    <img src="{{ asset('images/rwg/RWG_Gift_Box.webp') }}"
                         alt="Exclusive Gift"
                         width="235" height="295"
                         fetchpriority="high"
                         decoding="async"
                         class="mx-auto d-block"
                         style="height: 92px; width: auto; object-fit: contain;" />
                </div>

                <h1 class="text-center text-white fw-bold mb-3" style="font-size: 1.08rem; line-height: 1.35;">
                    How to Redeem Your<br>Exclusive Gift:
                </h1>

                <ol class="ps-3 mb-0 text-white" style="font-size: 0.86rem; line-height: 1.5; list-style: decimal;">
                    <li class="mb-2">
                        Share the Magic: Post a photo of your wonderful winter moments here in Genting on your social media (Instagram, Facebook, or TikTok).
                    </li>
                    <li class="mb-2">
                        Add the Hashtag: Make sure to include #gentingwinterwonderland2026 in your caption.
                    </li>
                    <li>
                        Claim Your Prize: Head over to the Kimhua Atrium, show your social media post and this completion screen to our event crew, and collect your exclusive gift from Resorts World Genting!
                    </li>
                </ol>
            </div>

            <!-- Social Media Share Icons -->
            <div class="text-center mt-4">
                <p class="text-white small fw-semibold mb-2" style="text-shadow: 0 1px 4px rgba(0, 0, 0, 0.6);">
                    Share on your social media
                </p>
                <div class="d-flex justify-content-center align-items-center gap-3">
                    <a href="https://www.facebook.com"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Share on Facebook"
                       class="d-inline-flex align-items-center justify-content-center rounded-circle text-white text-decoration-none shadow"
                       style="width: 44px; height: 44px; background-color: #1877F2; font-size: 1.35rem;">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="Share on Instagram"
                       class="d-inline-flex align-items-center justify-content-center text-white text-decoration-none shadow"
                       style="width: 44px; height: 44px; border-radius: 12px; background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); font-size: 1.5rem;">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Bottom CTA -->
        <div class="w-100 text-center pt-3 pb-2">
            <a href="{{ route('station', 7) }}" class="rwg-btn-gold text-decoration-none mx-auto" style="max-width: 260px;">
                NEXT
            </a>
        </div>
    </div>
</x-guest-layout>
