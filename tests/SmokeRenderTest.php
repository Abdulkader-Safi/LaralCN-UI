<?php

declare(strict_types=1);

use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Blade;

beforeEach(function () {
    $this->files = new Filesystem();

    // Standard Laravel component discovery path: resources/views/components/ui
    // => <x-ui.*>. This mirrors exactly how a real consumer's project resolves
    // the installed files (config default components_path).
    $this->uiPath = resource_path("views/components/ui");
    $this->files->ensureDirectoryExists($this->uiPath);

    // Install each component the way FileInstaller does: copy every files[].source
    // to files[].path under the components dir. This honours namespaced/multi-file
    // components (e.g. sidebar/*.blade.php => <x-ui.sidebar.*>), not just basenames.
    foreach (
        array_merge(
            glob($this->registryPath() . "/components/*/component.json"),
            glob($this->registryPath() . "/blocks/*/component.json"),
        )
        as $manifest
    ) {
        $dir = dirname($manifest);
        $component = json_decode((string) file_get_contents($manifest), true);

        foreach ($component["files"] as $file) {
            $target = $this->uiPath . "/" . ltrim($file["path"], "/");
            $this->files->ensureDirectoryExists(dirname($target));
            $this->files->copy($dir . "/" . $file["source"], $target);
        }
    }
});

afterEach(function () {
    $this->files->deleteDirectory(resource_path("views/components/ui"));
});

it("renders the simple components without errors", function (
    string $tag,
    string $body,
) {
    $html = Blade::render("<x-ui.{$tag}>{$body}</x-ui.{$tag}>");

    expect(trim($html))->not->toBeEmpty();
})->with([
    ["button", "Save"],
    ["badge", "New"],
    ["label", "Email"],
    ["textarea", ""],
    ["select", "<option>One</option>"],
    ["card", "Body"],
    ["alert", "Heads up"],
    ["table", "<tbody><tr><td>x</td></tr></tbody>"],
    ["toggle", "Bold"],
    ["aspect-ratio", "<span>Body</span>"],
    ["scroll-area", "<p>Body</p>"],
]);

it("renders self-closing-style components", function (string $tag) {
    $html = Blade::render("<x-ui.{$tag} />");

    expect(trim($html))->not->toBeEmpty();
})->with([
    "input",
    "checkbox",
    "radio",
    "separator",
    "avatar",
    "skeleton",
    "progress",
    "slider",
]);

it("renders compound (namespaced, multi-file) components", function (
    string $markup,
) {
    $html = Blade::render($markup);

    expect(trim($html))->not->toBeEmpty();
})->with([
    ['<x-ui.date-picker name="due_at" value="2026-12-01" min="2026-11-01" max="2027-01-31" mode="single" placeholder="Pick a date" />'],
    ['<x-ui.data-table :columns="[\'email\' => \'Email\']" :rows="[[\'id\' => 1, \'email\' => \'a@example.com\']]" sortable selectable searchable :per-page="10" />'],
    ['<x-ui.file-upload name="attachments[]" multiple accept=".png,.jpg,.pdf" max-size="10MB" />'],
    ['<x-ui.combobox name="framework" :options="[\'laravel\' => \'Laravel\', \'rails\' => \'Rails\']" value="rails" />'],
    ['<x-ui.command :groups="[\'Pages\' => [[\'label\' => \'Profile\', \'href\' => \'/profile\', \'shortcut\' => \'⌘P\']], \'Actions\' => [[\'label\' => \'New invoice\', \'value\' => \'new-invoice\']]]" />'],
    ['<x-ui.stepper :steps="[\'Account\', [\'title\' => \'Billing\', \'description\' => \'Plan\'], \'Confirm\']" :current="2" :error="3" orientation="vertical" />'],
    "collapsible" => [
        "<x-ui.collapsible><x-ui.collapsible.trigger>Toggle</x-ui.collapsible.trigger><x-ui.collapsible.content>Body</x-ui.collapsible.content></x-ui.collapsible>",
    ],
    "breadcrumb" => [
        '<x-ui.breadcrumb><x-ui.breadcrumb.list><x-ui.breadcrumb.item><x-ui.breadcrumb.link href="#">Home</x-ui.breadcrumb.link></x-ui.breadcrumb.item><x-ui.breadcrumb.separator /><x-ui.breadcrumb.item><x-ui.breadcrumb.page>Now</x-ui.breadcrumb.page></x-ui.breadcrumb.item></x-ui.breadcrumb.list></x-ui.breadcrumb>',
    ],
    "carousel" => [
        '<x-ui.carousel><x-ui.carousel.item>One</x-ui.carousel.item><x-ui.carousel.item>Two</x-ui.carousel.item></x-ui.carousel>',
    ],
    "toggle-group" => [
        '<x-ui.toggle-group name="align" variant="outline"><x-ui.toggle-group.item value="left" :pressed="true">Left</x-ui.toggle-group.item><x-ui.toggle-group.item value="right">Right</x-ui.toggle-group.item></x-ui.toggle-group>',
    ],
    "pagination" => [
        '<x-ui.pagination><x-ui.pagination.content><x-ui.pagination.item><x-ui.pagination.previous href="#" /></x-ui.pagination.item><x-ui.pagination.item><x-ui.pagination.link href="#" :is-active="true">1</x-ui.pagination.link></x-ui.pagination.item><x-ui.pagination.item><x-ui.pagination.ellipsis /></x-ui.pagination.item><x-ui.pagination.item><x-ui.pagination.next href="#" /></x-ui.pagination.item></x-ui.pagination.content></x-ui.pagination>',
    ],
    "sidebar" => [
        '<x-ui.sidebar.provider><x-ui.sidebar><x-ui.sidebar.header>H</x-ui.sidebar.header><x-ui.sidebar.content><x-ui.sidebar.group><x-ui.sidebar.group-label>Group</x-ui.sidebar.group-label><x-ui.sidebar.menu><x-ui.sidebar.menu-item><x-ui.sidebar.menu-button :is-active="true" tooltip="Home" href="#">Home</x-ui.sidebar.menu-button><x-ui.sidebar.menu-badge>3</x-ui.sidebar.menu-badge></x-ui.sidebar.menu-item></x-ui.sidebar.menu></x-ui.sidebar.group></x-ui.sidebar.content><x-ui.sidebar.footer>F</x-ui.sidebar.footer><x-ui.sidebar.rail /></x-ui.sidebar><x-ui.sidebar.inset><x-ui.sidebar.trigger />Main</x-ui.sidebar.inset></x-ui.sidebar.provider>',
    ],
]);

// NOTE: `sheet` (and dialog/alert-dialog/dropdown-menu/hover-card/tooltip/
// toast) are overlays driven by a trigger slot — excluded from smoke rendering
// like the rest of the overlay family; their behaviour is exercised in the
// browser, not Blade::render.

it(
    "lets a consumer class override the built-in one (tailwind-merge works)",
    function () {
        $html = Blade::render('<x-ui.button class="px-10">Go</x-ui.button>');

        expect($html)->toContain("px-10")->not->toContain("px-4"); // built-in default padding was replaced
    },
);

it("applies the destructive variant", function () {
    $html = Blade::render(
        '<x-ui.button variant="destructive">Delete</x-ui.button>',
    );

    expect($html)->toContain("bg-destructive");
});

it("drives navbar and footer content from props", function () {
    $html = Blade::render(<<<'BLADE'
        <x-ui.blocks.footer-01 brand="Acme Co" brand-href="https://acme.test"
            :columns="[['title' => 'Product', 'links' => [['label' => 'Pricing', 'href' => '/pricing'], 'Changelog']]]"
            :socials="[['label' => 'GitHub', 'href' => 'https://github.com/acme', 'icon' => 'x']]"
            :legal="[['label' => 'Imprint', 'href' => '/imprint']]" copyright="© 2026 Acme Co" />
        BLADE);

    // Everything passed in shows up, ...
    foreach (
        [
            "Acme Co",
            "https://acme.test",
            "Product",
            "Pricing",
            "/pricing",
            "Changelog",
            "GitHub",
            "https://github.com/acme",
            "Imprint",
            "/imprint",
            "© 2026 Acme Co",
        ]
        as $needle
    ) {
        expect($html)->toContain($needle);
    }

    // ... and none of the placeholder defaults survive.
    foreach (["LaralCN", "Column One", "Link One", "Cookies Settings"] as $stale) {
        expect($html)->not->toContain($stale);
    }
});

it("renders a navbar action as a link when the action has an href", function () {
    $html = Blade::render(
        '<x-ui.blocks.navbar-01 :actions="[[\'label\' => \'Book a demo\', \'href\' => \'/demo\']]" />',
    );

    expect($html)->toContain('<a href="/demo"')->toContain("Book a demo");
});

it("fills sidebar-01 from props and leaves no demo content behind", function () {
    $level = ob_get_level();
    $html = Blade::render(
        <<<'BLADE'
        <x-ui.blocks.sidebar-01
            workspace-name="My Company"
            :workspace-plan="false"
            :workspaces="[['label' => 'Side project', 'href' => '/teams/2']]"
            :nav-groups="[['label' => 'Shop', 'items' => [
                ['label' => 'Orders', 'href' => '/orders', 'icon' => 'cart', 'active' => true, 'badge' => 0],
                ['label' => 'Reports', 'children' => [['label' => 'Sales', 'href' => '/sales', 'active' => true]]],
            ]]]"
            :user="['name' => 'Rana Khoury', 'email' => 'rana@example.com']"
            :user-links="[['label' => 'Log out', 'href' => '/logout', 'method' => 'post']]"
            :breadcrumbs="[['label' => 'Home', 'href' => '/home'], 'Orders']"
        ><p>Page body</p></x-ui.blocks.sidebar-01>
        BLADE
        ,
    );
    while (ob_get_level() > $level) {
        ob_end_clean();
    }

    expect($html)
        ->toContain("My Company", 'href="/teams/2"', 'href="/orders"', 'aria-current="page"')
        ->toContain("RK", 'action="/logout"', 'name="_token"', 'href="/home"', "Page body")
        // A group with an active child starts open, and a badge of 0 still shows.
        ->toMatch('/data-ui-collapsible data-state="open"/')
        ->toMatch('/data-sidebar="menu-badge"[^>]*>\\s*0\\s*</');

    foreach (["Acme", "Enterprise", "Lifecycle", "shadcn", "m@example.com", "Data Fetching", "data-ui-theme-toggle"] as $demo) {
        expect($html)->not->toContain($demo);
    }
});

it("drops the sidebar-01 switcher and footer when asked", function () {
    $level = ob_get_level();
    $html = Blade::render(
        '<x-ui.blocks.sidebar-01 :workspaces="[]" workspace-href="/app" :user="false" :breadcrumbs="[]" />',
    );
    while (ob_get_level() > $level) {
        ob_end_clean();
    }

    expect($html)
        ->toContain('href="/app"')
        ->not->toContain("data-ui-dropdown-trigger aria-expanded")
        ->not->toContain("m@example.com");
});

it("renders every registered block end-to-end", function (string $name) {
    $html = Blade::render("<x-ui.blocks.{$name} />");

    expect(trim($html))->not->toBeEmpty();
})->with(
    array_map(
        fn(string $path): string => basename(dirname($path)),
        glob(dirname(__DIR__) . "/registry/blocks/*/component.json"),
    ),
);

it("positions start and end sides logically and keeps left and right physical", function (
    string $markup,
    array $present,
    array $absent,
) {
    // Rendering an overlay with a named trigger slot outside a full view render
    // leaves an output buffer open (the reason the smoke test above skips
    // overlays). Close whatever it left so the class assertions still run.
    $level = ob_get_level();
    $html = Blade::render($markup);
    while (ob_get_level() > $level) {
        ob_end_clean();
    }

    foreach ($present as $class) {
        expect($html)->toContain($class);
    }
    foreach ($absent as $class) {
        expect($html)->not->toContain($class);
    }
})->with([
    "sheet defaults to end" => [
        '<x-ui.sheet><x-slot:trigger><button>Open</button></x-slot:trigger>Body</x-ui.sheet>',
        ["end-0", "border-s", "rtl:-translate-x-full"],
        ["right-0"],
    ],
    "sheet left stays physical" => [
        '<x-ui.sheet side="left"><x-slot:trigger><button>Open</button></x-slot:trigger>Body</x-ui.sheet>',
        ["left-0", "border-r"],
        ["rtl:translate-x-full"],
    ],
    "sidebar defaults to start" => [
        '<x-ui.sidebar.provider><x-ui.sidebar>Nav</x-ui.sidebar></x-ui.sidebar.provider>',
        ["start-0", "border-e", 'data-side="start"'],
        ["left-0"],
    ],
    "tooltip end" => [
        '<x-ui.tooltip text="Hi" side="end"><button>x</button></x-ui.tooltip>',
        ["start-full", "ms-2"],
        ["left-full"],
    ],
]);
