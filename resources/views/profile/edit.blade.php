<x-guest-layout>
    <div class="rwg-page-container position-relative">
        <!-- Top Section: Back Link & Resorts World Genting Logo -->
        <div class="d-flex align-items-center justify-content-between w-100 mb-4">
            <a href="{{ route('dashboard') }}" class="rwg-circle-btn" aria-label="Back to Map">
                <i class="fa-solid fa-chevron-left fs-5"></i>
            </a>
            <div class="flex-grow-1 text-center">
                @include('components.branding')
            </div>
            <div style="width: 42px; flex-shrink: 0;"></div>
        </div>

        <!-- Page Title -->
        <h1 class="rwg-title mb-4">MY PROFILE</h1>

        <!-- Profile Form & State -->
        <div class="w-100 flex-grow-1 d-flex flex-column justify-content-between"
             x-data="{
                 isEditing: false,
                 hasExistingGrcId: {{ !empty($user->grc_id) ? 'true' : 'false' }}
             }">

            <form method="POST" action="{{ route('profile.update') }}" class="w-100">
                @csrf
                @method('PATCH')

                <!-- Full Name -->
                <div class="mb-3">
                    <label for="fname" class="rwg-label">Full Name</label>
                    <input type="text"
                           id="fname"
                           name="fname"
                           value="{{ old('fname', $user->fname) }}"
                           :readonly="!isEditing"
                           :class="isEditing ? 'rwg-input-editable' : 'rwg-input-readonly'"
                           required>
                    @error('fname')
                        <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Email Address (Always read-only and greyed out) -->
                <div class="mb-3">
                    <label class="rwg-label">Email Address</label>
                    <input type="email"
                           value="{{ $user->email }}"
                           class="rwg-input-readonly"
                           readonly
                           disabled
                           tabindex="-1">
                </div>

                <!-- Date of Birth (Always read-only and greyed out) -->
                <div class="mb-3">
                    <label class="rwg-label">Date of Birth</label>
                    <div class="position-relative">
                        <input type="text"
                               value="{{ $user->dob ? \Carbon\Carbon::parse($user->dob)->format('d/m/Y') : '' }}"
                               class="rwg-input-readonly pe-5"
                               readonly
                               disabled
                               tabindex="-1">
                        <i class="fa-regular fa-calendar position-absolute top-50 end-0 translate-middle-y me-3 text-secondary fs-5 pointer-events-none"></i>
                    </div>
                </div>

                <!-- Genting Reward Member -->
                @php
                    $rawGrc = (string) old('grc_id', $user->grc_id ?? '');
                    $displayGrc = preg_match('/^[\d\s]+$/', $rawGrc)
                        ? trim(chunk_split(preg_replace('/\D+/', '', $rawGrc), 4, ' '))
                        : $rawGrc;
                @endphp
                <div class="mb-4">
                    <label for="grc_id" class="rwg-label">Genting Reward Member</label>
                    <input type="text"
                           id="grc_id"
                           name="grc_id"
                           inputmode="numeric"
                           minlength="8"
                           maxlength="12"
                           pattern="\d{4}\s?\d{4}(\s?\d{1,2})?"
                           autocorrect="off"
                           autocapitalize="none"
                           spellcheck="false"
                           oninput="this.value = this.value.replace(/\D+/g, '').slice(0, 10).replace(/(\d{4})(?=\d)/g, '$1 ')"
                           value="{{ $displayGrc }}"
                           placeholder="{{ empty($user->grc_id) ? 'Enter 8-10 digit Genting Reward Member ID (optional)' : '' }}"
                           :readonly="!isEditing || hasExistingGrcId"
                           :class="(isEditing && !hasExistingGrcId) ? 'rwg-input-editable' : 'rwg-input-readonly'"
                           {{ !empty($user->grc_id) ? 'disabled tabindex=-1' : '' }}>
                    @error('grc_id')
                        <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Button(s) -->
                <div class="mt-4">
                    <!-- View-only state: EDIT PROFILE button -->
                    <template x-if="!isEditing">
                        <button type="button"
                                @click="isEditing = true; $nextTick(() => document.getElementById('fname').focus())"
                                class="rwg-btn-gold">
                            EDIT PROFILE
                        </button>
                    </template>

                    <!-- Edit state: SAVE CHANGES button -->
                    <template x-if="isEditing">
                        <button type="submit" class="rwg-btn-gold">
                            SAVE CHANGES
                        </button>
                    </template>
                </div>
            </form>

            @if(session('status') === 'profile-updated')
                <!-- Success Notification Modal (Account Updated Successfully!) -->
                <div class="rwg-age-modal-backdrop">
                    <div class="bg-white text-dark p-4 rounded-4 text-center shadow-lg w-100"
                         style="max-width: 360px; border-radius: 24px !important; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                        
                        <!-- Green checkmark circle icon -->
                        <div class="mb-3 d-flex justify-content-center">
                            <div style="width: 58px; height: 58px; border-radius: 50%; border: 3px solid #16D916; display: flex; align-items: center; justify-content: center; color: #16D916; font-size: 1.75rem;">
                                <i class="fa-solid fa-check"></i>
                            </div>
                        </div>

                        <!-- Title -->
                        <h4 class="fw-bold mb-3" style="font-size: 1.15rem; color: #1E120A; letter-spacing: -0.2px;">
                            Account Updated Successfully!
                        </h4>

                        <!-- Message -->
                        <p class="text-secondary small mb-4" style="line-height: 1.5; font-size: 0.88rem; color: #555555 !important;">
                            Your profile details have been updated.
                        </p>

                        <!-- GOT IT Button -->
                        <a href="{{ route('dashboard') }}" class="rwg-btn-gold py-2 w-100 text-decoration-none">
                            GOT IT
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-guest-layout>
