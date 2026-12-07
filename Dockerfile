FROM php:8.2-apache

# Rozszerzenie XSL dla PHP (XSLTProcessor w faktura.php)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libxslt1-dev \
    && docker-php-ext-install xsl \
    && rm -rf /var/lib/apt/lists/*

COPY . /var/www/html/

# Katalog na konta użytkowników - poza stroną, zapisywalny dla Apache
RUN mkdir -p /var/www/dane && chown www-data:www-data /var/www/dane

EXPOSE 80
