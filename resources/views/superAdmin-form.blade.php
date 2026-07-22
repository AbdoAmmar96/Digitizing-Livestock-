<!DOCTYPE html>
<html lang="ar" dir="rtl">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/habibmhamadi/multi-select-tag/dist/css/multi-select-tag.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-GLhlTQ8iRABdZLl6O3oVMWSktQOp6b7In1Zl3/Jr59b6EGGoI1aFkw7cmDA6j6gD" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-w76AqPfDkMBDXo30jS1Sgez6pr3x5MlQ1ZAGC+nuZB+EYdgRZgiwxhTBTkF7CXvN"
        crossorigin="anonymous"></script>
    <title>إنشاء حساب ادمن مشرف</title>
    <link rel="stylesheet" href="all.min.css">
    <link rel="stylesheet" href="farm.css" />
  </head>
  <body>

    <section class="containeer">
      @if(session('login_s'))
        {{session('name')}}
        <header>إنشاء حساب ادمن مشرف</header>
        <form method="POST" action="{{route('super.store')}}" class="form">
          @csrf
          <div class="container">

            <div class="mb-3">
              <label for="exampleFormControlInput3" class="form-label">اسم المستخدم</label>
              <input type="text" name="username" class="form-control" id="exampleFormControlInput3" placeholder="ادخل اسم المستخدم" required>
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput3" class="form-label">الرقم القومي</label>
              <input type="number" name="ssn" class="form-control" id="exampleFormControlInput3" placeholder="ادخل الرقم القومي" required>
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput4" class="form-label">البريد الالكتروني</label>
              <input type="email" name="email" class="form-control" id="exampleFormControlInput4" placeholder="ادخل البريد الالكتروني">
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput5" class="form-label">كلمة المرور</label>
              <input type="password" name="password" class="form-control" id="exampleFormControlInput5" placeholder="ادخل كلمة المرور" required>
            </div>

            <div class="mb-3">
              <label for="exampleFormControlInput6" class="form-label">تأكيد كلمة المرور</label>
              <input type="password" name="password_confirmation" class="form-control" id="exampleFormControlInput6" placeholder="تاكيد كلمة المرور" required>
            </div>

            @foreach($error as $error)
              <p style="color:red">{{ $error}}</p>
            @endforeach

            <button type="submit" class="btn btn-success">تسجيل</button>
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

