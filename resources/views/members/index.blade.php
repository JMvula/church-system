@extends('layouts.default')

@Section('header')
<h1>Church System header</h1>
@endsection


@section('main_content')
    <table border=1>
    <tr>
        <th>Name</th>
        <th>Phone Number</th>
    </tr>

    @foreach($members as $person)
    <tr>
        <td>
            {{$person['first_name']}} {{$person['last_name']}}
        </td>

        <td>
            {{$person['Phone_number']}}
        </td>
    </tr>
    @endforeach

    </table>
@endsection


@Section('footer')
<h1>footer section</h1>
@endsection