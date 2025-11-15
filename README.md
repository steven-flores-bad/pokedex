# Pokédex Web Application

Una aplicación web para explorar y buscar información sobre Pokémon usando PHP, Bootstrap 5, jQuery y la API de Pokémon.

## Características

- Búsqueda de Pokémon por nombre o número
- Visualización de información detallada de cada Pokémon
- Paginación para navegar por la Pokédex
- Interfaz responsive construida con Bootstrap 5
- Diseño intuitivo y moderno

## Tecnologías utilizadas

- PHP 7.4+ o PHP 8+
- Bootstrap 5 (CSS y JS)
- jQuery
- API de Pokémon (PokéAPI)
- Patrón de diseño MVC básico

## Requisitos

- Servidor web con soporte para PHP 7.4 o superior
- Extensión cURL de PHP (para realizar peticiones HTTP)
- Acceso a Internet (para consumir la API externa)

## Instalación

1. Clonar o descargar este repositorio en el directorio de tu servidor web (por ejemplo, en `htdocs` si estás usando XAMPP).

2. Asegurarte de que tu servidor web esté corriendo (Apache, por ejemplo).

3. La aplicación no requiere base de datos, ya que consume datos directamente de la API de Pokémon.

4. Acceder a la aplicación a través de tu navegador web en la dirección:
   ```
   http://localhost/pokedex
   ```

## Configuración adicional (Opcional)

Si deseas instalar Guzzle para mejorar el manejo de peticiones HTTP:

1. Asegúrate de tener Composer instalado en tu sistema.
2. Desde la raíz del proyecto, ejecuta:
   ```
   composer install
   ```
3. Esto instalará Guzzle y otras dependencias si las hubiera.

## Uso

1. En la página principal, puedes ver una lista de Pokémon con paginación.
2. Utiliza el campo de búsqueda para encontrar un Pokémon específico por nombre o número.
3. Haz clic en cualquier tarjeta de Pokémon para ver información detallada en un modal.
4. Usa los botones de paginación para navegar por la Pokédex.

## Estructura del proyecto

```
pokedex/
│
├── css/
│   └── style.css          # Estilos personalizados
├── js/
│   └── main.js            # Lógica de frontend con jQuery
├── api/
│   ├── pokemon.php        # API para obtener lista de Pokémon
│   └── search.php         # API para búsqueda de Pokémon
├── src/
│   ├── PokemonAPI.php     # Clase para interactuar con la API de Pokémon
│   └── HttpClient.php     # Cliente HTTP personalizado
├── index.php              # Página principal
├── autoload.php           # Autoloader personalizado
└── composer.json          # Configuración de dependencias PHP
```

## Personalización

Puedes personalizar la apariencia modificando:
- `css/style.css` - Para estilos personalizados
- `js/main.js` - Para comportamiento personalizado
- `index.php` - Para estructura HTML

## Solución de problemas

- Si la aplicación no carga correctamente, asegúrate de que tu servidor web esté corriendo y que los archivos estén en el directorio correcto.
- Si las imágenes no se muestran, verifica tu conexión a Internet ya que se cargan desde un servicio externo.
- Si tienes problemas con las peticiones AJAX, verifica que los archivos en el directorio `api/` tengan los permisos correctos.

## Créditos

- API de datos: [PokéAPI](https://pokeapi.co/)
- Framework CSS: [Bootstrap 5](https://getbootstrap.com/)
- Biblioteca JS: [jQuery](https://jquery.com/)
- Iconos: [Bootstrap Icons](https://icons.getbootstrap.com/)

## Licencia

Este proyecto es de código abierto y está disponible bajo la licencia MIT.