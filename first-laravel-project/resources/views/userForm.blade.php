<div>
    <h1>Add new user</h1>
    
    <form action= "adduser " method="post">
        <div class="input-wrapper">
            
            <input type="text" placeholder="name" name="name">
        </div>
        <div class="input-wrapper">
            
            <input type="text" placeholder="email" name="email">
        </div>
        <div class="input-wrapper">
            
            <input type="text" placeholder="password" name="password">
        </div>
        <div>
            <h2>Skills </h2>
            <input type="checkbox" name="skill[]" value="PHP" id="php-skill">
            <label for="php-skill">PHP</label>
            <input type="checkbox" name="skill[]" value="Node" id="node-skill">
            <label for="node-skill">Node</label>
            <input type="checkbox" name="skill[]" value="Python" id="python-skill">
            <label for="python-skill">Python</label>
        </div>
        <br>
        <div>
            <h2>Gender</h2>
            <input type="radio" name="gender" value="male" id="male-gender">
            <label for="male-gender">Male</label>
            <input type="radio" name="gender" value="female" id="female-gender">
            <label for="female-gender">Female</label>
        </div>
        <br>
        <div>
            <h2>City</h2>
            <select name="city">
                <option value="newyork">New York</option>
                <option value="london">London</option>
                <option value="paris">Paris</option>
            </select>
        </div>
        <div>
            <h2>Age</h2>
            <input type="range" name="age" min="18" max="100">
        </div>
        <div class="input-wrapper">
        <button >Submit</button>
        </div>

    </form>
</div>

<style>
        .input-wrapper {
            margin-bottom: 15px;
        }
        input[type="text"] {
            width: 10%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
         
