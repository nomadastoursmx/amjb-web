# Imagen de producción para el sitio de la AMJB.
# Uso local: docker build -t amjb-web . && docker run -p 8080:80 amjb-web

FROM php:8.3-apache

# Módulos necesarios para .htaccess, cabeceras, caché y compresión.
RUN a2enmod rewrite headers expires deflate \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Copia del sitio.
COPY . /var/www/html/

# Permisos de escritura solo para el respaldo del formulario.
RUN mkdir -p /var/www/html/storage \
    && chown -R www-data:www-data /var/www/html/storage \
    && chmod 775 /var/www/html/storage

EXPOSE 80
