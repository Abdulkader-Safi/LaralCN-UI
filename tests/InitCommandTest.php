<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Composer;
use Safi\LaralcnUi\Support\ThemeInjector;

// The Testbench app's composer.json does not require tailwind-merge, so every
// run here takes the "missing" branch. Composer is mocked: nothing installs.
const PROMPT = "gehrisandro/tailwind-merge-laravel is missing. Install it now?";

beforeEach(function () {
    $this->files = new Filesystem();
    $this->composer = $this->mock(Composer::class);
});

it("creates the components directory and injects theme variables", function () {
    $this->composer->shouldReceive("requirePackages")->once()->andReturn(true);

    $this->artisan("ui:init")
        ->expectsConfirmation(PROMPT, "yes")
        ->assertSuccessful();

    expect(
        $this->files->isDirectory($this->sandboxPath("components")),
    )->toBeTrue();

    $css = $this->sandboxPath("app.css");
    expect($this->files->exists($css))->toBeTrue();
    expect($this->files->get($css))
        ->toContain(ThemeInjector::START)
        ->toContain("--primary")
        ->toContain("@theme inline")
        ->toContain("@custom-variant dark (&:where(.dark, .dark *));");
});

it("is idempotent across repeated runs", function () {
    $this->composer->shouldReceive("requirePackages")->twice()->andReturn(true);

    $this->artisan("ui:init")->expectsConfirmation(PROMPT, "yes")->assertSuccessful();
    $this->artisan("ui:init")->expectsConfirmation(PROMPT, "yes")->assertSuccessful();

    $contents = $this->files->get($this->sandboxPath("app.css"));

    expect(substr_count($contents, ThemeInjector::START))->toBe(1);
    expect(substr_count($contents, ThemeInjector::END))->toBe(1);
});

it("fails when the user declines to install tailwind-merge", function () {
    $this->composer->shouldNotReceive("requirePackages");

    $this->artisan("ui:init")
        ->expectsConfirmation(PROMPT, "no")
        ->expectsOutputToContain("composer require gehrisandro/tailwind-merge-laravel")
        ->assertFailed();
});

it("fails without prompting when run non-interactively", function () {
    $this->composer->shouldNotReceive("requirePackages");

    $this->artisan("ui:init", ["--no-interaction" => true])->assertFailed();

    // The earlier steps still ran, so a re-run after installing finishes setup.
    expect($this->files->exists($this->sandboxPath("app.css")))->toBeTrue();
});

it("fails when composer require fails", function () {
    $this->composer->shouldReceive("requirePackages")->once()->andReturn(false);

    $this->artisan("ui:init")
        ->expectsConfirmation(PROMPT, "yes")
        ->assertFailed();
});
