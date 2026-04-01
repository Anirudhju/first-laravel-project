<?php

// Define the namespace for this controller (part of the application structure)
namespace App\Http\Controllers;

// Import the Request class from Laravel's HTTP component for handling requests
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

// Define the UserController class that extends Laravel's base Controller class
class UserController extends Controller
{
    // index() method: Handles the /user route and returns the home view
    function home(){
        // Renders the 'home.blade.php' view from the resources/views directory
        return view('home');
    }

    // about() method: Handles the /about route and returns a static string
    function about(){
        // Returns a simple text string about the page
        return "This is about page";
    }

    // getUser() method: Handles dynamic routes like /user/{name}
    // @param $name - The name parameter extracted from the URL (e.g., /user/john gets 'john')
    function getUser($name){
        // Renders the 'getuser.blade.php' view and passes the $name variable to the view
        return view('getuser', ['name' => $name]);
    }

    function getAdmin(){
        if(View::exists('admin.login')){
            return view('admin.login');
        }else {
            echo "Admin login page not found";
        }
        
    }

    function userHome(){
        $name="Anirudh";
        $users = ['Anirudh', 'John', 'Jane', 'Bob'];
        return view('userhome', ["name" => $name, 'users' => $users]);
    }

    function userAbout(){
        return view('about');
    }

    function addUser(Request $request){
        echo "$request->name";
        echo"<br>";
        echo "$request->email";
        echo"<br>";
        echo "$request->password";
        echo"<br>";
        print_r($request->skill);
        echo"<br>";
        echo "$request->gender";
        echo"<br>";
        echo "$request->city";
        echo"<br>";
        echo "$request->age";
        echo"<br>";
    }
}
