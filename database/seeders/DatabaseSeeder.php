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
                'phone' => '(503) 555-0261',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@scoopnest.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(503) 555-0261',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'parlor@scoopnest.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(503) 555-0261',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Scoopnest Creamery',
            'company_phone' => '(503) 555-0261',
            'company_email' => 'hello@scoopnest.example',
            'whatsapp' => '15035550261',
            'service_area' => 'Portland, Alberta Arts, Hawthorne, Sellwood & Multnomah County',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Vanilla Bean Pint', 'sku' => 'IC-VAN-PT', 'category' => 'finished', 'unit_cost' => 2.4, 'unit_price' => 8.5, 'stock_qty' => 90],
            ['name' => 'Cardamom Rose Pint', 'sku' => 'IC-CARD-PT', 'category' => 'finished', 'unit_cost' => 2.8, 'unit_price' => 9.5, 'stock_qty' => 60],
            ['name' => 'Stracciatella Gelato Pint', 'sku' => 'IC-STRAC-PT', 'category' => 'finished', 'unit_cost' => 3.0, 'unit_price' => 10.0, 'stock_qty' => 45],
            ['name' => 'Catering Scoop Bar Kit', 'sku' => 'IC-CAT-KIT', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Wholesale Case (12 pints)', 'sku' => 'IC-CASE-12', 'category' => 'finished', 'unit_cost' => 28, 'unit_price' => 78, 'stock_qty' => 25],
            ['name' => 'Sugar Cones (box 100)', 'sku' => 'PKG-CONE', 'category' => 'packaging', 'unit_cost' => 12, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Heavy Cream (gal)', 'sku' => 'RAW-CREAM', 'category' => 'raw', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 30],
            ['name' => 'Flavor R&D Session', 'sku' => 'SVC-RD', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Chen', 'email' => 'ava@example.com', 'phone' => '(503) 555-3301', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => '2100 NE Alberta St'],
            ['name' => 'Luis Ortega', 'email' => 'ops@hawthornecafe.example', 'phone' => '(503) 555-3310', 'company' => 'Hawthorne Cafe', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97214', 'address' => '3400 SE Hawthorne Blvd'],
            ['name' => 'Maya Brooks', 'email' => 'maya@sellwoodmarket.example', 'phone' => '(503) 555-3399', 'company' => 'Sellwood Market', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97202', 'address' => '1600 SE 13th Ave'],
            ['name' => 'Noah Kim', 'email' => 'noah@example.com', 'phone' => '(503) 555-3188', 'company' => null, 'city' => 'Portland', 'state' => 'OR', 'zip' => '97209', 'address' => '500 NW 23rd Ave'],
            ['name' => 'Priya Nair', 'email' => 'priya@albertarts.example', 'phone' => '(503) 555-3177', 'company' => 'Alberta Arts Events', 'city' => 'Portland', 'state' => 'OR', 'zip' => '97211', 'address' => '1500 NE Alberta St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Birthday scoop bar — Chen', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 40, 'quoted_amount' => 420],
            ['customer' => 1, 'title' => 'Wholesale vanilla case — Hawthorne', 'service_type' => 'wholesale', 'status' => 'in_progress', 'sq_ft' => 12, 'quoted_amount' => 936],
            ['customer' => 2, 'title' => 'Gelato flight tasting — Sellwood', 'service_type' => 'gelato', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 28],
            ['customer' => 3, 'title' => 'Flavor R&D — Alberta Arts', 'service_type' => 'rd', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 360, 'final_amount' => 350],
            ['customer' => 4, 'title' => 'Pint restock — Kim household', 'service_type' => 'pint', 'status' => 'invoiced', 'sq_ft' => 6, 'quoted_amount' => 57, 'final_amount' => 57],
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
                    'notes' => 'Seeded demo job for Scoopnest ERP.',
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
            ['title' => 'Catering setup — Chen party'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'catering',
                'starts_at' => now()->addDays(1)->setTime(14, 0),
                'ends_at' => now()->addDays(1)->setTime(16, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Wholesale pickup — Hawthorne'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Rotate Freezer Lanes Without Melting Sales',
                'excerpt' => 'Case capacity beats wishful scooping.',
                'cover' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Scoopnest maps flavor runs to freezer lanes so peak hours still get honest scoop sizes.",
            ],
            [
                'title' => 'Reading a Scoopnest Pint Lot Code',
                'excerpt' => 'Traceability for home freezers.',
                'cover' => 'https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every pint carries churn day and dairy lot so you can rotate stock correctly.",
            ],
            [
                'title' => 'Catering Scoop Bars That Stay Cold',
                'excerpt' => 'Staffing and ice packs on one job.',
                'cover' => 'https://images.unsplash.com/photo-1501443762994-82bd026d4b70?auto=format&fit=crop&w=1200&q=80',
                'body' => "We book crew hours against guest count — not just when the truck is free.",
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
            ['category' => 'issues', 'title' => 'Flavor sold out mid-afternoon', 'body' => "1. Check freezer lane counts.
2. Hold catering reserves.
3. Publish a substitute flavor.
4. Log the outage on the job."],
            ['category' => 'issues', 'title' => 'Catering kit missing toppings', 'body' => "Quarantine the kit, rebuild from inventory, notify the host, and log CAPA."],
            ['category' => 'guides', 'title' => 'Prep checklist before churn day', 'body' => "1. Confirm cream and sugar stock.
2. Sanitize churners.
3. Verify freezer lane capacity.
4. Book catering holds."],
            ['category' => 'guides', 'title' => 'From pilot flavor to case stock', 'body' => "R&D pilot.
Sensory panel.
Scale churn.
Freeze.
Invoice.
Serve."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a scoop order.
3. Schedule catering.
4. Track pints and cones.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: parlor notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Pint inventory shows zero mid-week', 'body' => "Return holds from completed catering. Adjust after physical count. Check open wholesale jobs."],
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
