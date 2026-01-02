<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign-Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"
        integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"
        integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js "
        integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
        crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
        integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body style="background: url('https://cdn.shopify.com/s/files/1/1442/8846/t/54/assets/pf-pattern.svg?v=13729595711906222224'); background-color: #E9E4DF;">

   <!-- 1st navbar style & tag -->

   <nav class="navbar navbar-expand-lg navbar-light bg-info">
    <div class="container">
        <div class="col-2 mx-4"> <a class="navbar-brand" href="Home.html"><b>MEDICAL <br> ASSISTANCE</b> </a></div>
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarScroll" style>
                 
                 <ul class="navbar-nav ms-5 my-5 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                <li class="nav-item px-4">
                    <a class="nav-link" aria-current="page" href="Home.html"><b>Home</b> </a>
                </li>
                <li class="nav-item px-4">
                    <a class="nav-link " href="Filterpage.html"><b>Doctors</b> </a>
                </li>
                <li class="nav-item px-4">
                    <a class="nav-link " href=""><b>About</b> </a>
                </li>

                <li class="nav-item px-4">
                    <a class="nav-link" href=""><b>Contact</b> </a>
                </li>
              </ul>
       
            <div class="col-4 mx-5">
                <button class="btn btn-warning mr-3" type="button"><a href="login.html" style="text-decoration: none;">Sign In</a> </button>
                <button class="btn btn-warning mx-3" type="button"><a href="Signup.html" style="text-decoration: none;">Sign Up</a> </button>
            </div>
        </div>
    </div>
</nav>





    <section>
        <div class="container-fluid py-5">
            <h3 class="tile text-center my-3" style="font: robot slug;">Create a New Account</h3>
            <div class="row ">
                <div class="col-md-6 offset-md-3 px-5 py-2" style="background-color: #2e2c2a42; border: 1px solid black;">


                    <form>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Full Name <small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="text" class="form-control" id="exampleInputEmail1" required
                                aria-describedby="emailHelp" placeholder="Enter Full Name">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Father Name<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="text" class="form-control" id="exampleInputEmail1" required
                                aria-describedby="emailHelp" placeholder="Enter Father Name">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Phone No<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="text" class="form-control" id="exampleInputEmail1" required
                                aria-describedby="emailHelp" placeholder="Enter Phone Number">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">E-Mail<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="email" class="form-control" id="exampleInputEmail1" required
                                aria-describedby="emailHelp" placeholder="Ex : info@gmail.com">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputPassword1">Password<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="password" class="form-control" id="exampleInputPassword1" required
                                placeholder="Enter Password">
                            <small id="emailHelp" class="form-text text-muted ">Words limit 8 to 29 at least 1
                                Uppercase, special
                                character and symbol </small>
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputPassword1">Confirm Password<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="password" class="form-control" id="exampleInputPassword1" required
                                placeholder="Confirm Your Password">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Date of Birth<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="date" class="form-control" id="exampleInputEmail1" required
                                aria-describedby="emailHelp" placeholder="Date of Birth">
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Gender: </label>
                            <input type="radio" id="exampleInputEmail1" aria-describedby="emailHelp" name="mygen"> Male
                            <input type="radio" id="exampleInputEmail1" aria-describedby="emailHelp" name="mygen">
                            Female
                            <input type="radio" id="exampleInputEmail1" aria-describedby="emailHelp" name="mygen"> Other
                        </div>

                        <button type="submit" class="btn btn-outline-danger my-2">Submit</button>
                        <button type="reset" class="btn btn-outline-danger my-2">Reset</button>
                    </form>
                    <h5 class=" mt-4" style="text-align: center;">Already Have Account </h5>
                    <h3 style="text-align: center;"><button type="button" class="btn btn-outline-secondary">

                            <a href="login.html" style="color: black; text-decoration: none;">Log In to Your Account</a>
                        </button>
                    </h3>
                </div>
            </div>
        </div>
    </section>

</body>

</html>