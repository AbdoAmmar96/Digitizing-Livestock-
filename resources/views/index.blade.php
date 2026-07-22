<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE-edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.12.1/css/all.min.css" integrity="sha256-mmgLkCYLUQbXn0B1SRqzHar6dCnv9oZFPEC1g1cwlkk=" crossorigin="anonymous" />
    <title>تسجيل و رقمنة المزارع و المنشأت</title>
    @if(Session::has('message'))
        <p class="alert alert-success">{{ Session::get('message') }}</p>
    @endif
<body>

        <section id="landing__area" class="container__center">
            <nav class="center__row">
                <h1 class="logo"><i class="fas fa-kiwi-bird"></i>تسجيل و رقمنة المزارع و المنشأت</h1>
                @if(session('loggedin_a'))
                    <P> مرحبا<a href="#">{{session('name')}}</a></P>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            اضافة بيانات
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{url('/owner-form')}}">اضافة بيانات المالك</a>
                            <a class="dropdown-item" href="{{url('/farm-form')}}">اضافة مزرعة</a>
                            <a class="dropdown-item" href="{{url('/animal-form')}}">اضافة حيوانات المزرعة</a>
                            <a class="dropdown-item" href="{{url('/register-form')}}">إنشاء حساب</a>
                            <a class="dropdown-item" href="{{url('/logout')}}">تسجيل الخروج</a>
                        </div>
                    </div>
                
                @elseif(session('login_s'))
                    <P> مرحبا<a href="#">{{session('name')}}</a></P>
                        <div class="btn-group">
                            <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                اضافة بيانات
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{url('/superAdmin-form')}}">إنشاء حساب أدمن مشرف</a>
                                <a class="dropdown-item" href="{{url('/focalPoint-form')}}">إنشاء حساب أدمن</a>
                                <a class="dropdown-item" href="{{url('/supervisor-form')}}">إنشاء حساب مشرف</a>
                                <a class="dropdown-item" href="{{url('/logout')}}">تسجيل الخروج</a>
                            </div>
                        </div>
                @elseif(session('supervisor'))
                    <P> مرحبا<a href="#">{{session('name')}}</a></P>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            إختيارات
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{url('/supervisor')}}">شاشة البيانات</a>
                            <a class="dropdown-item" href="{{url('/logout')}}">تسجيل الخروج</a>
                        </div>
                    </div>
                
                @elseif(session('loggedin_u'))
                    <P> مرحبا<a href="#">{{session('name')}}</a></P>
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            الحساب
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{url('/owner-farms')}}">المزارع</a>
                            <a class="dropdown-item" href="{{url('/logout')}}">تسجيل الخروج</a>
                    </div>
                @else
                    <div class="btn-group">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            تسجيل الدخول
                        </button>
                        <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{url('/login-form-u')}}">تسجيل الدخول كمستخدم</a>
                        <a class="dropdown-item" href="{{url('/login-form-a')}}">تسجيل الدخول كمسؤول</a>
                    </div>
                @endif
            </nav>


            <div class="landing__content center__row">
                <div class="landing__info align__left">
                    <h1>
                        تسجيل و رقمنة المزارع و المنشأت <br>
                        في مصر
                    </h1>

                </div>
                <div class="image__animals"></div>
            </div>

        </section>

        <section id="help" class="container__center">
            <h1>اكتشف كيف تساعد الحيوانات
            </h1>
            <div class="help__cards--container center__row">
                <div class="help__card container__center">

                    <h3>النمو الإقتصادي
                    </h3>
                    <p>الثروة الحيوانية هي حجر الزاوية للمجتمعات والاقتصادات في جميع أنحاء العالم ..
                    </p>
                    <div class="card__link container__center">
                        <a href="#">انضم الان</a>
                    </div>
                </div>
                <div class="help__card container__center">

                    <h3>التغذية</h3>
                    <p>الاستثمار في الثروة الحيوانية هو استثمار في معالجة "الجوع الخفي".
                    </p>

                </div>
                <div class="help__card container__center">

                    <h3>الامن الغذائي</h3>
                    <p>يصف برنامج الغذاء العالمي الناس على أنهم آمنون غذائيا عندما يكون لديهم "توافر وإمكانية الحصول في جميع الأوقات على طعام كاف وآمن ومغذي للحفاظ على حياة صحية ونشيطة".
                    </p>

                </div>
            </div>
        </section>



        <section id="help" class="container__center">
            <h1>سجل معنا الان</h1>
            <div class="help__cards--container center__row">
                <div class="help__card container__center">

                    <h3>اضافة مزرعة</h3>
                    <p>اذهب الي هذه الصفحة لاضافة مزرعتك</p>
                    <div class="card__link container__center">
                        <a href="اضافة مزرعة.html">انضم الان</a>
                    </div>
                </div>
                <div class="help__card container__center">

                    <h3>اضافة حظيرة</h3>
                    <p>اذهب الي هذه الصفحة لاضافة حظيرة (الحوش)</p>
                    <div class="card__link container__center">
                        <a href="اضافة زريبة.html">انضم الان</a>
                    </div>
                </div>
                <div class="help__card container__center">

                    <h3>اضافة بيانات المالك</h3>
                    <P>اذهب الي هذه الصفحة لاضافة بياناتك كمالك</P>
                    <div class="card__link container__center">
                        <a href="اضافة بيانات المالك.html">انضم الان</a>
                    </div>
                </div>
            </div>
        </section>

        

        <footer>
            <div class="footer__cont center__row">
                <p>2023 &copyتسجيل و رقمنة المزارع و المنشأت</p>
                <div>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </footer>

</body>
</html>
