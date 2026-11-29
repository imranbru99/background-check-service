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
                'phone' => '(614) 555-0241',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearpathscreening.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(614) 555-0241',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@clearpathscreening.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(614) 555-0241',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearpath Screening',
            'company_phone' => '(614) 555-0241',
            'company_email' => 'hello@clearpathscreening.example',
            'whatsapp' => '16145550241',
            'service_area' => 'Columbus, Dublin, Westerville, Grove City & central Ohio',
            'tax_rate' => '7.50',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Employment Package Standard', 'sku' => 'BG-EMP', 'category' => 'service', 'unit_cost' => 18, 'unit_price' => 49, 'stock_qty' => 999],
            ['name' => 'Tenant Package Standard', 'sku' => 'BG-TEN', 'category' => 'service', 'unit_cost' => 14, 'unit_price' => 39, 'stock_qty' => 999],
            ['name' => 'MVR Pull', 'sku' => 'BG-MVR', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 22, 'stock_qty' => 999],
            ['name' => 'Education Verification', 'sku' => 'BG-EDU', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Continuous Monitor Seat', 'sku' => 'BG-MON', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Rush Adjudication Block', 'sku' => 'BG-RUSH', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Consent Form Kit', 'sku' => 'SUP-CONS', 'category' => 'supplies', 'unit_cost' => 2, 'unit_price' => 0, 'stock_qty' => 300],
            ['name' => 'Secure USB Courier Day', 'sku' => 'EQ-USB', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 25],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Nina Porter', 'email' => 'nina@ohioretailhr.example', 'phone' => '(614) 555-3401', 'company' => 'Ohio Retail HR', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43215', 'address' => '150 E Broad St'],
            ['name' => 'Jake Morales', 'email' => 'jake@dublinprops.example', 'phone' => '(614) 555-3410', 'company' => 'Dublin Props LLC', 'city' => 'Dublin', 'state' => 'OH', 'zip' => '43017', 'address' => '5500 Frantz Rd'],
            ['name' => 'Ava Chen', 'email' => 'ops@westervillecare.org', 'phone' => '(614) 555-3499', 'company' => 'Westerville Care', 'city' => 'Westerville', 'state' => 'OH', 'zip' => '43081', 'address' => '100 W Main St'],
            ['name' => 'Leo Grant', 'email' => 'leo.grant@example.com', 'phone' => '(614) 555-3188', 'company' => null, 'city' => 'Grove City', 'state' => 'OH', 'zip' => '43123', 'address' => '4008 Broadway'],
            ['name' => 'Samira Holt', 'email' => 'samira@centralfleet.example', 'phone' => '(614) 555-3177', 'company' => 'Central Fleet Logistics', 'city' => 'Columbus', 'state' => 'OH', 'zip' => '43228', 'address' => '2200 Westbelt Dr'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Employment screens — Ohio Retail HR', 'service_type' => 'employment', 'status' => 'scheduled', 'sq_ft' => 18, 'quoted_amount' => 882],
            ['customer' => 1, 'title' => 'Tenant package — Dublin Props', 'service_type' => 'tenant', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 468],
            ['customer' => 2, 'title' => 'MVR pulls — Central Fleet', 'service_type' => 'mvr', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 220],
            ['customer' => 3, 'title' => 'Education verify — Leo Grant hire', 'service_type' => 'edu', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 35, 'final_amount' => 35],
            ['customer' => 4, 'title' => 'Rush block — Westerville Care', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 300, 'final_amount' => 300],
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
                    'notes' => 'Seeded demo job for Clearpath ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.50/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.50/100), 2) : 0,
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
            ['title' => 'Account setup — Ohio Retail HR'],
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
            ['title' => 'Rush review — Westerville Care'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'rush',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Consent Before the Search Starts',
                'excerpt' => 'Authorization is not optional paperwork.',
                'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearpath attaches consent to every Columbus order before packages run.",
            ],
            [
                'title' => 'SLAs Hiring Desks Can Quote',
                'excerpt' => 'Turnaround should be visible.',
                'cover' => 'https://images.unsplash.com/photo-1568992687947-868a62a9f521?auto=format&fit=crop&w=1200&q=80',
                'body' => "Package jobs show expected windows so HR plans start dates honestly.",
            ],
            [
                'title' => 'Rush Blocks Without Chaos',
                'excerpt' => 'Expedites need assignment.',
                'cover' => 'https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rush adjudication desks flag clocks and analyst ownership.",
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
            ['category' => 'issues', 'title' => 'Screen stalled waiting on consent', 'body' => "1. Resend authorization link.
2. Pause package.
3. Log candidate contact.
4. Restart when consent lands."],
            ['category' => 'issues', 'title' => 'MVR delayed on license mismatch', 'body' => "Confirm DL number, update the order, and requeue the pull."],
            ['category' => 'guides', 'title' => 'Employer onboarding checklist', 'body' => "1. Create account.
2. Pick packages.
3. Train consent workflow.
4. Set invoice contacts."],
            ['category' => 'guides', 'title' => 'From order to adjudication', 'body' => "Consent.
Package run.
Result note.
Adjudication.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add employer clients.
2. Create screen orders.
3. Schedule rush blocks.
4. Track consent kits.
5. Invoice packages.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: screens, inventory, invoices, scheduling.
Staff: order and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Consent form kit inventory low', 'body' => "Return unused kits from closed orders. Reorder if under threshold."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
