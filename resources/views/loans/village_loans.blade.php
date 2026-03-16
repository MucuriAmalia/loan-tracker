@extends('layouts.app')

@section('content')
<h2>Loans in {{ $village }}</h2>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>Account Name</th>
            <th>Account ID</th>
            <th>Credit Officer</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($loans as $loan)
        <tr>
            <td>{{ $loan->account_name }}</td>
            <td>{{ $loan->account_id }}</td>
            <td>{{ $loan->credit_officer_id }}</td>
            <td>
                <a href="{{ route('loan.questionnaire', $loan->id) }}">
                    <button type="button">View Loan</button>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection