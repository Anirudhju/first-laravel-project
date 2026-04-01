<x-message-banner msg="about page" class="success"/>
@include('common.header') 
<h1>
    The best way to take care of the future is to take care of the present moment. - Thich Nhat Hanh
</h1>
@include('common.inner', ['page' => 'About Page'])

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