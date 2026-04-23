# BlogNest

PHP blogging platform using MongoDB.

## Stack
- PHP 8.2 (built-in dev server)
- MongoDB 7 (local, port 27017, data in `.mongodb-data/`)
- PHP `mongodb` extension loaded via `-d extension=...`
- Frontend: PHP pages in `frontend/`, CSS in `css/`, JS in `js/`
- Backend API: PHP scripts in `backend/api/`
- Admin: `admin/`

## Run
`bash start.sh` — starts mongod (if not running) and PHP server on `0.0.0.0:5000` using `router.php` so `/` serves `frontend/index.php`.

## Deployment
VM target running `bash start.sh`.
