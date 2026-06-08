# Infraestructura Web de Alta Disponibilidad con Docker

Proyecto Fin de Ciclo (ASIR) - Xabier Garcia Lema.

Infraestructura web de alta disponibilidad basada en contenedores: balanceo de
carga con Nginx, capa web redundante, base de datos MariaDB y monitorizacion
con Prometheus y Grafana. Orquestado con Docker Compose.

## Requisitos

- Docker Engine 24+ y Docker Compose v2

## Despliegue

    docker compose up -d --build
    docker compose ps

## Acceso

- Portal web: http://localhost:8080
- Grafana: http://localhost:3000 (admin / admin)

## Prueba de alta disponibilidad

    docker compose stop web1    # el servicio sigue disponible via web2
    docker compose start web1   # se reincorpora automaticamente

## Estructura

- docker-compose.yml : orquestacion de los servicios
- nginx/ : configuracion del balanceador de carga
- web/ : aplicacion y Dockerfile de los nodos web
- db/ : esquema inicial de la base de datos
- monitoring/ : configuracion de Prometheus
