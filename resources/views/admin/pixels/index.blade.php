@extends('layouts.admin')

@section('title', 'إدارة البيكسلات')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">إدارة البيكسلات</h2>
        <a href="{{ route('admin.pixels.create') }}" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition-colors">
            + إضافة بيكسل جديد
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
                    <th class="text-right p-3">اسم البيكسل</th>
                    <th class="text-right p-3">المنصة</th>
                    <th class="text-right p-3">Pixel ID</th>
                    <th class="text-right p-3">إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pixels as $pixel)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3">{{ $pixel->name }}</td>
                        <td class="p-3">{{ ucfirst($pixel->platform) }}</td>
                        <td class="p-3 font-mono">{{ $pixel->pixelId }}</td>
                        <td class="p-3">
                            <a href="{{ route('admin.pixels.edit', $pixel) }}" class="text-blue-500 hover:underline">تعديل</a>
                            <form action="{{ route('admin.pixels.destroy', $pixel) }}" method="POST" class="inline-block mr-2" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-3 text-center text-gray-500">لا توجد بيكسلات حالياً.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
