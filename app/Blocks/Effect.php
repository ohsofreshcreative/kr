<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionClasses;

class Effect extends Block
{
	public $name = 'Sekcja - Efekty';
	public $description = 'effect';
	public $slug = 'effect';
	public $category = 'formatting';
	public $icon = 'images-alt';
	public $keywords = ['tresc', 'effect'];
	public $mode = 'edit';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => true,
		'customClassName' => true,
	];

	public function fields()
	{
		$effect = new FieldsBuilder('effect');

		$effect
			->setLocation('block', '==', 'acf/effect')

			/*--- ELEMENTY ---*/

			->addTab('Elementy', ['placement' => 'top'])

			->addRelationship('selected_work_items', [
				'label' => 'Wybrane realizacje',
				'post_type' => [
					'work',
				],
				'filters' => [
					'search',
				],
				'return_format' => 'object',
				'max' => 2,
			])
->addTrueFalse('show_excerpt', [
    'label' => 'Pokazuj opis realizacji',
    'ui' => 1,
    'ui_on_text' => 'Tak',
    'ui_off_text' => 'Nie',
    'default_value' => 1,
])
			->addGroup('g_effect', [
				'label' => '',
			])

				->addText('title', [
					'label' => 'Tytuł',
				])

				->addText('header', [
					'label' => 'Nagłówek',
				])

				->addWysiwyg('text', [
					'label' => 'Opis',
					'tabs' => 'all',
					'toolbar' => 'full',
					'media_upload' => true,
				])

				->addLink('button1', [
					'label' => 'Przycisk',
					'return_format' => 'array',
				])

			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/

			->addTab('Ustawienia bloku', ['placement' => 'top'])

			->addText('section_id', [
				'label' => 'ID',
			])

			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])

			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])

			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => [
					'none' => 'Brak (domyślne)',
					'section-white' => 'Białe',
					'section-light' => 'Jasne',
					'section-gray' => 'Szare',
					'section-brand' => 'Marki',
					'section-gradient' => 'Gradient',
					'section-dark' => 'Ciemne',
				],
				'default_value' => 'none',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $effect;
	}

	public function with(): array
	{
		$works = get_field('selected_work_items');

		// Brak ręcznie wybranych realizacji — pokaż 2 najnowsze opublikowane.
		if (empty($works)) {
			$query = new \WP_Query([
				'post_type' => 'work',
				'posts_per_page' => 2,
				'post_status' => 'publish',
				'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
				'no_found_rows' => true,
			]);

			$works = $query->posts;
			wp_reset_postdata();
		}

		$fields = [

			'g_effect' => get_field('g_effect'),

			'selected_work_items' => $works,
			'show_excerpt' => (bool) get_field('show_excerpt'),
			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),

			'background' => get_field('background') ?: 'none',

		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}
}