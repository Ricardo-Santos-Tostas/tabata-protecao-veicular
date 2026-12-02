# PHP built-in server for Render (Docker runtime — not Node)
FROM php:8.3-cli-alpine

WORKDIR /app

COPY . /app

# Render injects PORT; default 10000 for local docker runs
ENV PORT=10000

EXPOSE 10000

CMD ["sh", "-c", "php -S 0.0.0.0:${PORT} -t /app"]
