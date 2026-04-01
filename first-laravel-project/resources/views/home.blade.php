<x-message-banner msg="User Login success" class="success"/>
<x-message-banner msg="User Signup success" class="success"/>
<x-message-banner msg="User Signup failed " class="error"/>


@include('common.header')
<h1>Home Page</h1>
<h2>hello world</h2>
@include('common.inner', ['page' => 'Home Page'])
<style>
    .success {
        background-color: lightgreen;   
        padding: 3px 10px;
        color: green;
        display: inline-block;
        border-radius: 2px;
        font-weight: bold;
        margin: 10px;
    }
    .error{
        background-color: red;   
        padding: 3px 10px;
        color: white;
        display: inline-block;
        border-radius: 2px;
        font-weight: bold;   
        margin: 10px;
    }
</style>