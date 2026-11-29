<?php

declare(strict_types=1);

namespace Safi\LaralcnUi\Console;

use Illuminate\Console\Command;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Composer;
use Safi\LaralcnUi\Console\Concerns\InteractsWithProject;
use Safi\LaralcnUi\Support\ThemeInjector;

final class InitCommand extends Command
{
    use InteractsWithProject;

    protected $signature = "ui:init {--force : Re-publish the config file, overwriting an existing one}";

    protected $description = "One-time LaralCN-UI project setup (idempotent: safe to re-run).";

    private const TAILWIND_MERGE = "gehrisandro/tailwind-merge-laravel";

    public function handle(
        Filesystem $files,
        ThemeInjector $injector,
        Composer $composer,
    ): int
    {
        $this->components->info("LaralCN-UI setup");

        // 1. Publish config (no --force => won't clobber an existing one).
        $this->callSilently(
            "vendor:publish",
            array_filter([
                "--tag" => "laralcn-ui-config",
                "--force" => $this->option("force") ?: null,
            ]),
        );
        $this->line("  <fg=green>✓</> config/laralcn-ui.php");

        // 2. Verify Tailwind v4.
        if ($this->hasTailwindV4()) {
            $this->line("  <fg=green>✓</> Tailwind CSS v4 detected");
        } else {
            $this->warn("  ! Tailwind CSS v4 not detected in package.json.");
            $this->line(
                "    LaralCN-UI targets the default `laravel new` setup (Tailwind v4, CSS-first).",
            );
        }

        // 3. Ensure components directory.
        $componentsPath = $this->componentsBasePath();
        $files->ensureDirectoryExists($componentsPath);
        $this->line(
            "  <fg=green>✓</> " . $this->relative($componentsPath) . "/",
        );

        // 4. Inject theme variables idempotently.
        $themeStub = $files->get(__DIR__ . "/../../resources/stubs/theme.css");
        $status = $injector->inject($this->cssPath(), $themeStub);
        $this->line(
            sprintf(
                "  <fg=green>✓</> theme variables %s in %s",
                $status,
                $this->relative($this->cssPath()),
            ),
        );

        // 5. tailwind-merge dependency. Every component calls it, so a missing
        // package breaks the first render: install it or exit non-zero.
        if ($this->composerHas(self::TAILWIND_MERGE)) {
            $this->line(
                "  <fg=green>✓</> " . self::TAILWIND_MERGE . " installed",
            );
        } elseif (!$this->installTailwindMerge($composer)) {
            $this->newLine();
            $this->error(
                "Components need " .
                    self::TAILWIND_MERGE .
                    " and it is not installed.",
            );
            $this->line(
                "  Run <fg=cyan>composer require " .
                    self::TAILWIND_MERGE .
                    "</>, then re-run <fg=cyan>php artisan ui:init</>.",
            );

            return self::FAILURE;
        }

        // Interactive components carry their own inline <script>, so there is
        // no JS package to install and nothing to report here.

        $this->newLine();
        $this->components->info(
            "Done. Add a component with: php artisan ui:add button",
        );

        return self::SUCCESS;
    }

    /**
     * Offer to run `composer require`. Non-interactive runs (CI, -n) never
     * install anything on their own: they get the failure and the command.
     */
    private function installTailwindMerge(Composer $composer): bool
    {
        if (
            !$this->input->isInteractive() ||
            !$this->confirm(
                self::TAILWIND_MERGE . " is missing. Install it now?",
                true,
            )
        ) {
            return false;
        }

        if (!$composer->requirePackages([self::TAILWIND_MERGE], false, $this->output)) {
            return false;
        }

        $this->line(
            "  <fg=green>✓</> " . self::TAILWIND_MERGE . " installed",
        );

        return true;
    }

    private function hasTailwindV4(): bool
    {
        $pkg = $this->packageJson();

        $version =
            $pkg["devDependencies"]["tailwindcss"] ??
            ($pkg["dependencies"]["tailwindcss"] ?? null);

        if ($this->npmHas("@tailwindcss/vite")) {
            return true;
        }

        return is_string($version) && str_contains($version, "4");
    }

    private function relative(string $absolute): string
    {
        return ltrim(str_replace(base_path(), "", $absolute), "/");
    }
}
