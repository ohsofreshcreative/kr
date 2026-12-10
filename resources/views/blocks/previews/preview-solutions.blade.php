<!--- solutions preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Tekst,  zdjęcie i lista</div>
			<span class="acf-preview__slug">acf/solutions</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_solutions['title'] ?? null,
			'header' => $g_solutions['header'] ?? null,
			'html' => $g_solutions['text'] ?? null,
			'buttons' => [$g_solutions['button1'] ?? null, $g_solutions['button2'] ?? null],
			'image' => $g_solutions['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
