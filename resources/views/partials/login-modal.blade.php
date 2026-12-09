<div
    id="vue-login-modal"
    data-props="{{ json_encode([
        'actionUrl' => route('login.demo'),
        'csrfToken' => csrf_token(),
        'oldEmail' => old('email', ''),
        'emailError' => $errors->first('email'),
        'passwordError' => $errors->first('password'),
        'hasErrors' => $errors->has('email') || $errors->has('password'),
    ]) }}"
></div>
