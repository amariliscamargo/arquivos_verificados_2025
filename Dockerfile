FROM php:5-apache

LABEL maintainer="Michel Filipe <michel.reis@solides.com.br>"

ARG PROFILERAPI_ENVIRONMENT=production
ENV PROFILERAPI_ENVIRONMENT=${PROFILERAPI_ENVIRONMENT}

WORKDIR /usr/local/src/app
COPY . .

RUN apt-get update && apt-get install -y apt-utils && apt-get upgrade -y && \
    if [ $PROFILERAPI_ENVIRONMENT = "development" ]; then \
        mv ${PHP_INI_DIR}/php.ini-development ${PHP_INI_DIR}/php.ini && \
        pecl install xdebug-2.5.5 && docker-php-ext-enable xdebug && \
        echo "xdebug.remote_autostart=1" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
        echo "xdebug.remote_enable=1" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini && \
        echo "xdebug.remote_connect_back=1" >> ${PHP_INI_DIR}/conf.d/docker-php-ext-xdebug.ini; \
    else \
        mv ${PHP_INI_DIR}/php.ini-production ${PHP_INI_DIR}/php.ini; \
    fi && \
    docker-php-ext-install mysqli && \
    a2enmod rewrite expires

EXPOSE 80

COPY ./ /var/www/html/