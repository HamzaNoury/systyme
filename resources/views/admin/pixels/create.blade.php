@extends('layouts.admin')

@section('title', 'إضافة بيكسل جديد')

@section('content')
    <h2 class="text-2xl font-bold mb-6">إضافة بيكسل جديد</h2>

    <form action="{{ route('admin.pixels.store') }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        <div class="grid md:grid-cols-3 gap-6">
            <div>
                <label for="name" class="font-bold block mb-2">اسم البيكسل</label>
                <input type="text" name="name" id="name" class="w-full p-2 border rounded" placeholder="مثال: بيكسل المنتج أ" required>
            </div>
            
            <div>
                <label for="platform" class="font-bold block mb-2">المنصة</label>
                <select name="platform" id="platform" class="w-full p-2 border rounded bg-white" required>
                    <option value="facebook">Facebook</option>
                    <option value="tiktok">TikTok</option>
                    <option value="google">Google Ads</option>
                </select>
            </div>

            <div>
                <label for="pixelId" class="font-bold block mb-2">Pixel ID</label>
                <input type="text" name="pixelId" id="pixelId" class="w-full p-2 border rounded" placeholder="YOUR_PIXEL_ID" required>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                حفظ البيكسل
            </button>
            <a href="{{ route('admin.pixels.index') }}" class="text-gray-600 mr-4 hover:underline">إلغاء</a>
        </div>
    </form>
@endsection
