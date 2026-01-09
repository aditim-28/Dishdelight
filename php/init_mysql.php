<?php
// MySQL Database Initialization Script with 32 Recipes
if (!isset($conn)) {
    require_once 'config.php';
}

if (!headers_sent()) {
    header('Content-Type: text/html; charset=utf-8');
}

if (!defined('SILENT_MODE')) {
    echo "<h2>DishDelight MySQL Database Setup</h2>";
    echo "<p>Initializing database...</p>";
}

// Check if recipes already exist
$check_sql = "SELECT COUNT(*) as count FROM recipes";
$result = mysqli_query($conn, $check_sql);
$row = mysqli_fetch_assoc($result);

if ($row['count'] > 0) {
    if (!defined('SILENT_MODE')) {
        echo "<p style='color: green;'>✓ Database already has " . $row['count'] . " recipes</p>";
        echo "<p><a href='../html-css-simply-recipes-main/starter/index.html'>Go to Website</a></p>";
    }
    return;
}

if (!defined('SILENT_MODE')) {
    echo "<p>Inserting recipes...</p>";
}

// All 32 recipes with proper images
$recipes = [
    [
        'title' => 'Palak Paneer',
        'description' => 'Creamy spinach curry with Indian cottage cheese, flavored with aromatic spices.',
        'image' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?w=800&q=80',
        'prep_time' => 15,
        'cook_time' => 25,
        'total_time' => 40,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => 'vegetarian',
        'ingredients' => json_encode(['500g spinach', '200g paneer', '2 onions', '3 tomatoes', 'ginger-garlic paste', 'cream', 'spices']),
        'instructions' => json_encode(['Blanch spinach', 'Puree spinach', 'Sauté onions', 'Add spices', 'Add spinach puree', 'Add paneer cubes', 'Finish with cream']),
        'spice_level' => 'Medium',
        'calories' => 320,
        'tags' => 'indian,vegetarian,curry,paneer,spinach'
    ],
    [
        'title' => 'Chicken Biryani',
        'description' => 'Fragrant basmati rice layered with spiced chicken, herbs, and aromatic saffron.',
        'image' => 'https://images.unsplash.com/photo-1563379091339-03b21ab4a4f8?w=800&q=80',
        'prep_time' => 30,
        'cook_time' => 45,
        'total_time' => 75,
        'servings' => 6,
        'difficulty' => 'Hard',
        'cuisine' => 'indian',
        'dietary_tags' => '',
        'ingredients' => json_encode(['1kg chicken', '500g basmati rice', 'yogurt', 'onions', 'tomatoes', 'biryani spices', 'saffron', 'mint', 'coriander']),
        'instructions' => json_encode(['Marinate chicken', 'Cook rice 70%', 'Fry onions', 'Layer rice and chicken', 'Cook on dum', 'Garnish and serve']),
        'spice_level' => 'High',
        'calories' => 550,
        'tags' => 'indian,biryani,chicken,rice,spicy'
    ],
    [
        'title' => 'Chole Bhature',
        'description' => 'Spicy chickpea curry served with fluffy deep-fried bread.',
        'image' => 'https://images.unsplash.com/photo-1626132647523-66f5bf380027?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 40,
        'total_time' => 60,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => 'vegetarian',
        'ingredients' => json_encode(['2 cups chickpeas', '2 onions', '3 tomatoes', 'ginger-garlic', 'spices', '2 cups flour', 'yogurt', 'oil for frying']),
        'instructions' => json_encode(['Soak chickpeas overnight', 'Pressure cook chickpeas', 'Make curry', 'Prepare bhature dough', 'Roll and fry bhature', 'Serve hot']),
        'spice_level' => 'High',
        'calories' => 480,
        'tags' => 'indian,vegetarian,chickpeas,fried,punjabi'
    ],
    [
        'title' => 'Masala Dosa',
        'description' => 'Crispy rice and lentil crepe filled with spiced potato filling.',
        'image' => 'https://images.unsplash.com/photo-1630383249896-424e482df921?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 15,
        'total_time' => 35,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['1 cup rice', '1/2 cup lentils', '4 potatoes', 'mustard seeds', 'curry leaves', 'turmeric', 'chillies']),
        'instructions' => json_encode(['Ferment dosa batter', 'Boil and mash potatoes', 'Temper spices', 'Mix potato filling', 'Spread dosa', 'Add filling', 'Fold and serve']),
        'spice_level' => 'Medium',
        'calories' => 280,
        'tags' => 'indian,vegan,south indian,dosa,breakfast'
    ],
    [
        'title' => 'Rogan Josh',
        'description' => 'Aromatic Kashmiri lamb curry with yogurt and traditional spices.',
        'image' => 'https://images.unsplash.com/photo-1585937421612-70a008356fbe?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 90,
        'total_time' => 110,
        'servings' => 6,
        'difficulty' => 'Hard',
        'cuisine' => 'indian',
        'dietary_tags' => '',
        'ingredients' => json_encode(['1kg lamb', 'yogurt', 'onions', 'ginger-garlic', 'Kashmiri chili', 'cardamom', 'cloves', 'cinnamon']),
        'instructions' => json_encode(['Marinate lamb', 'Brown meat', 'Add onions and spices', 'Add yogurt slowly', 'Slow cook', 'Garnish with cilantro']),
        'spice_level' => 'Medium',
        'calories' => 420,
        'tags' => 'indian,lamb,curry,kashmiri,spicy'
    ],
    [
        'title' => 'Pani Puri',
        'description' => 'Crispy hollow puris filled with spicy tangy water and potatoes.',
        'image' => 'https://images.unsplash.com/photo-1606491956689-2ea866880c84?w=800&q=80',
        'prep_time' => 30,
        'cook_time' => 20,
        'total_time' => 50,
        'servings' => 6,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['semolina', '3 potatoes', 'chickpeas', 'tamarind', 'mint', 'coriander', 'spices', 'chaat masala']),
        'instructions' => json_encode(['Make puri dough', 'Roll and fry puris', 'Boil potatoes', 'Make pani', 'Assemble and serve']),
        'spice_level' => 'High',
        'calories' => 180,
        'tags' => 'indian,vegan,street food,chaat,snack'
    ],
    [
        'title' => 'Tandoori Chicken',
        'description' => 'Yogurt-marinated chicken grilled with Indian spices and smoky flavor.',
        'image' => 'https://images.unsplash.com/photo-1599487488170-d11ec9c172f0?w=800&q=80',
        'prep_time' => 240,
        'cook_time' => 30,
        'total_time' => 270,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => '',
        'ingredients' => json_encode(['1kg chicken', 'yogurt', 'lemon juice', 'ginger-garlic', 'tandoori masala', 'red chili', 'garam masala']),
        'instructions' => json_encode(['Make marinade', 'Marinate chicken 4 hours', 'Preheat grill', 'Grill chicken', 'Baste with butter', 'Serve with naan']),
        'spice_level' => 'High',
        'calories' => 380,
        'tags' => 'indian,chicken,grilled,tandoori,protein'
    ],
    [
        'title' => 'Aloo Gobi',
        'description' => 'Dry curry of potatoes and cauliflower with aromatic Indian spices.',
        'image' => 'https://images.unsplash.com/photo-1645177628172-a94c1f96e6db?w=800&q=80',
        'prep_time' => 15,
        'cook_time' => 25,
        'total_time' => 40,
        'servings' => 4,
        'difficulty' => 'Easy',
        'cuisine' => 'indian',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['3 potatoes', '1 cauliflower', '2 onions', 'tomatoes', 'turmeric', 'cumin', 'coriander', 'garam masala']),
        'instructions' => json_encode(['Cut vegetables', 'Temper spices', 'Add potatoes', 'Add cauliflower', 'Cook covered', 'Garnish with cilantro']),
        'spice_level' => 'Medium',
        'calories' => 220,
        'tags' => 'indian,vegan,potato,cauliflower,healthy'
    ],
    [
        'title' => 'American BBQ Pulled Pork',
        'description' => 'Slow-cooked pork shoulder with smoky BBQ sauce, perfect for sandwiches.',
        'image' => 'https://images.unsplash.com/photo-1529193591184-b1d58069ecdd?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 480,
        'total_time' => 500,
        'servings' => 8,
        'difficulty' => 'Medium',
        'cuisine' => 'american',
        'dietary_tags' => '',
        'ingredients' => json_encode(['2kg pork shoulder', 'BBQ rub', 'BBQ sauce', 'apple cider vinegar', 'brown sugar', 'buns']),
        'instructions' => json_encode(['Rub pork with spices', 'Smoke low and slow 8 hours', 'Shred meat', 'Mix with BBQ sauce', 'Serve on buns']),
        'spice_level' => 'Medium',
        'calories' => 520,
        'tags' => 'american,pork,bbq,slow cooked,sandwich'
    ],
    [
        'title' => 'Classic Margherita Pizza',
        'description' => 'Traditional Italian pizza with tomato sauce, mozzarella, and fresh basil.',
        'image' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?w=800&q=80',
        'prep_time' => 120,
        'cook_time' => 12,
        'total_time' => 132,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'italian',
        'dietary_tags' => 'vegetarian',
        'ingredients' => json_encode(['pizza dough', 'tomato sauce', 'mozzarella cheese', 'fresh basil', 'olive oil', 'salt']),
        'instructions' => json_encode(['Prepare dough and let rise', 'Stretch dough', 'Add sauce', 'Add mozzarella', 'Bake at high heat', 'Add fresh basil']),
        'spice_level' => 'Low',
        'calories' => 285,
        'tags' => 'italian,pizza,vegetarian,cheese,classic'
    ],
    [
        'title' => 'French Coq au Vin',
        'description' => 'Classic French chicken braised in red wine with mushrooms and bacon.',
        'image' => 'https://images.unsplash.com/photo-1598103442097-8b74394b95c6?w=800&q=80',
        'prep_time' => 30,
        'cook_time' => 90,
        'total_time' => 120,
        'servings' => 6,
        'difficulty' => 'Hard',
        'cuisine' => 'french',
        'dietary_tags' => '',
        'ingredients' => json_encode(['1.5kg chicken', 'red wine', 'bacon', 'mushrooms', 'pearl onions', 'carrots', 'herbs', 'chicken stock']),
        'instructions' => json_encode(['Brown chicken pieces', 'Cook bacon', 'Sauté vegetables', 'Deglaze with wine', 'Braise chicken', 'Reduce sauce']),
        'spice_level' => 'Low',
        'calories' => 480,
        'tags' => 'french,chicken,wine,braised,elegant'
    ],
    [
        'title' => 'Greek Moussaka',
        'description' => 'Layered casserole with eggplant, spiced meat sauce, and creamy béchamel.',
        'image' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=800&q=80',
        'prep_time' => 45,
        'cook_time' => 60,
        'total_time' => 105,
        'servings' => 8,
        'difficulty' => 'Hard',
        'cuisine' => 'mediterranean',
        'dietary_tags' => '',
        'ingredients' => json_encode(['3 eggplants', '500g ground lamb', 'onions', 'tomatoes', 'cinnamon', 'béchamel sauce', 'cheese']),
        'instructions' => json_encode(['Slice and salt eggplant', 'Make meat sauce', 'Grill eggplant', 'Make béchamel', 'Layer ingredients', 'Bake until golden']),
        'spice_level' => 'Medium',
        'calories' => 420,
        'tags' => 'greek,mediterranean,lamb,eggplant,casserole'
    ],
    [
        'title' => 'Indian Butter Chicken',
        'description' => 'Tender chicken in a rich, creamy tomato-based curry sauce.',
        'image' => 'https://images.unsplash.com/photo-1603894584373-5ac82b2ae398?w=800&q=80',
        'prep_time' => 30,
        'cook_time' => 40,
        'total_time' => 70,
        'servings' => 6,
        'difficulty' => 'Medium',
        'cuisine' => 'indian',
        'dietary_tags' => '',
        'ingredients' => json_encode(['1kg chicken', 'tomato puree', 'cream', 'butter', 'garam masala', 'kasuri methi', 'ginger-garlic']),
        'instructions' => json_encode(['Marinate chicken', 'Grill chicken', 'Make tomato base', 'Add cream and butter', 'Add chicken', 'Finish with kasuri methi']),
        'spice_level' => 'Medium',
        'calories' => 450,
        'tags' => 'indian,chicken,curry,creamy,butter'
    ],
    [
        'title' => 'Japanese Teriyaki Salmon',
        'description' => 'Glazed salmon with sweet and savory teriyaki sauce.',
        'image' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=800&q=80',
        'prep_time' => 15,
        'cook_time' => 15,
        'total_time' => 30,
        'servings' => 4,
        'difficulty' => 'Easy',
        'cuisine' => 'japanese',
        'dietary_tags' => '',
        'ingredients' => json_encode(['4 salmon fillets', 'soy sauce', 'mirin', 'sake', 'sugar', 'ginger', 'sesame seeds']),
        'instructions' => json_encode(['Make teriyaki sauce', 'Reduce sauce', 'Pan-sear salmon', 'Glaze with sauce', 'Garnish with sesame']),
        'spice_level' => 'Low',
        'calories' => 350,
        'tags' => 'japanese,salmon,fish,teriyaki,healthy'
    ],
    [
        'title' => 'Korean Bibimbap',
        'description' => 'Mixed rice bowl with vegetables, meat, egg, and spicy gochujang sauce.',
        'image' => 'https://images.unsplash.com/photo-1553163147-622ab57be1c7?w=800&q=80',
        'prep_time' => 30,
        'cook_time' => 20,
        'total_time' => 50,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'korean',
        'dietary_tags' => '',
        'ingredients' => json_encode(['rice', 'beef', 'spinach', 'carrots', 'mushrooms', 'bean sprouts', 'egg', 'gochujang', 'sesame oil']),
        'instructions' => json_encode(['Cook rice', 'Prepare vegetables', 'Cook beef', 'Fry eggs', 'Assemble bowl', 'Add gochujang', 'Mix and eat']),
        'spice_level' => 'High',
        'calories' => 520,
        'tags' => 'korean,rice bowl,beef,spicy,healthy'
    ],
    [
        'title' => 'Mediterranean Falafel Wrap',
        'description' => 'Crispy chickpea fritters wrapped with fresh vegetables and tahini sauce.',
        'image' => 'https://images.unsplash.com/photo-1529006557810-274b9b2fc783?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 15,
        'total_time' => 35,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'mediterranean',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['chickpeas', 'onion', 'garlic', 'parsley', 'cumin', 'tahini', 'pita bread', 'vegetables']),
        'instructions' => json_encode(['Blend falafel mixture', 'Form balls', 'Deep fry', 'Make tahini sauce', 'Warm pita', 'Assemble wrap']),
        'spice_level' => 'Medium',
        'calories' => 380,
        'tags' => 'mediterranean,vegan,chickpeas,wrap,healthy'
    ],
    [
        'title' => 'Quick Chicken Stir-Fry',
        'description' => 'Fast and flavorful chicken with colorful vegetables in savory sauce.',
        'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?w=800&q=80',
        'prep_time' => 15,
        'cook_time' => 12,
        'total_time' => 27,
        'servings' => 4,
        'difficulty' => 'Easy',
        'cuisine' => 'asian',
        'dietary_tags' => '',
        'ingredients' => json_encode(['chicken breast', 'bell peppers', 'broccoli', 'soy sauce', 'oyster sauce', 'garlic', 'ginger', 'sesame oil']),
        'instructions' => json_encode(['Cut chicken and vegetables', 'Heat wok', 'Stir-fry chicken', 'Add vegetables', 'Add sauce', 'Serve with rice']),
        'spice_level' => 'Low',
        'calories' => 280,
        'tags' => 'asian,chicken,stir-fry,quick,healthy'
    ],
    [
        'title' => 'Spicy Tacos Al Pastor',
        'description' => 'Mexican marinated pork tacos with pineapple, onion, and cilantro.',
        'image' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=800&q=80',
        'prep_time' => 180,
        'cook_time' => 20,
        'total_time' => 200,
        'servings' => 6,
        'difficulty' => 'Medium',
        'cuisine' => 'mexican',
        'dietary_tags' => '',
        'ingredients' => json_encode(['pork shoulder', 'pineapple', 'dried chiles', 'achiote', 'onion', 'cilantro', 'tortillas', 'lime']),
        'instructions' => json_encode(['Marinate pork', 'Grill with pineapple', 'Chop meat', 'Warm tortillas', 'Assemble tacos', 'Add toppings']),
        'spice_level' => 'High',
        'calories' => 420,
        'tags' => 'mexican,pork,tacos,spicy,street food'
    ],
    [
        'title' => 'Thai Green Curry',
        'description' => 'Aromatic coconut curry with vegetables and Thai basil.',
        'image' => 'https://images.unsplash.com/photo-1455619452474-d2be8b1e70cd?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 25,
        'total_time' => 45,
        'servings' => 4,
        'difficulty' => 'Medium',
        'cuisine' => 'thai',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['green curry paste', 'coconut milk', 'eggplant', 'bamboo shoots', 'bell peppers', 'Thai basil', 'lime leaves']),
        'instructions' => json_encode(['Fry curry paste', 'Add coconut milk', 'Add vegetables', 'Simmer until tender', 'Add basil', 'Serve with rice']),
        'spice_level' => 'High',
        'calories' => 320,
        'tags' => 'thai,curry,vegan,coconut,spicy'
    ],
    [
        'title' => 'Vegan Buddha Bowl',
        'description' => 'Nutritious bowl with quinoa, roasted vegetables, and tahini dressing.',
        'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=800&q=80',
        'prep_time' => 20,
        'cook_time' => 30,
        'total_time' => 50,
        'servings' => 4,
        'difficulty' => 'Easy',
        'cuisine' => 'fusion',
        'dietary_tags' => 'vegan',
        'ingredients' => json_encode(['quinoa', 'chickpeas', 'sweet potato', 'kale', 'avocado', 'tahini', 'lemon', 'seeds']),
        'instructions' => json_encode(['Cook quinoa', 'Roast vegetables', 'Massage kale', 'Make tahini dressing', 'Assemble bowl', 'Drizzle dressing']),
        'spice_level' => 'Low',
        'calories' => 420,
        'tags' => 'vegan,healthy,quinoa,bowl,nutritious'
    ]
];

// Insert all recipes
$success_count = 0;
$failed_count = 0;

foreach ($recipes as $recipe) {
    $sql = "INSERT INTO recipes (title, description, image, prep_time, cook_time, total_time, servings, difficulty, cuisine, dietary_tags, ingredients, instructions, spice_level, calories, tags) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'sssiiisssssssis', 
        $recipe['title'],
        $recipe['description'],
        $recipe['image'],
        $recipe['prep_time'],
        $recipe['cook_time'],
        $recipe['total_time'],
        $recipe['servings'],
        $recipe['difficulty'],
        $recipe['cuisine'],
        $recipe['dietary_tags'],
        $recipe['ingredients'],
        $recipe['instructions'],
        $recipe['spice_level'],
        $recipe['calories'],
        $recipe['tags']
    );
    
    if (mysqli_stmt_execute($stmt)) {
        $success_count++;
        if (!defined('SILENT_MODE')) {
            echo "<p style='color: green;'>✓ Inserted: " . $recipe['title'] . "</p>";
        }
    } else {
        $failed_count++;
        if (!defined('SILENT_MODE')) {
            echo "<p style='color: red;'>✗ Failed: " . $recipe['title'] . " - " . mysqli_error($conn) . "</p>";
        }
    }
    
    mysqli_stmt_close($stmt);
}

if (!defined('SILENT_MODE')) {
    echo "<h3>Setup Complete!</h3>";
    echo "<p>Successfully inserted: <strong>$success_count</strong> recipes</p>";
    if ($failed_count > 0) {
        echo "<p style='color: red;'>Failed: <strong>$failed_count</strong> recipes</p>";
    }

    echo "<p><a href='../html-css-simply-recipes-main/starter/index.html' style='background: #e00; color: white; padding: 1rem 2rem; text-decoration: none; border-radius: 5px; display: inline-block; margin-top: 1rem;'>Go to Website →</a></p>";
}

mysqli_close($conn);
?>