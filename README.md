# EPay Integration for Laravel

A Laravel package that provides a **GUI-based integration for EPay**, allowing you to configure and manage your EPay API integration directly from your Laravel application.

With this package, you can:

* Configure EPay login/API credentials through a GUI
* Register and manage your EPay API integration
* Store integration credentials in your Laravel application
* Access and use the configured EPay integration
* Publish the EPay module, configuration, and database migrations
* Integrate EPay functionality into your Laravel application without building your own configuration interface

---

## Requirements

Before installing this package, make sure your application meets the following requirements:

* PHP `7.3` or higher
* Laravel `8.x`, `9.x`, `10.x`, or `11.x`
* Composer

The package currently supports:

```text
PHP:      ^7.3 | ^8.0
Laravel:  ^8.0 | ^9.0 | ^10.0 | ^11.0
```

---

# Installation

Install the package using Composer:

```bash
composer require delickate/epay-integration:^1.0.1
```
pubpish it

```bash
php artisan vendor:publish --provider="Delickate\EpayIntegration\EpayIntegrationServiceProvider"
```

run migrations now either like this

```bash
php artisan migrate
```

or each table migration separatly

```bash
php artisan migrate --path=database/migrations/2026_07_10_000000_create_epay_client_info_table.php
php artisan migrate --path=database/migrations/2026_07_10_100048_create_epay_logs_table.php
php artisan migrate --path=database/migrations/2026_07_10_105247_create_epay_end_points_table.php

```

and add following html in your left navigation
```bash
<li><a href='./epay/client-info'>Client info</a></li>
<li><a href='./epay/epay-endpoints'>End points</a></li>
<li><a href='./epay/epay-logs'>epay logs</a></li>
```

After installation, Laravel should automatically discover the package service provider.

You can verify that the package has been installed successfully by running:

```bash
php artisan list
```

---

# Package Installation

After installing the package, run the package installation command:

```bash
php artisan epay:install
```

This command publishes the files required by the EPay integration.

> **Note:** If your installed version uses `EpayIntegration:install` as the command signature, use:
>
> ```bash
> php artisan EpayIntegration:install
> ```

---

# Manual Publishing

You can also publish the package components individually.

## Publish EPay Module

To publish the EPay module:

```bash
php artisan vendor:publish --tag=epay-integration
```

The module will be published to:

```text
Modules/EPay
```

---

## Publish Configuration

To publish the EPay configuration file:

```bash
php artisan vendor:publish --tag=epay-config
```

The configuration file will be available at:

```text
config/epay.php
```

---

## Publish Migrations

To publish the package migrations:

```bash
php artisan vendor:publish --tag=epay-migrations
```

The migrations will be copied to:

```text
database/migrations
```

After publishing the migrations, run:

```bash
php artisan migrate
```

---

# Publish Everything

If you want to publish all package resources at once, you can use:

```bash
php artisan vendor:publish --provider="Delickate\EpayIntegration\EpayIntegrationServiceProvider"
```

Alternatively, publish each component separately:

```bash
php artisan vendor:publish --tag=epay-integration
php artisan vendor:publish --tag=epay-config
php artisan vendor:publish --tag=epay-migrations
```

---

# Configuration

After installation, the package configuration is available at:

```text
config/epay.php
```

The configuration file contains the settings required by the EPay integration.

Example:

```php
return [

    /*
    |--------------------------------------------------------------------------
    | EPay Configuration
    |--------------------------------------------------------------------------
    */

    // EPay configuration options

];
```

> **Important:** Do not commit sensitive EPay credentials to your source-control repository.

For production applications, sensitive credentials should preferably be managed using environment variables or the package's GUI configuration.

---

# EPay GUI

The main purpose of this package is to provide a **GUI for configuring and managing the EPay integration**.

After installing the package, open your Laravel application's EPay integration interface.

From the GUI, you can configure your EPay account/API integration without manually editing configuration files.

The GUI allows you to:

1. Enter your EPay login credentials.
2. Configure the required EPay API information.
3. Register your API integration.
4. Save the integration configuration.
5. Manage the registered integration.
6. Use the configured EPay integration from your Laravel application.

---

# Configure EPay Credentials

After installation, navigate to the EPay integration section of your application.

Enter the credentials provided by EPay.

Typical configuration may include:

```text
Username
Password
API Key
API Secret
Merchant ID
Account ID
Environment
```

> The exact fields displayed depend on the EPay integration configuration used by your application.

Save the configuration after entering the required credentials.

---

# Register Your API

Once the EPay credentials have been configured, use the GUI to register your API integration.

The registration process allows the package to establish the required connection between your Laravel application and EPay.

After successful registration, the integration can be used by your application.

---

# Using the EPay Integration

Once the integration has been configured and registered, your application can use the EPay integration functionality provided by the package.

Example:

```php
// Example usage

$epay = app('epay');

// Use the EPay integration here.
```

> The exact API methods available depend on the EPay integration implementation and the version of this package.

---

# Routes

The package automatically loads its routes using Laravel's service provider.

The package routes are loaded from:

```text
routes/web.php
```

You do not normally need to manually include these routes in your application's `routes/web.php`.

---

# Views

The package views are loaded using the `epay` namespace.

Package views are located at:

```text
resources/views
```

and are loaded using:

```php
$this->loadViewsFrom(
    __DIR__ . '/../resources/views',
    'epay'
);
```

This allows package views to be referenced using the `epay::` namespace.

Example:

```php
return view('epay::example');
```

---

# Database Migrations

The package loads its migrations automatically from:

```text
database/migrations
```

The package also allows the migrations to be published to your application's migration directory.

Publish the migrations:

```bash
php artisan vendor:publish --tag=epay-migrations
```

Then run:

```bash
php artisan migrate
```

---

# Updating the Package

To update the package to the latest compatible version:

```bash
composer update delickate/epay-integration
```

Or install a specific version:

```bash
composer require delickate/epay-integration:^1.0.1
```

After updating, if the package includes new migrations or publishable resources, run the appropriate publish command again.

---

# Troubleshooting

## Package command is not found

If:

```bash
php artisan epay:install
```

returns a command-not-found error, regenerate Composer's autoloader:

```bash
composer dump-autoload
```

Then run:

```bash
php artisan list
```

and check whether the EPay command is available.

---

## Package Discovery Error

If you see an error such as:

```text
Target class [Delickate\EpayIntegration\Console\InstallEpayModule] does not exist.
```

make sure the command file exists at:

```text
src/Console/InstallEpayModule.php
```

and that the class namespace is:

```php
namespace Delickate\EpayIntegration\Console;
```

The class name and filename must match:

```text
InstallEpayModule.php
        ↓
class InstallEpayModule
```

After correcting the package, run:

```bash
composer dump-autoload -o
```

---

## Clear Laravel Cache

If configuration or routes appear to be cached, run:

```bash
php artisan optimize:clear
```

This clears Laravel's cached configuration, routes, views, and application cache.

---

# Security

EPay credentials and API credentials are sensitive information.

Do not commit credentials to Git.

Avoid storing credentials directly in source code:

```php
// Do not do this

$username = 'my-epay-user';
$password = 'my-password';
```

Use environment variables or the package's secure GUI configuration instead.

Make sure your production application uses HTTPS when accessing the EPay integration interface.

---

# Recommended Installation Flow

For a new Laravel application, the recommended installation process is:

### Step 1 — Install the package

```bash
composer require delickate/epay-integration
```

### Step 2 — Run the package installer

```bash
php artisan epay:install
```

### Step 3 — Run migrations

```bash
php artisan migrate
```

### Step 4 — Open the EPay GUI

Open the EPay integration section of your Laravel application.

### Step 5 — Configure credentials

Enter your EPay login/API credentials through the GUI.

### Step 6 — Register the API

Use the GUI to register your EPay API integration.

### Step 7 — Start using EPay

Once the registration is successful, your Laravel application can use the configured EPay integration.

---

# Package Structure

The package follows a standard Laravel package structure:

```text
epay-integration/
│
├── config/
│   └── epay.php
│
├── database/
│   └── migrations/
│
├── resources/
│   └── views/
│
├── routes/
│   └── web.php
│
├── src/
│   ├── Console/
│   │   └── InstallEpayModule.php
│   │
│   ├── Module/
│   │   └── EPay/
│   │
│   └── EpayIntegrationServiceProvider.php
│
├── composer.json
└── README.md
```

---

# Artisan Commands

| Command                                             | Description                            |
| --------------------------------------------------- | -------------------------------------- |
| `php artisan epay:install`                          | Install/publish EPay package resources |
| `php artisan vendor:publish --tag=epay-integration` | Publish EPay module                    |
| `php artisan vendor:publish --tag=epay-config`      | Publish EPay configuration             |
| `php artisan vendor:publish --tag=epay-migrations`  | Publish EPay migrations                |
| `php artisan migrate`                               | Run database migrations                |
| `php artisan optimize:clear`                        | Clear Laravel caches                   |

---

# Support

If you encounter an issue with the package, please provide:

* Laravel version
* PHP version
* Package version
* Complete error message
* Steps to reproduce the issue

For issues and feature requests, please use the project's GitHub repository.

---

# License

This package is open-sourced software licensed under the [MIT license](LICENSE).
