<form method="POST" action="/send-otp">
@csrf

<input type="email" name="email" placeholder="Enter Email" required>

<button>Send OTP</button>

</form>