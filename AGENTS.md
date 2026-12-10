# AGENTS.md — motyw `kr`

<!-- charsi:agents v1 · standard 1.2.0 · 2026-11-30 -->
Instrukcje projektu wygenerowane przez Charsi z analizy plików motywu. Zawierają **tylko fakty tego projektu**.
Zasady ogólne (bloki ACF, stylowanie, Figma 1:1, Visual QA, WP-CLI, WooCommerce) są w Standardzie OhSoFresh Sage 11,
który Charsi przekazuje Claude w każdej sesji — nie powtarzaj ich tutaj.

Hierarchia: standard firmy → ten plik (konwencje i wyjątki projektu) → dane zadania. Brak informacji w tym pliku
oznacza: stosuj standard. Plik możesz edytować ręcznie — Charsi go nie nadpisze.

## Menedżer pakietów
- `yarn` (lockfile: yarn.lock, pnpm-lock.yaml; kilka lockfile — przed instalacją zależności potwierdź właściwy)

## Design tokens — kolory (`resources/css/app.css`)
- `--body`: `#18260c` → klasy `body`
- `--primary`: `#5c7444` → klasy `primary`
- `--p-hover`: `#121f0e` → klasy `primary-hover`
- `--p-50`: `#e3f0d5` → klasy `primary-50`
- `--p-100`: `#c6dfad` → klasy `primary-100`
- `--p-200`: `#b8d696` → klasy `primary-200`
- `--p-300`: `#96b773` → klasy `primary-300`
- `--p-400`: `#7a9e56` → klasy `primary-400`
- `--p-500`: `#5c7444` → klasy `primary-500`
- `--p-600`: `#4d6139` → klasy `primary-600`
- `--p-700`: `#3d4d2d` → klasy `primary-700`
- `--p-800`: `#2e4419` → klasy `primary-800`
- `--p-900`: `#18260c` → klasy `primary-900`
- `--p-dark`: `#121f0e` → klasy `primary-dark`
- `--action`: `#5c7444` → klasy `action`
- `--secondary`: `#eeffdb` → klasy `secondary`
- `--s-hover`: `#abbe96` → klasy `secondary-hover`
- `--s-50`: `#fcfff8` → klasy `secondary-50`
- `--s-100`: `#f9fff3` → klasy `secondary-100`
- `--s-150`: `#d7e4cf` → klasy `secondary-150`
- `--s-200`: `#f7ffed` → klasy `secondary-200`
- `--s-300`: `#f4ffea` → klasy `secondary-300`
- `--s-400`: `#f1ffe1` → klasy `secondary-400`
- `--s-500`: `#eeffdb` → klasy `secondary-500`
- `--s-600`: `#cddfb8` → klasy `secondary-600`
- `--s-700`: `#abbe96` → klasy `secondary-700`
- `--s-800`: `#839172` → klasy `secondary-800`
- `--s-900`: `#5b6747` → klasy `secondary-900`
- `--s-dark`: `#3c4a2f` → klasy `secondary-dark`
- `--third`: `#262626` → klasy `third`
- `--t-hover`: `#202020` → klasy `third-hover`
- `--t-50`: `#d4d4d4`
- `--t-100`: `#b7b7b7` → klasy `third-100`
- `--t-200`: `#939393` → klasy `third-200`
- `--t-300`: `#6e6e6e` → klasy `third-300`
- `--t-400`: `#4a4a4a` → klasy `third-400`
- `--t-500`: `#262626` → klasy `third-500`
- `--t-600`: `#202020` → klasy `third-600`
- `--t-700`: `#191919` → klasy `third-700`
- `--t-800`: `#131313` → klasy `third-800`
- `--t-900`: `#0d0d0d` → klasy `third-900`
- `--t-dark`: `#080808` → klasy `third-dark`
- `--gray`: `#2a3f50` → klasy `gray`
- `--bg`: `#f4f9ff` → klasy `page`
- `--bg-brand`: `#002704` → klasy `background-brand`
- `--bg-dark`: `#071622` → klasy `background-dark`
- `--brown`: `#4a2c1f` → klasy `brown`
- `--cream`: `#f7fbf2` → klasy `cream`
- `--card-100`: `#f0fae6` → klasy `card-100`
- `--card-200`: `#d7e4cf` → klasy `card-200`
- `--card-300`: `#b8d696` → klasy `card-300`
- `--card-400`: `#96b773` → klasy `card-400`
- `--card-500`: `#7a9e56` → klasy `card-500`

## Fonty
- `--header`: `'Made Mirage', serif` (variables.scss)
- `--txt`: `'Poppins', sans-serif` (variables.scss)
- `--btns-font`: `'Poppins', sans-serif` (variables.scss)
- źródło: google-fonts — <link rel="preconnect" href="https://fonts.googleapis.com"> (resources/views/layouts/app.blade.php:11)
- źródło: google-fonts — <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"> (resources/views/layouts/app.blade.php:13)

## Typografia (klasy design systemu)
- `text-big` — font-size: 90px; font-weight: 500
- `text-h1` — font-size: clamp(36px, 3.5vw, 60px); line-height: 1.15
- `text-h2` — font-size: clamp(34px, 4.5vw, 54px); line-height: 1.16
- `text-h3` — font-size: clamp(24px, 3.8vw, 48px); line-height: 1.16
- `text-h4` — font-size: clamp(24px, 2.2vw, 36px); line-height: 1.3
- `text-h5` — font-size: clamp(24px, 1.8vw, 30px); line-height: 1.3
- `text-h6` — font-size: clamp(20px, 1.5vw, 24px); line-height: 1.4
- `text-h7` — font-size: clamp(18px, 1.2vw, 20px); line-height: 1.4

## Kontenery, odstępy, promienie
- kontener `c-narrow`: max-width `1176px`
- kontener `c-main`: max-width `1376px`
- `--smt`: `104px`
- `--spt`: `104px`
- `--smb`: `104px`
- `--spb`: `104px`
- `--menu-height`: `70px`
- `--img-xs`: `176px`
- `--img-s`: `240px`
- `--img-m`: `280px`
- `--img-md`: `304px`
- `--img-l`: `424px`
- `--img-xl`: `496px`
- `--img-2xl`: `560px`
- `--img-3xl`: `664px`
- `--section-gap`: `40px`
- `--m-title`: `16px`
- `--m-header`: `24px`
- `--m-btn`: `40px`
- `--m-img`: `40px`
- `--radius`: `16px`
- `--radius-img`: `16px`
- `--btns-radius`: `16px`

## Klasy pomocnicze motywu (zdefiniowane w `variables.scss` / `app.css`)
- `-menu-mt`, `-menu-pt`, `-smb`, `-smt`, `-spb`, `-spt`, `__back`, `__card`, `__content`, `__content-body`, `__entry`, `__mail`, `__menu-btn`, `__phone`, `__posts`, `__rectangle`, `__separator`, `__tab`, `__title`, `__txt`, `__widget`, `__widgets`, `acceptance`, `accordion-label`, `active`, `area`, `bg-background`, `bg-card-100`, `bg-card-200`, `bg-card-300`, `bg-card-400`, `bg-card-500`, `bg-gradient`, `bg-gradient-light`, `bg-light`, `bg-lighter`, `blog-btn`, `btn`, `btn-outline-primary`, `btn-outline-secondary`, `btn-primary`, `btn-primary-small`, `btn-secondary`, `btn-secondary-small`, `btn-underline`, `btn-white`, `c-main`, `c-narrow`, `c-wide`, `category-tabs`, `cta`, `fixed-top`, `font-body`, `font-header`, `font-mirage`, `footer`, `footer-py`, `footer__widget`, `footer_widget`, `form`, `form-row`, `grecaptcha-badge`, `h7`, `home`, `img-2xl`, `img-3xl`, `img-l`, `img-m`, `img-md`, `img-s`, `img-xl`, `img-xs`, `inline-buttons`, `m-btn`, `m-header`, `m-img`, `m-title`, `menu`, `mobile-menu`, `order-flip`, `order1`, `order2`, `pointer`, `post-template-default`, `radius`, `radius-img`, `radius-left`, `section-bg`, `section-brand`, `section-cream`, `section-dark`, `section-dark-green`, `section-gap`, `section-gradient`, `section-light-green`, `section-lighter`, `section-olive-green`, `section-primary`, `section-py`, `section-s-light`, `section-soft-green`, `section-white`, `single-post`, `text-2`, `text-action`, `text-big`, `text-gradient`, `text-h1`, `text-h2`, `text-h3`, `text-h4`, `text-h5`, `text-h6`, `text-h7`, `text-light`, `text-underline`, `three-columns`, `underline-btn`, `wide`, `widget-title` … (+5)

## Breakpointy
- brak własnych `--breakpoint-*` w CSS motywu — obowiązują domyślne breakpointy Tailwinda
- szerokości w `@media` w CSS motywu: `max-width 1024px`, `max-width 1280px`, `max-width 1536px`, `max-width 430px`, `max-width 520px`, `max-width 640px`, `max-width 768px`, `min-width 1024px`, `min-width 1280px`, `min-width 1536px`, `min-width 640px`

## Tła sekcji (`app/Support/SectionBackgrounds.php`)
- brak w motywie — obowiązuje Standard OhSoFresh

## Komponenty Blade (`resources/views/components`)
- `<x-alert>`, `<x-button>`, `<x-icon.arrow-left>`, `<x-icon.arrow-right>`, `<x-icon.arrow-up>`

## Bloki ACF (`app/Blocks`)
- `about` — Sekcja - O mnie
- `accordion` — Rozwijane panele
- `action` — CTA - Wpis
- `approach` — Podejście
- `banner` — Hero - Podstrona
- `boxes` — Kafelki z obrazem
- `cards` — Kafelki z obrazem
- `catalogues` — Katalogi
- `checks` — Tekst oraz zdjęcie + lista
- `contact` — Kontakt
- `content` — Tekst oraz zdjęcie
- `cta` — Wezwanie do działania
- `effect` — Sekcja - Efekty
- `experience` — Tekst oraz zdjęcie
- `faq` — Najczęściej zadawane pytania
- `gallery` — Galeria
- `hero` — Hero
- `history` — Historia
- `image` — Obraz
- `impact` — Tekst oraz zdjęcie
- `logos` — Logotypy partnerów
- `map` — Mapa
- `mission` — Misja
- `newsletter` — Newsletter
- `numbers` — Liczby
- `offerings` — Offerings
- `offers` — Oferta
- `overlap` — Treść oraz duże kafelki
- `overview` — Tekst oraz boczny box
- `partnership` — Kafelki z obrazem
- `posts` — Baza wiedzy - Ostatnie wpisy
- `proces` — Treść, zdjęcie i kafelki (proces)
- `product` — Produkt
- `products` — Produkty
- `quote` — Edytor treści
- `reviews` — Slider - Opinie
- `services` — services
- `slider` — Slider - Oferta
- `solutions` — Tekst,  zdjęcie i lista
- `split` — Tytuł i lista
- `steps` — Kafelki z obrazem
- `table` — Tabela
- `tabs` — Zakładki
- `teaser` — Banner
- `values` — Dlaczego warto
- `video` — Wideo
- `whyus` — Dlaczego my?
- `works` — Realizacje
- `wysiwyg` — Edytor treści

## Strony opcji i grupy pól ACF
- strona opcji `oabout` (app/Options/OAbout.php)
- strona opcji `octa` (app/Options/OCta.php)
- strona opcji `ologos` (app/Options/OLogos.php)
- strona opcji `oreviews` (app/Options/OReviews.php)
- grupa pól: `app/Fields/OfferFields.php`
- grupa pól: `app/Fields/PostCategory.php`
- grupa pól: `app/Fields/ThemeSettings.php`
- grupa pól: `app/Fields/User.php`

## Menu (lokalizacje `register_nav_menus`)
- `primary_navigation` — Primary Navigation

## Header i footer (warianty widoków)
- header: `default`
- footer: `default`

## Biblioteki (`package.json`)
- `alpinejs` ^3.14.9 (runtime)
- `baguettebox.js` ^1.13.0 (runtime)
- `gsap` ^3.13.0 (runtime)
- `jquery` ^3.7.1 (runtime)
- `react` ^19.1.1 (runtime)
- `react-dom` ^19.1.1 (runtime)
- `swiper` ^11.2.6 (runtime)
- `@roots/vite-plugin` ^2.2.0 (dev)
- `@tailwindcss/forms` ^0.5.11 (dev)
- `@tailwindcss/vite` ^4.3.3 (dev)
- `@types/react` ^19.1.13 (dev)
- `@types/react-dom` ^19.1.9 (dev)
- `@vitejs/plugin-react` ^5.0.3 (dev)
- `@wordpress/dependency-extraction-webpack-plugin` ^6.36.0 (dev)
- `autoprefixer` ^10.5.4 (dev)
- `laravel-vite-plugin` ^3.1.3 (dev)
- `postcss` ^8.5.25 (dev)
- `tailwindcss` ^4.3.3 (dev)
- `vite` ^8.2.0 (dev)

## WooCommerce
- hooki/wsparcie Woo: app/filters.php
- hooki/wsparcie Woo: app/setup.php

## Wyjątki od standardu
- brak. Dopisz tu świadome wyjątki od reguł **nadpisywalnych** standardu: identyfikator reguły, zakres i powód.
- wyjątki lintera (klasy, kolory, pliki): `.ohsofresh/exceptions.json` — brak pliku
