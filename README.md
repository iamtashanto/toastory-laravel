# Toastory for Laravel

Flash notifications across redirects and render Toastory's browser toolkit from Blade. The Composer package includes the web assets, so a Laravel app can use it without a Node build.

```sh
composer require iamtashanto/toastory-laravel
php artisan vendor:publish --tag=toastory-assets
```

Add `<x-toastory::feedback />` once to the page layout. Laravel automatically registers the provider. Inject `TAShanto\Toastory\Toastory` in a controller that uses the web middleware.

```php
$toastory->toast('Changes saved', tone: 'success');
return back();
```

On the client, `window.toastory` exposes `toast`, `alert`, `confirm`, `prompt`, `steps`, `sheet`, `bottomSheet`, and `loading`. Listen for the `toastory:ready` event if your script runs before the browser module. Server-queued dialogs dispatch `toastory:result` with their result. Use your normal Laravel authorization and CSRF handling for any request made after confirmation.

For framework examples, see [the Toastory documentation](https://toastory.tashanto.com/docs).
