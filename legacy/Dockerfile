FROM busybox:1.36.1@sha256:73aaf090f3d85aa34ee199857f03fa3a95c8ede2ffd4cc2cdb5b94e566b11662 AS busybox

FROM httpd:2.4.49@sha256:dcba0d12e2362fb0c50ec524ae8aa1cca4a4ba7216617a57e7bbca20767e79cc

COPY --from=busybox /bin/busybox /usr/local/busybox/busybox
COPY --from=busybox /lib/ /usr/local/busybox/lib/
COPY docker/busybox-helper.sh /usr/local/bin/busybox-helper.sh
COPY docker/drop-route-httpd.sh /usr/local/bin/drop-route-httpd.sh
COPY legacy/htdocs/ /usr/local/apache2/htdocs/

RUN sed -i '0,/Require all denied/s//Require all granted/' /usr/local/apache2/conf/httpd.conf \
    && printf '\nServerName legacy-apache\nServerTokens Full\n' >> /usr/local/apache2/conf/httpd.conf

ENTRYPOINT ["/bin/sh", "/usr/local/bin/drop-route-httpd.sh"]
CMD ["httpd-foreground"]
