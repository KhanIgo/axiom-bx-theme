# Axiom BX Theme

**Axiom BX Theme** is a universal, customizable theme for 1C-Bitrix CMS with hybrid Twig and PHP template support.

## Features

- 🎨 **Modern Design System** - Built-in CSS variables, responsive grid, and UI components
- 🌗 **Dark Mode Support** - Built-in light/dark theme switching
- 📱 **Fully Responsive** - Mobile-first approach, works on all devices
- 🔄 **Hybrid Architecture** - Support for both Twig and PHP templates
- ⚡ **Performance Optimized** - Vite build system, lazy loading, code splitting
- ♿ **Accessible** - WCAG 2.1 AA compliant
- 🛠 **Developer Friendly** - Modern tooling, hot reload, TypeScript ready

## Requirements

- PHP 7.4+ (8.0+ recommended)
- 1C-Bitrix: Site Management 19.0+
- Node.js 18+
- Composer 2+

## Installation

### Via Composer (recommended)

```bash
composer require axiom/bx-theme
```

### Manual Installation

1. Download the theme files
2. Copy to `local/templates/axiom/`
3. Install dependencies:

```bash
npm install
composer install
```

### Build Assets

```bash
# Development
npm run dev

# Production build
npm run build
```

## Structure

```
local/templates/axiom/
├── assets/
│   ├── css/           # Stylesheets
│   ├── js/            # JavaScript modules
│   ├── images/        # Images
│   └── fonts/         # Fonts
├── components/
│   ├── bitrix/        # Bitrix component templates
│   │   ├── menu/
│   │   ├── news/
│   │   └── ...
│   └── custom/        # Custom components
├── twig/
│   ├── base.twig      # Base template
│   ├── macros/        # Twig macros
│   └── includes/      # Partial templates
├── lib/
│   ├── TemplateEngine.php
│   └── TwigExtension.php
├── header.php
├── footer.php
└── description.php
```

## Usage

### Enable Theme

1. Go to Bitrix Admin Panel
2. Settings → Site Settings → Site Template
3. Select "Axiom" template

### Template Modes

The theme supports three template modes:

- **Auto** (default) - Uses Twig if available, falls back to PHP
- **Twig** - Only Twig templates
- **PHP** - Only PHP templates

Configure in `.settings.php`:

```php
return [
    'templateEngine' => 'auto', // auto|twig|php
];
```

### Using Twig Templates

```twig
{# Extend base template #}
{% extends 'twig/base.twig' %}

{% block title %}Page Title{% endblock %}

{% block content %}
    <h1>{{ pageTitle }}</h1>
    <p>{{ pageContent }}</p>
{% endblock %}
```

### Using Macros

```twig
{# Import macros #}
{% import 'twig/macros/forms.twig' as forms %}
{% import 'twig/macros/navigation.twig' as nav %}

{# Use form macro #}
{{ forms.input('email', '', 'email', 'Email', {required: true}) }}

{# Use navigation macro #}
{{ nav.menu(menuItems, {type: 'horizontal'}) }}
```

### Custom Filters

```twig
{{ post.date|bx_date('d.m.Y') }}
{{ price|bx_currency }}
{{ text|truncate(100) }}
{{ imageId|bx_resize(300, 200) }}
```

### Custom Functions

```twig
{{ bitrix_component('bitrix:news', 'axiom', {...}) }}
{{ bx_option('main', 'site_name') }}
{{ site_url('/contacts/') }}
{{ template_path('images/logo.svg') }}
```

## Configuration

### Theme Settings

Configure in Bitrix Admin Panel → Settings → Theme Settings:

- Logo & Favicon
- Colors (Primary, Accent)
- Typography
- Header settings
- Footer settings
- Social networks
- Contact information

### CSS Variables

Override in your custom CSS:

```css
:root {
    --ax-color-primary: #your-color;
    --ax-font-family-base: 'Your Font', sans-serif;
    --ax-container-width: 1280px;
}
```

## Components

### Included Components

- **Menu** - Multi-level navigation with dropdown
- **News** - News list and detail pages
- **Catalog** - Product catalog and cards
- **Forms** - Contact forms with validation
- **Search** - Live search with autocomplete
- **Slider** - Image carousel (Swiper.js)
- **Accordion** - Expandable content
- **Modal** - Dialog windows
- **Lazy Load** - Image lazy loading

## Development

### Commands

```bash
# Development with hot reload
npm run dev

# Production build
npm run build

# Lint code
npm run lint
npm run stylelint

# Fix linting issues
npm run lint:fix
npm run stylelint:fix

# Run tests
npm run test
```

### File Conventions

- **SCSS**: BEM methodology with `.ax-` prefix
- **JavaScript**: ES6+ modules
- **Twig**: 4 spaces indentation
- **PHP**: PSR-12 coding style

## Browser Support

- Chrome (last 2 versions)
- Firefox (last 2 versions)
- Safari (last 2 versions)
- Edge (last 2 versions)
- Mobile Safari (iOS 12+)
- Chrome Mobile (Android 6+)

## Documentation

- [Installation Guide](docs/INSTALLATION.md)
- [Architecture](docs/ARCHITECTURE.md)
- [Customization Guide](docs/CUSTOMIZATION.md)
- [Components Documentation](docs/COMPONENTS.md)
- [Twig Guide](docs/TWIG_GUIDE.md)

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.



## Credits

- Developed by Axiom Team
- Based on Bitrix CMS
- Built with Vite, SCSS, and Twig

## Links

- [Bitrix Documentation](https://dev.1c-bitrix.ru/)
- [Twig Documentation](https://twig.symfony.com/)
- [Vite Documentation](https://vitejs.dev/)
