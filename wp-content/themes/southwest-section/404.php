<?php
/**
 * 404 Template - Custom Standalone Page
 * File: 404.php
 */
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Not Found - <?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class('error-404-page'); ?>>

    <section class="not-found">
        <div class="error-content">
            <h1 class="error-title font-black">404</h1>
            <h2 class="error-subtitle text-2xl font-bold my-3">Oops! Page not found</h2>
            <p class="error-message my-4">
                The page you are looking for doesn’t exist or has been moved.
            </p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="error-button">Go Back Home</a>
        </div>
    </section>

    <?php wp_footer(); ?>
</body>
</html>
