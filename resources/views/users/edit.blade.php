@extends('layouts.app')
@section('content')
    <h1>Ролі користувача: {{ $user->name }}</h1>
    <form method="POST" action="{{ route('users.update', $user) }}" style="margin-top: 20px;">
        @csrf
        @method('PUT')

        @foreach($roles as $role)
            <label style="display: block; margin-bottom: 10px;">
                <input type="checkbox" name="roles[]" value="{{ $role }}" @checked(in_array($role, old('roles', $selected)))>
                {{ ucfirst($role) }}
            </label>
        @endforeach

        @error('roles') <p style="color: red">{{ $message }}</p> @enderror

        <button type="submit" style="margin-top: 15px; padding: 8px 15px; background: #6c63ff; color: white; border: none; border-radius: 4px;">Зберегти</button>
        <a href="{{ route('users.index') }}" style="margin-left: 10px;">Скасувати</a>
    </form>
@endsection
