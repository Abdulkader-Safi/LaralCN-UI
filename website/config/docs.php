<?php

/*
 * Docs languages. The first entry is the default and has no URL prefix; every
 * other one lives under /{code}, e.g. /ar/components/button. Add a language by
 * adding an entry: the middleware, the <html> lang and dir, and the sidebar
 * switch all read this list.
 */
return [
    'locales' => [
        'en' => ['label' => 'EN', 'name' => 'English', 'dir' => 'ltr'],
        'ar' => ['label' => 'ع', 'name' => 'العربية', 'dir' => 'rtl'],
    ],
];
