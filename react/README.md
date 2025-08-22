# Calendario Cultural - Frontend

Frontend desarrollado con Next.js 14 para el sistema de Calendario Cultural.

## Características

- ✅ **Next.js 14** con TypeScript
- ✅ **PWA** (Progressive Web App)
- ✅ **Tailwind CSS** para estilos
- ✅ **Responsive Design** 
- ✅ **SEO Optimizado**
- ✅ **Banners Publicitarios**
- ✅ **Filtros por País**
- ✅ **Eventos en Tiempo Real**

## Instalación

```bash
cd react
npm install
```

## Desarrollo

```bash
npm run dev
```

Abrir [http://localhost:3000](http://localhost:3000)

## Estructura del Proyecto

```
react/
├── components/          # Componentes reutilizables
│   ├── Layout.tsx      # Layout principal
│   ├── EventCard.tsx   # Tarjeta de evento
│   ├── BannerAd.tsx    # Banner publicitario
│   └── CountrySelector.tsx # Selector de países
├── lib/
│   └── api.ts          # Funciones de API
├── pages/
│   ├── index.tsx       # Página principal
│   └── _app.tsx        # App principal
├── public/             # Archivos estáticos
└── styles/
    └── globals.css     # Estilos globales
```

## API Endpoints

El frontend consume la API PHP ubicada en `/api`:

- `GET /api/eventos` - Lista de eventos
- `GET /api/eventos/{id}` - Detalle de evento
- `GET /api/paises` - Lista de países
- `GET /api/categorias-eventos` - Categorías

## Configuración

Crear archivo `.env.local`:

```
API_BASE_URL=http://localhost/calendario-cultural/api
```

## Build para Producción

```bash
npm run build
npm start
```