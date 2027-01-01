<div>
    <div class="panel">

        @include('admin.layouts.alert')
        @include('admin.layouts.waiting')
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">لیست محصولات </h5>
        </div>
        <br>
    </div>
    <hr>
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">لیست محصولات </h5>
        </div>
        <div class="flex">
            <a href="{{route('admin.trashed_products.list')}}" type="button" x-tooltip="Delete"
               class="btn btn-outline-danger m-1 w-[300px] border-r-4 rounded-xl shadow-lg shadow-red-700/50">
                لیست محصولات حذف شده

                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5">
                    <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path
                        d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5"
                        stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <path opacity="0.5" d="M9.5 11L10 16" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round"/>
                    <path opacity="0.5" d="M14.5 11L14 16" stroke="currentColor" stroke-width="1.5"
                          stroke-linecap="round"/>
                    <path opacity="0.5"
                          d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"
                          stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </a>
            <a href="{{route('admin.create.product')}}" type="button" x-tooltip="createProduct"
               class="btn btn-outline-success m-1 w-[300px] border-r-4 rounded-xl shadow-lg shadow-green-700/50">
                ایجاد محصول جدید

            </a>
        </div>

        <br>
        <form
            class="absolute inset-x-0 z-10 hidden mx-4 -translate-y-1/2 top-1/2 sm:relative sm:top-0 sm:mx-0 sm:block sm:translate-y-0"
            :class="{ '!block': search }" @submit.prevent="search = false">
            <div class="relative">
                <input wire:model="search" @keyup.enter="$wire.searchData" type="text"
                       class="bg-gray-100 peer form-input placeholder:tracking-widest ltr:pl-9 ltr:pr-9 rtl:pr-9 rtl:pl-9 sm:bg-transparent ltr:sm:pr-4 rtl:sm:pl-4"
                       placeholder="جستجو"/>
                <button type="button"
                        class="absolute inset-0 appearance-none h-9 w-9 peer-focus:text-primary ltr:right-auto rtl:left-auto">
                    <svg class="mx-auto" width="16" height="16" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <circle cx="11.5" cy="11.5" r="9.5" stroke="currentColor" stroke-width="1.5"
                                opacity="0.5"/>
                        <path d="M18.5 18.5L22 22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
                <button type="button"
                        class="absolute block -translate-y-1/2 top-1/2 hover:opacity-80 ltr:right-2 rtl:left-2 sm:hidden"
                        @click="search = false">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">
                        <circle opacity="0.5" cx="12" cy="12" r="10" stroke="currentColor"
                                stroke-width="1.5"/>
                        <path d="M14.5 9.50002L9.5 14.5M9.49998 9.5L14.5 14.5" stroke="currentColor" stroke-width="1.5"
                              stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
        </form>
        <br>
        <div class="mb-5">
            <div class="table-responsive">
                <table>
                    <thead>
                    <tr>
                        <th class="text-center">ردیف</th>
                        <th class="text-center">عکس</th>
                        <th class="text-center">نام محصول</th>
                        <th class="text-center"> قیمت (تومان)</th>
                        <th class="text-center">دسته بندی</th>
                        <th class="text-center">برند</th>
                        <th class="text-center">تنوع قیمت</th>
{{--                        <th class="text-center">ویژگی محصول</th>--}}
                        <th class="text-center">تاریخ ایجاد</th>
                        <th class="text-center">عملیات</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($this->products as $index => $product)
                        <tr>
                            <td>{{ $this->products->firstItem() + $index }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex items-center justify-center">
                                    <img src="{{ Storage::disk('public')->url('images/products/' . $product->image) }}"
                                         alt="{{ $product->name }}" class="object-cover w-16 h-16">
                                </div>
                            </td>
                            <td class="whitespace-nowrap"> {{ $product->name }}</td>
                            <td class="whitespace-nowrap">{{ number_format($product->price) }}</td>
                            <td class="whitespace-nowrap">{{ $product->category->name }}</td>
                            <td class="whitespace-nowrap">{{ $product->brand->name }}</td>
                            <td class="whitespace-nowrap">
                                <div class="flex flex-col items-center gap-2">
                                    <a href="{{ route('admin.product.prices', $product->id) }}"
                                       class="btn btn-outline-info w-24 h-10 inline-flex items-center justify-center border-r-4 rounded-xl shadow-lg shadow-blue-600/50">
                                        تنوع قیمت
                                    </a>
                                    <a href="{{ route('admin.product.property', $product->id) }}"
                                       class="btn btn-outline-warning w-24 h-10 inline-flex items-center justify-center border-r-4 rounded-xl shadow-lg shadow-yellow-600/50">
                                        ویژگی محصول
                                    </a>
                                    <a href="{{ route('admin.product.gallery', $product->id) }}"
                                       class="btn btn-outline-success w-24 h-10 inline-flex items-center justify-center border-r-4 rounded-xl shadow-lg shadow-green-600/50">
                                        گالری  محصول
                                    </a>
                                </div>
                            </td>
                            <td class="whitespace-nowrap">{{ verta($product->created_at)->format('Y/m/d') }}</td>
                            <td class=" flex items-center justify-center border-b border-[#ebedf2] p-3 text-center dark:border-[#191e3a]">
                                <a href="{{route('admin.edit.product',$product->id)}}" type="button"
                                   x-tooltip="ویرایش" class=" m-4 text-blue-500 hover:text-blue-600">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5 ltr:mr-2 rtl:ml-2">
                                        <path
                                            d="M15.2869 3.15178L14.3601 4.07866L5.83882 12.5999L5.83881 12.5999C5.26166 13.1771 4.97308 13.4656 4.7249 13.7838C4.43213 14.1592 4.18114 14.5653 3.97634 14.995C3.80273 15.3593 3.67368 15.7465 3.41556 16.5208L2.32181 19.8021L2.05445 20.6042C1.92743 20.9852 2.0266 21.4053 2.31063 21.6894C2.59466 21.9734 3.01478 22.0726 3.39584 21.9456L4.19792 21.6782L7.47918 20.5844L7.47919 20.5844C8.25353 20.3263 8.6407 20.1973 9.00498 20.0237C9.43469 19.8189 9.84082 19.5679 10.2162 19.2751C10.5344 19.0269 10.8229 18.7383 11.4001 18.1612L11.4001 18.1612L19.9213 9.63993L20.8482 8.71306C22.3839 7.17735 22.3839 4.68748 20.8482 3.15178C19.3125 1.61607 16.8226 1.61607 15.2869 3.15178Z"
                                            stroke="currentColor" stroke-width="1.5"/>
                                        <path opacity="0.5"
                                              d="M14.36 4.07812C14.36 4.07812 14.4759 6.04774 16.2138 7.78564C17.9517 9.52354 19.9213 9.6394 19.9213 9.6394M4.19789 21.6777L2.32178 19.8015"
                                              stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </a>
                                <a
                                    wire:click="$dispatch('delete-product', { product_id: {{ $product->id }} })"
                                    type="button" x-tooltip="حدف"
                                    class="text-red-500 hover:text-red-600 [&_path]:!stroke-red-500">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg" class="w-5 h-5">
                                        <path d="M20.5001 6H3.5" stroke="currentColor" stroke-width="1.5"
                                              stroke-linecap="round"/>
                                        <path
                                            d="M18.8334 8.5L18.3735 15.3991C18.1965 18.054 18.108 19.3815 17.243 20.1907C16.378 21 15.0476 21 12.3868 21H11.6134C8.9526 21 7.6222 21 6.75719 20.1907C5.89218 19.3815 5.80368 18.054 5.62669 15.3991L5.16675 8.5"
                                            stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        <path opacity="0.5" d="M9.5 11L10 16" stroke="currentColor"
                                              stroke-width="1.5" stroke-linecap="round"/>
                                        <path opacity="0.5" d="M14.5 11L14 16" stroke="currentColor"
                                              stroke-width="1.5" stroke-linecap="round"/>
                                        <path opacity="0.5"
                                              d="M6.5 6C6.55588 6 6.58382 6 6.60915 5.99936C7.43259 5.97849 8.15902 5.45491 8.43922 4.68032C8.44784 4.65649 8.45667 4.62999 8.47434 4.57697L8.57143 4.28571C8.65431 4.03708 8.69575 3.91276 8.75071 3.8072C8.97001 3.38607 9.37574 3.09364 9.84461 3.01877C9.96213 3 10.0932 3 10.3553 3H13.6447C13.9068 3 14.0379 3 14.1554 3.01877C14.6243 3.09364 15.03 3.38607 15.2493 3.8072C15.3043 3.91276 15.3457 4.03708 15.4286 4.28571L15.5257 4.57697C15.5433 4.62992 15.5522 4.65651 15.5608 4.68032C15.841 5.45491 16.5674 5.97849 17.3909 5.99936C17.4162 6 17.4441 6 17.5 6"
                                              stroke="currentColor" stroke-width="1.5"/>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    {{ $this->products->links() }}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@script
<script>
    Livewire.on('delete-product', (event) => {
        Swal.fire({
            title: "آیا از حذف مطمئن هستید ؟",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "بله،انتقال به زباله !",
            cancelButtonText: "خیر",
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.dispatch('destroy-product', {
                    product_id: event.product_id
                })
                Swal.fire({
                    title: "حذف شد!",
                    text: "آیتم مورد نظر شما حذف شد ",
                    icon: "success"
                })
            }
        })
    })
</script>
@endscript
