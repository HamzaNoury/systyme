@extends('layouts.admin')

@section('title', 'تعديل المنتج')

@section('content')
    <h2 class="text-2xl font-bold mb-6">تعديل المنتج: {{ $product->productName }}</h2>

    {{-- This form will submit to the 'update' method in ProductController --}}
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        @method('PUT') {{-- This is important for update requests --}}
        
        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
            
            <!-- Product Info -->
            <div>
                <label for="productName" class="font-bold block mb-2">اسم المنتج</label>
                <input type="text" name="productName" id="productName" class="w-full p-2 border rounded" value="{{ old('productName', $product->productName) }}" required>
            </div>
            <div>
                <label for="pageTitle" class="font-bold block mb-2">عنوان الصفحة</label>
                <input type="text" name="pageTitle" id="pageTitle" class="w-full p-2 border rounded" value="{{ old('pageTitle', $product->pageTitle) }}" required>
            </div>

            <!-- Pricing -->
            <div>
                <label for="oldPrice" class="font-bold block mb-2">السعر القديم</label>
                <input type="number" step="0.01" name="oldPrice" id="oldPrice" class="w-full p-2 border rounded" value="{{ old('oldPrice', $product->oldPrice) }}" required>
            </div>
            <div>
                <label for="newPrice" class="font-bold block mb-2">السعر الجديد</label>
                <input type="number" step="0.01" name="newPrice" id="newPrice" class="w-full p-2 border rounded" value="{{ old('newPrice', $product->newPrice) }}" required>
            </div>

            <!-- Contact & Media -->
            <div>
                <label for="whatsappNumber" class="font-bold block mb-2">رقم الواتساب</label>
                <input type="text" name="whatsappNumber" id="whatsappNumber" class="w-full p-2 border rounded" value="{{ old('whatsappNumber', $product->whatsappNumber) }}" required>
            </div>
            <div>
                <label for="videoUrl" class="font-bold block mb-2">رابط الفيديو (Embed)</label>
                <input type="text" name="videoUrl" id="videoUrl" class="w-full p-2 border rounded" value="{{ old('videoUrl', $product->videoUrl) }}" required>
            </div>

            <!-- Image Uploads -->
            <div>
                <label for="image1" class="font-bold block mb-2">صورة 1 (اختياري)</label>
                <input type="file" name="image1" id="image1" class="w-full p-2 border rounded">
                <img src="{{ asset('storage/' . $product->image1) }}" alt="صورة المنتج" class="mt-2 h-20">
            </div>
            <div>
                <label for="image2" class="font-bold block mb-2">صورة 2 (اختياري)</label>
                <input type="file" name="image2" id="image2" class="w-full p-2 border rounded">
                <img src="{{ asset('storage/' . $product->image2) }}" alt="صورة المنتج" class="mt-2 h-20">
            </div>
            <div>
                <label for="image3" class="font-bold block mb-2">صورة 3 (اختياري)</label>
                <input type="file" name="image3" id="image3" class="w-full p-2 border rounded">
                <img src="{{ asset('storage/' . $product->image3) }}" alt="صورة المنتج" class="mt-2 h-20">
            </div>

            <!-- Offers -->
            <div>
                <label for="offer1Text" class="font-bold block mb-2">نص العرض 1</label>
                <input type="text" name="offer1Text" id="offer1Text" class="w-full p-2 border rounded" value="{{ old('offer1Text', $product->offer1Text) }}" required>
            </div>
            <div>
                <label for="offer1Value" class="font-bold block mb-2">قيمة العرض 1</label>
                <input type="number" step="0.01" name="offer1Value" id="offer1Value" class="w-full p-2 border rounded" value="{{ old('offer1Value', $product->offer1Value) }}" required>
            </div>
            <div>
                <label for="offer2Text" class="font-bold block mb-2">نص العرض 2</label>
                <input type="text" name="offer2Text" id="offer2Text" class="w-full p-2 border rounded" value="{{ old('offer2Text', $product->offer2Text) }}" required>
            </div>
            <div>
                <label for="offer2Value" class="font-bold block mb-2">قيمة العرض 2</label>
                <input type="number" step="0.01" name="offer2Value" id="offer2Value" class="w-full p-2 border rounded" value="{{ old('offer2Value', $product->offer2Value) }}" required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                تحديث المنتج
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-gray-600 mr-4 hover:underline">إلغاء</a>
        </div>
    </form>
@endsection
