FROM node:22-bookworm-slim

RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        php-cli \
        php-mbstring \
        php-xml \
        php-curl \
        php-zip \
        php-bcmath \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html