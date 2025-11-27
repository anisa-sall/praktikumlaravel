@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
Helo Anisa Salimatun
<?php
foreach ($data_mhs as $mhs) {
    echo $mhs->nim . $mhs->nama . "<br>";
}
?>
@endsection

@section('content')
Ini adalah tampilan awal AdminLTE.
@endsection