const recipeSearchInput = document.getElementById('recipe-search');
const recipeResults = document.getElementById('recipe-body');
const paginationContainer = document.getElementById('recipe-pagination');

if (recipeSearchInput) {

    let debounceTimer;
    let controller;

    async function loadRecipe(page = 1) {
        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const searchTerm = recipeSearchInput.value;
        
        try {

            const response = await fetch(`/recipe/data?search=${encodeURIComponent(searchTerm)}&page=${page}`, {
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Something went wrong');
            }

            const data = await response.json();

            recipeResults.innerHTML = data.html;
            renderPagination(data.pagination);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            recipeResults.innerHTML = 'Unable to load recipes. Please try again.';
            paginationContainer.innerHTML = '';
            console.error(error);
        }
    }

    function renderPagination(pagination) {
        paginationContainer.innerHTML= '';

        const previous = document.createElement('button');
        previous.className = 'btn pagination-button';
        previous.type = 'button';
        previous.textContent = 'Previous';
        previous.disabled = pagination.current_page <= 1;
        previous.addEventListener('click', () => loadRecipe(pagination.current_page - 1));

        const current = document.createElement('span');
        current.textContent = `Page ${pagination.current_page} of ${pagination.last_page}`;
        
        const next = document.createElement('button');
        next.className = 'btn pagination-button';
        next.type = 'button';
        next.textContent = 'Next';
        next.disabled = pagination.current_page >= pagination.last_page;

        next.addEventListener('click', () => {
            loadRecipe(pagination.current_page + 1);
        });
        
        paginationContainer.append(previous, current, next);
    }

    recipeSearchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);

        debounceTimer = setTimeout(() => { loadRecipe() }, 300);
    });

loadRecipe(1);
}