<x-guest-layout>
    <div class="rwg-page-container">
        <!-- Top Section: Resorts World Genting Logo -->
        <div class="d-flex justify-content-center mb-4 pt-2">
            @include('components.branding')
        </div>

        <!-- Page Title -->
        <h1 class="rwg-title">SIGN UP</h1>

        <!-- Registration Form with Alpine State -->
        <div class="w-100"
             x-data="{
                 dob: '{{ old('dob', '') }}',
                 maxDob: '{{ date('Y-m-d', strtotime('-1 day')) }}',
                 maxYear: {{ (int) date('Y', strtotime('-1 day')) }},
                 maxMonth: {{ (int) date('n', strtotime('-1 day')) - 1 }},
                 showDobModal: false,
                 dobError: false,
                 tempDob: '{{ old('dob', '') }}',
                 calMonth: {{ (int) date('n', strtotime('-1 day')) - 1 }},
                 calYear: {{ (int) date('Y', strtotime('-1 day')) }},
                 formattedDob() {
                     if (!this.dob) return '';
                     const parts = this.dob.split('-');
                     return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : this.dob;
                 },
                 openDatePicker() {
                     this.tempDob = this.dob;
                     if (this.dob && /^\d{4}-\d{2}-\d{2}$/.test(this.dob)) {
                         const [y, m] = this.dob.split('-').map(Number);
                         this.calYear = Math.min(Math.max(y, 1920), this.maxYear);
                         this.calMonth = m - 1;
                     } else {
                         this.calYear = this.maxYear;
                         this.calMonth = this.maxMonth;
                     }
                     this.showDobModal = true;
                 },
                 prevMonth() {
                     if (this.calMonth === 0) {
                         if (this.calYear > 1920) {
                             this.calYear--;
                             this.calMonth = 11;
                         }
                     } else {
                         this.calMonth--;
                     }
                 },
                 nextMonth() {
                     if (this.calYear === this.maxYear && this.calMonth >= this.maxMonth) return;
                     if (this.calMonth === 11) {
                         if (this.calYear < this.maxYear) {
                             this.calYear++;
                             this.calMonth = 0;
                         }
                     } else {
                         this.calMonth++;
                     }
                 },
                 prevYear() {
                     if (this.calYear > 1920) this.calYear--;
                 },
                 nextYear() {
                     if (this.calYear < this.maxYear) {
                         this.calYear++;
                         if (this.calYear === this.maxYear && this.calMonth > this.maxMonth) {
                             this.calMonth = this.maxMonth;
                         }
                     }
                 },
                 calendarDays() {
                     const firstDay = new Date(this.calYear, this.calMonth, 1).getDay();
                     const cells = [];
                     for (let i = 0; i < 42; i++) {
                         const d = new Date(this.calYear, this.calMonth, 1 - firstDay + i);
                         const y = d.getFullYear();
                         const m = d.getMonth();
                         const day = d.getDate();
                         const iso = `${y}-${String(m + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                         cells.push({
                             iso,
                             day,
                             year: y,
                             month: m,
                             inMonth: y === this.calYear && m === this.calMonth,
                             disabled: iso > this.maxDob || y < 1920,
                         });
                     }
                     return cells;
                 },
                 selectCell(cell) {
                     if (cell.disabled) return;
                     this.tempDob = cell.iso;
                     if (!cell.inMonth) {
                         this.calYear = cell.year;
                         this.calMonth = cell.month;
                     }
                 },
                 confirmDatePicker() {
                     if (!this.tempDob) return;
                     this.dob = this.tempDob;
                     this.dobError = false;
                     this.showDobModal = false;
                     this.checkAge();
                 },
                 isGrcMember: {{ old('grc_id') ? 'true' : 'false' }},
                 agreedPrivacy: {{ old('privacy_policy') ? 'true' : 'false' }},
                 agreedBiometric: {{ old('biometric_consent') ? 'true' : 'false' }},
                 agreedTerms: {{ old('terms_conditions') ? 'true' : 'false' }},
                 guardianConsent: {{ old('guardian_consent') ? 'true' : 'false' }},
                 showAgeModal: false,
                 underGuidanceInModal: false,
                 isUnder18() {
                     if (!this.dob) return false;
                     const birthDate = new Date(this.dob);
                     const today = new Date();
                     let age = today.getFullYear() - birthDate.getFullYear();
                     const m = today.getMonth() - birthDate.getMonth();
                     if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                         age--;
                     }
                     return age < 18;
                 },
                 checkAge() {
                     if (this.isUnder18() && !this.guardianConsent) {
                         this.showAgeModal = true;
                     }
                 },
                 confirmModalGuidance() {
                     if (this.underGuidanceInModal) {
                         this.guardianConsent = true;
                         this.showAgeModal = false;
                     }
                 },
                 canSubmit() {
                     const basic = this.agreedPrivacy && this.agreedBiometric && this.agreedTerms;
                     return this.isUnder18() ? (basic && this.guardianConsent) : basic;
                 }
             }">

            <style>
                .rwg-cal-nav-btn {
                    width: 32px;
                    height: 32px;
                    border: none;
                    background: transparent;
                    color: #374151;
                    border-radius: 50%;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    font-size: 0.85rem;
                    transition: background-color 0.15s ease;
                }
                .rwg-cal-nav-btn:hover:not(:disabled) {
                    background-color: #f3f4f6;
                }
                .rwg-cal-nav-btn:disabled {
                    opacity: 0.3;
                    cursor: not-allowed;
                }
                .rwg-cal-select {
                    border: none !important;
                    background: transparent !important;
                    color: #1f2937 !important;
                    font-family: 'Brown', 'Mulish', sans-serif !important;
                    font-weight: 600 !important;
                    font-size: 0.92rem !important;
                    padding: 0.25rem 0.2rem !important;
                    cursor: pointer;
                    box-shadow: none !important;
                    outline: none;
                }
                .rwg-cal-grid {
                    display: grid;
                    grid-template-columns: repeat(7, 1fr);
                    row-gap: 4px;
                    text-align: center;
                }
                .rwg-cal-day {
                    width: 38px;
                    height: 38px;
                    margin: 0 auto;
                    border: none;
                    border-radius: 50%;
                    background: transparent;
                    font-size: 0.9rem;
                    font-weight: 500;
                    color: #1f2937;
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    cursor: pointer;
                    transition: background-color 0.15s ease, color 0.15s ease;
                }
                .rwg-cal-day.is-outside {
                    color: #9ca3af;
                }
                .rwg-cal-day:hover:not(:disabled):not(.is-selected) {
                    background-color: #f3f4f6;
                }
                .rwg-cal-day.is-selected {
                    background-color: #d81e38;
                    color: #ffffff;
                    font-weight: 700;
                }
                .rwg-cal-day:disabled {
                    opacity: 0.3;
                    cursor: not-allowed;
                }
                .rwg-cal-action {
                    background: transparent;
                    border: none;
                    color: #4a3f8c;
                    font-weight: 600;
                    font-size: 0.92rem;
                    padding: 0.45rem 0.85rem;
                    border-radius: 20px;
                    cursor: pointer;
                }
                .rwg-cal-action:hover:not(:disabled) {
                    background-color: rgba(74, 63, 140, 0.08);
                }
                .rwg-cal-action:disabled {
                    opacity: 0.4;
                    cursor: not-allowed;
                }
            </style>

            <form id="registerForm"
                  method="POST"
                  action="{{ route('register') }}"
                  class="w-100"
                  @submit="if (!dob) { $event.preventDefault(); dobError = true; openDatePicker(); }">
                @csrf

                <!-- Hidden input for guardian consent -->
                <input type="hidden" name="guardian_consent" :value="guardianConsent ? '1' : ''">

                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fname" class="rwg-label">Full Name</label>
                    <input id="fname"
                           name="fname"
                           type="text"
                           class="rwg-input @error('fname') is-invalid @enderror"
                           placeholder="Enter your full name"
                           value="{{ old('fname') }}"
                           required
                           autocomplete="name"
                           autofocus />
                    @error('fname')
                        <span class="text-danger small d-block mt-1"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- Email Address -->
                <div class="mb-3">
                    <label for="email" class="rwg-label">Email Address</label>
                    <input id="email"
                           name="email"
                           type="email"
                           class="rwg-input @error('email') is-invalid @enderror"
                           placeholder="Enter your email"
                           value="{{ old('email') }}"
                           required
                           autocomplete="email" />
                    @error('email')
                        <span class="text-danger small d-block mt-1"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- Date of Birth -->
                <div class="mb-3">
                    <label for="dob_display" class="rwg-label">Date of Birth</label>
                    <input type="hidden" id="dob" name="dob" :value="dob" />
                    <div class="position-relative">
                        <input id="dob_display"
                               type="text"
                               readonly
                               role="button"
                               aria-haspopup="dialog"
                               :aria-expanded="showDobModal"
                               class="rwg-input pe-5 cursor-pointer @error('dob') is-invalid @enderror"
                               :class="{ 'is-invalid': dobError }"
                               placeholder="dd/mm/yyyy"
                               :value="formattedDob()"
                               @click="showDobModal ? (showDobModal = false) : openDatePicker()"
                               @keydown.enter.prevent="openDatePicker()"
                               @keydown.space.prevent="openDatePicker()" />
                        <i class="fa-regular fa-calendar position-absolute top-50 end-0 translate-middle-y me-3 text-dark fs-5"
                           style="pointer-events: none; opacity: 0.7;"></i>

                        <!-- Date of Birth Calendar Popup -->
                        <div x-show="showDobModal"
                             x-cloak
                             x-transition.origin.top
                             @click.outside="showDobModal = false"
                             @keydown.escape.window="if (showDobModal) showDobModal = false"
                             role="dialog"
                             aria-label="Select Date of Birth"
                             style="position: absolute; top: calc(100% + 8px); left: 0; right: 0; margin-inline: auto; z-index: 1050; background: #ffffff; border-radius: 24px; padding: 1.15rem 1rem 0.9rem; max-width: 340px; width: 100%; box-shadow: 0 18px 40px rgba(0, 0, 0, 0.35);">
                            <!-- Month & Year Controls -->
                            <div class="d-flex align-items-center justify-content-between mb-3 px-1">
                                <div class="d-flex align-items-center">
                                    <button type="button" class="rwg-cal-nav-btn" aria-label="Previous month" @click="prevMonth()">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </button>
                                    <select class="rwg-cal-select" aria-label="Month" x-model.number="calMonth">
                                        @foreach(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'] as $idx => $mName)
                                            <option value="{{ $idx }}" :disabled="calYear === maxYear && {{ $idx }} > maxMonth">{{ $mName }}</option>
                                        @endforeach
                                    </select>
                                    <button type="button"
                                            class="rwg-cal-nav-btn"
                                            aria-label="Next month"
                                            :disabled="calYear === maxYear && calMonth >= maxMonth"
                                            @click="nextMonth()">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </button>
                                </div>

                                <div class="d-flex align-items-center">
                                    <button type="button"
                                            class="rwg-cal-nav-btn"
                                            aria-label="Previous year"
                                            :disabled="calYear <= 1920"
                                            @click="prevYear()">
                                        <i class="fa-solid fa-chevron-left"></i>
                                    </button>
                                    <select class="rwg-cal-select" aria-label="Year" x-model.number="calYear"
                                            @change="if (calYear === maxYear && calMonth > maxMonth) calMonth = maxMonth">
                                        @for($yr = (int) date('Y', strtotime('-1 day')); $yr >= 1920; $yr--)
                                            <option value="{{ $yr }}">{{ $yr }}</option>
                                        @endfor
                                    </select>
                                    <button type="button"
                                            class="rwg-cal-nav-btn"
                                            aria-label="Next year"
                                            :disabled="calYear >= maxYear"
                                            @click="nextYear()">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Weekday Headers -->
                            <div class="rwg-cal-grid mb-2" style="font-size: 0.85rem; font-weight: 500; color: #374151;">
                                <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
                            </div>

                            <!-- Calendar Days -->
                            <div class="rwg-cal-grid">
                                <template x-for="cell in calendarDays()" :key="cell.iso">
                                    <button type="button"
                                            class="rwg-cal-day"
                                            :class="{ 'is-outside': !cell.inMonth, 'is-selected': tempDob === cell.iso }"
                                            :disabled="cell.disabled"
                                            @click="selectCell(cell)"
                                            x-text="cell.day">
                                    </button>
                                </template>
                            </div>

                            <!-- Footer Actions -->
                            <div class="d-flex justify-content-end gap-2 mt-3">
                                <button type="button" class="rwg-cal-action" @click="showDobModal = false">Cancel</button>
                                <button type="button" class="rwg-cal-action" :disabled="!tempDob" @click="confirmDatePicker()">OK</button>
                            </div>
                        </div>
                    </div>
                    <span x-show="dobError" x-cloak class="text-danger small d-block mt-1">
                        <strong>Please select your date of birth.</strong>
                    </span>
                    @error('dob')
                        <span class="text-danger small d-block mt-1"><strong>{{ $message }}</strong></span>
                    @enderror
                </div>

                <!-- GRC Member Checkbox & Conditional Input -->
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <input type="checkbox" id="is_grc_member" class="rwg-checkbox" x-model="isGrcMember" />
                        <label for="is_grc_member" class="text-white fw-bold small m-0 cursor-pointer" style="text-shadow: 0 1px 4px rgba(0,0,0,0.5); font-size: 0.95rem;">
                            Are you a Genting Rewards Member?
                        </label>
                    </div>
                    <div x-show="isGrcMember" x-cloak x-transition class="mt-2">
                        <label for="grc_id" class="rwg-label">Key-in your GRC Member ID</label>
                        <input id="grc_id"
                               name="grc_id"
                               type="text"
                               inputmode="numeric"
                               pattern="\d{4}\s?\d{4}(\s?\d{1,2})?"
                               minlength="8"
                               maxlength="12"
                               autocorrect="off"
                               autocapitalize="none"
                               spellcheck="false"
                               :disabled="!isGrcMember"
                               @invalid="$el.setCustomValidity('Genting Reward Member ID must be 8 to 10 digits only.')"
                               @input="$el.value = $el.value.replace(/\D+/g, '').slice(0, 10).replace(/(\d{4})(?=\d)/g, '$1 '); $el.setCustomValidity('')"
                               class="rwg-input @error('grc_id') is-invalid @enderror"
                               placeholder="Your Genting Reward Member ID (e.g. 4035 5010)"
                               value="{{ old('grc_id') }}" />
                        @error('grc_id')
                            <span class="text-danger small d-block mt-1"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>
                </div>

                <hr class="rwg-divider" />

                <!-- Declaration Header -->
                <p class="text-white fw-bold mb-3" style="font-size: 0.92rem; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">
                    By signing up, I hereby expressly declare that:
                </p>

                <!-- Declaration Checkbox 1 -->
                <div class="d-flex align-items-start gap-2 mb-3">
                    <input type="checkbox" id="declaration_pdps" name="privacy_policy" value="1" class="rwg-checkbox mt-1" x-model="agreedPrivacy" required />
                    <label for="declaration_pdps" class="rwg-declaration-text">
                        I hereby expressly declare that I have read, understood and voluntarily and unconditionally agreed to the terms and conditions stipulated in the Personal Data Processing Statement and hereby consent to the use and processing of my Personal Data in the manner described in the Personal Data Processing Statement.
                    </label>
                </div>
                @error('privacy_policy')
                    <span class="text-danger small d-block mb-2"><strong>{{ $message }}</strong></span>
                @enderror

                <!-- Declaration Checkbox 2 -->
                <div class="d-flex align-items-start gap-2 mb-3">
                    <input type="checkbox" id="declaration_biometric" name="biometric_consent" value="1" class="rwg-checkbox mt-1" x-model="agreedBiometric" required />
                    <label for="declaration_biometric" class="rwg-declaration-text">
                        I hereby give my explicit consent to the collection, usage, processing, and storage of my Personal Data, including sensitive personal data such as biometric information (including but not limited to fingerprints, facial recognition data, live detection data, and any other biometric features that may be implemented in the future), in the manner and for the purposes set out in the Personal Data Protection Statement (PDPS) that was shown to me or accessed by me via <a href="https://www.rwgenting.com/PrivacyPolicy" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-underline fw-bold">https://www.rwgenting.com/PrivacyPolicy</a>
                    </label>
                </div>
                @error('biometric_consent')
                    <span class="text-danger small d-block mb-2"><strong>{{ $message }}</strong></span>
                @enderror

                <!-- Declaration Checkbox 3 -->
                <div class="d-flex align-items-start gap-2 mb-4">
                    <input type="checkbox" id="declaration_loyalty" name="terms_conditions" value="1" class="rwg-checkbox mt-1" x-model="agreedTerms" required />
                    <label for="declaration_loyalty" class="rwg-declaration-text">
                        I have read, understood, voluntarily and unconditionally agreed and accepted the <a href="https://www.rwgenting.com" target="_blank" rel="noopener noreferrer" class="text-white text-decoration-underline fw-bold">Terms and Conditions of the Genting Rewards Loyalty Programme</a>
                    </label>
                </div>
                @error('terms_conditions')
                    <span class="text-danger small d-block mb-2"><strong>{{ $message }}</strong></span>
                @enderror

                <!-- Submit Button -->
                <div class="mb-4 text-center">
                    <button id="submitButton"
                            type="submit"
                            class="rwg-btn-gold"
                            :disabled="!canSubmit()"
                            :class="{ 'opacity-50': !canSubmit() }">
                        SUBMIT
                    </button>
                </div>
            </form>

            <!-- Bottom Link -->
            <div class="rwg-footer-link mb-2">
                ALREADY REGISTERED? <a href="{{ route('login') }}">LOGIN HERE</a>
            </div>

            <!-- Age Verification Modal for Under 18 -->
            <div x-show="showAgeModal"
                 x-cloak
                 class="rwg-age-modal-backdrop">
                
                <div class="rwg-age-modal-card animate-entry"
                     @click.outside="if (underGuidanceInModal) showAgeModal = false"
                     style="background: #ffffff; border-radius: 24px; padding: 2rem 1.5rem; max-width: 320px; width: 100%; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.45); text-align: center;">

                    <!-- Red Exclamation Circle -->
                    <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                         style="width: 52px; height: 52px; border-radius: 50%; border: 2.5px solid #E03546; color: #E03546; font-size: 1.85rem; font-weight: 700; line-height: 1;">
                        !
                    </div>

                    <!-- Title -->
                    <h5 class="fw-bold mb-2 text-dark" style="font-size: 1.05rem; letter-spacing: -0.2px;">
                        Age Verification:
                    </h5>

                    <!-- Description -->
                    <p class="text-secondary small mb-3" style="font-size: 0.85rem; line-height: 1.45; color: #4A4A4A !important;">
                        As you are under 18, please ensure you are accessing this website under the supervision of a parent or legal guardian.
                    </p>

                    <!-- Checkbox -->
                    <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                        <input type="checkbox" id="modalUnderGuidance" class="rwg-checkbox" x-model="underGuidanceInModal" />
                        <label for="modalUnderGuidance" class="text-dark small fw-semibold cursor-pointer m-0" style="font-size: 0.88rem;">
                            I am under guidance
                        </label>
                    </div>

                    <!-- Confirm Button -->
                    <div>
                        <button type="button"
                                class="rwg-btn-gold py-2"
                                :disabled="!underGuidanceInModal"
                                :class="{ 'opacity-50': !underGuidanceInModal }"
                                @click="confirmModalGuidance()">
                            CONFIRM
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
