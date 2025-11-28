FROM nginx:1.26-alpine

COPY ./docker/containers/nginx/conf.d/default.conf /etc/nginx/conf.d/default.conf
COPY ./docker/containers/nginx/conf.d/realip.conf /etc/nginx/conf.d/realip.conf
COPY ./docker/containers/nginx/fastcgi_params /etc/nginx/

RUN apk add curl

WORKDIR /app
