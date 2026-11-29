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
                'phone' => '(303) 555-0412',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@ridgefade.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0412',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@ridgefade.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0412',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ridgefade Barbers',
            'company_phone' => '(303) 555-0412',
            'company_email' => 'hello@ridgefade.example',
            'whatsapp' => '13035550412',
            'service_area' => 'Denver, RiNo, LoDo & Highlands',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Fade Ticket', 'sku' => 'RF-FADE', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 45, 'stock_qty' => 999],
            ['name' => 'Classic Cut Ticket', 'sku' => 'RF-CLASS', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 38, 'stock_qty' => 999],
            ['name' => 'Beard Trim Ticket', 'sku' => 'RF-BEARD', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Hot-Towel Shave', 'sku' => 'RF-SHAVE', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 48, 'stock_qty' => 999],
            ['name' => 'Blade Pack', 'sku' => 'SUP-BLADE', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 120],
            ['name' => 'Pomade Retail', 'sku' => 'RTL-POM', 'category' => 'retail', 'unit_cost' => 7, 'unit_price' => 22, 'stock_qty' => 48],
            ['name' => 'Beard Oil Retail', 'sku' => 'RTL-OIL', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 24, 'stock_qty' => 40],
            ['name' => 'Clipper Maintenance Kit', 'sku' => 'EQ-CLIP', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 10],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Marcus Hale', 'email' => 'marcus@example.com', 'phone' => '(303) 555-3301', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Blake St'],
            ['name' => 'Devon Ortiz', 'email' => 'devon@rinolofts.example', 'phone' => '(303) 555-3310', 'company' => 'RiNo Lofts', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80205', 'address' => '3000 Larimer St'],
            ['name' => 'Jonah Pike', 'email' => 'ops@highlandscrew.example', 'phone' => '(303) 555-3399', 'company' => 'Highlands Crew', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '2400 W 32nd Ave'],
            ['name' => 'Eli Brooks', 'email' => 'eli.brooks@example.com', 'phone' => '(303) 555-3188', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '1000 Broadway'],
            ['name' => 'Noah Kim', 'email' => 'noah@peakviewgc.example', 'phone' => '(303) 555-3177', 'company' => 'Peakview GC', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80204', 'address' => '1400 W Colfax'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Skin fade — Hale', 'service_type' => 'fade', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 45],
            ['customer' => 1, 'title' => 'Beard + fade — RiNo Lofts', 'service_type' => 'beard', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 68],
            ['customer' => 2, 'title' => 'Hot-towel shave — Highlands', 'service_type' => 'shave', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 48],
            ['customer' => 3, 'title' => 'Classic cut — Brooks', 'service_type' => 'classic', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 38, 'final_amount' => 38],
            ['customer' => 4, 'title' => 'Kids cut package — Peakview', 'service_type' => 'kids', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 60, 'final_amount' => 58],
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
                    'notes' => 'Seeded demo job for Ridgefade ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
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
            ['title' => 'Fade — Hale'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Beard map — RiNo Lofts'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'service',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Guard Maps Make Fades Grow Out Cleaner',
                'excerpt' => 'Your blend points should not reset every visit.',
                'cover' => 'https://images.unsplash.com/photo-1585747860715-2ba37e789b80?auto=format&fit=crop&w=1200&q=80',
                'body' => "Ridgefade notes guards and photos so barbers refine — they do not reinvent.",
            ],
            [
                'title' => 'Altitude Skin and Hot-Towel Prep',
                'excerpt' => 'Denver dry air changes shave comfort.',
                'cover' => 'https://images.unsplash.com/photo-1503951914875-452162b0f3f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "We adjust prep oils and aftercare for Front Range winters.",
            ],
            [
                'title' => 'Walk-Ins vs Booked Chairs',
                'excerpt' => 'Honest boards beat mystery waits.',
                'cover' => 'https://images.unsplash.com/photo-1621605815971-fbc98d665033?auto=format&fit=crop&w=1200&q=80',
                'body' => "Appointments hold priority; walk-ins fill open chairs without blowing the book.",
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
            ['category' => 'issues', 'title' => 'Fade grew patchy after two weeks', 'body' => "Bring a photo of preferred blend. Ask for a lineup before full redo. Confirm guard notes on file."],
            ['category' => 'issues', 'title' => 'Razor burn after shave', 'body' => "Skip same-day gym sweat. Use recommended aftercare. Tell the barber about sensitive zones next visit."],
            ['category' => 'guides', 'title' => 'First visit checklist', 'body' => "1. Arrive a few minutes early.
2. Show a reference photo.
3. Note allergies.
4. Book the next slot before you leave."],
            ['category' => 'guides', 'title' => 'From chair to checkout', 'body' => "Consult.
Service.
Product rec.
Next booking.
Pay."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a chair ticket.
3. Schedule barbers.
4. Track blades and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: chair notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Blade stock zero mid-shift', 'body' => "Count open drawers. Restock packs. Adjust stock_qty after physical count."],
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
