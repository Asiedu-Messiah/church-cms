<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Contribution;
use App\Models\Event;
use App\Models\EventRsvp;
use App\Models\Family;
use App\Models\Group;
use App\Models\Member;
use App\Models\Pledge;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    protected array $maleFirst = [
        'Kwame', 'Kofi', 'Yaw', 'Kwabena', 'Kwaku', 'Kwesi', 'Kojo', 'Nana',
        'Emmanuel', 'Samuel', 'Daniel', 'Michael', 'Isaac', 'Joseph', 'Ebenezer',
        'Prince', 'Solomon', 'Bright', 'Frank', 'Eric',
    ];

    protected array $femaleFirst = [
        'Abena', 'Akosua', 'Ama', 'Efua', 'Yaa', 'Adjoa', 'Akua', 'Afia',
        'Gifty', 'Comfort', 'Grace', 'Mercy', 'Esther', 'Patience', 'Priscilla',
        'Vivian', 'Rita', 'Linda', 'Diana', 'Regina',
    ];

    protected array $surnames = [
        'Mensah', 'Owusu', 'Boateng', 'Asante', 'Osei', 'Agyeman', 'Appiah',
        'Adjei', 'Amoah', 'Darko', 'Ofori', 'Sarpong', 'Yeboah', 'Frimpong',
        'Gyasi', 'Antwi', 'Acheampong', 'Nkrumah', 'Addo', 'Baah',
        'Danso', 'Opoku', 'Kusi', 'Twum', 'Bonsu',
    ];

    protected array $locations = [
        'East Legon, Accra', 'Adenta, Accra', 'Tema Community 5, Tema',
        'Kasoa, Central Region', 'Ashaiman, Greater Accra', 'Madina, Accra',
        'Dansoman, Accra', 'Ahodwo, Kumasi', 'Asokwa, Kumasi', 'Bantama, Kumasi',
        'Sekondi, Western Region', 'Takoradi, Western Region', 'Achimota, Accra',
        'Spintex Road, Accra', 'Kaneshie, Accra',
    ];

    public function run(): void
    {
        $this->command?->info('Seeding branches...');
        $branches = collect([
            Branch::create([
                'name' => 'Grace Chapel — Accra Central',
                'location' => 'Ring Road Central, Accra',
                'pastor_name' => 'Rev. Samuel Ofori-Mensah',
                'contact_phone' => '+233244112233',
            ]),
            Branch::create([
                'name' => 'Grace Chapel — Kumasi',
                'location' => 'Adum, Kumasi',
                'pastor_name' => 'Pastor Emmanuel Asante',
                'contact_phone' => '+233208899001',
            ]),
            Branch::create([
                'name' => 'Grace Chapel — Takoradi',
                'location' => 'Market Circle, Takoradi',
                'pastor_name' => 'Pastor Grace Owusu',
                'contact_phone' => '+233277654321',
            ]),
        ]);

        $this->command?->info('Seeding groups...');
        $groupTypes = [
            'Choir' => 'choir', 'Ushering Team' => 'ushering', 'Youth Ministry' => 'youth',
            'Women\'s Fellowship' => 'small_group', 'Men\'s Fellowship' => 'small_group',
            'Media & Sound' => 'ministry', 'Children\'s Ministry' => 'ministry',
        ];

        $groups = collect();
        foreach ($branches as $branch) {
            foreach ($groupTypes as $name => $type) {
                $groups->push(Group::create([
                    'branch_id' => $branch->id,
                    'name' => $name,
                    'type' => $type,
                ]));
            }
        }

        $this->command?->info('Seeding admin & staff users...');
        $superAdmin = User::create([
            'name' => 'Rev. Samuel Ofori-Mensah',
            'email' => 'superadmin@gracechapel.gh',
            'password' => Hash::make('password'),
            'branch_id' => $branches[0]->id,
            'email_verified_at' => now(),
        ]);
        $superAdmin->assignRole('super-admin');

        $admin = User::create([
            'name' => 'Pastor Emmanuel Asante',
            'email' => 'admin.kumasi@gracechapel.gh',
            'password' => Hash::make('password'),
            'branch_id' => $branches[1]->id,
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');

        $leaderUser = User::create([
            'name' => 'Choir Director — Accra',
            'email' => 'leader.choir@gracechapel.gh',
            'password' => Hash::make('password'),
            'branch_id' => $branches[0]->id,
            'email_verified_at' => now(),
        ]);
        $leaderUser->assignRole('group-leader');

        $this->command?->info('Seeding members...');
        $members = collect();
        $phoneBase = 200000000;

        for ($i = 0; $i < 55; $i++) {
            $isMale = $i % 2 === 0;
            $first = $isMale
                ? $this->maleFirst[array_rand($this->maleFirst)]
                : $this->femaleFirst[array_rand($this->femaleFirst)];
            $last = $this->surnames[array_rand($this->surnames)];
            $branch = $branches->random();
            $branchGroups = $groups->where('branch_id', $branch->id)->values();

            $phone = '+233' . (200000000 + random_int(0, 99999999));

            $member = Member::create([
                'name' => "{$first} {$last}",
                'phone' => $phone,
                'email' => random_int(0, 100) > 25
                    ? Str::lower($first . '.' . $last) . random_int(1, 99) . '@gmail.com'
                    : null,
                'address' => $this->locations[array_rand($this->locations)],
                'date_of_birth' => Carbon::now()->subYears(random_int(18, 75))->subDays(random_int(0, 365)),
                'gender' => $isMale ? 'male' : 'female',
                'marital_status' => ['single', 'married', 'divorced', 'widowed'][array_rand(['single', 'married', 'divorced', 'widowed'])],
                'membership_date' => Carbon::now()->subYears(random_int(0, 12))->subDays(random_int(0, 365)),
                'branch_id' => $branch->id,
                'group_id' => $branchGroups->isNotEmpty() ? $branchGroups->random()->id : null,
                'status' => random_int(0, 100) > 8 ? 'active' : 'inactive',
            ]);

            $members->push($member);
        }

        // Assign a couple of group leaders from real members
        foreach ($groups->take(3) as $group) {
            $candidate = $members->where('branch_id', $group->branch_id)->first();
            if ($candidate) {
                $group->update(['leader_id' => $candidate->id]);
            }
        }

        $this->command?->info('Seeding families...');
        foreach ($members->random(10) as $head) {
            $family = Family::create([
                'family_name' => Str::afterLast($head->name, ' ') . ' Family',
                'head_of_family_id' => $head->id,
            ]);
            $head->update(['family_id' => $family->id]);

            // Attach 1-3 more members from the same branch as household members
            $members->where('branch_id', $head->branch_id)
                ->where('id', '!=', $head->id)
                ->whereNull('family_id')
                ->random(min(random_int(1, 3), $members->count() - 1))
                ->each(fn ($m) => $m->update(['family_id' => $family->id]));
        }

        $this->command?->info('Seeding 6 months of contributions...');
        $types = ['tithe', 'offering', 'pledge', 'building_fund', 'special'];
        $methods = ['momo', 'vodafone_cash', 'airteltigo', 'cash'];

        for ($monthsAgo = 5; $monthsAgo >= 0; $monthsAgo--) {
            $monthStart = Carbon::now()->subMonths($monthsAgo)->startOfMonth();

            // ~4 Sundays per month, each with contributions from a random subset of members
            for ($week = 0; $week < 4; $week++) {
                $sunday = $monthStart->copy()->addDays($week * 7)->next(Carbon::SUNDAY);
                if ($sunday->greaterThan(now())) {
                    continue;
                }

                foreach ($members->random(random_int(15, 30)) as $member) {
                    Contribution::create([
                        'member_id' => $member->id,
                        'branch_id' => $member->branch_id,
                        'type' => $types[array_rand($types)],
                        'amount' => round(random_int(500, 50000) / 100, 2),
                        'payment_method' => $methods[array_rand($methods)],
                        'transaction_reference' => strtoupper(Str::random(10)),
                        'contribution_date' => $sunday,
                        'recorded_by' => $superAdmin->id,
                        'notes' => null,
                    ]);
                }
            }
        }

        $this->command?->info('Seeding pledges...');
        $purposes = ['New Sanctuary Building Fund', 'Youth Camp 2026', 'Missions Trip — Northern Region', 'Church Bus Purchase', 'Christmas Outreach'];
        foreach ($members->random(15) as $member) {
            $target = round(random_int(50000, 500000) / 100, 2);
            $paid = round($target * (random_int(10, 100) / 100), 2);
            Pledge::create([
                'member_id' => $member->id,
                'purpose' => $purposes[array_rand($purposes)],
                'target_amount' => $target,
                'amount_paid' => min($paid, $target),
                'due_date' => Carbon::now()->addMonths(random_int(1, 6)),
                'status' => $paid >= $target ? 'fulfilled' : 'active',
            ]);
        }

        $this->command?->info('Seeding events...');
        $eventTitles = [
            'Sunday Worship Service' => 'service',
            'Midweek Prayer Meeting' => 'service',
            'Annual Thanksgiving Service' => 'service',
            'Youth Conference 2026' => 'conference',
            'Marriage Enrichment Seminar' => 'conference',
            'Community Health Outreach' => 'outreach',
            'Christmas Carol Service' => 'service',
            'New Year Watch Night Service' => 'service',
            'Choir Anniversary Concert' => 'other',
            'Men\'s Fellowship Breakfast' => 'other',
            'Wedding — Boateng & Asante Families' => 'wedding',
            'Homecoming Funeral Service — Opanin Kusi' => 'funeral',
        ];

        $events = collect();
        $offset = -30;
        foreach ($eventTitles as $title => $type) {
            $branch = $branches->random();
            $date = Carbon::now()->addDays($offset);
            $events->push(Event::create([
                'branch_id' => $branch->id,
                'title' => $title,
                'description' => "Join us for {$title} at {$branch->name}.",
                'event_date' => $date,
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => $branch->location,
                'event_type' => $type,
                'created_by' => $superAdmin->id,
            ]));
            $offset += 12;
        }

        $this->command?->info('Seeding RSVPs & attendance...');
        foreach ($events as $event) {
            $branchMembers = $members->where('branch_id', $event->branch_id)->values();
            foreach ($branchMembers->random(min(20, $branchMembers->count())) as $member) {
                $status = ['attending', 'not_attending', 'maybe'][array_rand(['attending', 'not_attending', 'maybe'])];
                EventRsvp::create([
                    'event_id' => $event->id,
                    'member_id' => $member->id,
                    'status' => $status,
                    'responded_at' => now()->subDays(random_int(1, 20)),
                ]);

                if ($status === 'attending' && $event->event_date->lessThanOrEqualTo(now())) {
                    Attendance::create([
                        'event_id' => $event->id,
                        'member_id' => $member->id,
                        'checked_in_at' => $event->event_date,
                    ]);
                }
            }
        }

        $this->command?->info('Seeding announcements...');
        $announcementSeeds = [
            ['title' => 'New Members Class Starts This Sunday', 'body' => 'All new members are invited to the orientation class after the main service in the fellowship hall.'],
            ['title' => 'Building Fund Update', 'body' => 'We are at 68% of our target for the new sanctuary. Thank you for your generous giving!'],
            ['title' => 'Youth Camp Registration Open', 'body' => 'Register your teenagers for the 2026 Youth Camp before slots close.'],
            ['title' => 'Choir Rehearsal Schedule Change', 'body' => 'Choir rehearsals will now hold on Thursdays at 6:30pm instead of Fridays.'],
        ];
        foreach ($announcementSeeds as $seed) {
            Announcement::create([
                'branch_id' => $branches->random()->id,
                'title' => $seed['title'],
                'body' => $seed['body'],
                'published_at' => now()->subDays(random_int(1, 10)),
                'expires_at' => now()->addDays(random_int(10, 40)),
                'created_by' => $superAdmin->id,
            ]);
        }

        $this->command?->info('Linking one demo member to a self-service login...');
        $portalMember = $members->first();
        $portalUser = User::create([
            'name' => $portalMember->name,
            'email' => 'member@gracechapel.gh',
            'password' => Hash::make('password'),
            'branch_id' => $portalMember->branch_id,
            'email_verified_at' => now(),
        ]);
        $portalUser->assignRole('member');
        $portalMember->update(['user_id' => $portalUser->id]);

        $this->command?->info('Demo data seeded successfully.');
    }
}
