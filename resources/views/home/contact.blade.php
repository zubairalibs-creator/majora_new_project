<!DOCTYPE html>
<html lang="en">
<head>
    @include('master.header')

    <style>
        body {
            background-color: #fde8de;
            margin: 0;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .men-section {
            background-color: #ffe6f0;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .contact-container {
            width: 80%;
            max-width: 600px;
            padding: 30px;
            background-color: #fde8de;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        h1 {
            font-family: 'Times New Roman', Times, serif;
            font-size: 2.5em;
            margin-bottom: 5px;
            font-weight: normal;
        }

        p {
            color: #666;
            margin-bottom: 30px;
        }

        .cat{
            border: 1px solid black !important;
            padding: 30px;
            border-radius: 15px;
            text-align: left;
            background-color: #fde8de;
        }

        .field-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
            padding-left: 10px;
            font-size: 0.9em;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"],
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid black;
            border-radius: 10px;
            box-sizing: border-box;
            background-color: #fde8de;
            font-family: inherit;
            resize: none;
        }

        textarea {
            height: 120px;
        }

        .submit-button {
            background-color: #000;
            color: #fff;
            padding: 15px 50px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-size: 1.1em;
            letter-spacing: 1px;
            margin-top: 20px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .submit-button:hover {
            background-color: #333;
        }

        @media (max-width: 576px) {
            .field-row {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>
    @include('master.navbar')

    @if(session('success'))
        <div class="alert alert-success mt-3 rounded-pill px-4 py-2 text-center">
            {{ session('success') }}
        </div>
    @endif

    <section class="men-section">
        <div class="contact-container">
            <h1>CONTACT Us</h1>
            <p>Any question or remark? Just write a message!</p>

            <!-- FORM -->
            <form id="contactForm" action="{{ route('home.contact.store') }}" method="POST">
                @csrf
                <div class="field-row">
                    <div class="form-group">
                        <label for="first-name">First Name</label>
                        <input type="text" id="first-name" name="first_name" required>
                    </div>
                    <div class="form-group">
                        <label for="last-name">Last Name</label>
                        <input type="text" id="last-name" name="last_name" required>
                    </div>
                </div>

                <div class="field-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>

                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" placeholder="Write your message" required></textarea>
                </div>
            </form>

            <!-- BUTTON OUTSIDE FORM -->
            <button type="submit" class="submit-button" form="contactForm">SUBMIT</button>
        </div>
    </section>

    @include('master.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
</body>
</html>
