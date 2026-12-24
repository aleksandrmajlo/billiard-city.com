@component('mail::message')
    # Повідомлення з сайту Billiard City

    - **E-mail:** {{ $data['email'] }}
    - **День броні:** {{ $data['date'] }}
    - **Час початку:** {{ $data['start_time'] }}
    - **Час закінчення:** {{ $data['end_time'] }}
    - **Телефон:** {{ $data['phone'] }}
    - **Стiл:** {{ $data['table'] }}

    @if(isset($data['message']))
        **Повідомлення:**
        {{ $data['message'] }}
    @endif

@endcomponent
