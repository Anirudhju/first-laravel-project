<h2>{{rand()}}</h2>
<h1>welcome {{$name}}</h1>
@if($name == "Anirudh")
    <h2>Welcome back, Anirudh!</h2>
@elseif($name == "John")
    <h2>Welcome back, John!</h2>
@else
    <h2>Welcome back, guest!</h2>
@endif