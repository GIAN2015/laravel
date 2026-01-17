# Laravel Backend (Docker) - Guia de despliegue local

Este proyecto levanta el backend Laravel usando Docker Compose sigue estos pasos en orden para levantarlo en local

##
Instalar en tu pc

-Docker


Verificair el .env que de ser copiado con el comando 


copy.env.example .env


APP_NAME="Laravel API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8090

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=appdb

DB_USERNAME=appuse
DB_PASSWORD=apppass


#levantas docker con:

docker compose up -d --build

#instalar dependencias docker

docker exec -it prueba-app compose install

#generar app_key

docker exec -it prueba-app php artisan key:generate

#migraciones

docker exec -it prueba-app php artisan migrate 

#pruebas
docker compose ps
