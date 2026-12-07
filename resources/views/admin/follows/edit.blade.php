@extends('admin.edit', ['title' => 'Edit follow', 'back' => route('admin.follows.index')])

@section('form')
<form method="post" action="{{ route('admin.follows.update', $follow) }}" class="space-y-4">
    @csrf
    @method('PUT')
    <label class="block">
        <span>Follower</span>
        <select name="follower_id" class="mt-1 block w-full rounded-md" required>
            @foreach ($users as $id => $label)
                <option value="{{ $id }}" @selected(old('follower_id', $follow->follower_id) == $id)>{{ $label }}</option>
            @endforeach
        </select>
        @error('follower_id') <span class="text-red-600">{{ $message }}</span> @enderror
    </label>
    <label class="block">
        <span>Following</span>
        <select name="followed_id" class="mt-1 block w-full rounded-md" required>
            @foreach ($users as $id => $label)
                <option value="{{ $id }}" @selected(old('followed_id', $follow->followed_id) == $id)>{{ $label }}</option>
            @endforeach
        </select>
        @error('followed_id') <span class="text-red-600">{{ $message }}</span> @enderror
    </label>
    <button class="btn-primary" type="submit">Save</button>
</form>
@endsection
