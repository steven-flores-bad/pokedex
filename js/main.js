$(document).ready(function() {
    // Variables para la paginación
    let currentPage = 0;
    const limit = 20;
    
    // Cargar pokémones iniciales
    loadPokemon(currentPage);
    
    // Evento de búsqueda
    $('#searchButton').click(function() {
        const query = $('#searchInput').val().trim();
        if (query) {
            searchPokemon(query);
        } else {
            loadPokemon(currentPage);
        }
    });
    
    // Evento para buscar al presionar Enter
    $('#searchInput').keypress(function(e) {
        if (e.which === 13) { // Enter key
            $('#searchButton').click();
        }
    });
    
    // Eventos de paginación
    $('#prevPage').click(function() {
        if (currentPage > 0) {
            currentPage--;
            loadPokemon(currentPage);
        }
    });
    
    $('#nextPage').click(function() {
        currentPage++;
        loadPokemon(currentPage);
    });
    
    // Función para cargar pokémones con paginación
    function loadPokemon(page) {
        showLoading(true);
        $.ajax({
            url: 'api/pokemon.php',
            method: 'GET',
            data: {
                offset: page * limit,
                limit: limit
            },
            success: function(response) {
                displayPokemon(response.results);
                $('#resultsTitle').text('Resultados (Página ' + (page + 1) + ')');
                updatePaginationButtons(page, response.has_next);
            },
            error: function(xhr, status, error) {
                console.error('Error al cargar pokémones:', error);
                alert('Error al cargar los pokémones. Por favor, inténtelo de nuevo.');
            },
            complete: function() {
                showLoading(false);
            }
        });
    }
    
    // Función para buscar un pokémon específico
    function searchPokemon(query) {
        showLoading(true);
        $.ajax({
            url: 'api/search.php',
            method: 'GET',
            data: {
                q: query
            },
            success: function(response) {
                if (response.error) {
                    alert(response.error);
                    $('#resultsTitle').text('No se encontraron resultados');
                    $('#pokemonContainer').empty();
                } else {
                    displayPokemon([response]);
                    $('#resultsTitle').text('Resultados para: ' + query);
                    // Deshabilitar botones de paginación cuando se hace una búsqueda específica
                    $('#prevPage, #nextPage').prop('disabled', true);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error al buscar pokémon:', error);
                alert('Error al buscar el pokémon. Por favor, inténtelo de nuevo.');
            },
            complete: function() {
                showLoading(false);
            }
        });
    }
    
    // Función para mostrar u ocultar el spinner de carga
    function showLoading(show) {
        if (show) {
            $('#loadingSpinner').show();
            $('#pokemonContainer').empty();
        } else {
            $('#loadingSpinner').hide();
        }
    }
    
    // Función para actualizar los botones de paginación
    function updatePaginationButtons(currentPage, hasNext) {
        $('#prevPage').prop('disabled', currentPage === 0);
        $('#nextPage').prop('disabled', !hasNext);
    }
    
    // Función para mostrar los pokémones en la interfaz
    function displayPokemon(pokemonList) {
        const container = $('#pokemonContainer');
        container.empty();
        
        if (pokemonList.length === 0) {
            container.html('<div class="col-12"><p class="text-center">No se encontraron pokémones.</p></div>');
            return;
        }
        
        $.each(pokemonList, function(index, pokemon) {
            const card = createPokemonCard(pokemon);
            container.append(card);
        });
    }
    
    // Función para crear una tarjeta de pokémon
    function createPokemonCard(pokemon) {
        let imageUrl = pokemon.image || `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/${pokemon.id}.png`;
        
        // Obtener tipos si existen
        let typesHtml = '';
        if (pokemon.types && pokemon.types.length > 0) {
            $.each(pokemon.types, function(i, type) {
                typesHtml += `<span class="badge type-badge type-${type}">${type}</span>`;
            });
        } else {
            // Si no hay tipos, usar tipo por defecto
            typesHtml = `<span class="badge type-badge type-normal">normal</span>`;
        }
        
        const card = `
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card pokemon-card h-100" onclick="showPokemonDetails(${pokemon.id})">
                    <img src="${imageUrl}" class="card-img-top pokemon-image" alt="${pokemon.name}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title pokemon-name">${pokemon.name}</h5>
                        <p class="card-text pokemon-id">#${String(pokemon.id).padStart(3, '0')}</p>
                        <div class="pokemon-types">
                            ${typesHtml}
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        return card;
    }
    
    // Función para mostrar los detalles de un pokémon en un modal
    window.showPokemonDetails = function(pokemonId) {
        showLoading(true);
        $.ajax({
            url: 'api/pokemon.php',
            method: 'GET',
            data: {
                id: pokemonId
            },
            success: function(response) {
                displayPokemonModal(response);
                showLoading(false);
                $('#pokemonModal').modal('show');
            },
            error: function(xhr, status, error) {
                console.error('Error al cargar detalles del pokémon:', error);
                alert('Error al cargar los detalles del pokémon. Por favor, inténtelo de nuevo.');
                showLoading(false);
            }
        });
    };
    
    // Función para mostrar el contenido del modal
    function displayPokemonModal(pokemon) {
        let imageUrl = pokemon.image || `https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/other/official-artwork/${pokemon.id}.png`;
        
        // Obtener tipos
        let typesHtml = '';
        if (pokemon.types && pokemon.types.length > 0) {
            $.each(pokemon.types, function(i, type) {
                typesHtml += `<span class="badge type-badge type-${type}">${type}</span>`;
            });
        } else {
            typesHtml = `<span class="badge type-badge type-normal">normal</span>`;
        }
        
        // Obtener habilidades
        let abilitiesHtml = '<ul class="list-unstyled">';
        if (pokemon.abilities && pokemon.abilities.length > 0) {
            $.each(pokemon.abilities, function(i, ability) {
                abilitiesHtml += `<li>${ability}</li>`;
            });
        } else {
            abilitiesHtml += '<li>No disponible</li>';
        }
        abilitiesHtml += '</ul>';
        
        // Obtener estadísticas
        let statsHtml = '<div class="row">';
        if (pokemon.stats) {
            $.each(pokemon.stats, function(statName, statValue) {
                const percentage = Math.min(100, (statValue / 200) * 100); // Ajustar según el valor máximo esperado
                statsHtml += `
                    <div class="col-12 mb-2">
                        <div class="d-flex justify-content-between">
                            <span>${statName.toUpperCase()}:</span>
                            <span>${statValue}</span>
                        </div>
                        <div class="stat-bar">
                            <div class="stat-value" style="width: ${percentage}%"></div>
                        </div>
                    </div>
                `;
            });
        }
        statsHtml += '</div>';
        
        const modalContent = `
            <div class="text-center">
                <img src="${imageUrl}" class="pokemon-modal-image" alt="${pokemon.name}">
            </div>
            <h3 class="text-center">${pokemon.name} <span class="text-muted">#${String(pokemon.id).padStart(3, '0')}</span></h3>
            <div class="text-center pokemon-types mb-3">
                ${typesHtml}
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h5>Habilidades</h5>
                    ${abilitiesHtml}
                </div>
                <div class="col-md-6">
                    <h5>Estadísticas</h5>
                    ${statsHtml}
                </div>
            </div>
            
            <div class="mt-3">
                <h5>Evoluciones</h5>
                <div id="evolution-chain" class="d-flex justify-content-center">
                    <p class="text-muted">Información de evolución no disponible</p>
                </div>
            </div>
        `;
        
        $('#pokemonModalBody').html(modalContent);
    }
});