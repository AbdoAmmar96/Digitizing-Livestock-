<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css"
    />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD"
      crossorigin="anonymous"
    />
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
      crossorigin="anonymous"
    ></script>
    <title>اضافة حيوان</title>
    <link rel="stylesheet" href="all.min.css" />
    <link rel="stylesheet" href="farm.css" />
    <script src="../js/animal.js"></script>
  </head>
  <body>
    <section class="containeer">
      @if(session('loggedin_a'))
        {{session('name')}}
        <header>إضافة حيوانات المزرعة</header>
        <form method="POST" action="{{route('animal.store')}}" class="form">
          @csrf
          <div class="container">
            <div class="mb-3">

              <label for="exampleFormControlInput4" class="form-label">ادخل كود المزرعة</label>
              <input
                  type="number"
                  name="farm_code"
                  min="0"
                  class="form-control"
                  style="width: 200px;"
                  required
                />
              

              <label for="exampleFormControlInput10" class="form-label"
                >اختر نوع الحيوان</label
              >
              <div class="form-check">
                <label class="form-check-label" for="flexCheckChecked">
                  ابقار
                </label>
                <input
                  class="form-check-input"
                  type="checkbox"
                  id="sav"
                  style="margin: 10px"
                  onclick="checkMe()"
                />
                <input
                  type="number"
                  name="cows"
                  min="0"
                  class="form-control"
                  placeholder="ادخل عدد الابقار"
                  style="width: 200px; display: none"
                  id="abc"
                />
              </div>

              <div class="form-check">
                <label class="form-check-label" for="flexCheckChecked">
                  جاموس
                </label>
                <input
                  class="form-check-input"
                  type="checkbox"
                  id="dav"
                  style="margin: 10px"
                  onclick="checkAe()"
                />
                <input
                  type="number"
                  name="buffalos"
                  min="0"
                  class="form-control"
                  placeholder="ادخل عدد الجاموس"
                  style="width: 200px; display: none"
                  id="cba"
                />
              </div>

              <div class="form-check">
                <label class="form-check-label" for="flexCheckChecked">
                  ضأن
                </label>
                <input
                  class="form-check-input"
                  type="checkbox"
                  style="margin: 10px"
                  onclick="checkBe()"
                  id="fav"
                />
                <input
                  type="number"
                  name="sheep"
                  min="0"
                  class="form-control"
                  placeholder="ادخل عدد الضان"
                  style="width: 200px; display: none"
                  id="dca"
                />
              </div>
            </div>

            <div class="form-check">
              <label class="form-check-label" for="flexCheckChecked">
                ماعز
              </label>
              <input
                class="form-check-input"
                type="checkbox"
                style="margin: 10px"
                onclick="checkEe()"
                id="aaa"
              />
              <input
                type="number"
                name="goats"
                min="0"
                class="form-control"
                placeholder="ادخل عدد الماعز"
                style="width: 200px; display: none"
                id="sss"
              />
            </div>
          </div>
            <button type="submit" class="btn btn-success">
              إضافة
            </button>
          </div>
          <a href="{{url('/')}}">
            <button type="button" class="btn btn-success" style="margin-right: 455px"> القائمة الرئيسية</button>
          </a>
        </form>
      @else
        <header>برجاء تسجيل الدخول</header>
      @endif
    </section>
  </body>
  <script>
    function checkMe() {
      var x = document.getElementById("sav");
      var y = document.getElementById("abc");

      if (x.checked === true) {
        y.style.display = "block";
      } else {
        y.style.display = "none";
      }
    }

    function checkAe() {
      var x = document.getElementById("dav");
      var y = document.getElementById("cba");

      if (x.checked === true) {
        y.style.display = "block";
      } else {
        y.style.display = "none";
      }
    }

    function checkBe() {
      var x = document.getElementById("fav");
      var y = document.getElementById("dca");

      if (x.checked === true) {
        y.style.display = "block";
      } else {
        y.style.display = "none";
      }
    }

    function checkEe() {
      var x = document.getElementById("aaa");
      var y = document.getElementById("sss");

      if (x.checked === true) {
        y.style.display = "block";
      } else {
        y.style.display = "none";
      }
    }
  </script>
</html>
