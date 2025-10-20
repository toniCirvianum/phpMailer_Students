FROM php:8.2-apache

# Xdebug (opcional)
RUN apt-get update && apt-get install -y git zip unzip curl\
    && rm -rf /var/lib/apt/lists/*
RUN pecl install xdebug-3.2.1 \
    && docker-php-ext-enable xdebug
RUN { \
  echo "zend_extension=xdebug"; \
  echo "xdebug.mode=develop,debug"; \
  echo "xdebug.start_with_request=yes"; \
  echo "xdebug.discover_client_host=false"; \
  echo "xdebug.client_host=host.docker.internal"; \
  echo "xdebug.client_port=9003"; \
  echo "xdebug.log_level=0"; \
} > /usr/local/etc/php/conf.d/xdebug.ini
# Eines + Composer
RUN curl -sS https://getcomposer.org/installer \
       | php -- --install-dir=/usr/local/bin --filename=composer

# Apache
RUN a2enmod rewrite

# Directori de treball
WORKDIR /var/www/html

# Entrypoint que farà composer a l’arrencada
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
