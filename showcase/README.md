# Taydence Framework Showcase

This directory contains the developer portal and demonstration application for Taydence Framework.

## Local preview

From this directory, run:

```bash
php -S 127.0.0.1:8080 -t public
```

Then open `http://127.0.0.1:8080`.

## Deployment

Configure the hosting service's root directory as `/showcase`. The included Procfile starts the PHP development server on the platform-provided port.

The portal is intentionally separate from the framework package. Framework integration will be added incrementally and only marked as functional after it is wired to real framework components.
