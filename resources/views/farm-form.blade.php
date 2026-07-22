<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css">
    <script type="text/javascript" src="farm_form.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
        crossorigin="anonymous"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
        <style>
           /* The snackbar - position it at the bottom and in the middle of the screen */
        #snackbar {
          visibility: hidden; /* Hidden by default. Visible on click */
          min-width: 270px; /* Set a default minimum width */
           margin-left: -225px; /* Divide value of min-width by 2 */
          background-color: #333; /* Black background color */
          color: #fff; /* White text color */
          text-align: center; /* Centered text */
          border-radius: 2px; /* Rounded borders */
          padding: 16px; /* Padding */
          position: fixed; /* Sit on top of the screen */
          z-index: 1; /* Add a z-index if needed */
          left: 50%; /* Center the snackbar */
          bottom: 30px; /* 30px from the bottom */
        }

        /* Show the snackbar when clicking on a button (class added with JavaScript) */
        #snackbar.show {
          visibility: visible; /* Show the snackbar */
          animation-duration: 100s;
          /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
          However, delay the fade out process for 2.5 seconds */
          -webkit-animation: fadein 200.5s, fadeout 50.5s 50s;
          animation: fadein 2.5s, fadeout 50.5s 50s;
        }

        /* Animations to fade the snackbar in and out */
        @-webkit-keyframes fadein {
          from {bottom: 0; opacity: 0;}
          to {bottom: 30px; opacity: 1;}
        }

        @keyframes fadein {
          from {bottom: 0; opacity: 0;}
          to {bottom: 30px; opacity: 1;}
        }

        @-webkit-keyframes fadeout {
          from {bottom: 30px; opacity: 1;}
          to {bottom: 0; opacity: 0;}
        }

        @keyframes fadeout {
          from {bottom: 30px; opacity: 1;}
          to {bottom: 0; opacity: 0;}
        }

        </style>
    <title>اضافة مزرعة</title>
    <link rel="stylesheet" href="all.min.css">
    <link rel="stylesheet" href="farm.css" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
  </head>
  <body>
    <section class="containeer">
      @if(session('loggedin_a'))
        {{session('name')}}
        <header>اضافة مزرعة</header>
          <form method="POST" action="{{route('farms.store')}}" class="form">
            @csrf
            <div class="container">


              <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">اسم المزرعة</label>
                <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="ادخل اسم المزرعة" required>
              </div>

              <div class="mb-3">
                <label for="exampleFormControlInput1" class="form-label">الرقم القومي للمالك</label>
                <input name="owner_ssn" type="number" class="form-control" id="exampleFormControlInput1" placeholder="ادخل الرقم القومي" required>
              </div>

              <div class="mb-3">
              <label for="exampleFormControlInput5" class="form-label">اختر النوع</label>
              <div class="form-check">
                <label class="form-check-label" for="flexRadioDefault1">
                  مزرعة
                </label>
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" style="margin: 10px;" onclick="select_type('farm')">
              </div>

              <div class="form-check">
                <label class="form-check-label" for="flexRadioDefault2">
                  حظيرة
                </label>
                <input class="form-check-input" type="radio" name="flexRadioDefault" id="abc" style="margin: 10px;" onclick="select_type('brawn')">
              </div>
            </div>
              <div class="mb-3" id='sector_type'>
                <label for="exampleFormControlInput2" class="form-label">نوع القطاع</label>
                <select  name="sector_type" class="form-select" aria-label="Default select example">
                  <option value="عام">عام</option>
                  <option value="خاص">خاص</option>
                </select>
              </div>

            <div class="mb-3" id='commertial_reg'>
              <label for="exampleFormControlInput3" class="form-label">السجل التجاري</label>
              <input type="number"  name="commertial_reg"    class="form-control" id="exampleFormControlInput3" placeholder="ادخل السجل التجاري"  >
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput4" class="form-label">اختر المحافظة</label>
              <select class="form-select" id='selectgovernorate' name="governorate" onchange='on_select_governorate()'  aria-label="Default select example"   >
                @foreach($governorates as $governorate)
                  <option value="{{$governorate['id']}}">{{$governorate['name']}}</option>
                @endforeach
              </select>

              <label for="exampleFormControlInput10" class="form-label"> اختر المدينة</label>
              <select class="form-select" id='selectcity' name="city" onchange='on_select_city()' aria-label="Default select example">
                @foreach($cities as $city)
                  <option value="{{$city['id']}}">{{$city['name']}}</option>
                @endforeach
              </select>

              <label for="exampleFormControlInput10" class="form-label"> اختر القرية</label>
              <select class="form-select" name="village" id='selectvillage' aria-label="Default select example">
                @foreach($villages as $village)
                  <option value="{{$village['id']}}">{{$village['name']}}</option>
                @endforeach
              </select>
              <label for="exampleFormControlInput10" class="form-label"> ادخل موقع المزرعة</label>
              <input type="url" name="url" class="form-control" id="exampleFormControlInput4" required>
            </div>
            <div class="form-check">
              <input
                class="form-check-input"
                type="checkbox"
                id="dav"
                style="position: absolute;"
                onclick="checkAe()"
              />
              <label class="form-check-label" for="flexCheckChecked6" style="margin-right: 5%;">
                عمالة داخلية
              </label>

              <input
                type="number"
                name="enworkers"
                min="0"
                class="form-control"
                placeholder="ادخل العدد"
                style="width: 200px; display: none; margin: 20%;"
                id="cba"
              />
            </div>
            <div class="form-check">
              <input
                class="form-check-input"
                type="checkbox"
                id="fav"
                style="position: absolute;"
                onclick="checkBe()"
              />
              <label class="form-check-label" for="flexCheckChecked6" style="margin-right: 5%;">
                عمالة خارجية
              </label>

              <input
                type="number"
                min="0"
                name="outworkers"
                class="form-control"
                placeholder="ادخل العدد"
                style="width: 200px; display: none; margin: 20%;"
                id="dca"
              />
            </div>
          </div>
            <div class="mb-3" id='num_fields'>
              <label for="exampleFormControlInput5" class="form-label">عدد الملاعب</label>
              <input type="number" name="num_fields"   class="form-control" id="exampleFormControlInput5" placeholder="ادخل عدد الملاعب"  >
            </div>

            <div class="mb-3" id='capacity_fields'>
              <label for="exampleFormControlInput6" class="form-label">سعة الملاعب</label>
              <input type="number" name="capacity_fields"  class="form-control" id="exampleFormControlInput6" placeholder="ادخل سعة الملاعب"  >
            </div>

            <div class="mb-3" id='num_iso'>
              <label for="exampleFormControlInput7" class="form-label">عدد عنابر العزل</label>
              <input type="number" name="num_iso"   class="form-control" id="exampleFormControlInput7" placeholder="ادخل عدد عنابر العزل"  >
            </div>

            <div class="mb-3"  >
              <label for="exampleFormControlInput9" class="form-label">المساحة المزروعة (بالفدان)</label>
              <input type="number" name="cultivated_area" min="1" class="form-control" id="exampleFormControlInput9" placeholder="ادخل المساحة المزروعة (بالفدان)" required>
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput10" class="form-label">نشاط المزرعة</label>
              <div class="form-check">
                @foreach($activities as $activity)
                  <label class="form-check-label" for="flexCheckChecked">
                    {{$activity['name']}}
                  </label>
                  <input class="form-check-input" name="{{$activity['name']}}" type="checkbox" value="{{$activity['id']}}" id="flexCheckChecked" style="margin: 10px;">
                @endforeach
              </div>
            </div>
            @if ($farm_id != null)
            <div id="snackbar"> كود المزرعة هو {{$farm_id}}</div>
            <script>
              var x = document.getElementById("snackbar");
              // Add the "show" class to DIV
              x.className = "show";

              // After 3 seconds, remove the show class from DIV
              setTimeout(function(){ x.className = x.className.replace("show", ""); },  30000);
                        </script>
            @endif

            <button type="submit" class="btn btn-success">إضافة</button>
            <a href="{{url('/')}}">
              <button type="button" class="btn btn-success" style="margin-right: 455px"> القائمة الرئيسية</button>
            </a>
          </div>
        </form>
      @else
        <header>برجاء تسجيل الدخول</header>
      @endif
    </section>

  </body>
</html>

