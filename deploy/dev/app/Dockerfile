services:
  app:
    image: messenger-php:8.3
    container_name: dev_app
    restart: unless-stopped
    env_file: .env
    volumes:
      - ${APP_CODE_PATH}:/var/www/html
    networks:
      messenger_net:
        aliases: [app]
networks:
  messenger_net:
    name: messenger_dev_net
    external: true
