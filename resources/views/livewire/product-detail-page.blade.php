<div class="velora-page w-full max-w-[85rem] py-10 px-4 sm:px-6 lg:px-8 mx-auto">
  <section class="overflow-hidden bg-white py-11 font-poppins dark:bg-gray-800">
    <div class="max-w-6xl px-4 py-4 mx-auto lg:py-8 md:px-6">
      <div class="flex flex-wrap md:flex-nowrap -mx-4"> <!-- استخدام flex-nowrap لتجنب التفاف العناصر -->

        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0" x-data="{ mainImage: '{{ $product->images && count($product->images) ? $product->images[0] : '' }}' }">
          <div class="sticky top-0 z-50 overflow-hidden">
            <div class="relative mb-6 lg:mb-10 lg:h-2/4">
              <img x-bind:src="mainImage" alt="" class="object-cover w-full lg:h-full">
            </div>
            <div class="flex-wrap hidden md:flex">
              @if($product->images && count($product->images))
                @foreach ($product->images as $image)
                  <div class="w-1/2 p-2 sm:w-1/4" x-on:click="mainImage= '{{ $image }}'">
                    <img src="{{ $image }}" alt="{{ $product->name }}" class="object-cover w-full lg:h-20 cursor-pointer hover:border hover:border-blue-500">
                  </div>
                @endforeach
              @else
                <div class="w-full p-2">
                  <img src="{{ asset('images/default-product.jpg') }}" alt="{{ $product->name }}" class="object-cover w-full lg:h-20">
                </div>
              @endif
            </div>
          </div>
        </div>

        <div class="w-full md:w-1/2 px-4">
          <div class="lg:pl-20">
           

          <!-- [&>ul]:list-disc [&>ul]:ml-4 -->
          <div class="mb-8 ">  
              <h2 class="max-w-xl mb-6 text-2xl font-bold dark:text-gray-400 md:text-4xl">
                   {{$product->name}}
            </h2>
              <p class="inline-block mb-6 text-4xl font-bold text-gray-700 dark:text-gray-400">
                <span>{{Number::currency($product->price,'EGP')}}</span>
                <span class="text-base font-normal text-gray-500 line-through dark:text-gray-400"></span>
              </p>
              <p class="max-w-md text-gray-700 dark:text-gray-400">
                {!! Str::markdown($product->descriptian ?? '') !!}
              </p>
            </div>

              @if($product->size || $product->skin_type || $product->hair_type)
                <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-gray-700 dark:text-gray-300">
                  @if($product->size)<p><strong>Size:</strong> {{ $product->size }}</p>@endif
                  @if($product->skin_type)<p><strong>Skin type:</strong> {{ ucfirst($product->skin_type) }}</p>@endif
                  @if($product->hair_type)<p><strong>Hair type:</strong> {{ ucfirst($product->hair_type) }}</p>@endif
                </div>
              @endif
              @if($product->ingredients)
                <div class="mt-5"><h3 class="font-semibold text-gray-900 dark:text-white">Ingredients</h3><p class="mt-1 text-gray-600 dark:text-gray-300">{{ $product->ingredients }}</p></div>
              @endif
              @if($product->usage_instructions)
                <div class="mt-4"><h3 class="font-semibold text-gray-900 dark:text-white">How to use</h3><p class="mt-1 text-gray-600 dark:text-gray-300">{{ $product->usage_instructions }}</p></div>
              @endif
              @if($product->warnings)
                <div class="mt-4 rounded-lg bg-amber-50 p-3 text-amber-900"><h3 class="font-semibold">Warnings</h3><p class="mt-1">{{ $product->warnings }}</p></div>
              @endif
            <div class="w-32 mb-8">
              <label for="" class="w-full pb-1 text-xl font-semibold text-gray-700 border-b border-blue-300 dark:border-gray-600 dark:text-gray-400">Quantity</label>
              <div class="relative flex flex-row w-full h-10 mt-6 bg-transparent rounded-lg">
          
              <div class="flex items-center">
    <button wire:click="decreaseQty" class="w-10 h-10 text-gray-600 bg-gray-300 rounded-l outline-none cursor-pointer dark:bg-gray-700 dark:text-gray-400 hover:bg-gray-400 dark:hover:bg-gray-600">
        <span class="text-2xl font-thin">-</span>
    </button>
    <input type="number" wire:model="quantity" readonly class="w-24 text-center font-semibold text-gray-700 bg-gray-300 outline-none dark:text-gray-400 dark:bg-gray-900 dark:placeholder-gray-400 placeholder-gray-700">
    <button wire:click="increaseQty" class="w-10 h-10 text-gray-600 bg-gray-300 rounded-r outline-none cursor-pointer dark:bg-gray-700 dark:text-gray-400 hover:bg-gray-400 dark:hover:bg-gray-600">
        <span class="text-2xl font-thin">+</span>
    </button>
</div>

          
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-4">
              <button wire:click="addToCart({{$product->id }})" class="w-full p-4 bg-blue-500 rounded-md lg:w-2/5 dark:text-gray-200 text-gray-50 hover:bg-blue-600 dark:bg-blue-500 dark:hover:bg-blue-700">
              <span wire:loading.remove  wire:target="addToCart({{$product->id }})">Add to cart</span>
                            <span wire:loading wire:target="addToCart({{$product->id }})">Adding...</span>

            </button>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>
</div>
