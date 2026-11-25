# Incremental repair on top of the current verified application image.
ARG BASE_IMAGE
FROM ${BASE_IMAGE}
USER root
COPY resources/views/vendor/notifications /app/resources/views/vendor/notifications
COPY local-dev/theme/users/parts/form.blade.php /app/themes/lookin-base/users/parts/form.blade.php
USER 1000:1000
