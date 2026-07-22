<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>اضافة بيانات المالك</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="all.min.css">
    <link rel="stylesheet" href="farm.css" />
    
  </head>
  <body>

    <section class="containeer">
      @if(session('loggedin_a'))
      {{session('name')}}
      <header>اضافة بيانات المالك</header>
      <form method="POST" action="{{route('owners.store')}}" class="form">
        @csrf
        <div class="container">
        
          <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">الاسم بالكامل</label>
            <input type="text" name="name" class="form-control" id="exampleFormControlInput1" placeholder="ادخل الاسم بالكامل" required>
          </div>

          <div class="mb-3">
            <label for="exampleFormControlInput3" class="form-label">الرقم القومي</label>
            <input type="number" name="id" min="1" class="form-control" id="exampleFormControlInput3" placeholder="ادخل الرقم القومي" required>
          </div>

          <div class="mb-3">
            <label for="exampleFormControlInput4" class="form-label">رقم الهاتف</label>
            <input type="number" name="phone" min="1" class="form-control" id="exampleFormControlInput4" placeholder="ادخل رقم الهاتف" required>
          </div>

          <div class="mb-3">
            <label for="exampleFormControlInput6" class="form-label">المهنة من واقع البطاقة الشخصية</label>
            <input type="text" name="job" class="form-control" id="exampleFormControlInput2" placeholder="ادخل المهنة" required>
          </div>

          <button type="submit" class="btn btn-success">إضافة</button>
          <a href="{{url('/')}}">
            <button type="button" class="btn btn-success" style="margin-right: 410px"> القائمة الرئيسية</button>
          </a>
        </div>
      </form>
      @else
        <header>برجاء تسجيل الدخول</header>
      @endif
    </section>
  </body>
</html>

