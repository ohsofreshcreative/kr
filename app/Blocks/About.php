<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionClasses;

class About extends Block
{
	public $name = 'Sekcja - O mnie';
	public $description = 'about';
	public $slug = 'about';
	public $category = 'formatting';
	public $icon = 'images-alt';
	public $keywords = ['tresc', 'about',];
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
		$about = new FieldsBuilder('about');

		$about
			->setLocation('block', '==', 'acf/about')
			->addTab('Elementy', ['placement' => 'top'])
			->addMessage('Informacja', 'Sekcję "O mnie" edytujemy klikając w menu panelu administratora „Sekcja - O mnie".')

			->addTrueFalse('content', [
				'label' => 'Inna treść (nadpisz domyślną z Opcji)',
				'instructions' => 'Włącz, aby wpisać własną treść dla tego konkretnego bloku. Puste pola pozostają z Opcji.',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addGroup('g_about', [
				'label' => 'Dedykowana treść',
				'conditional_logic' => [[['field' => 'content', 'operator' => '==', 'value' => '1']]],
			])
				->addImage('image', [
					'label' => 'Obraz',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
				->addText('title', ['label' => 'Tytuł'])
				->addText('header', ['label' => 'Nagłówek'])
				->addWysiwyg('text', [
					'label' => 'Treść',
					'tabs' => 'all',
					'toolbar' => 'full',
					'media_upload' => false,
				])
				->addLink('button1', [
					'label' => 'Przycisk #1',
					'return_format' => 'array',
				])
			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/

			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', ['label' => 'ID'])
			->addText('section_class', ['label' => 'Dodatkowe klasy CSS'])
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

		return $about;
	}

public function with(): array
{
	$g_about = get_field('g_about', 'option') ?: [];

	// Nadpisywanie treści z Opcji niepustymi polami bloku, jeśli zaznaczono 'content'.
	if ((bool) get_field('content')) {
		foreach ((array) get_field('g_about') as $key => $value) {
			if (!empty($value)) {
				$g_about[$key] = $value;
			}
		}
	}

	$fields = [

		'g_about' => $g_about,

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
