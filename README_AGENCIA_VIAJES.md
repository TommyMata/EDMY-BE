# API de Agencia de Viajes

Este es un backend Laravel limpio y básico para una agencia de viajes que ofrece tours y paquetes vacacionales.

## Estructura del Proyecto

### Modelos
- **User** - Usuarios de la plataforma
- **Tour** - Tours/paquetes vacacionales disponibles

### Controladores
- **TourController** - CRUD completo para gestionar tours

### Rutas API

```
GET    /api/v1/tours           - Listar todos los tours (paginado)
POST   /api/v1/tours           - Crear un nuevo tour
GET    /api/v1/tours/{id}      - Obtener detalles de un tour
PUT    /api/v1/tours/{id}      - Actualizar un tour
DELETE /api/v1/tours/{id}      - Eliminar un tour
```

## Instalación

1. Clonar el repositorio
2. `composer install`
3. Copiar `.env.example` a `.env`
4. `php artisan key:generate`
5. Configurar la base de datos en `.env`
6. `php artisan migrate`
7. `php artisan serve`

## Campos del Modelo Tour

- `id` - ID único del tour
- `name` - Nombre del tour
- `description` - Descripción detallada
- `destination` - Destino del viaje
- `price` - Precio por persona (decimal)
- `duration_days` - Duración en días
- `max_capacity` - Capacidad máxima de viajeros
- `start_date` - Fecha de inicio
- `end_date` - Fecha de fin
- `itinerary` - Itinerario en JSON
- `included_services` - Servicios incluidos en JSON
- `image_url` - URL de imagen del tour
- `is_active` - Estado del tour (activo/inactivo)

## Ejemplo de Solicitud

```json
{
  "name": "Tour Por París",
  "description": "Recorrido de 5 días por la ciudad de la luz",
  "destination": "París, Francia",
  "price": 1500.00,
  "duration_days": 5,
  "max_capacity": 30,
  "start_date": "2026-04-01T00:00:00",
  "end_date": "2026-04-05T00:00:00",
  "itinerary": [
    "Día 1: Llegada y tour por la ciudad",
    "Día 2: Visita a la Torre Eiffel",
    "Día 3: Museo del Louvre",
    "Día 4: Versalles",
    "Día 5: Salida"
  ],
  "included_services": [
    "Hospedaje 4 estrellas",
    "Desayuno incluido",
    "Transporte"
  ],
  "image_url": "https://ejemplo.com/paris.jpg",
  "is_active": true
}
```

---

**Nota:** Este proyecto es una base limpia lista para expandirse con más modelos y funcionalidades según sea necesario.
