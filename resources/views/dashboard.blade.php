<x-app-layout>
    @push('styles')
        <link rel="preload" as="image" href="{{ asset('images/rwg/02 RW Genting Winter_map_2x.webp') }}" fetchpriority="high" />
    @endpush

    <style>
        /* Hide default footer on full-bleed map dashboard */
        .dashboard .footer,
        body.dashboard .footer {
            display: none !important;
        }

        .rwg-dashboard-wrapper {
            width: 100%;
            min-height: 100vh;
            min-height: 100dvh;
            background-color: #120924;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            overflow-x: hidden;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            position: relative;
        }

        .rwg-map-container {
            position: relative;
            width: 100%;
            max-width: 480px;
            min-height: 100vh;
            min-height: 100dvh;
            aspect-ratio: 804 / 1748;
            background-image: url('{{ asset('images/rwg/02 RW Genting Winter_map_2x.webp') }}');
            background-size: 100% 100%;
            background-repeat: no-repeat;
            background-position: top center;
            overflow: hidden;
            box-shadow: 0 0 35px rgba(0, 0, 0, 0.6);
            touch-action: pan-y;
        }

        /* Top Header */
        .rwg-dash-header {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 50;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: calc(env(safe-area-inset-top, 0px) + 0.85rem) 1.25rem 0.5rem 1.25rem;
        }

        .rwg-dash-logo {
            height: clamp(40px, 10vw, 48px);
            max-height: 48px;
            width: auto;
            object-fit: contain;
            cursor: pointer;
        }

        .rwg-menu-dropdown-wrapper {
            position: static;
        }

        .rwg-menu-btn {
            position: absolute;
            right: 1.25rem;
            top: calc(env(safe-area-inset-top, 0px) + 0.85rem);
            z-index: 60;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.55);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1.5px solid rgba(255, 255, 255, 0.75);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease, background-color 0.2s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .rwg-menu-btn:hover, .rwg-menu-btn:focus {
            background: rgba(255, 255, 255, 0.75);
            color: #ffffff;
            transform: scale(1.05);
        }

        .rwg-burger-dropdown {
            position: absolute !important;
            top: calc(env(safe-area-inset-top, 0px) + 4.5rem) !important;
            left: 1rem !important;
            right: 1rem !important;
            width: auto !important;
            max-width: none !important;
            transform: none !important;
            margin: 0 !important;
            background-color: #DEB579 !important;
            border: none !important;
            border-radius: 24px !important;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.5) !important;
            padding: 24px 20px !important;
            z-index: 1000 !important;
        }

        .rwg-dropdown-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-left: 20px;
            padding-right: 16px;
        }

        .rwg-dropdown-title {
            font-family: 'Brown', 'Mulish', sans-serif;
            font-weight: 800;
            font-size: 1.35rem;
            color: #1E120A;
            line-height: 1;
        }

        .rwg-dropdown-close {
            background: transparent;
            border: none;
            font-size: 1.45rem;
            line-height: 1;
            color: #1E120A;
            cursor: pointer;
            padding: 4px;
            transition: opacity 0.2s ease;
        }

        .rwg-dropdown-close:hover {
            opacity: 0.7;
        }

        .rwg-dropdown-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 20px;
            border-radius: 16px;
            text-decoration: none !important;
            font-family: 'Brown', 'Mulish', sans-serif;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
            color: #1E120A !important;
            transition: background-color 0.2s ease;
        }

        .rwg-dropdown-item.active {
            background-color: #C89B50;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .rwg-dropdown-item:hover:not(.active) {
            background-color: rgba(200, 155, 80, 0.3);
        }

        .rwg-dropdown-item i {
            font-size: 1.35rem;
            color: #1E120A;
            font-weight: 900;
        }

        /* Interactive Stations on the Map */
        .rwg-checkpoint-node {
            position: absolute;
            text-decoration: none;
            display: block;
            cursor: pointer;
            transition: transform 0.2s ease;
            z-index: 25;
            filter: drop-shadow(0 3px 6px rgba(0, 0, 0, 0.35));
            -webkit-tap-highlight-color: transparent;
        }

        .rwg-checkpoint-node:hover,
        .rwg-checkpoint-node:active {
            transform: scale(1.04);
            z-index: 35;
        }

        .rwg-checkpoint-img {
            width: 100%;
            height: auto;
            display: block;
            pointer-events: none;
            user-select: none;
            -webkit-user-select: none;
        }

        /* Bottom Action Banner */
        .rwg-dash-footer {
            position: absolute;
            top: 93.0%;
            left: 50%;
            transform: translateX(-50%);
            width: 92%;
            max-width: 340px;
            z-index: 40;
            text-align: center;
        }

        .rwg-dash-footer .rwg-explore-banner {
            color: #FFFFFF;
            font-weight: 800;
            font-size: clamp(1rem, 4.4vw, 1.25rem);
            letter-spacing: clamp(0.4px, 0.2vw, 0.9px);
            text-transform: uppercase;
            white-space: nowrap;
            -webkit-text-stroke: 5px #DF3B3E;
            paint-order: stroke fill;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.35);
            cursor: default;
        }

        @media (max-width: 380px) {
            .rwg-burger-dropdown {
                left: 0.75rem !important;
                right: 0.75rem !important;
                padding: 18px 14px !important;
            }

            .rwg-dropdown-header {
                padding-left: 16px;
                padding-right: 12px;
            }

            .rwg-dropdown-title {
                font-size: 1.2rem;
            }

            .rwg-dropdown-item {
                font-size: 1.1rem;
                padding: 14px 16px;
            }

            .rwg-dash-footer {
                width: 78%;
            }
        }

        /* Drawer / Offcanvas Customization */
        .offcanvas-rwg {
            background: rgba(22, 10, 36, 0.96) !important;
            backdrop-filter: blur(12px);
            color: #ffffff;
            border-left: 1px solid rgba(212, 149, 43, 0.3) !important;
        }

        .station-item {
            background: rgba(45, 20, 65, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 16px;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
            text-decoration: none;
            color: #ffffff;
            display: flex;
            align-items: center;
            padding: 12px 14px;
            gap: 12px;
        }

        .station-item:hover, .station-item:focus {
            transform: translateY(-2px);
            border-color: #D4952B;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
            color: #ffffff;
        }

        .station-item.completed {
            border-color: rgba(64, 163, 85, 0.6);
            background: rgba(30, 45, 35, 0.9);
        }

        .badge-status {
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        .badge-completed {
            background: #2E7D32;
            color: #ffffff;
        }

        .badge-pending {
            background: rgba(212, 149, 43, 0.25);
            color: #F3C353;
            border: 1px solid rgba(212, 149, 43, 0.5);
        }
    </style>

    <div class="rwg-dashboard-wrapper">
        <div class="rwg-map-container" id="mapContainer">
            <!-- Top Header: RWG Red Logo & Menu Button -->
            <header class="rwg-dash-header">
                <img src="{{ asset('images/rwg/RWG RED_LOGO_2x.webp') }}"
                     alt="Resorts World Genting"
                     class="rwg-dash-logo"
                     width="200"
                     height="40"
                     fetchpriority="high"
                     decoding="async"
                     onclick="window.location.reload();" />
                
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
                            <button type="button" class="rwg-dropdown-close" id="rwgCloseMenuBtn" aria-label="Close">
                                <i class="fa-solid fa-xmark"></i>
                            </button>
                        </div>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('dashboard') }}" class="rwg-dropdown-item active">
                                <span>MY MAP</span>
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
            </header>

            @php
                $s1Done = in_array(1, $completedStationIds);
                $s2Done = in_array(2, $completedStationIds);
                $s3Done = in_array(3, $completedStationIds);
                $s4Done = in_array(4, $completedStationIds);
                $s5Done = in_array(5, $completedStationIds);
                $s6Done = in_array(6, $completedStationIds);
            @endphp

            <!-- ============================================== -->
            <!-- STATION 7 (GIFT REDEMPTION CHECKPOINT)         -->
            <!-- ============================================== -->
            @if($allCompleted)
                @if($isRedeemed)
                    <a href="{{ route('congrats') }}" class="rwg-checkpoint-node" style="top: 83.5%; left: 35.0%; width: 30.0%; z-index: 42;" title="Reward Claimed">
                        <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 7_2x.webp') }}" class="rwg-checkpoint-img" alt="Gift Redemption" decoding="async">
                    </a>
                @else
                    <a href="#" data-bs-toggle="modal" data-bs-target="#redeemModal" class="rwg-checkpoint-node" style="top: 83.5%; left: 35.0%; width: 30.0%; z-index: 42;" title="Claim Gift">
                        <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 7_2x.webp') }}" class="rwg-checkpoint-img" alt="Gift Redemption" decoding="async">
                    </a>
                @endif
            @else
                <div class="rwg-checkpoint-node"
                     style="top: 83.5%; left: 35.0%; width: 30.0%; z-index: 42; cursor: pointer;"
                     data-bs-toggle="modal"
                     data-bs-target="#giftLockedModal"
                     title="Gift Redemption (Locked)">
                    <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 7_2x.webp') }}" class="rwg-checkpoint-img" alt="Gift Redemption" decoding="async">
                </div>
            @endif

            <!-- ============================================== -->
            <!-- STATION 6: SKYAVENUE                           -->
            <!-- ============================================== -->
            <a href="{{ route('station', 6) }}" class="rwg-checkpoint-node" style="top: 28.5%; left: 7.0%; width: 38.0%;" title="SkyAvenue (Near Level 1, Swensen's)">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 6' . ($s6Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="SkyAvenue" decoding="async">
            </a>

            <!-- ============================================== -->
            <!-- STATION 5: PAVILION HALL                       -->
            <!-- ============================================== -->
            <a href="{{ route('station', 5) }}" class="rwg-checkpoint-node" style="top: 28.5%; left: 55.0%; width: 38.0%;" title="Pavilion Hall (Near Skytropolis Indoor Theme Park)">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 5' . ($s5Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="Pavilion Hall" decoding="async">
            </a>

            <!-- ============================================== -->
            <!-- STATION 4: KIMHUA ATRIUM                       -->
            <!-- ============================================== -->
            <a href="{{ route('station', 4) }}" class="rwg-checkpoint-node" style="top: 46.5%; left: 7.0%; width: 38.0%;" title="Kimhua Atrium">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 4' . ($s4Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="Kimhua Atrium" decoding="async">
            </a>

            <!-- ============================================== -->
            <!-- STATION 3: GENTING SKYWORLDS THEME PARK        -->
            <!-- ============================================== -->
            <a href="{{ route('station', 3) }}" class="rwg-checkpoint-node" style="top: 46.5%; left: 55.0%; width: 38.0%;" title="Genting SkyWorlds Theme Park (Studio Plaza)">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 3' . ($s3Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="Genting SkyWorlds" decoding="async">
            </a>

            <!-- ============================================== -->
            <!-- STATION 2: ARENA OF STARS                      -->
            <!-- ============================================== -->
            <a href="{{ route('station', 2) }}" class="rwg-checkpoint-node" style="top: 64.5%; left: 7.0%; width: 38.0%;" title="Arena of Stars">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 2' . ($s2Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="Arena of Stars" decoding="async">
            </a>

            <!-- ============================================== -->
            <!-- STATION 1: GATEWAY ENTRANCE                    -->
            <!-- ============================================== -->
            <a href="{{ route('station', 1) }}" class="rwg-checkpoint-node" style="top: 64.5%; left: 55.0%; width: 38.0%;" title="Genting SkyWorlds Theme Park (Gateway Entrance)">
                <img src="{{ asset('images/rwg/RWG_Checkpoint-Station 1' . ($s1Done ? '_complete' : '') . '_2x.webp') }}" class="rwg-checkpoint-img" alt="Madison Square" decoding="async">
            </a>

            <!-- Bottom Gradient Overlay -->
            <div style="position: absolute; left: 0; right: 0; bottom: 0; height: 24%; background: linear-gradient(to top, #120924 22%, rgba(18, 9, 36, 0.85) 62%, rgba(18, 9, 36, 0) 100%); z-index: 35; pointer-events: none;"></div>

            <!-- ============================================== -->
            <!-- BOTTOM BANNER: EXPLORE THE EXCITEMENT          -->
            <!-- ============================================== -->
            <div class="rwg-dash-footer" style="pointer-events: none;">
                <div class="rwg-explore-banner">
                    EXPLORE THE EXCITEMENT
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- STATION CHECKPOINTS DRAWER (BOTTOM / SIDE)                     -->
    <!-- ============================================================== -->
    <div class="offcanvas offcanvas-bottom offcanvas-rwg h-auto" tabindex="-1" id="stationDrawer" aria-labelledby="stationDrawerLabel" style="max-height: 85vh; border-top-left-radius: 24px; border-top-right-radius: 24px; border-top: 2px solid rgba(212, 149, 43, 0.4) !important;">
        <div class="offcanvas-header border-bottom border-white-50 py-3 px-4">
            <div>
                <h5 class="offcanvas-title text-white fw-bold mb-0">Checkpoints</h5>
                <span class="small text-warning fw-semibold">Treasure Hunt Progress: {{ $completedCount }} / {{ $totalStations }} Stations</span>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-4 overflow-y-auto">
            <!-- Progress Bar -->
            <div class="progress mb-4" style="height: 10px; background-color: rgba(255, 255, 255, 0.15); border-radius: 8px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                     style="width: {{ round(($completedCount / max(1, $totalStations)) * 100) }}%; background-color: #D4952B;" 
                     aria-valuenow="{{ $completedCount }}" aria-valuemin="0" aria-valuemax="{{ $totalStations }}">
                </div>
            </div>

            <!-- Redemption CTA if eligible -->
            @if($allCompleted)
                <div class="p-3 mb-4 rounded-4 text-center" style="background: rgba(212, 149, 43, 0.2); border: 1.5px solid #D4952B;">
                    <h6 class="text-warning fw-bold mb-2">🎉 All 6 Stations Completed!</h6>
                    @if($isRedeemed)
                        <a href="{{ route('congrats') }}" class="rwg-btn-gold py-2 text-decoration-none">
                            VIEW REWARD CONFIRMATION
                        </a>
                    @else
                        <button type="button" class="rwg-btn-gold py-2" data-bs-toggle="modal" data-bs-target="#redeemModal">
                            CLAIM YOUR GIFT NOW
                        </button>
                    @endif
                </div>
            @endif

            <!-- 6 Stations List -->
            <div class="d-flex flex-column gap-3 mb-3">
                @foreach($stations as $station)
                    @php
                        $isDone = in_array($station->id, $completedStationIds);
                        $checkpointIcon = asset('images/rwg/RWG_Checkpoint-Station ' . $station->id . '_2x.webp');
                    @endphp
                    <a href="{{ route('station', $station->id) }}" class="station-item {{ $isDone ? 'completed' : '' }}">
                        <img src="{{ $checkpointIcon }}" alt="{{ $station->name }}" width="50" height="50" loading="lazy" decoding="async" style="width: 50px; height: 50px; object-fit: contain;" />
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold" style="font-size: 0.95rem;">
                                    Station {{ $station->id }}: {{ $station->name }}
                                </span>
                                @if($isDone)
                                    <span class="badge-status badge-completed">
                                        <i class="fa-solid fa-check me-1"></i> STAMPED
                                    </span>
                                @else
                                    <span class="badge-status badge-pending">
                                        CHECK IN
                                    </span>
                                @endif
                            </div>
                            @if(!empty($station->description))
                                <div class="small text-white-50" style="font-size: 0.82rem; line-height: 1.3;">
                                    {{ $station->description }}
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- GIFT REDEMPTION LOCKED MODAL                                   -->
    <!-- ============================================================== -->
    <div class="modal fade" id="giftLockedModal" tabindex="-1" aria-labelledby="giftLockedModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 340px; width: 90%; margin-left: auto !important; margin-right: auto !important;">
            <div class="modal-content rounded-4 border-0 p-4 shadow-lg text-center" style="background: #ffffff !important; color: #1E0B2B !important; margin: 0 auto !important; border-radius: 24px !important;">
                <div class="modal-body p-0">
                    <div class="mb-3 d-flex justify-content-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width: 60px; height: 60px; border: 2.5px solid #d4952b; background: rgba(212, 149, 43, 0.08); color: #d4952b; margin: 0 auto;">
                            <i class="fa-solid fa-gift" style="font-size: 26px;"></i>
                        </div>
                    </div>

                    <h4 class="fw-bold mb-3" style="font-size: 1.25rem; color: #1E0B2B !important;">
                        Gift Redemption Locked
                    </h4>

                    <p class="mb-4 text-center" style="color: #4A5568 !important; font-size: 0.95rem; line-height: 1.5; font-weight: 500; display: block !important;">
                        Complete all 6 stations to unlock your gift!
                    </p>

                    <button type="button" class="rwg-btn-gold border-0 w-100 py-2" data-bs-dismiss="modal">
                        GOT IT
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- REDEMPTION MODAL (Image 1: Mission Accomplished)               -->
    <!-- ============================================================== -->
    <div class="modal fade" id="redeemModal" tabindex="-1" aria-labelledby="redeemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 340px; width: 90%; margin-left: auto !important; margin-right: auto !important;">
            <div class="modal-content rounded-4 border-0 p-4 shadow-lg text-center" style="background: #ffffff !important; color: #1E0B2B !important; margin: 0 auto !important; border-radius: 24px !important;">
                <div class="modal-body p-0">
                    @if($isDailyQuotaFull)
                        <!-- Red exclamation circle icon -->
                        <div class="mb-3 d-flex justify-content-center">
                            <div style="width: 56px; height: 56px; border-radius: 50%; border: 3px solid #E53E3E; display: flex; align-items: center; justify-content: center; color: #E53E3E; font-size: 1.7rem;">
                                <i class="fa-solid fa-exclamation"></i>
                            </div>
                        </div>

                        <h4 id="redeemModalLabel" class="fw-bold mb-3" style="font-size: 1.15rem; color: #1E0B2B !important; line-height: 1.35;">
                            Gift redemption limit to {{ $dailyLimit }} redemption per day.
                        </h4>

                        <p class="small mb-4" style="font-size: 0.9rem; line-height: 1.5; color: #4A5568 !important;">
                            Fully redeemed.<br>
                            Please come back again tomorrow.
                        </p>

                        <button type="button" class="rwg-btn-gold border-0 w-100 py-2" data-bs-dismiss="modal">
                            NEXT
                        </button>
                    @else
                        <!-- Green checkmark circle icon -->
                        <div class="mb-3 d-flex justify-content-center">
                            <div style="width: 56px; height: 56px; border-radius: 50%; border: 3px solid #16D916; display: flex; align-items: center; justify-content: center; color: #16D916; font-size: 1.7rem;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        </div>

                        <h4 id="redeemModalLabel" class="fw-bold mb-3" style="font-size: 1.12rem; color: #1E120A; line-height: 1.35;">
                            Mission Accomplished!<br>
                            You've Unlocked Your Prize!
                        </h4>

                        <p class="small mb-4" style="font-size: 0.88rem; line-height: 1.5; color: #555555 !important;">
                            You've completed the trail and earned yourself a prize! Tap on gift redemption for the next step.
                        </p>

                        <a href="{{ route('station.giftselection') }}" class="rwg-btn-gold py-2 w-100 text-decoration-none">
                            NEXT
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- FAQ MODAL                                                      -->
    <!-- ============================================================== -->
    <div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable text-dark">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold" id="faqModalLabel">Campaign FAQ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading1">
                                <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse1">
                                    1. Campaign Overview
                                </button>
                            </h2>
                            <div id="faqCollapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    The Resorts World Genting Winter Wonderland 2026 Treasure Hunt is an interactive digital trail across 6 locations. Open to all guests. No mobile app download required—participate directly in your phone browser.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading2">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse2">
                                    2. Game Mechanics
                                </button>
                            </h2>
                            <div id="faqCollapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Visit all 6 physical stations across Resorts World Genting in any order:
                                    <ol class="mt-2 mb-0">
                                        <li>Madison Square</li>
                                        <li>Arena of Stars</li>
                                        <li>Genting SkyWorlds Theme Park – Studio Plaza</li>
                                        <li>Kimhua Atrium</li>
                                        <li>Pavilion Hall – Near Skyropolis Indoor Theme Park</li>
                                        <li>SkyAvenue – Near Level 1, Swensen's</li>
                                    </ol>
                                    Scan each QR code using this website to collect stamps.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading3">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse3">
                                    3. Camera & QR Code Scanning
                                </button>
                            </h2>
                            <div id="faqCollapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Select any station and tap "SCAN QR CODE". When prompted, allow camera permissions in Chrome (Android) or Safari (iOS). If camera access is blocked, check your browser site settings to enable camera permissions.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading4">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse4">
                                    4. Registration, Login & Entry Limits
                                </button>
                            </h2>
                            <div id="faqCollapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Register with your Full Name, Email, Date of Birth, and optional Genting Rewards (GRC) Member ID. One redemption per participant. Your progress is saved automatically and restored whenever you log in with your email.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faqHeading5">
                                <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faqCollapse5">
                                    5. Prize Redemption
                                </button>
                            </h2>
                            <div id="faqCollapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body small">
                                    Once all 6 stations are completed, gift redemption is unlocked. Redemptions are capped at 300 gifts per day on a first-come, first-served basis. If the daily limit is exhausted, participants may return the following day while campaign supplies last.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- TERMS MODAL                                                    -->
    <!-- ============================================================== -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable text-dark">
            <div class="modal-content" style="border-radius: 20px;">
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Terms & Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small">
                    <p>The Resorts World Genting Winter Wonderland 2026 Treasure Hunt is organized by Resorts World Genting. Open to all registered guests. Gifts are subject to a daily limit of 300 redemptions. Non-transferable and cannot be exchanged for cash.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Dropdown menu close button
            const closeMenuBtn = document.getElementById('rwgCloseMenuBtn');
            const burgerBtn = document.getElementById('rwgBurgerMenuBtn');
            if (closeMenuBtn && burgerBtn) {
                closeMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const dd = bootstrap.Dropdown.getInstance(burgerBtn) || new bootstrap.Dropdown(burgerBtn);
                    dd.hide();
                });
            }

            const confirmBtn = document.getElementById('confirmRedeemBtn');
            const msgBox = document.getElementById('redeemMsg');

            if (confirmBtn) {
                confirmBtn.addEventListener('click', function() {
                    confirmBtn.disabled = true;
                    confirmBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Processing...';
                    msgBox.innerHTML = '';

                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                    fetch('{{ route("giftselection.redeem") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({})
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            msgBox.innerHTML = '<span class="text-success fw-bold">' + data.message + '</span>';
                            setTimeout(() => {
                                window.location.href = data.redirect || '{{ route("congrats") }}';
                            }, 1000);
                        } else {
                            confirmBtn.disabled = false;
                            confirmBtn.innerHTML = 'CONFIRM & REDEEM GIFT';
                            msgBox.innerHTML = '<span class="text-danger fw-bold">' + (data.message || 'Redemption failed.') + '</span>';
                        }
                    })
                    .catch(err => {
                        confirmBtn.disabled = false;
                        confirmBtn.innerHTML = 'CONFIRM & REDEEM GIFT';
                        msgBox.innerHTML = '<span class="text-danger">Network error. Please try again.</span>';
                    });
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
