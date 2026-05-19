FROM php:8.2-fpm-alpine

# ========================================
# Install essential packages and extensions
# ========================================
RUN apk add --no-cache \
    # Development tools
    build-base \
    autoconf \
    curl \
    wget \
    git \
    # Database
    mysql-client \
    # Image processing
    imagemagick-dev \
    # SSL/TLS
    openssl \
    # Compression
    zip \
    unzip \
    bzip2 \
    # Other utilities
    supervisor \
    bash \
    vim \
    # oniguruma for mbstring
    oniguruma-dev

# ========================================
# Install PHP Extensions
# ========================================
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
    mysqli \
    pdo \
    pdo_mysql \
    mbstring \
    gd \
    zip \
    opcache \
    intl \
    sockets \
    bcmath \
    ctype \
    fileinfo \
    curl \
    json

# ========================================
# Install Redis PHP extension
# ========================================
RUN pecl install redis \
    && docker-php-ext-enable redis

# ========================================
# Install Composer
# ========================================
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# ========================================
# Create app user
# ========================================
RUN addgroup -g 1000 appgroup && \
    adduser -u 1000 -G appgroup -s /bin/sh -D appuser

# ========================================
# Copy php.ini configuration
# ========================================
COPY php.ini /usr/local/etc/php/conf.d/app.ini
COPY www.conf /usr/local/etc/php-fpm.d/www.conf

# ========================================
# Set working directory
# ========================================
WORKDIR /var/www/html

# ========================================
# Change ownership
# ========================================
RUN chown -R appuser:appgroup /var/www/html

# ========================================
# Expose port
# ========================================
EXPOSE 9000

# ========================================
# Health check
# ========================================
HEALTHCHECK --interval=10s --timeout=5s --retries=5 \
    CMD php-fpm -v || exit 1

# ========================================
# Set user
# ========================================
USER appuser

# ========================================
# Start PHP-FPM
# ========================================
CMD ["php-fpm"]
