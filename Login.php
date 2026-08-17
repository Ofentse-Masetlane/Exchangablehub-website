<form id = "loginForm" class = "login-box" > 
    <h2>Welcome Back!</h2>
    <p>Please login to your account</p>
    <div class="input-group">
        <i class="fas fa-envelope"></i>
            <input type="email" placeholder="Email" required>
    </div>
    <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" 
            placeholder="Password" required>
    </div>
    <div class ="options">
        <label>
            <input type="checkbox" name="remember">
            Remember Me
        </label>
            <a href="#">Forgot Password?</a>
    </div>
        <button type="submit" class="login-btn">LOGIN</button>
    <p id="errorMessage" class="error-message"></p>       
    
</form>