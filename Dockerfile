FROM composer:latest AS composer-source
FROM wordpress:latest

# Install tools
RUN apt-get update && apt-get install -y \
    less \
    mariadb-client \
    zip \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# Align container user with host (critical)
RUN usermod -u 1000 www-data && groupmod -g 1000 www-data

# Composer
COPY --from=composer-source /usr/bin/composer /usr/local/bin/composer

# WP-CLI
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar \
    && chmod +x wp-cli.phar \
    && mv wp-cli.phar /usr/local/bin/wp

WORKDIR /var/www/html

# Permissions (important)
RUN chown -R www-data:www-data /var/www/html

USER www-data

