FROM php:8.2-alpine

WORKDIR /var/www/html

RUN apk update

# common tools
RUN apk add --no-cache \
    bash \
    curl \
    wget \
    zip \
    unzip \
    git \
    vim

# dev tools
RUN apk add --no-cache \
    autoconf \
    automake \
    c-ares \
    c-ares-dev \
    dpkg \
    dpkg-dev \
    file \
    g++ \
    gcc \
    libgcc \
    libstdc++ \
    libtool \
    make \
    openssl \
    openssl-dev \
    pcre-dev \
    pkgconf \
    re2c \
    zlib \
    zlib-dev \
    libcurl \
    libpq-dev \
    curl-dev \
    mariadb-dev \
    linux-headers \
    supervisor


# extensions
RUN docker-php-ext-install \
    pdo_pgsql \
    pgsql \
    opcache \
    sockets \
    pcntl && \
    echo "opcache.enable_cli=1" >> /usr/local/etc/php/conf.d/docker-php-ext-opcache.ini && \
    pecl install redis && docker-php-ext-enable redis

# Cài đặt openswoole extension
RUN pecl install openswoole \
    && docker-php-ext-enable openswoole

# install composer
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN curl -sS https://getcomposer.org/installer | php && \
    mv composer.phar /usr/local/bin/composer && \
    composer self-update --clean-backups

# dev tools
RUN apk add --no-cache \
    gdb \
    strace \
    valgrind

# Install Node.js + pnpm (Alpine)
RUN apk add --no-cache nodejs npm \
    && npm install -g pnpm

# Create directories
RUN mkdir -p /var/www/html/vendor \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache \
    /var/www/html/logs \
    /home/www/supervisor \
    /var/log/supervisor \
    /var/run \
    && touch /var/www/html/logs/{octane.log,scheduler.log,worker.log,ssr-server.log} \
    && chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache /var/www/html/logs \
    && chmod -R 755 /home/www/supervisor \
    && chmod -R 775 /var/www/html/logs \
    && chmod -R 755 /var/log/supervisor \
    && chmod -R 777 /var/run

COPY . /var/www/html/

RUN git config --global --add safe.directory /var/www/html
# Install dependencies
RUN composer install --optimize-autoloader --no-dev

# Copy supervisord.conf vào đúng chỗ mà CMD gọi
COPY docker/supervisord.conf /etc/supervisord.conf

# Copy các file service config vào thư mục mặc định của supervisor
COPY docker/supervisord.d/schedule.conf /etc/supervisor/conf.d/schedule.conf
COPY docker/supervisord.d/queue-worker.conf /etc/supervisor/conf.d/queue-worker.conf
COPY docker/supervisord.d/laravel-octane.conf /etc/supervisor/conf.d/laravel-octane.conf
# COPY docker/supervisord.d/laravel-reverb.conf /etc/supervisor/conf.d/laravel-reverb.conf
# Prebuild startup script
COPY /start.sh /start.sh
RUN chmod +x /start.sh

# Set user
USER root

EXPOSE 80

CMD ["/start.sh"]

