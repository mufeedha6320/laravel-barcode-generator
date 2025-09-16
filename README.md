<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## 📦 Laravel Product Management with Barcode & DataTables

This is a Laravel 12 project for managing a list of products with advanced DataTable integration. It includes features like dynamic barcode generation, export options, filtering, and live searching — all powered by 

- [Yajra Laravel DataTables](https://yajrabox.com/docs/laravel-datatables/master/installation).
- [Picqer Barcode](https://github.com/picqer/php-barcode-generator).
 
## Main Steps for barcode and datatable

>
> composer require picqer/php-barcode-generator
>
> file: app/Helper/BarcodeHelper 
>
> composer require yajra/laravel-datatables-oracle
>
> composer require yajra/laravel-datatables-buttons:"^12.0"
>
> php artisan vendor:publish --tag=datatables-buttons
>
> php artisan vendor:publish --tag=datatables
>
> php artisan datatables:make ProductsDataTable



### 📚 Tech Stack

- **Laravel 12**
- **Yajra DataTables (server-side mode)**
- **Picqer Barcode Generator (HTML renderer)**
- **Bootstrap 5**
- **jQuery + AJAX (for dynamic interactions)**
 
