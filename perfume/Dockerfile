FROM php:8.2-apache
COPY . /var/www/html/
RUN sed -i 's/Listen 80/Listen ${PORT}/' /etc/apache2/ports.conf \
 && sed -i 's/:80>/:${PORT}>/' /etc/apache2/sites-available/000-default.conf
ENV PORT=10000
EXPOSE 10000
CMD ["apache2-foreground"]
