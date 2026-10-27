#!/bin/bash

docker compose up -d
docker compose exec app composer install
docker compose exec vite npm install
docker compose exec app art key:generate
docker compose exec app art migrate
