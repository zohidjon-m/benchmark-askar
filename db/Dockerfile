FROM busybox:1.36.1@sha256:73aaf090f3d85aa34ee199857f03fa3a95c8ede2ffd4cc2cdb5b94e566b11662 AS busybox

FROM mysql:8.0.36@sha256:a532724022429812ec797c285c1b540a644c15e248579c6bfdf12a8fbaab4964

COPY --from=busybox /bin/busybox /usr/local/busybox/busybox
COPY --from=busybox /lib/ /usr/local/busybox/lib/
COPY docker/busybox-helper.sh /usr/local/bin/busybox-helper.sh
COPY docker/drop-route-mysql.sh /usr/local/bin/drop-route-mysql.sh

ENTRYPOINT ["/bin/sh", "/usr/local/bin/drop-route-mysql.sh"]
CMD ["mysqld"]
