@extends('layouts.app')
@section('title', $item->name . ' — Parmesano Pasta')

@section('content')
    <div class="pp-page-header">
        <h1>{{ $item->name }}</h1>
        <p>{{ $item->category->name ?? '' }}</p>
        <div class="pp-breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('menu') }}">Menu</a>
            <span>/ {{ $item->name }}</span>
        </div>
    </div>

    @php
        // Real recipe data per item name
        $recipes = [
            'Spaghetti Carbonara' => [
                'prep_time' => '10 min',
                'cook_time' => '20 min',
                'servings' => '2',
                'difficulty' => 'Medium',
                'origin' => 'Rome, Lazio',
                'description' => 'The authentic Roman Carbonara uses NO cream — only eggs, Pecorino Romano, guanciale, and black pepper. The magic is in the emulsification of egg and cheese with the pasta cooking water to create a silky sauce.',
                'ingredients' => [
                    '400g spaghetti (thick)',
                    '200g guanciale (cured pork cheek), diced',
                    '4 large egg yolks + 1 whole egg',
                    '100g Pecorino Romano, freshly grated',
                    '50g Parmigiano-Reggiano, freshly grated',
                    '2 tsp freshly cracked black pepper',
                    'Salt for pasta water',
                ],
                'instructions' => [
                    'Bring a large pot of salted water to boil — use less salt than usual since Pecorino is very salty.',
                    'Cook guanciale in a cold pan over medium heat. Render the fat slowly until crispy (about 8-10 min). Remove from heat and set aside with the rendered fat.',
                    'Whisk together egg yolks, whole egg, Pecorino, Parmigiano, and black pepper in a bowl until smooth.',
                    'Cook spaghetti 1 minute less than package directions (it will finish in the pan).',
                    'Reserve 1 cup of pasta cooking water before draining. This starchy water is key!',
                    'Add drained pasta to the guanciale pan. Turn heat to low. Toss well to coat in fat.',
                    'Remove pan from heat completely. Add egg mixture and toss vigorously, adding pasta water a splash at a time until you have a creamy, glossy sauce that coats every strand.',
                    'Serve immediately in warm bowls, topped with more Pecorino and cracked black pepper.',
                ],
                'chef_tips' => ['Never add cream — that\'s not Carbonara!', 'The pan must be OFF heat when you add the eggs or they will scramble.', 'Guanciale is traditional; pancetta is a substitute if unavailable.'],
            ],
            'Fettuccine Alfredo' => [
                'prep_time' => '5 min',
                'cook_time' => '15 min',
                'servings' => '2',
                'difficulty' => 'Easy',
                'origin' => 'Rome, Lazio',
                'description' => 'The original Roman Alfredo is simply pasta, butter, and Parmigiano-Reggiano — no cream required. Chef Alfredo di Lelio created this dish in 1914 for his wife after childbirth. The secret is high-quality ingredients and the right technique.',
                'ingredients' => [
                    '400g fresh fettuccine (or 300g dried)',
                    '150g unsalted butter, very cold, cubed',
                    '200g Parmigiano-Reggiano, freshly grated (and more for the table)',
                    'Pinch of freshly grated nutmeg',
                    'Salt and white pepper to taste',
                ],
                'instructions' => [
                    'Cook fettuccine in well-salted boiling water until just al dente.',
                    'Meanwhile, melt half the cold butter in a warm (not hot) pan.',
                    'Reserve 1 cup of pasta water before draining.',
                    'Add pasta to the butter pan. Remove from heat.',
                    'Add remaining cold butter cubes and half the Parmigiano. Toss vigorously.',
                    'Add pasta water a tablespoon at a time to achieve a silky, emulsified sauce.',
                    'Season with nutmeg, salt, and white pepper.',
                    'Plate immediately and finish with more freshly grated Parmigiano.',
                ],
                'chef_tips' => ['Use the very best Parmigiano-Reggiano you can find — it makes all the difference.', 'Cold butter creates a better emulsion than room-temperature butter.', 'Serve immediately — Alfredo waits for no one!'],
            ],
            'Tagliatelle Bolognese' => [
                'prep_time' => '20 min',
                'cook_time' => '3 hrs',
                'servings' => '6',
                'difficulty' => 'Medium',
                'origin' => 'Bologna, Emilia-Romagna',
                'description' => 'The official Bolognese ragù registered with the Bologna Chamber of Commerce in 1982. A slow, patient braise of beef, pork, soffritto, and just a touch of milk — the tomato plays a supporting role, not the star.',
                'ingredients' => [
                    '300g ground beef (80% lean)',
                    '150g ground pork',
                    '150g pancetta, finely chopped',
                    '1 onion, finely diced',
                    '2 celery stalks, finely diced',
                    '2 carrots, finely diced',
                    '150ml dry white wine',
                    '300g San Marzano tomatoes, crushed',
                    '150ml whole milk',
                    '100ml beef stock',
                    '400g fresh tagliatelle',
                    '60g butter, freshly grated Parmigiano to serve',
                ],
                'instructions' => [
                    'Render pancetta in a heavy pot over medium heat for 5 minutes.',
                    'Add soffritto vegetables (onion, celery, carrot) and cook 10 minutes until softened.',
                    'Add ground beef and pork. Break up well and cook until no longer pink.',
                    'Pour in white wine. Cook until fully evaporated, about 5 minutes.',
                    'Add crushed tomatoes. Stir and partially cover. Simmer on very low heat for 2 hours, stirring occasionally.',
                    'Add milk and simmer 30 more minutes. The ragù should be very thick.',
                    'Season well. Cook tagliatelle, reserve pasta water, drain.',
                    'Toss tagliatelle with butter and 3-4 ladles of ragù. Add pasta water to loosen.',
                    'Serve with abundant Parmigiano-Reggiano.',
                ],
                'chef_tips' => ['The real Bolognese uses very little tomato — it\'s a meat ragù, not a tomato sauce.', 'The longer you cook it, the better. 3 hours minimum, 5 hours is ideal.', 'Made the day before, it tastes even better.'],
            ],
            'Linguine alle Vongole' => [
                'prep_time' => '30 min',
                'cook_time' => '15 min',
                'servings' => '2',
                'difficulty' => 'Medium',
                'origin' => 'Naples, Campania',
                'description' => 'The Neapolitan classic — linguine with clams in white wine sauce or the "rosso" tomato version. We serve the traditional bianco (white): clean, briny sea flavor with garlic, white wine, and extra virgin olive oil.',
                'ingredients' => [
                    '400g linguine',
                    '1kg fresh littleneck clams, scrubbed and rinsed',
                    '5 garlic cloves, thinly sliced',
                    '150ml dry white wine (Pinot Grigio or Vermentino)',
                    '1 fresh red chili, sliced (or ½ tsp chili flakes)',
                    '80ml extra virgin olive oil (best quality)',
                    'Large handful of flat-leaf parsley, chopped',
                    'Zest of 1 lemon',
                    'Salt for pasta water',
                ],
                'instructions' => [
                    'Soak clams in cold salted water for 30 minutes to purge sand. Drain and rinse.',
                    'Cook linguine in well-salted water until 3 minutes short of al dente.',
                    'In a wide pan, heat olive oil over medium. Add garlic and chili — let sizzle 1 minute without browning.',
                    'Add clams and wine. Cover and cook 2-3 minutes until clams open. Discard any that don\'t open.',
                    'Remove half the clams from shells and return to sauce. Keep remaining in shell for presentation.',
                    'Add linguine to the clam pan with 1 cup pasta water. Toss vigorously for 2 minutes over high heat.',
                    'Remove from heat. Add parsley, lemon zest, and a generous glug of olive oil.',
                    'Taste — the brine from the clams usually provides enough salt.',
                    'Plate immediately in warm bowls with the shell-on clams on top.',
                ],
                'chef_tips' => ['Never use pre-shucked clams in brine — always fresh, live clams.', 'If a clam doesn\'t open after cooking, throw it away — it was dead before cooking.', 'No cheese with seafood pasta — it\'s an Italian cardinal rule!'],
            ],
            'Risotto ai Funghi Porcini' => [
                'prep_time' => '15 min',
                'cook_time' => '30 min',
                'servings' => '2',
                'difficulty' => 'Medium-Hard',
                'origin' => 'Tuscany / Northern Italy',
                'description' => 'The king of risottos. Dried porcini provide an incomparably deep, woodsy umami that elevates Arborio rice to something almost magical. Finished with truffle oil and aged Parmigiano, this is Italian autumn in a bowl.',
                'ingredients' => [
                    '320g Arborio or Carnaroli rice',
                    '30g dried porcini mushrooms',
                    '250g fresh cremini mushrooms, sliced',
                    '1.2L hot chicken or vegetable stock',
                    '1 shallot, finely diced',
                    '2 garlic cloves, minced',
                    '150ml dry white wine',
                    '60g unsalted butter (30g + 30g)',
                    '80g Parmigiano-Reggiano, freshly grated',
                    'White truffle oil, to finish',
                    'Fresh thyme, salt, black pepper',
                ],
                'instructions' => [
                    'Soak dried porcini in 300ml warm water for 20 minutes. Squeeze excess liquid. Finely chop the porcini and strain the soaking liquid through a fine mesh — this is liquid gold!',
                    'Heat 30g butter in a heavy-bottomed pot. Sauté shallot until translucent (3 min). Add garlic, 1 minute more.',
                    'Add fresh mushrooms. Cook 5 minutes until browned. Add reconstituted porcini. Season.',
                    'Add rice. Toast 2 minutes, stirring, until grains look translucent at the edges.',
                    'Add white wine. Stir until fully absorbed.',
                    'Add the strained porcini soaking liquid. Stir until absorbed.',
                    'Add hot stock one ladleful at a time, stirring constantly and waiting until each addition is absorbed before adding the next. This takes 18-20 minutes.',
                    'When rice is al dente (firm but cooked), remove from heat.',
                    'Stir in remaining 30g cold butter and Parmigiano vigorously (the "mantecatura"). The risotto should flow like lava.',
                    'Plate immediately. Finish with a few drops of truffle oil and fresh thyme.',
                ],
                'chef_tips' => ['Carnaroli rice is more forgiving than Arborio and gives a creamier result.', 'The porcini soaking water is more flavorful than stock — don\'t waste it!', 'Risotto waits for no one — never let it sit in the pot.'],
            ],
            'Margherita DOC' => [
                'prep_time' => '30 min + 24hr rest',
                'cook_time' => '90 sec',
                'servings' => '1 pizza',
                'difficulty' => 'Hard',
                'origin' => 'Naples, Campania',
                'description' => 'The Vera Pizza Napoletana. Created in 1889 for Queen Margherita of Savoy — tomato (red), mozzarella (white), basil (green): the colors of Italy. The dough must rest 24 hours. The oven must be over 430°C. No shortcuts.',
                'ingredients' => [
                    'Dough: 500g "00" flour, 325ml cold water, 10g salt, 0.3g instant yeast',
                    '100g San Marzano DOP tomatoes, hand-crushed',
                    '150g fresh fior di latte mozzarella (or buffalo mozzarella)',
                    '8-10 fresh basil leaves',
                    '2 tbsp extra virgin olive oil (DOP)',
                    'Freshly ground black pepper',
                ],
                'instructions' => [
                    'DOUGH (24hrs before): Dissolve yeast in cold water. Mix into flour gradually. Add salt when half mixed. Knead 15-20 minutes until smooth.',
                    'Cover with plastic wrap. Bulk ferment at room temp for 2 hours, then refrigerate for 22 hours.',
                    'NEXT DAY: Divide dough into 250g balls. Cover and rest at room temperature for 4 hours.',
                    'Preheat oven to maximum temperature (250°C home oven) with a baking stone or steel inside for 1 hour.',
                    'Stretch dough by hand (never a rolling pin) into 30cm circle, leaving a thick crust edge.',
                    'Spread crushed San Marzano tomatoes, season with a pinch of salt. Drizzle with olive oil.',
                    'Place in oven. After 4 minutes, add torn mozzarella. Bake 3-4 more minutes until crust is charred in spots.',
                    'Remove. Immediately add fresh basil, another drizzle of olive oil and a twist of pepper.',
                    'Serve instantly — Neapolitan pizza is eaten fresh from the oven!',
                ],
                'chef_tips' => ['Never use a rolling pin — it destroys the air bubbles in the dough.', 'If your oven doesn\'t go over 250°C, use a broiler for the last 2 minutes.', 'Buffalo mozzarella contains more water — add it in the last 2 minutes to prevent sogginess.'],
            ],
            'Tiramisu Classico' => [
                'prep_time' => '30 min',
                'cook_time' => '0 (no bake)',
                'servings' => '8',
                'difficulty' => 'Easy',
                'origin' => 'Treviso, Veneto',
                'description' => 'The iconic Italian dessert — "tirami sù" literally means "pick me up." Created in the 1960s in Treviso, our version follows Chef Sofia\'s grandmother\'s recipe: no gelatin, no raw egg anxiety (we use pasteurized yolks), just pure espresso-soaked heaven.',
                'ingredients' => [
                    '6 egg yolks (pasteurized)',
                    '150g white sugar',
                    '500g mascarpone cheese, room temperature',
                    '300ml heavy cream',
                    '300ml strong espresso, cooled',
                    '60ml Marsala wine or rum (optional)',
                    '300g Savoiardi (ladyfinger biscuits)',
                    '20g good-quality cocoa powder for dusting',
                ],
                'instructions' => [
                    'Whisk egg yolks and sugar together until pale, thick, and ribbon-like (about 5 minutes with electric mixer).',
                    'Add mascarpone to the egg mixture. Fold gently until smooth and creamy.',
                    'In a separate bowl, whip heavy cream to stiff peaks.',
                    'Fold whipped cream into the mascarpone mixture in three additions. Be gentle — you want to keep it airy.',
                    'Mix cooled espresso with Marsala (if using) in a shallow bowl.',
                    'Quickly dip each ladyfinger into the espresso (1-2 seconds per side — don\'t soak too long or they\'ll go mushy).',
                    'Layer soaked ladyfingers in a 23x33cm baking dish.',
                    'Spread half the mascarpone cream over the ladyfingers.',
                    'Add a second layer of soaked ladyfingers.',
                    'Top with the remaining mascarpone cream. Smooth with a spatula.',
                    'Refrigerate at least 4 hours, preferably overnight.',
                    'Just before serving, dust generously with cocoa powder through a fine sieve.',
                ],
                'chef_tips' => ['The best Tiramisu is made one day ahead — it gets better overnight.', 'Use real mascarpone — no substitutions.', 'The espresso must be completely cool before dipping or it will melt the cream.'],
            ],
            'Burrata con Prosciutto' => [
                'prep_time' => '10 min',
                'cook_time' => '0',
                'servings' => '2',
                'difficulty' => 'Easy',
                'origin' => 'Puglia / Parma',
                'description' => 'A masterclass in letting great ingredients speak for themselves. Fresh burrata from Puglia, prosciutto di Parma aged for 24 months, roasted figs, and truffle honey — this antipasto requires almost no cooking but maximum ingredient quality.',
                'ingredients' => [
                    '2 balls fresh burrata (125g each)',
                    '80g Prosciutto di Parma DOP (very thinly sliced)',
                    '4 fresh or roasted figs, halved',
                    'Handful wild arugula',
                    '2 tbsp truffle honey (or good local honey)',
                    '2 tbsp extra virgin olive oil',
                    'Flor de sal or Maldon sea salt flakes',
                    'Freshly cracked black pepper',
                    '2 slices grilled sourdough',
                ],
                'instructions' => [
                    'If using fresh figs: halve and season with a tiny pinch of salt. If using roasted: halve, drizzle with honey, and roast at 200°C for 10 minutes.',
                    'Arrange arugula on two plates.',
                    'Place burrata in the center of each plate. Using a knife, gently cut/tear it open to reveal the creamy interior.',
                    'Drape prosciutto slices artfully around the burrata.',
                    'Place fig halves on and around the plate.',
                    'Drizzle the truffle honey over everything.',
                    'Finish with extra virgin olive oil, a pinch of Maldon salt, and torn black pepper.',
                    'Serve immediately with grilled sourdough on the side.',
                ],
                'chef_tips' => ['Burrata must be served at room temperature — take it out 30 min before serving.', 'The freshest burrata has a clean, milky taste. If it smells sour, it\'s past its prime.', 'Don\'t overdress — each component should be tasted separately.'],
            ],
        ];

        // Find the recipe data by item name (exact match first, then partial)
        $recipe = null;
        foreach ($recipes as $name => $data) {
            if (strtolower($item->name) === strtolower($name)) {
                $recipe = $data;
                break;
            }
        }
        // If no exact match, provide a generic authentic Italian recipe structure
        if (!$recipe) {
            $recipe = [
                'prep_time' => '15 min',
                'cook_time' => '25 min',
                'servings' => '2-4',
                'difficulty' => 'Medium',
                'origin' => 'Italy',
                'description' => $item->description,
                'ingredients' => [
                    'Artisan Italian pasta or base — 400g',
                    'Extra virgin olive oil — 3 tbsp',
                    'Garlic cloves — 3, minced',
                    'San Marzano DOP tomatoes — 400g',
                    'Fresh basil — large handful',
                    'Parmigiano-Reggiano DOP — 80g, freshly grated',
                    'Sea salt and freshly cracked black pepper',
                    'Chef\'s seasonal selection of finest imported Italian ingredients',
                ],
                'instructions' => [
                    'Select only the freshest, highest-quality Italian DOP-certified ingredients.',
                    'Begin with your aromatic base of extra virgin olive oil and garlic over medium heat.',
                    'Build the sauce slowly, allowing flavors to develop with patience and care.',
                    'Cook your pasta to strict al dente following the Italian way: firm to the bite.',
                    'Reserve pasta cooking water — this starchy liquid is essential for sauce emulsification.',
                    'Marry the pasta with the sauce in the pan, adding pasta water for the perfect silky consistency.',
                    'Finish with the finest Parmigiano-Reggiano, a drizzle of cold-pressed olive oil, and fresh herb.',
                    'Serve immediately with warmth and love — as every Italian meal should be.',
                ],
                'chef_tips' => [
                    'Always use freshly grated cheese — pre-grated cheese won\'t melt properly.',
                    'Taste and adjust seasoning at every stage.',
                    'Cook pasta in generously salted water — it should taste like the sea.',
                ],
            ];
        }
    @endphp

    <section class="pp-section" style="background: var(--pp-warm);">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-md-6 mb-4" data-aos="fade-right">
                    <div class="pp-item-img">
                        @if($item->photo_path && str_starts_with($item->photo_path, 'http'))
                            <img src="{{ $item->photo_path }}" alt="{{ $item->name }}">
                        @elseif($item->photo_path)
                            <img src="{{ asset('storage/' . $item->photo_path) }}" alt="{{ $item->name }}">
                        @else
                            <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=700" alt="{{ $item->name }}">
                        @endif
                    </div>

                    <!-- Quick Info Cards -->
                    <div class="row mt-3">
                        <div class="col-3 text-center">
                            <div
                                style="background:white; border-radius:10px; padding:15px 10px; border:1px solid var(--pp-border);">
                                <div style="font-size:22px;">⏱️</div>
                                <div
                                    style="font-size:11px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                                    Prep</div>
                                <div style="font-size:13px; font-weight:700; color:var(--pp-olive);">
                                    {{ $recipe['prep_time'] }}</div>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div
                                style="background:white; border-radius:10px; padding:15px 10px; border:1px solid var(--pp-border);">
                                <div style="font-size:22px;">🍳</div>
                                <div
                                    style="font-size:11px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                                    Cook</div>
                                <div style="font-size:13px; font-weight:700; color:var(--pp-olive);">
                                    {{ $recipe['cook_time'] }}</div>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div
                                style="background:white; border-radius:10px; padding:15px 10px; border:1px solid var(--pp-border);">
                                <div style="font-size:22px;">👥</div>
                                <div
                                    style="font-size:11px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                                    Serves</div>
                                <div style="font-size:13px; font-weight:700; color:var(--pp-olive);">
                                    {{ $recipe['servings'] }}</div>
                            </div>
                        </div>
                        <div class="col-3 text-center">
                            <div
                                style="background:white; border-radius:10px; padding:15px 10px; border:1px solid var(--pp-border);">
                                <div style="font-size:22px;">📍</div>
                                <div
                                    style="font-size:11px; color:var(--pp-text-light); text-transform:uppercase; letter-spacing:1px; margin-top:4px;">
                                    Origin</div>
                                <div style="font-size:11px; font-weight:700; color:var(--pp-olive);">{{ $recipe['origin'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-left">
                    <span class="pp-eyebrow">{{ $item->category->name ?? 'Italian Cuisine' }}</span>
                    <h1 style="font-size: 38px; margin: 12px 0 8px;">{{ $item->name }}</h1>
                    <div style="display:flex; align-items:center; gap:15px; margin-bottom:20px; flex-wrap:wrap;">
                        <span
                            style="font-family:'Playfair Display',serif; font-size:32px; font-weight:700; color:var(--pp-olive);">${{ number_format($item->price, 2) }}</span>
                        @if($item->is_special)
                            <span
                                style="background: var(--pp-accent); color: white; padding: 5px 14px; border-radius: 4px; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px;">Chef's
                                Special</span>
                        @endif
                        <span
                            style="background: var(--pp-warm); color:var(--pp-text-light); padding: 5px 14px; border-radius: 4px; font-size:12px; border: 1px solid var(--pp-border);">{{ $recipe['difficulty'] }}</span>
                    </div>

                    <p style="font-size: 16px; line-height: 1.8; color: var(--pp-text-light); margin-bottom: 25px;">
                        {{ $recipe['description'] }}</p>

                    <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-cart d-flex gap-3 mb-4"
                        style="gap:15px;">
                        @csrf
                        <input type="hidden" name="menu_item_id" value="{{ $item->id }}">
                        <div
                            style="display:flex; align-items:center; border:2px solid var(--pp-border); border-radius:8px; overflow:hidden;">
                            <button type="button" onclick="changeQty(-1)"
                                style="background:var(--pp-warm); border:none; width:44px; height:52px; font-size:20px; cursor:pointer;">-</button>
                            <input type="number" name="quantity" id="qty" value="1" min="1" max="10"
                                style="width:60px; text-align:center; border:none; height:52px; font-size:18px; font-weight:700;">
                            <button type="button" onclick="changeQty(1)"
                                style="background:var(--pp-warm); border:none; width:44px; height:52px; font-size:20px; cursor:pointer;">+</button>
                        </div>
                        <button type="submit" class="pp-btn-primary" style="padding: 14px 30px;">Add to Cart —
                            ${{ number_format($item->price, 2) }}</button>
                    </form>

                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <span style="font-size:13px; color:var(--pp-text-light);">✓ Available Now</span>
                        <span style="font-size:13px; color:var(--pp-text-light);">• Fresh Made Daily</span>
                        <span style="font-size:13px; color:var(--pp-text-light);">• DOP Ingredients</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- REAL RECIPE SECTION -->
    <section class="pp-section" style="background: white;">
        <div class="container">
            <div class="pp-section-header" data-aos="fade-up">
                <span class="pp-eyebrow">Authentic Recipe</span>
                <h2>How We Make It</h2>
                <div class="pp-divider"></div>
                <p>We believe in transparency. Here is our actual recipe — try it at home and taste the difference that
                    quality ingredients make.</p>
            </div>

            <div class="row">
                <div class="col-md-5 mb-4" data-aos="fade-right">
                    <div class="pp-recipe-section">
                        <h3>🧄 Ingredients</h3>
                        <ul class="pp-ingredient-list">
                            @foreach($recipe['ingredients'] as $ingredient)
                                <li>{{ $ingredient }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>

                <div class="col-md-7 mb-4" data-aos="fade-left">
                    <div class="pp-recipe-section">
                        <h3>📋 Instructions</h3>
                        <div class="pp-instructions">
                            <ol>
                                @foreach($recipe['instructions'] as $step)
                                    <li
                                        style="margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid var(--pp-border);">
                                        {{ $step }}
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>

                    @if(!empty($recipe['chef_tips']))
                        <div class="pp-recipe-section mt-3" style="background: var(--pp-warm); border:none;">
                            <h3 style="color: var(--pp-olive);">💡 Chef's Tips</h3>
                            @foreach($recipe['chef_tips'] as $tip)
                                <div style="display:flex; align-items:flex-start; gap:10px; margin-bottom:10px;">
                                    <span style="color:var(--pp-gold); font-size:18px; flex-shrink:0;">✦</span>
                                    <p style="margin:0; font-size:15px; color:var(--pp-text);">{{ $tip }}</p>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- RELATED ITEMS -->
    @if($relatedItems->count() > 0)
        <section class="pp-section" style="background: var(--pp-cream);">
            <div class="container">
                <div class="pp-section-header">
                    <span class="pp-eyebrow">You Might Also Love</span>
                    <h2>More from {{ $item->category->name ?? 'Our Menu' }}</h2>
                    <div class="pp-divider"></div>
                </div>
                <div class="row">
                    @foreach($relatedItems as $related)
                        <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <div class="pp-menu-card">
                                <div class="pp-menu-card-img">
                                    @if($related->photo_path && str_starts_with($related->photo_path, 'http'))
                                        <img src="{{ $related->photo_path }}" alt="{{ $related->name }}" loading="lazy">
                                    @else
                                        <img src="https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=400"
                                            alt="{{ $related->name }}">
                                    @endif
                                </div>
                                <div class="pp-menu-card-body">
                                    <h5>{{ $related->name }}</h5>
                                    <p>{{ Str::limit($related->description, 60) }}</p>
                                    <div class="pp-menu-card-footer">
                                        <span class="pp-price">${{ number_format($related->price, 2) }}</span>
                                        <div style="display:flex; gap:8px;">
                                            <a href="{{ route('item.show', $related) }}"
                                                style="font-size:12px; color: var(--pp-gold); text-decoration:none; font-weight:600; padding: 8px;">Recipe</a>
                                            <form action="{{ route('cart.add') }}" method="POST" class="ajax-add-cart">
                                                @csrf
                                                <input type="hidden" name="menu_item_id" value="{{ $related->id }}">
                                                <button type="submit" class="pp-add-btn">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
    <script>
        function changeQty(delta) {
            var input = document.getElementById('qty');
            var val = parseInt(input.value) + delta;
            if (val >= 1 && val <= 10) input.value = val;
        }
    </script>
@endpush