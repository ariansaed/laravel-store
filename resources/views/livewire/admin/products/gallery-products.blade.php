<div>
    <div class="panel">
        @include('admin.layouts.alert')
        <div class="flex items-center justify-between mb-5">
            <h5 class="text-lg font-semibold dark:text-white-light">ایجاد گالری محصول </h5>
        </div>
        <br>
        <div class="mb-5">
            <form class="space-y-5" enctype="multipart/form-data">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ctnFile">عکس </label>
                        <input wire:model="images" multiple accept="image/jpeg,image/png" id="ctnFile" type="file"
                               class="p-0 rtl:file-ml-5 form-input file:border-0 file:bg-primary/90 file:py-2 file:px-4 file:font-semibold file:text-white file:hover:bg-primary ltr:file:mr-5">
                        @error('images')
                        <p class="text-danger mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button wire:click.prevent="createRow" class="btn btn-success mt-6 w-24 h-10">ثبت</button>
                </div>
            </form>
        </div>
    </div>
    @if($images)
        <div class="panel">
            <div class="m-5">
                <div class="flex flex-wrap items-center justify-center gap-2 text-white">
                    @foreach($images as $image)
                        <div class="relative">
                            <img src="{{$image->temporaryUrl()}}"
                                 alt="image"
                                 class="object-cover w-28 h-28 rounded-2xl">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <hr>
    <div class="panel">
        <div class="m-5">
            <div class="flex flex-wrap items-center justify-center gap-2 text-white">
               @foreach($this->galleries as $gallery )
                    <div class="relative" >
                        <img src="{{ Storage::disk('public')->url('images/product_gallery/' . $gallery->name)}}"
                             alt="image"
                             class="object-cover w-28 h-28 rounded-2xl">
                        <span wire:click="RemoveItem({{$gallery->id}})" class="badge cursor-pointer absolute -top-3 rounded-full bg-danger p-0.5">X</span>
                    </div>
               @endforeach
            </div>
        </div>
    </div>

    <hr>
</div>

