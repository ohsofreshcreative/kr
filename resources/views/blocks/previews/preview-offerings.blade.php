<!--- offerings preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Offerings</div>
			<span class="acf-preview__slug">acf/offerings</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_offerings['title'] ?? null,
			'header' => $g_offerings['header'] ?? null,
			'buttons' => [$button ?? null],
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $offer_items ?? [],
			'previewLabel' => 'Dla firm',
		])
		@include('partials.block-preview-items', [
			'previewItems' => $private_items ?? [],
			'previewLabel' => 'Dla osób indywidualnych',
		])
	</div>
</div>
