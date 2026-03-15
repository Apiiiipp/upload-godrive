<div class="p-6 lg:p-8 bg-white border-b border-gray-200">
    
   <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
        <div class="mb-2">
            <x-label for="label"> Label </x-label> 
            <x-input name="label" class="w-1/2" />
        </div>

        <div class="mb-2">
            <x-label for="label"> Upload </x-label> 
            <input type="file" name="upload" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-1/2">
        </div>

        <div>
            <x-button type="submit"> simpan </x-button>
        </div>
    </form>


</div>

