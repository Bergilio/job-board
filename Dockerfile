# -----------------------------------------------------------------------------
# LBAW Laravel Application Dockerfile - Versão Final Corrigida
# -----------------------------------------------------------------------------

FROM php:8.3-fpm

# 1. Instalar dependências (Adicionada libicu-dev para a extensão intl)
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       nginx \
       libpq-dev \
       ca-certificates \
       libicu-dev \
    && docker-php-ext-install pdo_pgsql intl \
    && rm -rf /var/lib/apt/lists/* \
    && rm -f /etc/nginx/sites-enabled/default

# Definir o diretório de trabalho
WORKDIR /var/www

# 2. COPIAR APLICAÇÃO E DEFINIR PROPRIEDADE
COPY --chown=www-data:www-data . .

# 3. GARANTIR PERMISSÕES DE ESCRITA (Crucial para a cache e logs do Laravel)
RUN chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Copiar ficheiros de configuração específicos
COPY ./etc/php/php.ini /usr/local/etc/php/conf.d/php.ini
COPY ./etc/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY .env.production /var/www/.env
COPY docker_run.sh /docker_run.sh

# Garantir que o script de entrada é executável
RUN chmod +x /docker_run.sh

# Expor a porta 80
EXPOSE 80

# Comando para iniciar o PHP-FPM e o Nginx
CMD ["/docker_run.sh"]