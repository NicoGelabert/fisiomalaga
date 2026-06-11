# FisioMálaga

Web para clínica de fisioterapia en Málaga. Incluye directorio de servicios/tratamientos, artículos de salud, talleres grupales y asistente IA conversacional.

Basado en la arquitectura de [La Malaguía](../lamalaguia).

## Entidades

| Entidad | Tabla | Descripción |
|---|---|---|
| `Especialidad` | `especialidades` | Categorías de tratamiento |
| `Servicio` | `servicios` | Tratamientos ofrecidos (duración, precio) |
| `Articulo` | `articulos` | Consejos y artículos de salud |
| `Taller` | `talleres` | Clases y talleres grupales |

## Instalación

```bash
cd fisiomalaga
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan serve
npm run dev
```

Configurá `GROQ_API_KEY` en `.env` para el chat con IA.
