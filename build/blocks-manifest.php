<?php
// This file is generated. Do not modify it manually.
return array(
	'youtube-video' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/block1',
		'version' => '0.1.0',
		'title' => 'Youtube Video',
		'category' => 'media',
		'description' => 'A custom block for displaying a YouTube video.',
		'example' => array(
			
		),
		'attributes' => array(
			'editingMode' => array(
				'type' => 'boolean',
				'default' => true
			),
			'vedioId' => array(
				'type' => 'string'
			)
		),
		'supports' => array(
			'anchor' => true,
			'align' => true,
			'color' => array(
				'background' => true,
				'text' => true,
				'link' => true,
				'gradients' => true,
				'custom' => true
			),
			'html' => false,
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true
			),
			'typography' => array(
				'fontSize' => true,
				'lineHeight' => true,
				'fontFamily' => true,
				'textTransform' => true,
				'textDecoration' => true
			)
		),
		'textdomain' => 'block1',
		'editorScript' => 'file:./index.js'
	)
);
