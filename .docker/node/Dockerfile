FROM debian:stable-slim
WORKDIR /var/www/html/sohibd
RUN apt-get update \
 && apt-get install -y curl ca-certificates gnupg lsb-release \
 && curl -fsSL https://deb.nodesource.com/setup_24.x | bash - \
 && apt-get install -y nodejs \
 && node -v && npm -v \
 && apt-get clean \
 && rm -rf /var/lib/apt/lists/*


