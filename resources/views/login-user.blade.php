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
    <title>تسجيل دخول</title>
    <link rel="stylesheet" href="all.min.css" />
    <link rel="stylesheet" href="farm.css" />
  </head>

  <body>
    <section class="containeer" style="max-width: 500px;">
      <header>تسجيل دخول مستخدم</header>
      <form method="POST" action="{{route('login_u')}}" class="form">
        @csrf
        <div class="container">
          <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label"
              >اسم المستخدم</label
            >
            <input
              type="text"
              name="username"
              class="form-control"
              id="exampleInputEmail1"
              aria-describedby="emailHelp"
            />
          </div>
          <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label"
              >كلمة المرور</label
            >
            <input
              type="password"
              name="password"
              class="form-control"
              id="exampleInputPassword1"
            />
          </div>
          <button type="submit" class="btn btn-success">
            تسجيل الدخول
          </button>

          @if(Session::has('error'))
            <p class="alert alert-danger">{{ Session::get('error') }}</p>
          @endif
        </div>
      </form>
    </section>
  </body>
</html>
