<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

        <!-- Google Tag Manager -->
        <script>
            (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
            new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
            j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
            'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
            })(window,document,'script','dataLayer','GTM-5NR8LWD');
        </script>
        <!-- End GoogleTagManager-->

        <!-- Google Tag Manager (noscript) -->
        <noscript>
            <iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5NR8LWD"
        height="0" width="0" style="display:none;visibility:hidden"></iframe>
        </noscript>
        <!-- End Google Tag Manager(noscript)-->


    <title><?php echo e(config('app.name', 'Laravel')); ?></title>

    <!-- Scripts -->
    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">

    <!-- Styles -->
    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    
    <style>
        @import  url(https://fonts.googleapis.com/css?family=Open+Sans);

.search {
  width: 100%;
  position: relative;
  display: flex;
}

.searchTerm {
  width: 100%;
  border: 3px solid #00B4CC;
  border-right: none;
  padding: 5px;
  height: 20px;
  border-radius: 15px;
  outline: none;
  color: #9DBFAF;
}

.searchTerm:focus{
  color: #00B4CC;
}

.searchButton {
  width: 40px;
  height: 36px;
  border: 1px solid #00B4CC;
  background: #00B4CC;
  text-align: center;
  color: #fff;
  border-radius: 0 5px 5px 0;
  cursor: pointer;
  font-size: 20px;
}

/*Resize the wrap to see the search bar change!*/
.wrap{
  width: 30%;
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
}




    </style>
</head>
<body>
    <div id="app">
        
        <!--<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">-->
        <!--    <div class="container">-->
        <!--        <a class="navbar-brand" href="<?php echo e(url('/')); ?>">-->
        <!--            <?php echo e(config('app.name', 'Laravel')); ?>-->
        <!--        </a>-->
        <!--        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="<?php echo e(__('Toggle navigation')); ?>">-->
        <!--            <span class="navbar-toggler-icon"></span>-->
        <!--        </button>-->

        <!--        <div class="collapse navbar-collapse" id="navbarSupportedContent">-->
                    <!-- Left Side Of Navbar -->
        <!--            <ul class="navbar-nav mr-auto">-->

        <!--            </ul>-->

                    <!-- Right Side Of Navbar -->
        <!--            <ul class="navbar-nav ml-auto">-->
                        <!-- Authentication Links -->
        <!--                <?php if(auth()->guard()->guest()): ?>-->
        <!--                    <li class="nav-item">-->
        <!--                        <a class="nav-link" href="<?php echo e(url('customer/login')); ?>"><?php echo e(__('Login')); ?></a>-->
        <!--                    </li>-->
        <!--                    <?php if(Route::has('register')): ?>-->
        <!--                        <li class="nav-item">-->
        <!--                            <a class="nav-link" href="<?php echo e(route('customer/register')); ?>"><?php echo e(__('Register')); ?></a>-->
        <!--                        </li>-->
        <!--                    <?php endif; ?>-->
        <!--                <?php else: ?>-->
        <!--                    <li class="nav-item dropdown">-->
        <!--                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>-->
        <!--                            <?php echo e(Auth::user()->name); ?> <span class="caret"></span>-->
        <!--                        </a>-->

        <!--                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">-->
        <!--                            <a class="dropdown-item" href="<?php echo e(route('logout')); ?>"-->
        <!--                               onclick="event.preventDefault();-->
        <!--                                             document.getElementById('logout-form').submit();">-->
        <!--                                <?php echo e(__('Logout')); ?>-->
        <!--                            </a>-->

        <!--                            <form id="logout-form" action="<?php echo e(route('logout')); ?>" method="POST" style="display: none;">-->
        <!--                                <?php echo csrf_field(); ?>-->
        <!--                            </form>-->
        <!--                        </div>-->
        <!--                    </li>-->
        <!--                <?php endif; ?>-->
        <!--            </ul>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</nav>-->

        <main class="py-4">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</body>
</html>
<?php /**PATH /home/needdwfr/public_html/resources/views/layouts/app.blade.php ENDPATH**/ ?>