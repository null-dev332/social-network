@extends('admin.edit', ['title' => 'Edit like', 'back' => route('admin.likes.index')])

@section('form')
<form method="post" action="{{ route('admin.likes.update', $like) }}" class="space-y-4">
    @csrf
    @method('PUT')
    <label class="block">
        <span>User</span>
        <select name="user_id" class="mt-1 block w-full rounded-md" required>
            @foreach ($users as $id => $label)
                <option value="{{ $id }}" @selected(old('user_id', $like->user_id) == $id)>{{ $label }}</option>
            @endforeach
        </select>
        @error('user_id') <span class="text-red-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span>Post</span>
        <select name="post_id" class="mt-1 block w-full rounded-md" required>
            @foreach ($posts as $id => $label)
                <option value="{{ $id }}" @selected(old('post_id', $like->post_id) == $id)>{{ $label }}</option>
            @endforeach
        </select>
        @error('post_id') <span class="text-red-600">{{ $message }}</span> @enderror
    </label>
    <button class="btn-primary" type="submit">Save</button>
</form>
@endsection
