ARG BASE_IMAGE
FROM ${BASE_IMAGE}
USER root
COPY local-dev/theme/proposals/Proposals.php /app/themes/lookin-base/proposals/Proposals.php
COPY local-dev/theme/proposals/index.blade.php /app/themes/lookin-base/proposals/index.blade.php
COPY local-dev/theme/proposals/show.blade.php /app/themes/lookin-base/proposals/show.blade.php
RUN php -l /app/themes/lookin-base/proposals/Proposals.php
USER 1000:1000
USER root
COPY scripts/backfill-proposal-authors.php /opt/lookin/backfill-proposal-authors.php
RUN php -l /opt/lookin/backfill-proposal-authors.php
USER 1000:1000
