<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class PostFields extends Field
{
	/**
	 * Pola wpisu bloga — box CTA pod treścią w partials/content-single-post.
	 */
	public function fields(): array
	{
		$post = new FieldsBuilder('post_fields', [
			'title'    => 'Box „Potrzebujesz wsparcia?” pod treścią',
			'position' => 'normal',
		]);

		$post
			->setLocation('post_type', '==', 'post')
			->addText('post_cta_header', [
				'label'        => 'Nagłówek',
				'instructions' => 'Puste = box nie jest wyświetlany.',
			])
			->addTextarea('post_cta_text', [
				'label' => 'Tekst',
				'rows'  => 3,
			])
			->addLink('post_cta_button', [
				'label'         => 'Przycisk',
				'return_format' => 'array',
			])
			->addImage('post_cta_image', [
				'label'         => 'Zdjęcie',
				'return_format' => 'array',
				'preview_size'  => 'medium',
			]);

		return [$post];
	}
}
