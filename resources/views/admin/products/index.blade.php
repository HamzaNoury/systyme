@extends('layouts.admin')

@section('title', 'إدارة المنتجات')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">إدارة المنتجات</h2>
        <a href="{{ route('admin.products.create') }}" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
            + إضافة منتج جديد
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-md">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr class="border-b">
                    <th class="text-right p-3">اسم المنتج</th>
                    <th class="text-right p-3">السعر</th>
                    <th class="text-right p-3">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $product->productName }}</td>
                        <td class="p-3">{{ $product->newPrice }} DH</td>
                        <td class="p-3">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-500 hover:underline">تعديل</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline-block mr-2" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="p-3 text-center text-gray-500">لا توجد منتجات حالياً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
