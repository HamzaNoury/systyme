@extends('layouts.admin')

@section('title', 'إضافة منتج جديد')

@section('content')
    <h2 class="text-2xl font-bold mb-6">إضافة منتج جديد</h2>

    {{-- The form now includes enctype="multipart/form-data" which is essential for file uploads --}}
    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        <div class="grid md:grid-cols-2 gap-x-8 gap-y-6">
            
            <!-- Product Info -->
            <div>
                <label for="productName" class="font-bold block mb-2">اسم المنتج</label>
                <input type="text" name="productName" id="productName" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="pageTitle" class="font-bold block mb-2">عنوان الصفحة</label>
                <input type="text" name="pageTitle" id="pageTitle" class="w-full p-2 border rounded" required>
            </div>

            <!-- Pricing -->
            <div>
                <label for="oldPrice" class="font-bold block mb-2">السعر القديم</label>
                <input type="number" step="0.01" name="oldPrice" id="oldPrice" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="newPrice" class="font-bold block mb-2">السعر الجديد</label>
                <input type="number" step="0.01" name="newPrice" id="newPrice" class="w-full p-2 border rounded" required>
            </div>

            <!-- Contact & Media -->
            <div>
                <label for="whatsappNumber" class="font-bold block mb-2">رقم الواتساب</label>
                <input type="text" name="whatsappNumber" id="whatsappNumber" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="videoUrl" class="font-bold block mb-2">رابط الفيديو (Embed)</label>
                <input type="text" name="videoUrl" id="videoUrl" class="w-full p-2 border rounded" required>
            </div>

            <!-- Image Uploads -->
            <div>
                <label for="image1" class="font-bold block mb-2">صورة 1</label>
                <input type="file" name="image1" id="image1" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="image2" class="font-bold block mb-2">صورة 2</label>
                <input type="file" name="image2" id="image2" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="image3" class="font-bold block mb-2">صورة 3</label>
                <input type="file" name="image3" id="image3" class="w-full p-2 border rounded" required>
            </div>

            <!-- Offers -->
            <div>
                <label for="offer1Text" class="font-bold block mb-2">نص العرض 1</label>
                <input type="text" name="offer1Text" id="offer1Text" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="offer1Value" class="font-bold block mb-2">قيمة العرض 1</label>
                <input type="number" step="0.01" name="offer1Value" id="offer1Value" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="offer2Text" class="font-bold block mb-2">نص العرض 2</label>
                <input type="text" name="offer2Text" id="offer2Text" class="w-full p-2 border rounded" required>
            </div>
            <div>
                <label for="offer2Value" class="font-bold block mb-2">قيمة العرض 2</label>
                <input type="number" step="0.01" name="offer2Value" id="offer2Value" class="w-full p-2 border rounded" required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                حفظ المنتج
            </button>
            <a href="{{ route('admin.products.index') }}" class="text-gray-600 mr-4 hover:underline">إلغاء</a>
        </div>
    </form>
@endsection
