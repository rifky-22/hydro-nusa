<div
    id="vue-chat-widget"
    data-props="{{ json_encode([
        'actionUrl' => route('contact.send'),
        'csrfToken' => csrf_token(),
        'oldSenderName' => old('sender_name', ''),
        'oldMessage' => old('message', ''),
        'senderNameError' => $errors->first('sender_name'),
        'messageError' => $errors->first('message'),
        'hasErrors' => $errors->has('sender_name') || $errors->has('message'),
    ]) }}"
></div>
