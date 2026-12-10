<!--- experience preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst oraz zdjęcie</div>
			<span class="acf-preview__slug">acf/experience</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_experience['title'] ?? null,
			'header' => $g_experience['header'] ?? null,
			'image' => $g_experience['image'] ?? null,
			'flip' => $flip ?? false,
		]])
		@include('partials.block-preview-items', [
			'previewItems' => $r_experience ?? [],
			'previewLabel' => 'Liczby',
			'previewTitleKey' => 'Number',
		])
	</div>
</div>
