#!/bin/bash
set -e
MONGO_EXT="/nix/store/28awk63shjqzi2hzlk1qfyachq08jk34-php-mongodb-2.0.0/lib/php/extensions/mongodb.so"
mkdir -p .mongodb-data
if ! pgrep -x mongod > /dev/null; then
  mongod --dbpath .mongodb-data --bind_ip 127.0.0.1 --port 27017 --fork --logpath .mongodb-data/mongod.log
fi
exec php -d extension="$MONGO_EXT" -S 0.0.0.0:5000 -t . router.php
