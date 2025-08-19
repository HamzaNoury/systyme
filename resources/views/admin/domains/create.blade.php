@extends('layouts.admin')

@section('title', 'إضافة نطاق جديد')

@section('content')
    <h2 class="text-2xl font-bold mb-6">إضافة نطاق جديد</h2>

    <form action="{{ route('admin.domains.store') }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        <div>
            <label for="name" class="font-bold block mb-2">اسم النطاق</label>
            <input type="text" name="name" id="name" class="w-full p-2 border rounded" placeholder="example.com" required dir="ltr">
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                حفظ النطاق
            </button>
            <a href="{{ route('admin.domains.index') }}" class="text-gray-600 mr-4 hover:underline">إلغاء</a>
        </div>
    </form>
@endsection
