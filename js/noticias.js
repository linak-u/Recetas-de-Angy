// Script para cargar noticias desde JSON
document.addEventListener('DOMContentLoaded', function() {
    cargarNoticias();
});

function cargarNoticias() {
    fetch('/api/noticias.php')
        .then(response => {
            if (!response.ok) {
                throw new Error('Error al cargar las noticias');
            }
            return response.json();
        })
        .then(data => {
            mostrarNoticias(data.noticias);
        })
        .catch(error => {
            console.error('Error:', error);
            const contenedor = document.getElementById('news-container');
            if (contenedor) {
                contenedor.textContent = 'No se pudieron cargar las noticias en este momento.';
            }
        });
}

function mostrarNoticias(noticias) {
    const contenedor = document.getElementById('news-container');
    if (!contenedor) return;
    contenedor.innerHTML = '';

    if (!Array.isArray(noticias) || noticias.length === 0) {
        const p = document.createElement('p');
        p.textContent = 'No hay noticias disponibles.';
        contenedor.appendChild(p);
        return;
    }

    noticias.forEach(noticia => {
        const articuloNoticia = document.createElement('article');
        articuloNoticia.classList.add('news-card');

        const date = document.createElement('span');
        date.className = 'news-date';
        date.textContent = noticia.fecha || '';

        const author = document.createElement('span');
        author.className = 'news-author';
        const nombreAutor = noticia.autor_nombre || '';
        const apellidosAutor = noticia.autor_apellidos || '';
        author.textContent = nombreAutor || apellidosAutor ? `Por ${nombreAutor} ${apellidosAutor}`.trim() : '';

        const content = document.createElement('div');
        content.className = 'news-content';
        const h3 = document.createElement('h3');
        h3.textContent = noticia.titulo || '';
        const dateWrapper = document.createElement('div');
        dateWrapper.className = 'news-meta';
        dateWrapper.appendChild(date);
        if (author.textContent) {
            dateWrapper.appendChild(author);
        }

        const p = document.createElement('p');
        p.textContent = noticia.texto || '';

        content.appendChild(h3);
        content.appendChild(dateWrapper);
        content.appendChild(p);

        if (noticia.imagen) {
            const image = document.createElement('img');
            image.src = noticia.imagen.startsWith('http') ? noticia.imagen : './imagenescocina/' + noticia.imagen;
            image.alt = noticia.titulo || 'Noticia';
            image.className = 'news-image';
            articuloNoticia.appendChild(image);
        }

        articuloNoticia.appendChild(content);

        contenedor.appendChild(articuloNoticia);
    });
}
