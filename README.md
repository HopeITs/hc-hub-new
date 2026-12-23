# HC Hub (new)

Empty rebuild of the hub. Parts are brought over from `E:\hc-hub` one at a time, only on request.

- Run: `php artisan serve --port=8030`; assets: `npm run dev` or `npm run build`.
- Database: MySQL `hc_hub_new`; reset with `php artisan migrate:fresh --seed`.
- Build phase: in `local` and `testing`, everyone is signed in as the default user and every permission passes (`SignInDefaultUser`, `AppServiceProvider`). Both are off in other environments.
