FROM devilbox/php-fpm:8.2-work

USER root

# Install MySQL-related PHP extensions used by both systems
RUN docker-php-ext-install mysqli pdo_mysql \
    && docker-php-ext-enable mysqli pdo_mysql

# Copy custom php.ini settings
COPY conf.d/php.ini /usr/local/etc/php/conf.d/zz-custom.ini

WORKDIR /var/www

EXPOSE 9000

CMD ["php-fpm"]