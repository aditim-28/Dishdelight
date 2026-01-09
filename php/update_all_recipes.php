<?php
require_once 'config.php';

// Complete recipe data for all 20 recipes with detailed ingredients and instructions
$completeRecipes = [
    1 => [ // Palak Paneer
        'ingredients' => [
            '500g fresh spinach leaves, washed',
            '250g paneer (cottage cheese), cubed',
            '2 large onions, finely chopped',
            '3 medium tomatoes, pureed',
            '2 tbsp ginger-garlic paste',
            '2 green chilies, chopped',
            '1/2 cup heavy cream',
            '2 tbsp ghee or oil',
            '1 tsp cumin seeds',
            '1 tsp garam masala',
            '1/2 tsp turmeric powder',
            '1 tsp coriander powder',
            'Salt to taste',
            'Water as needed'
        ],
        'instructions' => [
            'Blanch spinach in boiling water for 2 minutes, then immediately transfer to ice water. This preserves the bright green color.',
            'Drain the spinach and blend into a smooth puree with green chilies. Set aside.',
            'Heat ghee in a pan, add cumin seeds and let them splutter.',
            'Add chopped onions and sauté until golden brown, about 8-10 minutes.',
            'Add ginger-garlic paste and cook for 2 minutes until raw smell disappears.',
            'Add tomato puree, turmeric, coriander powder, and salt. Cook until oil separates from the mixture.',
            'Add the spinach puree and mix well. Cook for 5-7 minutes on medium heat.',
            'Add cream and garam masala. Mix gently.',
            'In a separate pan, lightly fry paneer cubes until golden (optional).',
            'Add paneer to the spinach gravy and simmer for 2-3 minutes.',
            'Garnish with cream swirl and serve hot with naan or rice.'
        ]
    ],
    2 => [ // Chicken Biryani
        'ingredients' => [
            '1kg chicken, cut into pieces',
            '500g basmati rice, soaked for 30 minutes',
            '1 cup thick yogurt',
            '3 large onions (2 sliced, 1 for paste)',
            '4 tomatoes, chopped',
            '3 tbsp ginger-garlic paste',
            '4-5 green chilies, slit',
            '1/4 cup cooking oil + ghee',
            'Whole spices: 4 bay leaves, 6 cloves, 4 cardamom, 2 cinnamon sticks',
            '2 tsp biryani masala powder',
            '1 tsp red chili powder',
            '1/2 tsp turmeric',
            'Pinch of saffron soaked in 1/4 cup warm milk',
            '1/2 cup mint leaves, chopped',
            '1/2 cup coriander leaves, chopped',
            'Salt to taste'
        ],
        'instructions' => [
            'Marinate chicken with yogurt, half the ginger-garlic paste, turmeric, chili powder, biryani masala, and salt for at least 1 hour.',
            'Boil water in a large pot with whole spices and salt. Add soaked rice and cook until 70% done. Drain and set aside.',
            'Heat oil in a heavy-bottomed pan, fry sliced onions until deep brown and crispy. Remove and set aside half for garnish.',
            'In the same pan, add remaining ginger-garlic paste and cook for 2 minutes.',
            'Add marinated chicken and cook on high heat for 5 minutes, stirring occasionally.',
            'Add tomatoes, green chilies, and half the fried onions. Cook until chicken is 80% done.',
            'Layer the partially cooked rice over the chicken. Sprinkle remaining fried onions, mint, coriander on top.',
            'Drizzle saffron milk and dots of ghee over the rice.',
            'Cover with tight-fitting lid and cook on high for 3 minutes, then reduce to lowest heat for 25 minutes (dum cooking).',
            'Turn off heat and let it rest for 5 minutes.',
            'Gently mix layers with a flat ladle and serve hot with raita.'
        ]
    ],
    3 => [ // Chole Bhature
        'ingredients' => [
            'For Chole: 2 cups dried chickpeas (soaked overnight), 2 onions finely chopped, 3 tomatoes pureed, 2 tbsp ginger-garlic paste, 2 tsp chole masala, 1 tsp cumin seeds, 1 tsp red chili powder, 1/2 tsp turmeric, 2 tea bags, Salt, 3 tbsp oil',
            'For Bhature: 2 cups all-purpose flour, 1/2 cup yogurt, 1 tsp sugar, 1/2 tsp baking powder, 1/4 tsp baking soda, Salt, Water as needed, Oil for deep frying'
        ],
        'instructions' => [
            'Pressure cook soaked chickpeas with tea bags (for color), salt, and water for 6-7 whistles until very soft.',
            'Heat oil, add cumin seeds, then onions. Fry until golden brown.',
            'Add ginger-garlic paste, cook for 2 minutes.',
            'Add tomato puree, chole masala, red chili, turmeric, and salt. Cook until oil separates.',
            'Add cooked chickpeas with some cooking water. Simmer for 15-20 minutes, mashing some chickpeas for thick gravy.',
            'For bhature: Mix flour, yogurt, sugar, baking powder, baking soda, and salt. Knead into soft dough. Rest for 2 hours.',
            'Divide dough into balls, roll into 6-inch circles.',
            'Heat oil for deep frying. Slide bhature and press gently to puff up. Fry until golden.',
            'Serve hot chole with bhature, onions, and pickle.'
        ]
    ],
    4 => [ // Masala Dosa
        'ingredients' => [
            'For Dosa Batter: 1 cup rice, 1/2 cup urad dal, 1/4 tsp fenugreek seeds, Salt',
            'For Potato Filling: 4 large potatoes boiled and mashed, 1 onion chopped, 2 green chilies, 1 tsp mustard seeds, 10 curry leaves, 1/4 tsp turmeric, 2 tbsp oil, Salt',
            'For Serving: Coconut chutney, Sambar'
        ],
        'instructions' => [
            'Soak rice, urad dal, and fenugreek separately for 6 hours.',
            'Grind urad dal to fluffy batter, then grind rice to slightly coarse batter. Mix both.',
            'Add salt and ferment overnight (8-12 hours) until batter rises and has sour smell.',
            'For filling: Heat oil, add mustard seeds, curry leaves. Once they splutter, add onions and chilies.',
            'Add turmeric and mashed potatoes. Mix well, add salt. Cook for 5 minutes.',
            'Heat dosa tawa/griddle, pour ladle of batter in center and spread in circular motion.',
            'Drizzle oil around edges. Cook until bottom is golden and crisp.',
            'Place potato filling in center, fold dosa from sides.',
            'Serve hot with coconut chutney and sambar.'
        ]
    ],
    5 => [ // Rogan Josh
        'ingredients' => [
            '1kg lamb/mutton, cut into pieces',
            '1 cup thick yogurt',
            '3 onions, sliced',
            '2 tbsp ginger-garlic paste',
            'Whole spices: 4 cardamom, 4 cloves, 2 bay leaves, 1-inch cinnamon',
            '2 tsp Kashmiri red chili powder',
            '1 tsp fennel powder',
            '1 tsp ginger powder',
            '1/2 cup oil',
            'Salt to taste',
            'Fresh coriander for garnish'
        ],
        'instructions' => [
            'Marinate lamb with yogurt, half the ginger-garlic paste, and salt for 1 hour.',
            'Heat oil, fry onions until deep brown. Remove half for garnish.',
            'Add whole spices to the oil and sauté for 30 seconds.',
            'Add remaining ginger-garlic paste and cook until raw smell goes.',
            'Add marinated lamb and cook on high heat for 10 minutes.',
            'Add Kashmiri chili powder, fennel powder, ginger powder. Mix well.',
            'Add 2 cups water, bring to boil, then reduce heat.',
            'Cover and simmer for 1.5 hours until meat is tender and oil floats on top.',
            'Stir occasionally and add water if needed.',
            'Garnish with fried onions and coriander. Serve with rice or naan.'
        ]
    ],
    6 => [ // Pani Puri
        'ingredients' => [
            'For Puri: 1 cup semolina, 2 tbsp all-purpose flour, 1/4 tsp baking soda, Water, Oil for frying',
            'For Pani: 1 cup mint leaves, 1/2 cup coriander leaves, 2 green chilies, 1-inch ginger, 2 tbsp tamarind pulp, 1 tsp cumin powder, 1 tsp chaat masala, 1 tsp black salt, Salt, 4 cups chilled water',
            'For Filling: 1 cup boiled chickpeas, 3 potatoes boiled and cubed, Chaat masala, Tamarind chutney'
        ],
        'instructions' => [
            'Mix semolina, flour, baking soda. Add water gradually to make stiff dough. Rest 20 minutes.',
            'Roll dough very thin, cut into small circles.',
            'Deep fry puris on medium-high heat, pressing gently to puff up. Drain on paper.',
            'For pani: Blend mint, coriander, chilies, ginger with little water to smooth paste.',
            'Mix paste with tamarind pulp, cumin, chaat masala, salts in 4 cups chilled water. Adjust seasoning.',
            'Mix chickpeas and potatoes with chaat masala.',
            'To serve: Make hole in puri, fill with potato-chickpea mixture.',
            'Dip in tamarind chutney, then fill with spicy pani.',
            'Eat immediately for maximum crunch!'
        ]
    ],
    7 => [ // Tandoori Chicken
        'ingredients' => [
            '1kg chicken legs and thighs, skinned',
            '1 cup thick yogurt',
            '2 tbsp ginger-garlic paste',
            '2 tbsp lemon juice',
            '2 tbsp tandoori masala powder',
            '1 tsp red chili powder',
            '1 tsp garam masala',
            '1 tsp kasuri methi (dried fenugreek)',
            'Red food color (optional)',
            'Salt to taste',
            'Butter for basting',
            'Onion rings and lemon for serving'
        ],
        'instructions' => [
            'Make deep slashes in chicken pieces for better marination.',
            'First marination: Rub chicken with lemon juice and salt. Rest 15 minutes.',
            'Mix yogurt, ginger-garlic paste, tandoori masala, chili powder, garam masala, kasuri methi, and food color.',
            'Coat chicken thoroughly with this marinade. Refrigerate for 4 hours or overnight.',
            'Preheat oven to 220°C (425°F) or prepare grill.',
            'Place marinated chicken on wire rack with tray underneath to catch drippings.',
            'Bake/grill for 20 minutes, then flip and baste with butter.',
            'Cook for another 15-20 minutes until charred at edges and cooked through.',
            'For smokier flavor, place burning charcoal in bowl on tray, add ghee over it, cover immediately for 5 minutes.',
            'Serve hot with onion rings, lemon wedges, and mint chutney.'
        ]
    ],
    8 => [ // Aloo Gobi
        'ingredients' => [
            '3 large potatoes, cubed',
            '1 medium cauliflower, cut into florets',
            '2 onions, finely chopped',
            '2 tomatoes, chopped',
            '1 tbsp ginger-garlic paste',
            '2 green chilies, slit',
            '1 tsp cumin seeds',
            '1 tsp coriander powder',
            '1/2 tsp turmeric powder',
            '1/2 tsp red chili powder',
            '1 tsp garam masala',
            '3 tbsp oil',
            'Salt to taste',
            'Fresh coriander for garnish'
        ],
        'instructions' => [
            'Heat oil in pan, add cumin seeds. When they crackle, add onions.',
            'Fry onions until golden brown.',
            'Add ginger-garlic paste and green chilies. Sauté for 1 minute.',
            'Add chopped tomatoes, cook until soft and mushy.',
            'Add all dry spices: turmeric, coriander, chili powder, and salt. Mix well.',
            'Add potato cubes, stir to coat with masala. Cook for 5 minutes.',
            'Add cauliflower florets and mix gently.',
            'Cover and cook on low heat for 15-20 minutes, stirring occasionally.',
            'When vegetables are tender, sprinkle garam masala.',
            'Garnish with fresh coriander and serve with roti or paratha.'
        ]
    ],
    9 => [ // BBQ Pulled Pork
        'ingredients' => [
            '2kg pork shoulder/butt',
            'For Rub: 3 tbsp brown sugar, 2 tbsp paprika, 1 tbsp black pepper, 1 tbsp salt, 1 tbsp garlic powder, 1 tbsp onion powder, 1 tsp cayenne',
            '2 cups BBQ sauce',
            '1 cup apple cider vinegar',
            '1/2 cup apple juice',
            'Hamburger buns',
            'Coleslaw for serving'
        ],
        'instructions' => [
            'Mix all rub ingredients together thoroughly.',
            'Pat pork shoulder dry and rub the spice mix all over, massaging it in.',
            'Wrap in plastic and refrigerate overnight for best flavor.',
            'Preheat smoker or oven to 110°C (225°F).',
            'Place pork fat-side up on rack. If using oven, place in roasting pan with 1 cup water.',
            'Smoke/roast for 8-10 hours, maintaining temperature. Meat should reach internal temp of 90°C (195°F).',
            'Every 2 hours, spray with mixture of vinegar and apple juice.',
            'When done, wrap in foil and rest for 30 minutes.',
            'Shred meat using two forks, discarding fat pieces.',
            'Mix shredded pork with BBQ sauce.',
            'Serve on toasted buns with coleslaw.'
        ]
    ],
    10 => [ // Margherita Pizza
        'ingredients' => [
            'For Dough: 2 cups all-purpose flour, 1 tsp instant yeast, 1 tsp sugar, 1 tsp salt, 2 tbsp olive oil, 3/4 cup warm water',
            'For Topping: 1 cup tomato sauce, 250g fresh mozzarella, sliced, Fresh basil leaves, 2 tbsp olive oil, Salt and pepper, Parmesan cheese'
        ],
        'instructions' => [
            'Mix flour, yeast, sugar, and salt in bowl.',
            'Add olive oil and warm water gradually. Knead for 10 minutes until smooth and elastic.',
            'Place in oiled bowl, cover and let rise for 1-2 hours until doubled.',
            'Preheat oven to maximum temperature (250°C/480°F) with pizza stone if available.',
            'Punch down dough, divide into 2 balls for thin crust or keep as one for thick.',
            'Roll or stretch dough into 12-inch circle on floured surface.',
            'Transfer to parchment paper or pizza peel.',
            'Spread tomato sauce leaving 1-inch border.',
            'Arrange mozzarella slices evenly. Drizzle with olive oil, season with salt and pepper.',
            'Bake for 10-12 minutes until crust is golden and cheese is bubbly.',
            'Remove from oven, top with fresh basil leaves and grated parmesan.',
            'Slice and serve immediately.'
        ]
    ],
    11 => [ // Coq au Vin
        'ingredients' => [
            '1.5kg chicken, cut into pieces',
            '200g bacon, diced',
            '300g pearl onions, peeled',
            '300g mushrooms, halved',
            '3 cloves garlic, minced',
            '750ml red wine (Burgundy preferred)',
            '2 cups chicken stock',
            '3 tbsp tomato paste',
            '2 bay leaves',
            '4 sprigs fresh thyme',
            '3 tbsp flour',
            '3 tbsp butter',
            'Salt and pepper',
            'Fresh parsley'
        ],
        'instructions' => [
            'Season chicken with salt and pepper. Dust with 2 tbsp flour.',
            'In large Dutch oven, cook bacon until crispy. Remove and set aside.',
            'Brown chicken pieces in bacon fat in batches. Remove and set aside.',
            'In same pot, add pearl onions and mushrooms. Sauté until golden. Remove.',
            'Add garlic, cook for 30 seconds.',
            'Add tomato paste, stir for 1 minute.',
            'Pour in red wine, scraping up brown bits from bottom.',
            'Add chicken stock, bay leaves, and thyme. Bring to simmer.',
            'Return chicken and bacon to pot. Cover and simmer for 45 minutes.',
            'Add onions and mushrooms back. Simmer 15 more minutes.',
            'Mix remaining 1 tbsp flour with 2 tbsp butter to make paste. Stir into sauce to thicken.',
            'Adjust seasoning. Garnish with parsley. Serve with crusty bread or potatoes.'
        ]
    ],
    12 => [ // Moussaka
        'ingredients' => [
            '3 large eggplants, sliced',
            '500g ground lamb',
            '2 onions, chopped',
            '3 cloves garlic, minced',
            '400g crushed tomatoes',
            '2 tbsp tomato paste',
            '1 tsp cinnamon',
            '1/2 tsp allspice',
            'For Béchamel: 4 tbsp butter, 4 tbsp flour, 3 cups milk, 2 eggs, 1 cup grated parmesan',
            'Olive oil, salt, pepper'
        ],
        'instructions' => [
            'Slice eggplants 1/2 inch thick, salt and let drain 30 minutes. Pat dry.',
            'Brush eggplant with oil, grill or bake at 200°C until golden. Set aside.',
            'Brown ground lamb in large pan. Remove excess fat.',
            'Add onions and garlic, cook until soft.',
            'Add tomatoes, tomato paste, cinnamon, allspice, salt, pepper. Simmer 20 minutes.',
            'For béchamel: Melt butter, whisk in flour. Cook 2 minutes.',
            'Gradually add milk, whisking constantly until thick.',
            'Remove from heat, cool slightly. Whisk in eggs and half the parmesan.',
            'In baking dish, layer: 1/3 eggplant, 1/2 meat sauce, 1/3 eggplant, remaining meat, remaining eggplant.',
            'Pour béchamel over top, sprinkle with remaining parmesan.',
            'Bake at 180°C for 45 minutes until golden and bubbling.',
            'Let rest 15 minutes before cutting and serving.'
        ]
    ],
    13 => [ // Butter Chicken
        'ingredients' => [
            '800g chicken breast, cubed',
            '1 cup thick yogurt',
            '2 tbsp lemon juice',
            '2 tbsp tandoori masala',
            'For Gravy: 4 tbsp butter, 1 onion finely chopped, 2 tbsp ginger-garlic paste, 400g tomato puree, 1 cup heavy cream, 1 tsp kasuri methi, 2 tsp garam masala, 1 tsp red chili powder, Salt, 2 tbsp honey'
        ],
        'instructions' => [
            'Marinate chicken with yogurt, lemon juice, tandoori masala, and salt for 2 hours.',
            'Grill or pan-fry chicken until slightly charred. Set aside.',
            'Melt butter in heavy pan, add onions and cook until translucent.',
            'Add ginger-garlic paste, cook for 2 minutes.',
            'Add tomato puree, cook on medium heat for 10 minutes until oil separates.',
            'Add red chili powder, garam masala, kasuri methi, salt.',
            'Blend the gravy until smooth using immersion blender.',
            'Add grilled chicken pieces to the smooth gravy.',
            'Add cream and honey, mix well. Simmer for 10 minutes.',
            'Finish with a dollop of butter on top.',
            'Serve hot with naan or jeera rice.'
        ]
    ],
    14 => [ // Teriyaki Salmon
        'ingredients' => [
            '4 salmon fillets (6oz each)',
            '1/2 cup soy sauce',
            '1/4 cup mirin',
            '1/4 cup sake',
            '3 tbsp sugar',
            '2 cloves garlic, minced',
            '1-inch ginger, grated',
            '1 tbsp cornstarch',
            'Sesame seeds for garnish',
            'Green onions, sliced'
        ],
        'instructions' => [
            'Mix soy sauce, mirin, sake, sugar, garlic, and ginger in saucepan.',
            'Bring to simmer, cook for 5 minutes.',
            'Take 1/4 cup sauce, mix with cornstarch, add back to pan. Simmer until thickened.',
            'Reserve half the sauce for serving. Use rest for cooking.',
            'Pat salmon fillets dry, season with salt.',
            'Heat oil in non-stick pan over medium-high heat.',
            'Place salmon skin-side up, cook for 4 minutes.',
            'Flip carefully, cook 3 more minutes.',
            'Brush with teriyaki sauce, cook 1 minute until glazed.',
            'Serve salmon drizzled with reserved sauce.',
            'Garnish with sesame seeds and green onions.',
            'Serve with steamed rice and vegetables.'
        ]
    ],
    15 => [ // Bibimbap
        'ingredients' => [
            '2 cups cooked rice',
            '300g beef, thinly sliced',
            '1 cup spinach',
            '1 cup bean sprouts',
            '1 carrot, julienned',
            '1 zucchini, julienned',
            '100g mushrooms, sliced',
            '4 eggs',
            'For Beef: 2 tbsp soy sauce, 1 tbsp sugar, 1 tbsp sesame oil, 2 cloves garlic',
            'Gochujang sauce',
            'Sesame oil',
            'Sesame seeds'
        ],
        'instructions' => [
            'Marinate beef with soy sauce, sugar, sesame oil, and garlic for 30 minutes.',
            'Blanch spinach in boiling water for 1 minute. Drain and season with sesame oil and salt.',
            'Blanch bean sprouts for 2 minutes. Season similarly.',
            'Sauté carrot, zucchini, and mushrooms separately with a bit of oil and salt.',
            'Cook marinated beef in hot pan until browned.',
            'Fry eggs sunny-side up.',
            'In each bowl, place hot rice at bottom.',
            'Arrange all vegetables and beef in sections around the rice.',
            'Place fried egg in center.',
            'Drizzle with sesame oil, sprinkle sesame seeds.',
            'Serve with gochujang sauce on side.',
            'Mix everything together before eating.'
        ]
    ],
    16 => [ // Falafel Wrap
        'ingredients' => [
            'For Falafel: 2 cups dried chickpeas (soaked overnight), 1 onion, 4 cloves garlic, 1 cup parsley, 1 cup cilantro, 2 tsp cumin, 1 tsp coriander, 1/4 tsp cayenne, 3 tbsp flour, Salt, Oil for frying',
            'For Tahini: 1/2 cup tahini paste, 1/4 cup lemon juice, 2 cloves garlic, Water, Salt',
            'Pita bread, lettuce, tomatoes, cucumbers, pickles'
        ],
        'instructions' => [
            'Drain soaked chickpeas well. Do not use canned chickpeas.',
            'In food processor, pulse chickpeas until coarse meal. Don\'t make paste.',
            'Add onion, garlic, parsley, cilantro, spices. Pulse until well combined.',
            'Transfer to bowl, add flour and salt. Mix well. Refrigerate 1 hour.',
            'For tahini sauce: Blend tahini, lemon juice, garlic, salt with water until smooth and pourable.',
            'Form chickpea mixture into small balls or patties.',
            'Heat oil to 180°C (350°F). Fry falafel in batches until deep golden brown, 3-4 minutes.',
            'Drain on paper towels.',
            'Warm pita bread.',
            'Spread tahini sauce on pita.',
            'Add falafel, lettuce, tomatoes, cucumbers, pickles.',
            'Wrap tightly and serve immediately.'
        ]
    ],
    17 => [ // Chicken Stir-Fry
        'ingredients' => [
            '500g chicken breast, sliced thin',
            '2 bell peppers, sliced',
            '1 cup broccoli florets',
            '1 onion, sliced',
            '3 cloves garlic, minced',
            '1-inch ginger, grated',
            'For Sauce: 3 tbsp soy sauce, 2 tbsp oyster sauce, 1 tbsp cornstarch, 1 tsp sesame oil, 1 tbsp sugar, 1/2 cup water',
            '3 tbsp vegetable oil',
            'Green onions'
        ],
        'instructions' => [
            'Mix all sauce ingredients in bowl until cornstarch dissolves. Set aside.',
            'Heat wok or large pan on high heat until smoking.',
            'Add 2 tbsp oil, swirl to coat.',
            'Add chicken in single layer, let sear 1 minute without moving.',
            'Stir-fry for 2-3 minutes until cooked through. Remove to plate.',
            'Add remaining 1 tbsp oil to wok.',
            'Add garlic and ginger, stir-fry 30 seconds.',
            'Add onions and bell peppers, stir-fry 2 minutes.',
            'Add broccoli, stir-fry 2 more minutes.',
            'Return chicken to wok.',
            'Pour sauce mixture, toss everything together.',
            'Cook until sauce thickens, about 1 minute.',
            'Garnish with green onions. Serve immediately over rice.'
        ]
    ],
    18 => [ // Tacos Al Pastor
        'ingredients' => [
            '1kg pork shoulder, thinly sliced',
            '3 dried guajillo chilies',
            '2 dried ancho chilies',
            '1/4 cup white vinegar',
            '4 cloves garlic',
            '1 tbsp achiote paste',
            '1 tsp cumin',
            '1 tsp oregano',
            '1/2 fresh pineapple',
            'Corn tortillas',
            'Onion, cilantro, lime'
        ],
        'instructions' => [
            'Remove stems and seeds from dried chilies. Toast lightly in dry pan.',
            'Soak toasted chilies in hot water for 15 minutes.',
            'Blend soaked chilies with vinegar, garlic, achiote, cumin, oregano, salt until smooth.',
            'Marinate pork slices in this mixture for minimum 3 hours or overnight.',
            'Cut pineapple into chunks.',
            'Thread marinated pork on skewer alternating with pineapple pieces.',
            'Grill on high heat, rotating to char all sides, about 15 minutes.',
            'Or cook in hot cast iron pan in batches until charred and caramelized.',
            'Chop cooked meat and pineapple into small pieces.',
            'Warm corn tortillas on griddle.',
            'Fill tortillas with meat mixture.',
            'Top with finely chopped onion, cilantro, and squeeze of lime.',
            'Serve immediately with salsa verde.'
        ]
    ],
    19 => [ // Thai Green Curry
        'ingredients' => [
            '3 tbsp green curry paste',
            '400ml coconut milk',
            '1 cup chicken or vegetable stock',
            '300g vegetables (eggplant, bamboo shoots, bell peppers)',
            '200g protein (chicken, tofu, or shrimp)',
            '2 tbsp fish sauce',
            '1 tbsp palm sugar',
            '4 kaffir lime leaves',
            '1 cup Thai basil',
            '2 Thai chilies, sliced',
            '2 tbsp oil'
        ],
        'instructions' => [
            'Heat oil in wok or large pan over medium heat.',
            'Add curry paste, fry for 2 minutes until fragrant.',
            'Add thick part of coconut milk (cream from top of can), stir to combine with paste.',
            'Cook for 3-4 minutes until oil starts to separate.',
            'Add protein, cook until no longer pink.',
            'Add remaining coconut milk and stock. Bring to simmer.',
            'Add harder vegetables first (eggplant, bamboo shoots).',
            'Add kaffir lime leaves, fish sauce, and palm sugar.',
            'Simmer for 5-7 minutes.',
            'Add softer vegetables like bell peppers.',
            'Taste and adjust seasoning with more fish sauce or sugar.',
            'Add Thai basil and chilies. Turn off heat.',
            'Serve immediately with jasmine rice.'
        ]
    ],
    20 => [ // Buddha Bowl
        'ingredients' => [
            '1 cup quinoa',
            '1 can chickpeas, drained',
            '1 sweet potato, cubed',
            '2 cups kale, chopped',
            '1 avocado, sliced',
            '1/4 cup hummus',
            'For Tahini Dressing: 1/4 cup tahini, 2 tbsp lemon juice, 1 clove garlic, Water, Salt',
            'Olive oil',
            'Spices: paprika, cumin, salt',
            'Seeds: pumpkin, sunflower'
        ],
        'instructions' => [
            'Preheat oven to 200°C (400°F).',
            'Cook quinoa according to package instructions. Fluff and set aside.',
            'Toss sweet potato cubes with olive oil, cumin, paprika, salt.',
            'Roast for 25-30 minutes until tender and caramelized.',
            'Toss chickpeas with oil and same spices. Roast for 20 minutes until crispy.',
            'Massage kale with a bit of olive oil and salt to soften.',
            'Make dressing: Whisk tahini, lemon juice, minced garlic, water, salt until smooth.',
            'Assemble bowl: Start with base of quinoa.',
            'Arrange roasted sweet potato, chickpeas, massaged kale, and avocado in sections.',
            'Add dollop of hummus in center.',
            'Drizzle tahini dressing generously over everything.',
            'Sprinkle with mixed seeds.',
            'Can add other toppings like cherry tomatoes, cucumber, beets, or sprouts.'
        ]
    ]
];

// Update each recipe
foreach ($completeRecipes as $id => $data) {
    $ingredients = mysqli_real_escape_string($conn, json_encode($data['ingredients']));
    $instructions = mysqli_real_escape_string($conn, json_encode($data['instructions']));
    
    $sql = "UPDATE recipes SET 
            ingredients = '$ingredients',
            instructions = '$instructions'
            WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "✓ Updated recipe ID $id\n";
    } else {
        echo "✗ Error updating recipe ID $id: " . mysqli_error($conn) . "\n";
    }
}

echo "\n=== All recipes updated successfully! ===\n";
mysqli_close($conn);
?>
