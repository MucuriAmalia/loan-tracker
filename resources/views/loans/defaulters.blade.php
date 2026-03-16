@extends('layouts.app')

@section('content')
<h1>Outposts Defaulters Dashboard</h1>

<form method="get" class="mb-4">
    Show 
    <select name="perPage" onchange="this.form.submit()">
        @foreach([10,20,30,40,50] as $size)
            <option value="{{ $size }}" {{ request('perPage',10)==$size?'selected':'' }}>{{ $size }}</option>
        @endforeach
    </select> 
    entries per page
</form>

<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Village</th>
            <th>Progress</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($paginated as $village)
        <tr>
            <td>{{ $village->village }}</td>
            <td>
                <div style="background:#eee; width:100%; height:20px; border-radius:5px;">
                    <div style="background:green; width:{{ $village->progress }}%; height:20px; border-radius:5px;">
                        &nbsp;{{ $village->progress }}%
                    </div>
                </div>
            </td>
            <td>
                <a href="{{ url('/defaulters/village/'.$village->village) }}">
                    <button type="button">View Details</button>
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination Links -->
<div style="margin-top:10px;">
    {{ $paginated->links() }}
</div>
@endsection