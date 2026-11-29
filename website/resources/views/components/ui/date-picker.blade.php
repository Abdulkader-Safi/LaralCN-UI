@props([
    'name' => null,
    'value' => null,
    'mode' => 'single',
    'placeholder' => 'Pick a date',
    'min' => null,
    'max' => null,
    'disabled' => false,
    'locale' => null,
    'weekStartsOn' => 0,
    'previousLabel' => 'Previous month',
    'nextLabel' => 'Next month',
])

@php
    $mode = match ($mode) {
        'range' => 'range',
        default => 'single',
    };

    $uid = 'date-picker-' . bin2hex(random_bytes(4));

    // The trigger label is rendered here so it reads right before any script
    // runs. The script re-renders it with the page's <html lang> once loaded.
    $labelLocale = $locale ?? (function_exists('app') ? str_replace('_', '-', app()->getLocale()) : 'en');

    $dates = [];
    foreach (explode(',', (string) $value) as $part) {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', trim($part));
        if ($date) {
            $dates[] = $date;
        }
    }

    $format = function (\DateTimeImmutable $date) use ($labelLocale) {
        if (! class_exists(\IntlDatePatternGenerator::class)) {
            return $date->format('Y-m-d');
        }

        // Same skeleton as the script's Intl options (year, short month, day).
        $pattern = (new \IntlDatePatternGenerator($labelLocale))->getBestPattern('yMMMd');

        return (new \IntlDateFormatter($labelLocale, \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, null, null, $pattern))->format($date);
    };

    $label = implode(' - ', array_map($format, $dates));

    $classes = \TailwindMerge\Laravel\Facades\TailwindMerge::merge(
        'flex h-9 w-full items-center gap-2 rounded-md border border-input bg-transparent px-3 py-2 text-start text-sm shadow-xs outline-none transition-[color,box-shadow] disabled:cursor-not-allowed disabled:opacity-50 dark:bg-input/30 dark:hover:bg-input/50 focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px] aria-invalid:border-destructive aria-invalid:ring-destructive/20 data-[empty=true]:text-muted-foreground',
        $attributes->get('class'),
    );

    // `id` and aria-* describe the visible control, so a <label for> and
    // aria-invalid land on the trigger. Everything else (wire:model, x-model,
    // form, ...) goes to the hidden input that carries the value.
    $onTrigger = fn ($value, $key) => $key === 'id' || str_starts_with($key, 'aria-');
    $triggerAttributes = $attributes->except('class')->filter($onTrigger);
    $inputAttributes = $attributes->except('class')->filter(fn ($value, $key) => ! $onTrigger($value, $key));
@endphp

<div class="group/date-picker relative" data-ui-date-picker data-state="closed"
    data-mode="{{ $mode }}" data-placeholder="{{ $placeholder }}"
    data-week-start="{{ (int) $weekStartsOn }}"
    @if ($min) data-min="{{ $min }}" @endif
    @if ($max) data-max="{{ $max }}" @endif
    @if ($locale) data-locale="{{ $locale }}" @endif>
    <button type="button" data-ui-date-picker-trigger aria-haspopup="dialog"
        aria-expanded="false" aria-controls="{{ $uid }}"
        data-empty="{{ $label === '' ? 'true' : 'false' }}" @disabled($disabled)
        {{ $triggerAttributes->merge(['class' => $classes]) }}>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" class="size-4 shrink-0 text-muted-foreground"
            aria-hidden="true">
            <path d="M8 2v4" />
            <path d="M16 2v4" />
            <rect width="18" height="18" x="3" y="4" rx="2" />
            <path d="M3 10h18" />
        </svg>
        <span data-ui-date-picker-label class="truncate">{{ $label === '' ? $placeholder : $label }}</span>
    </button>

    <input type="hidden" data-ui-date-picker-input
        @if ($name) name="{{ $name }}" @endif value="{{ $value }}"
        {{ $inputAttributes }} />

    <div id="{{ $uid }}" data-ui-date-picker-popover role="dialog"
        aria-labelledby="{{ $uid }}-title"
        class="absolute start-0 top-full z-50 mt-1 hidden w-max rounded-md border bg-popover p-3 text-popover-foreground shadow-md">
        <div class="mb-2 flex items-center justify-between gap-2">
            <button type="button" data-ui-date-picker-nav="-1"
                aria-label="{{ $previousLabel }}"
                class="inline-flex size-7 items-center justify-center rounded-md text-muted-foreground outline-none hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="size-4 rtl:rotate-180" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
            </button>
            <div id="{{ $uid }}-title" data-ui-date-picker-title aria-live="polite"
                class="text-sm font-medium"></div>
            <button type="button" data-ui-date-picker-nav="1"
                aria-label="{{ $nextLabel }}"
                class="inline-flex size-7 items-center justify-center rounded-md text-muted-foreground outline-none hover:bg-accent hover:text-accent-foreground focus-visible:ring-[3px] focus-visible:ring-ring/50">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" class="size-4 rtl:rotate-180" aria-hidden="true">
                    <path d="m9 18 6-6-6-6" />
                </svg>
            </button>
        </div>

        <table role="grid" data-ui-date-picker-grid aria-labelledby="{{ $uid }}-title"
            class="border-collapse"></table>
    </div>
</div>

@once
    <script>
        (function() {
            // The Blade once-directive above keeps this to a single copy per
            // page, except when a component is rendered into a slot that is
            // echoed twice. Then every click would fire twice, so this flag is
            // the real guard.
            if (window.__laralcnDatePicker) return;
            window.__laralcnDatePicker = true;

            // Full class strings, written out so Tailwind finds them. A day
            // carries one data-day value, so the states never fight.
            var DAY_CLASSES = 'inline-flex size-8 items-center justify-center rounded-md text-sm font-normal outline-none transition-[color,box-shadow] hover:bg-accent hover:text-accent-foreground focus-visible:relative focus-visible:ring-[3px] focus-visible:ring-ring/50 aria-disabled:pointer-events-none aria-disabled:opacity-50 data-[day=outside]:text-muted-foreground data-[day=today]:bg-accent data-[day=today]:text-accent-foreground data-[day=range]:rounded-none data-[day=range]:bg-accent data-[day=range]:text-accent-foreground data-[day=selected]:bg-primary data-[day=selected]:text-primary-foreground';
            var HEAD_CLASSES = 'size-8 text-[0.8rem] font-normal text-muted-foreground';

            function part(root, name) {
                return root.querySelector('[data-ui-date-picker-' + name + ']');
            }

            function parse(text) {
                var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec((text || '').trim());
                return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null;
            }

            // Always Western digits: this is what the form submits.
            function iso(date) {
                return date.getFullYear() + '-' +
                    String(date.getMonth() + 1).padStart(2, '0') + '-' +
                    String(date.getDate()).padStart(2, '0');
            }

            function addDays(date, n) {
                return new Date(date.getFullYear(), date.getMonth(), date.getDate() + n);
            }

            function addMonths(date, n) {
                var target = new Date(date.getFullYear(), date.getMonth() + n, 1);
                var last = new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate();
                target.setDate(Math.min(date.getDate(), last));
                return target;
            }

            function formatter(root, options) {
                var tag = root.dataset.locale || document.documentElement.lang || undefined;
                try {
                    return new Intl.DateTimeFormat(tag, options);
                } catch (e) {
                    return new Intl.DateTimeFormat(undefined, options);
                }
            }

            function values(root) {
                return part(root, 'input').value.split(',').map(parse).filter(Boolean);
            }

            function renderLabel(root) {
                var dates = values(root);
                var label = part(root, 'label');
                var short = formatter(root, { year: 'numeric', month: 'short', day: 'numeric' });

                part(root, 'trigger').dataset.empty = dates.length ? 'false' : 'true';
                if (!dates.length) label.textContent = root.dataset.placeholder;
                else if (dates.length > 1 && short.formatRange) label.textContent = short.formatRange(dates[0], dates[1]);
                else label.textContent = dates.map(short.format).join(' - ');
            }

            function render(root) {
                var focus = parse(root.dataset.focus);
                var weekStart = +root.dataset.weekStart || 0;
                var min = root.dataset.min || '';
                var max = root.dataset.max || '';
                var today = iso(new Date());

                var dates = values(root).map(iso);
                var a = root.dataset.pending || dates[0];
                var b = root.dataset.pending ? null : dates[1];

                var dayName = formatter(root, { weekday: 'long' });
                var dayLetter = formatter(root, { weekday: 'narrow' });
                var dayNumber = formatter(root, { day: 'numeric' });
                var fullDate = formatter(root, { dateStyle: 'full' });

                part(root, 'title').textContent =
                    formatter(root, { month: 'long', year: 'numeric' }).format(focus);

                var first = new Date(focus.getFullYear(), focus.getMonth(), 1);
                var start = addDays(first, -((first.getDay() - weekStart + 7) % 7));

                var html = '<thead><tr>';
                for (var i = 0; i < 7; i++) {
                    var weekday = addDays(start, i);
                    html += '<th scope="col" abbr="' + dayName.format(weekday) + '" class="' +
                        HEAD_CLASSES + '">' + dayLetter.format(weekday) + '</th>';
                }
                html += '</tr></thead><tbody>';

                // Six rows always, so the popover never changes height.
                for (var row = 0; row < 6; row++) {
                    html += '<tr>';
                    for (var col = 0; col < 7; col++) {
                        var date = addDays(start, row * 7 + col);
                        var key = iso(date);
                        var state = key === a || key === b ? 'selected' :
                            a && b && key > a && key < b ? 'range' :
                            key === today ? 'today' :
                            date.getMonth() !== focus.getMonth() ? 'outside' : '';
                        var off = (min && key < min) || (max && key > max);

                        html += '<td class="p-0" aria-selected="' + (state === 'selected' || state === 'range') + '">' +
                            '<button type="button" data-ui-date-picker-day="' + key + '"' +
                            ' data-day="' + state + '"' +
                            ' tabindex="' + (key === root.dataset.focus ? '0' : '-1') + '"' +
                            ' aria-label="' + fullDate.format(date) + '"' +
                            (key === today ? ' aria-current="date"' : '') +
                            (off ? ' aria-disabled="true"' : '') +
                            ' class="' + DAY_CLASSES + '">' + dayNumber.format(date) + '</button></td>';
                    }
                    html += '</tr>';
                }

                part(root, 'grid').innerHTML = html + '</tbody>';
            }

            function focusDay(root, date) {
                root.dataset.focus = iso(date);
                render(root);
                part(root, 'grid').querySelector('[tabindex="0"]').focus();
            }

            function setOpen(root, open) {
                root.dataset.state = open ? 'open' : 'closed';
                part(root, 'trigger').setAttribute('aria-expanded', String(open));
                part(root, 'popover').classList.toggle('hidden', !open);
            }

            function open(root) {
                var start = values(root)[0];

                if (!start) {
                    // Start on today, pulled inside min/max if it falls outside.
                    var key = iso(new Date());
                    if (root.dataset.min && key < root.dataset.min) key = root.dataset.min;
                    if (root.dataset.max && key > root.dataset.max) key = root.dataset.max;
                    start = parse(key);
                }

                delete root.dataset.pending;
                setOpen(root, true);
                focusDay(root, start);
            }

            function close(root, returnFocus) {
                delete root.dataset.pending;
                setOpen(root, false);
                if (returnFocus) part(root, 'trigger').focus();
            }

            function closeOthers(except) {
                document.querySelectorAll('[data-ui-date-picker][data-state="open"]').forEach(function(root) {
                    if (root !== except) close(root, false);
                });
            }

            function commit(root, value) {
                var input = part(root, 'input');
                input.value = value;
                renderLabel(root);
                // A hidden input fires nothing on its own. `input` is what
                // x-model and wire:model listen for, `change` is for everyone else.
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
                close(root, true);
            }

            function pick(root, key) {
                if (root.dataset.mode !== 'range') return commit(root, key);

                // Range: the first pick is held as pending, the second ends it.
                var pending = root.dataset.pending;
                if (!pending) {
                    root.dataset.pending = key;
                    return focusDay(root, parse(key));
                }

                commit(root, pending < key ? pending + ',' + key : key + ',' + pending);
            }

            document.addEventListener('click', function(event) {
                var target = event.target;
                var root = target.closest('[data-ui-date-picker]');

                closeOthers(root);
                if (!root) return;

                if (target.closest('[data-ui-date-picker-trigger]')) {
                    return root.dataset.state === 'open' ? close(root, false) : open(root);
                }

                var nav = target.closest('[data-ui-date-picker-nav]');
                if (nav) {
                    // Keep focus on the arrow button, only move the month.
                    var focus = addMonths(parse(root.dataset.focus), +nav.dataset.uiDatePickerNav);
                    root.dataset.focus = iso(focus);
                    return render(root);
                }

                var day = target.closest('[data-ui-date-picker-day]');
                if (day && day.getAttribute('aria-disabled') !== 'true') {
                    pick(root, day.dataset.uiDatePickerDay);
                }
            });

            // Tabbing out of an open calendar closes it.
            document.addEventListener('focusin', function(event) {
                closeOthers(event.target.closest && event.target.closest('[data-ui-date-picker]'));
            });

            document.addEventListener('keydown', function(event) {
                var root = event.target.closest && event.target.closest('[data-ui-date-picker]');
                if (!root || root.dataset.state !== 'open') return;

                if (event.key === 'Escape') {
                    event.preventDefault();
                    return close(root, true);
                }

                var day = event.target.closest('[data-ui-date-picker-day]');
                if (!day) return;

                var date = parse(day.dataset.uiDatePickerDay);
                // Under dir="rtl" the week runs right to left, so the arrows swap.
                var step = getComputedStyle(root).direction === 'rtl' ? -1 : 1;
                var back = (date.getDay() - (+root.dataset.weekStart || 0) + 7) % 7;
                var next;

                switch (event.key) {
                    case 'ArrowRight': next = addDays(date, step); break;
                    case 'ArrowLeft': next = addDays(date, -step); break;
                    case 'ArrowDown': next = addDays(date, 7); break;
                    case 'ArrowUp': next = addDays(date, -7); break;
                    case 'PageDown': next = addMonths(date, event.shiftKey ? 12 : 1); break;
                    case 'PageUp': next = addMonths(date, event.shiftKey ? -12 : -1); break;
                    case 'Home': next = addDays(date, -back); break;
                    case 'End': next = addDays(date, 6 - back); break;
                    default: return; // Enter and Space click the day button natively.
                }

                event.preventDefault();
                focusDay(root, next);
            });

            function init() {
                document.querySelectorAll('[data-ui-date-picker]').forEach(renderLabel);
            }

            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
            else init();
        })();
    </script>
@endonce
