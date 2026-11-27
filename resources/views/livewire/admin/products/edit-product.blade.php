<div>
    <div class="panel">

        @include('admin.layouts.alert')
        @include('admin.layouts.waiting')
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">ایجاد محصول </h5>
        </div>
        <br>
        <div class="mb-5">
            <div class="p-4 flex justify-center ">
                <img class="w-36 h-36"
                     src="{{ Storage::disk('public')->url('images/products/' . $product->image) }}"
                     alt="{{$product->name}}">
            </div>
            <form class="space-y-5" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name">نام محصول </label>
                        <input wire:model="name" id="name" type="text" placeholder="نام محصول را وارد کنید"
                               class="form-input"/>
                        @error('name')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="e_name">نام انگلیسی محصول </label>
                        <input wire:model="e_name" id="e_name" type="text"
                               placeholder="نام انگلیسی محصول را وارد کنید" class="form-input"/>
                        @error('e_name')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div x-data="{
        display: '',
        format(value) {
            const digits = String(value ?? '').replace(/\D/g, '');
            return digits ? Number(digits).toLocaleString('en-US') : '';
        }
    }"
                         x-init="
        display = format($wire.price);
        $wire.$watch('price', value => display = format(value));">
                        <label for="price">قیمت </label>
                        <input id="price" wire:model="price" type="text"
                               inputmode="numeric"
                               x-model="display"
                               x-on:input="
            display = format($event.target.value);
            $wire.price = display.replace(/,/g, '');"
                               placeholder="قیمت محصول را وارد کنید" class="form-input"/>
                        @error('price')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="discount">درصد تخفیف </label>
                        <input x-data="numberInput('discount')"
                               wire:model="discount" id="discount" type="text" placeholder="درصد تخفیف را وارد کنید"
                               class="form-input"/>
                        @error('discount')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="count">تعداد </label>
                        <input wire:model="count" id="count" type="text"
                               placeholder="تعداد را وارد کنید"
                               x-data="numberInput('count')"
                               class="form-input"/>
                        @error('discount')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="max_sell">حداکثر فروش </label>
                        <input wire:model="max_sell" id="max_sell" type="text"
                               placeholder="حداکثر فروش را وارد کنید" class="form-input"/>
                        @error('max_sell')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="category_id"> دسته بندی </label>
                        <select wire:model="category_id" id="category_select"
                                class="form-input selectizenpm i nice-select2">
                            <option> انتخاب کنید</option>
                            @foreach ($categories as $key => $value)
                                @if($key === $category_id)
                                    <option selected value="{{ $key }}">{{ $value }}</option>
                                @else
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('category_id')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="brand_id"> برند </label>
                        <select wire:model="brand_id" id="brand_select" class="form-input selectize">
                            <option> انتخاب کنید</option>
                            @foreach ($brands as $key => $value)
                                @if($key === $brand_id)
                                    <option selected value="{{ $key }}">{{ $value }}</option>
                                @else
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endif
                            @endforeach
                        </select>
                        @error('brand_id')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="ctnFile">عکس </label>
                        <input wire:model="image" accept="image/jpeg,image/png" id="ctnFile" type="file"
                               class="p-0 rtl:file-ml-5 form-input file:border-0 file:bg-primary/90 file:py-2 file:px-4 file:font-semibold file:text-white file:hover:bg-primary ltr:file:mr-5">
                        @error('image')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="description">توضیحات محصول</label>
                        <textarea wire:model="description" id="description" style="height: 100px"
                                  placeholder="توضیحات محصول را وارد کنید"
                                  class="form-input"></textarea>
                        @error('description')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <br>
                </div>
                <button wire:click.prevent="updateRow" class="btn btn-success !mt-6">ثبت</button>
            </form>
        </div>
    </div>
    <hr>
</div>

@assets
<link rel="stylesheet" type="text/css" href="{{ url('panel/assets/css/nice-select2.css') }}"/>
<script src="{{ url('panel/assets/js/nice-select2.js') }}"></script>
@endassets
@script
<script>
    document.querySelectorAll('.nice-select').forEach(el => el.remove());
    ['brand_select', 'category_select'].forEach(function (id) {
        const el = document.getElementById(id);
        el.style.display = '';
        NiceSelect.bind(el, {
            searchable: true
        });
    });
</script>
@endscript

