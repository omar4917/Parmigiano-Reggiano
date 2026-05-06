<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Review;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@parmesanopasta.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Demo customers
        $customers = [];
        $customerData = [
            ['Marco Rossi', 'marco@example.com'],
            ['Sofia Bianchi', 'sofia@example.com'],
            ['Luca Ferrari', 'luca@example.com'],
            ['Giulia Colombo', 'giulia@example.com'],
            ['Alessandro Romano', 'alessandro@example.com'],
        ];
        foreach ($customerData as $c) {
            $customers[] = User::create([
                'name' => $c[0],
                'email' => $c[1],
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]);
        }

        // Categories
        $categories = [];
        $catData = [
            ['Classic Pasta', 'classic-pasta', 'Traditional Italian pasta dishes made with time-honored recipes', 1],
            ['Seafood Pasta', 'seafood-pasta', 'Fresh catch of the day meets perfectly cooked al dente pasta', 2],
            ['Risotto', 'risotto', 'Creamy Arborio rice dishes slow-cooked to perfection', 3],
            ['Wood-Fired Pizza', 'wood-fired-pizza', 'Authentic Neapolitan pizzas from our 900°F wood-fire oven', 4],
            ['Antipasti', 'antipasti', 'Curated starters and appetizers to begin your Italian journey', 5],
            ['Insalata', 'insalata', 'Fresh garden salads with house-made dressings', 6],
            ['Dolci', 'dolci', 'Irresistible Italian desserts handcrafted daily', 7],
            ['Bevande', 'bevande', 'Fine wines, craft cocktails, and Italian beverages', 8],
        ];
        foreach ($catData as $c) {
            $categories[$c[1]] = Category::create([
                'name' => $c[0],
                'slug' => $c[1],
                'description' => $c[2],
                'sort_order' => $c[3],
                'is_active' => true,
            ]);
        }

        // Menu Items with real recipes
        $items = [
            // Classic Pasta (8 items)
            [
                'classic-pasta',
                'Spaghetti Carbonara',
                'Silky spaghetti tossed with crispy guanciale, pecorino romano, eggs, and black pepper — the authentic Roman way.',
                18.99,
                null,
                true,
                false,
                1,
                'https://images.unsplash.com/photo-1612874742237-6526221588e7?w=600'
            ],
            [
                'classic-pasta',
                'Fettuccine Alfredo',
                'Rich and velvety fettuccine coated in a luscious parmesan cream sauce with a touch of nutmeg.',
                17.50,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1645112411341-6c4fd023714a?w=600'
            ],
            [
                'classic-pasta',
                'Penne all\'Arrabbiata',
                'Al dente penne in a fiery tomato sauce with garlic, red chili flakes, and fresh basil.',
                15.99,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600'
            ],
            [
                'classic-pasta',
                'Tagliatelle Bolognese',
                'Slow-simmered ragù of beef, pork, San Marzano tomatoes, and red wine over fresh egg tagliatelle.',
                19.50,
                null,
                true,
                true,
                4,
                'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=600'
            ],
            [
                'classic-pasta',
                'Rigatoni alla Norma',
                'Rigatoni with roasted eggplant, San Marzano sauce, ricotta salata, and fresh basil — a Sicilian masterpiece.',
                16.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1546549032-9571cd6b27df?w=600'
            ],
            [
                'classic-pasta',
                'Cacio e Pepe',
                'The quintessential Roman pasta: tonnarelli with pecorino romano and cracked black pepper in a creamy emulsion.',
                16.50,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1673442632516-3cfee8b60f71?w=600'
            ],
            [
                'classic-pasta',
                'Pappardelle al Ragu',
                'Wide ribbon pasta with slow-braised short rib ragu, Parmigiano-Reggiano, and fresh herbs.',
                22.99,
                null,
                true,
                false,
                7,
                'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=600'
            ],
            [
                'classic-pasta',
                'Orecchiette con Broccoli Rabe',
                'Little ear pasta with sautéed broccoli rabe, garlic, anchovies, chili, and toasted breadcrumbs.',
                17.99,
                null,
                true,
                false,
                8,
                'https://images.unsplash.com/photo-1473093295043-cdd812d0e601?w=600'
            ],

            // Seafood Pasta (7 items)
            [
                'seafood-pasta',
                'Linguine alle Vongole',
                'Linguine with fresh littleneck clams, white wine, garlic, parsley, and a touch of chili.',
                24.99,
                null,
                true,
                true,
                1,
                'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600'
            ],
            [
                'seafood-pasta',
                'Spaghetti ai Frutti di Mare',
                'A medley of shrimp, mussels, calamari, and clams over spaghetti in a light tomato broth.',
                26.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1555949258-eb67b1ef0ceb?w=600'
            ],
            [
                'seafood-pasta',
                'Lobster Ravioli',
                'Handmade ravioli stuffed with fresh Maine lobster in a saffron cream sauce with micro herbs.',
                32.99,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1587740908075-9e245070dfaa?w=600'
            ],
            [
                'seafood-pasta',
                'Penne al Salmone',
                'Penne with smoked salmon, vodka cream sauce, capers, and fresh dill.',
                23.50,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1611270629569-8b357cb88da9?w=600'
            ],
            [
                'seafood-pasta',
                'Squid Ink Linguine',
                'Dramatic black linguine with calamari, cherry tomatoes, white wine, and garlic.',
                25.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=600'
            ],
            [
                'seafood-pasta',
                'Garlic Shrimp Scampi',
                'Jumbo shrimp sautéed in garlic butter, white wine, lemon, and served over angel hair pasta.',
                27.99,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1633504581786-316c8002b1b9?w=600'
            ],
            [
                'seafood-pasta',
                'Crab Fettuccine',
                'Fresh Dungeness crab tossed with fettuccine in a light lemon butter sauce with chives.',
                29.99,
                null,
                true,
                false,
                7,
                'https://images.unsplash.com/photo-1645112411341-6c4fd023714a?w=600'
            ],

            // Risotto (6 items)
            [
                'risotto',
                'Risotto ai Funghi Porcini',
                'Creamy Arborio rice with wild porcini mushrooms, truffle oil, and aged Parmigiano.',
                23.99,
                null,
                true,
                true,
                1,
                'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=600'
            ],
            [
                'risotto',
                'Risotto alla Milanese',
                'Classic saffron-infused risotto with bone marrow and Parmigiano — the pride of Milan.',
                21.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1633504581786-316c8002b1b9?w=600'
            ],
            [
                'risotto',
                'Lobster Risotto',
                'Luxurious risotto with fresh lobster, asparagus tips, and a splash of Prosecco.',
                34.99,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=600'
            ],
            [
                'risotto',
                'Risotto al Limone',
                'Light and refreshing lemon risotto with mascarpone, lemon zest, and micro basil.',
                19.50,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=600'
            ],
            [
                'risotto',
                'Butternut Squash Risotto',
                'Sweet roasted butternut squash risotto with sage brown butter and amaretti crumble.',
                20.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1476124369491-e7addf5db371?w=600'
            ],
            [
                'risotto',
                'Risotto Nero',
                'Squid ink risotto with tender calamari, cherry tomatoes, and garlic aioli.',
                24.50,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1534422298391-e4f8c172dddb?w=600'
            ],

            // Wood-Fired Pizza (7 items)
            [
                'wood-fired-pizza',
                'Margherita DOC',
                'San Marzano tomatoes, fresh mozzarella di bufala, basil, and extra virgin olive oil.',
                16.99,
                null,
                true,
                true,
                1,
                'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600'
            ],
            [
                'wood-fired-pizza',
                'Diavola',
                'Spicy salami, mozzarella, Calabrian chili, and honey drizzle on a charred crust.',
                18.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=600'
            ],
            [
                'wood-fired-pizza',
                'Quattro Formaggi',
                'Four cheese pizza with mozzarella, gorgonzola, fontina, and Parmigiano-Reggiano.',
                19.50,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=600'
            ],
            [
                'wood-fired-pizza',
                'Prosciutto e Rucola',
                'Prosciutto di Parma, arugula, shaved Parmigiano, lemon vinaigrette on a thin crust.',
                20.99,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600'
            ],
            [
                'wood-fired-pizza',
                'Tartufo',
                'Black truffle cream, wild mushrooms, fontina, and fresh thyme — pure luxury.',
                24.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600'
            ],
            [
                'wood-fired-pizza',
                'Marinara',
                'The original: San Marzano tomatoes, garlic, oregano, and olive oil — no cheese!',
                13.99,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=600'
            ],
            [
                'wood-fired-pizza',
                'Capricciosa',
                'Artichoke hearts, olives, ham, mushrooms, and mozzarella on a crispy base.',
                19.99,
                null,
                true,
                false,
                7,
                'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=600'
            ],

            // Antipasti (7 items)
            [
                'antipasti',
                'Bruschetta al Pomodoro',
                'Grilled ciabatta topped with vine-ripened tomatoes, fresh basil, garlic, and aged balsamic.',
                12.99,
                null,
                true,
                false,
                1,
                'https://images.unsplash.com/photo-1572695157366-5e585ab2b69f?w=600'
            ],
            [
                'antipasti',
                'Burrata con Prosciutto',
                'Creamy burrata cheese with prosciutto di Parma, roasted figs, arugula, and truffle honey.',
                18.99,
                null,
                true,
                true,
                2,
                'https://images.unsplash.com/photo-1608897013039-887f21d8c804?w=600'
            ],
            [
                'antipasti',
                'Calamari Fritti',
                'Crispy fried calamari rings with marinara sauce and lemon aioli.',
                14.99,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=600'
            ],
            [
                'antipasti',
                'Carpaccio di Manzo',
                'Paper-thin beef tenderloin with arugula, capers, shaved Parmigiano, and lemon oil.',
                17.99,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1544025162-d76694265947?w=600'
            ],
            [
                'antipasti',
                'Antipasto Misto',
                'A curated board of cured meats, artisan cheeses, olives, roasted peppers, and grissini.',
                22.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1626200419199-391ae4be7a41?w=600'
            ],
            [
                'antipasti',
                'Arancini',
                'Golden-fried risotto balls stuffed with mozzarella and peas, served with marinara.',
                13.50,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1595295333158-4742f28fbd85?w=600'
            ],
            [
                'antipasti',
                'Polpette al Sugo',
                'Grandma\'s meatballs in slow-simmered San Marzano tomato sauce with ricotta.',
                15.99,
                null,
                true,
                false,
                7,
                'https://images.unsplash.com/photo-1529042410759-befb1204b468?w=600'
            ],

            // Insalata (4 items)
            [
                'insalata',
                'Caesar Italiana',
                'Romaine hearts, house-made Caesar dressing, anchovy croutons, and shaved Parmigiano.',
                13.99,
                null,
                true,
                false,
                1,
                'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?w=600'
            ],
            [
                'insalata',
                'Caprese Salad',
                'Buffalo mozzarella, heirloom tomatoes, fresh basil, and 25-year aged balsamic reduction.',
                15.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1608032077018-c9aad9565d29?w=600'
            ],
            [
                'insalata',
                'Insalata di Rucola',
                'Wild arugula with shaved fennel, blood orange, pistachios, and citrus vinaigrette.',
                14.50,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=600'
            ],
            [
                'insalata',
                'Panzanella',
                'Tuscan bread salad with heirloom tomatoes, cucumber, red onion, and basil vinaigrette.',
                14.99,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=600'
            ],

            // Dolci (6 items)
            [
                'dolci',
                'Tiramisu Classico',
                'Layers of espresso-soaked ladyfingers, mascarpone cream, and cocoa — our signature dessert.',
                12.99,
                null,
                true,
                true,
                1,
                'https://images.unsplash.com/photo-1571877227200-a0d98ea607e9?w=600'
            ],
            [
                'dolci',
                'Panna Cotta',
                'Silky vanilla bean panna cotta with seasonal berry compote and fresh mint.',
                10.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1488477181946-6428a0291777?w=600'
            ],
            [
                'dolci',
                'Cannoli Siciliani',
                'Crispy fried pastry shells filled with sweet ricotta, chocolate chips, and candied orange.',
                11.50,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1551024506-0bccd828d307?w=600'
            ],
            [
                'dolci',
                'Affogato al Caffè',
                'Double espresso poured over a scoop of vanilla gelato with amaretti biscuit.',
                9.99,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1517578239113-b03992dcdd25?w=600'
            ],
            [
                'dolci',
                'Torta al Cioccolato',
                'Flourless dark chocolate cake with hazelnut praline, whipped cream, and gold leaf.',
                13.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=600'
            ],
            [
                'dolci',
                'Gelato Trio',
                'Three scoops of our house-made gelato: pistachio, stracciatella, and limone.',
                10.50,
                null,
                true,
                false,
                6,
                'https://images.unsplash.com/photo-1567206563064-6f60f40a2b57?w=600'
            ],

            // Bevande (5 items)
            [
                'bevande',
                'Aperol Spritz',
                'Aperol, Prosecco, and soda water — the iconic Italian aperitivo.',
                14.99,
                null,
                true,
                false,
                1,
                'https://images.unsplash.com/photo-1560512823-829485b8bf24?w=600'
            ],
            [
                'bevande',
                'Negroni Classico',
                'Gin, Campari, and sweet vermouth stirred to perfection.',
                15.99,
                null,
                true,
                false,
                2,
                'https://images.unsplash.com/photo-1551538827-9c037cb4f32a?w=600'
            ],
            [
                'bevande',
                'Limoncello Spritz',
                'Refreshing limoncello, Prosecco, and sparkling water over ice.',
                13.99,
                null,
                true,
                false,
                3,
                'https://images.unsplash.com/photo-1560512823-829485b8bf24?w=600'
            ],
            [
                'bevande',
                'Italian Espresso',
                'Single or double shot of our house-roasted Lavazza blend.',
                4.50,
                null,
                true,
                false,
                4,
                'https://images.unsplash.com/photo-1510707577719-ae7c14805e3a?w=600'
            ],
            [
                'bevande',
                'San Pellegrino',
                'Sparkling natural mineral water from the Italian Alps.',
                5.99,
                null,
                true,
                false,
                5,
                'https://images.unsplash.com/photo-1560512823-829485b8bf24?w=600'
            ],
        ];

        foreach ($items as $item) {
            MenuItem::create([
                'category_id' => $categories[$item[0]]->id,
                'name' => $item[1],
                'description' => $item[2],
                'price' => $item[3],
                'discount_price' => $item[4],
                'is_available' => $item[5],
                'is_special' => $item[6],
                'sort_order' => $item[7],
                'photo_path' => $item[8],
            ]);
        }

        // Reviews
        $reviewData = [
            [1, 'Absolutely phenomenal! The Carbonara here is the best I\'ve had outside of Rome. Authentic, creamy, and perfectly seasoned.', 5],
            [2, 'The ambiance is stunning — feels like dining in a Tuscan villa. The Lobster Ravioli was divine!', 5],
            [3, 'Incredible wood-fired pizza! The Margherita DOC transported me straight to Naples. The crust was perfectly charred.', 5],
            [4, 'The Risotto ai Funghi Porcini was out of this world. So rich and earthy. Will definitely come back for more!', 4],
            [5, 'Best Italian restaurant in the city, hands down. The Tiramisu alone is worth the trip. Every dish is a masterpiece.', 5],
        ];

        foreach ($reviewData as $r) {
            Review::create([
                'user_id' => $customers[$r[0] - 1]->id,
                'menu_item_id' => rand(1, 50),
                'rating' => $r[2],
                'comment' => $r[1],
                'is_approved' => true,
            ]);
        }

        // Settings
        $settings = [
            ['restaurant_name', 'Parmesano Pasta'],
            ['restaurant_email', 'info@parmesanopasta.com'],
            ['restaurant_phone', '(212) 555-PASTA'],
            ['restaurant_address', '247 Mulberry Street, Little Italy, New York, NY 10012'],
            ['tax_rate', '8.875'],
            ['delivery_fee', '5.00'],
            ['min_order', '25.00'],
            ['currency', 'USD'],
        ];

        foreach ($settings as $s) {
            Setting::create(['key' => $s[0], 'value' => $s[1]]);
        }
    }
}
