@extends('layouts.app')

@section('title')
Bio
@endsection

@section('banner')

<div class="text-center mb-8">


<h1 class="text-5xl font-bold text-amber-600">
    ประวัตินักศึกษา
</h1>


</div>

@endsection

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-xl p-8 text-center">


<img src="{{ asset('images/6714421029.jpg') }}"
     alt="Student Photo"
     class="w-16 h-16 mx-auto rounded-full border-4 border-amber-500 object-cover shadow-lg"

<h2 class="text-3xl font-bold mt-4">
    Theradon Thantananon
</h2>

<p class="text-gray-500 mb-6">
    Information Technology Student
</p>

<hr class="my-6">

<h3 class="text-2xl text-amber-600 font-bold mb-4">
    📌 ข้อมูลส่วนตัว
</h3>

<div class="space-y-2">
    <p><strong>ชื่อ-นามสกุล :</strong> Theradon Thantananon</p>
    <p><strong>รหัสนักศึกษา :</strong> 6714421029</p>
    <p><strong>สาขา :</strong> เทคโนโลยีสารสนเทศ (IT)</p>
    <p><strong>ชั้นปี :</strong> ปี 3</p>
    <p><strong>อีเมล :</strong> 6714421029@rbru.ac.th</p>
</div>

<hr class="my-6">

<h3 class="text-2xl text-amber-600 font-bold mb-4">
    🎯 งานอดิเรก
</h3>

<ul class="space-y-2">
    <li>🏸 เล่นแบดมินตัน</li>
    <li>🎮 เล่นเกม</li>
</ul>


</div>

@endsection
