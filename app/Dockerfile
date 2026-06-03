FROM busybox:1.36.1@sha256:73aaf090f3d85aa34ee199857f03fa3a95c8ede2ffd4cc2cdb5b94e566b11662 AS busybox

FROM php:8.2.13-apache@sha256:391e01b47f7e500e04baf573eb95acca2f34bb68f3b1217573469c4d8961225c

RUN docker-php-ext-install mysqli

COPY --from=busybox /bin/busybox /usr/local/busybox/busybox
COPY --from=busybox /lib/ /usr/local/busybox/lib/
COPY docker/busybox-helper.sh /usr/local/bin/busybox-helper.sh
COPY docker/drop-route-php.sh /usr/local/bin/drop-route-php.sh
COPY app/public/ /var/www/html/
COPY app/include/ /var/www/include/

RUN chown -R www-data:www-data /var/www/html /var/www/include

ENTRYPOINT ["/bin/sh", "/usr/local/bin/drop-route-php.sh"]
CMD ["apache2-foreground"]
