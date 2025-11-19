@extends('layouts.app')

@section('content')
<div class="py-12 section-bg">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="card-bg rounded-lg shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-700">
                <h2 class="text-2xl font-bold text-white">Post a New Job</h2>
            </div>
            <div class="p-6">
                @if ($errors->any())
                    <div class="bg-red-500/20 border border-red-400 text-red-400 px-4 py-3 rounded-md mb-6">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('jobs.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Job Title</label>
                            <input type="text" name="title" class="w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm bg-gray-800 text-white focus:border-yellow-400 focus:ring-yellow-400" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Description</label>
                            <textarea name="description" rows="5" class="w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm bg-gray-800 text-white focus:border-yellow-400 focus:ring-yellow-400" required></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Budget ($)</label>
                            <input type="number" name="budget" step="0.01" class="w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm bg-gray-800 text-white focus:border-yellow-400 focus:ring-yellow-400">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border border-gray-600 rounded-md shadow-sm bg-gray-800 text-white focus:border-yellow-400 focus:ring-yellow-400" required>
                                <option value="" class="bg-gray-800">Select a Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" class="bg-gray-800">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="pt-4">
                            <button type="submit" class="main-btn font-semibold py-2 px-6 rounded">Post Job</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
