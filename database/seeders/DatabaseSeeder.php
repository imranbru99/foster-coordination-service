<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(503) 555-0147',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@kinpathfoster.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0147',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coordinators@kinpathfoster.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0147',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Kinpath Foster Coordination',
            'company_phone' => '(503) 555-0147',
            'company_email' => 'hello@kinpathfoster.example',
            'whatsapp' => '15035550147',
            'service_area' => 'Portland, Beaverton, Gresham, Vancouver WA & Metro Cascades',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Foster Match Intake', 'sku' => 'FC-MATCH', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Medical-Hold Coordination', 'sku' => 'FC-MED', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Transport Window', 'sku' => 'FC-TRANS', 'category' => 'service', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Starter Supply Kit', 'sku' => 'SUP-KIT', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 75, 'stock_qty' => 80],
            ['name' => 'Crate Loaner (week)', 'sku' => 'EQ-CRT', 'category' => 'equipment', 'unit_cost' => 8, 'unit_price' => 25, 'stock_qty' => 40],
            ['name' => 'Med Calendar Pack', 'sku' => 'SUP-MED', 'category' => 'supplies', 'unit_cost' => 4, 'unit_price' => 12, 'stock_qty' => 150],
            ['name' => 'Partner Onboarding Session', 'sku' => 'FC-ONB', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Aftercare Check-In Call', 'sku' => 'FC-CHK', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 45, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Chen', 'email' => 'maya@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '400 NW Couch St'],
            ['name' => 'Jonah Hale', 'email' => 'jonah@cascadeshelter.org', 'phone' => '(503) 555-3310', 'company' => 'Cascade Shelter', 'city' => 'Beaverton', 'state' => 'OR', 'zip' => '97005', 'address' => '1200 SW Hall Blvd'],
            ['name' => 'Priya Nair', 'email' => 'ops@columbiarescue.org', 'phone' => '(503) 555-3399', 'company' => 'Columbia Rescue', 'city' => 'Gresham', 'state' => 'OR', 'zip' => '97030', 'address' => '200 NE Division'],
            ['name' => 'Eli Brooks', 'email' => 'eli.brooks@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '1800 SE Hawthorne'],
            ['name' => 'Grace Ortiz', 'email' => 'grace@vanwaanimal.org', 'phone' => '(360) 555-3177', 'company' => 'VanWA Animal Friends', 'city' => 'Vancouver', 'state' => 'WA', 'zip' => '98660', 'address' => '100 E Evergreen'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Match — senior dog medical hold', 'service_type' => 'medical', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 165],
            ['customer' => 1, 'title' => 'Litter placement — Cascade Shelter', 'service_type' => 'match', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 420],
            ['customer' => 2, 'title' => 'Transport — Columbia Rescue', 'service_type' => 'transport', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 190],
            ['customer' => 3, 'title' => 'Kit staging — kitten foster', 'service_type' => 'kit', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 225, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Partner onboard — VanWA', 'service_type' => 'onboard', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 280, 'final_amount' => 280],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Kinpath ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Match consult — Maya Chen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'match',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Aftercare — Cascade litter'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'aftercare',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What Makes a Foster Match Stick',
                'excerpt' => 'Capacity honesty beats hopeful overbooking.',
                'cover' => 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Kinpath screens household pets, work hours, and medical comfort before proposing a home.",
            ],
            [
                'title' => 'Medical Holds Without Spreadsheet Chaos',
                'excerpt' => 'Med calendars belong on the case file.',
                'cover' => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We log doses and vet windows so fosters are not guessing from a group text.",
            ],
            [
                'title' => 'Transport Windows That Respect Weather',
                'excerpt' => 'Pacific Northwest rain changes crate plans.',
                'cover' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Transport notes include temperature and receiving contacts so handoffs stay calm.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Foster requests return within 48 hours', 'body' => "1. Open the aftercare checklist.
2. Offer coaching or a temporary hold.
3. Rematch if needed.
4. Update the partner case."],
            ['category' => 'issues', 'title' => 'Supply kit short on litter', 'body' => "Pull reserve stock, adjust inventory, and note the kit on the placement record."],
            ['category' => 'guides', 'title' => 'New foster home readiness checklist', 'body' => "1. Confirm species capacity.
2. Pet-proof a room.
3. Share vet preference.
4. Schedule day-3 check-in."],
            ['category' => 'guides', 'title' => 'From intake to aftercare', 'body' => "Intake.
Match.
Kit.
Transport.
Check-in.
Close or rematch."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add partners and fosters.
2. Create a placement case.
3. Schedule check-ins.
4. Track supply kits.
5. Invoice partners.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: placement and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Kit inventory zero but shelves full', 'body' => "Return kits from closed cases. Adjust stock after physical count. Re-link SKUs to open placements."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
