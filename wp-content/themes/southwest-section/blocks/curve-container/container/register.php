<?php
add_action('acf/init', function() {
    if( function_exists('acf_register_block_type') ) {
        acf_register_block_type(array(
            'name'              => 'curve-container',
            'title'             => __('Curve Container'),
            'description'       => __('A container block that accepts inner blocks with layout options'),
            'render_template'   => __DIR__ . '/render.php',
            'category'          => 'layout',
            'icon'              => 'screenoptions',
            'keywords'          => array('container', 'curve', 'layout'),
            'mode'              => 'preview',
            'acf_block_version' => 3,
            'supports'          => array(
                'inner_blocks' => true,
                'jsx'          => true,
            ),
            'inner_blocks' => array(
                array( 'core/heading', array( 'level' => 2, 'content' => 'Title Goes Here' ) ),
                array( 'core/paragraph', array( 'content' => 'Add your content inside the curve...' ) ),
            ),
        ));
    }
});

function enqueue_curve_container_block_editor_assets() {
    wp_enqueue_style(
        'curve-container-block-style',
        get_template_directory_uri() . '/blocks/curve-container/container/curve-container-admin.css',
        array(),
        filemtime(get_template_directory() . '/blocks/curve-container/container/curve-container-admin.css')
    );
}
add_action('enqueue_block_editor_assets', 'enqueue_curve_container_block_editor_assets');

if( function_exists('acf_add_local_field_group') ) {
    acf_add_local_field_group(array(
        'key' => 'group_curve_container',
        'title' => 'Curve Container Options',
        'fields' => array(
            array(
                'key' => 'field_section_id',
                'label' => 'Section Id',
                'name' => 'section_id',
                'type' => 'text',
                'instructions' => 'Enter a unique ID for the section',
                'required' => 0,
                'return_format' => 'array', // url, id, alt available
                'preview_size' => 'medium',
                'library' => 'all',
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
            ),
            array(
                'key' => 'field_bg_image',
                'label' => 'Background Image',
                'name' => 'bg_image',
                'type' => 'image',
                'required' => 0,
                'return_format' => 'array', // url, id, alt available
                'preview_size' => 'medium',
                'library' => 'all',
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
            ),
            array(
                'key' => 'field_background_color',
                'label' => 'Background Color',
                'name' => 'background_color',
                'type' => 'color_picker',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'enable_opacity' => 1,
                'return_format' => 'string',
            ),
            array(
                'key' => 'field_mask_curve',
                'label' => 'Mask Curve',
                'name' => 'mask_curve',
                'type' => 'select',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    'none' => 'None',
                    'mask-curve-1' => 'Mask Curve 1',
                    'mask-curve-2' => 'Mask Curve 2',
                    'mask-curve-3' => 'Mask Curve 3',
                    'mask-curve-4' => 'Mask Curve 4',
                    'mask-curve-5' => 'Mask Curve 5',
                    'mask-curve-6' => 'Mask Curve 6',
                    'mask-curve-7' => 'Mask Curve 7',
                    'mask-curve-8' => 'Mask Curve 8',
                ),
                'default_value' => 'none',
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 0,
                'return_format' => 'value',
                'ajax' => 0,
                'placeholder' => '',
            ),
            array(
                'key' => 'field_curve_container_bg_overlay',
                'label' => 'Bg Overlay',
                'name' => 'bg_overlay',
                'type' => 'true_false',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'message' => 'Enable Overlay',
                'default_value' => 0,
                'ui' => 0,
                'return_format' => 'value',
            ),
            array(
                'key' => 'field_show_breadcrumb',
                'label' => 'Show Breadcrumb',
                'name' => 'show_breadcrumb',
                'type' => 'true_false',
                'required' => 0,
                'conditional_logic' => 0,
                'message' => 'Show Breadcrumb',
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'choices' => array(
                    1 => 'Yes',
                    0 => 'No',
                ),
                'default_value' => 0,
                'allow_null' => 0,
                'multiple' => 0,
                'ui' => 0,
                'return_format' => 'value',
                'ajax' => 0,
                'placeholder' => '',
            ),
            array(
                'key' => 'field_curve_container_title',
                'label' => 'Title',
                'name' => 'title',
                'type' => 'text',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'placeholder' => '',
                'prepend' => '',
                'append' => '',
                'maxlength' => '',
            ),
            array(
                'key' => 'field_curve_container_description',
                'label' => 'Description',
                'name' => 'description',
                'type' => 'wysiwyg',
                'required' => 0,
                'conditional_logic' => 0,
                'wrapper' => array(
                    'width' => '',
                    'class' => '',
                    'id' => '',
                ),
                'default_value' => '',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 1,
                'delay' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'block',
                    'operator' => '==',
                    'value' => 'acf/curve-container',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => '',
        'active' => true,
        'description' => '',
        'show_in_rest' => 0,
    ));
}