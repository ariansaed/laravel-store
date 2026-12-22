<div>
    <div class="panel">

        @include('admin.layouts.alert')
        @include('admin.layouts.waiting')
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">ایجاد تنوع محصول </h5>
        </div>
        <br>
        <div class="mb-5">
            <form class="space-y-5" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div x-data="{display: '',format(value) {
            const digits = String(value ?? '').replace(/\D/g, '');
            return digits ? Number(digits).toLocaleString('en-US') : '';}}"
                         x-init="display = format($wire.main_price);
        $wire.$watch('main_price', value => display = format(value));">
                        <label for="main_price">قیمت </label>
                        <input id="main_price" wire:model="main_price" type="text"
                               inputmode="numeric"
                               x-model="display"
                               x-on:input="
            display = format($event.target.value);
            $wire.main_price = display.replace(/,/g, '');"
                               placeholder="قیمت محصول را وارد کنید" class="form-input"/>
                        @error('main_price')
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
                        <label for="color_id"> رنگ </label>
                        <select wire:model="color_id" id="category_select"
                                class="form-input selectizenpm i nice-select2">
                            <option> انتخاب کنید</option>
                            @foreach ($colors as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('color_id')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="guaranty_id"> برند </label>
                        <select wire:model="guaranty_id" id="brand_select" class="form-input selectize">
                            <option> انتخاب کنید</option>
                            @foreach ($guaranties as $key => $value)
                                <option value="{{ $key }}">{{ $value }}</option>
                            @endforeach
                        </select>
                        @error('guaranty_id')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <br>
                </div>
                <button wire:click.prevent="createRow" class="btn btn-success !mt-6">ثبت</button>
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

