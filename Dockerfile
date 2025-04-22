FROM php:8.3-fpm

RUN apt-get update && apt-get install -y \
     git \
       curl \
       libpng-dev \
       libonig-dev \
       libxml2-dev \
       zip \
       unzip \
       nodejs \
       npm \
       postgresql-client \
       libpq-dev

RUN apt-get clean && rm -rf /var/lib/apt/lists/*


RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd


COPY --from=composer:latest /usr/bin/composer /usr/bin/composer


WORKDIR /var/www


COPY . /var/www/


RUN composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev


RUN npm ci && NODE_ENV=production npm run build
RUN if [ -d "public/build" ]; then echo "Build successfully"; else echo "build failed"; exit 1; fi


COPY docker-entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/docker-entrypoint.sh


EXPOSE 8000


ENTRYPOINT ["docker-entrypoint.sh"]
