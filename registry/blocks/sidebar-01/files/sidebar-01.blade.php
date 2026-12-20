{{--
    Every piece of content is a prop, so one layout file can feed this shell
    from config or a controller. A link is either a plain string or
    ['label' => ..., 'href' => ...].
    A nav group is ['label' =>, 'items' => [...]]. An item is a link that also
    takes 'icon', 'active', 'badge' and 'children' (a list of links, shown as a
    collapsible submenu; 'open' sets its first state, and it starts open when a
    child is active). 'icon' is a key of the $icons map below: 'dashboard',
    'chart', 'file', 'users', 'folder', 'calendar', 'inbox', 'cart', 'card',
    'settings', 'help' or 'home'. For a mark of your own pass 'svg' with the
    svg markup instead. It prints unescaped, so never build it from user input.
    A user link with 'method' => 'post' renders a form with a CSRF token, which
    is what Laravel's logout route expects. 'separator' => true draws a line
    above a link.
    Pass :workspaces="[]" to turn the switcher into a plain link to
    workspace-href, and :user="false" to drop the footer.
    side is start or end, collapsible is icon, offcanvas or none.
    Your page goes in the default slot. Two named slots are optional: logo, and
    actions for the end of the top bar.

    <x-ui.blocks.sidebar-01
        workspace-name="My Company"
        workspace-plan="Pro"
        :workspaces="[
            ['label' => 'My Company', 'href' => '/teams/1'],
            ['label' => 'Side project', 'href' => '/teams/2'],
        ]"
        :nav-groups="[
            ['label' => 'Platform', 'items' => [
                ['label' => 'Dashboard', 'href' => route('dashboard'), 'icon' => 'dashboard', 'active' => request()->routeIs('dashboard')],
                ['label' => 'Orders', 'href' => route('orders.index'), 'icon' => 'cart', 'badge' => $openOrders],
                ['label' => 'Reports', 'icon' => 'chart', 'children' => [
                    ['label' => 'Sales', 'href' => '/reports/sales'],
                    ['label' => 'Stock', 'href' => '/reports/stock'],
                ]],
            ]],
        ]"
        :user="['name' => auth()->user()->name, 'email' => auth()->user()->email]"
        :user-links="[
            ['label' => 'Account', 'href' => '/account'],
            ['label' => 'Log out', 'href' => route('logout'), 'method' => 'post', 'separator' => true],
        ]"
        :breadcrumbs="[
            ['label' => 'Home', 'href' => '/'],
            'Dashboard',
        ]"
    />
--}}
@props([
    'side' => 'start',
    'collapsible' => 'icon',
    'open' => true,
    'workspaceName' => 'Acme Inc',
    'workspacePlan' => 'Enterprise',
    'workspaceHref' => '#',
    'workspacesLabel' => 'Teams',
    'workspaces' => ['Acme Inc', 'Acme Corp.', 'Evil Corp.'],
    'navGroups' => [
        [
            'label' => 'Platform',
            'items' => [
                ['label' => 'Dashboard', 'icon' => 'dashboard', 'active' => true],
                ['label' => 'Lifecycle', 'icon' => 'chart', 'badge' => '12'],
                [
                    'label' => 'Documents',
                    'icon' => 'file',
                    'open' => true,
                    'children' => ['Data Library', 'Reports', 'Word Assistant'],
                ],
                ['label' => 'Team', 'icon' => 'users'],
            ],
        ],
    ],
    'user' => ['name' => 'shadcn', 'email' => 'm@example.com', 'avatar' => null],
    'userLinks' => [
        'Account',
        'Billing',
        'Notifications',
        ['label' => 'Log out', 'separator' => true],
    ],
    'breadcrumbs' => ['Building Your Application', 'Data Fetching'],
])

@php
    $link = static fn($item): array => is_array($item)
        ? $item + ['href' => '#']
        : ['label' => $item, 'href' => '#'];

    // Inner markup only; the svg element around them is written once below.
    $icons = [
        'dashboard' =>
            '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'chart' => '<path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/>',
        'file' =>
            '<path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/>',
        'users' =>
            '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'folder' =>
            '<path d="M20 20a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.9a2 2 0 0 1-1.69-.9L9.6 3.9A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2Z"/>',
        'calendar' =>
            '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/>',
        'inbox' =>
            '<path d="M22 12h-6l-2 3h-4l-2-3H2"/><path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"/>',
        'cart' =>
            '<circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>',
        'card' => '<rect width="20" height="14" x="2" y="5" rx="2"/><path d="M2 10h20"/>',
        'settings' =>
            '<path d="M20 7h-9"/><path d="M14 17H5"/><circle cx="17" cy="17" r="3"/><circle cx="7" cy="7" r="3"/>',
        'help' =>
            '<circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><path d="M12 17h.01"/>',
        'home' =>
            '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        // Used when an item names no icon: the collapsed rail shows icons only,
        // so an item without one would leave a blank row.
        'dot' => '<circle cx="12" cy="12" r="4"/>',
    ];

    $atEnd = in_array($side, ['end', 'right'], true);
    $menuAlign = $atEnd ? 'end' : 'start';

    $initials = static fn(string $name): string => mb_strtoupper(
        implode('', array_map(
            static fn(string $word): string => mb_substr($word, 0, 1),
            array_slice(preg_split('/\s+/', trim($name)) ?: [], 0, 2),
        )),
    );

    $menuItem =
        'flex w-full items-center gap-2 rounded-sm px-2 py-1.5 text-start text-sm outline-none hover:bg-accent hover:text-accent-foreground focus-visible:bg-accent focus-visible:text-accent-foreground';
@endphp

{{-- The panel itself is fixed; reversing the row moves the space it reserves. --}}
<x-ui.sidebar.provider :open="$open"
    {{ $attributes->class(['flex-row-reverse' => $atEnd]) }}>
    <x-ui.sidebar :side="$side" :collapsible="$collapsible">
        {{-- Header: workspace switcher --}}
        <x-ui.sidebar.header>
            <x-ui.sidebar.menu>
                <x-ui.sidebar.menu-item class="[&>[data-ui-dropdown]]:block">
                    @if ($workspaces)
                        <x-ui.dropdown-menu :align="$menuAlign" class="min-w-56">
                            <x-slot:trigger>
                                <x-ui.sidebar.menu-button size="lg"
                                    class="group-data-[state=open]/dropdown:bg-sidebar-accent group-data-[state=open]/dropdown:text-sidebar-accent-foreground">
                                    <div
                                        class="flex aspect-square size-8 shrink-0 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground">
                                        {{ $logo ?? '' }}
                                        @empty($logo)
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" class="size-4"
                                                aria-hidden="true">
                                                <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                                                <path d="m2 17 10 5 10-5" />
                                                <path d="m2 12 10 5 10-5" />
                                            </svg>
                                        @endempty
                                    </div>
                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <span class="truncate font-medium">{{ $workspaceName }}</span>
                                        @if ($workspacePlan)
                                            <span
                                                class="truncate text-xs text-muted-foreground">{{ $workspacePlan }}</span>
                                        @endif
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="ms-auto size-4" aria-hidden="true">
                                        <path d="m7 15 5 5 5-5" />
                                        <path d="m7 9 5-5 5 5" />
                                    </svg>
                                </x-ui.sidebar.menu-button>
                            </x-slot:trigger>

                            @if ($workspacesLabel)
                                <div class="px-2 py-1.5 text-xs text-muted-foreground">
                                    {{ $workspacesLabel }}</div>
                            @endif
                            @foreach (array_map($link, $workspaces) as $entry)
                                <a href="{{ $entry['href'] }}" role="menuitem"
                                    class="{{ $menuItem }}">{{ $entry['label'] }}</a>
                            @endforeach
                        </x-ui.dropdown-menu>
                    @else
                        <x-ui.sidebar.menu-button size="lg" :href="$workspaceHref">
                            <div
                                class="flex aspect-square size-8 shrink-0 items-center justify-center rounded-lg bg-sidebar-primary text-sidebar-primary-foreground">
                                {{ $logo ?? '' }}
                                @empty($logo)
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="size-4" aria-hidden="true">
                                        <path d="M12 2 2 7l10 5 10-5-10-5Z" />
                                        <path d="m2 17 10 5 10-5" />
                                        <path d="m2 12 10 5 10-5" />
                                    </svg>
                                @endempty
                            </div>
                            <div class="grid flex-1 text-start text-sm leading-tight">
                                <span class="truncate font-medium">{{ $workspaceName }}</span>
                                @if ($workspacePlan)
                                    <span
                                        class="truncate text-xs text-muted-foreground">{{ $workspacePlan }}</span>
                                @endif
                            </div>
                        </x-ui.sidebar.menu-button>
                    @endif
                </x-ui.sidebar.menu-item>
            </x-ui.sidebar.menu>
        </x-ui.sidebar.header>

        {{-- Navigation --}}
        <x-ui.sidebar.content>
            @foreach ($navGroups as $group)
                <x-ui.sidebar.group>
                    @if ($group['label'] ?? null)
                        <x-ui.sidebar.group-label>{{ $group['label'] }}</x-ui.sidebar.group-label>
                    @endif
                    <x-ui.sidebar.menu>
                        @foreach (array_map($link, $group['items'] ?? []) as $item)
                            @php
                                $children = array_map($link, $item['children'] ?? []);
                                $active = (bool) ($item['active'] ?? false);
                                $expanded = $item['open'] ?? in_array(true, array_column($children, 'active'), true);
                            @endphp
                            <x-ui.sidebar.menu-item>
                                @if ($children)
                                    <x-ui.collapsible :open="$expanded">
                                        <x-ui.sidebar.menu-button :is-active="$active"
                                            :tooltip="$item['label']"
                                            data-ui-collapsible-trigger>
                                            @if ($item['svg'] ?? null)
                                                {!! $item['svg'] !!}
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    aria-hidden="true">{!! $icons[$item['icon'] ?? 'dot'] ?? $icons['dot'] !!}</svg>
                                            @endif
                                            <span>{{ $item['label'] }}</span>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="ms-auto transition-transform duration-200 rtl:rotate-180 group-data-[state=open]/collapsible:rotate-90"
                                                aria-hidden="true">
                                                <path d="m9 18 6-6-6-6" />
                                            </svg>
                                        </x-ui.sidebar.menu-button>
                                        <x-ui.collapsible.content>
                                            <x-ui.sidebar.menu-sub>
                                                @foreach ($children as $child)
                                                    <x-ui.sidebar.menu-sub-item>
                                                        <x-ui.sidebar.menu-sub-button
                                                            :href="$child['href']"
                                                            :is-active="$child['active'] ?? false"
                                                            :aria-current="($child['active'] ?? false) ? 'page' : null"><span>{{ $child['label'] }}</span></x-ui.sidebar.menu-sub-button>
                                                    </x-ui.sidebar.menu-sub-item>
                                                @endforeach
                                            </x-ui.sidebar.menu-sub>
                                        </x-ui.collapsible.content>
                                    </x-ui.collapsible>
                                @else
                                    <x-ui.sidebar.menu-button :href="$item['href']"
                                        :is-active="$active" :tooltip="$item['label']"
                                        :aria-current="$active ? 'page' : null">
                                        @if ($item['svg'] ?? null)
                                            {!! $item['svg'] !!}
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                aria-hidden="true">{!! $icons[$item['icon'] ?? 'dot'] ?? $icons['dot'] !!}</svg>
                                        @endif
                                        <span>{{ $item['label'] }}</span>
                                    </x-ui.sidebar.menu-button>
                                    @if (filled($item['badge'] ?? null))
                                        <x-ui.sidebar.menu-badge>{{ $item['badge'] }}</x-ui.sidebar.menu-badge>
                                    @endif
                                @endif
                            </x-ui.sidebar.menu-item>
                        @endforeach
                    </x-ui.sidebar.menu>
                </x-ui.sidebar.group>
            @endforeach
        </x-ui.sidebar.content>

        {{-- Footer: user menu. It opens upward, there is no room below it. --}}
        @if ($user)
            <x-ui.sidebar.footer>
                <x-ui.sidebar.menu>
                    <x-ui.sidebar.menu-item class="[&>[data-ui-dropdown]]:block">
                        <x-ui.dropdown-menu :align="$menuAlign"
                            class="bottom-full mb-2 mt-0 min-w-56">
                            <x-slot:trigger>
                                <x-ui.sidebar.menu-button size="lg"
                                    class="group-data-[state=open]/dropdown:bg-sidebar-accent group-data-[state=open]/dropdown:text-sidebar-accent-foreground">
                                    <x-ui.avatar class="rounded-lg"
                                        :src="$user['avatar'] ?? null" :fallback="$initials($user['name'] ?? '')" />
                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <span class="truncate font-medium">{{ $user['name'] ?? '' }}</span>
                                        @if ($user['email'] ?? null)
                                            <span
                                                class="truncate text-xs text-muted-foreground">{{ $user['email'] }}</span>
                                        @endif
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="ms-auto size-4" aria-hidden="true">
                                        <path d="m7 15 5 5 5-5" />
                                        <path d="m7 9 5-5 5 5" />
                                    </svg>
                                </x-ui.sidebar.menu-button>
                            </x-slot:trigger>

                            @foreach (array_map($link, $userLinks) as $entry)
                                @if ($entry['separator'] ?? false)
                                    <x-ui.separator class="my-1" />
                                @endif
                                @if (strtolower($entry['method'] ?? 'get') === 'post')
                                    <form method="POST" action="{{ $entry['href'] }}">
                                        @csrf
                                        <button type="submit" role="menuitem"
                                            class="{{ $menuItem }}">{{ $entry['label'] }}</button>
                                    </form>
                                @else
                                    <a href="{{ $entry['href'] }}" role="menuitem"
                                        class="{{ $menuItem }}">{{ $entry['label'] }}</a>
                                @endif
                            @endforeach
                        </x-ui.dropdown-menu>
                    </x-ui.sidebar.menu-item>
                </x-ui.sidebar.menu>
            </x-ui.sidebar.footer>
        @endif

        <x-ui.sidebar.rail />
    </x-ui.sidebar>

    {{-- Main content --}}
    <x-ui.sidebar.inset>
        <header
            class="flex h-16 shrink-0 items-center gap-2 border-b border-border px-4">
            <x-ui.sidebar.trigger class="-ms-1" />
            @if ($breadcrumbs)
                <x-ui.separator orientation="vertical" class="me-2 h-4" />
                <x-ui.breadcrumb>
                    <x-ui.breadcrumb.list>
                        @foreach (array_map($link, $breadcrumbs) as $crumb)
                            @if ($loop->last)
                                <x-ui.breadcrumb.item>
                                    <x-ui.breadcrumb.page>{{ $crumb['label'] }}</x-ui.breadcrumb.page>
                                </x-ui.breadcrumb.item>
                            @else
                                <x-ui.breadcrumb.item class="hidden md:block">
                                    <x-ui.breadcrumb.link
                                        href="{{ $crumb['href'] }}">{{ $crumb['label'] }}</x-ui.breadcrumb.link>
                                </x-ui.breadcrumb.item>
                                <x-ui.breadcrumb.separator class="hidden md:block" />
                            @endif
                        @endforeach
                    </x-ui.breadcrumb.list>
                </x-ui.breadcrumb>
            @endif

            @isset($actions)
                <div class="ms-auto flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>

        <div class="flex flex-1 flex-col gap-4 p-4">
            @if (trim($slot ?? '') !== '')
                {{ $slot }}
            @else
                <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                    <div class="aspect-video rounded-xl bg-muted/50"></div>
                    <div class="aspect-video rounded-xl bg-muted/50"></div>
                    <div class="aspect-video rounded-xl bg-muted/50"></div>
                </div>
                <div
                    class="min-h-[100vh] flex-1 rounded-xl bg-muted/50 md:min-h-min">
                </div>
            @endif
        </div>
    </x-ui.sidebar.inset>
</x-ui.sidebar.provider>
