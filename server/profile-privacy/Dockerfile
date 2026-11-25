ARG BASE_IMAGE
FROM ${BASE_IMAGE}
USER root
COPY local-dev/theme/functions.php /app/themes/lookin-base/functions.php
COPY local-dev/theme/privacy /app/themes/lookin-base/privacy
COPY local-dev/theme/settings/parts/navbar.blade.php /app/themes/lookin-base/settings/parts/navbar.blade.php
COPY local-dev/theme/users/profile.blade.php /app/themes/lookin-base/users/profile.blade.php
USER 1000:1000
