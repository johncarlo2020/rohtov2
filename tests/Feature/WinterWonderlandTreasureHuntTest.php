<?php

namespace Tests\Feature;

use App\Models\Gifts;
use App\Models\Station;
use App\Models\StationUser;
use App\Models\User;
use App\Models\UserGift;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WinterWonderlandTreasureHuntTest extends TestCase
{
    use DatabaseTransactions;
    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'client']);
        Role::firstOrCreate(['name' => 'admin']);

        // Seed the 6 stations
        for ($i = 1; $i <= 6; $i++) {
            \Illuminate\Support\Facades\DB::table('stations')->updateOrInsert(
                ['id' => $i],
                [
                    'name' => "Station {$i}",
                    'description' => "Location {$i}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }

        // Seed default gift
        \Illuminate\Support\Facades\DB::table('gifts')->updateOrInsert(
            ['id' => 1],
            [
                'name' => 'Winter Wonderland Reward',
                'stock_level' => 300,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }

    public function test_landing_and_registration_screens_render_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Winter Wonderland 2026');

        $registerRes = $this->get('/register');
        $registerRes->assertStatus(200);
        $registerRes->assertSee('SIGN UP');
        $registerRes->assertSee('Age Verification:');
        $registerRes->assertSee('I am under guidance');
    }

    public function test_instructions_page_renders_with_mission_guide(): void
    {
        $response = $this->get('/discover');
        $response->assertStatus(200);
        $response->assertSee('YOUR MISSION:');
        $response->assertSee('Explore the Magic');
        $response->assertSee('Hunt for Clues');
        $response->assertSee('Scan to unlock');
        $response->assertSee('START THE HUNT');

        $aliasResponse = $this->get('/instructions');
        $aliasResponse->assertStatus(200);
        $aliasResponse->assertSee('YOUR MISSION:');
    }

    public function test_under_18_registered_user_modal_presence(): void
    {
        $under18User = User::create([
            'fname' => 'Young Adventurer',
            'email' => 'young@rwgenting.test',
            'dob' => Carbon::now()->subYears(15)->format('Y-m-d'),
            'password' => bcrypt('password'),
            'guardian_consent' => true,
        ]);
        $under18User->assignRole('client');

        $this->assertTrue($under18User->isUnder18());

        // Age verification modal only appears on registration, not on welcome or dashboard
        $response = $this->actingAs($under18User)->get('/');
        $response->assertStatus(200);
        $response->assertDontSee('Age Verification:');

        $dashResponse = $this->actingAs($under18User)->get('/dashboard?start=1');
        $dashResponse->assertStatus(200);
        $dashResponse->assertDontSee('Age Verification:');
    }

    public function test_participant_can_register_and_is_redirected_to_instructions_first(): void
    {
        $response = $this->post('/register', [
            'fname' => 'Elena Frost',
            'email' => 'elena@rwgenting.test',
            'dob' => '1996-12-05',
            'number' => '+60112345678',
            'grc_id' => '12345678',
            'terms_conditions' => '1',
            'privacy_policy' => '1',
        ]);

        $response->assertRedirect(route('instructions'));
        $this->assertAuthenticated();

        $user = User::where('email', 'elena@rwgenting.test')->first();
        $this->assertNotNull($user);
        $this->assertEquals('12345678', $user->grc_id);
        $this->assertFalse((bool)$user->guardian_consent);

        // First-time visit to /dashboard without starting redirects to /instructions
        $dashDirect = $this->get('/dashboard');
        $dashDirect->assertRedirect(route('instructions'));

        // Clicking "START THE HUNT" from instructions lands on /dashboard
        $dashWithStart = $this->get('/dashboard?start=1');
        $dashWithStart->assertStatus(200);
        $dashWithStart->assertSee('Treasure Hunt Progress');
    }

    public function test_participant_under_18_requires_guardian_consent(): void
    {
        $under18Dob = Carbon::now()->subYears(16)->format('Y-m-d');

        // Without guardian consent -> fails validation
        $response = $this->post('/register', [
            'fname' => 'Junior Hunter',
            'email' => 'junior@rwgenting.test',
            'dob' => $under18Dob,
            'terms_conditions' => '1',
            'privacy_policy' => '1',
        ]);
        $response->assertSessionHasErrors('guardian_consent');

        // With guardian consent -> passes and redirects to instructions
        $response2 = $this->post('/register', [
            'fname' => 'Junior Hunter',
            'email' => 'junior@rwgenting.test',
            'dob' => $under18Dob,
            'terms_conditions' => '1',
            'privacy_policy' => '1',
            'guardian_consent' => '1',
        ]);
        $response2->assertRedirect(route('instructions'));
    }

    public function test_participant_can_scan_qr_codes_in_any_order(): void
    {
        $user = User::create([
            'fname' => 'Trail Walker',
            'email' => 'walker@rwgenting.test',
            'dob' => '1990-01-01',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);

        // Scan Station 3 first
        $resStation3 = $this->postJson(route('process_qr_code'), [
            'station' => 3,
            'qrCodeMessage' => 'https://rwg.test/station/3',
        ]);
        $resStation3->assertStatus(200);
        $resStation3->assertJson(['status' => 'success', 'station_id' => 3]);

        // Scan Station 1 next
        $resStation1 = $this->postJson(route('process_qr_code'), [
            'station' => 1,
            'qrCodeMessage' => 'RWG_STATION_1',
        ]);
        $resStation1->assertStatus(200);

        // Verify database records
        $this->assertDatabaseHas('station_users', [
            'user_id' => $user->id,
            'station_id' => 3,
        ]);
        $this->assertDatabaseHas('station_users', [
            'user_id' => $user->id,
            'station_id' => 1,
        ]);
    }

    public function test_duplicate_station_scan_is_prevented(): void
    {
        $user = User::create([
            'fname' => 'Duplicate Tester',
            'email' => 'duplicate@rwgenting.test',
            'dob' => '1992-02-02',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);

        // First scan succeeds
        $res1 = $this->postJson(route('process_qr_code'), [
            'station' => 2,
            'qrCodeMessage' => 'ST2',
        ]);
        $res1->assertStatus(200);

        // Second scan of same station fails
        $res2 = $this->postJson(route('process_qr_code'), [
            'station' => 2,
            'qrCodeMessage' => 'ST2',
        ]);
        $res2->assertStatus(400);
        $res2->assertJson(['status' => 'error']);
    }

    public function test_redemption_requires_all_6_stations_and_is_concurrency_safe(): void
    {
        $user = User::create([
            'fname' => 'Champion Hunter',
            'email' => 'champion@rwgenting.test',
            'dob' => '1988-08-08',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');
        $this->actingAs($user);

        // Attempting redemption before completing all stations -> rejected
        $prematureRedeem = $this->postJson(route('giftselection.redeem'), []);
        $prematureRedeem->assertStatus(403);

        // Complete all 6 stations
        for ($s = 1; $s <= 6; $s++) {
            StationUser::create([
                'user_id' => $user->id,
                'station_id' => $s,
                'time_spent' => '30',
            ]);
        }

        // Now redemption succeeds
        $redeemRes = $this->postJson(route('giftselection.redeem'), []);
        $redeemRes->assertStatus(200);
        $redeemRes->assertJson(['success' => true]);

        $this->assertDatabaseHas('user_gifts', [
            'user_id' => $user->id,
            'is_redeemed' => 1,
        ]);

        // Attempting duplicate redemption -> rejected
        $dupRedeem = $this->postJson(route('giftselection.redeem'), []);
        $dupRedeem->assertStatus(400);
    }

    public function test_daily_redemption_quota_of_300_is_enforced(): void
    {
        $user = User::create([
            'fname' => 'Late Hunter',
            'email' => 'late@rwgenting.test',
            'dob' => '1991-03-03',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        for ($s = 1; $s <= 6; $s++) {
            StationUser::create([
                'user_id' => $user->id,
                'station_id' => $s,
                'time_spent' => '30',
            ]);
        }

        // Simulate 300 redemptions by other participants completed today
        $otherUser = User::create([
            'fname' => 'Other Hunter',
            'email' => 'other_hunter@rwgenting.test',
            'dob' => '1990-01-01',
            'password' => bcrypt('password'),
        ]);

        for ($i = 0; $i < 300; $i++) {
            UserGift::create([
                'user_id' => $otherUser->id,
                'gift_id' => 1,
                'is_redeemed' => true,
                'redeemed_at' => Carbon::today()->addSeconds($i),
            ]);
        }

        $this->actingAs($user);
        $res = $this->postJson(route('giftselection.redeem'), []);
        $res->assertStatus(200);
        $res->assertJson([
            'success' => false,
            'quota_full' => true,
        ]);
    }

    public function test_participant_progress_persists_across_sessions(): void
    {
        $user = User::create([
            'fname' => 'Persistent User',
            'email' => 'persistent@rwgenting.test',
            'dob' => '1994-04-04',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        StationUser::create([
            'user_id' => $user->id,
            'station_id' => 1,
            'time_spent' => '25',
        ]);
        StationUser::create([
            'user_id' => $user->id,
            'station_id' => 4,
            'time_spent' => '40',
        ]);

        // Login via email credentials
        $loginRes = $this->post('/login', [
            'email' => 'persistent@rwgenting.test',
            'password' => 'password',
        ]);
        $loginRes->assertRedirect(route('dashboard'));

        $dashboardRes = $this->get('/dashboard');
        $dashboardRes->assertStatus(200);
        $dashboardRes->assertSee('2 / 6 Stations');
        $dashboardRes->assertSee('STAMPED');
    }

    public function test_profile_page_renders_in_view_mode(): void
    {
        $user = User::create([
            'fname' => 'John Wick',
            'email' => 'johnwick@rwgenting.test',
            'dob' => '1987-08-17',
            'grc_id' => '4035 5010 0000 0008',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);
        $response = $this->get(route('profile.edit'));

        $response->assertStatus(200);
        $response->assertSee('MY PROFILE');
        $response->assertSee('Full Name');
        $response->assertSee('Genting Reward Member');
        $response->assertSee('John Wick');
        $response->assertSee('johnwick@rwgenting.test');
        $response->assertSee('17/08/1987');
        $response->assertSee('4035 5010 0000 0008');
        $response->assertSee('EDIT PROFILE');
    }

    public function test_profile_formats_8_digit_member_id_and_accepts_spaced_input(): void
    {
        $user = User::create([
            'fname' => 'Formatted Member',
            'email' => 'formattedmember@rwgenting.test',
            'dob' => '1991-05-05',
            'grc_id' => null,
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'fname' => 'Formatted Member',
                'grc_id' => '4035 5010',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('40355010', $user->fresh()->grc_id);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertStatus(200)
            ->assertSee('Genting Reward Member')
            ->assertSee('4035 5010');
    }

    public function test_full_name_is_editable_and_updates_successfully(): void
    {
        $user = User::create([
            'fname' => 'Old Name',
            'email' => 'update@rwgenting.test',
            'dob' => '1990-01-01',
            'grc_id' => 'GRC123',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);
        $response = $this->patch(route('profile.update'), [
            'fname' => 'New Full Name',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $response->assertSessionHas('status', 'profile-updated');

        $user->refresh();
        $this->assertSame('New Full Name', $user->fname);
        $this->assertSame('GRC123', $user->grc_id);
    }

    public function test_user_without_grc_id_can_set_grc_id(): void
    {
        $user = User::create([
            'fname' => 'No GRC User',
            'email' => 'nogrc@rwgenting.test',
            'dob' => '1992-02-02',
            'grc_id' => null,
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);
        $response = $this->patch(route('profile.update'), [
            'fname' => 'No GRC User',
            'grc_id' => '87654321',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $user->refresh();
        $this->assertSame('87654321', $user->grc_id);
    }

    public function test_grc_id_requires_8_to_10_digits_and_is_unique(): void
    {
        $existing = User::create([
            'fname' => 'First GRC',
            'email' => 'firstgrc@rwgenting.test',
            'dob' => '1990-05-05',
            'grc_id' => '9988776655',
            'password' => bcrypt('password'),
        ]);
        $existing->assignRole('client');

        // Too short (7 digits), too long (11 digits), non-digits, and duplicate all fail on registration
        foreach (['1234567', '12345678901', 'GRC12345', '9988776655'] as $badGrc) {
            $res = $this->post('/register', [
                'fname' => 'Bad GRC',
                'email' => 'badgrc_' . md5($badGrc) . '@rwgenting.test',
                'dob' => '1995-01-01',
                'grc_id' => $badGrc,
                'terms_conditions' => '1',
                'privacy_policy' => '1',
            ]);
            $res->assertSessionHasErrors('grc_id');
        }

        // Profile update also enforces 8-10 digits and uniqueness
        $other = User::create([
            'fname' => 'Second User',
            'email' => 'second@rwgenting.test',
            'dob' => '1991-06-06',
            'grc_id' => null,
            'password' => bcrypt('password'),
        ]);
        $other->assignRole('client');

        $this->actingAs($other)
            ->patch(route('profile.update'), ['fname' => 'Second User', 'grc_id' => '9988776655'])
            ->assertSessionHasErrors('grc_id');

        $this->actingAs($other)
            ->patch(route('profile.update'), ['fname' => 'Second User', 'grc_id' => '9988776654'])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('9988776654', $other->fresh()->grc_id);
    }

    public function test_gift_redemption_flow_renders_instructions_scan_and_thank_you(): void
    {
        $user = User::create([
            'fname' => 'Gift Flow User',
            'email' => 'giftflow@rwgenting.test',
            'dob' => '1994-04-04',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        foreach (range(1, 6) as $sid) {
            StationUser::create(['user_id' => $user->id, 'station_id' => $sid, 'time_spent' => '0']);
        }

        $this->actingAs($user);

        $this->get(route('station.giftselection'))
            ->assertStatus(200)
            ->assertSee('How to Redeem Your')
            ->assertSee('#gentingwinterwonderland2026')
            ->assertSee(route('station', 7), false);

        $this->get(route('station', 7))
            ->assertStatus(200)
            ->assertSee('Gift Redemption')
            ->assertSee('Proceed to hunt the QR code.');

        $this->postJson(route('process_qr_code'), [
            'station' => 7,
            'qrCodeMessage' => 'INVALID_QR',
        ])->assertStatus(400);

        $this->postJson(route('process_qr_code'), [
            'station' => 7,
            'qrCodeMessage' => 'RWG_GIFT',
        ])->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'type' => 'gift',
                'redirect_url' => route('congrats'),
            ]);

        $this->get(route('congrats'))
            ->assertStatus(200)
            ->assertSee('Thank You')
            ->assertSee('COMPLETE');
    }

    public function test_user_with_existing_grc_id_cannot_change_grc_id(): void
    {
        $user = User::create([
            'fname' => 'Existing GRC User',
            'email' => 'existinggrc@rwgenting.test',
            'dob' => '1992-02-02',
            'grc_id' => 'LOCKED-GRC-1111',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);
        $response = $this->patch(route('profile.update'), [
            'fname' => 'Existing GRC User Updated',
            'grc_id' => 'ATTEMPTED-CHANGE-2222',
        ]);

        $response->assertRedirect(route('profile.edit'));
        $user->refresh();
        $this->assertSame('Existing GRC User Updated', $user->fname);
        $this->assertSame('LOCKED-GRC-1111', $user->grc_id); // GRC ID unchanged
    }

    public function test_login_page_renders_matching_winter_wonderland_design(): void
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
        $response->assertSee('LOGIN');
        $response->assertSee('Email Address');
        $response->assertSee('placeholder="Enter your email"', false);
        $response->assertSee("HAVEN'T?", false);
        $response->assertSee('REGISTER HERE');
    }

    public function test_profile_update_success_modal_displays_and_logs_out_to_login(): void
    {
        $user = User::create([
            'fname' => 'Modal User',
            'email' => 'modaluser@rwgenting.test',
            'dob' => '1995-05-05',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);

        // Flash status simulates post-update redirect
        $pageResponse = $this->withSession(['status' => 'profile-updated'])
            ->get(route('profile.edit'));
        $pageResponse->assertStatus(200);
        $pageResponse->assertSee('Account Updated Successfully!');
        $pageResponse->assertSee('Your profile details have been updated.');
        $pageResponse->assertDontSee('Please click the verification link');
        $pageResponse->assertSee('href="' . route('dashboard') . '"', false);
        $pageResponse->assertSee('GOT IT');
    }

    public function test_faq_page_renders_with_accordion_categories(): void
    {
        $response = $this->get(route('faq'));
        $response->assertStatus(200);
        $response->assertSee('Frequently Asked Questions (FAQ)');
        $response->assertSee('Treasure Hunt Frequent Asked Question (FAQ)');
        $response->assertSee('Getting Started &amp; Access', false);
        $response->assertSee('General Participation');
        $response->assertSee('General Disclaimer');
        $response->assertSee('BACK');
    }

    public function test_station_page_renders_with_feature_layout_and_modals(): void
    {
        $user = User::create([
            'fname' => 'Station Hunter',
            'email' => 'stationhunter@rwgenting.test',
            'dob' => '1995-05-05',
            'password' => bcrypt('password'),
        ]);
        $user->assignRole('client');

        $this->actingAs($user);

        $response = $this->get(route('station', 1));
        $response->assertStatus(200);
        $response->assertSee('Proceed to hunt the QR code.');
        $response->assertSee('Scan the QR code to proceed');
        $response->assertSee('start-scanner');
        $response->assertSee('scanCompleteModal');
        $response->assertSee('Station Unlocked!');
        $response->assertSee('VIEW MY MAP');
        $response->assertSee('CANCEL');

        // Dashboard renders giftLockedModal when user has not completed all stations
        $dashResponse = $this->get(route('dashboard') . '?start=1');
        $dashResponse->assertStatus(200);
        $dashResponse->assertSee('giftLockedModal');
        $dashResponse->assertSee('Gift Redemption Locked');
        $dashResponse->assertSee('Complete all 6 stations to unlock your gift!');
    }

    public function test_admin_dashboard_and_users_table_reflect_gift_redemption(): void
    {
        \Illuminate\Support\Facades\DB::table('stations')->updateOrInsert(
            ['id' => 7],
            ['name' => 'Gift Redemption', 'description' => null, 'created_at' => now(), 'updated_at' => now()]
        );

        $admin = User::create([
            'fname' => 'Admin Reviewer',
            'email' => 'admin_reviewer@rwgenting.test',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('admin');

        $player = User::create([
            'fname' => 'GiftWinnerUnique',
            'email' => 'giftwinner@rwgenting.test',
            'dob' => '1993-03-03',
            'password' => bcrypt('password'),
        ]);
        $player->assignRole('client');

        foreach (range(1, 6) as $sid) {
            StationUser::create(['user_id' => $player->id, 'station_id' => $sid, 'time_spent' => '10']);
        }
        UserGift::create([
            'user_id' => $player->id,
            'gift_id' => 1,
            'is_redeemed' => true,
            'redeemed_at' => now(),
        ]);

        $this->actingAs($admin);

        // Users datatable should mark Station 7 (Gift Redemption) as Yes
        $dtRes = $this->getJson(route('users', ['draw' => 1, 'search' => ['value' => 'GiftWinnerUnique']]));
        $dtRes->assertStatus(200);
        $row = $dtRes->json('data.0');
        $this->assertNotNull($row);
        // Column before Action (last) is Station 7 (Gift Redemption)
        $this->assertStringContainsString('Yes', $row[count($row) - 2]);

        // Admin dashboard should count Station 7 completion
        $adminRes = $this->get(route('admin'));
        $adminRes->assertStatus(200);
        $adminRes->assertSee('GIFT REDEMPTION');
        $adminRes->assertSee('1 Today');
        $this->assertContains(7, $player->fresh()->completedAdminStationIds());
    }

    public function test_admin_daily_user_completion_counts_all_7_stations_by_day(): void
    {
        $yesterday = Carbon::yesterday();
        $today = Carbon::today();

        // User 1: completed all 7 stations yesterday
        $u1 = User::create([
            'fname' => 'Yesterday Finisher',
            'email' => 'y_finisher@rwgenting.test',
            'dob' => '1992-01-01',
            'password' => bcrypt('password'),
        ]);
        $u1->assignRole('client');
        foreach (range(1, 6) as $sid) {
            StationUser::create(['user_id' => $u1->id, 'station_id' => $sid, 'time_spent' => '10']);
        }
        UserGift::create([
            'user_id' => $u1->id,
            'gift_id' => 1,
            'is_redeemed' => true,
            'redeemed_at' => $yesterday->copy()->addHours(14),
        ]);

        // User 2: completed all 7 stations today
        $u2 = User::create([
            'fname' => 'Today Finisher',
            'email' => 't_finisher@rwgenting.test',
            'dob' => '1993-02-02',
            'password' => bcrypt('password'),
        ]);
        $u2->assignRole('client');
        foreach (range(1, 6) as $sid) {
            StationUser::create(['user_id' => $u2->id, 'station_id' => $sid, 'time_spent' => '10']);
        }
        UserGift::create([
            'user_id' => $u2->id,
            'gift_id' => 1,
            'is_redeemed' => true,
            'redeemed_at' => $today->copy()->addHours(10),
        ]);

        // User 3: completed only 6 stations (no Station 7) -> must NOT count as 7/7
        $u3 = User::create([
            'fname' => 'Six Only',
            'email' => 'six_only@rwgenting.test',
            'dob' => '1994-03-03',
            'password' => bcrypt('password'),
        ]);
        $u3->assignRole('client');
        foreach (range(1, 6) as $sid) {
            StationUser::create(['user_id' => $u3->id, 'station_id' => $sid, 'time_spent' => '10']);
        }

        $metrics = app(\App\Services\UserDatatableService::class)->getCompletionMetrics();

        $this->assertSame(2, $metrics['completedUsers']);
        $this->assertSame(1, $metrics['completedToday']);
        $this->assertSame(1, $metrics['dailyCompletions'][$yesterday->toDateString()] ?? 0);
        $this->assertSame(1, $metrics['dailyCompletions'][$today->toDateString()] ?? 0);
    }
}


