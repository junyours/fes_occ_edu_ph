<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="{{asset('assets/css/login.css')}}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <title>Login</title>
</head>
<body>
  <div class="wrapper">
    <div class="container main">
        <div class="row">
            <div class="col-md-6 side-image">
                       
                <!-------------      image     ------------->
                
                <img src="{{asset('assets/images/logo.png')}}" alt="logo" class="floating-image">
                
            </div>

            <div class="col-md-6 right">
                
                <div class="input-box">
                <div class="mt-5">
        @if($errors->any())
            <div class="col-12">
                @foreach($errors->all() as $error)
                <div class="alert alert-danger">
                    {{$error}}
                </div>
                @endforeach
            </div>
        @endif

        @if(session()->has('error'))
        <div class="alert alert-danger">
            {{session('error')}}
        </div>
        @endif

        @if(session()->has('success'))
        <div class="alert alert-success">
            {{session('success')}}
        </div>
        @endif
    </div>
                   
                   <header>Login</header>
                   <p style="font-size: 12px; margin-top: -30px; margin-bottom: 30px; text-align: center;">Welcome OCCians! Please login your account to access the Online Portal.</p>
                   <form action="{{route('login.post')}}" method="POST">
                        @csrf
                        <div class="input-field">
                            <input type="text" class="input" id="id_number" name="id_number">
                            <label for="id_number">ID Number/Username</label> 
                        </div> 
                        <div class="input-field">
                            <input type="password" class="input" id="pass" name="password">
                            <label for="pass">Password</label>
                            <span toggle="#pass" class="toggle-password fa fa-eye-slash"></span>
                        </div> 
                        <!-- <p style="margin-left: 10px;"><a href="">Forgot Password?</a></p> -->
                        <div class="input-field">
                            <input type="submit" class="submit" value="Sign In">
                        </div> 
                    </form>
                    <div class="forgot" style="font-size: 12px; padding: 10px; display: flex; justify-content: flex-end;">
                        <a href="{{route('forgot')}}">Forgot your password?</a>
                    </div>
                </div>  
            </div>
        </div>
    </div>
</div>

<script>
        // JavaScript to toggle password visibility
        const togglePassword = document.querySelector('.toggle-password');
        const passwordInput = document.querySelector('#pass');

        togglePassword.addEventListener('click', function () {
            const isPasswordVisible = passwordInput.getAttribute('type') === 'text';
            passwordInput.setAttribute('type', isPasswordVisible ? 'password' : 'text');
            this.classList.toggle('fa-eye', !isPasswordVisible);
            this.classList.toggle('fa-eye-slash', isPasswordVisible);
        });
    </script>

</body>
</html>