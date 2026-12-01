# shadcn vs. LaralCN-UI: component coverage

Every component and block LaralCN-UI ships, with a link to its page on the docs site (https://laralcn-ui.abdulkadersafi.com). The coverage table compares the library against every entry at [ui.shadcn.com/docs/components](https://ui.shadcn.com/docs/components).

**Coverage: 39 / 59 shadcn entries.** Several shadcn entries are guides or providers rather than components (see the notes at the end). On top of that, LaralCN-UI ships 41 components and 78 blocks: [components](https://laralcn-ui.abdulkadersafi.com/components), [blocks](https://laralcn-ui.abdulkadersafi.com/blocks).

Legend: ✅ have it · ⚠️ partial / different flavor · ❌ not yet

| #   | shadcn component | Have it? | LaralCN-UI name | Notes                                                                    |
| --- | ---------------- | -------- | --------------- | ------------------------------------------------------------------------ |
| 1   | Accordion        | ✅       | [`accordion`](https://laralcn-ui.abdulkadersafi.com/components/accordion)     |                                                                          |
| 2   | Alert            | ✅       | [`alert`](https://laralcn-ui.abdulkadersafi.com/components/alert)         |                                                                          |
| 3   | Alert Dialog     | ✅       | [`alert-dialog`](https://laralcn-ui.abdulkadersafi.com/components/alert-dialog)  | Confirm-style modal with cancel / action footer                          |
| 4   | Aspect Ratio     | ✅       | [`aspect-ratio`](https://laralcn-ui.abdulkadersafi.com/components/aspect-ratio)  | Holds children to a fixed width-to-height ratio                          |
| 5   | Avatar           | ✅       | [`avatar`](https://laralcn-ui.abdulkadersafi.com/components/avatar)        |                                                                          |
| 6   | Badge            | ✅       | [`badge`](https://laralcn-ui.abdulkadersafi.com/components/badge)         |                                                                          |
| 7   | Breadcrumb       | ✅       | [`breadcrumb`](https://laralcn-ui.abdulkadersafi.com/components/breadcrumb)    | 7 namespaced parts (list/item/link/page/separator/ellipsis)              |
| 8   | Button           | ✅       | [`button`](https://laralcn-ui.abdulkadersafi.com/components/button)        |                                                                          |
| 9   | Button Group     | ❌       |                 |                                                                          |
| 10  | Calendar         | ❌       |                 |                                                                          |
| 11  | Card             | ✅       | [`card`](https://laralcn-ui.abdulkadersafi.com/components/card)          |                                                                          |
| 12  | Carousel         | ✅       | [`carousel`](https://laralcn-ui.abdulkadersafi.com/components/carousel)      | CSS scroll-snap slides with arrow controls                               |
| 13  | Chart            | ❌       |                 |                                                                          |
| 14  | Checkbox         | ✅       | [`checkbox`](https://laralcn-ui.abdulkadersafi.com/components/checkbox)      | Native `<input type=checkbox>` styled to match                           |
| 15  | Collapsible      | ✅       | [`collapsible`](https://laralcn-ui.abdulkadersafi.com/components/collapsible)   | Inline `<script>`, no JS deps; namespaced (index/trigger/content)       |
| 16  | Combobox         | ✅        | [`combobox`](https://laralcn-ui.abdulkadersafi.com/components/combobox)      | Searchable select over a hidden input; filters, keyboard, `wire:model`   |
| 17  | Command          | ✅        | [`command`](https://laralcn-ui.abdulkadersafi.com/components/command)       | Native `<dialog>` palette, Cmd/Ctrl+K, links or a `command-select` event |
| 18  | Context Menu     | ❌       |                 | We have `dropdown-menu` (click), not right-click context menu            |
| 19  | Data Table       | ✅        | [`data-table`](https://laralcn-ui.abdulkadersafi.com/components/data-table)    | Columns + rows; client filter, sort, row selection, pagination           |
| 20  | Date Picker      | ✅        | [`date-picker`](https://laralcn-ui.abdulkadersafi.com/components/date-picker)   | Calendar popover, single or range, localized names, submits `Y-m-d`      |
| 21  | Dialog           | ✅       | [`dialog`](https://laralcn-ui.abdulkadersafi.com/components/dialog)        |                                                                          |
| 22  | Direction        | ❌       |                 | Not a component (RTL provider doc)                                       |
| 23  | Drawer           | ❌       |                 |                                                                          |
| 24  | Dropdown Menu    | ✅       | [`dropdown-menu`](https://laralcn-ui.abdulkadersafi.com/components/dropdown-menu) |                                                                          |
| 25  | Empty            | ❌       |                 |                                                                          |
| 26  | Field            | ❌       |                 |                                                                          |
| 27  | Hover Card       | ✅       | [`hover-card`](https://laralcn-ui.abdulkadersafi.com/components/hover-card)    | Preview card on hover or focus                                           |
| 28  | Input            | ✅       | [`input`](https://laralcn-ui.abdulkadersafi.com/components/input)         |                                                                          |
| 29  | Input Group      | ❌       |                 |                                                                          |
| 30  | Input OTP        | ❌       |                 |                                                                          |
| 31  | Item             | ❌       |                 |                                                                          |
| 32  | Kbd              | ❌       |                 |                                                                          |
| 33  | Label            | ✅       | [`label`](https://laralcn-ui.abdulkadersafi.com/components/label)         |                                                                          |
| 34  | Menubar          | ❌       |                 |                                                                          |
| 35  | Native Select    | ✅       | [`select`](https://laralcn-ui.abdulkadersafi.com/components/select)        | Our `select` IS the native-select flavor                                 |
| 36  | Navigation Menu  | ❌       |                 |                                                                          |
| 37  | Pagination       | ✅       | [`pagination`](https://laralcn-ui.abdulkadersafi.com/components/pagination)    | Previous / next, numbered links, ellipsis                                |
| 38  | Popover          | ❌       |                 |                                                                          |
| 39  | Progress         | ✅       | [`progress`](https://laralcn-ui.abdulkadersafi.com/components/progress)      |                                                                          |
| 40  | Radio Group      | ✅       | [`radio`](https://laralcn-ui.abdulkadersafi.com/components/radio)         | Native `<input type=radio>` styled to match                              |
| 41  | Resizable        | ❌       |                 |                                                                          |
| 42  | Scroll Area      | ✅       | [`scroll-area`](https://laralcn-ui.abdulkadersafi.com/components/scroll-area)   | Themed scrollbar on a native scroll container                            |
| 43  | Select           | ⚠️       | [`select`](https://laralcn-ui.abdulkadersafi.com/components/select)        | We ship the **native** select, not the Radix popover/combobox select     |
| 44  | Separator        | ✅       | [`separator`](https://laralcn-ui.abdulkadersafi.com/components/separator)     |                                                                          |
| 45  | Sheet            | ✅       | [`sheet`](https://laralcn-ui.abdulkadersafi.com/components/sheet)         | Native `<dialog>`; `side=start\|end\|top\|bottom` (RTL-aware), no deps |
| 46  | Sidebar          | ✅       | [`sidebar`](https://laralcn-ui.abdulkadersafi.com/components/sidebar)       | 22-part compound: icon-collapse, mobile off-canvas, cookie + Ctrl/Cmd-B  |
| 47  | Skeleton         | ✅       | [`skeleton`](https://laralcn-ui.abdulkadersafi.com/components/skeleton)      | Loading placeholder                                                      |
| 48  | Slider           | ✅       | [`slider`](https://laralcn-ui.abdulkadersafi.com/components/slider)        | Native `<input type=range>`, submits with the form                       |
| 49  | Sonner           | ✅        | [`toast`](https://laralcn-ui.abdulkadersafi.com/components/toast)         | Toast queue: variants, actions, in-place updates, `toast()` helper       |
| 50  | Spinner          | ❌       |                 |                                                                          |
| 51  | Switch           | ✅       | [`switch`](https://laralcn-ui.abdulkadersafi.com/components/switch)        |                                                                          |
| 52  | Table            | ✅       | [`table`](https://laralcn-ui.abdulkadersafi.com/components/table)         | Basic table (not Data Table)                                             |
| 53  | Tabs             | ✅       | [`tabs`](https://laralcn-ui.abdulkadersafi.com/components/tabs)          |                                                                          |
| 54  | Textarea         | ✅       | [`textarea`](https://laralcn-ui.abdulkadersafi.com/components/textarea)      |                                                                          |
| 55  | Toast            | ✅       | [`toast`](https://laralcn-ui.abdulkadersafi.com/components/toast)         | Deprecated upstream in favor of Sonner, but still listed                 |
| 56  | Toggle           | ✅       | [`toggle`](https://laralcn-ui.abdulkadersafi.com/components/toggle)        | Native checkbox under a button skin, submits with the form               |
| 57  | Toggle Group     | ✅       | [`toggle-group`](https://laralcn-ui.abdulkadersafi.com/components/toggle-group)  | Joined toggles, single or multiple selection                             |
| 58  | Tooltip          | ✅       | [`tooltip`](https://laralcn-ui.abdulkadersafi.com/components/tooltip)       |                                                                          |
| 59  | Typography       | ❌       |                 | Not a component (styling guide)                                          |

## Components (41)

Install one with `php artisan ui:add <name>`. Each page has a live preview, the source, usage and props, and an Arabic version under `/ar`.

### Data Display

| Component | Description |
| --- | --- |
| [`avatar`](https://laralcn-ui.abdulkadersafi.com/components/avatar) | User image with text fallback. |
| [`badge`](https://laralcn-ui.abdulkadersafi.com/components/badge) | Small status / label pill with variants. |
| [`carousel`](https://laralcn-ui.abdulkadersafi.com/components/carousel) | Horizontally scrolling slides with snap points and arrow controls. |
| [`data-table`](https://laralcn-ui.abdulkadersafi.com/components/data-table) | Table built from columns and rows with client-side filter, sortable headers, row selection and pagination. |
| [`table`](https://laralcn-ui.abdulkadersafi.com/components/table) | Responsive data table wrapper. |

### Feedback

| Component | Description |
| --- | --- |
| [`alert`](https://laralcn-ui.abdulkadersafi.com/components/alert) | Callout for short, important messages. |
| [`progress`](https://laralcn-ui.abdulkadersafi.com/components/progress) | Progress bar showing completion of a task. |
| [`skeleton`](https://laralcn-ui.abdulkadersafi.com/components/skeleton) | Placeholder shown while content loads. |
| [`toast`](https://laralcn-ui.abdulkadersafi.com/components/toast) | Toast queue: dispatch a toast window event or call toast() for stacked notifications with variants, actions and in-place updates. |

### Forms

| Component | Description |
| --- | --- |
| [`button`](https://laralcn-ui.abdulkadersafi.com/components/button) | Clickable button with variant and size options. |
| [`checkbox`](https://laralcn-ui.abdulkadersafi.com/components/checkbox) | Native checkbox styled to the theme. |
| [`combobox`](https://laralcn-ui.abdulkadersafi.com/components/combobox) | Searchable select: a trigger opens a filterable list of options with full keyboard support. Submits with the form through a hidden input. |
| [`date-picker`](https://laralcn-ui.abdulkadersafi.com/components/date-picker) | Input-style button that opens a calendar popover. Single date or range, min/max, keyboard navigation, localized month and day names, submits Y-m-d with the form. |
| [`file-upload`](https://laralcn-ui.abdulkadersafi.com/components/file-upload) | Drag-and-drop dropzone over a native file input, with a file list, image previews and client-side type and size checks. |
| [`input`](https://laralcn-ui.abdulkadersafi.com/components/input) | Form text input. |
| [`label`](https://laralcn-ui.abdulkadersafi.com/components/label) | Accessible form label. |
| [`radio`](https://laralcn-ui.abdulkadersafi.com/components/radio) | Native radio input styled to the theme. |
| [`select`](https://laralcn-ui.abdulkadersafi.com/components/select) | Native select styled to the theme. |
| [`slider`](https://laralcn-ui.abdulkadersafi.com/components/slider) | Range slider built on a native input, submits with the form. |
| [`switch`](https://laralcn-ui.abdulkadersafi.com/components/switch) | Toggle switch built on a native checkbox, submits with the form. |
| [`textarea`](https://laralcn-ui.abdulkadersafi.com/components/textarea) | Multi-line text input. |
| [`toggle`](https://laralcn-ui.abdulkadersafi.com/components/toggle) | Two-state button built on a native checkbox, submits with the form. |
| [`toggle-group`](https://laralcn-ui.abdulkadersafi.com/components/toggle-group) | A joined set of toggles, single or multiple selection. |

### Layout

| Component | Description |
| --- | --- |
| [`aspect-ratio`](https://laralcn-ui.abdulkadersafi.com/components/aspect-ratio) | Holds its children to a fixed width-to-height ratio. |
| [`card`](https://laralcn-ui.abdulkadersafi.com/components/card) | Container with header, content, and footer slots. |
| [`collapsible`](https://laralcn-ui.abdulkadersafi.com/components/collapsible) | An interactive panel that expands and collapses its content. |
| [`scroll-area`](https://laralcn-ui.abdulkadersafi.com/components/scroll-area) | Scrollable region with a styled, themed scrollbar. |
| [`separator`](https://laralcn-ui.abdulkadersafi.com/components/separator) | Visual or semantic divider. |
| [`sidebar`](https://laralcn-ui.abdulkadersafi.com/components/sidebar) | Composable, collapsible application sidebar with mobile off-canvas, icon mode, and keyboard toggle. |

### Navigation

| Component | Description |
| --- | --- |
| [`accordion`](https://laralcn-ui.abdulkadersafi.com/components/accordion) | Collapsible disclosure list (single or multiple open). |
| [`breadcrumb`](https://laralcn-ui.abdulkadersafi.com/components/breadcrumb) | Shows the path to the current resource as a hierarchy of links. |
| [`command`](https://laralcn-ui.abdulkadersafi.com/components/command) | Command palette on a native dialog: opens with Cmd/Ctrl+K, filters grouped items as you type, navigates to links or dispatches a command-select event. |
| [`pagination`](https://laralcn-ui.abdulkadersafi.com/components/pagination) | Page navigation with previous, next, numbered links and an ellipsis. |
| [`stepper`](https://laralcn-ui.abdulkadersafi.com/components/stepper) | Shows progress through a multi-step flow: completed, current, upcoming and failed steps, horizontal or vertical. |
| [`tabs`](https://laralcn-ui.abdulkadersafi.com/components/tabs) | Tabbed interface; panels supplied via named slots. |

### Overlays

| Component | Description |
| --- | --- |
| [`alert-dialog`](https://laralcn-ui.abdulkadersafi.com/components/alert-dialog) | Modal that interrupts the user and waits for a deliberate response. |
| [`dialog`](https://laralcn-ui.abdulkadersafi.com/components/dialog) | Modal dialog with focus trap, backdrop, and Esc-to-close. |
| [`dropdown-menu`](https://laralcn-ui.abdulkadersafi.com/components/dropdown-menu) | Click-triggered menu with outside-click and Esc to close. |
| [`hover-card`](https://laralcn-ui.abdulkadersafi.com/components/hover-card) | Preview card shown when a trigger is hovered or focused. |
| [`sheet`](https://laralcn-ui.abdulkadersafi.com/components/sheet) | Panel that slides in from an edge of the screen. |
| [`tooltip`](https://laralcn-ui.abdulkadersafi.com/components/tooltip) | Hover/focus tooltip with side positioning. |

## Blocks (78)

Ready-made sections built from the components above. Install one with `php artisan ui:add-block <name>`, which also installs every component it uses. All of a block's content (text, links, images, plans, form fields) is a prop, so it can be filled from a controller or a CMS. Each block page has a live preview, a full-screen preview, usage and props.

### Navbar (6)

| Block | Description |
| --- | --- |
| [`navbar-01`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-01) | Classic top navbar with centered links, a dropdown, and dual call-to-action buttons. Collapses into a slide-in sheet on mobile. |
| [`navbar-02`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-02) | Minimal top navbar with centered links, a dropdown, and a single primary action. Collapses into a slide-in sheet on mobile. |
| [`navbar-03`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-03) | Navbar with a full-width mega menu: two grouped link columns plus a featured-articles panel. Mobile menu uses an expandable sheet. |
| [`navbar-04`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-04) | Navbar with a mega menu laid out as a two-column grid of icon, title, and description items. Mobile menu uses an expandable sheet. |
| [`navbar-05`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-05) | Compact navbar with a two-group mega menu and a footer call-to-action row inside the panel. Mobile menu uses an expandable sheet. |
| [`navbar-06`](https://laralcn-ui.abdulkadersafi.com/blocks/navbar-06) | Floating pill navbar that detaches from the top edge, with centered links, a dropdown, and dual actions. Collapses into a sheet on mobile. |

### Application Shell (1)

| Block | Description |
| --- | --- |
| [`sidebar-01`](https://laralcn-ui.abdulkadersafi.com/blocks/sidebar-01) | Collapsible sidebar shell with workspace switcher, nav groups, and user footer. Ctrl/Cmd-B toggles it. |

### Gallery (17)

| Block | Description |
| --- | --- |
| [`gallery-01`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-01) | Image gallery with a centred heading, a short description and one large full-width image. |
| [`gallery-02`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-02) | Image gallery with a centred heading and description above two square images side by side, stacked on mobile. |
| [`gallery-03`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-03) | Image gallery with a centred heading and description above three square images in a row, one column on mobile. |
| [`gallery-04`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-04) | Image gallery with a centred heading and description above four square images in a row, a 2x2 grid on mobile. |
| [`gallery-05`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-05) | Image gallery with a centred heading and description above six square images in a 3x2 grid, two columns on mobile. |
| [`gallery-06`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-06) | Image gallery with a centred heading and description above eight square images in a 4x2 grid, two columns on mobile. |
| [`gallery-07`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-07) | Image gallery with a centred heading and description, one tall image on the start side and two wide images stacked beside it. |
| [`gallery-08`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-08) | Image gallery with a centred heading and description, one large image on the start side and a 2x2 grid of squares beside it. |
| [`gallery-09`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-09) | Masonry image gallery with a centred heading and description: square and wide images flow into three columns, one on mobile. |
| [`gallery-10`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-10) | Full-bleed image slider under a centred heading, with round arrows over the image edges and dots at the bottom. |
| [`gallery-11`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-11) | Contained 16:9 image slider with the next slide peeking past the edge, arrows half outside the edges and dots below. |
| [`gallery-12`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-12) | Centred single-image slider with round arrows outside the image on both sides and dots below. |
| [`gallery-13`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-13) | Slider with two square images per view and the next one peeking, arrows on the edges and dots below. |
| [`gallery-14`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-14) | Slider with four small square images per view, arrows on the edges and dots below. |
| [`gallery-15`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-15) | Split slider: heading and description on one side, large square slides running off the edge, arrows and dots below. |
| [`gallery-16`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-16) | Split slider: heading and description on one side, two square slides per view running off the edge, arrows and dots below. |
| [`gallery-17`](https://laralcn-ui.abdulkadersafi.com/blocks/gallery-17) | Split slider: heading and description on one side, three small square slides per view running off the edge, arrows and dots below. |

### Contact (18)

| Block | Description |
| --- | --- |
| [`contact-01`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-01) | Centred contact form: tagline, heading and intro above name, email and message fields, a terms checkbox and a submit button. |
| [`contact-02`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-02) | Centred long contact form: name, email and phone fields, a topic select, a radio group, a message and a terms checkbox. |
| [`contact-03`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-03) | Start-aligned contact form: heading and intro over name, email and message fields, a terms checkbox and a submit button. |
| [`contact-04`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-04) | Start-aligned long contact form: name, email and phone fields, a topic select, a radio group, a message and a terms checkbox. |
| [`contact-05`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-05) | Two columns: heading with email, phone and address links on one side, a short contact form on the other. |
| [`contact-06`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-06) | Two columns: heading with email, phone and address links on one side, a long form with select and radios on the other. |
| [`contact-07`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-07) | Two columns: heading and a short contact form, with a tall image beside it. |
| [`contact-08`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-08) | Two columns: heading and a short contact form, with a map placeholder or an optional embedded map beside it. |
| [`contact-09`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-09) | Two columns: a tall image first, then the heading and a short contact form. |
| [`contact-10`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-10) | Contact form with name, email, phone, topic select, radio group, message and terms checkbox, beside email, phone and office details. |
| [`contact-11`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-11) | Email, phone and office details stacked beside a large map, with an optional map embed and a directions link. |
| [`contact-12`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-12) | Heading and intro beside a compact email, phone and office list, with a full-width map underneath. |
| [`contact-13`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-13) | Three centred columns for email, phone and office, each with a large icon, short text and a link. |
| [`contact-14`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-14) | Three left-aligned columns for email, phone and office, each with a large icon, short text and a link. |
| [`contact-15`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-15) | Centred locations section: two office cards, each with a photo, city, address and a directions link. |
| [`contact-16`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-16) | Centred locations section: two office cards, each with a map, city, address and a directions link. |
| [`contact-17`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-17) | Locations list beside a photo: pick an office from the list and its photo shows next to it. CSS only, no script. |
| [`contact-18`](https://laralcn-ui.abdulkadersafi.com/blocks/contact-18) | Locations list beside a map: pick an office from the list and its map shows next to it. CSS only, no script. |

### FAQ (10)

| Block | Description |
| --- | --- |
| [`faq-01`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-01) | Centred FAQ: title, an accordion of questions and a "Still have questions?" contact prompt below. |
| [`faq-02`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-02) | Left-aligned FAQ: title, a full-width accordion of questions and a contact prompt underneath. |
| [`faq-03`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-03) | Two-column FAQ: title, text and a contact button on one side, an accordion of questions on the other. |
| [`faq-04`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-04) | Centred FAQ with each question in its own bordered card, plus a "Still have questions?" contact prompt. |
| [`faq-05`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-05) | Two-column FAQ: title, text and a contact button beside questions in bordered accordion cards. |
| [`faq-06`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-06) | Two-column FAQ: title, text and a contact button beside an always-open list of questions and answers. |
| [`faq-07`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-07) | Centred FAQ with the questions split over two accordion columns, plus a "Still have questions?" prompt. |
| [`faq-08`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-08) | Left-aligned FAQ with each question beside its answer in ruled rows, plus a contact prompt underneath. |
| [`faq-09`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-09) | Centred FAQ with questions in bordered accordion cards over two columns, plus a contact prompt. |
| [`faq-10`](https://laralcn-ui.abdulkadersafi.com/blocks/faq-10) | Left-aligned FAQ with questions and answers always open in a three-column grid, plus a contact prompt. |

### Pricing (18)

| Block | Description |
| --- | --- |
| [`pricing-01`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-01) | Four pricing cards in a row: plan name, monthly price, yearly note, a checked feature list and a full-width button. |
| [`pricing-02`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-02) | Two-plan comparison table: plan headers with price and button, then feature rows grouped by category with checks or values in bordered cells. |
| [`pricing-03`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-03) | Four left-aligned pricing cards with an icon, price, yearly note, an 'Includes' feature list under a divider and a button. |
| [`pricing-04`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-04) | Borderless two-plan comparison table with centred plan headers, feature rows grouped by category and buttons above and below. |
| [`pricing-05`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-05) | Split layout: key features with icons on one side, a single plan card with price, a two-column feature list and a button on the other. |
| [`pricing-06`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-06) | Borderless four-plan comparison table with centred plan headers, feature rows grouped by category and a row of buttons at the end. |
| [`pricing-07`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-07) | Two pricing cards: plan name and description, price and yearly note, a button, then a checked feature list below a divider. |
| [`pricing-08`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-08) | Four-plan comparison table with a monthly/yearly switch (tabs): bordered plan headers, then feature rows grouped by category. |
| [`pricing-09`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-09) | Monthly/yearly switch (tabs) over two centred pricing cards, each with a price, a checked feature list and a full-width button. |
| [`pricing-10`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-10) | Two plan cards with icon, price and a two-column feature list, plus Monthly / Yearly tabs beside a left-aligned heading. |
| [`pricing-11`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-11) | Centred heading and Monthly / Yearly tabs over two plan cards: name, price, button, then a feature list. |
| [`pricing-12`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-12) | Three plan cards with icon, price, yearly note and an included-features list, under a left-aligned heading. |
| [`pricing-13`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-13) | Centred heading over three centred plan cards: name, price, yearly note, feature list and a button. |
| [`pricing-14`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-14) | Three plan cards with icon, price and feature list, plus Monthly / Yearly tabs beside a left-aligned heading. |
| [`pricing-15`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-15) | Four centred plan cards (free to enterprise) with price, yearly note, feature list and a button. |
| [`pricing-16`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-16) | Feature comparison table with bordered plan columns, grouped feature rows and Monthly / Yearly tabs. |
| [`pricing-17`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-17) | Borderless feature comparison table with centred plan headers, grouped rows, repeated buttons and Monthly / Yearly tabs. |
| [`pricing-18`](https://laralcn-ui.abdulkadersafi.com/blocks/pricing-18) | Four plan cards (name, price, button, features) with Monthly / Yearly tabs beside a left-aligned heading. |

### Footer (8)

| Block | Description |
| --- | --- |
| [`footer-01`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-01) | Newsletter footer: signup form beside two link columns and a social 'Follow Us' list, with a legal bar underneath. |
| [`footer-02`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-02) | Wide sitemap footer: newsletter row on top, logo beside five link columns, then a legal bar with social icons. |
| [`footer-03`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-03) | Boxed footer: logo, three link columns and a subscribe form inside a bordered card, with the legal bar outside it. |
| [`footer-04`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-04) | Call-to-action footer: headline, blurb and two buttons on the left, two link columns and social icons on the right, inside a bordered card. |
| [`footer-05`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-05) | Large sitemap footer: headline with two buttons, six link columns, and a logo row with an overlapping avatar stack. |
| [`footer-06`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-06) | Contact footer: address, phone and email beside two link columns, closing on an oversized company wordmark. |
| [`footer-07`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-07) | Newsletter footer with an oversized company wordmark: signup form, two link columns and a social list above the brand statement. |
| [`footer-08`](https://laralcn-ui.abdulkadersafi.com/blocks/footer-08) | Minimal footer: logo with a single row of links, a subscribe form, and an oversized company wordmark above the legal bar. |

## Missing (high-value candidates to add next)

- **Overlays:** Drawer, Popover, Context Menu
- **Forms/inputs:** Input OTP, Input Group, Field, Calendar, Button Group
- **Navigation:** Navigation Menu, Menubar
- **Feedback/display:** Spinner, Empty, Item, Kbd, Resizable, Chart

> Notes: **Direction** and **Typography** are docs/guides upstream, not installable
> components. **Select** is counted as a "have" only in its native flavor (it covers
> shadcn's _Native Select_); the Radix popover _Select_ is not yet implemented.
