@component('mail::message')
<h2>Hello,</h2>
<p>You are receiving this email because we received a password reset request for your account.</p>

<p>
    @component('mail::button', ['url' =>  route('reset-password', $token)])
        Reset Password
    @endcomponent
</p>
<p>If you did not request a password reset, no further action is required.</p>
@endcomponent
