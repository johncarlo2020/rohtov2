@props(['backUrl' => route('dashboard')])

<div class="d-flex align-items-center justify-content-between w-100 mb-3" style="padding-top: calc(env(safe-area-inset-top, 0px) + 0.85rem);">
    <a href="{{ $backUrl }}" class="rwg-circle-btn" aria-label="Back">
        <i class="fa-solid fa-chevron-left fs-5"></i>
    </a>
    <div class="flex-grow-1 text-center">
        @include('components.branding')
    </div>
    <div class="dropdown rwg-menu-dropdown-wrapper">
        <button type="button"
                class="rwg-menu-btn"
                id="rwgBurgerMenuBtn"
                data-bs-toggle="dropdown"
                data-bs-display="static"
                aria-expanded="false"
                aria-label="Toggle Menu">
            <i class="fa-solid fa-bars text-white fs-5"></i>
        </button>
        <div class="dropdown-menu dropdown-menu-end rwg-burger-dropdown" aria-labelledby="rwgBurgerMenuBtn">
            <div class="rwg-dropdown-header d-flex justify-content-between align-items-center mb-3">
                <span class="rwg-dropdown-title">Menu</span>
                <button type="button" class="rwg-dropdown-close" data-bs-dismiss="dropdown" aria-label="Close">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('dashboard') }}" class="rwg-dropdown-item">
                    <span>MY MAP</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('profile.edit') }}" class="rwg-dropdown-item">
                    <span>MY PROFILE</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
                <a href="{{ route('faq') }}" class="rwg-dropdown-item">
                    <span>FAQ</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
