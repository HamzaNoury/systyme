@extends('layouts.admin')

@section('title', 'تعديل النطاق')

@section('content')
    <h2 class="text-2xl font-bold mb-6">تعديل النطاق: {{ $domain->name }}</h2>

    <form action="{{ route('admin.domains.update', $domain) }}" method="POST" class="bg-white p-8 rounded-lg shadow-md">
        @csrf
        @method('PUT') {{-- This is important for update requests --}}

        <div>
            <label for="name" class="font-bold block mb-2">اسم النطاق</label>
            <input type="text" name="name" id="name" class="w-full p-2 border rounded" value="{{ old('name', $domain->name) }}" required dir="ltr">
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
                تحديث النطاق
            </button>
            <a href="{{ route('admin.domains.index') }}" class="text-gray-600 mr-4 hover:underline">إلغاء</a>
        </div>
    </form>
@endsection
