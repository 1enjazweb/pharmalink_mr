<!-- resources/views/admin/subscriptions.blade.php -->

@extends('layouts.app')

@section('content')
<h1>طلبات الاشتراك</h1>

@if(session('success'))
    <div>{{ session('success') }}</div>
@endif
<haid>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</haid>
<table>
    <thead>
        <tr>
            <th>المورد</th>
            <th>نوع الاشتراك</th>
            <th>تاريخ البداية</th>
            <th>تاريخ النهاية</th>
            <th>المبلغ</th>
            <th>صورة الإثبات</th>
            <th>الحالة</th>
            <th>الإجراءات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($subscriptions as $subscription)
            <tr>
                <td>{{ $subscription->user->name }}</td>
                <td>{{ $subscription->type }}</td>
                <td>{{ $subscription->start_date }}</td>
                <td>{{ $subscription->end_date }}</td>
                <td>{{ $subscription->amount }}</td>
                <td>
                    <a href="{{ asset('storage/' . $subscription->payment_proof) }}" target="_blank">عرض الإثبات</a>
                </td>
                <td>{{ $subscription->is_active ? 'مفعل' : 'في انتظار التفعيل' }}</td>
                <td>
                    @if(!$subscription->is_active)
                    <form action="{{ route('admin.subscriptions.activate', $subscription->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit">تفعيل</button>
                    </form>

                    <form action="{{ route('admin.subscriptions.reject', $subscription->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" onclick="return confirm('هل أنت متأكد من رفض الاشتراك؟')">رفض</button>
                    </form>
                    @else
                        <!-- اشتراك مفعل، لا إجراءات -->
                        مفعل
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
