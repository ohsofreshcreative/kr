<!--- approach preview --->

<div class="acf-preview" @if(!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Podejście</div>
			<span class="acf-preview__slug">acf/approach</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'eyebrow' => $g_approach['title'] ?? null,
			'header' => $g_approach['header'] ?? null,
			'html' => $g_approach['txt'] ?? null,
			'text' => $g_approach['text'] ?? null,
			'image' => $g_approach['image'] ?? null,
			'flip' => $flip ?? false,
		]])
	</div>
</div>
