## Installation

Install Docker and then run this in Terminal within the directory:

```
docker run --rm \
    -v $(pwd):/opt \
    -w /opt \
    laravelsail/php80-composer:latest \
    bash -c "composer install"
```

This will run `composer install` via docker, downloading Laravel Sail's PHP 8 Image.

After this, copy `.env.sail` to `.env` - these details will be used to create the database etc with Docker.

## Using Laravel Sail

To turn on Laravel sail once setup is complete, or on future installations - simply run `./vendor/bin/sail up` from your project's directory.

## First Time Use

Don't forget to run `./vendor/bin/sail artisan migrate` to include the database and `./vendor/bin/sail artisan db:seed` to feed the table with sample data.

