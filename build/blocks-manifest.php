<?php
// This file is generated. Do not modify it manually.
return array(
	'youtube-video' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'create-block/youtube-video',
		'version' => '0.1.0',
		'title' => 'Youtube Video',
		'category' => 'media',
		'icon' => 'video-alt',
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
		'textdomain' => 'youtube-video',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	)
);
