<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionClasses;

class Works extends Block
{
	public $name = 'Realizacje';
	public $description = 'works';
	public $slug = 'works';
	public $category = 'formatting';
	public $icon = 'screenoptions';
	public $keywords = ['tresc', 'zdjecie', 'oferta'];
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
		$works = new FieldsBuilder('works');

		$works
			->setLocation('block', '==', 'acf/works')
			->addText('block-title', [
				'label' => 'Tytuł',
				'required' => 0,
			])
			->addAccordion('accordion1', [
				'label' => 'Realizacje',
				'open' => false,
				'multi_expand' => true,
			])

			->addTab('Elementy', ['placement' => 'top'])

			->addGroup('g_works', ['label' => ''])

			->addText('title', [
				'label' => 'Mały tytuł',
			])

			->addText('header', [
				'label' => 'Nagłówek',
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

			->addTrueFalse('bgshape', [
				'label' => 'Kształt w tle',
				'ui' => 1,
			])

			->addTrueFalse('nolist', [
				'label' => 'Brak punktatorów',
				'ui' => 1,
			])

			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
			])

			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
			])

			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
			])

			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
			])

			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => [
					'none' => 'Brak (domyślne)',
					'section-white' => 'Białe',
					'section-light' => 'Jasne',
					'section-brand' => 'Marki',
					'section-gradient' => 'Gradient',
					'section-dark' => 'Ciemne',
					'section-olive-green' => 'Tło oliwkowe',
				],
				'default_value' => 'none',
			]);

		return $works;
	}

	public function with(): array
	{
		$categories = get_terms([
			'taxonomy'   => 'work_category',
			'hide_empty' => true,
			'orderby'    => 'name',
			'order'      => 'ASC',
		]);

		$tabs = [];

		if (!is_wp_error($categories)) {

			foreach ($categories as $category) {

				$query = new \WP_Query([
					'post_type'      => 'work',
					'posts_per_page' => -1,
					'post_status'    => 'publish',
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
					'tax_query'      => [
						[
							'taxonomy' => 'work_category',
							'field'    => 'term_id',
							'terms'    => $category->term_id,
						],
					],
				]);

				$posts = [];

				foreach ($query->posts as $post) {

					$thumb = get_post_thumbnail_id($post->ID);

					$posts[] = [
						'id' => $post->ID,
						'title' => get_the_title($post),
						'excerpt' => get_the_excerpt($post),
						'url' => get_permalink($post),
						'image' => $thumb ? wp_get_attachment_image_url($thumb, 'large') : '',
						'alt' => $thumb ? get_post_meta($thumb, '_wp_attachment_image_alt', true) : '',
					];
				}

				wp_reset_postdata();

				$tabs[] = [
					'id' => $category->term_id,
					'name' => $category->name,
					'slug' => $category->slug,
					'posts' => $posts,
				];
			}
		}

		$all_query = new \WP_Query([
			'post_type' => 'work',
			'post_status' => 'publish',
			'posts_per_page' => -1,
			'orderby' => 'menu_order',
			'order' => 'ASC',
		]);

		$work_items = [];

		foreach ($all_query->posts as $post) {

			$thumb = get_post_thumbnail_id($post->ID);

			$terms = wp_get_post_terms($post->ID, 'work_category', [
				'fields' => 'slugs',
			]);

			$work_items[] = [
				'id' => $post->ID,
				'title' => get_the_title($post),
				'excerpt' => get_the_excerpt($post),
				'url' => get_permalink($post),
				'image' => $thumb ? wp_get_attachment_image_url($thumb, 'large') : '',
				'alt' => $thumb ? get_post_meta($thumb, '_wp_attachment_image_alt', true) : '',
				'categories' => $terms,
			];
		}

		wp_reset_postdata();

		$fields = [

			'g_works' => get_field('g_works'),

			'categories' => $categories,
			'tabs' => $tabs,
			'work_items' => $work_items,

			'block_title' => get_field('block-title'),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'bgshape' => (bool) get_field('bgshape'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'nolist' => (bool) get_field('nolist'),

			'background' => get_field('background') ?: 'none',

		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
			'nolist' => 'no-list',
		]);

		return $fields;
	}
}
