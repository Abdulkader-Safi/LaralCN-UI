# LaralCN-UI

[![Plumb score](https://plumbphp.dev/badges/safi/laralcn-ui/composite.svg)](https://plumbphp.dev/packages/safi/laralcn-ui)
[![Plumb security score](https://plumbphp.dev/badges/safi/laralcn-ui/security.svg)](https://plumbphp.dev/packages/safi/laralcn-ui)
[![Plumb maintenance score](https://plumbphp.dev/badges/safi/laralcn-ui/maintenance.svg)](https://plumbphp.dev/packages/safi/laralcn-ui)
[![Plumb ecosystem score](https://plumbphp.dev/badges/safi/laralcn-ui/ecosystem.svg)](https://plumbphp.dev/packages/safi/laralcn-ui)
[![Scanned by Plumb](https://plumbphp.dev/badges/safi/laralcn-ui/scanned.svg)](https://plumbphp.dev/packages/safi/laralcn-ui)

A shadcn/ui-style **copy-and-own** component system for Laravel & Blade.

LaralCN-UI is **not** a component library. You do not depend on a runtime package for the components. You pull individual components into your own project as plain `.blade.php` files that you fully own and can edit.

- **41 components and 78 blocks.** Matched to current shadcn/ui (OKLCH theme, Tailwind v4 sizing/variants), including a full composable `sidebar` and the `sidebar-01` block.
- **Pure Blade + Tailwind v4.** No React/Vue, no Alpine, no npm package at all. Interactive components carry their own plain-JavaScript `<script>` in the same file.
- **Two channels.** Install via Artisan CLI, or copy from the website.
- **Yours to edit.** Components live in your source tree. No version coupling.
- **MIT licensed.**

## Channel A: CLI

```bash
composer require --dev safi/laralcn-ui   # once
php artisan ui:init                      # one-time project setup
php artisan ui:add button                # per component
```

```blade
<x-ui.button variant="destructive">Delete</x-ui.button>
```

Commands: `ui:init`, `ui:add`, `ui:add-block`, `ui:list`, `ui:diff`. The CLI is Laravel-only.

## Channel B: copy from the website

Every component has a docs page with a live preview and one-click copyable source. Copy the file into `resources/views/components/ui/`, copy the theme variables once, done. No CLI, no Composer. This is the supported path for plain-Blade and Statamic projects. Multi-file components (e.g. `breadcrumb`, `sidebar`) ship as a Blade namespace — the docs page lists every file with its target path.

## Blocks

Blocks are ready-made, multi-component layouts you copy and own. One command installs a block and every component it uses:

```bash
php artisan ui:add-block sidebar-01
```

All of a block's content is props, so you can fill it from config or a controller without editing the file:

```blade
<x-ui.blocks.sidebar-01
    workspace-name="My Company"
    :nav-groups="[
        ['label' => 'Platform', 'items' => [
            ['label' => 'Dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard', 'active' => true],
        ]],
    ]"
    :user="['name' => auth()->user()->name, 'email' => auth()->user()->email]"
>
    {{ $slot }}
</x-ui.blocks.sidebar-01>
```

The site's [Blocks page](https://laralcn-ui.abdulkadersafi.com/blocks) shows each one with a live preview, its props and its full source.

## Requirements

- Laravel app on Tailwind CSS **v4** (the default `laravel new` setup: CSS-first `@import "tailwindcss"`, `@tailwindcss/vite`, no `tailwind.config.js`).
- `gehrisandro/tailwind-merge-laravel` in the consuming project (so `class="px-8"` correctly overrides a component's built-in `px-4`). `ui:init` detects this and prints the install command.
- No JavaScript package. Interactive components (dialog, dropdown, tabs, …) ship a small `@once` inline `<script>` in their own `.blade.php` file, so a fresh `laravel new` project needs nothing extra.

## Repository layout (monorepo)

| Path                | What                                                |
| ------------------- | --------------------------------------------------- |
| `packages/blade-ui` | the `safi/laralcn-ui` installer package + CLI       |
| `registry/`         | single source of truth: component JSON + sources    |
| `website/`          | Laravel docs/showcase app (dogfoods the components) |
| `docs/`             | `DECISIONS.md` (locked calls), `AUTHORING.md`       |

## Contributing

Read `docs/AUTHORING.md` (the component standard) and `docs/DECISIONS.md` (the locked architectural calls) before proposing components.

## License

MIT © 2026 [AbdulKader Safi](https://abdulkadersafi.com)
