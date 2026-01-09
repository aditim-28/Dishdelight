// API Configuration - automatically detects correct path.
// Prefer a relative `php` folder based on current page location so the site
// works after unzipping into any folder name. Falls back to previous logic.
const API_BASE = (function() {
    try {
        const parts = window.location.pathname.split('/');
        // Remove last two segments (usually 'starter' and filename)
        if (parts.length > 2) {
            const root = parts.slice(0, -2).join('/');
            const base = (root === '' ? '' : root) + '/php';
            return base.replace(/\/+/g, '/');
        }
    } catch (e) {
        // ignore and fallback
    }
    return window.location.hostname === 'localhost' ? '/dishdelight/php' : '/php';
})();

// Check if page is being accessed via file:// protocol and redirect to localhost
if (window.location.protocol === 'file:') {
    const path = window.location.pathname;
    const filename = path.substring(path.lastIndexOf('/') + 1);
    const newUrl = `http://localhost/dishdelight/html-css-simply-recipes-main/starter/${filename}`;
    alert('⚠️ Please access this site through the web server.\n\nRedirecting to: ' + newUrl);
    window.location.href = newUrl;
}

// Helper: compute candidate API base paths based on current location
function getApiCandidates() {
    const parts = window.location.pathname.split('/').filter(p => p.length > 0);
    const c = [];
    if (parts.length >= 1) c.push(`/${parts[0]}/php`);
    c.push(API_BASE);
    c.push('/php');
    return c.map(x => x.replace(/\/+/g, '/'));
}

// Helper: POST JSON to multiple candidate endpoints until one succeeds
async function postToCandidates(scriptName, body) {
    const candidates = getApiCandidates();
    let lastError = null;
    for (const base of candidates) {
        const url = `${base.replace(/\/+/g, '/')}/${scriptName}`.replace(/\/+/g, '/');
        try {
            const resp = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(body)
            });
            if (!resp.ok) {
                lastError = new Error(`HTTP ${resp.status} for ${url}`);
                console.warn('postToCandidates non-ok', url, resp.status);
                continue;
            }
            const data = await resp.json();
            return data;
        } catch (err) {
            lastError = err;
            console.warn('postToCandidates failed', url, err);
            continue;
        }
    }
    throw lastError || new Error('All candidate POSTs failed');
}

// Check if user is logged in
function getCurrentUser() {
    return JSON.parse(localStorage.getItem('user') || 'null');
}

// Update navigation based on login status
function updateNavigation() {
    const user = getCurrentUser();
    const contactLink = document.querySelector('.contact-link');
    
    if (contactLink) {
        if (user) {
            contactLink.innerHTML = `
                <a href="profile.html" class="nav-link">Profile</a>
                <button onclick="logout()" class="btn" style="margin-left: 0.5rem;">Logout</button>
            `;
        } else {
            contactLink.innerHTML = `<a href="login.html" class="btn">Login</a>`;
        }
    }
}

// Logout function
function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

// Fetch all recipes with optional filters
async function fetchRecipes(filters = {}) {
    try {
        const params = new URLSearchParams(filters);

        // Try multiple candidate API base paths to handle different folder layouts
        const parts = window.location.pathname.split('/').filter(p => p.length > 0);
        const candidates = [];
        // 1) project-root/php if path has at least one segment (e.g., /dishdelight/php)
        if (parts.length >= 1) candidates.push(`/${parts[0]}/php`);
        // 2) previously computed API_BASE
        candidates.push(API_BASE);
        // 3) absolute /php
        candidates.push('/php');

        let lastError = null;
        for (const base of candidates) {
            const url = `${base.replace(/\/+/g, '/')}/get_recipes.php?${params}`;
            console.log('Trying recipes URL:', url);
            try {
                const response = await fetch(url);
                console.log('Response status:', response.status, 'for', url);
                if (!response.ok) {
                    lastError = new Error(`HTTP error! status: ${response.status}`);
                    continue; // try next candidate
                }
                const data = await response.json();
                console.log('Recipes received:', data.recipes?.length || 0);
                return data.recipes || [];
            } catch (err) {
                console.warn('Fetch failed for', url, err);
                lastError = err;
                continue;
            }
        }
        throw lastError || new Error('Failed to fetch recipes');
    } catch (error) {
        console.error('Error in fetchRecipes:', error);
        throw error;
    }
}

// Fetch single recipe
async function fetchRecipe(id) {
    // Try candidates for get_recipe as well
    const candidates = getApiCandidates();
    let lastError = null;
    const params = `?id=${encodeURIComponent(id)}`;
    for (const base of candidates) {
        const url = `${base}/get_recipe.php${params}`;
        try {
            const resp = await fetch(url);
            if (!resp.ok) {
                lastError = new Error(`HTTP ${resp.status} for ${url}`);
                continue;
            }
            const data = await resp.json();
            return data.recipe || null;
        } catch (err) {
            lastError = err;
            continue;
        }
    }
    throw lastError || new Error('Failed to fetch recipe');
}

// Save/unsave recipe
async function toggleSaveRecipe(recipeId) {
    const user = getCurrentUser();
    if (!user) {
        alert('Please login to save recipes');
        window.location.href = 'login.html';
        return false;
    }

    try {
        const data = await postToCandidates('save_recipe.php', { user_id: user.id, recipe_id: recipeId });
        return data.success;
    } catch (error) {
        console.error('Error saving recipe via candidates:', error);
        return false;
    }
}

// Record recipe view
async function recordView(recipeId) {
    const user = getCurrentUser();
    if (!user) return;

    try {
        await postToCandidates('record_view.php', { user_id: user.id, recipe_id: recipeId });
    } catch (error) {
        console.error('Error recording view via candidates:', error);
    }
}

// Display recipes in a container
function displayRecipes(recipes, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;

    if (recipes.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #64748b; padding: 3rem; font-size: 1.1rem;">No recipes found. Try adjusting your filters.</p>';
        return;
    }

    const user = getCurrentUser();

    container.innerHTML = `
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 2rem;">
            ${recipes.map(recipe => {
                // dietary_tags is a string, not an array
                const dietaryTags = recipe.dietary_tags && recipe.dietary_tags.trim().length > 0 
                    ? recipe.dietary_tags 
                    : '';
                
                return `
                    <article class="recipe">
                        <img src="${recipe.image}" alt="${recipe.title}" class="recipe-img" />
                        <div class="recipe-content">
                            <h5>${recipe.title}</h5>
                            <p>${recipe.description.substring(0, 120)}...</p>
                            <div class="recipe-meta">
                                <span>⏱ ${recipe.total_time} min</span>
                                <span>🔥 ${recipe.calories} cal</span>
                                <span>📊 ${recipe.difficulty}</span>
                            </div>
                            ${dietaryTags ? `<p style="color: #10b981; font-size: 0.875rem; font-weight: 600; margin-bottom: 1rem;">🌱 ${dietaryTags}</p>` : ''}
                            <div class="recipe-actions">
                                <a href="#" onclick="viewRecipe(${recipe.id}); return false;" class="recipe-link">View Recipe</a>
                                ${user ? `<button onclick="saveRecipe(${recipe.id}, this)" class="btn-save">💾 Save</button>` : ''}
                            </div>
                        </div>
                    </article>
                `;
            }).join('')}
        </div>
    `;
}

// View recipe with authentication check
function viewRecipe(recipeId) {
    const user = getCurrentUser();
    if (!user) {
        // Store intended recipe for after login
        localStorage.setItem('intendedRecipe', recipeId);
        alert('Please login or register to view full recipe details');
        window.location.href = 'login.html';
        return;
    }
    // User is logged in, go to recipe page
    window.location.href = `single-recipe.html?id=${recipeId}`;
}

// Save recipe button handler
async function saveRecipe(recipeId, button) {
    const success = await toggleSaveRecipe(recipeId);
    if (success) {
        button.textContent = '✓ Saved';
        button.style.background = '#27ae60';
        setTimeout(() => {
            button.textContent = '💾 Save';
            button.style.background = '#e00';
        }, 2000);
    }
}

// Initialize recipes page
async function initRecipesPage() {
    const recipesContainer = document.getElementById('recipes-container');
    if (!recipesContainer) {
        console.error('recipes-container element not found');
        return;
    }

    console.log('Initializing recipes page...');
    console.log('API_BASE:', API_BASE);
    console.log('Current URL:', window.location.href);

    // Show loading animation
    recipesContainer.innerHTML = '<div style="text-align: center; padding: 3rem;"><div class="loading"></div><p style="color: #617d98; margin-top: 1rem; font-size: 1.1rem;">Loading delicious recipes...</p></div>';

    try {
        const recipes = await fetchRecipes();
        console.log('Successfully fetched recipes:', recipes.length);
        displayRecipes(recipes, 'recipes-container');
    } catch (error) {
        console.error('Error loading recipes:', error);
        recipesContainer.innerHTML = `
            <div style="text-align: center; color: #e74c3c; font-size: 1.1rem; padding: 2rem;">
                <p style="margin-bottom: 1rem;">⚠️ Failed to load recipes.</p>
                <p style="font-size: 0.9rem; color: #64748b;">Error: ${error.message}</p>
                <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">Check console for details (F12)</p>
                <button onclick="location.reload()" style="margin-top: 1rem; padding: 0.75rem 1.5rem; background: #e00; color: white; border: none; border-radius: 4px; cursor: pointer;">Retry</button>
            </div>
        `;
    }

    // Add filter functionality
    setupFilters();
}

// Setup filter functionality
function setupFilters() {
    const filterForm = document.getElementById('filterForm');
    if (!filterForm) return;

    filterForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const cuisine = document.getElementById('cuisine').value;
        const dietary = document.getElementById('dietary').value;
        const time = document.getElementById('time').value;
        const search = document.getElementById('search').value;

        const filters = {};
        if (cuisine) filters.cuisine = cuisine;
        if (dietary) filters.dietary = dietary;
        if (time) filters.time = time;
        if (search) filters.search = search;

        // Show loading state
        const recipesContainer = document.getElementById('recipes-container');
        recipesContainer.innerHTML = '<div style="text-align: center; padding: 3rem;"><div class="loading"></div><p style="color: #617d98; margin-top: 1rem;">Filtering recipes...</p></div>';

        try {
            const recipes = await fetchRecipes(filters);
            displayRecipes(recipes, 'recipes-container');
        } catch (error) {
            recipesContainer.innerHTML = '<p style="text-align: center; color: #e74c3c;">⚠️ Failed to filter recipes. Please try again.</p>';
            console.error('Error filtering recipes:', error);
        }
    });
}

// Initialize single recipe page
async function initSingleRecipePage() {
    // Check authentication for recipe details
    const user = getCurrentUser();
    if (!user) {
        alert('Please login to view recipe details');
        window.location.href = 'login.html';
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const recipeId = params.get('id');
    
    if (!recipeId) return;

    const recipe = await fetchRecipe(recipeId);
    if (!recipe) {
        document.body.innerHTML = '<p>Recipe not found</p>';
        return;
    }

    // Record view
    recordView(recipeId);

    // Display recipe details (if elements exist)
    const titleEl = document.querySelector('.recipe-hero h2');
    if (titleEl) titleEl.textContent = recipe.title;
    
    const imgEl = document.querySelector('.recipe-hero-img');
    if (imgEl) imgEl.src = recipe.image;

    // Display more details as needed
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    updateNavigation();
    
    // Initialize based on page
    if (document.getElementById('recipes-container')) {
        initRecipesPage();
    }
    
    if (window.location.pathname.includes('single-recipe.html')) {
        initSingleRecipePage();
    }

    // Add scroll-to-top button
    createScrollToTopButton();
    
    // Add smooth reveal animation on scroll
    addScrollAnimations();
});

// Create floating scroll-to-top button
function createScrollToTopButton() {
    const scrollBtn = document.createElement('button');
    scrollBtn.innerHTML = '⬆️';
    scrollBtn.style.cssText = `
        position: fixed;
        bottom: 30px;
        right: 30px;
        background: linear-gradient(135deg, #e00 0%, #ff4757 100%);
        color: white;
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        font-size: 1.5rem;
        cursor: pointer;
        box-shadow: 0 4px 15px rgba(238, 0, 0, 0.3);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
    `;
    
    document.body.appendChild(scrollBtn);
    
    // Show/hide based on scroll position
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 300) {
            scrollBtn.style.opacity = '1';
            scrollBtn.style.visibility = 'visible';
        } else {
            scrollBtn.style.opacity = '0';
            scrollBtn.style.visibility = 'hidden';
        }
    });
    
    // Scroll to top on click
    scrollBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // Pulse on hover
    scrollBtn.addEventListener('mouseenter', () => {
        scrollBtn.style.transform = 'scale(1.1)';
    });
    
    scrollBtn.addEventListener('mouseleave', () => {
        scrollBtn.style.transform = 'scale(1)';
    });
}

// Add scroll reveal animations
function addScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe recipe cards when they're added
    setTimeout(() => {
        document.querySelectorAll('.recipe').forEach(recipe => {
            recipe.style.opacity = '0';
            recipe.style.transform = 'translateY(30px)';
            recipe.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(recipe);
        });
    }, 100);
}

// Set current year in footer
const dateElement = document.getElementById('date');
if (dateElement) {
    dateElement.innerHTML = new Date().getFullYear();
}
