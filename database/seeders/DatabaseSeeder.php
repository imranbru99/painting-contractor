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
                'phone' => '(615) 555-0164',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@chromatidepainting.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(615) 555-0164',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'crews@chromatidepainting.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(615) 555-0164',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Chromatide Painting',
            'company_phone' => '(615) 555-0164',
            'company_email' => 'hello@chromatidepainting.example',
            'whatsapp' => '16155550164',
            'service_area' => 'Nashville, Franklin, Brentwood, Donelson & Davidson County',
            'tax_rate' => '9.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Color Consult Visit', 'sku' => 'PT-COL', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 145, 'stock_qty' => 999],
            ['name' => 'Interior Room Day', 'sku' => 'PT-INT', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 980, 'stock_qty' => 999],
            ['name' => 'Exterior Crew Day', 'sku' => 'PT-EXT', 'category' => 'service', 'unit_cost' => 420, 'unit_price' => 1650, 'stock_qty' => 999],
            ['name' => 'Interior Gallon Credit', 'sku' => 'SUP-GAL-I', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 0, 'stock_qty' => 160],
            ['name' => 'Exterior Gallon Credit', 'sku' => 'SUP-GAL-E', 'category' => 'supplies', 'unit_cost' => 28, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Primer 5-Gallon', 'sku' => 'SUP-PRM', 'category' => 'supplies', 'unit_cost' => 55, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Sprayer Kit (day)', 'sku' => 'EQ-SPR', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 95, 'stock_qty' => 10],
            ['name' => 'Cabinet Refinish Day', 'sku' => 'PT-CAB', 'category' => 'service', 'unit_cost' => 360, 'unit_price' => 1400, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(615) 555-3301', 'company' => null, 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37203', 'address' => '200 Broadway'],
            ['name' => 'Miles Orth', 'email' => 'miles@musiccitybuilds.com', 'phone' => '(615) 555-3310', 'company' => 'Music City Builds', 'city' => 'Franklin', 'state' => 'TN', 'zip' => '37064', 'address' => '300 Main St'],
            ['name' => 'Ivy Dane', 'email' => 'ops@brentwoodpm.com', 'phone' => '(615) 555-3399', 'company' => 'Brentwood PM', 'city' => 'Brentwood', 'state' => 'TN', 'zip' => '37027', 'address' => '100 Franklin Rd'],
            ['name' => 'Cole Byrne', 'email' => 'cole.byrne@example.com', 'phone' => '(615) 555-3188', 'company' => null, 'city' => 'Donelson', 'state' => 'TN', 'zip' => '37214', 'address' => '120 Lebanon Pike'],
            ['name' => 'Jade Moss', 'email' => 'jade@oakandpine.org', 'phone' => '(615) 555-3177', 'company' => 'Oak & Pine Realty', 'city' => 'Nashville', 'state' => 'TN', 'zip' => '37215', 'address' => '4004 Hillsboro Pike'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Whole-home interior — Quinn', 'service_type' => 'interior', 'status' => 'scheduled', 'sq_ft' => 2400, 'quoted_amount' => 7800],
            ['customer' => 1, 'title' => 'Exterior siding — Franklin', 'service_type' => 'exterior', 'status' => 'in_progress', 'sq_ft' => 1800, 'quoted_amount' => 9200],
            ['customer' => 2, 'title' => 'Kitchen cabinet refinish', 'service_type' => 'cabinets', 'status' => 'quoted', 'sq_ft' => 0, 'quoted_amount' => 4200],
            ['customer' => 3, 'title' => 'Deck stain — Donelson', 'service_type' => 'deck', 'status' => 'completed', 'sq_ft' => 420, 'quoted_amount' => 1450, 'final_amount' => 1400],
            ['customer' => 4, 'title' => 'Color consult + sample walls', 'service_type' => 'color', 'status' => 'invoiced', 'sq_ft' => 0, 'quoted_amount' => 145, 'final_amount' => 140],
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
                    'notes' => 'Seeded demo job for Chromatide ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (9.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+9.25/100), 2) : 0,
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
            ['title' => 'Color consult — Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'color',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Exterior prep — Music City Builds'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'exterior',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Humidity Kills Cheap Exterior Coats',
                'excerpt' => 'Dew points matter in Nashville summers.',
                'cover' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?auto=format&fit=crop&w=1200&q=80',
                'body' => "Chromatide waits on weather windows and primes chalking siding so color does not peel by August.",
            ],
            [
                'title' => 'Sheen Schedules That Match How Rooms Are Used',
                'excerpt' => 'Halls are not bedrooms.',
                'cover' => 'https://images.unsplash.com/photo-1589939705385-ef14d9b2c0d2?auto=format&fit=crop&w=1200&q=80',
                'body' => "We assign sheens by traffic and wash needs so scrubbing does not burnish soft finishes.",
            ],
            [
                'title' => 'Cabinet Refinishing Without a Sticky Summer',
                'excerpt' => 'Cure times are not optional.',
                'cover' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1200&q=80',
                'body' => "Degrease, sand, and staged coats keep doors closing smoothly after Tennessee humidity returns.",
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
            ['category' => 'issues', 'title' => 'Peeling exterior trim after one season', 'body' => "1. Inspect moisture sources.
2. Scrape to sound substrate.
3. Prime oil-based where needed.
4. Recoat in a proper weather window."],
            ['category' => 'issues', 'title' => 'Color looks wrong under evening lamps', 'body' => "Revisit samples with night lighting. Adjust undertones before ordering remaining gallons."],
            ['category' => 'guides', 'title' => 'Homeowner prep for interior paint week', 'body' => "1. Clear walls and furniture centers.
2. Remove outlet covers if comfortable.
3. Secure pets.
4. Confirm color locks."],
            ['category' => 'guides', 'title' => 'From consult to final walkthrough', 'body' => "Consult.
Samples.
Prep.
Prime.
Finish coats.
Punch.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a paint job.
3. Schedule rooms.
4. Track gallons and primer.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Gallon inventory low mid-job', 'body' => "Confirm color codes. Adjust stock after pickup. Hold lots against open room scopes."],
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
