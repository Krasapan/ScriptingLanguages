@extends('layouts.app')
@section('content')
    <h1>Керування користувачами</h1>
    @if(session('success')) <p style="color: green">{{ session('success') }}</p> @endif
    <table style="width: 100%; border-collapse: collapse; margin-top: 20px;">
        <tr style="background: #f8f9fa;">
            <th style="padding: 10px; border: 1px solid #ddd;">Ім'я</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Email</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Ролі</th>
            <th style="padding: 10px; border: 1px solid #ddd;">Дії</th>
        </tr>
        @foreach($users as $user)
            <tr>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $user->name }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $user->email }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $user->roles->pluck('name')->join(', ') ?: '—' }}</td>
                <td style="padding: 10px; border: 1px solid #ddd;"><a href="{{ route('users.edit', $user) }}">Редагувати ролі</a></td>
            </tr>
        @endforeach
    </table>
    <div style="margin-top: 20px;">{{ $users->links() }}</div>
@endsection
