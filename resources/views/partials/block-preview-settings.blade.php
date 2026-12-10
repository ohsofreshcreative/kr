@php
$preview_background = !empty($background) && $background !== 'none' ? $background : null;
// Motyw kr nie ma App\Support\SectionBackgrounds — etykiety teł z pól „Kolor tła” bloków
$preview_background_labels = [
	'section-white' => 'Białe',
	'section-light' => 'Jasne',
	'section-gray' => 'Szare',
	'section-brand' => 'Marki',
	'section-gradient' => 'Gradient',
	'section-dark' => 'Ciemne',
	'section-bg' => 'Najjaśniejsze',
	'section-cream' => 'Kremowe',
	'section-lighter' => 'Jasnozielone',
	'section-light-green' => 'Jasno zielone',
	'section-soft-green' => 'Jasna zieleń',
	'section-olive-green' => 'Oliwkowe',
	'section-dark-green' => 'Ciemna zieleń',
	'bg-secondary' => 'Secondary',
	'bg-card-100' => 'Zieleń 100',
	'bg-card-200' => 'Zieleń 200',
	'bg-card-300' => 'Zieleń 300',
	'bg-card-400' => 'Zieleń 400',
	'bg-card-500' => 'Zieleń 500',
	'bg-primary-50' => 'Primary 50',
	'bg-primary-100' => 'Primary 100',
	'bg-primary-200' => 'Primary 200',
	'bg-primary-300' => 'Primary 300',
];
$preview_settings = array_filter([
	'ID' => $section_id ?? null,
	'Klasa' => $section_class ?? null,
	'Odwrócenie' => !empty($flip) ? 'tak' : null,
	'Szeroki' => !empty($wide) ? 'tak' : null,
	'Większy odstęp' => !empty($gap) ? 'tak' : null,
	'Bez listy' => !empty($nolist) ? 'tak' : null,
]);
@endphp

@if ($preview_background || !empty($nomt) || !empty($preview_settings))
<div class="acf-preview__settings">
	@if ($preview_background)
	<span class="acf-preview__setting acf-preview__setting--background">
		<span class="acf-preview__swatch" data-bg="{{ $preview_background }}"></span>
		Tło: {{ $preview_background_labels[$preview_background] ?? $preview_background }}
	</span>
	@endif
	@if (!empty($nomt))
	<span class="acf-preview__setting acf-preview__setting--nomt">Bez marginesu górnego</span>
	@endif
	@foreach ($preview_settings as $label => $value)
	<span class="acf-preview__setting">{{ $label }}: {{ $value }}</span>
	@endforeach
</div>
@endif
