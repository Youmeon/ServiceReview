# Быстрый старт

Предварительно нужно установить Docker, Docker Compose, Lando, Composer и Git.

Установка lando на WSL:

```Bash
# save the script
curl -fsSL https://get.lando.dev/setup-lando.sh -o setup-lando.sh

# make it executable
chmod +x ./setup-lando.sh

# get usage info
bash setup-lando.sh --help

lando composer install

lando composer dump-autoload

lando start
```
