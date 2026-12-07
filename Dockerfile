FROM php:8.2-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends libxslt1-dev \
    && docker-php-ext-install xsl \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/

RUN mkdir -p /var/www/dane && chown www-data:www-data /var/www/dane

EXPOSE 80
