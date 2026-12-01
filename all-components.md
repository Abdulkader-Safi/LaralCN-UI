# shadcn vs. LaralCN-UI — Component Coverage

Comparison of every component listed at [ui.shadcn.com/docs/components](https://ui.shadcn.com/docs/components)
against what LaralCN-UI currently ships in `registry/components/`.

**Coverage: 39 / 59 shadcn entries.** (Several shadcn "entries" are guides/providers,
not real components — see notes.) Plus 78 **blocks** assembled from these components —
see [`/blocks`](./website) on the site.

Legend: ✅ have it · ⚠️ partial / different flavor · ❌ not yet

| #   | shadcn component | Have it? | LaralCN-UI name | Notes                                                                    |
| --- | ---------------- | -------- | --------------- | ------------------------------------------------------------------------ |
| 1   | Accordion        | ✅       | `accordion`     |                                                                          |
| 2   | Alert            | ✅       | `alert`         |                                                                          |
| 3   | Alert Dialog     | ✅       | `alert-dialog`  | Confirm-style modal with cancel / action footer                          |
| 4   | Aspect Ratio     | ✅       | `aspect-ratio`  | Holds children to a fixed width-to-height ratio                          |
| 5   | Avatar           | ✅       | `avatar`        |                                                                          |
| 6   | Badge            | ✅       | `badge`         |                                                                          |
| 7   | Breadcrumb       | ✅       | `breadcrumb`    | 7 namespaced parts (list/item/link/page/separator/ellipsis)              |
| 8   | Button           | ✅       | `button`        |                                                                          |
| 9   | Button Group     | ❌       | —               |                                                                          |
| 10  | Calendar         | ❌       | —               |                                                                          |
| 11  | Card             | ✅       | `card`          |                                                                          |
| 12  | Carousel         | ✅       | `carousel`      | CSS scroll-snap slides with arrow controls                               |
| 13  | Chart            | ❌       | —               |                                                                          |
| 14  | Checkbox         | ✅       | `checkbox`      | Native `<input type=checkbox>` styled to match                           |
| 15  | Collapsible      | ✅       | `collapsible`   | Inline `<script>`, no JS deps; namespaced (index/trigger/content)       |
| 16  | Combobox         | ✅        | `combobox`      | Searchable select over a hidden input; filters, keyboard, `wire:model`   |
| 17  | Command          | ✅        | `command`       | Native `<dialog>` palette, Cmd/Ctrl+K, links or a `command-select` event |
| 18  | Context Menu     | ❌       | —               | We have `dropdown-menu` (click), not right-click context menu            |
| 19  | Data Table       | ✅        | `data-table`    | Columns + rows; client filter, sort, row selection, pagination           |
| 20  | Date Picker      | ✅        | `date-picker`   | Calendar popover, single or range, localized names, submits `Y-m-d`      |
| 21  | Dialog           | ✅       | `dialog`        |                                                                          |
| 22  | Direction        | ❌       | —               | Not a component (RTL provider doc)                                       |
| 23  | Drawer           | ❌       | —               |                                                                          |
| 24  | Dropdown Menu    | ✅       | `dropdown-menu` |                                                                          |
| 25  | Empty            | ❌       | —               |                                                                          |
| 26  | Field            | ❌       | —               |                                                                          |
| 27  | Hover Card       | ✅       | `hover-card`    | Preview card on hover or focus                                           |
| 28  | Input            | ✅       | `input`         |                                                                          |
| 29  | Input Group      | ❌       | —               |                                                                          |
| 30  | Input OTP        | ❌       | —               |                                                                          |
| 31  | Item             | ❌       | —               |                                                                          |
| 32  | Kbd              | ❌       | —               |                                                                          |
| 33  | Label            | ✅       | `label`         |                                                                          |
| 34  | Menubar          | ❌       | —               |                                                                          |
| 35  | Native Select    | ✅       | `select`        | Our `select` IS the native-select flavor                                 |
| 36  | Navigation Menu  | ❌       | —               |                                                                          |
| 37  | Pagination       | ✅       | `pagination`    | Previous / next, numbered links, ellipsis                                |
| 38  | Popover          | ❌       | —               |                                                                          |
| 39  | Progress         | ✅       | `progress`      |                                                                          |
| 40  | Radio Group      | ✅       | `radio`         | Native `<input type=radio>` styled to match                              |
| 41  | Resizable        | ❌       | —               |                                                                          |
| 42  | Scroll Area      | ✅       | `scroll-area`   | Themed scrollbar on a native scroll container                            |
| 43  | Select           | ⚠️       | `select`        | We ship the **native** select, not the Radix popover/combobox select     |
| 44  | Separator        | ✅       | `separator`     |                                                                          |
| 45  | Sheet            | ✅       | `sheet`         | Native `<dialog>`; `side=start\|end\|top\|bottom` (RTL-aware), no deps |
| 46  | Sidebar          | ✅       | `sidebar`       | 22-part compound: icon-collapse, mobile off-canvas, cookie + Ctrl/Cmd-B  |
| 47  | Skeleton         | ✅       | `skeleton`      | Loading placeholder                                                      |
| 48  | Slider           | ✅       | `slider`        | Native `<input type=range>`, submits with the form                       |
| 49  | Sonner           | ✅        | `toast`         | Toast queue: variants, actions, in-place updates, `toast()` helper       |
| 50  | Spinner          | ❌       | —               |                                                                          |
| 51  | Switch           | ✅       | `switch`        |                                                                          |
| 52  | Table            | ✅       | `table`         | Basic table (not Data Table)                                             |
| 53  | Tabs             | ✅       | `tabs`          |                                                                          |
| 54  | Textarea         | ✅       | `textarea`      |                                                                          |
| 55  | Toast            | ✅       | `toast`         | Deprecated upstream in favor of Sonner, but still listed                 |
| 56  | Toggle           | ✅       | `toggle`        | Native checkbox under a button skin, submits with the form               |
| 57  | Toggle Group     | ✅       | `toggle-group`  | Joined toggles, single or multiple selection                             |
| 58  | Tooltip          | ✅       | `tooltip`       |                                                                          |
| 59  | Typography       | ❌       | —               | Not a component (styling guide)                                          |

## What we have (41)

`accordion`, `alert`, `alert-dialog`, `aspect-ratio`, `avatar`, `badge`, `breadcrumb`,
`button`, `card`, `carousel`, `checkbox`, `collapsible`, `combobox`, `command`,
`data-table`, `date-picker`, `dialog`, `dropdown-menu`, `file-upload`, `hover-card`,
`input`, `label`, `pagination`, `progress`, `radio`, `scroll-area`, `select`,
`separator`, `sheet`, `sidebar`, `skeleton`, `slider`, `stepper`, `switch`, `table`,
`tabs`, `textarea`, `toast`, `toggle`, `toggle-group`, `tooltip`

`file-upload` and `stepper` have no shadcn counterpart, so they are not in the table above.

## Blocks (78)

- **`sidebar-01`** — application shell with workspace switcher, nav groups, and a
  user footer. Ctrl/Cmd-B toggles it.
- **`navbar-01`** — centered links, a dropdown, dual call-to-action buttons.
- **`navbar-02`** — the same, trimmed to a single primary action.
- **`navbar-03`** — full-width mega menu: two link columns plus a featured panel.
- **`navbar-04`** — mega menu as a two-column grid of icon / title / description.
- **`navbar-05`** — compact two-group mega menu with a footer CTA row.
- **`navbar-06`** — floating pill navbar detached from the top edge.
- **`footer-01`** — newsletter signup, two link columns, a social "Follow Us" list.
- **`footer-02`** — newsletter row on top, logo beside five link columns.
- **`footer-03`** — logo, three link columns and a subscribe form inside a bordered card.
- **`footer-04`** — headline, blurb and two buttons beside two link columns.
- **`footer-05`** — six link columns, headline actions, an overlapping avatar stack.
- **`footer-06`** — address and contact details, two link columns, oversized wordmark.
- **`footer-07`** — newsletter and social list above an oversized wordmark.
- **`footer-08`** — one row of links, a subscribe form, oversized wordmark.
- **Gallery** (`gallery-01` to `gallery-17`): image grids from one large image up to 4x2, a masonry layout, and sliders built on `carousel` with arrows and dots.
- **Contact** (`contact-01` to `contact-18`): contact forms built from the form components, contact details with `mailto:` and `tel:` links, map placeholders with an optional embed, and office locations.
- **FAQ** (`faq-01` to `faq-10`): accordions on the `accordion` component, open lists and two-column layouts, with an optional "Still have questions?" prompt and FAQPage JSON-LD.
- **Pricing** (`pricing-01` to `pricing-18`): plan cards and comparison tables, several with a monthly/yearly switch on the `tabs` component.

Every navbar collapses into a slide-in sheet on mobile, and every footer stacks to a
single column. All of their content (brand, links, columns, socials, actions, legal
bar, copyright) is a `@props` value, so a block can be driven straight from a CMS.
Each block's page on the site lists its props and a worked example. Browse them on
the site's **Blocks** page (`/blocks`).

## Missing (high-value candidates to add next)

- **Overlays:** Drawer, Popover, Context Menu
- **Forms/inputs:** Input OTP, Input Group, Field, Calendar, Button Group
- **Navigation:** Navigation Menu, Menubar
- **Feedback/display:** Spinner, Empty, Item, Kbd, Resizable, Chart

> Notes: **Direction** and **Typography** are docs/guides upstream, not installable
> components. **Select** is counted as a "have" only in its native flavor (it covers
> shadcn's _Native Select_); the Radix popover _Select_ is not yet implemented.
