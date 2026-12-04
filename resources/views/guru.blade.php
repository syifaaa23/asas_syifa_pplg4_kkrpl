
@extends('layouts.app')

@section('content')

<h2>DATA GURU</h2>

<div class="content">

    <table>

        <thead>
            <tr>
                <th>id_guru</th>
                <th>nip</th>
                <th>nama_guru</th>
                <th>id_mapel</th>
                <th>jenis_kelamin</th>
                <th>alamat</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>198001201990031001</td>
                <td>Guru 1</td>
                <td>Laravel</td>
                <td>Laki-laki</td>
                <td>Tasikmalaya</td>
            </tr>

            <tr>
                <td>2</td>
                <td>198502201991032002</td>
                <td>Guru 2</td>
                <td>HTML</td>
                <td>Perempuan</td>
                <td>Tasikmalaya</td>
            </tr>

            <tr>
                <td>3</td>
                <td>198603151998032003</td>
                <td>Guru 3</td>
                <td>PHP</td>
                <td>Perempuan</td>
                <td>Tasikmalaya</td>
            </tr>

            <tr>
                <td>4</td>
                <td>198701101999031004</td>
                <td>Guru 4</td>
                <td>Basis Data</td>
                <td>Laki-laki</td>
                <td>Tasikmalaya</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection
