<form method="POST" action="/reset-password">
@csrf

<input type="text" name="otp" placeholder="Enter OTP" required>

<input type="password" name="password" placeholder="New Password" required>

<button>Reset Password</button>

</form>
