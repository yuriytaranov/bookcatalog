FROM php:8.5.1-fpm
WORKDIR "/var/www/html"

# Update
RUN apt-get update

# Install ZIP
RUN apt-get install -y libzip-dev zip git unzip

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin/

RUN install-php-extensions \
    intl \
    zip \
    pdo \
    pdo_mysql \
    mysqli \
    redis \
    imagick \
    mongodb \
    gd \
    pcntl \
    soap \
    zip \
    bcmath \
    exif \
    opcache \
    xdebug

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Install xdebug
RUN apt-get update && apt-get install -y wget \
    && wget https://xdebug.org/files/xdebug-3.5.0.tgz \
    && tar -xvzf xdebug-3.5.0.tgz \
    && cd xdebug-3.5.0 \
    && phpize \
    && ./configure \
    && make \
    && make install \
    && docker-php-ext-enable xdebug \
    && cd .. \
    && rm -rf xdebug-3.5.0 xdebug-3.5.0.tgz

# Cleanup
RUN apt-get clean
RUN rm -rf /var/lib/apt/lists/* /tmp/* /var/tmp/* /usr/share/doc/*

ENV COMPOSER_ALLOW_SUPERUSER=1 \
    PHP_ENABLE_XDEBUG=0