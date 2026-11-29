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
                'phone' => '(303) 555-0711',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@deedpath.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0711',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'agents@deedpath.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0711',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Deedpath Realty',
            'company_phone' => '(303) 555-0711',
            'company_email' => 'hello@deedpath.example',
            'whatsapp' => '13035550711',
            'service_area' => 'Denver, Boulder, Highlands, Cherry Creek & Front Range metro',
            'tax_rate' => '8.81',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Buyer Consult Session', 'sku' => 'DP-BUY', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Listing Launch Package', 'sku' => 'DP-LIST', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 850, 'stock_qty' => 999],
            ['name' => 'Showing Coordination Block', 'sku' => 'DP-SHOW', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Offer Support Desk', 'sku' => 'DP-OFFER', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Closing Checklist Desk', 'sku' => 'DP-CLOSE', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 400, 'stock_qty' => 999],
            ['name' => 'Relocation Briefing Kit', 'sku' => 'DP-RELO', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 450, 'stock_qty' => 999],
            ['name' => 'Open House Staffing', 'sku' => 'DP-OH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Lockbox / Access Kit', 'sku' => 'DP-LOCK', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 40],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Maya Ortiz', 'email' => 'maya@example.com', 'phone' => '(303) 555-2201', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '2800 Larimer St'],
            ['name' => 'James Keller', 'email' => 'james@keller.co', 'phone' => '(303) 555-2210', 'company' => 'Keller Design Studio', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1400 Pearl St'],
            ['name' => 'Priya Shah', 'email' => 'ops@highlandscoop.example', 'phone' => '(303) 555-2299', 'company' => 'Highlands Coop Board', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '3200 Tejon St'],
            ['name' => 'Ethan Brooks', 'email' => 'ethan.brooks@example.com', 'phone' => '(303) 555-2188', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80206', 'address' => '900 Madison St'],
            ['name' => 'Sofia Nguyen', 'email' => 'sofia@frontmover.example', 'phone' => '(303) 555-2177', 'company' => 'Front Range Movers', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1100 S Havana St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Buyer search — Ortiz Highlands', 'service_type' => 'buyer', 'status' => 'scheduled', 'sq_ft' => 3, 'quoted_amount' => 450],
            ['customer' => 1, 'title' => 'Seller listing — Keller Boulder', 'service_type' => 'seller', 'status' => 'in_progress', 'sq_ft' => 4, 'quoted_amount' => 850],
            ['customer' => 2, 'title' => 'Showing block — Highlands Coop', 'service_type' => 'showing', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 120],
            ['customer' => 3, 'title' => 'Closing desk — Brooks Cherry Creek', 'service_type' => 'closing', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 400, 'final_amount' => 400],
            ['customer' => 4, 'title' => 'Relocation onboarding — Front Range Movers', 'service_type' => 'relocation', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 450, 'final_amount' => 450],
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
                    'notes' => 'Seeded demo job for Deedpath ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.81/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.81/100), 2) : 0,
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
            ['title' => 'Buyer consult — Ortiz'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Listing walkthrough — Keller'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'walkthrough',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Showing Notes Beat Vague Feedback',
                'excerpt' => 'Love it is not a data point.',
                'cover' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Deedpath logs what buyers actually say so pricing talks stay honest.",
            ],
            [
                'title' => 'Contingency Clocks Clients Can See',
                'excerpt' => 'Deadlines should not live only in an agent inbox.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Offer tickets surface response windows before they expire.",
            ],
            [
                'title' => 'Closing Checklists That Survive Busy Weeks',
                'excerpt' => 'Title, inspection, wire — assigned.',
                'cover' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1200&q=80',
                'body' => "We treat close like a project with owners on each task.",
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
            ['category' => 'issues', 'title' => 'Offer deadline approaching with no response', 'body' => "1. Check the offer ticket clock.
2. Call listing agent.
3. Log outreach.
4. Advise client on next move."],
            ['category' => 'issues', 'title' => 'Showing feedback never captured', 'body' => "Re-open the showing ticket, add notes within 24 hours, and notify the seller deal owner."],
            ['category' => 'guides', 'title' => 'First-time buyer consult prep', 'body' => "1. Share budget range and must-haves.
2. Confirm lender pre-approval.
3. Book a consult.
4. Review neighborhoods."],
            ['category' => 'guides', 'title' => 'From listing signed to first showing', 'body' => "Intake.
Prep tasks.
Photos.
MLS live.
Showing windows.
Feedback loop."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a deal/listing.
3. Schedule showings.
4. Track lockbox kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: deals, inventory, invoices, scheduling.
Staff: showing notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Deal stuck in quoted with no next step', 'body' => "Confirm appointment booked. Add offer or listing task. Escalate to manager if idle 48h."],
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
