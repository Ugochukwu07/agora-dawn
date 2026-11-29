---
paths:
  - 'resources/views/**'
---

# Views

## Follow the Hydrogen Tech Store design system
All UI/UX must follow the design system defined in resources/css/app.css (@theme tokens) — that file is the source of truth for colors, type scale, radius, and shadows. Do not hardcode raw hex/px values that already have a token.

Direction: senior, minimal, institutional, technology-focused. Clarity over decoration, generous whitespace, restrained motion (120-300ms, no parallax/scroll gimmicks). Avoid: gradients, neon, large illustrations, gamified UI, fully-rounded cards, cheap discount badges, crowded layouts.

Tokens: colors `navy`/`navy-dark`/`navy-light`, `accent` (green) + `accent-dark`, `bg`/`surface`/`surface-alt`/`border`, `ink`/`ink-secondary`/`ink-muted`, status `success`/`warning`/`danger`/`info`. Type scale `text-display`/`h1`-`h4`/`body-lg`/`body`/`body-sm`/`caption`, headings use `tracking-heading` + `font-bold`, labels use `tracking-label` + `font-semibold`. Radius: `rounded-button` (7px) for controls, `rounded-card` (10px) for cards/panels. Shadows: `shadow-subtle`/`shadow-card`/`shadow-modal`. Page width: `max-w-page` (1240px). Font is Inter (loaded via `@fonts` in every layout).

Reuse the existing Blade components instead of rebuilding markup: `<x-button variant="primary|secondary|dark|outline-light">`, `<x-badge variant="success|danger|warning|info">`, `<x-product-card :product>`, and `<x-forms.input>`/`<x-forms.textarea>`/`<x-forms.select>`/`<x-forms.checkbox>` for every form field (they wire up label/error/focus states consistently). New components should follow the same @props + $attributes->merge pattern.

Admin UI: navy sidebar (`bg-navy`), white content area, active nav item gets `border-accent` left indicator. Public site: white sticky nav (`partials.nav`) + navy footer (`partials.footer`), both shared across layouts — extend those partials rather than duplicating nav/footer markup per page.
