FROM php:8.3-cli

RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev libjpeg-dev libwebp-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp --with-freetype \
    && docker-php-ext-install gd \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY . /app

EXPOSE 8080

CMD ["php", "-d", "upload_max_filesize=20M", "-d", "post_max_size=24M", "-d", "memory_limit=1G", "-d", "max_execution_time=120", "-S", "0.0.0.0:8080", "-t", "web"]
