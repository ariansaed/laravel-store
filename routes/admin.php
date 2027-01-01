<?php

use App\Livewire\Admin\Brands\BrandList;
use App\Livewire\Admin\Brands\TrashedBrandList;
use App\Livewire\Admin\Categories\CategoryAttributes;
use App\Livewire\Admin\Categories\CategoryList;
use App\Livewire\Admin\Categories\TrashedCategoryList;
use App\Livewire\Admin\Colors\ColorList;
use App\Livewire\Admin\Colors\TrashedColorList;
use App\Livewire\Admin\Guaranties\GuarantyList;
use App\Livewire\Admin\Guaranties\TrashedguarantyList;
use App\Livewire\Admin\Panel;
use App\Livewire\Admin\Products\CreateProduct;
use App\Livewire\Admin\Products\CreateProductPrice;
use App\Livewire\Admin\Products\EditProduct;
use App\Livewire\Admin\Products\EditProductPrice;
use App\Livewire\Admin\Products\GalleryProducts;
use App\Livewire\Admin\Products\ProductList;
use App\Livewire\Admin\Products\ProductPrices;
use App\Livewire\Admin\Products\ProductProperties;
use App\Livewire\Admin\Products\TrashedProductList;
use App\Livewire\Admin\Users\UserList;
use Illuminate\Support\Facades\Route;



Route::get(uri: '/', action: Panel::class)->name('panel');

// --Users-- //
Route::get(uri: '/users', action: UserList::class)->name('admin.users.list')->lazy();

// -- Categories -- //
Route::get(uri: '/categories', action: CategoryList::class)->name('admin.categories.list')->lazy();
Route::get(uri: '/category_attribute/{category}', action: CategoryAttributes::class)->name('admin.categories.attribute')->lazy();
Route::get(uri: '/trashed_categories', action: TrashedCategoryList::class)->name('admin.trashed_categories.list')->lazy();

// -- Brands -- //
Route::get(uri: '/brands', action: BrandList::class)->name('admin.brands.list')->lazy();
Route::get(uri: '/trashed_brands', action: TrashedBrandList::class)->name('admin.trashed_brands.list')->lazy();

// -- Colors -- //
Route::get(uri: '/colors', action: ColorList::class)->name('admin.colors.list')->lazy();
Route::get(uri: '/trashed_colors', action: TrashedColorList::class)->name('admin.trashed_colors.list')->lazy();

// -- Guaranties
Route::get(uri: '/guaranties', action: GuarantyList::class)->name('admin.guaranties.list')->lazy();
Route::get(uri: '/trashed_guaranties', action: TrashedguarantyList::class)->name('admin.trashed_guaranties.list')->lazy();

// -- Guaranties --//
Route::get(uri: '/create_product', action: CreateProduct::class)->name('admin.create.product')->lazy();
Route::get(uri: '/edit_product/{product}', action: EditProduct::class)->name('admin.edit.product')->lazy();
Route::get(uri: '/product_property/{product}', action: ProductProperties::class)->name('admin.product.property')->lazy();
Route::get(uri: '/product_gallery/{product}', action: GalleryProducts::class)->name('admin.product.gallery')->lazy();
Route::get(uri: '/product_prices/{product}', action: ProductPrices::class)->name('admin.product.prices')->lazy();
Route::get(uri: '/create_product_prices/{product}', action: CreateProductPrice::class)->name('admin.create.product.prices')->lazy();
Route::get(uri: '/edit_product_prices/{product}', action: EditProductPrice::class)->name('admin.edit.product.prices')->lazy();
Route::get(uri: '/products', action: Productlist::class)->name('admin.products.list')->lazy();
Route::get(uri: '/trashed_products', action: TrashedProductList::class)->name('admin.trashed_products.list')->lazy();


