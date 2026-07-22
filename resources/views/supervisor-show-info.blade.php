<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
        crossorigin="anonymous"></script>
    <title> عرض  المعلومات</title>
    <script type="text/javascript" src="supervisor.js"></script>
    <link rel="stylesheet" href="all.min.css">
    <link rel="stylesheet" href="farm.css" />
  </head>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @if(session('supervisor'))
  <style>
.card {
    display: block;
    expanded: true;
    width: 100%;
   margin: 20px;
  background-color:#2B4250;
}

.card:hover {
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2);


}
.p{
    color:white;
}
.h4{
    color:red;
    font-size:70;
}
.container {
  padding: 2px 16px;
}
</style>
<body>
    <column style="expanded: true;width:50%;margin:70px">
    <div style="display:flex;">
    <div   style=" ;width:56% ;display: block;">
 <label for="exampleFormControlInput4" class="form-label">اختر المحافظة</label>
              <select class="form-select" id='selectgovernorate' name="governorate" onchange='on_select_governorate()'  aria-label="Default select example"   >
              <option value=-1>__</option>
              @foreach($governorates as $governorate)
                  <option value="{{$governorate['id']}}">{{$governorate['name']}}</option>
                @endforeach

              </select>
    </div>
    <div   style=" ;width:56% ;display: block;">
              <label for="exampleFormControlInput10" class="form-label"> اختر المدينة</label>
              <select class="form-select" id='selectcity' name="city" onchange='on_select_city()' aria-label="Default select example">
              <option value=-1>__</option>
              @foreach($cities as $city)
                  <option value="{{$city['id']}}">{{$city['name']}}</option>
                @endforeach

                <div   style=" ;width:56% ;display: block;">
              </select>
              </div>
              <div>
              <label for="exampleFormControlInput10" class="form-label"> اختر القرية</label>
              <select class="form-select" name="village" id='selectvillage' aria-label="Default select example" onchange='on_select_village()'>
              <option value=-1>__</option>
                @foreach($villages as $village)
                  <option value="{{$village['id']}}">{{$village['name']}}</option>
                @endforeach

              </select>
</div >
</div>


 <div class="card">
   <div class="container">
    <h4 class="h4"><b> عدد المزاراع</b></h4>
    <p class="p" id="farm_code"> {{$farm_code}}</p>
  </div>
</div>
<div class="card">
   <div class="container">
    <h4 class="h4"><b>  عدد العمال الداخلين</b></h4>
    <p  class="p" id="enworkers">  {{$enworkers}}</p>
  </div>
</div>
  <div class="card">
   <div class="container">
    <h4 class="h4"><b>  عدد العمال  الخارجين</b></h4>
    <p  class="p" id="outworkers">  {{$outworkers}}</p>
  </div>


</div><div class="card">
   <div class="container">
    <h4 class="h4"><b>  القطاع المنتشر</b></h4>
    <p  class="p" id="section_type"> {{$section_type}}</p>
  </div>
</div>
 <div class="card">
   <div class="container">
    <h4 class="h4"><b>  سعة الملاعب</b></h4>
    <p  class="p" id="capacity_field">   {{$capacity_field}}</p>
  </div>
</div>
 <div class="card">
   <div class="container">
    <h4 class="h4"><b> عدد الملاعب </b></h4>
    <p  class="p" id="num_field">  {{$num_field}}</p>
  </div>
</div>
 <div class="card">
   <div class="container">
    <h4 class="h4"><b> عدد  الابقار </b></h4>
    <p  class="p" id="cows">  {{$cows}}</p>
  </div>
</div>
<div class="card">
   <div class="container">
    <h4 class="h4"><b> عدد   الماعز </b></h4>
    <p  class="p" id="sheeps">   {{$sheeps}}</p>
  </div>
</div>
</column>
@else
     <header>  برجاء تسجيل الدخول كمتتخذ قرار</header>
 @endif
<body>
