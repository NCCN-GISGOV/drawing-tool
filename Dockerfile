#################################################
# Build assets
#################################################

FROM docker.io/library/node:lts-alpine AS assets

WORKDIR /assets

COPY src/package.json src/package-lock.json .
RUN npm install

COPY src/resources ./resources

RUN npm run build

#################################################
# Application
#################################################

FROM docker.io/dunglas/frankenphp:php8.6-alpine

# Install required system packages
RUN apk add --no-cache gdal-tools libkml-dev

# Install required PHP extensions
RUN install-php-extensions gettext pcntl pgsql zip

# Add PHP configuration
RUN cp $PHP_INI_DIR/php.ini-production $PHP_INI_DIR/php.ini
# Increase upload limits ; see https://www.php.net/manual/fr/ini.core.php#ini.upload-max-filesize
RUN sed -i 's/upload_max_filesize = .*/upload_max_filesize = 5M/' $PHP_INI_DIR/php.ini

# Install Composer
COPY --from=docker.io/library/composer:latest /usr/bin/composer /usr/local/bin/composer

# Change working directory
WORKDIR /app

# Install Composer dependencies
COPY src/composer.json src/composer.lock .
COPY src/libraries ./libraries
RUN composer install --no-progress --no-dev --no-scripts --no-autoloader

# Copy application files
COPY src/ .

# Copy built assets from the assets stage
COPY --from=assets /assets/public ./public

# Finalize Composer autoload
RUN composer dump-autoload --optimize

# Add additional capability to bind to port 80 and 443
RUN setcap CAP_NET_BIND_SERVICE=+eip /usr/local/bin/frankenphp
# Give write access to /config/caddy and /data/caddy
RUN chown -R nobody:nobody /config/caddy /data/caddy

# Running as non-root user
USER nobody

EXPOSE 80
EXPOSE 443
EXPOSE 443/udp
