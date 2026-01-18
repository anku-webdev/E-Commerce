    @extends('layout')
        @push('styles')
            @vite(['resources/css/contact.css'])
        @endpush
    @section('title', 'Contact')
    @section('content')
 <div class="container">
    <form action="/contact" class="form" method="post">
                @csrf
      <div class="descr">Contact us</div>
      <div class="input">
          <input required="" autocomplete="off" type="text">
          <label for="name">Name</label>
      </div>

      <div class="input">
          <input required="" autocomplete="off" name="email" type="text">
          <label for="email">E-mail</label>
      </div>

      <div class="input">
          <textarea required="" cols="30" rows="1" id="message"></textarea>
          <label for="message">Message</label>
      </div>
      <button>Send message →</button>
    </form>
</div>


<p>Name: {{ $contactData['name'] }}</p>
<p>Email: {{ $contactData['email'] }}</p>
<p>Message: {{ $contactData['comment'] }}</p>

    @endsection