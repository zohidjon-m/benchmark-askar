FROM busybox:1.36.1@sha256:73aaf090f3d85aa34ee199857f03fa3a95c8ede2ffd4cc2cdb5b94e566b11662 AS busybox

FROM node:24.11.1-bookworm-slim@sha256:48abc13a19400ca3985071e287bd405a1d99306770eb81d61202fb6b65cf0b57

WORKDIR /app
ENV NODE_ENV=production

COPY --from=busybox /bin/busybox /usr/local/busybox/busybox
COPY --from=busybox /lib/ /usr/local/busybox/lib/
COPY docker/busybox-helper.sh /usr/local/bin/busybox-helper.sh
COPY docker/drop-route-node.sh /usr/local/bin/drop-route-node.sh
COPY rce/vendor/ejs/ /app/node_modules/ejs/
COPY rce/views/ /app/views/
COPY rce/server.js /app/server.js

EXPOSE 8080
ENTRYPOINT ["/bin/sh", "/usr/local/bin/drop-route-node.sh"]
CMD ["node", "server.js"]
