<h2>Verify Your Subscription</h2>

<p>Please click the button below to confirm your subscription.</p>

<a href="{{ route('newsletter.verify', ['token' => $subscriber->verification_token]) }}">
    Verify Subscription
</a>