// Clave que usamos para guardar los favoritos en el navegador
var CLAVE_FAVORITOS = 'favoritosMovieReviews';

// Devuelve el arreglo de peliculas favoritas guardadas
function obtenerFavoritos() {
    var datos = localStorage.getItem(CLAVE_FAVORITOS);
    if (datos) {
        return JSON.parse(datos);
    }
    return [];
}

// Guarda el arreglo de favoritos en el navegador
function guardarFavoritos(favoritos) {
    localStorage.setItem(CLAVE_FAVORITOS, JSON.stringify(favoritos));
}

// Revisa si una pelicula (por id) ya esta en favoritos
function esFavorito(id) {
    var favoritos = obtenerFavoritos();
    for (var i = 0; i < favoritos.length; i++) {
        if (favoritos[i].id === id) {
            return true;
        }
    }
    return false;
}

// Agrega la pelicula si no estaba, o la quita si ya estaba
function alternarFavorito(pelicula) {
    var favoritos = obtenerFavoritos();
    var posicion = -1;

    for (var i = 0; i < favoritos.length; i++) {
        if (favoritos[i].id === pelicula.id) {
            posicion = i;
        }
    }

    if (posicion === -1) {
        favoritos.push(pelicula);
    } else {
        favoritos.splice(posicion, 1);
    }

    guardarFavoritos(favoritos);
    actualizarContadorFavoritos();
}

// Pone el numero correcto en el badge del boton "Favoritos"
function actualizarContadorFavoritos() {
    var favoritos = obtenerFavoritos();
    $('.contador-favoritos').text(favoritos.length);
}

// Convierte una calificacion de 0 a 10 en estrellas
function generarEstrellas(calificacion) {
    var llenas = Math.round(calificacion);
    var html = '';
    for (var i = 1; i <= 10; i++) {
        if (i <= llenas) {
            html += '<i class="bi bi-star-fill"></i>';
        } else {
            html += '<i class="bi bi-star"></i>';
        }
    }
    return html;
}

// Da formato de dinero corto, por ejemplo: $138K, $25.0M, $1.2B
function formatearDinero(valor) {
    if (!valor || valor <= 0) {
        return 'N/D';
    }
    if (valor >= 1000000000) {
        return '$' + (valor / 1000000000).toFixed(1) + 'B';
    }
    if (valor >= 1000000) {
        return '$' + (valor / 1000000).toFixed(1) + 'M';
    }
    if (valor >= 1000) {
        return '$' + Math.round(valor / 1000) + 'K';
    }
    return '$' + valor;
}

// La API real y nuestro peliculas.json pueden traer los campos con
// distinto "acomodo". Esta funcion siempre devuelve el mismo formato
// para que el resto del codigo sea sencillo.
function adaptarPelicula(p) {
    return {
        id: p.id,
        primaryTitle: p.primaryTitle || p.originalTitle || 'Sin titulo',
        startYear: p.startYear || '',
        primaryImage: (p.primaryImage && p.primaryImage.url) ? p.primaryImage.url : (p.primaryImage || 'https://placehold.co/300x445?text=Sin+imagen'),
        runtimeMinutes: p.runtimeMinutes || '',
        genres: p.genres || [],
        averageRating: (p.rating && p.rating.aggregateRating) ? p.rating.aggregateRating : (p.averageRating || 0),
        numVotes: (p.rating && p.rating.voteCount) ? p.rating.voteCount : (p.numVotes || 0),
        metascore: p.metascore || null,
        description: p.description || p.plot || 'Sin sinopsis disponible.',
        interests: p.interests || [],
        spokenLanguages: p.spokenLanguages || [],
        countriesOfOrigin: p.countriesOfOrigin || [],
        budget: p.budget || null,
        grossWorldwide: p.grossWorldwide || null,
        contentRating: p.contentRating || 'N/D',
        productionCompanies: p.productionCompanies || [],
        externalLinks: p.externalLinks || [],
        trailer: (p.trailer && p.trailer.url) ? p.trailer.url : (p.trailer || '')
    };
}

// Dibuja las tarjetas dentro del modal de favoritos
function mostrarModalFavoritos() {
    var favoritos = obtenerFavoritos();
    var $contenido = $('#contenidoFavoritos');
    $contenido.empty();

    if (favoritos.length === 0) {
        $contenido.html(
            '<div class="col-12 text-center text-muted py-4">' +
                '<i class="bi bi-heart" style="font-size:2.5rem;"></i>' +
                '<p class="mt-2 mb-0">No tienes peliculas favoritas</p>' +
                '<p class="small">Agrega algunas desde la pagina de inicio</p>' +
            '</div>'
        );
        return;
    }

    favoritos.forEach(function (pelicula) {
        var tarjeta =
            '<div class="col-6 col-md-4 mb-3">' +
                '<div class="card h-100">' +
                    '<img src="' + pelicula.primaryImage + '" class="card-img-top" alt="' + pelicula.primaryTitle + '">' +
                    '<div class="card-body p-2">' +
                        '<h6 class="card-title mb-1">' + pelicula.primaryTitle + '</h6>' +
                        '<p class="small text-muted mb-2">' + pelicula.startYear + ' &nbsp; <span class="text-warning">' + pelicula.averageRating + ' <i class="bi bi-star-fill"></i></span></p>' +
                        '<a href="resena.html?id=' + pelicula.id + '" class="btn btn-primary btn-sm w-100 mb-1"><i class="bi bi-eye"></i> Ver</a>' +
                        '<button class="btn btn-outline-danger btn-sm w-100 btn-quitar-favorito" data-id="' + pelicula.id + '"><i class="bi bi-x-lg"></i></button>' +
                    '</div>' +
                '</div>' +
            '</div>';
        $contenido.append(tarjeta);
    });
}

// Estas cosas se preparan en cuanto la pagina carga (aplica a las dos paginas)
$(document).ready(function () {
    actualizarContadorFavoritos();

    // Cuando se abre el modal, se dibuja el contenido actualizado
    $('#modalFavoritos').on('show.bs.modal', function () {
        mostrarModalFavoritos();
    });

    // Quitar un favorito desde el modal (delegacion porque las tarjetas se crean con JS)
    $('#contenidoFavoritos').on('click', '.btn-quitar-favorito', function () {
        var id = $(this).data('id');
        var favoritos = obtenerFavoritos().filter(function (p) {
            return p.id !== id;
        });
        guardarFavoritos(favoritos);
        actualizarContadorFavoritos();
        mostrarModalFavoritos();
    });

    // Eliminar todos los favoritos de una vez
    $('#btnEliminarTodos').on('click', function () {
        guardarFavoritos([]);
        actualizarContadorFavoritos();
        mostrarModalFavoritos();
    });
});
