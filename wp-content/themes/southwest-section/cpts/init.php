<?php
/**
 * Auto-load all Custom Post Types
 * Each CPT folder should have an init.php file
 */
$cpts_dir = get_template_directory() . '/cpts';

foreach (glob($cpts_dir . '/*/init.php') as $cpt_init) {
    require $cpt_init;
}
