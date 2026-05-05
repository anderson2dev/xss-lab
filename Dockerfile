FROM php:7.4-cli
WORKDIR /src
COPY ./src .
CMD ["php", "-S", "0.0.0.0:8000"]