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
                'phone' => '(718) 555-0265',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ryehold.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(718) 555-0265',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@ryehold.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(718) 555-0265',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ryehold Deli',
            'company_phone' => '(718) 555-0265',
            'company_email' => 'hello@ryehold.example',
            'whatsapp' => '17185550265',
            'service_area' => 'Williamsburg, Greenpoint, Bushwick, Downtown Brooklyn & nearby Brooklyn',
            'tax_rate' => '8.875',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Classic Pastrami on Rye', 'sku' => 'DL-PAS-RYE', 'category' => 'finished', 'unit_cost' => 4.5, 'unit_price' => 14.5, 'stock_qty' => 999],
            ['name' => 'Turkey Club Box', 'sku' => 'DL-TRK-BOX', 'category' => 'finished', 'unit_cost' => 5.0, 'unit_price' => 13.0, 'stock_qty' => 999],
            ['name' => 'Catering Platter (10)', 'sku' => 'DL-PLAT-10', 'category' => 'finished', 'unit_cost' => 55, 'unit_price' => 120, 'stock_qty' => 40],
            ['name' => 'Boxed Lunch Seat', 'sku' => 'DL-BOX', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 16, 'stock_qty' => 999],
            ['name' => 'Wholesale Pastrami (lb)', 'sku' => 'DL-W-PAS', 'category' => 'finished', 'unit_cost' => 9, 'unit_price' => 18, 'stock_qty' => 50],
            ['name' => 'Rye Loaf', 'sku' => 'PKG-RYE', 'category' => 'packaging', 'unit_cost' => 2.2, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Swiss Cheese (lb)', 'sku' => 'RAW-SWISS', 'category' => 'raw', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Private Lunch Drop Route', 'sku' => 'SVC-DROP', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Lena Park', 'email' => 'lena@example.com', 'phone' => '(718) 555-3301', 'company' => null, 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11211', 'address' => '200 Bedford Ave'],
            ['name' => 'Tom Alvarez', 'email' => 'ops@greenpointstudio.example', 'phone' => '(718) 555-3310', 'company' => 'Greenpoint Studio', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11222', 'address' => '100 Franklin St'],
            ['name' => 'Sara Weiss', 'email' => 'sara@bushwickco.example', 'phone' => '(718) 555-3399', 'company' => 'Bushwick Co-working', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11237', 'address' => '300 Troutman St'],
            ['name' => 'Ben Cohen', 'email' => 'ben@example.com', 'phone' => '(718) 555-3188', 'company' => null, 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11201', 'address' => '50 Court St'],
            ['name' => 'Mia Torres', 'email' => 'mia@williamsburghq.example', 'phone' => '(718) 555-3177', 'company' => 'Williamsburg HQ', 'city' => 'Brooklyn', 'state' => 'NY', 'zip' => '11211', 'address' => '90 N 5th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Catering platter — Park party', 'service_type' => 'catering', 'status' => 'scheduled', 'sq_ft' => 20, 'quoted_amount' => 240],
            ['customer' => 1, 'title' => 'Boxed lunches — Greenpoint Studio', 'service_type' => 'boxed', 'status' => 'in_progress', 'sq_ft' => 30, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Private drop — Williamsburg HQ', 'service_type' => 'private', 'status' => 'quoted', 'sq_ft' => 25, 'quoted_amount' => 400],
            ['customer' => 3, 'title' => 'Wholesale pastrami — Cohen cafe', 'service_type' => 'wholesale', 'status' => 'completed', 'sq_ft' => 10, 'quoted_amount' => 180, 'final_amount' => 175],
            ['customer' => 4, 'title' => 'Specialty rye — Bushwick Co', 'service_type' => 'specialty', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 174, 'final_amount' => 174],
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
                    'notes' => 'Seeded demo job for Ryehold ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.875/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.875/100), 2) : 0,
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
            ['title' => 'Platter pickup — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'pickup',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Lunch drop — Williamsburg HQ'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'delivery',
                'starts_at' => now()->addDays(2)->setTime(12, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Lock Catering Cutoffs',
                'excerpt' => 'Protein counts before the rush.',
                'cover' => 'https://images.unsplash.com/photo-1528735602780-2552fd46c7af?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ryehold freezes platter counts so morning slice stays honest for every office.",
            ],
            [
                'title' => 'Reading a Ryehold Ticket Time',
                'excerpt' => 'Wait estimates you can trust.',
                'cover' => 'https://images.unsplash.com/photo-1509722747041-616f39b57569?auto=format&fit=crop&w=1200&q=80',
                'body' => "Counter tickets get timestamps so lunch rush is not a shrug.",
            ],
            [
                'title' => 'Boxed Lunches Without Missing Diets',
                'excerpt' => 'Flags on the order, not the napkin.',
                'cover' => 'https://images.unsplash.com/photo-1482049016688-2d3e1b311543?auto=format&fit=crop&w=1200&q=80',
                'body' => "Dietary notes live on the job so crews are not guessing at the board.",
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
            ['category' => 'issues', 'title' => 'Catering platter short on sandwiches', 'body' => "1. Check locked headcount.
2. Remake from inventory if possible.
3. Credit the client.
4. Log CAPA."],
            ['category' => 'issues', 'title' => 'Bread ran out mid-rush', 'body' => "Hold specialty builds, switch to backup loaves, notify walk-ins, and reorder."],
            ['category' => 'guides', 'title' => 'Prep checklist before catering day', 'body' => "1. Confirm protein counts.
2. Slice early.
3. Stage boxes.
4. Lock pickup windows."],
            ['category' => 'guides', 'title' => 'From counter ticket to catering invoice', 'body' => "Order.
Lock counts.
Slice.
Pack.
Pickup.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a deli order.
3. Schedule pickups.
4. Track meats and breads.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: counter notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Rye loaf inventory low mid-week', 'body' => "Check catering holds. Return unused loaves. Reorder if under threshold."],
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
