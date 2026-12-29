<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Monument;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Idempotent demo dataset for the public portfolio demo.
 *
 * Safe to run repeatedly: every record is updateOrCreate()d by a natural
 * key, categories are sync()ed, and images are only downloaded once.
 * Event dates are relative to seeding time, so re-seeding refreshes them.
 *
 * Demo logins (public, demo only):
 *   client@wanderly.test / password
 *   organizer@wanderly.test / password
 * An admin (admin@wanderly.test) is only created when the
 * DEMO_ADMIN_PASSWORD environment variable is set — never hardcode one.
 */
class DemoSeeder extends Seeder
{
    /**
     * Demo images are downloaded at seed time from Wikimedia Commons
     * (1280px thumbnails) into storage/app/public/demo/, so no binary
     * files live in git. Sources and licenses are listed in DEMO.md.
     */
    private array $images = [
        'hassan-ii-mosque' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/8/8a/Sunshine_on_mosque_Hassan_II_in_Casablanca%2C_Morocco_-_Flickr_-_Milamber%27s_portfolio.jpg/1280px-Sunshine_on_mosque_Hassan_II_in_Casablanca%2C_Morocco_-_Flickr_-_Milamber%27s_portfolio.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Sunshine_on_mosque_Hassan_II_in_Casablanca,_Morocco_-_Flickr_-_Milamber%27s_portfolio.jpg',
            'license' => 'CC BY 2.0',
        ],
        'volubilis' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e7/Volubilis_Longshot_II.jpg/1280px-Volubilis_Longshot_II.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Volubilis_Longshot_II.jpg',
            'license' => 'CC BY-SA 3.0',
        ],
        'ait-benhaddou' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/d/d5/Ksar_A%C3%AFt_Benhaddou%2C_Marocco_%28%D8%A3%D9%8A%D8%AA_%D8%A8%D9%86_%D8%AD%D8%AF%D9%88%D8%8C_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8%2C_%E2%B4%B0%E2%B5%A2%E2%B5%9C_%E2%B5%83%E2%B4%B0%E2%B4%B7%E2%B4%B7%E2%B5%93%29.jpg/1280px-Ksar_A%C3%AFt_Benhaddou%2C_Marocco_%28%D8%A3%D9%8A%D8%AA_%D8%A8%D9%86_%D8%AD%D8%AF%D9%88%D8%8C_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8%2C_%E2%B4%B0%E2%B5%A2%E2%B5%9C_%E2%B5%83%E2%B4%B0%E2%B4%B7%E2%B4%B7%E2%B5%93%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Ksar_A%C3%AFt_Benhaddou,_Marocco_(%D8%A3%D9%8A%D8%AA_%D8%A8%D9%86_%D8%AD%D8%AF%D9%88%D8%8C_%D8%A7%D9%84%D9%85%D8%BA%D8%B1%D8%A8,_%E2%B4%B0%E2%B5%A2%E2%B5%9C_%E2%B5%83%E2%B4%B0%E2%B4%B7%E2%B4%B7%E2%B5%93).jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'bahia-palace' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/fc/Bahia_Palace_large_court.jpg/1280px-Bahia_Palace_large_court.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Bahia_Palace_large_court.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'bab-mansour' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/1/1d/Bab_Mansour_in_Meknes1732_%28cropped%29.jpg/1280px-Bab_Mansour_in_Meknes1732_%28cropped%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Bab_Mansour_in_Meknes1732_(cropped).jpg',
            'license' => 'CC BY 4.0',
        ],
        'kasbah-udayas' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/e/e5/Kasbah_of_the_Udayas%2C_Rabat_-_Bab_Oudaia_%26_ramparts.jpg/1280px-Kasbah_of_the_Udayas%2C_Rabat_-_Bab_Oudaia_%26_ramparts.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Kasbah_of_the_Udayas,_Rabat_-_Bab_Oudaia_%26_ramparts.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'chellah' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/3/33/Roman_Ruins_Zawiya_Chellah_Rabat_Nov25_A7CR_08989.jpg/1280px-Roman_Ruins_Zawiya_Chellah_Rabat_Nov25_A7CR_08989.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Roman_Ruins_Zawiya_Chellah_Rabat_Nov25_A7CR_08989.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'koutoubia' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/4/49/Marokko0112_%28retouched%29.jpg/1280px-Marokko0112_%28retouched%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Marokko0112_(retouched).jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'el-badi-palace' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2c/%CE%9A%CE%B5%CE%BD%CF%84%CF%81%CE%B9%CE%BA%CE%AE_%CE%B1%CF%85%CE%BB%CE%AE_%CE%95%CE%BB_%CE%9C%CF%80%CE%B1%CE%BD%CF%84%CE%AF_1127.jpg/1280px-%CE%9A%CE%B5%CE%BD%CF%84%CF%81%CE%B9%CE%BA%CE%AE_%CE%B1%CF%85%CE%BB%CE%AE_%CE%95%CE%BB_%CE%9C%CF%80%CE%B1%CE%BD%CF%84%CE%AF_1127.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:%CE%9A%CE%B5%CE%BD%CF%84%CF%81%CE%B9%CE%BA%CE%AE_%CE%B1%CF%85%CE%BB%CE%AE_%CE%95%CE%BB_%CE%9C%CF%80%CE%B1%CE%BD%CF%84%CE%AF_1127.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-meknes-medina' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/2c/Medina%2C_Meknes%2C_Morocco_-_panoramio.jpg/1280px-Medina%2C_Meknes%2C_Morocco_-_panoramio.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Medina,_Meknes,_Morocco_-_panoramio.jpg',
            'license' => 'CC BY-SA 3.0',
        ],
        'event-gnawa' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c0/%D9%85%D8%B9%D9%84%D9%85_%D8%A7%D9%84%DA%AF%D9%86%D8%A7%D9%88%D8%A9.jpg/1280px-%D9%85%D8%B9%D9%84%D9%85_%D8%A7%D9%84%DA%AF%D9%86%D8%A7%D9%88%D8%A9.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:%D9%85%D8%B9%D9%84%D9%85_%D8%A7%D9%84%DA%AF%D9%86%D8%A7%D9%88%D8%A9.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-fes-music' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/0d/Bab_Bou_Jeloud_Frame_Minaret_Fes_Nov25_A7CR_09127-8_HDR3.jpg/1280px-Bab_Bou_Jeloud_Frame_Minaret_Fes_Nov25_A7CR_09127-8_HDR3.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Bab_Bou_Jeloud_Frame_Minaret_Fes_Nov25_A7CR_09127-8_HDR3.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-casablanca-food' => [
            'url' => 'https://upload.wikimedia.org/wikipedia/commons/3/3a/Tajine-marocain-un-plat-varie-et-sain_%28cropped%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Tajine-marocain-un-plat-varie-et-sain_(cropped).jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-chefchaouen' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/7/7c/Chefchaouen-the-blue-city-of-morocco-with-palm-trees-and-the-mountain-view-in-the-backrgound.jpg/1280px-Chefchaouen-the-blue-city-of-morocco-with-palm-trees-and-the-mountain-view-in-the-backrgound.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Chefchaouen-the-blue-city-of-morocco-with-palm-trees-and-the-mountain-view-in-the-backrgound.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-essaouira-surf' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/6/65/%22Ein_bemerkenswertes_historisches_Denkmal%22._16.jpg/1280px-%22Ein_bemerkenswertes_historisches_Denkmal%22._16.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:%22Ein_bemerkenswertes_historisches_Denkmal%22._16.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-agadir-amazigh' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/2/26/South_view_sea_side_from_Kasbah_of_Agadir_Oufella_%28cropped%29.jpg/1280px-South_view_sea_side_from_Kasbah_of_Agadir_Oufella_%28cropped%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:South_view_sea_side_from_Kasbah_of_Agadir_Oufella_(cropped).jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-rabat-art' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/03/MMVI.JPG/1280px-MMVI.JPG',
            'source' => 'https://commons.wikimedia.org/wiki/File:MMVI.JPG',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-atlas-hiking' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/0/08/High_Atlas_Mountains_Taroudant_Marrakesh_%28cropped%29.jpg/1280px-High_Atlas_Mountains_Taroudant_Marrakesh_%28cropped%29.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:High_Atlas_Mountains_Taroudant_Marrakesh_(cropped).jpg',
            'license' => 'CC BY-SA 4.0',
        ],
        'event-volubilis-sunset' => [
            'url' => 'https://thumb.wikimedia.org/wikipedia/commons/thumb/b/b6/Ruins_of_Volubilis%2C_Morocco.jpg/1280px-Ruins_of_Volubilis%2C_Morocco.jpg',
            'source' => 'https://commons.wikimedia.org/wiki/File:Ruins_of_Volubilis,_Morocco.jpg',
            'license' => 'CC BY-SA 4.0',
        ],
    ];

    public function run(): void
    {
        $roles = collect(['admin', 'organizer', 'client'])
            ->mapWithKeys(fn ($name) => [$name => Role::firstOrCreate(['name' => $name])]);

        $categories = collect([
            'Music', 'Culture', 'Food', 'Nature', 'History', 'Art', 'Festival',
            'Historical', 'Cultural',
        ])->mapWithKeys(fn ($name) => [
            Str::slug($name) => Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            ),
        ]);

        $client = $this->demoUser('Demo', 'Client', 'client@wanderly.test', 'password', $roles['client']);
        $organizer = $this->demoUser('Demo', 'Organizer', 'organizer@wanderly.test', 'password', $roles['organizer']);

        if (filled(env('DEMO_ADMIN_PASSWORD'))) {
            $this->demoUser('Demo', 'Admin', 'admin@wanderly.test', env('DEMO_ADMIN_PASSWORD'), $roles['admin']);
        }

        foreach ($this->monuments() as $data) {
            $categorySlugs = $data['categories'];
            $image = $data['image'];
            unset($data['categories'], $data['image']);

            $monument = Monument::updateOrCreate(['name' => $data['name']], $data);
            $monument->categories()->sync(
                collect($categorySlugs)->map(fn ($slug) => $categories[$slug]->id)
            );
            $this->attachImage($monument, $image);
        }

        $events = [];
        foreach ($this->events() as $data) {
            $categorySlugs = $data['categories'];
            $image = $data['image'];
            $tickets = $data['tickets'];
            unset($data['categories'], $data['image'], $data['tickets']);

            $event = Event::updateOrCreate(
                ['title' => $data['title']],
                [...$data, 'status' => 'accepted', 'organizer_id' => $organizer->id]
            );
            $event->categories()->sync(
                collect($categorySlugs)->map(fn ($slug) => $categories[$slug]->id)
            );
            $this->attachImage($event, $image);

            foreach ($tickets as $ticket) {
                $events[$data['title']][$ticket['name']] = Ticket::updateOrCreate(
                    ['event_id' => $event->id, 'name' => $ticket['name']],
                    $ticket
                );
            }
        }

        $this->demoOrders($client, $events);
    }

    private function demoUser(string $firstname, string $lastname, string $email, string $password, Role $role): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'password' => $password,
                'role_id' => $role->id,
                'email_verified_at' => now(),
            ]
        );
    }

    /**
     * Two paid demo orders so the client order history and PDF ticket
     * download have something to show. Prices include the service fee,
     * matching PaymentController's calculation.
     */
    private function demoOrders(User $client, array $events): void
    {
        $orders = [
            ['key' => 'demo_seed_order_1', 'ticket' => $events['Marrakech Gnawa Nights']['Standard'] ?? null, 'quantity' => 2],
            ['key' => 'demo_seed_order_2', 'ticket' => $events['Volubilis Sunset History Tour']['Standard'] ?? null, 'quantity' => 2],
        ];

        foreach ($orders as $data) {
            if (! $data['ticket']) {
                continue;
            }

            $unitPrice = (int) round($data['ticket']->price * (1 + $data['ticket']->service_fee / 100));

            $order = Order::updateOrCreate(
                ['stripe_session_id' => $data['key']],
                [
                    'user_id' => $client->id,
                    'total_amount' => $unitPrice * $data['quantity'],
                    'status' => 'paid',
                ]
            );

            OrderItem::updateOrCreate(
                ['order_id' => $order->id, 'ticket_id' => $data['ticket']->id],
                ['quantity' => $data['quantity'], 'price' => $unitPrice]
            );
        }
    }

    private function attachImage($model, string $slug): void
    {
        $path = $this->downloadImage($slug);

        if ($path) {
            $model->images()->updateOrCreate(['path' => $path]);
        }
    }

    /**
     * Download a demo image once into storage/app/public/demo/.
     * Returns the storage-relative path, or a fallback path when the
     * download fails so seeding never breaks on a network problem.
     */
    private function downloadImage(string $slug): ?string
    {
        $path = "demo/{$slug}.jpg";
        $disk = Storage::disk('public');

        if ($disk->exists($path)) {
            return $path;
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders(['User-Agent' => 'WanderlyDemoSeeder/1.0 (educational portfolio demo)'])
                ->get($this->images[$slug]['url']);

            if ($response->successful()
                && str_starts_with((string) $response->header('Content-Type'), 'image/')
                && strlen($response->body()) > 10240) {
                $disk->put($path, $response->body());

                return $path;
            }

            $this->command?->warn("Demo image download failed for {$slug} (HTTP {$response->status()}), using fallback.");
        } catch (\Throwable $e) {
            $this->command?->warn("Demo image download failed for {$slug}: {$e->getMessage()}, using fallback.");
        }

        $fallback = public_path('images/home.png');
        if (file_exists($fallback)) {
            $disk->put($path, file_get_contents($fallback));

            return $path;
        }

        return null;
    }

    private function monuments(): array
    {
        return [
            [
                'name' => 'Hassan II Mosque',
                'city' => 'Casablanca',
                'address' => 'Boulevard de la Corniche, Casablanca',
                'description' => 'One of the largest mosques in the world, built partly over the Atlantic Ocean, with a 210-metre minaret topped by a laser pointing towards Mecca.',
                'history' => 'Commissioned by King Hassan II and completed in 1993 after six years of work by thousands of Moroccan artisans.',
                'openning' => '09:00:00', 'closing' => '18:00:00', 'fees' => 130,
                'categories' => ['cultural'], 'image' => 'hassan-ii-mosque',
            ],
            [
                'name' => 'Volubilis',
                'city' => 'Meknes',
                'address' => 'Volubilis, near Moulay Idriss Zerhoun',
                'description' => 'The best-preserved Roman ruins in Morocco: basilica, triumphal arch, mosaics and the Decumanus Maximus, surrounded by olive groves.',
                'history' => 'Founded in the 3rd century BC, Volubilis became a Roman outpost and later an early Islamic capital. It is a UNESCO World Heritage site since 1997.',
                'openning' => '08:30:00', 'closing' => '18:30:00', 'fees' => 70,
                'categories' => ['historical'], 'image' => 'volubilis',
            ],
            [
                'name' => 'Aït Benhaddou',
                'city' => 'Ouarzazate',
                'address' => 'Ksar of Aït Benhaddou, Ouarzazate Province',
                'description' => 'A fortified earthen ksar on the old caravan route between the Sahara and Marrakech, famous as a filming location for Gladiator and Game of Thrones.',
                'history' => 'The ksar grew from the 11th century and is a UNESCO World Heritage site since 1987, a classic example of southern Moroccan earthen architecture.',
                'openning' => '08:00:00', 'closing' => '19:00:00', 'fees' => 0,
                'categories' => ['historical', 'cultural'], 'image' => 'ait-benhaddou',
            ],
            [
                'name' => 'Bahia Palace',
                'city' => 'Marrakech',
                'address' => 'Rue Riad Zitoun el Jdid, Marrakech',
                'description' => 'A 19th-century palace of courtyards, zellige tilework, carved cedar and painted ceilings, built for the grand vizier Ba Ahmed.',
                'history' => 'Construction began in the 1860s under Si Moussa and was expanded by his son Ba Ahmed, regent of Morocco, in the 1890s.',
                'openning' => '09:00:00', 'closing' => '17:00:00', 'fees' => 100,
                'categories' => ['historical', 'cultural'], 'image' => 'bahia-palace',
            ],
            [
                'name' => 'Bab Mansour',
                'city' => 'Meknes',
                'address' => 'Place El Hedim, Meknes',
                'description' => 'The monumental gate of Meknes, decorated with zellige mosaics and marble columns taken from Volubilis, opening onto Place El Hedim.',
                'history' => 'Completed in 1732 under Sultan Moulay Ismail, who made Meknes his imperial capital, Bab Mansour is considered one of the finest gates in Morocco.',
                'openning' => '08:00:00', 'closing' => '20:00:00', 'fees' => 0,
                'categories' => ['historical'], 'image' => 'bab-mansour',
            ],
            [
                'name' => 'Kasbah of the Udayas',
                'city' => 'Rabat',
                'address' => 'Kasbah of the Udayas, Rabat',
                'description' => 'A fortified quarter above the Bou Regreg river with blue-and-white alleys, Andalusian gardens and views over Salé.',
                'history' => 'Founded by the Almohads in the 12th century, the kasbah later became a base for corsairs and is part of Rabat\'s UNESCO-listed heritage.',
                'openning' => '08:00:00', 'closing' => '18:30:00', 'fees' => 0,
                'categories' => ['historical', 'cultural'], 'image' => 'kasbah-udayas',
            ],
            [
                'name' => 'Chellah',
                'city' => 'Rabat',
                'address' => 'Chellah, Rabat',
                'description' => 'Roman ruins of Sala Colonia inside medieval Marinid walls, now a peaceful garden where storks nest on the minaret.',
                'history' => 'Settled since Phoenician times, Chellah was a Roman port and later a Marinid royal necropolis in the 14th century.',
                'openning' => '08:30:00', 'closing' => '18:30:00', 'fees' => 70,
                'categories' => ['historical'], 'image' => 'chellah',
            ],
            [
                'name' => 'Koutoubia Mosque',
                'city' => 'Marrakech',
                'address' => 'Avenue Mohammed V, Marrakech',
                'description' => 'The largest mosque in Marrakech, whose 77-metre Almohad minaret is the landmark of the city skyline and a model for the Giralda in Seville.',
                'history' => 'Built in the 12th century under the Almohad dynasty; the current mosque was completed around 1195.',
                'openning' => '08:00:00', 'closing' => '20:00:00', 'fees' => 0,
                'categories' => ['historical', 'cultural'], 'image' => 'koutoubia',
            ],
            [
                'name' => 'El Badi Palace',
                'city' => 'Marrakech',
                'address' => 'Ksibat Nhass, Marrakech',
                'description' => 'The vast ruined Saadian palace of sunken gardens and reflecting pools, once decorated with Italian marble, gold and onyx.',
                'history' => 'Built by Sultan Ahmad al-Mansur from 1578 after the Battle of the Three Kings; it was stripped of its riches in the 17th century.',
                'openning' => '09:00:00', 'closing' => '17:00:00', 'fees' => 100,
                'categories' => ['historical'], 'image' => 'el-badi-palace',
            ],
        ];
    }

    private function events(): array
    {
        // duration is in minutes; prices in MAD; service_fee in percent.
        return [
            [
                'title' => 'Meknes Medina Heritage Walk',
                'description' => 'A guided walk through the imperial medina of Meknes: Bab Mansour, the souks, the Heri es-Souani granaries and the mausoleum quarter, with stories from the reign of Moulay Ismail.',
                'city' => 'Meknes', 'address' => 'Place El Hedim, Meknes',
                'date' => now()->addDays(7)->setTime(10, 0), 'duration' => 180, 'capacity' => 40,
                'categories' => ['culture', 'history'], 'image' => 'event-meknes-medina',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 100, 'quantity' => 30, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 200, 'quantity' => 10, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Marrakech Gnawa Nights',
                'description' => 'An evening of Gnawa music with maâlem masters, guembri and qraqeb, blending spiritual chants and deep grooves under the Marrakech sky.',
                'city' => 'Marrakech', 'address' => 'Jemaa el-Fnaa, Marrakech',
                'date' => now()->addDays(14)->setTime(20, 0), 'duration' => 150, 'capacity' => 300,
                'categories' => ['music', 'festival'], 'image' => 'event-gnawa',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 150, 'quantity' => 240, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 300, 'quantity' => 60, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Fes Sacred Music Evening',
                'description' => 'Sufi chants and Andalusian melodies in the heart of Fes el-Bali, celebrating the city\'s famous festival of world sacred music.',
                'city' => 'Fes', 'address' => 'Bab Bou Jeloud, Fes el-Bali',
                'date' => now()->addDays(21)->setTime(19, 30), 'duration' => 120, 'capacity' => 200,
                'categories' => ['music', 'culture'], 'image' => 'event-fes-music',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 120, 'quantity' => 160, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 250, 'quantity' => 40, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Casablanca Street Food Festival',
                'description' => 'Tagines, grilled sardines, msemen and fresh juices from Casablanca\'s best street vendors, with live cooking demos all weekend.',
                'city' => 'Casablanca', 'address' => 'Ain Diab Corniche, Casablanca',
                'date' => now()->addDays(28)->setTime(12, 0), 'duration' => 360, 'capacity' => 500,
                'categories' => ['food', 'festival'], 'image' => 'event-casablanca-food',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 80, 'quantity' => 400, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 180, 'quantity' => 100, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Chefchaouen Blue Medina Photography Walk',
                'description' => 'Chase the morning light through the blue alleys of Chefchaouen with a local photographer: composition tips, hidden corners and mint tea breaks.',
                'city' => 'Chefchaouen', 'address' => 'Plaza Uta el-Hammam, Chefchaouen',
                'date' => now()->addDays(35)->setTime(9, 0), 'duration' => 240, 'capacity' => 25,
                'categories' => ['art', 'culture'], 'image' => 'event-chefchaouen',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 200, 'quantity' => 20, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 350, 'quantity' => 5, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Essaouira Atlantic Surf and Music Weekend',
                'description' => 'Surf lessons on Essaouira beach by day, Gnawa and reggae sessions by the ramparts at night. Boards and wetsuits included.',
                'city' => 'Essaouira', 'address' => 'Essaouira Beach, Boulevard Mohammed V',
                'date' => now()->addDays(42)->setTime(10, 0), 'duration' => 480, 'capacity' => 120,
                'categories' => ['nature', 'music'], 'image' => 'event-essaouira-surf',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 250, 'quantity' => 90, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 450, 'quantity' => 30, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Agadir Amazigh Culture Festival',
                'description' => 'Amazigh music, dance, crafts and cuisine celebrating the heritage of the Souss region, on the Agadir seafront.',
                'city' => 'Agadir', 'address' => 'Agadir Corniche, Agadir',
                'date' => now()->addDays(49)->setTime(16, 0), 'duration' => 300, 'capacity' => 600,
                'categories' => ['culture', 'festival'], 'image' => 'event-agadir-amazigh',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 60, 'quantity' => 500, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 150, 'quantity' => 100, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Rabat Contemporary Art Night',
                'description' => 'A late opening at the Mohammed VI Museum of Modern and Contemporary Art with guided tours and talks by Moroccan artists.',
                'city' => 'Rabat', 'address' => 'Mohammed VI Museum, Avenue Moulay Hassan, Rabat',
                'date' => now()->addDays(56)->setTime(18, 0), 'duration' => 180, 'capacity' => 150,
                'categories' => ['art', 'culture'], 'image' => 'event-rabat-art',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 90, 'quantity' => 120, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 200, 'quantity' => 30, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'High Atlas Hiking Day',
                'description' => 'A full day hiking from Imlil through Berber villages and walnut groves in the High Atlas, with a traditional lunch in a mountain gîte.',
                'city' => 'Marrakech', 'address' => 'Imlil, High Atlas (departure from Marrakech)',
                'date' => now()->addDays(63)->setTime(8, 0), 'duration' => 540, 'capacity' => 30,
                'categories' => ['nature'], 'image' => 'event-atlas-hiking',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 300, 'quantity' => 24, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 500, 'quantity' => 6, 'service_fee' => 5],
                ],
            ],
            [
                'title' => 'Volubilis Sunset History Tour',
                'description' => 'Walk the Roman streets of Volubilis at golden hour with an archaeologist guide, ending with mint tea overlooking the Zerhoun plain.',
                'city' => 'Meknes', 'address' => 'Volubilis, near Moulay Idriss Zerhoun',
                'date' => now()->addDays(70)->setTime(17, 0), 'duration' => 150, 'capacity' => 50,
                'categories' => ['history', 'culture'], 'image' => 'event-volubilis-sunset',
                'tickets' => [
                    ['name' => 'Standard', 'price' => 120, 'quantity' => 40, 'service_fee' => 5],
                    ['name' => 'VIP', 'price' => 220, 'quantity' => 10, 'service_fee' => 5],
                ],
            ],
        ];
    }
}
