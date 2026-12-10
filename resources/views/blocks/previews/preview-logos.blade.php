<!--- logos preview --->

@php
$preview_g_logos = $g_logos ?? get_field('g_logos', 'option') ?: [];
@endphp

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Logotypy partnerów</div>
			<span class="acf-preview__slug">acf/logos</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $preview_g_logos['header'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $preview_g_logos['gallery'] ?? [],
			'previewLabel' => 'Logotypy',
			'previewLimit' => 8,
		])
	</div>
</div>
