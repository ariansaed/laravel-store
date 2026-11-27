<div>
    <div class="panel">

        @include('admin.layouts.alert')
        @include('admin.layouts.waiting')
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">ایجاد محصولات </h5>
        </div>
        <br>
    </div>
    <hr>
    <div class="panel">
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">لیست محصولات ها</h5>
        </div>
        <a href="{{route('admin.products.list')}}" type="button" x-tooltip="Delete"
           class="btn btn-danger m-1 w-[300px]">
            لیست محصولات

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
                            <td class="whitespace-nowrap">{{ verta($product->created_at)->format('Y/m/d') }}</td>
                            <td class="border-b border-[#ebedf2] p-3 text-center dark:border-[#191e3a]">
                                <button wire:click="restoreRow({{ $product->id }})" type="button"
                                        x-tooltip="بازگردانی" class="text-blue-500 hover:text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                         stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99"/>
                                    </svg>
                                </button>
                                <button
                                    wire:click="$dispatch('hard-delete-guaranty', { guaranty_id: {{ $product->id }} })"
                                    type="button" x-tooltip="حذف دائم"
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
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    {{ $this->products()->links() }}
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
