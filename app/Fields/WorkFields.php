<?php

namespace App\Fields;

use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class WorkFields extends Field
{
	/**
	 * Pola realizacji (CPT work) — box „Podsumowanie” w partials/content-single-work.
	 */
	public function fields(): array
	{
		$work = new FieldsBuilder('work_fields', [
			'title'    => 'Podsumowanie realizacji',
			'style'    => 'seamless',
			'position' => 'side',
		]);

		$work
			->setLocation('post_type', '==', 'work')
			->addText('work_client', [
				'label' => 'Klient',
			])
			->addText('work_duration', [
				'label' => 'Czas',
			])
			->addTextarea('work_scope', [
				'label'        => 'Zakres',
				'instructions' => 'Jedna pozycja w wierszu.',
				'rows'         => 4,
				'new_lines'    => '',
			]);

		return [$work];
	}
}
