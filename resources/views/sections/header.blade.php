@php
use App\Walkers\DropdownWalker;
use App\Walkers\MobileDropdownWalker;

$linkedin_icon = get_field('linkedin_icon', 'option');
$linkedin_icon_url = is_array($linkedin_icon) ? ($linkedin_icon['url'] ?? '') : $linkedin_icon;
$linkedin_link = get_field('linkedin_link', 'option');

$logo_url = '';
$logo_alt = 'Logo';

if (is_array($logo)) {
    $logo_url = $logo['url'] ?? '';
    $logo_alt = $logo['alt'] ?? 'Logo';
} elseif (!empty($logo)) {
    $logo_url = $logo;
}
@endphp

<header x-data="{ mobileOpen: false }" class="l-header relative top-0 z-50 bg-white masthead fixed-top">

	<!-- Desktop Header -->
	<div class="items-center justify-between hidden h-auto py-4 px-12 mx-auto xl:flex bg-white">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if ($logo_url)
				<img src="{{ $logo_url }}" alt="{{ $logo_alt }}" class="w-auto h-18">
			@else
				<span class="text-xl font-bold">{{ $siteName }}</span>
			@endif
		</a>

		<div class="flex items-center ml-auto gap-8">
			@if (has_nav_menu('primary_navigation'))
				<nav
					class="nav-primary"
					aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
					{!! wp_nav_menu([
						'theme_location' => 'primary_navigation',
						'menu_class' => 'nav flex items-center gap-x-6 text-lg font-medium',
						'container' => false,
						'echo' => false,
						'walker' => new DropdownWalker(),
					]) !!}
				</nav>
			@endif

			<div class="flex items-center gap-4">
				@if($linkedin_link && $linkedin_icon_url)
					<a href="{{ $linkedin_link }}" target="_blank" rel="noopener noreferrer" class="block shrink-0">
						<img src="{{ $linkedin_icon_url }}" alt="LinkedIn" class="w-6 h-6">
					</a>
				@endif

				<a href="/umow-rozmowe/" class="btn btn-primary shrink-0">
					Umów rozmowę
				</a>
			</div>
		</div>
	</div>


	<!-- Mobile Header Bar -->
	<div class="flex items-center justify-between p-4 mobile-menu xl:hidden bg-white">
		<a class="brand shrink-0" href="{{ home_url('/') }}">
			@if ($logo_url)
				<img src="{{ $logo_url }}" alt="{{ $logo_alt }}" class="w-auto h-15">
			@else
				<span class="text-lg font-bold">{{ $siteName }}</span>
			@endif
		</a>

		<button
			@click.stop="mobileOpen = !mobileOpen"
			class="p-2 primary bg-white rounded-md"
			aria-expanded="mobileOpen"
			aria-controls="mobile-menu-panel">

			<span class="sr-only">Otwórz menu główne</span>

			<svg x-show="!mobileOpen" class="block w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
			</svg>

			<svg x-show="mobileOpen" class="block w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
				<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
			</svg>
		</button>
	</div>


	<!-- Mobile Menu Panel -->
	@php
	$mobile_logo_url = !empty($logo_footer['url']) ? $logo_footer['url'] : $logo_url;
	$mobile_contact = get_field('g_contact_info', 'option') ?: [];
	$mobile_socials = get_field('social_media', 'option') ?: [];
	@endphp
	<div
		id="mobile-menu-panel"
		x-show="mobileOpen"
		x-cloak
		x-effect="document.documentElement.classList.toggle('overflow-hidden', mobileOpen)"
		@keydown.escape.window="mobileOpen = false"
		x-transition:enter="transition ease-out duration-300"
		x-transition:enter-start="opacity-0 scale-[1.02]"
		x-transition:enter-end="opacity-100 scale-100"
		x-transition:leave="transition ease-in duration-200"
		x-transition:leave-start="opacity-100 scale-100"
		x-transition:leave-end="opacity-0 scale-[1.02]"
		class="fixed inset-0 z-[60] flex flex-col overflow-y-auto overflow-x-hidden text-white xl:hidden"
		style="background: linear-gradient(160deg, #2e4419 0%, #18260c 55%, #121f0e 100%);"
		role="dialog"
		aria-modal="true"
		aria-label="Menu mobilne">

		{{-- Dekoracje tła --}}
		<div class="absolute -right-10 top-24 w-40 h-40 rounded-full bg-primary-300 opacity-20 blur-[60px] pointer-events-none"></div>
		<div class="absolute -left-10 bottom-40 w-32 h-32 rounded-full bg-secondary opacity-10 blur-[50px] pointer-events-none"></div>
		<img class="absolute -right-48 -bottom-48 w-[420px] max-w-none opacity-60 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/circle.svg" alt="" />

		{{-- Górny pasek --}}
		<div class="relative z-10 flex items-center justify-between p-4">
			<a class="brand shrink-0" href="{{ home_url('/') }}" @click="mobileOpen = false">
				<img src="{{ $mobile_logo_url }}" alt="{{ $logo_alt }}" class="w-auto h-15">
			</a>

			<button
				@click="mobileOpen = false"
				class="__close group flex items-center justify-center w-12 h-12 rounded-full border border-white/20 bg-white/5 backdrop-blur-sm transition-colors hover:bg-white/15">
				<span class="sr-only">Zamknij menu</span>
				<svg class="w-5 h-5 transition-transform duration-300 group-hover:rotate-90" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
					<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
				</svg>
			</button>
		</div>

		{{-- Nawigacja --}}
		@if (has_nav_menu('primary_navigation'))
			<nav class="relative z-10 px-6 pt-6 sm:px-10" aria-label="{{ wp_get_nav_menu_name('primary_navigation') }}">
				{!! wp_nav_menu([
					'theme_location' => 'primary_navigation',
					'menu_class' => 'nav-mobile flex flex-col',
					'container' => false,
					'echo' => false,
					'walker' => new MobileDropdownWalker(),
				]) !!}
			</nav>
		@endif

		{{-- Dół: CTA + kontakt --}}
		<div class="__bottom relative z-10 mt-auto px-6 pt-10 pb-8 sm:px-10">
			<a href="/umow-rozmowe/" class="btn btn-secondary block w-full text-center">
				Umów rozmowę
			</a>

			@if (!empty($mobile_contact['phone']) || !empty($mobile_contact['mail']) || !empty($mobile_socials))
			<div class="mt-8 pt-6 border-t border-white/10 flex flex-col gap-3 text-sm">
				@if (!empty($mobile_contact['phone']))
				<a href="tel:{{ str_replace(' ', '', $mobile_contact['phone']) }}" class="flex items-center gap-3 !text-primary-100 hover:!text-white transition-colors">
					<img src="{{ get_template_directory_uri() }}/resources/images/phone.svg" alt="" class="w-5 h-5 brightness-0 invert opacity-80">
					{{ $mobile_contact['phone'] }}
				</a>
				@endif
				@if (!empty($mobile_contact['mail']))
				<a href="mailto:{{ $mobile_contact['mail'] }}" class="flex items-center gap-3 !text-primary-100 hover:!text-white transition-colors">
					<img src="{{ get_template_directory_uri() }}/resources/images/mail.svg" alt="" class="w-5 h-5 brightness-0 invert opacity-80">
					{{ $mobile_contact['mail'] }}
				</a>
				@endif
				@if (!empty($mobile_socials))
				<div class="flex items-center gap-3 mt-2">
					@foreach ($mobile_socials as $social)
					<a href="{{ $social['link'] }}" target="_blank" rel="noopener" class="flex items-center justify-center w-10 h-10 rounded-full border border-white/15 hover:bg-white/10 transition-colors">
						<img src="{{ get_template_directory_uri() }}/resources/images/{{ $social['icon'] }}.svg" alt="{{ $social['icon'] }}" class="w-5 h-5 object-contain brightness-0 invert">
					</a>
					@endforeach
				</div>
				@endif
			</div>
			@endif
		</div>

	</div>

</header>