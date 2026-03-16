@extends('layouts.app')

@section('content')

<h1>Loans in Outpost: {{ $village }}</h1>

<a href="{{ route('defaulters.index') }}">← Back to Villages</a>

<table border="1" cellpadding="6" cellspacing="0" width="60%" style="margin-top:20px;">
    <thead style="background:#f0f0f0;">
        <tr>
            <th>Credit Officer</th>
            <th>Account Name</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @forelse($loans as $loan)
        <tr>

            <td>{{ $loan->credit_officer_id }}</td>

            <td>{{ $loan->account_name }}</td>

            <td>
                <a href="{{ route('loan.questionnaire.show', $loan->id) }}">
                    <button>View Loan</button>
                </a>
            </td>

        </tr>
        @empty
        <tr>
            <td colspan="3" style="text-align:center;">
                No loans found for this village
            </td>
        </tr>
        @endforelse
    </tbody>

</table>

@endsection