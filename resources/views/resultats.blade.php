@extends('layouts.main')

@section('content')
<h2>Résultats des élèves</h2>
<table class="table table-bordered mt-3">
    <thead class="table-primary">
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Note</th>
            <th>Mention</th>
        </tr>
    </thead>
    <tbody>
        <tr><td>Alaoui</td><td>Ahmed</td><td>17</td><td>Très Bien</td></tr>
        <tr><td>Benali</td><td>Sara</td><td>14</td><td>Bien</td></tr>
        <tr><td>Chraibi</td><td>Youssef</td><td>11</td><td>Assez Bien</td></tr>
    </tbody>
</table>
@endsection
